<?php 
require_once '../includes/db.php'; 

if(!is_admin()) {
    header("Location: ../dashboard/");
    exit;
}

$users = $conn->query("SELECT u.*, r.name as rank_name FROM users u JOIN ranks r ON u.rank_id = r.id ORDER BY u.total_bytes DESC")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registry | Admin</title>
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
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3.5rem;">
                <div>
                    <h2 style="font-size: 2.25rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.02em;">Operative <span style="color: var(--primary);">Registry</span></h2>
                    <p style="color: var(--text-dim); font-weight: 500; margin-top: 0.25rem;">Manage platform users and access credentials.</p>
                </div>
                <div class="badge" style="padding: 0.75rem 1.5rem; background: var(--primary-glow); color: var(--primary); border-radius: 50px; border: 1.5px solid rgba(37,99,235,0.1); font-weight: 900;">
                    LIVE_UNITS: <?php echo count($users); ?>
                </div>
            </div>

            <div class="glass-card" style="background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 3rem; border-radius: 2rem;">
                <table class="premium-table">
                    <thead>
                        <tr style="color: var(--text-muted); font-size: 0.75rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase;">
                            <th style="padding: 1.25rem 1rem;">UNIT_ID</th>
                            <th>IDENTIFIER</th>
                            <th>RANK_STATUS</th>
                            <th>BYTES_REWARD</th>
                            <th>STREAK_VAL</th>
                            <th>ACCESS_LVL</th>
                            <th style="text-align: right;">PROTOCOLS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $u): ?>
                        <tr style="font-size: 0.95rem; border-bottom: 1px solid rgba(0,0,0,0.03); transition: 0.3s;" onmouseover="this.style.background='rgba(0,0,0,0.005)'" onmouseout="this.style.background='transparent'">
                            <td class="mono" style="color: var(--text-muted); font-weight: 800; padding: 1.5rem 1rem;">#00<?php echo $u['id']; ?></td>
                            <td>
                                <div style="font-weight: 900; color: var(--text-main);"><?php echo htmlspecialchars($u['username']); ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;"><?php echo htmlspecialchars($u['email']); ?></div>
                            </td>
                            <td><span style="color: var(--primary); font-size: 0.75rem; font-family: 'JetBrains Mono'; font-weight: 900; text-transform: uppercase; background: var(--primary-glow); padding: 5px 12px; border-radius: 8px; border: 1px solid rgba(37,99,235,0.1);"><?php echo $u['rank_name']; ?></span></td>
                            <td class="mono" style="font-weight: 900; color: var(--primary);"><?php echo number_format($u['total_bytes']); ?> B</td>
                            <td class="mono" style="font-weight: 900; color: var(--secondary);"><?php echo $u['current_streak']; ?>d</td>
                            <td>
                                <?php if($u['is_admin']): ?>
                                    <span style="color: var(--success); background: rgba(16, 185, 129, 0.1); padding: 5px 12px; border-radius: 8px; font-size: 0.7rem; font-weight: 900; display: inline-flex; align-items: center; gap: 0.5rem; border: 1.5px solid rgba(16,185,129,0.1);"><i data-lucide="shield" size="14"></i> OVERSEER</span>
                                <?php else: ?>
                                    <span style="color: var(--text-muted); background: #f8fafc; padding: 5px 12px; border-radius: 8px; font-size: 0.7rem; font-weight: 900; display: inline-flex; align-items: center; gap: 0.5rem; border: 1.5px solid rgba(0,0,0,0.05);"><i data-lucide="user" size="14"></i> OPERATIVE</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                                     <button onclick="grantBytes(<?php echo $u['id']; ?>)" title="Grant Bytes" style="background: #fff; border: 1.5px solid rgba(37,99,235,0.15); color: var(--primary); cursor: pointer; border-radius: 14px; width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; transition: 0.3s; box-shadow: 0 4px 10px rgba(37,99,235,0.05);" onmouseover="this.style.background='var(--primary)'; this.style.color='#fff'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#fff'; this.style.color='var(--primary)'; this.style.transform='translateY(0)'"><i data-lucide="plus-circle" size="20"></i></button>
                                    <button onclick="deleteUser(<?php echo $u['id']; ?>)" title="Exterminate" style="background: #fff; border: 1.5px solid rgba(239, 68, 68, 0.15); color: var(--danger); cursor: pointer; border-radius: 14px; width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; transition: 0.3s; box-shadow: 0 4px 10px rgba(239,68,68,0.05);" onmouseover="this.style.background='var(--danger)'; this.style.color='#fff'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#fff'; this.style.color='var(--danger)'; this.style.transform='translateY(0)'"><i data-lucide="trash-2" size="20"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
    lucide.createIcons();

    function grantBytes(userId) {
        const amount = prompt("MISSION_REWARD: Enter byte amount to grant to this operative:");
        if (!amount || isNaN(amount)) return;

        const formData = new FormData();
        formData.append('action', 'grant_bytes');
        formData.append('user_id', userId);
        formData.append('amount', amount);

        fetch('api/handler.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.success) location.reload();
            else alert(data.message);
        });
    }

    function deleteUser(userId) {
        if(!confirm('TERMINATION_PROTOCOL: Are you sure you want to exterminate this operative? This action is irreversible.')) return;
        
        const formData = new FormData();
        formData.append('action', 'delete_user');
        formData.append('user_id', userId);

        fetch('api/handler.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.success) location.reload();
            else alert(data.message);
        });
    }
    </script>
</body>
</html>
