<?php 
require_once '../includes/db.php'; 

if(!is_admin()) {
    header("Location: ../dashboard/");
    exit;
}

$skills = $conn->query("SELECT s.*, t.name as tree_name FROM skills s JOIN skill_trees t ON s.tree_id = t.id ORDER BY t.name, s.id")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Management | Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
        .nav-item { display: flex; align-items: center; gap: 1rem; padding: 0.85rem 1.25rem; color: var(--text-dim); text-decoration: none; font-weight: 700; font-size: 0.9rem; border-radius: 12px; transition: 0.3s; margin-bottom: 0.25rem; }
        .nav-item:hover { background: rgba(0,0,0,0.02); color: var(--primary); }
        .nav-item.active { background: var(--primary-glow); color: var(--primary); }
        .sidebar { width: 280px; min-height: 100vh; position: sticky; top: 0; background: #fff; border-right: 1px solid rgba(0,0,0,0.05); padding: 2rem 1rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 2rem; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid var(--glass-border); }
    </style>
</head>
<body style="background: #f8fafc;">

    <?php include 'includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include 'includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3.5rem;">
                <div>
                    <h2 style="font-size: 2.25rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.02em;">Knowledge <span style="color: var(--primary);">Nodes</span></h2>
                    <p style="color: var(--text-dim); font-weight: 500; margin-top: 0.25rem;">Configure individual learning modules and reward distributions.</p>
                </div>
                <button onclick="showModal('skillModal')" class="neon-btn neon-btn-primary" style="padding: 0.8rem 2rem; border-radius: 50px; font-weight: 900; font-size: 0.9rem; box-shadow: 0 10px 20px var(--primary-glow);">
                    <i data-lucide="plus-circle"></i> INITIALIZE_NODE
                </button>
            </div>

            <!-- Add Skill Modal -->
            <div id="skillModal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center;">
                <div class="glass-card" style="background: #fff; width: 550px; padding: 3rem; border-radius: 2rem; box-shadow: 0 30px 60px rgba(0,0,0,0.15);">
                    <h3 style="font-weight: 900; color: var(--text-main); margin-bottom: 2rem;">Initialize <span style="color: var(--primary);">Knowledge Node</span></h3>
                    <form id="skillForm">
                        <input type="hidden" name="action" value="add_skill">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                            <div>
                                <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Target Specialization</label>
                                <select name="tree_id" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                                    <?php 
                                    foreach($trees as $t): ?>
                                        <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Byte Reward</label>
                                <input type="number" name="bytes_reward" value="100" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                            </div>
                        </div>
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Node Identifier (Name)</label>
                            <input type="text" name="name" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;" placeholder="e.g. Memory Management">
                        </div>
                        <div style="margin-bottom: 2rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Learning Objectives</label>
                            <textarea name="description" style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600; min-height: 80px;" placeholder="What will the operative master?"></textarea>
                        </div>
                        <div style="display: flex; gap: 1rem;">
                            <button type="button" onclick="hideModal('skillModal')" style="flex: 1; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #fff; font-weight: 900; color: var(--text-dim); cursor: pointer;">ABORT</button>
                            <button type="submit" class="neon-btn neon-btn-primary" style="flex: 2; padding: 1rem; border-radius: 12px; font-weight: 900; font-size: 0.9rem;">INITIALIZE_NODE</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Skill Modal -->
            <div id="editSkillModal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center;">
                <div class="glass-card" style="background: #fff; width: 550px; padding: 3rem; border-radius: 2rem; box-shadow: 0 30px 60px rgba(0,0,0,0.15);">
                    <h3 style="font-weight: 900; color: var(--text-main); margin-bottom: 2rem;">Modify <span style="color: var(--primary);">Knowledge Node</span></h3>
                    <form id="editSkillForm">
                        <input type="hidden" name="action" value="edit_skill">
                        <input type="hidden" name="id" id="edit_skill_id">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                            <div>
                                <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Target Specialization</label>
                                <select name="tree_id" id="edit_skill_tree_id" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                                    <?php foreach($trees as $t): ?>
                                        <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Byte Reward</label>
                                <input type="number" name="bytes_reward" id="edit_skill_reward" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                            </div>
                        </div>
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Node Identifier</label>
                            <input type="text" name="name" id="edit_skill_name" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                        </div>
                        <div style="margin-bottom: 2rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Educational Objectives</label>
                            <textarea name="description" id="edit_skill_description" style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600; min-height: 80px;"></textarea>
                        </div>
                        <div style="display: flex; gap: 1rem;">
                            <button type="button" onclick="hideModal('editSkillModal')" style="flex: 1; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #fff; font-weight: 900; color: var(--text-dim); cursor: pointer;">ABORT</button>
                            <button type="submit" class="neon-btn neon-btn-primary" style="flex: 2; padding: 1rem; border-radius: 12px; font-weight: 900; font-size: 0.9rem;">UPDATE_NODE</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="glass-card" style="background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 3rem; border-radius: 2rem;">
                <table class="premium-table">
                    <thead>
                        <tr style="color: var(--text-muted); font-size: 0.75rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase;">
                            <th style="padding: 1.25rem 1rem;">ARCHIVE_ID</th>
                            <th>NODE_IDENTIFIER</th>
                            <th>SPECIALIZATION</th>
                            <th>BYTE_VALUE</th>
                            <th>REQUISITE_ID</th>
                            <th style="text-align: right;">OPERATIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($skills as $s): ?>
                        <tr style="font-size: 0.95rem; border-bottom: 1px solid rgba(0,0,0,0.03); transition: 0.3s;" onmouseover="this.style.background='rgba(0,0,0,0.005)'" onmouseout="this.style.background='transparent'">
                            <td class="mono" style="color: var(--text-muted); font-weight: 800; padding: 1.5rem 1rem;">#SKL_<?php echo $s['id']; ?></td>
                            <td style="font-weight: 900; color: var(--text-main);"><?php echo htmlspecialchars($s['name']); ?></td>
                            <td><span style="color: var(--secondary); font-size: 0.7rem; font-weight: 900; text-transform: uppercase; background: var(--secondary-glow); padding: 5px 12px; border-radius: 8px; border: 1.5px solid rgba(0,0,0,0.05);"><?php echo $s['tree_name']; ?></span></td>
                            <td class="mono" style="font-weight: 900; color: var(--primary);"><?php echo $s['bytes_reward']; ?> B</td>
                            <td class="mono" style="color: var(--text-muted); font-size: 0.8rem;"><?php echo $s['parent_skill_id'] ?: 'N/A'; ?></td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                                    <button onclick='editSkill(<?php echo json_encode($s); ?>)' title="Modify Node" style="background: #fff; border: 1.5px solid rgba(0,0,0,0.05); color: var(--text-dim); cursor: pointer; border-radius: 12px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; transition: 0.3s;" onmouseover="this.style.borderColor='var(--primary)'; this.style.color='var(--primary)'" onmouseout="this.style.borderColor='rgba(0,0,0,0.05)'; this.style.color='var(--text-dim)'"><i data-lucide="edit-3" size="18"></i></button>
                                    <button onclick="deleteSkill(<?php echo $s['id']; ?>)" title="Exterminate" style="background: #fff; border: 1.5px solid rgba(239, 68, 68, 0.1); color: var(--danger); cursor: pointer; border-radius: 12px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; transition: 0.3s;" onmouseover="this.style.background='rgba(239,68,68,0.05)'" onmouseout="this.style.background='#fff'"><i data-lucide="trash-2" size="18"></i></button>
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

    function editSkill(skill) {
        document.getElementById('edit_skill_id').value = skill.id;
        document.getElementById('edit_skill_tree_id').value = skill.tree_id;
        document.getElementById('edit_skill_name').value = skill.name;
        document.getElementById('edit_skill_reward').value = skill.bytes_reward;
        document.getElementById('edit_skill_description').value = skill.description;
        showModal('editSkillModal');
    }

    function deleteSkill(id) {
        if(!confirm('TERMINATION_PROTOCOL: Permanently erase this knowledge node and all associated assessment data?')) return;
        const formData = new FormData();
        formData.append('action', 'delete_skill');
        formData.append('id', id);
        
        fetch('api/handler.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.success) location.reload();
            else alert(data.message);
        });
    }

    document.getElementById('skillForm').addEventListener('submit', handleForm);
    document.getElementById('editSkillForm').addEventListener('submit', handleForm);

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
