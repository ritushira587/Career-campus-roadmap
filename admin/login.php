<?php
session_start();
require_once '../includes/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['is_admin'] = 1;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid operational credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Protocol Login | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            background: #fff;
            background-image: radial-gradient(circle at 100% 100%, var(--primary-glow) 0%, transparent 40%);
        }
        .login-card {
            width: 100%;
            max-width: 450px;
            padding: 3rem;
            background: #fff;
            border-radius: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--glass-border);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <div style="display: inline-flex; background: var(--primary); padding: 1rem; border-radius: 1.25rem; color: #fff; margin-bottom: 1.5rem; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);">
                <i data-lucide="shield-check" size="32"></i>
            </div>
            <h1 style="font-size: 1.75rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.02em;">Admin <span style="color: var(--primary);">Handshake</span></h1>
            <p style="color: var(--text-dim); margin-top: 0.5rem; font-weight: 500;">Authorized Personnel Only</p>
        </div>

        <?php if($error): ?>
            <div style="background: var(--accent-glow); color: var(--accent); padding: 1rem; border-radius: 0.75rem; font-size: 0.85rem; font-weight: 700; margin-bottom: 2rem; border: 1px solid rgba(244, 63, 94, 0.2); text-align: center;">
                <i data-lucide="alert-circle" size="14" style="vertical-align: middle; margin-right: 0.4rem;"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-dim); text-transform: uppercase; margin-bottom: 0.5rem; letter-spacing: 0.05em;">Admin Identifier</label>
                <div style="position: relative;">
                    <i data-lucide="user" size="18" style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="text" name="username" required placeholder="Enter terminal ID..." style="width: 100%; padding: 1rem 1.25rem 1rem 3.5rem; border-radius: 12px; border: 1px solid var(--glass-border); outline: none; transition: 0.3s; font-weight: 600;" onfocus="this.style.borderColor='var(--primary)'; this.style.boxShadow='0 0 0 4px var(--primary-glow)'">
                </div>
            </div>

            <div style="margin-bottom: 2.5rem;">
                <label style="display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-dim); text-transform: uppercase; margin-bottom: 0.5rem; letter-spacing: 0.05em;">Access Protocol</label>
                <div style="position: relative;">
                    <i data-lucide="lock" size="18" style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="password" name="password" required placeholder="••••••••" style="width: 100%; padding: 1rem 1.25rem 1rem 3.5rem; border-radius: 12px; border: 1px solid var(--glass-border); outline: none; transition: 0.3s;" onfocus="this.style.borderColor='var(--primary)'; this.style.boxShadow='0 0 0 4px var(--primary-glow)'">
                </div>
            </div>

            <button type="submit" class="neon-btn neon-btn-primary" style="width: 100%; justify-content: center; padding: 1.1rem; border-radius: 14px; font-size: 1rem;">
                Initialize Uplink
            </button>
        </form>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>
