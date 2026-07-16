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

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bug Bounties | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .bounty-card {
            border-left: 4px solid var(--secondary);
            padding-left: 1.5rem;
            position: relative;
        }
        .bounty-card::after {
            content: 'HIGH PRIORITY';
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 0.625rem;
            background: var(--secondary-glow);
            color: var(--secondary);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-weight: 800;
        }
        .nav-sidebar { width: 250px; border-right: 1px solid var(--glass-border); height: calc(100vh - 80px); padding: 2rem; display: flex; flex-direction: column; gap: 1rem; }
        .nav-item { display: flex; align-items: center; gap: 0.75rem; color: var(--text-dim); text-decoration: none; padding: 0.75rem 1rem; border-radius: 0.5rem; transition: all 0.2s; }
        .nav-item:hover, .nav-item.active { background: rgba(34, 211, 238, 0.1); color: var(--primary); }
    </style>
</head>
<body>

    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 2rem;">
            <div style="margin-bottom: 3rem;">
                <h2 style="font-size: 2rem;">Active <span style="color: var(--secondary);">Bug Bounties</span></h2>
                <p style="color: var(--text-dim);">Rare opportunities to earn special currency. These are time-sensitive system glitches.</p>
            </div>

            <div style="display: flex; flex-direction: column; gap: 2rem;">
                <div class="glass-card bounty-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <h3 class="mono">CVE-2024-X: Memory Leak in Kernal</h3>
                            <p style="color: var(--text-dim); margin-top: 1rem; font-size: 0.875rem;">Identify the dangling pointer in the following C snippet and proposing a fix.</p>
                            <div style="margin-top: 1.5rem; display: flex; gap: 2rem;">
                                <div style="font-size: 0.75rem; color: var(--text-dim);">
                                    REWARD: <span style="color: var(--secondary); font-weight: 700;">50 bounties</span>
                                </div>
                                <div style="font-size: 0.75rem; color: var(--text-dim);">
                                    DIFFICULTY: <span style="color: var(--danger); font-weight: 700;">CRITICAL</span>
                                </div>
                            </div>
                        </div>
                        <button onclick="openChallenge(1)" class="neon-btn neon-btn-primary" style="background: var(--secondary); color: #fff; box-shadow: 0 0 15px var(--secondary-glow);">Deconstruct Bug</button>
                    </div>
                </div>

                <div class="glass-card bounty-card" style="border-left-color: var(--primary);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <h3 class="mono">STREAK_STABILIZER: 7 Day Sprint</h3>
                            <p style="color: var(--text-dim); margin-top: 1rem; font-size: 0.875rem;">Maintain a 7-day server uptime streak to earn a stabilizer reward.</p>
                            <div style="margin-top: 1.5rem; display: flex; gap: 2rem;">
                                <div style="font-size: 0.75rem; color: var(--text-dim);">
                                    REWARD: <span style="color: var(--secondary); font-weight: 700;">20 bounties</span>
                                </div>
                                <div style="font-size: 0.75rem; color: var(--text-dim);">
                                    PROGRESS: <span style="color: var(--primary); font-weight: 700;"><?php echo $user['current_streak']; ?> / 7 DAYS</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Challenge Modal -->
    <div id="challengeModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); backdrop-filter: blur(5px); z-index: 1000; align-items: center; justify-content: center;">
        <div class="glass-card" style="max-width: 500px; width: 90%;">
            <div id="challengeContent">
                <h3>Connecting to Mainframe...</h3>
            </div>
            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button onclick="submitChallenge()" class="neon-btn neon-btn-primary" style="background:var(--secondary)">Deconstruct</button>
                <button onclick="closeChallenge()" class="neon-btn neon-btn-outline">Abort</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        lucide.createIcons();
        let currentBountyId = null;

        async function openChallenge(id) {
            currentBountyId = id;
            const modal = document.getElementById('challengeModal');
            const content = document.getElementById('challengeContent');
            
            modal.style.display = 'flex';
            content.innerHTML = `<h3>Initializing Matrix...</h3><div class="mono animate-pulse" style="color: var(--secondary); margin-top:1rem;">DECRYPTING_BOUNTY_RESOURCES...</div>`;

            try {
                const response = await fetch(`../api/get_question.php?bounty_id=${id}`);
                const data = await response.json();

                if (data.success) {
                    const q = data.data;
                    let optionsHtml = q.options.map(opt => `
                        <label class="option-label" style="display: block; margin-top: 1rem; cursor: pointer;">
                            <input type="radio" name="bounty_answer" value="${opt}" style="display:none;">
                            <div class="glass-card option-card" style="padding: 1rem; border: 1px solid var(--glass-border); transition: 0.3s; border-radius:10px;">
                                ${opt}
                            </div>
                        </label>
                    `).join('');

                    content.innerHTML = `
                        <div class="badge" style="background:var(--secondary-glow); color:var(--secondary); margin-bottom:1rem;">BOUNTY_PROTOCOL</div>
                        <h3 style="margin-bottom:1.5rem;">${q.question}</h3>
                        <div id="optionsContainer">${optionsHtml}</div>
                    `;

                    document.querySelectorAll('.option-label').forEach(label => {
                        label.onclick = function() {
                            document.querySelectorAll('.option-card').forEach(c => {
                                c.style.borderColor = 'var(--glass-border)';
                                c.style.background = 'transparent';
                            });
                            const card = this.querySelector('.option-card');
                            card.style.borderColor = 'var(--secondary)';
                            card.style.background = 'rgba(232, 121, 249, 0.1)';
                            this.querySelector('input').checked = true;
                        };
                    });
                } else {
                    content.innerHTML = `<h3>Error</h3><p style="color:var(--danger)">${data.message}</p>`;
                }
            } catch (error) {
                content.innerHTML = `<h3>System Fault</h3><p style="color:var(--danger)">Connection to server lost.</p>`;
            }
        }

        function closeChallenge() {
            document.getElementById('challengeModal').style.display = 'none';
        }

        async function submitChallenge() {
            const selectedOption = document.querySelector('input[name="bounty_answer"]:checked');
            if (!selectedOption) {
                Swal.fire({ title: 'System Warning', text: 'Provide a solution signature to continue.', icon: 'warning', background: '#0a0a0c', color: '#fff' });
                return;
            }

            const btn = document.querySelector('#challengeModal .neon-btn-primary');
            btn.innerText = 'VERIFYING...';
            btn.disabled = true;

            try {
                const formData = new FormData();
                formData.append('bounty_id', currentBountyId);
                formData.append('answer', selectedOption.value);
                formData.append('action', 'solve_bounty');

                const response = await fetch('../api/bounty_handler.php', { method: 'POST', body: formData });
                const data = await response.json();

                if (data.success) {
                    closeChallenge();
                    await Swal.fire({
                        title: 'Bug Squashed!',
                        text: `System vulnerability patched. Reward: ${data.reward} Bounties`,
                        icon: 'success',
                        background: '#0a0a0c',
                        color: '#fff'
                    });
                    location.reload();
                } else {
                    Swal.fire({ title: 'Patch Failed', text: data.message, icon: 'error', background: '#0a0a0c', color: '#ef4444' });
                }
            } catch (error) {
                Swal.fire({ title: 'System Fault', text: 'Communication error.', icon: 'error' });
            } finally {
                btn.innerText = 'Deconstruct';
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>
