<?php 
require_once '../includes/db.php'; 

if(!is_admin()) {
    header("Location: ../dashboard/");
    exit;
}

$trees = $conn->query("SELECT * FROM skill_trees ORDER BY id ASC")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Specializations | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
        .nav-item { display: flex; align-items: center; gap: 1rem; padding: 0.85rem 1.25rem; color: var(--text-dim); text-decoration: none; font-weight: 700; font-size: 0.9rem; border-radius: 12px; transition: 0.3s; margin-bottom: 0.25rem; }
        .nav-item:hover { background: rgba(0,0,0,0.02); color: var(--primary); }
        .nav-item.active { background: var(--primary-glow); color: var(--primary); }
        .nav-item i { width: 18px; height: 18px; }
        .sidebar { width: 280px; min-height: 100vh; position: sticky; top: 0; }
    </style>
</head>
<body style="background: #f8fafc;">

    <?php include 'includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include 'includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3.5rem;">
                <div>
                    <h2 style="font-size: 2.25rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.02em;">Content <span style="color: var(--primary);">Specializations</span></h2>
                    <p style="color: var(--text-dim); font-weight: 500; margin-top: 0.25rem;">Manage primary knowledge trajectories and educational paths.</p>
                </div>
                <button onclick="showModal('treeModal')" class="neon-btn neon-btn-primary" style="padding: 0.8rem 2rem; border-radius: 50px; font-weight: 900; font-size: 0.9rem; box-shadow: 0 10px 20px var(--primary-glow);">
                    <i data-lucide="plus-circle"></i> NEW_SPECIALIZATION
                </button>
            </div>

            <!-- Add Tree Modal -->
            <div id="treeModal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center;">
                <div class="glass-card" style="background: #fff; width: 500px; padding: 3rem; border-radius: 2rem; box-shadow: 0 30px 60px rgba(0,0,0,0.15);">
                    <h3 style="font-weight: 900; color: var(--text-main); margin-bottom: 2rem;">Initialize <span style="color: var(--primary);">Specialization</span></h3>
                    <form id="treeForm">
                        <input type="hidden" name="action" value="add_tree">
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Trajectory Name</label>
                            <input type="text" name="name" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;" placeholder="e.g. Systems Architect">
                        </div>
                        <div style="margin-bottom: 2rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Mission Description</label>
                            <textarea name="description" style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600; min-height: 100px;" placeholder="Define the educational trajectory..."></textarea>
                        </div>
                        <div style="display: flex; gap: 1rem;">
                            <button type="button" onclick="hideModal('treeModal')" style="flex: 1; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #fff; font-weight: 900; color: var(--text-dim); cursor: pointer;">ABORT</button>
                            <button type="submit" class="neon-btn neon-btn-primary" style="flex: 2; padding: 1rem; border-radius: 12px; font-weight: 900; font-size: 0.9rem;">INITIALIZE_PATH</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Tree Modal -->
            <div id="editTreeModal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center;">
                <div class="glass-card" style="background: #fff; width: 500px; padding: 3rem; border-radius: 2rem; box-shadow: 0 30px 60px rgba(0,0,0,0.15);">
                    <h3 style="font-weight: 900; color: var(--text-main); margin-bottom: 2rem;">Modify <span style="color: var(--primary);">Specialization</span></h3>
                    <form id="editTreeForm">
                        <input type="hidden" name="action" value="edit_tree">
                        <input type="hidden" name="id" id="edit_tree_id">
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Trajectory Name</label>
                            <input type="text" name="name" id="edit_tree_name" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                        </div>
                        <div style="margin-bottom: 2rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Mission Description</label>
                            <textarea name="description" id="edit_tree_description" style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600; min-height: 100px;"></textarea>
                        </div>
                        <div style="display: flex; gap: 1rem;">
                            <button type="button" onclick="hideModal('editTreeModal')" style="flex: 1; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #fff; font-weight: 900; color: var(--text-dim); cursor: pointer;">ABORT</button>
                            <button type="submit" class="neon-btn neon-btn-primary" style="flex: 2; padding: 1rem; border-radius: 12px; font-weight: 900; font-size: 0.9rem;">UPDATE_PATH</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="grid-3">
                <?php foreach($trees as $t): ?>
                <div class="glass-card" style="background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 2.5rem; border-radius: 2rem; transition: 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="background: var(--primary-glow); width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                        <i data-lucide="git-branch" style="color: var(--primary);"></i>
                    </div>
                    <h3 style="font-weight: 900; color: var(--text-main); font-size: 1.25rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($t['name']); ?></h3>
                    <p style="color: var(--text-dim); font-size: 0.9rem; line-height: 1.6; min-height: 80px;"><?php echo htmlspecialchars($t['description']); ?></p>
                    
                    <div style="display: flex; gap: 0.75rem; margin-top: 2rem; border-top: 1px solid rgba(0,0,0,0.03); padding-top: 1.5rem;">
                        <button onclick='editTree(<?php echo json_encode($t); ?>)' style="flex: 1; background: #fff; border: 1.5px solid rgba(0,0,0,0.05); color: var(--text-dim); padding: 0.75rem; border-radius: 12px; font-weight: 800; font-size: 0.8rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem;" onmouseover="this.style.borderColor='var(--primary)'; this.style.color='var(--primary)'" onmouseout="this.style.borderColor='rgba(0,0,0,0.05)'; this.style.color='var(--text-dim)'">
                            <i data-lucide="edit-3" size="16"></i> MODIFY
                        </button>
                        <button onclick="deleteTree(<?php echo $t['id']; ?>)" style="background: #fff; border: 1.5px solid rgba(239, 68, 68, 0.1); color: var(--danger); padding: 0.75rem; border-radius: 12px; display: flex; align-items: center; justify-content: center;" onmouseover="this.style.background='rgba(239,68,68,0.05)'" onmouseout="this.style.background='#fff'">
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

    function editTree(tree) {
        document.getElementById('edit_tree_id').value = tree.id;
        document.getElementById('edit_tree_name').value = tree.name;
        document.getElementById('edit_tree_description').value = tree.description;
        showModal('editTreeModal');
    }

    function deleteTree(id) {
        if(!confirm('TERMINATION_PROTOCOL: Erase this specialization? It will only work if it has no active nodes.')) return;
        const formData = new FormData();
        formData.append('action', 'delete_tree');
        formData.append('id', id);
        
        fetch('api/handler.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.success) location.reload();
            else alert(data.message);
        });
    }

    document.getElementById('treeForm').addEventListener('submit', handleForm);
    document.getElementById('editTreeForm').addEventListener('submit', handleForm);

    function handleForm(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('api/handler.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.success) location.reload();
            else alert(data.message || 'MATRIX_FAILURE');
        });
    }
    </script>
</body>
</html>
