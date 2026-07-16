<?php
require_once '../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in()) {
    $user_id = $_SESSION['user_id'];
    $skill_id = $_POST['skill_id'] ?? null;
    $action = $_POST['action'] ?? '';
    $user_answers = $_POST['answers'] ?? null; // Changed from $user_answer to $user_answers

    if ($action === 'complete_skill') {
        if (!$skill_id || !$user_answers) { // Condition updated to check $user_answers
            echo json_encode(['success' => false, 'message' => 'Skill ID and Solution Key required']); // Message updated
            exit;
        }

        // Verify All Answers
        // $user_answers is expected to be an associative array: [question_id => selected_answer]
        $stmt = $conn->prepare("SELECT id, correct_answer FROM questions WHERE skill_id = ?");
        $stmt->execute([$skill_id]);
        $correct_questions = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        $errors = 0;
        foreach ($correct_questions as $q_id => $correct_ans) {
            $submitted = $user_answers[$q_id] ?? null;
            if (strtolower(trim($submitted)) !== strtolower(trim($correct_ans))) {
                $errors++;
            }
        }

        if ($errors > 0) {
            echo json_encode(['success' => false, 'message' => "Verification failed. $errors incorrect signatures detected in the sequence."]);
            exit;
        }

        // Check if already completed
        $stmt = $conn->prepare("SELECT status FROM user_progress WHERE user_id = ? AND skill_id = ?");
        $stmt->execute([$user_id, $skill_id]);
        $progress = $stmt->fetch();

        if ($progress && $progress['status'] === 'completed') {
            echo json_encode(['success' => false, 'message' => 'Protocol already initialized and completed.']);
            exit;
        }

        // Fetch skill info
        $stmt = $conn->prepare("SELECT * FROM skills WHERE id = ?");
        $stmt->execute([$skill_id]);
        $skill = $stmt->fetch();

        if (!$skill) {
            echo json_encode(['success' => false, 'message' => 'Node not found in mainframe.']);
            exit;
        }

        $conn->beginTransaction();
        try {
            // 1. Log or Update Progress
            if ($progress) {
                $stmt = $conn->prepare("UPDATE user_progress SET status = 'completed', completed_at = CURRENT_TIMESTAMP WHERE user_id = ? AND skill_id = ?");
                $stmt->execute([$user_id, $skill_id]);
            } else {
                $stmt = $conn->prepare("INSERT INTO user_progress (user_id, skill_id, status, completed_at) VALUES (?, ?, 'completed', CURRENT_TIMESTAMP)");
                $stmt->execute([$user_id, $skill_id]);
            }

            // 2. Add Bytes
            $stmt = $conn->prepare("UPDATE users SET total_bytes = total_bytes + ? WHERE id = ?");
            $stmt->execute([$skill['bytes_reward'], $user_id]);

            // 3. Update Streak & Last Activity
            $stmt = $conn->prepare("SELECT last_activity, current_streak, rank_id FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user_data = $stmt->fetch();
            
            $today = date('Y-m-d');
            $yesterday = date('Y-m-d', strtotime('-1 day'));
            $streak_increased = false;

            if ($user_data['last_activity'] === $yesterday) {
                $stmt = $conn->prepare("UPDATE users SET current_streak = current_streak + 1, last_activity = ? WHERE id = ?");
                $stmt->execute([$today, $user_id]);
                $streak_increased = true;
            } elseif ($user_data['last_activity'] === $today) {
                // Already active today
            } else {
                $stmt = $conn->prepare("UPDATE users SET current_streak = 1, last_activity = ? WHERE id = ?");
                $stmt->execute([$today, $user_id]);
            }

            // 4. Rank Up Logic
            $stmt = $conn->prepare("SELECT total_bytes FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $updated_bytes = $stmt->fetchColumn();

            $stmt = $conn->prepare("SELECT * FROM ranks WHERE min_bytes <= ? ORDER BY min_bytes DESC LIMIT 1");
            $stmt->execute([$updated_bytes]);
            $new_rank = $stmt->fetch();
            $new_rank_id = $new_rank['id'];

            $rank_up = false;
            if ($new_rank_id != $user_data['rank_id']) {
                $stmt = $conn->prepare("UPDATE users SET rank_id = ? WHERE id = ?");
                $stmt->execute([$new_rank_id, $user_id]);
                $rank_up = true;
            }

            // 5. Activity Log
            $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, type, amount, description) VALUES (?, 'bytes_earned', ?, ?)");
            $stmt->execute([$user_id, $skill['bytes_reward'], "Completed node: " . $skill['name']]);

            // 6. Badge Logic: First Initialization
            $stmt = $conn->prepare("SELECT id FROM badges WHERE name = 'First Initialization' LIMIT 1");
            $stmt->execute();
            $badge_id = $stmt->fetchColumn();

            $badge_unlocked = null;
            if ($badge_id) {
                $stmt = $conn->prepare("INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (?, ?)");
                $stmt->execute([$user_id, $badge_id]);
                if ($stmt->rowCount() > 0) {
                     $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, type, description) VALUES (?, 'badge_unlocked', ?)");
                     $stmt->execute([$user_id, "Unlocked Badge: First Initialization"]);
                     $badge_unlocked = 'First Initialization';
                }
            }

            $conn->commit();
            echo json_encode([
                'success' => true, 
                'message' => 'Protocol complete!', 
                'bytes_earned' => $skill['bytes_reward'],
                'total_bytes' => $updated_bytes,
                'rank_up' => $rank_up,
                'new_rank' => $rank_up ? $new_rank['name'] : null,
                'badge_unlocked' => $badge_unlocked,
                'streak_increased' => $streak_increased
            ]);
        } catch (Exception $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'System fault: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
}
?>
