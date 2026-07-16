<?php 
require_once '../includes/db.php'; 

if(!is_admin()) {
    header("Location: ../dashboard/");
    exit;
}

// Stats
$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_bytes = $conn->query("SELECT SUM(total_bytes) FROM users")->fetchColumn() ?? 0;
$recent_users = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Mainframe | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include 'includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
                <div>
                    <h2 style="font-size: 2.25rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.02em;">Mainframe <span style="color: var(--primary);">Metrics</span></h2>
                    <p style="color: var(--text-dim); font-weight: 500; margin-top: 0.25rem;">Real-time platform operational analytics.</p>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <div class="badge" style="background: var(--success-glow); color: var(--success); border-color: rgba(16, 185, 129, 0.1); padding: 0.6rem 1.25rem;">System Online</div>
                </div>
            </div>

            <div class="grid-3" style="gap: 2rem;">
                <div class="glass-card" style="background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 2.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div>
                            <h4 style="color: var(--text-dim); font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em;">TOTAL OPERATIVES</h4>
                            <div class="mono" style="font-size: 3rem; margin-top: 1rem; font-weight: 900; color: var(--primary);"><?php echo $total_users; ?></div>
                        </div>
                        <div style="background: var(--primary-glow); padding: 1rem; border-radius: 16px;">
                            <i data-lucide="users" style="color: var(--primary);" size="24"></i>
                        </div>
                    </div>
                </div>
                <div class="glass-card" style="background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 2.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div>
                            <h4 style="color: var(--text-dim); font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em;">BYTES DISTRIBUTED</h4>
                            <div class="mono" style="font-size: 3rem; margin-top: 1rem; font-weight: 900; color: var(--secondary);"><?php echo number_format($total_bytes); ?></div>
                        </div>
                        <div style="background: var(--secondary-glow); padding: 1rem; border-radius: 16px;">
                            <i data-lucide="database" style="color: var(--secondary);" size="24"></i>
                        </div>
                    </div>
                </div>
                <div class="glass-card" style="background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 2.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div>
                            <h4 style="color: var(--text-dim); font-size: 0.8rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em;">SYSTEM UPTIME</h4>
                            <div class="mono" style="font-size: 3rem; margin-top: 1rem; font-weight: 900; color: var(--success);">99.9%</div>
                        </div>
                        <div style="background: var(--success-glow); padding: 1rem; border-radius: 16px;">
                            <i data-lucide="zap" style="color: var(--success);" size="24"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-card" style="margin-top: 3.5rem; background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 3rem; border-radius: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
                    <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--text-main);">Recent User Initializations</h3>
                    <a href="users.php" class="neon-btn neon-btn-outline" style="font-size: 0.8rem; padding: 0.6rem 1.5rem; border-radius: 50px;">Access User Registry</a>
                </div>
                
                <table class="premium-table">
                    <thead>
                        <tr style="color: var(--text-muted); font-size: 0.75rem; font-weight: 800; letter-spacing: 0.1em;">
                            <th style="padding: 1.25rem 1rem;">OPERATIVE_ID</th>
                            <th>IDENTIFIER</th>
                            <th>CREDENTIAL_EMAIL</th>
                            <th>KNOWLEDGE_BYTES</th>
                            <th>TIMESTAMP</th>
                            <th style="text-align: right;">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_users as $u): ?>
                        <tr style="font-size: 0.95rem; border-bottom: 1px solid rgba(0,0,0,0.02); transition: 0.3s;" onmouseover="this.style.background='rgba(0,0,0,0.01)'" onmouseout="this.style.background='transparent'">
                            <td class="mono" style="color: var(--text-muted); padding: 1.5rem 1rem; font-weight: 800;">#00<?php echo $u['id']; ?></td>
                            <td style="font-weight: 800; color: var(--text-main);"><?php echo htmlspecialchars($u['username']); ?></td>
                            <td style="color: var(--text-dim); font-weight: 500;"><?php echo htmlspecialchars($u['email']); ?></td>
                            <td class="mono" style="color: var(--primary); font-weight: 900;"><?php echo number_format($u['total_bytes']); ?> B</td>
                            <td style="color: var(--text-dim); font-size: 0.85rem;"><?php echo date('M d, H:i', strtotime($u['created_at'])); ?></td>
                            <td style="text-align: right;">
                                <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: var(--success); border-radius: 6px; font-size: 0.65rem; padding: 0.4rem 0.8rem; border: none; font-weight: 900;">ACTIVE_NODE</span>
                            </td>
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
