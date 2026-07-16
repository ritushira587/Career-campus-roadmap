<?php require_once '../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join the Campaign | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">
    
    <div class="glass-card" style="width: 100%; max-width: 450px; padding: 3rem;">
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <div class="logo" style="justify-content: center; margin-bottom: 0.75rem;">
                <i data-lucide="shield-check"></i>
                Career<span>Campus</span>
            </div>
            <p style="color: var(--text-dim); font-size: 1.1rem;">Initialize your professional ascent.</p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <div style="background: rgba(248, 113, 113, 0.1); border: 1px solid var(--danger); color: var(--danger); padding: 1rem; border-radius: 0.75rem; margin-bottom: 1.5rem; font-size: 0.85rem; display: flex; align-items: center; gap: 0.75rem;">
                <i data-lucide="alert-circle" size="18"></i>
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <form action="../api/auth_handler.php" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
            <input type="hidden" name="action" value="register">
            
            <div class="form-group">
                <label style="display: block; font-size: 0.8rem; font-weight: 800; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Identity Handle</label>
                <input type="text" name="username" required placeholder="eg: dev_visionary" style="width: 100%; background: #f8fafc; border: 1px solid var(--glass-border); color: var(--text-main); padding: 1.1rem 1.25rem; border-radius: 12px; outline: none; transition: 0.3s; font-weight: 500;" onfocus="this.style.borderColor='var(--primary)'; this.style.boxShadow='0 0 0 4px var(--primary-glow)'" onblur="this.style.borderColor='var(--glass-border)'; this.style.boxShadow='none'">
            </div>

            <div class="form-group">
                <label style="display: block; font-size: 0.8rem; font-weight: 800; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Digital Mailbox</label>
                <input type="email" name="email" required placeholder="name@domain.com" style="width: 100%; background: #f8fafc; border: 1px solid var(--glass-border); color: var(--text-main); padding: 1.1rem 1.25rem; border-radius: 12px; outline: none; transition: 0.3s; font-weight: 500;" onfocus="this.style.borderColor='var(--primary)'; this.style.boxShadow='0 0 0 4px var(--primary-glow)'" onblur="this.style.borderColor='var(--glass-border)'; this.style.boxShadow='none'">
            </div>

            <div class="form-group">
                <label style="display: block; font-size: 0.8rem; font-weight: 800; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">Cipher Key</label>
                <input type="password" name="password" required placeholder="••••••••" style="width: 100%; background: #f8fafc; border: 1px solid var(--glass-border); color: var(--text-main); padding: 1.1rem 1.25rem; border-radius: 12px; outline: none; transition: 0.3s;" onfocus="this.style.borderColor='var(--primary)'; this.style.boxShadow='0 0 0 4px var(--primary-glow)'" onblur="this.style.borderColor='var(--glass-border)'; this.style.boxShadow='none'">
            </div>

            <button type="submit" class="neon-btn neon-btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem; padding: 1.1rem; border-radius: 14px;">Initialize Protocol</button>
        </form>

        <p style="text-align: center; margin-top: 2rem; font-size: 0.9rem; color: var(--text-dim);">
            Already have an active instance? <a href="login.php" style="color: var(--primary); text-decoration: none; font-weight: 700;">Establish Link</a>
        </p>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>
