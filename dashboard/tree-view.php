<?php 
require_once '../includes/db.php'; 

if(!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: ../auth/login.php?error=Session invalid");
    exit;
}

$tree_id = $_GET['id'] ?? 1;
$stmt = $conn->prepare("SELECT * FROM skill_trees WHERE id = ?");
$stmt->execute([$tree_id]);
$tree = $stmt->fetch();

if(!$tree) {
    header("Location: skill-trees.php");
    exit;
}

// Fetch skills for this tree
$stmt = $conn->prepare("SELECT * FROM skills WHERE tree_id = ? ORDER BY id ASC");
$stmt->execute([$tree_id]);
$skills = $stmt->fetchAll();

// If no skills exist, insert some dummy ones for demonstration
if(empty($skills)) {
    $dummy_skills = [
        ['tree_id' => $tree_id, 'name' => 'Foundations of UI', 'description' => 'Semantic HTML and Modern CSS Box Model.', 'bytes' => 150],
        ['tree_id' => $tree_id, 'name' => 'Advanced Layouts', 'description' => 'Flexbox, Grid, and Responsive Mantras.', 'bytes' => 250],
        ['tree_id' => $tree_id, 'name' => 'Dynamic State', 'description' => 'Vanilla JS DOM manipulation and events.', 'bytes' => 400],
        ['tree_id' => $tree_id, 'name' => 'Architecture Patterns', 'description' => 'MVC, Observer, and Component patterns.', 'bytes' => 600],
    ];
    foreach($dummy_skills as $s) {
        $ins = $conn->prepare("INSERT INTO skills (tree_id, name, description, bytes_reward) VALUES (?, ?, ?, ?)");
        $ins->execute([$s['tree_id'], $s['name'], $s['description'], $s['bytes']]);
    }
    // Re-fetch
    $stmt->execute([$tree_id]);
    $skills = $stmt->fetchAll();
}

// Fetch user progress
$stmt = $conn->prepare("SELECT skill_id FROM user_progress WHERE user_id = ? AND status = 'completed'");
$stmt->execute([$_SESSION['user_id']]);
$completed_skills = $stmt->fetchAll(PDO::FETCH_COLUMN);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $tree['name']; ?> | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        .roadmap {
            position: relative;
            max-width: 600px;
            margin: 0 auto;
            padding: 4rem 0;
        }
        .roadmap::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(180deg, var(--primary), var(--secondary), transparent);
            transform: translateX(-50%);
            z-index: 0;
        }
        .node-container {
            position: relative;
            display: flex;
            justify-content: center;
            margin-bottom: 4rem;
            z-index: 1;
        }
        .node {
            width: 60px;
            height: 60px;
            background: var(--bg-deep);
            border: 2px solid var(--text-dim);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }
        .node.completed {
            border-color: var(--primary);
            background: var(--primary-glow);
            box-shadow: 0 0 20px var(--primary-glow);
            color: var(--primary);
        }
        .node:hover {
            transform: scale(1.1);
            border-color: var(--primary);
        }
        .node-info {
            position: absolute;
            width: 200px;
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            padding: 1rem;
            border-radius: 0.75rem;
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s;
            bottom: 80px;
            text-align: center;
        }
        .node:hover .node-info {
            opacity: 1;
            bottom: 70px;
        }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem; overflow-y: auto; height: calc(100vh - var(--header-height));">
            <header style="text-align: center; margin-bottom: 4rem;">
                <div class="badge"><?php echo $tree['name']; ?></div>
                <h2 style="font-size: 2.5rem; margin-top: 1rem;">Protocol Roadmap</h2>
                <p style="color: var(--text-dim);">Complete technical segments to advance your operational status.</p>
            </header>

            <div class="roadmap">
                <?php foreach($skills as $index => $skill): 
                    $is_completed = in_array($skill['id'], $completed_skills);
                ?>
                <div class="node-container">
                    <div class="node <?php echo $is_completed ? 'completed' : ''; ?>" onclick="openModule(<?php echo $skill['id']; ?>)">
                        <i data-lucide="<?php echo $is_completed ? 'check' : 'lock'; ?>"></i>
                        <div class="node-info">
                            <h4 style="font-size: 0.875rem;"><?php echo $skill['name']; ?></h4>
                            <p style="font-size: 0.625rem; color: var(--text-dim); margin-top: 0.5rem;"><?php echo $skill['description']; ?></p>
                            <div class="mono" style="font-size: 0.75rem; color: var(--primary); margin-top: 0.5rem;">+<?php echo $skill['bytes_reward']; ?> BYTES</div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
    </div>

    <!-- Simple Module Modal (Mockup) -->
    <div id="moduleModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); backdrop-filter: blur(5px); z-index: 1000; align-items: center; justify-content: center;">
        <div class="glass-card" style="max-width: 500px; width: 90%;">
            <div id="moduleContent">
                <h3>Initializing Node...</h3>
                <p style="color: var(--text-dim); margin: 1rem 0;">Connecting to the mainframe to retrieve learning data.</p>
                <div class="mono animate-pulse" style="color: var(--primary);">LOADING_RESOURCES...</div>
            </div>
            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button onclick="submitModule()" class="neon-btn neon-btn-primary">Complete Protocol</button>
                <button onclick="closeModule()" class="neon-btn neon-btn-outline">Abort</button>
            </div>
        </div>
    </div>

    <form id="progressForm" action="../api/progression_handler.php" method="POST" style="display: none;">
        <input type="hidden" name="skill_id" id="skill_id_input">
        <input type="hidden" name="action" value="complete_skill">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        lucide.createIcons();
        
        let currentSkillId = null;

        let protocolData = null;
        let currentQuestionIndex = 0;
        let userAnswers = {};

        async function openModule(id) {
            currentSkillId = id;
            currentQuestionIndex = 0;
            userAnswers = {};
            const modal = document.getElementById('moduleModal');
            const content = document.getElementById('moduleContent');
            const btnContainer = document.querySelector('#moduleModal div[style*="margin-top: 2rem"]');
            
            modal.style.display = 'flex';
            content.innerHTML = `
                <div style="text-align:center; padding: 2rem;">
                    <div class="mono animate-pulse" style="color: var(--primary);">ESTABLISHING_ENCRYPTED_STREAM...</div>
                    <p style="color: var(--text-dim); margin-top: 1rem;">Retrieving field documentation and media...</p>
                </div>
            `;
            btnContainer.style.display = 'none';

            try {
                const response = await fetch(`../api/get_question.php?skill_id=${id}`);
                const data = await response.json();

                if (data.success) {
                    protocolData = data.data;
                    showVideoPhase();
                } else {
                    content.innerHTML = `<h3 style="color:var(--danger)">Access Denied</h3><p>${data.message}</p>`;
                    btnContainer.style.display = 'flex';
                    btnContainer.innerHTML = `<button onclick="closeModule()" class="neon-btn neon-btn-outline">Close</button>`;
                }
            } catch (error) {
                content.innerHTML = `<h3 style="color:var(--danger)">System Fault</h3><p>Mainframe connection timeout.</p>`;
                btnContainer.style.display = 'flex';
            }
        }

        function showVideoPhase() {
            const content = document.getElementById('moduleContent');
            const btnContainer = document.querySelector('#moduleModal div[style*="margin-top: 2rem"]');
            
            content.innerHTML = `
                <div class="badge" style="margin-bottom:1rem; background: var(--primary-glow); color: var(--primary);">PHASE_01: MEDIA_INTEL</div>
                <h2 style="margin-bottom:1.5rem; font-size: 1.5rem;">${protocolData.skill_name} Briefing</h2>
                <div style="aspect-ratio: 16/9; width: 100%; background: #000; border-radius: 12px; overflow: hidden; border: 1px solid var(--glass-border);">
                    <iframe width="100%" height="100%" src="${protocolData.video_url}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
                <p style="margin-top: 1rem; color: var(--text-dim); font-size: 0.9rem;">Watch the intelligence briefing before proceeding to technical documentation.</p>
            `;
            
            btnContainer.style.display = 'flex';
            btnContainer.innerHTML = `
                <button onclick="showLearningPhase()" class="neon-btn neon-btn-primary">Study Documentation</button>
                <button onclick="closeModule()" class="neon-btn neon-btn-outline">Abort Protocol</button>
            `;
        }

        function showLearningPhase() {
            const content = document.getElementById('moduleContent');
            const btnContainer = document.querySelector('#moduleModal div[style*="margin-top: 2rem"]');
            
            content.innerHTML = `
                <div class="badge" style="margin-bottom:1rem; background: var(--primary-glow); color: var(--primary);">PHASE_02: TECHNICAL_STUDY</div>
                <h2 style="margin-bottom:1.5rem; font-size: 1.75rem;">${protocolData.skill_name}</h2>
                <div class="learning-body" style="line-height:1.6; color: rgba(255,255,255,0.85); max-height: 350px; overflow-y: auto; padding-right: 10px;">
                    ${protocolData.learning_content || '<p>No documentation found. Proceed to assessment.</p>'}
                </div>
            `;
            
            btnContainer.innerHTML = `
                <button onclick="showAssessmentPhase()" class="neon-btn neon-btn-primary">Initialize Quiz Sequence</button>
                <button onclick="showVideoPhase()" class="neon-btn neon-btn-outline">Review Media</button>
            `;
            
            gsap.from(".learning-body > *", { duration: 0.5, opacity: 0, x: -10, stagger: 0.1 });
        }

        function showAssessmentPhase() {
            const content = document.getElementById('moduleContent');
            const btnContainer = document.querySelector('#moduleModal div[style*="margin-top: 2rem"]');
            const q = protocolData.questions[currentQuestionIndex];
            
            let optionsHtml = JSON.parse(q.options).map(opt => `
                <label class="option-label" style="display: block; margin-top: 1rem; cursor: pointer;">
                    <input type="radio" name="node_answer" value="${opt}" style="display:none;" ${userAnswers[q.id] === opt ? 'checked' : ''}>
                    <div class="glass-card option-card" style="padding: 1rem; border: 1px solid ${userAnswers[q.id] === opt ? 'var(--secondary)' : 'var(--glass-border)'}; background: ${userAnswers[q.id] === opt ? 'rgba(232, 121, 249, 0.05)' : 'transparent'}; transition: 0.3s; border-radius:12px; display: flex; align-items: center; gap: 1rem;">
                        <div class="radio-circle" style="width:16px; height:16px; border: 2px solid ${userAnswers[q.id] === opt ? 'var(--secondary)' : 'var(--text-dim)'}; background: ${userAnswers[q.id] === opt ? 'var(--secondary)' : 'transparent'}; border-radius:50%;"></div>
                        <span>${opt}</span>
                    </div>
                </label>
            `).join('');

            content.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <div class="badge" style="margin: 0; background: var(--secondary-glow); color: var(--secondary);">PHASE_03: SECURITY_QUIZ [${currentQuestionIndex + 1}/${protocolData.questions.length}]</div>
                </div>
                <h3 style="margin-bottom:1.5rem; font-size: 1.1rem; line-height: 1.4;">${q.question}</h3>
                <div id="optionsContainer">${optionsHtml}</div>
            `;

            const isLast = currentQuestionIndex === protocolData.questions.length - 1;
            btnContainer.innerHTML = `
                ${isLast ? 
                    '<button onclick="finalizeAssessment()" class="neon-btn neon-btn-primary" style="background: var(--secondary); box-shadow: 0 0 15px var(--secondary-glow);">Finalize Protocol</button>' : 
                    '<button onclick="nextQuestion()" class="neon-btn neon-btn-primary">Next Signature</button>'
                }
                ${currentQuestionIndex > 0 ? 
                    '<button onclick="prevQuestion()" class="neon-btn neon-btn-outline">Previous</button>' : 
                    '<button onclick="showLearningPhase()" class="neon-btn neon-btn-outline">Review Notes</button>'
                }
            `;

            // Re-bind listeners
            document.querySelectorAll('.option-label').forEach(label => {
                label.onclick = function() {
                    const val = this.querySelector('input').value;
                    userAnswers[q.id] = val;
                    
                    document.querySelectorAll('.option-card').forEach(c => {
                        c.style.borderColor = 'var(--glass-border)';
                        c.style.background = 'transparent';
                        c.querySelector('.radio-circle').style.borderColor = 'var(--text-dim)';
                        c.querySelector('.radio-circle').style.background = 'transparent';
                    });
                    const card = this.querySelector('.option-card');
                    card.style.borderColor = 'var(--secondary)';
                    card.style.background = 'rgba(232, 121, 249, 0.05)';
                    card.querySelector('.radio-circle').style.borderColor = 'var(--secondary)';
                    card.querySelector('.radio-circle').style.background = 'var(--secondary)';
                    this.querySelector('input').checked = true;
                };
            });
        }

        function nextQuestion() {
            const q = protocolData.questions[currentQuestionIndex];
            if (!userAnswers[q.id]) {
                Swal.fire({ title: 'System Warning', text: 'Provide a solution signature for this segment before proceeding.', icon: 'warning', background: '#0a0a0c', color: '#fff' });
                return;
            }
            currentQuestionIndex++;
            showAssessmentPhase();
        }

        function prevQuestion() {
            currentQuestionIndex--;
            showAssessmentPhase();
        }

        async function finalizeAssessment() {
            const q = protocolData.questions[currentQuestionIndex];
            if (!userAnswers[q.id]) {
                Swal.fire({ title: 'System Warning', text: 'Provide the final solution signature.', icon: 'warning', background: '#0a0a0c', color: '#fff' });
                return;
            }

            const btn = document.querySelector('#moduleModal .neon-btn-primary');
            btn.innerText = 'VERIFYING_SEQUENCE...';
            btn.disabled = true;

            try {
                const formData = new FormData();
                formData.append('skill_id', currentSkillId);
                formData.append('action', 'complete_skill');
                
                // Nest answers object in FormData
                // PHP captures it correctly if sent as array-like fields
                for (const [qid, ans] of Object.entries(userAnswers)) {
                    formData.append(`answers[${qid}]`, ans);
                }

                const response = await fetch('../api/progression_handler.php', { method: 'POST', body: formData });
                const data = await response.json();

                if (data.success) {
                    closeModule();
                    await Swal.fire({
                        title: 'Protocol Mastered!',
                        text: `Sequence verified. Reward: ${data.reward} Bytes added to your registry.`,
                        icon: 'success',
                        background: '#0a0a0c',
                        color: '#fff'
                    });
                    location.reload();
                } else {
                    Swal.fire({ title: 'Sequence Fault', text: data.message, icon: 'error', background: '#0a0a0c', color: '#ef4444' });
                }
            } catch (error) {
                Swal.fire({ title: 'System Fault', text: 'Communication disrupted.', icon: 'error' });
            } finally {
                btn.innerText = 'Finalize Protocol';
                btn.disabled = false;
            }
        }

        function closeModule() {
            document.getElementById('moduleModal').style.display = 'none';
        }

        gsap.from(".node-container", { duration: 1, opacity: 0, y: 30, stagger: 0.2, ease: "power2.out" });
    </script>
</body>
</html>
