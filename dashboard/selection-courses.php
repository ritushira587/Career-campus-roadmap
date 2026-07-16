<?php 
require_once '../includes/db.php'; 

if(!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $conn->prepare("SELECT u.*, r.name as rank_name FROM users u LEFT JOIN ranks r ON u.rank_id = r.id WHERE u.id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$selected_company = $_GET['company'] ?? 'CyberDyne Systems';

$courses = [
    [
        'title' => 'Advanced Rust for Systems Security',
        'provider' => 'Sentinel Defense',
        'duration' => '4 Weeks',
        'modules' => 12,
        'status' => 'Premium Access',
        'bytes_cost' => 500
    ],
    [
        'title' => 'Cloud-Native Architecture Mastery',
        'provider' => 'CyberDyne Systems',
        'duration' => '6 Weeks',
        'modules' => 18,
        'status' => 'Corporate Tier',
        'bytes_cost' => 800
    ],
    [
        'title' => 'Modern ERP Flow Engineering',
        'provider' => 'Anandhish Tech',
        'duration' => '3 Weeks',
        'modules' => 10,
        'status' => 'Active Selection',
        'bytes_cost' => 300
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selection Courses | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        .course-card {
            background: var(--bg-surface);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            padding: 2rem;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        .course-card:hover {
            border-color: var(--primary);
            background: rgba(34, 211, 238, 0.05);
        }
        .course-icon {
            width: 80px;
            height: 80px;
            background: var(--bg-deep);
            border-radius: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--glass-border);
            color: var(--primary);
        }
    </style>
</head>
<body>

    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem; overflow-y: auto; height: calc(100vh - var(--header-height));">
            <div style="margin-bottom: 3rem; display: flex; justify-content: space-between; align-items: flex-end;">
                <div>
                    <h2 style="font-size: 2.5rem;"><span style="color: var(--primary);">Selection</span> Courses</h2>
                    <p style="color: var(--text-dim);">Industry-mandated training tracks for direct placement.</p>
                </div>
                <div class="badge" style="background: var(--primary-glow); color: var(--primary); border: 1px solid var(--primary);">
                    Filtering: <?php echo htmlspecialchars($selected_company); ?>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <?php foreach($courses as $course): ?>
                    <div class="course-card">
                        <div class="course-icon">
                            <i data-lucide="graduation-cap" size="32"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                                <h3 style="font-size: 1.25rem; font-weight: 700;"><?php echo $course['title']; ?></h3>
                                <span class="badge" style="margin: 0; font-size: 0.65rem; background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);"><?php echo $course['status']; ?></span>
                            </div>
                            <div style="display: flex; gap: 2rem; align-items: center; color: var(--text-dim); font-size: 0.85rem;">
                                <span style="display: flex; align-items: center; gap: 0.5rem;"><i data-lucide="building" size="14"></i> <?php echo $course['provider']; ?></span>
                                <span style="display: flex; align-items: center; gap: 0.5rem;"><i data-lucide="clock" size="14"></i> <?php echo $course['duration']; ?></span>
                                <span style="display: flex; align-items: center; gap: 0.5rem;"><i data-lucide="book-open" size="14"></i> <?php echo $course['modules']; ?> Technical Segments</span>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 1.1rem; font-weight: 800; color: var(--primary); margin-bottom: 0.75rem; font-family: 'JetBrains Mono';"><?php echo $course['bytes_cost']; ?> BYTES</div>
                            <button class="neon-btn neon-btn-primary" style="font-size: 0.75rem;">Initialize Course</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        lucide.createIcons();
        gsap.from(".course-card", { duration: 0.6, opacity: 0, x: -30, stagger: 0.1, ease: "power2.out" });
    </script>
</body>
</html>
