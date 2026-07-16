<?php 
require_once '../includes/db.php'; 

if(!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch user data for navbar
$stmt = $conn->prepare("SELECT u.*, r.name as rank_name FROM users u LEFT JOIN ranks r ON u.rank_id = r.id WHERE u.id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Sample Tech News Data (Simulated Live Feed)
$news_items = [
    [
        'category' => 'CYBERSECURITY',
        'title' => 'Critical Zero-Day Exploit Detected in Major Distributed File Systems',
        'time' => '12 MIN AGO',
        'source' => 'Sentinel Intel',
        'color' => '#f87171',
        'summary' => 'A new heap overflow vulnerability has been declassified. Operatives are advised to update their internal patching protocols immediately.'
    ],
    [
        'category' => 'ARTIFICIAL INTELLIGENCE',
        'title' => 'DeepMind Announces Breakthrough in Neural-Symbolic Reasoning',
        'time' => '45 MIN AGO',
        'source' => 'Global AI Registry',
        'color' => '#38bdf8',
        'summary' => 'New architecture bridges the gap between probabilistic neural nets and deterministic logic, promising 40% higher accuracy in complex problem-solving.'
    ],
    [
        'category' => 'CLOUD SYSTEMS',
        'title' => 'AWS Lambda Cold Start Latency Reduced by 50% with New "Firecracker" Micro-Engines',
        'time' => '2 HOURS AGO',
        'source' => 'Cloud Ops Daily',
        'color' => '#fbbf24',
        'summary' => 'Next-gen virtualization technology optimizes serverless execution environments, drastically improving application responsiveness.'
    ],
    [
        'category' => 'OPEN SOURCE',
        'title' => 'PHP 8.4 Release Candidate 1 Now Available for Technical Review',
        'time' => '5 HOURS AGO',
        'source' => 'Backend Core',
        'color' => '#818cf8',
        'summary' => 'Experimental features including property hooks and asymmetric visibility are now open for stress testing in dev environments.'
    ],
    [
        'category' => 'NETWORKING',
        'title' => 'HTTP/3 Quic Protocol Adoption Reaches 30% Milestone Globally',
        'time' => '8 HOURS AGO',
        'source' => 'Network Protocols',
        'color' => '#34d399',
        'summary' => 'UDP-based transport continues to displace TCP in high-latency mobile networks, reducing page load times by an average of 15%.'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech Newsfeed | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        .news-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }
        .news-card {
            background: var(--bg-surface);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            padding: 2rem;
            display: flex;
            gap: 2rem;
            transition: var(--transition-smooth);
            position: relative;
            overflow: hidden;
        }
        .news-card:hover {
            transform: scale(1.01);
            border-color: var(--primary);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .category-tag {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.4rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            display: inline-block;
        }
        .live-indicator {
            width: 10px;
            height: 10px;
            background: var(--danger);
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
            box-shadow: 0 0 10px var(--danger);
        }
        .news-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4rem;
        }
    </style>
</head>
<body>

    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem; overflow-y: auto; height: calc(100vh - var(--header-height));">
            <header class="news-header">
                <div>
                    <h2 style="font-size: 2.5rem;">Tech <span style="color: var(--primary);">Newsfeed</span></h2>
                    <p style="color: var(--text-dim);"><span class="live-indicator animate-pulse"></span> Live global transmissions declassified for your operational awareness.</p>
                </div>
                <div class="glass-card" style="padding: 0.75rem 1.5rem; border-radius: 1rem; display: flex; align-items: center; gap: 1rem;">
                    <i data-lucide="refresh-cw" class="animate-spin" style="color: var(--primary);"></i>
                    <span class="mono" style="font-size: 0.8rem;">SYNCING_GLOBAL_FEED</span>
                </div>
            </header>

            <div class="news-grid">
                <?php foreach($news_items as $index => $news): ?>
                    <div class="news-card" style="border-left: 4px solid <?php echo $news['color']; ?>; background: #fff;">
                        <div style="flex: 1;">
                            <span class="category-tag" style="background: <?php echo $news['color']; ?>15; color: <?php echo $news['color']; ?>;">
                                <?php echo $news['category']; ?>
                            </span>
                            <h3 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-main); line-height: 1.3; font-weight: 800;"><?php echo $news['title']; ?></h3>
                            <p style="color: var(--text-dim); line-height: 1.6; margin-bottom: 1.5rem; font-weight: 500;"><?php echo $news['summary']; ?></p>
                            
                            <div style="display: flex; gap: 2rem; border-top: 1px solid var(--glass-border); padding-top: 1.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.75rem; font-weight: 700;">
                                    <i data-lucide="clock" size="14"></i> <?php echo $news['time']; ?>
                                </div>
                                <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.75rem; font-weight: 700;">
                                    <i data-lucide="globe" size="14"></i> SOURCE: <?php echo $news['source']; ?>
                                </div>
                            </div>
                        </div>
                        <div style="width: 200px; display: flex; align-items: center; justify-content: center;">
                             <button class="neon-btn neon-btn-outline" style="width: 100%; white-space: nowrap; border-radius: 12px; font-weight: 800;">Read Intel</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <script>
        lucide.createIcons();
        gsap.from(".news-card", { 
            duration: 0.8, 
            y: 30, 
            opacity: 0, 
            stagger: 0.15, 
            ease: "power3.out" 
        });
    </script>
</body>
</html>
