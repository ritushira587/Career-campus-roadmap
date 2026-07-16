<?php 
require_once '../includes/db.php'; 

if(!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all users ranked by bytes
$rankings = $conn->query("SELECT u.username, u.total_bytes, u.current_streak, r.name as rank_name 
                         FROM users u 
                         LEFT JOIN ranks r ON u.rank_id = r.id 
                         ORDER BY total_bytes DESC LIMIT 50")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Rankings | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .nav-sidebar { width: 250px; border-right: 1px solid var(--glass-border); height: calc(100vh - 80px); padding: 2rem; display: flex; flex-direction: column; gap: 0.5rem; }
        .nav-item { display: flex; align-items: center; gap: 0.75rem; color: var(--text-dim); text-decoration: none; padding: 0.75rem 1rem; border-radius: 0.5rem; transition: all 0.2; font-size: 0.9rem; }
        .nav-item:hover, .nav-item.active { background: rgba(34, 211, 238, 0.1); color: var(--primary); }
        
        table { width: 100%; border-collapse: collapse; color: var(--text-main); }
        th { text-align: left; padding: 1rem; color: var(--text-dim); font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid var(--glass-border); }
        td { padding: 1.25rem 1rem; border-bottom: 1px solid var(--glass-border); }
        
        .rank-badge { width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 800; }
        .rank-1 { background: #fbbf24; color: #000; box-shadow: 0 0 15px #fbbf24; }
        .rank-2 { background: #94a3b8; color: #000; }
        .rank-3 { background: #b45309; color: #000; }
    </style>
</head>
<body>

    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem; overflow-y: auto; height: calc(100vh - var(--header-height));">
            <div style="margin-bottom: 3rem;">
                <h2 style="font-size: 2.5rem; font-weight: 800; letter-spacing: -0.03em;">Global <span style="color: var(--primary);">Hall of Records</span></h2>
                <p style="color: var(--text-dim); font-size: 1.1rem;">Top operatives currently synchronized with the mainframe.</p>
            </div>

            <div class="glass-card" style="padding: 1.5rem;">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Operative</th>
                            <th>Status</th>
                            <th>Uptime</th>
                            <th style="text-align: right;">Total Accumulated Bytes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($rankings as $idx => $entry): 
                            $pos = $idx + 1;
                        ?>
                        <tr <?php echo ($entry['username'] === $user['username']) ? 'style="background: rgba(34, 211, 238, 0.05);"' : ''; ?>>
                            <td>
                                <?php if($pos <= 3): ?>
                                    <div class="rank-badge rank-<?php echo $pos; ?>"><?php echo $pos; ?></div>
                                <?php else: ?>
                                    <span class="mono" style="color: var(--text-dim); padding-left: 0.5rem;"><?php echo $pos; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                                    <?php echo htmlspecialchars($entry['username']); ?>
                                    <?php if($entry['username'] === $user['username']): ?>
                                        <span class="badge" style="margin: 0; font-size: 0.6rem; padding: 2px 6px;">YOU</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><span class="mono" style="font-size: 0.8rem; color: var(--primary);"><?php echo $entry['rank_name']; ?></span></td>
                            <td><span style="font-size: 0.85rem; color: var(--success);"><i data-lucide="server" size="12"></i> <?php echo $entry['current_streak']; ?>d</span></td>
                            <td style="text-align: right;"><span class="mono" style="font-weight: 700; color: var(--primary);"><?php echo number_format($entry['total_bytes']); ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>
