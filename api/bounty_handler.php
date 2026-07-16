<?php
require_once '../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in()) {
    $user_id = $_SESSION['user_id'];
    $bounty_id = $_POST['bounty_id'] ?? null;
    $action = $_POST['action'] ?? '';
    $user_answer = $_POST['answer'] ?? null;

    if ($action === 'solve_bounty') {
        if (!$bounty_id || !$user_answer) {
             echo json_encode(['success' => false, 'message' => 'Bounty ID and Answer required']);
             exit;
        }

        // Verify Answer
        $stmt = $conn->prepare("SELECT correct_answer FROM questions WHERE bounty_id = ? LIMIT 1");
        $stmt->execute([$bounty_id]);
        $correct_answer = $stmt->fetchColumn();

        if ($correct_answer && strtolower(trim($user_answer)) !== strtolower(trim($correct_answer))) {
            echo json_encode(['success' => false, 'message' => 'Solution rejected. Verification failed.']);
            exit;
        }
        
        $conn->beginTransaction();
        try {
            $reward = 50; // default for demo
            
            // Update bug_bounties
            $stmt = $conn->prepare("UPDATE users SET bug_bounties = bug_bounties + ? WHERE id = ?");
            $stmt->execute([$reward, $user_id]);

            // Activity Log
            $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, type, amount, description) VALUES (?, 'bounty_solved', ?, ?)");
            $stmt->execute([$user_id, $reward, "Patched System Vulnerability: CVE-2024-X"]);

            $conn->commit();
            echo json_encode([
                'success' => true, 
                'message' => 'Vulnerability patched successfully!', 
                'reward' => $reward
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
