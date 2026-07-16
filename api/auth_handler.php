<?php
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if (empty($username) || empty($email) || empty($password)) {
            header("Location: ../auth/register.php?error=All fields are required");
            exit;
        }

        // Check if user exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            header("Location: ../auth/register.php?error=Account already exists");
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashed_password]);
            
            header("Location: ../auth/login.php?success=Account created. Please login.");
        } catch (PDOException $e) {
            header("Location: ../auth/register.php?error=System error. Try again later.");
        }
    }

    if ($action === 'login') {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            // Update streak/activity log logic here later
            if ($user['is_admin']) {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../dashboard/");
            }
        } else {
            header("Location: ../auth/login.php?error=Invalid credentials");
        }
    }
} else {
    header("Location: ../index.php");
}
?>
