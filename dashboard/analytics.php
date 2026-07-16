<?php 
require_once '../includes/db.php'; 

if(!is_logged_in()) {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $conn->prepare("SELECT u.*, r.name as rank_name FROM users u LEFT JOIN ranks r ON u.rank_id = r.id WHERE u.id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Analytics Data
$total_skills = $conn->query("SELECT COUNT(*) FROM skills")->fetchColumn();
$completed_skills_count = $conn->prepare("SELECT COUNT(*) FROM user_progress WHERE user_id = ? AND status = 'completed'");
$completed_skills_count->execute([$user['id']]);
$completed_count = $completed_skills_count->fetchColumn();

// Completion by category
$category_stats = $conn->prepare("
    SELECT t.name, COUNT(up.skill_id) as completed 
    FROM skill_trees t 
    LEFT JOIN skills s ON t.id = s.tree_id 
    LEFT JOIN user_progress up ON s.id = up.skill_id AND up.user_id = ? AND up.status = 'completed'
    GROUP BY t.id
");
$category_stats->execute([$user['id']]);
$stats = $category_stats->fetchAll();

$cat_names = json_encode(array_column($stats, 'name'));
$cat_values = json_encode(array_column($stats, 'completed'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Analytics | CareerCampus</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .stat-box {
            background: #fff;
            border: 1px solid var(--glass-border);
            padding: 1.5rem;
            border-radius: 1.5rem;
            text-align: center;
            box-shadow: var(--shadow-premium);
        }
        .chart-container {
            background: #fff;
            border: 1px solid var(--glass-border);
            border-radius: 2rem;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-premium);
        }
    </style>
</head>
<body>

    <?php include '../includes/navbar.php'; ?>

    <div style="display: flex;">
        <?php include '../includes/sidebar.php'; ?>

        <main style="flex: 1; padding: 3rem; overflow-y: auto; height: calc(100vh - var(--header-height));">
            <header style="margin-bottom: 3rem;">
                <h2 style="font-size: 2.5rem;"><span style="color: var(--primary);">Learning</span> Analytics</h2>
                <p style="color: var(--text-dim);">Deeper insights into your technical progression and knowledge distribution.</p>
            </header>

            <div class="stats-grid">
                <div class="stat-box">
                    <div style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Completion Rate</div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--primary);"><?php echo round(($completed_count / max($total_skills, 1)) * 100); ?>%</div>
                </div>
                <div class="stat-box">
                    <div style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Average Accuracy</div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--success);">94%</div>
                </div>
                <div class="stat-box">
                    <div style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Study Streak</div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--warning);"><?php echo $user['current_streak']; ?>d</div>
                </div>
                <div class="stat-box">
                    <div style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Global Percentile</div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--accent);">Top 12%</div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
                <div class="chart-container">
                    <h3 style="margin-bottom: 1.5rem;">Knowledge Distribution</h3>
                    <canvas id="categoryChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3 style="margin-bottom: 1.5rem;">Activity Intensity</h3>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php foreach($stats as $s): ?>
                            <div>
                                <div style="display: flex; justify-content: space-between; font-size: 0.8rem; margin-bottom: 0.4rem;">
                                    <span><?php echo $s['name']; ?></span>
                                    <span style="color: var(--primary);"><?php echo $s['completed']; ?> Nodes</span>
                                </div>
                                <div style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; overflow: hidden;">
                                    <div style="width: <?php echo ($s['completed'] / 5) * 100; ?>%; height: 100%; background: var(--primary); transition: 1s ease-out;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        lucide.createIcons();
        const ctx = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo $cat_names; ?>,
                datasets: [{
                    label: 'Nodes Completed',
                    data: <?php echo $cat_values; ?>,
                    backgroundColor: 'rgba(56, 189, 248, 0.2)',
                    borderColor: '#38bdf8',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)' } },
                    x: { grid: { display: false } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>
</body>
</html>
