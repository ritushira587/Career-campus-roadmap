<?php 
require_once '../includes/db.php'; 

if(!is_admin()) {
    header("Location: ../dashboard/");
    exit;
}

$logs = $conn->query("SELECT l.*, u.username FROM activity_logs l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC LIMIT 50")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Logs | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
        .log-badge { font-size: 0.65rem; font-weight: 900; padding: 4px 10px; border-radius: 6px; text-transform: uppercase; }
        .type-earned { background: var(--primary-glow); color: var(--primary); }
        .type-streak { background: var(--secondary-glow); color: var(--secondary); }
        .type-rank { background: #fef3c7; color: #d97706; }
    </style>
</head>
<body style="background: #f8fafc;">

    <?php include 'includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include 'includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3.5rem;">
                <div>
                    <h2 style="font-size: 2.25rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.02em;">System <span style="color: var(--primary);">Logs</span></h2>
                    <p style="color: var(--text-dim); font-weight: 500; margin-top: 0.25rem;">Monitor real-time activities and system events across the mainframe.</p>
                </div>
                <button onclick="location.reload()" class="neon-btn neon-btn-outline" style="padding: 0.8rem 1.5rem; border-radius: 50px; font-weight: 900; font-size: 0.8rem;">
                    <i data-lucide="refresh-cw" size="16"></i> REFRESH_STREAM
                </button>
            </div>

            <div class="glass-card" style="background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 3rem; border-radius: 2rem;">
                <table class="premium-table">
                    <thead>
                        <tr style="color: var(--text-muted); font-size: 0.75rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase;">
                            <th style="padding: 1.25rem 1rem;">TIMESTAMP</th>
                            <th>OPERATIVE</th>
                            <th>EVENT_TYPE</th>
                            <th>DATA_VAL</th>
                            <th>PROTOCOL_DESC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($logs as $l): ?>
                        <tr style="font-size: 0.95rem; border-bottom: 1px solid rgba(0,0,0,0.03); transition: 0.3s;" onmouseover="this.style.background='rgba(0,0,0,0.005)'" onmouseout="this.style.background='transparent'">
                            <td class="mono" style="color: var(--text-muted); font-weight: 800; padding: 1.5rem 1rem;"><?php echo date('H:i:s M d', strtotime($l['created_at'])); ?></td>
                            <td style="font-weight: 900; color: var(--text-main);"><?php echo htmlspecialchars($l['username'] ?: 'SYSTEM_CORE'); ?></td>
                            <td>
                                <span class="log-badge <?php 
                                    if(strpos($l['type'], 'earned') !== false) echo 'type-earned';
                                    elseif(strpos($l['type'], 'streak') !== false) echo 'type-streak';
                                    else echo 'type-rank';
                                ?>">
                                    <?php echo str_replace('_', ' ', $l['type']); ?>
                                </span>
                            </td>
                            <td class="mono" style="font-weight: 900; color: var(--primary);"><?php echo $l['amount'] ? '+'.$l['amount'] : '--'; ?></td>
                            <td style="color: var(--text-dim); font-weight: 600;"><?php echo htmlspecialchars($l['description']); ?></td>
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
