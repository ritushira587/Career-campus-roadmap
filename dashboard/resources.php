<?php 
require_once '../includes/db.php'; 

if(!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit;
}

// Fetch resources grouped by tree
$resources = $conn->query("SELECT r.*, t.name as tree_name 
                          FROM resources r 
                          JOIN skill_trees t ON r.tree_id = t.id 
                          ORDER BY t.name, r.title")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resource Hub | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .nav-sidebar { width: 250px; border-right: 1px solid var(--glass-border); height: calc(100vh - 80px); padding: 2rem; display: flex; flex-direction: column; gap: 0.5rem; }
        .nav-item { display: flex; align-items: center; gap: 0.75rem; color: var(--text-dim); text-decoration: none; padding: 0.75rem 1rem; border-radius: 0.5rem; transition: all 0.2; font-size: 0.9rem; }
        .nav-item:hover, .nav-item.active { background: rgba(34, 211, 238, 0.1); color: var(--primary); }
        
        .resource-card { border-left: 3px solid var(--primary); transition: all 0.3s; }
        .resource-card:hover { transform: translateX(5px); border-left-color: var(--secondary); background: rgba(168, 85, 247, 0.05); }
        
        .type-tag { font-size: 0.65rem; padding: 2px 6px; border-radius: 4px; background: rgba(255,255,255,0.1); color: var(--text-dim); text-transform: uppercase; font-weight: 700; }
    </style>
</head>
<body>

    <nav>
        <div class="logo">
            <i data-lucide="terminal"></i>
            Career<span>Campus</span>
        </div>
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <div style="text-align: right;">
                <div style="font-size: 0.875rem; font-weight: 600;"><?php echo htmlspecialchars($user['username']); ?></div>
            </div>
            <a href="../auth/logout.php" style="color: var(--danger);"><i data-lucide="log-out"></i></a>
        </div>
    </nav>

    <div style="display: flex;">
        <aside class="nav-sidebar">
            <a href="index.php" class="nav-item"><i data-lucide="layout-dashboard"></i> Dashboard</a>
            <a href="skill-trees.php" class="nav-item"><i data-lucide="git-branch"></i> Skill Trees</a>
            <a href="leaderboard.php" class="nav-item"><i data-lucide="award"></i> Leaderboard</a>
            <a href="modules.php" class="nav-item"><i data-lucide="book-open"></i> Learning Hub</a>
            <a href="bounties.php" class="nav-item"><i data-lucide="target"></i> Bug Bounties</a>
            <a href="resources.php" class="nav-item active"><i data-lucide="library"></i> Resource Hub</a>
        </aside>

        <main style="flex: 1; padding: 2rem; overflow-y: auto; height: calc(100vh - 80px);">
            <div style="margin-bottom: 3rem;">
                <h2 style="font-size: 2rem;">Research <span style="color: var(--primary);">Archives</span></h2>
                <p style="color: var(--text-dim);">Curated external resources to supplement your architectural growth.</p>
            </div>

            <div class="grid-3" style="grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));">
                <?php foreach($resources as $res): ?>
                <a href="<?php echo $res['url']; ?>" target="_blank" style="text-decoration: none; color: inherit;">
                    <div class="glass-card resource-card">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                            <span class="type-tag"><?php echo $res['type']; ?></span>
                            <span style="font-size: 0.7rem; color: var(--primary); font-family: 'JetBrains Mono';"><?php echo strtoupper($res['tree_name']); ?></span>
                        </div>
                        <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem;"><?php echo $res['title']; ?></h3>
                        <p style="font-size: 0.85rem; color: var(--text-dim);">Access external documentation and research papers required for field mastery.</p>
                        <div style="margin-top: 1.5rem; display: flex; align-items: center; gap: 0.5rem; color: var(--primary); font-size: 0.8rem;">
                            Establish Link <i data-lucide="external-link" size="14"></i>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>
