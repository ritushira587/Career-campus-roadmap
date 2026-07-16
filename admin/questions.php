<?php 
require_once '../includes/db.php'; 

if(!is_admin()) {
    header("Location: ../dashboard/");
    exit;
}

$questions = $conn->query("SELECT q.*, s.name as skill_name FROM questions q LEFT JOIN skills s ON q.skill_id = s.id ORDER BY s.name, q.id")->fetchAll();
$skills = $conn->query("SELECT id, name FROM skills ORDER BY name")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intelligence Queries | Admin</title>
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
                    <h2 style="font-size: 2.25rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.02em;">Intelligence <span style="color: var(--primary);">Queries</span></h2>
                    <p style="color: var(--text-dim); font-weight: 500; margin-top: 0.25rem;">Manage assessment protocols and validation questions.</p>
                </div>
                <button onclick="showAddModal()" class="neon-btn neon-btn-primary" style="padding: 0.8rem 2rem; border-radius: 50px; font-weight: 900; font-size: 0.9rem; box-shadow: 0 10px 20px var(--primary-glow);">
                    <i data-lucide="plus-circle"></i> ADD_QUERY
                </button>
            </div>

            <!-- Question Modal (Add/Edit) -->
            <div id="qModal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center;">
                <div class="glass-card" style="background: #fff; width: 650px; padding: 3rem; border-radius: 2rem; box-shadow: 0 30px 60px rgba(0,0,0,0.15); max-height: 90vh; overflow-y: auto;">
                    <h3 id="modalTitle" style="font-weight: 900; color: var(--text-main); margin-bottom: 2rem;">Add <span style="color: var(--primary);">Intelligence Query</span></h3>
                    <form id="qForm">
                        <input type="hidden" name="action" id="form_action" value="add_question">
                        <input type="hidden" name="id" id="q_id">
                        
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Target Knowledge Node</label>
                            <select name="skill_id" id="q_skill_id" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                                <option value="0">GENERAL_BOUNTY (Global)</option>
                                <?php foreach($skills as $s): ?>
                                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Question Prompt</label>
                            <textarea name="question" id="q_text" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600; min-height: 80px;"></textarea>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Options (JSON Array)</label>
                            <input type="text" name="options" id="q_options" placeholder='["Option 1", "Option 2", "Option 3", "Option 4"]' required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600; font-family: monospace; font-size: 0.8rem;">
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.5rem;">Correct Answer (Matches one option exactly)</label>
                            <input type="text" name="correct_answer" id="q_correct" required style="width: 100%; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #f8fafc; font-weight: 600;">
                        </div>

                        <div style="display: flex; gap: 1rem;">
                            <button type="button" onclick="hideModal('qModal')" style="flex: 1; padding: 1rem; border-radius: 12px; border: 1.5px solid rgba(0,0,0,0.05); background: #fff; font-weight: 900; color: var(--text-dim); cursor: pointer;">ABORT</button>
                            <button type="submit" class="neon-btn neon-btn-primary" style="flex: 2; padding: 1rem; border-radius: 12px; font-weight: 900; font-size: 0.9rem;">SAVE_QUERY</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="glass-card" style="background: #fff; box-shadow: var(--shadow-premium); border: 1px solid rgba(0,0,0,0.05); padding: 3rem; border-radius: 2rem;">
                <table class="premium-table">
                    <thead>
                        <tr style="color: var(--text-muted); font-size: 0.75rem; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase;">
                            <th style="padding: 1.25rem 1rem;">QUERY_ID</th>
                            <th>TARGET_NODE</th>
                            <th>CORE_QUESTION</th>
                            <th>TYPE</th>
                            <th style="text-align: right;">PROTOCOLS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($questions as $q): ?>
                        <tr style="font-size: 0.95rem; border-bottom: 1px solid rgba(0,0,0,0.03); transition: 0.3s;" onmouseover="this.style.background='rgba(0,0,0,0.005)'" onmouseout="this.style.background='transparent'">
                            <td class="mono" style="color: var(--text-muted); font-weight: 800; padding: 1.5rem 1rem;">#Q_<?php echo $q['id']; ?></td>
                            <td style="font-weight: 900; color: var(--primary); font-size: 0.85rem;"><?php echo htmlspecialchars($q['skill_name'] ?: 'BOUNTY_INTEL'); ?></td>
                            <td style="color: var(--text-main); font-weight: 700; max-width: 400px; line-height: 1.4;"><?php echo htmlspecialchars($q['question']); ?></td>
                            <td><span style="color: var(--text-muted); font-size: 0.7rem; font-weight: 900; text-transform: uppercase; background: #f1f5f9; padding: 5px 12px; border-radius: 8px; border: 1px solid rgba(0,0,0,0.05);"><?php echo $q['type']; ?></span></td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                                    <button onclick='editQuestion(<?php echo json_encode($q); ?>)' title="Modify Query" style="background: #fff; border: 1.5px solid rgba(0,0,0,0.05); color: var(--text-dim); cursor: pointer; border-radius: 12px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; transition: 0.3s;" onmouseover="this.style.borderColor='var(--primary)'; this.style.color='var(--primary)'" onmouseout="this.style.borderColor='rgba(0,0,0,0.05)'; this.style.color='var(--text-dim)'"><i data-lucide="edit-3" size="18"></i></button>
                                    <button onclick="deleteQuestion(<?php echo $q['id']; ?>)" title="Exterminate" style="background: #fff; border: 1.5px solid rgba(239, 68, 68, 0.1); color: var(--danger); cursor: pointer; border-radius: 12px; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; transition: 0.3s;" onmouseover="this.style.background='rgba(239,68,68,0.05)'" onmouseout="this.style.background='#fff'"><i data-lucide="trash-2" size="18"></i></button>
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
        document.getElementById('form_action').value = 'add_question';
        document.getElementById('modalTitle').innerHTML = 'Add <span style="color: var(--primary);">Intelligence Query</span>';
        document.getElementById('qForm').reset();
        showModal('qModal');
    }

    function editQuestion(q) {
        document.getElementById('form_action').value = 'edit_question';
        document.getElementById('modalTitle').innerHTML = 'Modify <span style="color: var(--primary);">Intelligence Query</span>';
        document.getElementById('q_id').value = q.id;
        document.getElementById('q_skill_id').value = q.skill_id || 0;
        document.getElementById('q_text').value = q.question;
        document.getElementById('q_options').value = q.options;
        document.getElementById('q_correct').value = q.correct_answer;
        showModal('qModal');
    }

    function deleteQuestion(id) {
        if(!confirm('TERMINATION_PROTOCOL: Erase this assessment query from the mainframe?')) return;
        const formData = new FormData();
        formData.append('action', 'delete_question');
        formData.append('id', id);
        
        fetch('api/handler.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.success) location.reload();
            else alert(data.message);
        });
    }

    document.getElementById('qForm').addEventListener('submit', function(e) {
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
