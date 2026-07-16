<nav style="background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(0,0,0,0.05); padding: 1rem 3rem;">
    <div style="display: flex; align-items: center; gap: 3rem;">
        <div class="logo">
            <i data-lucide="terminal" style="color: var(--primary);"></i>
            <a href="index.php" style="color: inherit; text-decoration: none;">Career<span style="color: var(--primary);">Campus</span></a>
        </div>
        
        <!-- Special Assistant Protocol Trigger -->
        <div class="mentor-nav-trigger" onclick="toggleChat()" style="cursor: pointer; padding: 0.6rem 1.5rem; background: #fff; border: 1px solid rgba(37,99,235,0.15); color: var(--text-main); border-radius: 2rem; display: flex; align-items: center; gap: 0.75rem; transition: 0.3s; position: relative; box-shadow: 0 4px 12px rgba(37,99,235,0.08);">
            <div id="mentor-ping" style="width: 10px; height: 10px; background: var(--primary); border-radius: 50%; box-shadow: 0 0 12px var(--primary-glow);" class="animate-pulse"></div>
            <div style="width: 32px; height: 32px; background: var(--primary-glow); border: 1.5px solid var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="user-check" style="color: var(--primary);" size="16"></i>
            </div>
            <div style="font-size: 0.8rem; font-weight: 800; letter-spacing: 0.02em; color: var(--text-main);">AVA_RECON</div>
            <div style="height: 16px; width: 1px; background: rgba(0,0,0,0.1);"></div>
            <div style="font-size: 0.7rem; color: var(--primary); font-family: 'JetBrains Mono'; font-weight: 800; text-transform: uppercase;">Protocol Active</div>
        </div>
    </div>

    <div style="display: flex; align-items: center; gap: 1.5rem;">
        <div style="display: flex; align-items: center; gap: 1.5rem; background: #f8fafc; padding: 0.5rem 1.5rem; border-radius: 2rem; border: 1px solid rgba(0,0,0,0.05);">
             <div style="display: flex; align-items: center; gap: 0.6rem; color: var(--primary); font-family: 'JetBrains Mono'; font-weight: 800; font-size: 0.9rem;">
                <i data-lucide="database" size="16"></i> <?php echo number_format($user['total_bytes']); ?> B
             </div>
             <div style="width: 1.5px; height: 18px; background: rgba(0,0,0,0.1);"></div>
             <div style="display: flex; align-items: center; gap: 0.6rem; color: var(--secondary); font-family: 'JetBrains Mono'; font-weight: 800; font-size: 0.9rem;">
                <i data-lucide="zap" size="16"></i> <?php echo $user['bug_bounties']; ?> Z
             </div>
        </div>

        <a href="profile.php" style="text-decoration: none; display: flex; align-items: center; gap: 1rem; background: #fff; padding: 0.5rem 1.25rem; border-radius: 2rem; border: 1px solid rgba(0,0,0,0.05); transition: 0.3s; color: inherit; box-shadow: 0 4px 12px rgba(0,0,0,0.03);" onmouseover="this.style.borderColor='var(--primary)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.borderColor='rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'">
            <div style="width: 36px; height: 36px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 900; box-shadow: 0 4px 12px var(--primary-glow);">
                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
            </div>
            <div style="text-align: left;">
                <div style="font-size: 0.9rem; font-weight: 800; color: var(--text-main); line-height: 1.2;"><?php echo htmlspecialchars($user['username']); ?></div>
                <div style="font-size: 0.75rem; color: var(--primary); font-family: 'JetBrains Mono'; font-weight: 800; text-transform: uppercase;"><?php echo $user['rank_name'] ?? 'Operative'; ?></div>
            </div>
        </a>
        <a href="../auth/logout.php" style="color: var(--text-dim); transition: 0.3s; padding: 0.5rem; background: #fff; border-radius: 50%; border: 1px solid rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: center; width: 40px; height: 40px;" onmouseover="this.style.color='var(--danger)'; this.style.borderColor='var(--danger-glow)'" onmouseout="this.style.color='var(--text-dim)'; this.style.borderColor='rgba(0,0,0,0.05)'"><i data-lucide="power" size="20"></i></a>
    </div>
</nav>
