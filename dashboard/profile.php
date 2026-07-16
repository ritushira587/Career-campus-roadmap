<?php 
require_once '../includes/db.php'; 

if(!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $conn->prepare("SELECT u.*, r.name as rank_name FROM users u LEFT JOIN ranks r ON u.rank_id = r.id WHERE u.id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Fetch all badges
$stmt = $conn->prepare("SELECT b.*, ub.unlocked_at FROM badges b LEFT JOIN user_badges ub ON b.id = ub.badge_id AND ub.user_id = ?");
$stmt->execute([$user['id']]);
$all_badges = $stmt->fetchAll();

// Fetch completed nodes
$stmt = $conn->prepare("SELECT s.name, s.bytes_reward, up.completed_at FROM user_progress up JOIN skills s ON up.skill_id = s.id WHERE up.user_id = ? AND up.status = 'completed' ORDER BY up.completed_at DESC");
$stmt->execute([$user['id']]);
$completed_nodes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operative Registry | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        .profile-header {
            background: linear-gradient(135deg, var(--bg-surface) 0%, var(--bg-deep) 100%);
            border: 1px solid var(--glass-border);
            border-radius: 2rem;
            padding: 3rem;
            display: flex;
            align-items: center;
            gap: 3rem;
            margin-bottom: 3rem;
        }
        .avatar-large {
            width: 120px;
            height: 120px;
            background: var(--primary-glow);
            border: 4px solid var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary);
            box-shadow: 0 0 30px var(--primary-glow);
        }
        .badge-card {
            background: var(--bg-surface);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            padding: 1.5rem;
            text-align: center;
            transition: 0.3s;
            opacity: 0.5;
            filter: grayscale(1);
        }
        .badge-card.unlocked {
            opacity: 1;
            filter: grayscale(0);
            border-color: var(--secondary);
            background: rgba(232, 121, 249, 0.05);
        }
        .badge-card.unlocked:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .log-row {
            padding: 1rem;
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem; overflow-y: auto; height: calc(100vh - var(--header-height));">
        <div class="profile-header">
            <div class="avatar-large">
                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
            </div>
            <div>
                <div class="badge" style="margin-bottom: 0.5rem;"><?php echo $user['rank_name']; ?></div>
                <h1 style="font-size: 3rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($user['username']); ?></h1>
                <p style="color: var(--text-dim); font-size: 1.1rem;"><?php echo $user['email']; ?></p>
                <div style="display: flex; gap: 2rem; margin-top: 1.5rem;">
                    <div>
                        <div style="font-size: 0.75rem; color: var(--text-dim); text-transform: uppercase;">Total Bytes</div>
                        <div class="mono" style="font-size: 1.5rem; color: var(--primary); font-weight: 700;"><?php echo number_format($user['total_bytes']); ?></div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--text-dim); text-transform: uppercase;">Uptime Streak</div>
                        <div class="mono" style="font-size: 1.5rem; color: var(--success); font-weight: 700;"><?php echo $user['current_streak']; ?> Days</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 3rem;">
            <div>
                <h3 style="margin-bottom: 1.5rem;">Achievement Registry</h3>
                <div class="grid-2" style="grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <?php foreach($all_badges as $badge): ?>
                        <div class="badge-card <?php echo $badge['unlocked_at'] ? 'unlocked' : ''; ?>">
                            <i data-lucide="<?php echo $badge['icon'] ?: 'award'; ?>" size="32" style="margin-bottom: 1rem; color: var(--secondary);"></i>
                            <div style="font-size: 0.8rem; font-weight: 700; margin-bottom: 0.25rem;"><?php echo $badge['name']; ?></div>
                            <div style="font-size: 0.6rem; color: var(--text-dim); line-height:1.4;"><?php echo $badge['description']; ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="glass-card">
                <h3 style="margin-bottom: 1.5rem;">Operation History (Completed Nodes)</h3>
                <?php if(empty($completed_nodes)): ?>
                    <p style="color: var(--text-dim); text-align: center; padding: 3rem;">No operations recorded in the registry yet.</p>
                <?php else: ?>
                    <?php foreach($completed_nodes as $node): ?>
                        <div class="log-row">
                            <div>
                                <div style="font-weight: 600;"><?php echo $node['name']; ?></div>
                                <div style="font-size: 0.7rem; color: var(--text-dim);"><?php echo date('M d, Y H:i', strtotime($node['completed_at'])); ?> UTC</div>
                            </div>
                            <div class="mono" style="color: var(--primary);">+<?php echo $node['bytes_reward']; ?> BYTES</div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        </main>
    </div>

    <script>
        lucide.createIcons();
        gsap.from(".profile-header", { duration: 1, y: 30, opacity: 0, ease: "power3.out" });
        gsap.from(".badge-card", { duration: 0.8, scale: 0.9, opacity: 0, stagger: 0.1, ease: "back.out(1.7)", delay: 0.5 });
    </script>
</body>
</html>
