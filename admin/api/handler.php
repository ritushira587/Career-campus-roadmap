<?php
require_once '../../includes/db.php';

if (!is_admin()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

header('Content-Type: application/json');

try {
    switch ($action) {
        case 'add_tree':
            $name = $_POST['name'] ?? '';
            $desc = $_POST['description'] ?? '';
            if ($name) {
                $stmt = $conn->prepare("INSERT INTO skill_trees (name, description) VALUES (?, ?)");
                $stmt->execute([$name, $desc]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'edit_tree':
            $id = $_POST['id'] ?? 0;
            $name = $_POST['name'] ?? '';
            $desc = $_POST['description'] ?? '';
            if ($id && $name) {
                $stmt = $conn->prepare("UPDATE skill_trees SET name = ?, description = ? WHERE id = ?");
                $stmt->execute([$name, $desc, $id]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'delete_tree':
            $id = $_POST['id'] ?? 0;
            if ($id) {
                // Check if has skills
                $stmt = $conn->prepare("SELECT COUNT(*) FROM skills WHERE tree_id = ?");
                $stmt->execute([$id]);
                if ($stmt->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'message' => 'Cannot delete tree with active knowledge nodes.']);
                } else {
                    $conn->prepare("DELETE FROM skill_trees WHERE id = ?")->execute([$id]);
                    echo json_encode(['success' => true]);
                }
            }
            break;

        case 'add_skill':
            $tree_id = $_POST['tree_id'] ?? 0;
            $name = $_POST['name'] ?? '';
            $desc = $_POST['description'] ?? '';
            $reward = $_POST['bytes_reward'] ?? 100;
            if ($tree_id && $name) {
                $stmt = $conn->prepare("INSERT INTO skills (tree_id, name, description, bytes_reward) VALUES (?, ?, ?, ?)");
                $stmt->execute([$tree_id, $name, $desc, $reward]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'edit_skill':
            $id = $_POST['id'] ?? 0;
            $tree_id = $_POST['tree_id'] ?? 0;
            $name = $_POST['name'] ?? '';
            $desc = $_POST['description'] ?? '';
            $reward = $_POST['bytes_reward'] ?? 100;
            if ($id && $name) {
                $stmt = $conn->prepare("UPDATE skills SET tree_id = ?, name = ?, description = ?, bytes_reward = ? WHERE id = ?");
                $stmt->execute([$tree_id, $name, $desc, $reward, $id]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'delete_skill':
            $id = $_POST['id'] ?? 0;
            if ($id) {
                // Check dependencies (questions, progress)
                $conn->prepare("DELETE FROM questions WHERE skill_id = ?")->execute([$id]);
                $conn->prepare("DELETE FROM user_progress WHERE skill_id = ?")->execute([$id]);
                $conn->prepare("DELETE FROM skills WHERE id = ?")->execute([$id]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'add_question':
            $skill_id = $_POST['skill_id'] ?? 0;
            $question = $_POST['question'] ?? '';
            $options = $_POST['options'] ?? '[]'; 
            $correct = $_POST['correct_answer'] ?? '';
            if ($question && $correct) {
                $stmt = $conn->prepare("INSERT INTO questions (skill_id, question, options, correct_answer) VALUES (?, ?, ?, ?)");
                $stmt->execute([($skill_id ?: null), $question, $options, $correct]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'edit_question':
            $id = $_POST['id'] ?? 0;
            $skill_id = $_POST['skill_id'] ?? 0;
            $question = $_POST['question'] ?? '';
            $options = $_POST['options'] ?? '[]';
            $correct = $_POST['correct_answer'] ?? '';
            if ($id && $question) {
                $stmt = $conn->prepare("UPDATE questions SET skill_id = ?, question = ?, options = ?, correct_answer = ? WHERE id = ?");
                $stmt->execute([($skill_id ?: null), $question, $options, $correct, $id]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'delete_question':
            $id = $_POST['id'] ?? 0;
            if ($id) {
                $conn->prepare("DELETE FROM questions WHERE id = ?")->execute([$id]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'add_quest':
            $task = $_POST['task'] ?? '';
            $reward = $_POST['reward_bytes'] ?? 50;
            $expires = $_POST['expires_at'] ?? date('Y-m-d');
            if ($task) {
                $stmt = $conn->prepare("INSERT INTO daily_quests (task, reward_bytes, expires_at) VALUES (?, ?, ?)");
                $stmt->execute([$task, $reward, $expires]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'delete_quest':
            $id = $_POST['id'] ?? 0;
            if ($id) {
                $stmt = $conn->prepare("DELETE FROM daily_quests WHERE id = ?");
                $stmt->execute([$id]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'add_rank':
            $name = $_POST['name'] ?? '';
            $min = $_POST['min_bytes'] ?? 0;
            $icon = $_POST['icon'] ?? 'lucide-user';
            if ($name) {
                $stmt = $conn->prepare("INSERT INTO ranks (name, min_bytes, icon) VALUES (?, ?, ?)");
                $stmt->execute([$name, $min, $icon]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'edit_rank':
            $id = $_POST['id'] ?? 0;
            $name = $_POST['name'] ?? '';
            $min = $_POST['min_bytes'] ?? 0;
            $icon = $_POST['icon'] ?? 'lucide-user';
            if ($id && $name) {
                $stmt = $conn->prepare("UPDATE ranks SET name = ?, min_bytes = ?, icon = ? WHERE id = ?");
                $stmt->execute([$name, $min, $icon, $id]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'delete_rank':
            $id = $_POST['id'] ?? 0;
            if ($id) {
                // Check if users use this rank
                $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE rank_id = ?");
                $stmt->execute([$id]);
                if ($stmt->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'message' => 'Cannot delete rank; operatives are currently assigned to it.']);
                } else {
                    $conn->prepare("DELETE FROM ranks WHERE id = ?")->execute([$id]);
                    echo json_encode(['success' => true]);
                }
            }
            break;

        case 'add_badge':
            $name = $_POST['name'] ?? '';
            $desc = $_POST['description'] ?? '';
            $icon = $_POST['icon'] ?? 'lucide-award';
            $rarity = $_POST['rarity'] ?? 'common';
            if ($name) {
                $stmt = $conn->prepare("INSERT INTO badges (name, description, icon, rarity) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $desc, $icon, $rarity]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'edit_badge':
            $id = $_POST['id'] ?? 0;
            $name = $_POST['name'] ?? '';
            $desc = $_POST['description'] ?? '';
            $icon = $_POST['icon'] ?? 'lucide-award';
            $rarity = $_POST['rarity'] ?? 'common';
            if ($id && $name) {
                $stmt = $conn->prepare("UPDATE badges SET name = ?, description = ?, icon = ?, rarity = ? WHERE id = ?");
                $stmt->execute([$name, $desc, $icon, $rarity, $id]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'delete_badge':
            $id = $_POST['id'] ?? 0;
            if ($id) {
                $conn->prepare("DELETE FROM user_badges WHERE badge_id = ?")->execute([$id]);
                $conn->prepare("DELETE FROM badges WHERE id = ?")->execute([$id]);
                echo json_encode(['success' => true]);
            }
            break;

        case 'grant_bytes':
            $user_id = $_POST['user_id'] ?? 0;
            $amount = $_POST['amount'] ?? 0;
            if ($user_id && $amount > 0) {
                $stmt = $conn->prepare("UPDATE users SET total_bytes = total_bytes + ? WHERE id = ?");
                $stmt->execute([$amount, $user_id]);
                
                // Log activity
                $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, type, amount, description) VALUES (?, 'bytes_earned', ?, 'Manual grant from Overseer')");
                $stmt->execute([$user_id, $amount]);
                
                echo json_encode(['success' => true]);
            }
            break;

        case 'delete_user':
            // ... for safety, let's keep it simple
            $user_id = $_POST['id'] ?? 0;
            if($user_id) {
                $conn->prepare("DELETE FROM user_progress WHERE user_id = ?")->execute([$user_id]);
                $conn->prepare("DELETE FROM activity_logs WHERE user_id = ?")->execute([$user_id]);
                $conn->prepare("DELETE FROM users WHERE id = ?")->execute([$user_id]);
                echo json_encode(['success' => true]);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Unknown protocol.']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'ERR_MATRIX: ' . $e->getMessage()]);
}
?>
