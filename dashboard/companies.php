<?php 
require_once '../includes/db.php'; 

if(!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $conn->prepare("SELECT u.*, r.name as rank_name FROM users u LEFT JOIN ranks r ON u.rank_id = r.id WHERE u.id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$companies = $conn->query("SELECT * FROM companies ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Corporations | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        .company-card {
            border: 1px solid var(--glass-border);
            border-radius: 2rem;
            background: var(--bg-surface);
            padding: 2.5rem;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            border-bottom: 4px solid var(--glass-border);
        }
        .company-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        .company-logo {
            width: 60px;
            height: 60px;
            background: var(--bg-deep);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            border: 1px solid var(--glass-border);
        }
        .requirement-badge {
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 20px;
            background: rgba(255,255,255,0.05);
            color: var(--text-muted);
            border: 1px solid var(--glass-border);
        }
    </style>
</head>
<body>

    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem; overflow-y: auto; height: calc(100vh - var(--header-height));">
            <div style="margin-bottom: 3rem;">
                <h2 style="font-size: 2.5rem; letter-spacing: -0.02em;">Partner <span style="color: var(--primary);">Corporations</span></h2>
                <p style="color: var(--text-dim); font-size: 1.1rem; max-width: 600px;">Operatives meeting these criteria are Eligible for direct placement protocols.</p>
            </div>

            <div class="grid-2" style="grid-template-columns: repeat(auto-fill, minmax(400px, 1fr)); gap: 2rem;">
                <?php foreach($companies as $index => $comp): 
                    $tags = explode(',', $comp['tags']);
                ?>
                    <div class="company-card" style="border-bottom-color: <?php echo $comp['color']; ?>;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div class="company-logo">
                                <i data-lucide="building" style="color: <?php echo $comp['color']; ?>;"></i>
                            </div>
                            <div style="display: flex; gap: 0.5rem;">
                                <?php foreach($tags as $tag): ?>
                                    <span class="badge" style="margin: 0; font-size: 0.6rem;"><?php echo trim($tag); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div style="margin-bottom: 0.5rem;">
                            <h3 style="font-size: 1.5rem; margin-bottom: 0.25rem;"><?php echo $comp['name']; ?></h3>
                            <div style="font-size: 0.7rem; color: var(--primary); font-family: 'JetBrains Mono'; display: flex; align-items: center; gap: 0.5rem;">
                                <i data-lucide="award" size="12"></i> <?php echo $comp['management_name']; ?> (<?php echo $comp['management_role']; ?>)
                            </div>
                        </div>
                        <p style="color: var(--text-dim); line-height: 1.6; font-size: 0.95rem; margin-bottom: 2rem;">
                            <?php echo $comp['description']; ?>
                        </p>
                        
                        <div style="background: rgba(0,0,0,0.2); padding: 1.25rem; border-radius: 1rem; border: 1px solid var(--glass-border);">
                            <div style="font-size: 0.75rem; color: var(--primary); font-weight: 700; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Selection Threshold</div>
                            <div style="font-size: 0.85rem; color: #fff; font-family: 'JetBrains Mono';"><?php echo $comp['requirements']; ?></div>
                        </div>

                        <div style="margin-top: 2rem; display: flex; flex-direction: column; gap: 1rem;">
                            <div style="display: flex; gap: 1rem;">
                                <a href="selection-courses.php?company=<?php echo urlencode($comp['name']); ?>" class="neon-btn neon-btn-primary" style="flex:1; font-size: 0.75rem; background: <?php echo $comp['color']; ?>; border-color: <?php echo $comp['color']; ?>;">Apply for Selection</a>
                                <a href="messages.php?company_id=<?php echo $comp['id']; ?>" class="neon-btn neon-btn-outline" style="font-size: 0.75rem; border-color: <?php echo $comp['color']; ?>; color: #fff;">
                                    <i data-lucide="message-square" size="14"></i>
                                </a>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.75rem; color: var(--text-muted); padding: 0 0.5rem;">
                                <span>Active Slots: 0<?php echo rand(2, 8); ?></span>
                                <span style="color: var(--success); display: flex; align-items: center; gap: 4px;"> <i data-lucide="circle" size="8" style="fill: currentColor;"></i> Management Online</span>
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
        gsap.from(".company-card", { duration: 0.8, opacity: 0, y: 30, stagger: 0.1, ease: "power2.out" });
    </script>
</body>
</html>
