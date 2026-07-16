<?php
$current_page = basename($_SERVER['SCRIPT_NAME']);
?>
<aside class="sidebar">
    <div style="color: var(--text-muted); font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 1.25rem 0.75rem;">Mission Command</div>
    <a href="index.php" class="nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>"><i data-lucide="pie-chart"></i> Operations Base</a>
    <a href="analytics.php" class="nav-item <?php echo $current_page == 'analytics.php' ? 'active' : ''; ?>"><i data-lucide="line-chart"></i> Progress Insights</a>
    <a href="skill-trees.php" class="nav-item <?php echo ($current_page == 'skill-trees.php' || $current_page == 'tree-view.php') ? 'active' : ''; ?>"><i data-lucide="git-merge"></i> Skill Roadmaps</a>
    <a href="modules.php" class="nav-item <?php echo $current_page == 'modules.php' ? 'active' : ''; ?>"><i data-lucide="book-open"></i> Intel Dossier</a>
    
    <div style="margin-top: 2rem; color: var(--text-muted); font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 1.25rem 0.75rem;">Placement Ops</div>
    <a href="companies.php" class="nav-item <?php echo ($current_page == 'companies.php') ? 'active' : ''; ?>"><i data-lucide="building-2"></i> Partner Corps</a>
    <a href="messages.php" class="nav-item <?php echo $current_page == 'messages.php' ? 'active' : ''; ?>"><i data-lucide="message-square-quote"></i> Executive Comms</a>
    <a href="selection-courses.php" class="nav-item <?php echo $current_page == 'selection-courses.php' ? 'active' : ''; ?>"><i data-lucide="graduation-cap"></i> Selection Tracks</a>
    
    <div style="margin-top: 2rem; color: var(--text-muted); font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 1.25rem 0.75rem;">Operative Social</div>
    <a href="guilds.php" class="nav-item <?php echo $current_page == 'guilds.php' ? 'active' : ''; ?>"><i data-lucide="shield"></i> Guild Sector</a>
    <a href="leaderboard.php" class="nav-item <?php echo $current_page == 'leaderboard.php' ? 'active' : ''; ?>"><i data-lucide="award"></i> Hall of Records</a>
    
    <div style="margin-top: 2rem; color: var(--text-muted); font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 1.25rem 0.75rem;">Tactical Support</div>
    <a href="bounties.php" class="nav-item <?php echo $current_page == 'bounties.php' ? 'active' : ''; ?>"><i data-lucide="bug"></i> Security Bounties</a>
    <a href="profile.php" class="nav-item <?php echo $current_page == 'profile.php' ? 'active' : ''; ?>"><i data-lucide="user"></i> Operative Registry</a>

    <div style="margin-top: 2rem; color: var(--text-muted); font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 1.25rem 0.75rem;">General Intel</div>
    <a href="tech-news.php" class="nav-item <?php echo $current_page == 'tech-news.php' ? 'active' : ''; ?>"><i data-lucide="rss"></i> Tech Newsfeed</a>
</aside>

<!-- AI Chat Interface (Advanced Version) -->
<div id="ai-chat-shell" style="display: none; position: fixed; bottom: 30px; right: 30px; width: 400px; height: 550px; background: rgba(255, 255, 255, 0.9); border: 1px solid rgba(0,0,0,0.05); border-radius: 28px; flex-direction: column; z-index: 2000; box-shadow: 0 40px 80px -20px rgba(0,0,0,0.15); backdrop-filter: blur(30px); overflow: hidden;">
    <div style="padding: 1.5rem; border-bottom: 1px solid rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; background: #fff;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="position: relative;">
                <div style="width: 52px; height: 52px; background: var(--primary-glow); border: 2px solid var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 16px var(--primary-glow);">
                    <i data-lucide="user-check" style="color: var(--primary);" size="24"></i>
                </div>
                <div style="position: absolute; bottom: 2px; right: 2px; width: 14px; height: 14px; background: var(--success); border-radius: 50%; border: 3px solid #fff;"></div>
            </div>
            <div>
                <div style="font-weight: 900; font-size: 1.1rem; color: var(--text-main); letter-spacing: -0.01em;">Officer AVA</div>
                <div style="font-size: 0.7rem; color: var(--primary); font-family: 'JetBrains Mono'; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em;">Tactical_Intel_Unit</div>
            </div>
        </div>
        <button onclick="toggleChat()" style="background: rgba(0,0,0,0.03); border: none; color: var(--text-dim); cursor: pointer; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.3s;" onmouseover="this.style.background='var(--danger-glow)'; this.style.color='var(--danger)'" onmouseout="this.style.background='rgba(0,0,0,0.03)'; this.style.color='var(--text-dim)'">
            <i data-lucide="x" size="20"></i>
        </button>
    </div>
    
    <div id="chat-messages" style="flex: 1; overflow-y: auto; padding: 1.5rem; display: flex; flex-direction: column; gap: 1.25rem; background: #f8fafc;">
        <div style="background: #fff; padding: 1rem 1.25rem; border-radius: 12px 12px 12px 0; align-self: flex-start; max-width: 85%; font-size: 0.85rem; line-height: 1.5; border: 1px solid var(--glass-border); box-shadow: var(--shadow-premium); color: var(--text-main);">
            "Declassified Operational Support established. Operative <?php echo htmlspecialchars($user['username']); ?>, select a protocol to begin intelligence retrieval."
        </div>
        
        <div id="chat-options" style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem;">
            <button onclick="handleProtocol('ROADMAPS')" class="badge" style="cursor: pointer; transition: 0.2s; border-color: var(--primary); color: var(--primary);">[PROTOCOL: ROADMAPS]</button>
            <button onclick="handleProtocol('RECRUITMENT')" class="badge" style="cursor: pointer; transition: 0.2s; border-color: var(--secondary); color: var(--secondary);">[PROTOCOL: RECRUITMENT]</button>
            <button onclick="handleProtocol('GUILDS')" class="badge" style="cursor: pointer; transition: 0.2s; border-color: var(--success); color: var(--success);">[PROTOCOL: GUILDS]</button>
            <button onclick="handleProtocol('ANALYTICS')" class="badge" style="cursor: pointer; transition: 0.2s; border-color: var(--warning); color: var(--warning);">[PROTOCOL: ANALYTICS]</button>
            <button onclick="handleProtocol('NEWS')" class="badge" style="cursor: pointer; transition: 0.2s; border-color: var(--accent); color: var(--accent);">[PROTOCOL: NEWS_FEED]</button>
        </div>
    </div>

    <div style="padding: 1.5rem; background: #fff; border-top: 1px solid var(--glass-border);">
        <div style="display: flex; gap: 0.75rem; background: #f1f5f9; padding: 0.5rem; border-radius: 16px; border: 1px solid var(--glass-border);">
            <input type="text" id="chat-input" placeholder="Manual override disabled. Use protocols." disabled style="flex: 1; background: none; border: none; color: var(--text-muted); padding: 0.75rem 1rem; font-size: 0.9rem; outline: none; cursor: not-allowed;">
            <button style="background: var(--text-muted); border: none; width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; cursor: not-allowed; opacity: 0.5;">
                <i data-lucide="lock" size="18"></i>
            </button>
        </div>
    </div>
</div>

<script>
function toggleChat() {
    const shell = document.getElementById('ai-chat-shell');
    const ping = document.getElementById('mentor-ping');
    const isOpen = shell.style.display === 'flex';
    
    shell.style.display = isOpen ? 'none' : 'flex';
    if(ping) ping.style.display = 'none';
    
    if(!isOpen) {
        gsap.from("#ai-chat-shell", { duration: 0.5, y: 30, opacity: 0, scale: 0.95, ease: "back.out(1.7)" });
    }
}

const protocols = {
    'ROADMAPS': {
        msg: "Retrieved Skill Roadmaps: You are currently enrolled in the 'Systems Architect' track. Node completion: 2/25. Highly recommended: 'Advanced PHP Security' module.",
        next: ['View Roadmaps', 'Check Progress']
    },
    'RECRUITMENT': {
        msg: "Live Recruitment Feed: Anandhish Tech is scouting for elite operatives with 'Security Sentinel' clearance. High-priority bounty: 500 Z.",
        next: ['Contact Executives', 'View Partner Corps']
    },
    'GUILDS': {
        msg: "Guild Sector Ops: Elite squads 'Null Pointers' and 'Kernel Panic' are currently recruiting. Collaboration yields 1.5x Byte multiplier.",
        next: ['Browse Guilds', 'Team Stats']
    },
    'ANALYTICS': {
        msg: "Dossier Analytics: Your current percentile is Top 12% globally. Trajectory suggests Rank Promotion in approx. 1,200 Bytes.",
        next: ['Full Terminal View', 'Badge Registry']
    },
    'NEWS': {
        msg: "Global Intel: 3 new declassified reports on 'Neural-Symbolic Reasoning' and 'PHP 8.4 Security Hooks'.",
        next: ['Open Intel Feed', 'General Section']
    }
};

function handleProtocol(type) {
    const container = document.getElementById('chat-messages');
    const options = document.getElementById('chat-options');
    
    // Disable previous options
    options.style.opacity = '0.3';
    options.style.pointerEvents = 'none';

    // Show User Selection
    container.innerHTML += `
        <div style="background: var(--primary); color: #fff; padding: 1rem 1.5rem; border-radius: 18px 18px 0 18px; align-self: flex-end; max-width: 85%; font-size: 0.85rem; font-weight: 800; box-shadow: 0 8px 20px var(--primary-glow); margin-bottom: 0.5rem;">
            Protocol Initialized: ${type}
        </div>
    `;
    container.scrollTop = container.scrollHeight;

    // Simulate thinking state
    const thinkingId = 'thinking-' + Date.now();
    container.innerHTML += `
        <div id="${thinkingId}" style="background: #fff; padding: 0.75rem 1rem; border-radius: 12px; align-self: flex-start; font-size: 0.75rem; color: var(--text-dim); display: flex; align-items: center; gap: 0.5rem; border: 1px solid var(--glass-border);">
            <div class="animate-pulse">DECRYPTING_AVA_INTEL...</div>
        </div>
    `;
    container.scrollTop = container.scrollHeight;

    setTimeout(() => {
        document.getElementById(thinkingId).remove();
        const data = protocols[type];
        
        container.innerHTML += `
            <div style="background: #fff; padding: 1rem 1.25rem; border-radius: 12px 12px 12px 0; align-self: flex-start; max-width: 85%; font-size: 0.85rem; line-height: 1.5; border: 1px solid var(--glass-border); box-shadow: var(--shadow-premium); color: var(--text-main);">
                ${data.msg}
            </div>
        `;
        
        // Re-enable options
        options.style.opacity = '1';
        options.style.pointerEvents = 'auto';
        
        container.scrollTop = container.scrollHeight;
        lucide.createIcons();
    }, 1000);
}

// Show a notification after 8 seconds
setTimeout(() => {
    const ping = document.getElementById('mentor-ping');
    const shell = document.getElementById('ai-chat-shell');
    if(ping && (!shell || shell.style.display === 'none')) {
        ping.style.display = 'block';
    }
}, 8000);
</script>
