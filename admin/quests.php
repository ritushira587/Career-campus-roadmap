<?php 
require_once '../includes/db.php'; 

if(!is_admin()) {
    header("Location: ../dashboard/");
    exit;
}

$quests = $conn->query("SELECT * FROM daily_quests ORDER BY expires_at DESC, id DESC")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Protocols | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
        .sidebar { width: 280px; min-height: 100vh; position: sticky; top: 0; background: #fff; border-right: 1px solid rgba(0,0,0,0.05); padding: 2rem 1rem; }
    </style>
</head>
<body style="background: #f8fafc;">

    <?php include 'includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include 'includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3.5rem;">
                <div>
                    <h2 style="font-size: 2.25rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.02em;">Daily <span style="color: var(--primary);">Protocols</span></h2>
                    <p style="color: var(--text-dim); font-weight: 500; margin-top: 0.25rem;">Configure recurring missions and engagement tasks.</p>
                </div>
                <button onclick="showModal('questModal')" class="neon-btn neon-btn-primary" style="padding: 0.8rem 2rem; border-radius: 50px; font-weight: 900; font-size: 0.9rem; box-shadow: 0 10px 20px var(--primary-glow);">
                    <i data-lucide="plus-circle"></i> ADD_PROTOCOL
                </button>
            </div>

            <!-- Add Quest Modal -->
            <div id="questModal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center;">
                <div class="glass-card" style="background: #fff; width: 500px; padding: 3rem; border-radius: 2rem; box-shadow: 0 30px 60px rgba(0,0,0,0.15);">
                    <h3 style="font-weight: 900; color: var(--text-main); margin-bottom: 2rem;">Add <span style="color: var(--primary);">Daily Mission</span></h3>
                    <form id="questForm">
                        <input type="hidden" name="action" value="add_quest">
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Mission Objective</label>
                            <input type="text" name="task" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;" placeholder="e.g. Complete 2 Knowledge Nodes">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
                            <div>
                                <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Reward Bytes</label>
                                <input type="number" name="reward_bytes" value="50" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Expiration Date</label>
                                <input type="date" name="expires_at" value="<?php echo date('Y-m-d'); ?>" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                            </div>
                        </div>
                        <div style="display: flex; gap: 1rem;">
                            <button type="button" onclick="hideModal('questModal')" style="flex: 1; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #fff; font-weight: 900; color: var(--text-dim); cursor: pointer;">ABORT</button>
                            <button type="submit" class="neon-btn neon-btn-primary" style="flex: 2; padding: 1rem; border-radius: 12px; font-weight: 900; font-size: 0.9rem;">INITIALIZE_QUEST</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="glass-card" style="background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 3rem; border-radius: 2rem;">
                <table class="premium-table">
                    <thead>
                        <tr style="color: var(--text-muted); font-size: 0.75rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase;">
                            <th style="padding: 1.25rem 1rem;">PROTOCOL_ID</th>
                            <th>OBJECTIVE</th>
                            <th>REWARD</th>
                            <th>EXPIRES</th>
                            <th style="text-align: right;">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($quests as $q): ?>
                        <tr style="font-size: 0.95rem; border-bottom: 1px solid rgba(0,0,0,0.03); transition: 0.3s;" onmouseover="this.style.background='rgba(0,0,0,0.005)'" onmouseout="this.style.background='transparent'">
                            <td class="mono" style="color: var(--text-muted); font-weight: 800; padding: 1.5rem 1rem;">#PRT_<?php echo $q['id']; ?></td>
                            <td style="font-weight: 900; color: var(--text-main);"><?php echo htmlspecialchars($q['task']); ?></td>
                            <td class="mono" style="font-weight: 900; color: var(--primary);"><?php echo $q['reward_bytes']; ?> B</td>
                            <td style="color: var(--text-dim); font-weight: 600;"><?php echo date('M d, Y', strtotime($q['expires_at'])); ?></td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                                    <button onclick="deleteQuest(<?php echo $q['id']; ?>)" title="Delete Protocol" style="background: #fff; border: 1.5px solid rgba(239, 68, 68, 0.1); color: var(--danger); cursor: pointer; border-radius: 12px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; transition: 0.3s;" onmouseover="this.style.background='rgba(239,68,68,0.05)'" onmouseout="this.style.background='#fff'"><i data-lucide="trash-2" size="18"></i></button>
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
    
    function showModal(id) {
        const modal = document.getElementById(id);
        modal.style.display = 'flex';
        gsap.fromTo(modal.children[0], { scale: 0.9, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.4, ease: "back.out(1.7)" });
    }

    function hideModal(id) {
        const modal = document.getElementById(id);
        gsap.to(modal.children[0], { scale: 0.9, opacity: 0, duration: 0.3, onComplete: () => { modal.style.display = 'none'; } });
    }

    document.getElementById('questForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch('api/handler.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                location.reload();
            } else {
                alert(data.message || 'MATRIX_FAILURE: Protocol initialization error.');
            }
        });
    });

    function deleteQuest(id) {
        if(!confirm('TERMINATION_PROTOCOL: Decommission this daily mission?')) return;
        
        const formData = new FormData();
        formData.append('action', 'delete_quest');
        formData.append('id', id);

        fetch('api/handler.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                location.reload();
            } else {
                alert(data.message || 'MATRIX_FAILURE: Protocol decommissioning error.');
            }
        });
    }
    </script>
</body>
</html>
