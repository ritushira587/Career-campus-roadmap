<?php 
require_once '../includes/db.php'; 

if(!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $conn->prepare("SELECT u.*, r.name as rank_name FROM users u LEFT JOIN ranks r ON u.rank_id = r.id WHERE u.id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$company_id = $_GET['company_id'] ?? null;
$active_company = null;

if($company_id) {
    $stmt = $conn->prepare("SELECT * FROM companies WHERE id = ?");
    $stmt->execute([$company_id]);
    $active_company = $stmt->fetch();
}

$companies = $conn->query("SELECT * FROM companies ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Link | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        .comms-container {
            display: grid;
            grid-template-columns: 350px 1fr;
            height: calc(100vh - var(--header-height));
            background: #fff;
        }
        .contact-list {
            border-right: 1px solid var(--glass-border);
            overflow-y: auto;
            background: #f8fafc;
        }
        .contact-item {
            padding: 1.5rem;
            border-bottom: 1px solid var(--glass-border);
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .contact-item:hover {
            background: #f1f5f9;
        }
        .contact-item.active {
            background: #fff;
            border-right: 4px solid var(--primary);
            box-shadow: inset -5px 0 10px rgba(0,0,0,0.02);
        }
        .chat-window {
            display: flex;
            flex-direction: column;
            background: #ffffff;
            position: relative;
        }
        .message-bubble {
            max-width: 70%;
            padding: 1rem 1.5rem;
            border-radius: 1.25rem;
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
            line-height: 1.6;
            box-shadow: var(--shadow-premium);
        }
        .msg-user {
            align-self: flex-end;
            background: var(--primary);
            color: #fff;
            border-bottom-right-radius: 0.25rem;
            font-weight: 600;
        }
        .msg-management {
            align-self: flex-start;
            background: #f1f5f9;
            border: 1px solid var(--glass-border);
            color: var(--text-main);
            border-bottom-left-radius: 0.25rem;
        }
        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--success);
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.4);
        }
    </style>
</head>
<body>

    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; overflow: hidden;">
            <div class="comms-container">
                <div class="contact-list">
                    <div style="padding: 1.5rem; border-bottom: 1px solid var(--glass-border); background: #fff;">
                        <div style="font-size: 0.75rem; color: var(--text-dim); font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; display:flex; align-items:center; gap:0.5rem;">
                            <i data-lucide="users" size="14"></i> Executive Directory
                        </div>
                    </div>
                    <?php foreach($companies as $comp): ?>
                        <div class="contact-item <?php echo ($active_company && $active_company['id'] == $comp['id']) ? 'active' : ''; ?>" onclick="location.href='messages.php?company_id=<?php echo $comp['id']; ?>'">
                            <div style="width: 44px; height: 44px; background: #fff; border: 2px solid <?php echo $comp['color']; ?>; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: <?php echo $comp['color']; ?>; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                                <i data-lucide="building-2" size="22"></i>
                            </div>
                            <div style="flex:1;">
                                <div style="font-weight: 800; font-size: 0.95rem; color: var(--text-main);"><?php echo $comp['management_name']; ?></div>
                                <div style="font-size: 0.7rem; color: var(--text-dim); font-weight: 600;"><?php echo strtoupper($comp['name']); ?></div>
                            </div>
                            <div class="status-dot"></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="chat-window">
                    <?php if($active_company): ?>
                        <div style="padding: 1.25rem 2rem; border-bottom: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center; background: #fff; z-index: 10;">
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="width: 52px; height: 52px; background: #fff; border: 2.5px solid <?php echo $active_company['color']; ?>; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: <?php echo $active_company['color']; ?>; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                                    <i data-lucide="user" size="28"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 900; color: var(--text-main); font-size: 1.1rem;"><?php echo $active_company['management_name']; ?></div>
                                    <div style="font-size: 0.7rem; color: var(--primary); font-family: 'JetBrains Mono'; font-weight: 800;"><?php echo strtoupper($active_company['management_role']); ?> @ <?php echo strtoupper($active_company['name']); ?></div>
                                </div>
                            </div>
                            <div class="badge" style="background: var(--primary-glow); color: var(--primary); border: 1px solid rgba(37,99,235,0.2); font-weight: 900;">SECURE_TRANSCEIVER_ACTIVE</div>
                        </div>

                        <div id="message-flow" style="flex: 1; overflow-y: auto; padding: 2.5rem; display: flex; flex-direction: column; background: #fcfdfe;">
                            <div class="message-bubble msg-management">
                                "Operative <?php echo $user['username']; ?>, your progression parameters have triggered an executive alert. I've been monitoring your performance in our required stacks. What are your primary career objectives?"
                            </div>
                        </div>

                        <div style="padding: 1.5rem 2rem; border-top: 1px solid var(--glass-border); display: flex; gap: 1rem; background: #fff;">
                            <input type="text" id="comms-input" placeholder="Compose high-priority dispatch..." style="flex: 1; background: #f8fafc; border: 1px solid var(--glass-border); color: var(--text-main); padding: 1.1rem 1.75rem; border-radius: 14px; outline: none; transition: 0.3s; font-size: 0.95rem; font-weight: 500;" onfocus="this.style.borderColor='var(--primary)'; this.style.background='#fff'; this.style.boxShadow='0 0 0 4px var(--primary-glow)'" onblur="this.style.borderColor='var(--glass-border)'; this.style.background='#f8fafc'; this.style.boxShadow='none'">
                            <button onclick="sendComms()" class="neon-btn neon-btn-primary" style="padding: 0 2rem; border-radius: 14px;">
                                <i data-lucide="send" size="20"></i>
                            </button>
                        </div>
                    <?php else: ?>
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--text-muted); background: #f8fafc;">
                            <div style="width: 100px; height: 100px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-premium); margin-bottom: 2rem;">
                                <i data-lucide="message-square" size="48" style="color: var(--text-muted); opacity: 0.4;"></i>
                            </div>
                            <div style="font-weight: 900; font-size: 1.5rem; color: var(--text-main); letter-spacing: -0.02em;">Executive Uplink Required</div>
                            <p style="font-size: 1rem; margin-top: 0.5rem; color: var(--text-dim);">Select an industry leader to initialize secure comms.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        lucide.createIcons();
        
        const flow = document.getElementById('message-flow');
        if(flow) flow.scrollTop = flow.scrollHeight;

        async function sendComms() {
            const input = document.getElementById('comms-input');
            const content = input.value.trim();
            if(!content) return;

            // Add user bubble locally
            const userBubble = document.createElement('div');
            userBubble.className = 'message-bubble msg-user';
            userBubble.innerText = content;
            flow.appendChild(userBubble);
            
            input.value = '';
            flow.scrollTop = flow.scrollHeight;

            // Simulate Management response
            setTimeout(() => {
                const mgmtBubble = document.createElement('div');
                mgmtBubble.className = 'message-bubble msg-management';
                mgmtBubble.innerHTML = `<div style="font-size:0.7rem; color:var(--primary); margin-bottom:0.5rem;">[TRANSMISSION REPLAY]</div>"Understood. I've noted your query regarding ${content.substring(0, 20)}... I'm forwarding your dossier to our technical recruitment lead. Keep completing the Selection Tracks."`;
                flow.appendChild(mgmtBubble);
                flow.scrollTop = flow.scrollHeight;
                lucide.createIcons();
            }, 1500);

            // In actual implementation, we would POST to an API
        }
    </script>
</body>
</html>
