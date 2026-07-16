<?php
require_once '../includes/db.php';

header('Content-Type: application/json');

if (is_logged_in()) {
    $skill_id = $_GET['skill_id'] ?? null;
    $bounty_id = $_GET['bounty_id'] ?? null;

    if ($skill_id) {
        // Fetch All Questions for the Skill
        $stmt = $conn->prepare("SELECT q.id, q.question, q.options, q.type 
                                FROM questions q 
                                WHERE q.skill_id = ?");
        $stmt->execute([$skill_id]);
        $questions = $stmt->fetchAll();

        // Fetch Skill Metadata (Video & Content)
        $stmt = $conn->prepare("SELECT name, learning_content, video_url FROM skills WHERE id = ?");
        $stmt->execute([$skill_id]);
        $skill = $stmt->fetch();

        echo json_encode([
            'success' => true, 
            'data' => [
                'skill_name' => $skill['name'],
                'learning_content' => $skill['learning_content'],
                'video_url' => $skill['video_url'],
                'questions' => $questions
            ]
        ]);
        exit;
    } elseif ($bounty_id) {
        $stmt = $conn->prepare("SELECT id, question, options, type FROM questions WHERE bounty_id = ? LIMIT 1");
        $stmt->execute([$bounty_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'ID missing']);
        exit;
    }

    $question = $stmt->fetch();

    if ($question) {
        $question['options'] = json_decode($question['options']);
        echo json_encode(['success' => true, 'data' => $question]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No question found for this protocol.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
}
?>
