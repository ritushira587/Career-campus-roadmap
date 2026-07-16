<?php 
require_once '../includes/db.php'; 

if(!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch user data with LEFT JOIN to handle missing rank data
$stmt = $conn->prepare("SELECT u.*, r.name as rank_name, r.min_bytes as rank_min 
                        FROM users u 
                        LEFT JOIN ranks r ON u.rank_id = r.id 
                        WHERE u.id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: ../auth/login.php?error=Session invalid");
    exit;
}

// Fallback values
$user['rank_name'] = $user['rank_name'] ?? 'Candidate';
$user['rank_min'] = $user['rank_min'] ?? 0;

// Fetch next rank
$stmt = $conn->prepare("SELECT * FROM ranks WHERE min_bytes > ? ORDER BY min_bytes ASC LIMIT 1");
$stmt->execute([$user['total_bytes']]);
$next_rank = $stmt->fetch();

$progress = 100;
if($next_rank) {
    $total_needed = (int)$next_rank['min_bytes'] - (int)$user['rank_min'];
    $current_progress = (int)$user['total_bytes'] - (int)$user['rank_min'];
    $progress = ($total_needed > 0) ? ($current_progress / $total_needed) * 100 : 100;
}

// NEW: Fetch Leaderboard (Top 5)
$leaderboard = $conn->query("SELECT username, total_bytes, r.name as rank_name 
                             FROM users u 
                             LEFT JOIN ranks r ON u.rank_id = r.id 
                             ORDER BY total_bytes DESC LIMIT 5")->fetchAll();

// NEW: Fetch User Badges
$stmt = $conn->prepare("SELECT b.* FROM badges b 
                        JOIN user_badges ub ON b.id = ub.badge_id 
                        WHERE ub.user_id = ? LIMIT 4");
$stmt->execute([$user['id']]);
$my_badges = $stmt->fetchAll();

// NEW: Fetch Recent Activity
$stmt = $conn->prepare("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 3");
$stmt->execute([$user['id']]);
$recent_activity = $stmt->fetchAll();

$stmt = $conn->prepare("SELECT * FROM daily_quests WHERE (expires_at >= CURDATE() OR expires_at IS NULL) ORDER BY id DESC LIMIT 5");
$stmt->execute();
$daily_quests = $stmt->fetchAll();

// NEW: Chart Data (Last 7 Days)
$chart_data = [];
$chart_labels = [];
for($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('D', strtotime($date));
    
    $stmt = $conn->prepare("SELECT SUM(amount) FROM activity_logs WHERE user_id = ? AND type = 'bytes_earned' AND DATE(created_at) = ?");
    $stmt->execute([$user['id'], $date]);
    $amount = $stmt->fetchColumn() ?: 0;
    $chart_data[] = $amount;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Command Center | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .stat-card { 
            background: #fff; 
            border: 1px solid var(--glass-border); 
            border-radius: 1.5rem; 
            padding: 1.75rem; 
            display: flex; 
            align-items: center; 
            gap: 1.25rem; 
            transition: var(--transition-smooth);
            box-shadow: var(--shadow-premium);
        }
        .stat-card:hover { transform: translateY(-5px); border-color: var(--primary); box-shadow: 0 15px 30px rgba(0,0,0,0.08); }
        
        .progress-bar { width: 100%; height: 10px; background: #e2e8f0; border-radius: 20px; margin-top: 1rem; overflow: hidden; }
        .progress-fill { height: 100%; background: linear-gradient(90deg, var(--primary), var(--secondary)); width: <?php echo $progress; ?>%; }
        
        .badge-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
        .badge-mini { 
            background: #fff; 
            border: 1px solid var(--glass-border); 
            border-radius: 1.25rem; 
            padding: 1.25rem; 
            text-align: center; 
            transition: var(--transition-smooth);
            box-shadow: var(--shadow-premium);
        }
        .badge-mini:hover { border-color: var(--secondary); background: #fdf4ff; }
        
        .leaderboard-row { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 1rem; 
            border-radius: 0.75rem;
            transition: var(--transition-smooth);
        }
        .leaderboard-row:hover { background: #f1f5f9; }
        
        .quest-card { 
            border-left: 4px solid var(--primary); 
            padding: 1.25rem; 
            background: #eff6ff; 
            border-radius: 1rem; 
            margin-top: 1rem; 
            transition: var(--transition-smooth);
        }
        .quest-card:hover { background: #dbeafe; }
        
        canvas { max-height: 220px !important; margin-top: 1rem; }
    </style>
</head>
<body>

    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem; overflow-y: auto; height: calc(100vh - var(--header-height));">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem;">
                <div>
                    <h2 style="font-size: 2.5rem; font-weight: 800; letter-spacing: -0.03em;">Intelligence <span style="color: var(--primary);">Summary</span></h2>
                    <p style="color: var(--text-dim); font-size: 1.1rem;">Welcome back, operative. Current trajectory is highly optimal.</p>
                </div>
                <div class="badge" style="background: rgba(52, 211, 153, 0.1); color: var(--success); border-color: rgba(52, 211, 153, 0.2);">
                    <i data-lucide="check-circle" size="14"></i> GLOBAL_SYNC_OK
                </div>
            </div>

            <div class="grid-3" style="margin-bottom: 2rem;">
                <div class="stat-card" style="background: #fff; box-shadow: var(--shadow-premium);">
                    <div style="background: var(--primary-glow); padding: 0.75rem; border-radius: 0.75rem;">
                        <i data-lucide="database" style="color: var(--primary);"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--text-dim); text-transform: uppercase; font-weight: 700;">Total Bytes</div>
                        <div class="mono" style="font-size: 1.5rem; font-weight: 900; color: var(--text-main);"><?php echo number_format($user['total_bytes']); ?></div>
                    </div>
                </div>
                <div class="stat-card" style="background: #fff; box-shadow: var(--shadow-premium);">
                    <div style="background: var(--secondary-glow); padding: 0.75rem; border-radius: 0.75rem;">
                        <i data-lucide="zap" style="color: var(--secondary);"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--text-dim); text-transform: uppercase; font-weight: 700;">Bug Bounties</div>
                        <div class="mono" style="font-size: 1.5rem; font-weight: 900; color: var(--text-main);"><?php echo number_format($user['bug_bounties'] ?? 0); ?></div>
                    </div>
                </div>
                <div class="stat-card" style="background: #fff; box-shadow: var(--shadow-premium);">
                    <div style="background: rgba(244, 114, 182, 0.1); padding: 0.75rem; border-radius: 0.75rem;">
                        <i data-lucide="trending-up" style="color: var(--accent);"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--text-dim); text-transform: uppercase; font-weight: 700;">Next Rank In</div>
                        <div class="mono" style="font-size: 1.25rem; font-weight: 900; color: var(--text-main);"><?php echo $next_rank ? number_format($next_rank['min_bytes'] - $user['total_bytes']) : 'MAXED'; ?> <span style="font-size: 0.7rem;">BYTES</span></div>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                <div class="glass-card" style="background: #fff;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="font-weight: 800; color: var(--text-main);">Byte Projection</h3>
                        <div class="badge" style="margin: 0; font-weight: 700;">Last 7 Days</div>
                    </div>
                    <canvas id="bytesChart"></canvas>
                </div>

                <div class="glass-card" style="background: #fff;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="font-weight: 800; color: var(--text-main);">Daily Ops</h3>
                        <div class="badge" style="margin: 0; background: var(--secondary-glow); color: var(--secondary); font-weight: 800;">ACTIVE_TASKS</div>
                    </div>
                    <?php if(empty($daily_quests)): ?>
                        <div class="quest-card" style="background: #f8fafc;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div style="font-size: 0.85rem; font-weight: 800; color: var(--text-main);">Complete 1 Node</div>
                                <span class="mono" style="color: var(--primary); font-size: 0.75rem; font-weight: 800;">+50 XP</span>
                            </div>
                            <div class="progress-bar" style="height: 6px; margin-top: 0.5rem; background: #e2e8f0;">
                                <div class="progress-fill" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div class="quest-card" style="border-left-color: var(--secondary); background: #f8fafc;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div style="font-size: 0.85rem; font-weight: 800; color: var(--text-main);">Check Rankings</div>
                                <span class="mono" style="color: var(--secondary); font-size: 0.75rem; font-weight: 800;">+10 XP</span>
                            </div>
                            <div class="progress-bar" style="height: 6px; margin-top: 0.5rem; background: #e2e8f0;">
                                <div class="progress-fill" style="width: 100%; background: var(--secondary);"></div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach($daily_quests as $quest): ?>
                            <div class="quest-card" style="background: #f8fafc;">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                    <div style="font-size: 0.85rem; font-weight: 800; color: var(--text-main);"><?php echo $quest['task']; ?></div>
                                    <span class="mono" style="color: var(--primary); font-size: 0.75rem; font-weight: 800;">+<?php echo $quest['reward_bytes']; ?> BYTES</span>
                                </div>
                                <div class="progress-bar" style="height: 6px; margin-top: 0.5rem; background: #e2e8f0;">
                                    <div class="progress-fill" style="width: 0%;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-bottom: 3rem;">
                <div class="glass-card" style="background: #fff;">
                    <h3 style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; font-weight: 800;"><i data-lucide="compass" style="color: var(--primary);"></i> Recommended Roadmaps</h3>
                    <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 1.25rem; border: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
                            <div>
                                <div style="font-weight: 800; color: var(--text-main); margin-bottom: 0.25rem;">Advanced PHP Security</div>
                                <div style="font-size: 0.75rem; color: var(--text-dim); font-weight: 600;">Based on your "PHP Basics" completion.</div>
                            </div>
                            <button onclick="location.href='tree-view.php?id=1'" class="neon-btn neon-btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">Initialize</button>
                        </div>
                        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 1.25rem; border: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
                            <div>
                                <div style="font-weight: 800; color: var(--text-main); margin-bottom: 0.25rem;">Scalable Systems Design</div>
                                <div style="font-size: 0.75rem; color: var(--text-dim); font-weight: 600;">Path to CyberDyne Systems selection.</div>
                            </div>
                            <button class="neon-btn neon-btn-outline" style="padding: 0.5rem 1rem; font-size: 0.75rem;">Preview</button>
                        </div>
                    </div>
                </div>

                <div class="glass-card" style="background: #fff;">
                    <h3 style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; font-weight: 800;"><i data-lucide="github" style="color: var(--text-main);"></i> GitHub Operative Sync</h3>
                    <?php if(!empty($user['github_username'])): ?>
                        <div style="display: flex; align-items: center; gap: 1.5rem;">
                            <div style="width: 64px; height: 64px; border-radius: 50%; border: 2.5px solid var(--primary); background: url('https://github.com/<?php echo $user['github_username']; ?>.png') center/cover; box-shadow: 0 4px 12px var(--primary-glow);"></div>
                            <div>
                                <div style="font-weight: 800; color: var(--text-main); font-size: 1.15rem;"><?php echo $user['github_username']; ?></div>
                                <div style="font-size: 0.85rem; color: var(--text-dim); font-weight: 500;">Linked & Synced with CareerCampus</div>
                                <div style="margin-top: 0.5rem; color: var(--success); font-family: 'JetBrains Mono'; font-size: 0.7rem; font-weight: 800;">STATUS: ACTIVE_REPOSITORY_POLL</div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 1rem;">
                            <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 1.5rem; font-weight: 500;">Sync your GitHub profile to showcase your commits and open-source contributions to recruiters.</p>
                            <button class="neon-btn neon-btn-outline" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.5rem; border-radius: 12px; font-weight: 800;">
                                <i data-lucide="link" size="16"></i> Establish Uplink
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="grid-3" style="grid-template-columns: 1fr 1fr 1fr; gap: 2rem;">
                <!-- Leaderboard Widget -->
                <div class="glass-card" style="background: #fff;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
                        <h3 style="font-weight: 800; color: var(--text-main);">Global Rankings</h3>
                        <a href="leaderboard.php" style="color: var(--primary); font-size: 0.75rem; text-decoration: none; font-weight: 700;">View All</a>
                    </div>
                    <?php foreach($leaderboard as $idx => $entry): ?>
                    <div class="leaderboard-row">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <span class="mono" style="color: var(--text-dim); font-size: 0.8rem; font-weight: 800;">#<?php echo $idx+1; ?></span>
                            <div style="font-size: 0.9rem; font-weight: 700; color: var(--text-main);"><?php echo htmlspecialchars($entry['username']); ?></div>
                        </div>
                        <div class="mono" style="font-size: 0.85rem; color: var(--primary); font-weight: 800;"><?php echo number_format($entry['total_bytes']); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Badges Widget -->
                <div class="glass-card" style="background: #fff;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
                        <h3 style="font-weight: 800; color: var(--text-main);">Achievements</h3>
                        <a href="profile.php" style="color: var(--primary); font-size: 0.75rem; text-decoration: none; font-weight: 700;">Registry</a>
                    </div>
                    <div class="badge-grid">
                        <?php if(empty($my_badges)): ?>
                            <p style="grid-column: span 2; color: var(--text-dim); font-size: 0.8rem; text-align: center; padding: 2rem 0; font-weight: 600;">No badges unlocked yet. Complete protocols to earn them!</p>
                        <?php else: ?>
                            <?php foreach($my_badges as $badge): ?>
                            <div class="badge-mini" title="<?php echo $badge['description']; ?>">
                                <div style="color: var(--primary); margin-bottom: 0.5rem;"><i data-lucide="<?php echo $badge['icon']; ?>" size="20"></i></div>
                                <div style="font-size: 0.65rem; font-weight: 800; text-transform: uppercase; color: var(--text-main);"><?php echo $badge['name']; ?></div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Activity Feed -->
                <div class="glass-card" style="background: #fff;">
                    <h3 style="font-weight: 800; color: var(--text-main);">Recent Logs</h3>
                    <div style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 1.25rem;">
                        <?php foreach($recent_activity as $act): ?>
                        <div style="border-left: 2.5px solid var(--primary); padding-left: 1rem;">
                            <div style="color: var(--text-main); font-size: 0.85rem; font-weight: 700;"><?php echo $act['description']; ?></div>
                            <div style="font-size: 0.7rem; color: var(--text-dim); font-weight: 600;"><?php echo date('H:i', strtotime($act['created_at'])); ?> UTC</div>
                        </div>
                        <?php endforeach; ?>
                        <?php if(empty($recent_activity)): ?>
                            <div style="border-left: 2px solid var(--glass-border); padding-left: 1rem;">
                                <div style="color: var(--text-dim); font-size: 0.85rem; font-weight: 600;">System initialized.</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; margin-bottom: 3rem;">
                <div class="glass-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                        <h3 style="display: flex; align-items: center; gap: 1rem;"><i data-lucide="activity" style="color: var(--primary);"></i> Executive Recruitment Feed</h3>
                        <div class="status-dot"></div>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <div style="display: flex; gap: 1.5rem; align-items: flex-start; padding-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border);">
                            <div style="width: 40px; height: 40px; background: rgba(16, 185, 129, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #10b981;">
                                <i data-lucide="building"></i>
                            </div>
                            <div style="flex:1;">
                                <div style="font-weight: 700; color: #fff;">Anandhish Tech | <span style="color: var(--primary);">Urgent Procurement</span></div>
                                <div style="font-size: 0.85rem; color: var(--text-dim); margin-top: 0.25rem;">Seeking 3 operatives with "Advanced PHP Security" certification for internal ERP audit.</div>
                                <div style="margin-top: 0.75rem; display: flex; gap: 0.5rem;">
                                    <span class="badge" style="font-size: 0.6rem; margin:0;">Bounty: 500 Z</span>
                                    <span class="badge" style="font-size: 0.6rem; margin:0;">High Priority</span>
                                </div>
                            </div>
                            <button onclick="location.href='messages.php?company_id=2'" class="neon-btn neon-btn-outline" style="padding: 0.4rem 1rem; font-size: 0.75rem;">Contact Anishanand</button>
                        </div>

                        <div style="display: flex; gap: 1.5rem; align-items: flex-start; padding-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border);">
                            <div style="width: 40px; height: 40px; background: rgba(59, 130, 246, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                                <i data-lucide="shield"></i>
                            </div>
                            <div style="flex:1;">
                                <div style="font-weight: 700; color: #fff;">CyberDyne Systems | <span style="color: var(--secondary);">Protocol Access</span></div>
                                <div style="font-size: 0.85rem; color: var(--text-dim); margin-top: 0.25rem;">New declassified roadmap: "Cloud Infrastructure Security" now available for Elite Operatives.</div>
                                <div style="margin-top: 0.75rem; display: flex; gap: 0.5rem;">
                                    <span class="badge" style="font-size: 0.6rem; margin:0;">Training Required</span>
                                </div>
                            </div>
                            <button onclick="location.href='selection-courses.php'" class="neon-btn neon-btn-outline" style="padding: 0.4rem 1rem; font-size: 0.75rem;">View Roadmap</button>
                        </div>
                    </div>
                </div>

                <div class="glass-card" style="background: #fff;">
                    <h3 style="font-size: 1.2rem; margin-bottom: 1.5rem; font-weight: 800;">Active Ops</h3>
                    <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                        <?php foreach($recent_activity as $act): ?>
                            <div style="display: flex; align-items: center; gap: 1rem; padding: 0.5rem 0;">
                                <div style="width: 10px; height: 10px; background: var(--primary); border-radius: 50%; box-shadow: 0 0 10px var(--primary-glow);"></div>
                                <div style="flex:1;">
                                    <div style="font-size: 0.85rem; font-weight: 800; color: var(--text-main);"><?php echo $act['skill_name']; ?></div>
                                    <div style="font-size: 0.7rem; color: var(--text-dim); font-weight: 600;"><?php echo date('H:i', strtotime($act['created_at'])); ?> UTC</div>
                                </div>
                                <div style="font-family: 'JetBrains Mono'; font-size: 0.8rem; color: var(--success); font-weight: 700;">+<?php echo $act['bytes_reward']; ?>B</div>
                            </div>
                        <?php endforeach; ?>
                        <?php if(empty($recent_activity)): ?>
                            <p style="text-align:center; color:var(--text-dim); font-size:0.85rem; padding: 1rem; font-weight: 600;">No immediate transmissions.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        lucide.createIcons();
        gsap.from(".stat-card", { duration: 0.8, y: 20, opacity: 0, stagger: 0.1, ease: "power2.out" });
        
        // Chart Implementation
        const ctx = document.getElementById('bytesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'Bytes Gained',
                    data: <?php echo json_encode($chart_data); ?>,
                    borderColor: '#22d3ee',
                    backgroundColor: 'rgba(34, 211, 238, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 4,
                    pointBackgroundColor: '#22d3ee'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8' } },
                    x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                }
            }
        });
    </script>
</body>
</html>
