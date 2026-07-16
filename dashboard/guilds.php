<?php 
require_once '../includes/db.php'; 

if(!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $conn->prepare("SELECT u.*, r.name as rank_name FROM users u LEFT JOIN ranks r ON u.rank_id = r.id WHERE u.id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$guilds = $conn->query("SELECT g.*, u.username as creator_name FROM guilds g JOIN users u ON g.creator_id = u.id ORDER BY g.total_bytes DESC")->fetchAll();

$user_guild_id = $conn->prepare("SELECT guild_id FROM user_guilds WHERE user_id = ?");
$user_guild_id->execute([$user['id']]);
$current_guild_id = $user_guild_id->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guild Sector | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        .guild-card {
            background: var(--bg-surface);
            border: 1px solid var(--glass-border);
            border-radius: 2rem;
            overflow: hidden;
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .guild-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary);
        }
        .guild-banner {
            height: 100px;
            position: relative;
        }
        .guild-logo {
            width: 70px;
            height: 70px;
            background: var(--bg-deep);
            border: 3px solid var(--bg-surface);
            border-radius: 1.25rem;
            position: absolute;
            bottom: -35px;
            left: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem; overflow-y: auto; height: calc(100vh - var(--header-height));">
            <header style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 4rem;">
                <div>
                    <h2 style="font-size: 2.5rem;">Guild <span style="color: var(--primary);">Sector</span></h2>
                    <p style="color: var(--text-dim);">Collaborate with elite squads to dominate the leaderboard.</p>
                </div>
                <button class="neon-btn neon-btn-primary" style="font-size: 0.8rem;">Initialize New Guild</button>
            </header>

            <div class="grid-3">
                <?php foreach($guilds as $guild): ?>
                    <div class="guild-card">
                        <div class="guild-banner" style="background: <?php echo $guild['banner_color']; ?>; opacity: 0.2;"></div>
                        <div style="position: relative; padding: 1.5rem; padding-top: 3rem;">
                            <div class="guild-logo">
                                <i data-lucide="shield" style="color: <?php echo $guild['banner_color']; ?>;"></i>
                            </div>
                            <div style="margin-top: 1rem;">
                                <h3 style="font-size: 1.25rem; margin-bottom: 0.25rem;"><?php echo $guild['name']; ?></h3>
                                <div style="font-size: 0.75rem; color: var(--primary); font-family: 'JetBrains Mono'; margin-bottom: 1rem;"><?php echo $guild['tagline']; ?></div>
                                <p style="font-size: 0.85rem; color: var(--text-dim); line-height: 1.5; height: 3rem; overflow: hidden;"><?php echo $guild['description']; ?></p>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--glass-border);">
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">
                                        <i data-lucide="users" size="14"></i> <?php echo rand(10, 50); ?> Operatives
                                    </div>
                                    <div style="font-family: 'JetBrains Mono'; font-size: 0.8rem; color: var(--primary);">
                                        <?php echo number_format($guild['total_bytes']); ?> BYTES
                                    </div>
                                </div>
                                
                                <div style="margin-top: 1.5rem;">
                                    <?php if($current_guild_id == $guild['id']): ?>
                                        <button class="neon-btn neon-btn-outline" style="width: 100%; border-color: var(--success); color: var(--success);" disabled>ASSIGNED</button>
                                    <?php else: ?>
                                        <button onclick="joinGuild(<?php echo $guild['id']; ?>)" class="neon-btn neon-btn-outline" style="width: 100%;">Request Patch</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        lucide.createIcons();
        function joinGuild(id) {
            Swal.fire({
                title: 'Request Sent',
                text: 'Your dossier has been transmitted to the Guild Commandant.',
                icon: 'info',
                background: '#0f172a',
                color: '#fff',
                confirmButtonColor: '#38bdf8'
            });
        }
    </script>
</body>
</html>
