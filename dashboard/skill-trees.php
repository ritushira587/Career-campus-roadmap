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

$trees = $conn->query("SELECT * FROM skill_trees")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Trees | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .tree-card {
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        .tree-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 0 30px var(--primary-glow);
        }
        .nav-sidebar {
            width: 250px;
            border-right: 1px solid var(--glass-border);
            height: calc(100vh - 80px);
            padding: 2rem;
            display: flex; flex-direction: column; gap: 1rem;
        }
        .nav-item {
            display: flex; align-items: center; gap: 0.75rem; color: var(--text-dim); text-decoration: none; padding: 0.75rem 1rem; border-radius: 0.5rem; transition: all 0.2s;
        }
        .nav-item:hover, .nav-item.active { background: rgba(34, 211, 238, 0.1); color: var(--primary); }
    </style>
</head>
<body>

    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem;">
            <div style="margin-bottom: 4rem;">
                <h2 style="font-size: 2.5rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.02em;">Available <span style="color: var(--primary);">Specializations</span></h2>
                <p style="color: var(--text-dim); font-size: 1.1rem; font-weight: 500; margin-top: 0.5rem;">Select a path to begin unlocking specialized nodes and earning Bytes.</p>
            </div>

            <div class="grid-3">
                <?php foreach($trees as $tree): ?>
                    <div class="glass-card tree-card" style="background: #fff; box-shadow: var(--shadow-premium); padding: 2.5rem;" onclick="location.href='tree-view.php?id=<?php echo $tree['id']; ?>'">
                        <div style="font-size: 0.8rem; color: var(--primary); font-family: 'JetBrains Mono'; margin-bottom: 1rem; font-weight: 800; letter-spacing: 0.05em;">PROTOCOL_0<?php echo $tree['id']; ?></div>
                        <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--text-main);"><?php echo $tree['name']; ?></h3>
                        <p style="color: var(--text-dim); margin-top: 1.25rem; font-size: 0.95rem; line-height: 1.7; font-weight: 500;">
                            <?php echo $tree['description']; ?>
                        </p>
                        <div style="margin-top: 2.5rem; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 1.5rem;">
                            <span style="font-size: 0.8rem; color: var(--text-dim); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">12 Core Nodes</span>
                            <span style="color: var(--primary); background: var(--primary-glow); width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;"><i data-lucide="arrow-right" size="18"></i></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>
