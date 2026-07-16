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

$skills = $conn->query("SELECT s.*, t.name as tree_name FROM skills s JOIN skill_trees t ON s.tree_id = t.id ORDER BY t.name, s.id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intelligence Dossier | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
         .nav-sidebar { width: 250px; border-right: 1px solid var(--glass-border); height: calc(100vh - 80px); padding: 2rem; display: flex; flex-direction: column; gap: 1rem; }
        .nav-item { display: flex; align-items: center; gap: 0.75rem; color: var(--text-dim); text-decoration: none; padding: 0.75rem 1rem; border-radius: 0.5rem; transition: all 0.2s; }
        .nav-item:hover, .nav-item.active { background: rgba(34, 211, 238, 0.1); color: var(--primary); }
        
        .dossier-card {
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            background: var(--bg-surface);
            padding: 2rem;
            margin-bottom: 2rem;
            transition: 0.3s;
        }
        .dossier-card:hover { border-color: var(--primary); transform: translateX(5px); }
        
        .content-preview {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0, 1, 0, 1);
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
            line-height: 1.6;
        }
        .content-preview.active { max-height: 2000px; transition: max-height 0.5s cubic-bezier(1, 0, 1, 0); padding-top: 1.5rem; border-top: 1px solid var(--glass-border); margin-top: 1.5rem; }
    </style>
</head>
<body>

    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 2rem; overflow-y: auto; height: calc(100vh - 80px);">
            <div style="margin-bottom: 3rem;">
                <h2 style="font-size: 2.5rem;">Intelligence <span style="color: var(--primary);">Dossier</span></h2>
                <p style="color: var(--text-dim);">Centralized knowledge base containing all protocols and architectural blueprints.</p>
            </div>

            <div style="max-width: 900px;">
                <?php foreach($skills as $skill): ?>
                    <div class="dossier-card">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div class="badge" style="margin: 0 0 0.5rem 0;"><?php echo $skill['tree_name']; ?></div>
                                <h3 style="font-size: 1.5rem;"><?php echo $skill['name']; ?></h3>
                                <p style="color: var(--text-dim); margin-top: 0.25rem; font-size: 0.85rem;"><?php echo $skill['description']; ?></p>
                            </div>
                            <button onclick="toggleDossier(this)" class="neon-btn neon-btn-outline" style="padding: 0.5rem 1rem; border-radius: 8px;">Declassify Info</button>
                        </div>
                        <div class="content-preview">
                            <?php echo $skill['learning_content'] ?: '<p style="font-style:italic;">Detailed intelligence for this node is restricted or not yet filed.</p>'; ?>
                            <div style="margin-top: 2rem; text-align: right;">
                                <a href="tree-view.php?id=<?php echo $skill['tree_id']; ?>" class="neon-btn neon-btn-primary" style="font-size: 0.75rem; padding: 0.5rem 1rem;">Access Operational Roadmap</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <script>
        lucide.createIcons();
        function toggleDossier(btn) {
            const card = btn.closest('.dossier-card');
            const preview = card.querySelector('.content-preview');
            const isActive = preview.classList.contains('active');
            
            preview.classList.toggle('active');
            btn.innerText = isActive ? 'Declassify Info' : 'Classify Info';
            btn.style.color = isActive ? 'var(--text-dim)' : 'var(--primary)';
            btn.style.borderColor = isActive ? 'var(--glass-border)' : 'var(--primary)';
        }
        gsap.from(".dossier-card", { duration: 0.8, opacity: 0, y: 20, stagger: 0.1, ease: "power2.out" });
    </script>
</body>
</html>
