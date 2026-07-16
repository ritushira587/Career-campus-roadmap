<?php 
require_once '../includes/db.php'; 

if(!is_admin()) {
    header("Location: ../dashboard/");
    exit;
}

$badges = $conn->query("SELECT * FROM badges ORDER BY rarity DESC, name ASC")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Achievement Badges | Admin</title>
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
                    <h2 style="font-size: 2.25rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.02em;">Achievement <span style="color: var(--primary);">Badges</span></h2>
                    <p style="color: var(--text-dim); font-weight: 500; margin-top: 0.25rem;">Configure award criteria and visual assets for accolades.</p>
                </div>
                <button onclick="showAddModal()" class="neon-btn neon-btn-primary" style="padding: 0.8rem 2rem; border-radius: 50px; font-weight: 900; font-size: 0.9rem; box-shadow: 0 10px 20px var(--primary-glow);">
                    <i data-lucide="award"></i> FORGE_BADGE
                </button>
            </div>

            <!-- Badge Modal -->
            <div id="badgeModal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center;">
                <div class="glass-card" style="background: #fff; width: 500px; padding: 3rem; border-radius: 2rem; box-shadow: 0 30px 60px rgba(0,0,0,0.15);">
                    <h3 id="modalTitle" style="font-weight: 900; color: var(--text-main); margin-bottom: 2rem;">Forge <span style="color: var(--primary);">New Badge</span></h3>
                    <form id="badgeForm">
                        <input type="hidden" name="action" id="form_action" value="add_badge">
                        <input type="hidden" name="id" id="badge_id">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                            <div>
                                <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Rarity Level</label>
                                <select name="rarity" id="badge_rarity" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                                    <option value="common">Common</option>
                                    <option value="rare">Rare</option>
                                    <option value="epic">Epic</option>
                                    <option value="legendary">Legendary</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Icon Asset</label>
                                <input type="text" name="icon" id="badge_icon" placeholder="lucide-award" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                            </div>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Badge Name</label>
                            <input type="text" name="name" id="badge_name" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Unlocking Flavor Text</label>
                            <textarea name="description" id="badge_description" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600; min-height: 80px;"></textarea>
                        </div>

                        <div style="display: flex; gap: 1rem;">
                            <button type="button" onclick="hideModal('badgeModal')" style="flex: 1; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #fff; font-weight: 900; color: var(--text-dim); cursor: pointer;">ABORT</button>
                            <button type="submit" class="neon-btn neon-btn-primary" style="flex: 2; padding: 1rem; border-radius: 12px; font-weight: 900; font-size: 0.9rem;">SAVE_BADGE</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="grid-3">
                <?php foreach($badges as $b): ?>
                <div class="glass-card" style="background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 2.5rem; border-radius: 2rem; transition: 0.3s; text-align: center;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="background: var(--primary-glow); width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; border: 2px solid rgba(37,99,235,0.1);">
                        <i data-lucide="<?php echo str_replace('lucide-', '', ($b['icon'] ?: 'award')); ?>" style="color: var(--primary);" size="28"></i>
                    </div>
                    <span style="font-size: 0.65rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; padding: 4px 12px; border-radius: 50px; background: rgba(0,0,0,0.05); color: var(--text-dim); margin-bottom: 1rem; display: inline-block; filter: saturate(1.5);">
                        <?php echo $b['rarity']; ?>
                    </span>
                    <h3 style="font-weight: 900; color: var(--text-main); font-size: 1.25rem; margin-bottom: 0.75rem;"><?php echo htmlspecialchars($b['name']); ?></h3>
                    <p style="color: var(--text-dim); font-size: 0.85rem; line-height: 1.6; min-height: 60px;"><?php echo htmlspecialchars($b['description']); ?></p>
                    
                    <div style="display: flex; gap: 0.75rem; margin-top: 2rem; border-top: 1px solid rgba(0,0,0,0.03); padding-top: 1.5rem;">
                        <button onclick='editBadge(<?php echo json_encode($b); ?>)' style="flex: 1; background: #fff; border: 1.5px solid rgba(0,0,0,0.05); color: var(--text-dim); padding: 0.75rem; border-radius: 12px; font-weight: 800; font-size: 0.8rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem;" onmouseover="this.style.borderColor='var(--primary)'; this.style.color='var(--primary)'" onmouseout="this.style.borderColor='rgba(0,0,0,0.05)'; this.style.color='var(--text-dim)'">
                            <i data-lucide="edit-3" size="16"></i> MODIFY
                        </button>
                        <button onclick="deleteBadge(<?php echo $b['id']; ?>)" style="background: #fff; border: 1.5px solid rgba(239, 68, 68, 0.1); color: var(--danger); padding: 0.75rem; border-radius: 12px; display: flex; align-items: center; justify-content: center;" onmouseover="this.style.background='rgba(239,68,68,0.05)'" onmouseout="this.style.background='#fff'">
                            <i data-lucide="trash-2" size="18"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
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
        document.getElementById('form_action').value = 'add_badge';
        document.getElementById('modalTitle').innerHTML = 'Forge <span style="color: var(--primary);">New Badge</span>';
        document.getElementById('badgeForm').reset();
        showModal('badgeModal');
    }

    function editBadge(b) {
        document.getElementById('form_action').value = 'edit_badge';
        document.getElementById('modalTitle').innerHTML = 'Modify <span style="color: var(--primary);">Badge Assets</span>';
        document.getElementById('badge_id').value = b.id;
        document.getElementById('badge_name').value = b.name;
        document.getElementById('badge_description').value = b.description;
        document.getElementById('badge_icon').value = b.icon;
        document.getElementById('badge_rarity').value = b.rarity;
        showModal('badgeModal');
    }

    function deleteBadge(id) {
        if(!confirm('TERMINATION_PROTOCOL: Erase this achievement from the platform history?')) return;
        const formData = new FormData();
        formData.append('action', 'delete_badge');
        formData.append('id', id);
        
        fetch('api/handler.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.success) location.reload();
            else alert(data.message);
        });
    }

    document.getElementById('badgeForm').addEventListener('submit', function(e) {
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
