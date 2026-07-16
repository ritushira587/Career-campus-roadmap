<?php 
require_once '../includes/db.php'; 

if(!is_admin()) {
    header("Location: ../dashboard/");
    exit;
}

$ranks = $conn->query("SELECT * FROM ranks ORDER BY min_bytes ASC")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hierarchy Ranks | Admin</title>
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
                    <h2 style="font-size: 2.25rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.02em;">Hierarchy <span style="color: var(--primary);">Ranks</span></h2>
                    <p style="color: var(--text-dim); font-weight: 500; margin-top: 0.25rem;">Define progression thresholds and credential tiers.</p>
                </div>
                <button onclick="showAddModal()" class="neon-btn neon-btn-primary" style="padding: 0.8rem 2rem; border-radius: 50px; font-weight: 900; font-size: 0.9rem; box-shadow: 0 10px 20px var(--primary-glow);">
                    <i data-lucide="plus-circle"></i> ADD_RANK
                </button>
            </div>

            <!-- Rank Modal -->
            <div id="rankModal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center;">
                <div class="glass-card" style="background: #fff; width: 450px; padding: 3rem; border-radius: 2rem; box-shadow: 0 30px 60px rgba(0,0,0,0.15);">
                    <h3 id="modalTitle" style="font-weight: 900; color: var(--text-main); margin-bottom: 2rem;">Add <span style="color: var(--primary);">Hierarchy Rank</span></h3>
                    <form id="rankForm">
                        <input type="hidden" name="action" id="form_action" value="add_rank">
                        <input type="hidden" name="id" id="rank_id">
                        
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Rank Identifier</label>
                            <input type="text" name="name" id="rank_name" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Threshold (Min Bytes)</label>
                            <input type="number" name="min_bytes" id="rank_min" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Icon Asset (Lucide Name)</label>
                            <input type="text" name="icon" id="rank_icon" value="lucide-user" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                        </div>

                        <div style="display: flex; gap: 1rem;">
                            <button type="button" onclick="hideModal('rankModal')" style="flex: 1; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #fff; font-weight: 900; color: var(--text-dim); cursor: pointer;">ABORT</button>
                            <button type="submit" class="neon-btn neon-btn-primary" style="flex: 2; padding: 1rem; border-radius: 12px; font-weight: 900; font-size: 0.9rem;">SAVE_RANK</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="glass-card" style="background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 3rem; border-radius: 2rem;">
                <table class="premium-table">
                    <thead>
                        <tr style="color: var(--text-muted); font-size: 0.75rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase;">
                            <th style="padding: 1.25rem 1rem;">RANK_LVL</th>
                            <th>IDENTIFIER</th>
                            <th>MIN_BYTES_REQUIRED</th>
                            <th>ICON_ASSET</th>
                            <th style="text-align: right;">OPERATIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ranks as $index => $r): ?>
                        <tr style="font-size: 0.95rem; border-bottom: 1px solid rgba(0,0,0,0.03); transition: 0.3s;" onmouseover="this.style.background='rgba(0,0,0,0.005)'" onmouseout="this.style.background='transparent'">
                            <td class="mono" style="color: var(--text-muted); font-weight: 800; padding: 1.5rem 1rem;">LVL_0<?php echo $index + 1; ?></td>
                            <td style="font-weight: 900; color: var(--text-main);"><?php echo htmlspecialchars($r['name']); ?></td>
                            <td class="mono" style="font-weight: 900; color: var(--primary);"><?php echo number_format($r['min_bytes']); ?> B</td>
                            <td><i data-lucide="<?php echo str_replace('lucide-', '', $r['icon']); ?>" size="18" style="color: var(--text-dim);"></i></td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                                    <button onclick='editRank(<?php echo json_encode($r); ?>)' title="Modify Rank" style="background: #fff; border: 1.5px solid rgba(0,0,0,0.05); color: var(--text-dim); cursor: pointer; border-radius: 12px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; transition: 0.3s;" onmouseover="this.style.borderColor='var(--primary)'; this.style.color='var(--primary)'" onmouseout="this.style.borderColor='rgba(0,0,0,0.05)'; this.style.color='var(--text-dim)'"><i data-lucide="edit-3" size="18"></i></button>
                                    <button onclick="deleteRank(<?php echo $r['id']; ?>)" title="Decommission" style="background: #fff; border: 1.5px solid rgba(239, 68, 68, 0.1); color: var(--danger); cursor: pointer; border-radius: 12px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; transition: 0.3s;" onmouseover="this.style.background='rgba(239,68,68,0.05)'" onmouseout="this.style.background='#fff'"><i data-lucide="trash-2" size="18"></i></button>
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

    function showAddModal() {
        document.getElementById('form_action').value = 'add_rank';
        document.getElementById('modalTitle').innerHTML = 'Add <span style="color: var(--primary);">Hierarchy Rank</span>';
        document.getElementById('rankForm').reset();
        showModal('rankModal');
    }

    function editRank(r) {
        document.getElementById('form_action').value = 'edit_rank';
        document.getElementById('modalTitle').innerHTML = 'Modify <span style="color: var(--primary);">Hierarchy Rank</span>';
        document.getElementById('rank_id').value = r.id;
        document.getElementById('rank_name').value = r.name;
        document.getElementById('rank_min').value = r.min_bytes;
        document.getElementById('rank_icon').value = r.icon;
        showModal('rankModal');
    }

    function deleteRank(id) {
        if(!confirm('TERMINATION_PROTOCOL: Decommission this hierarchy tier? It will only work if no operatives are assigned.')) return;
        const formData = new FormData();
        formData.append('action', 'delete_rank');
        formData.append('id', id);
        
        fetch('api/handler.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.success) location.reload();
            else alert(data.message);
        });
    }

    document.getElementById('rankForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('api/handler.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.success) location.reload();
            else alert(data.message || 'MATRIX_FAILURE');
        });
    });
    </script>
</body>
</html>
