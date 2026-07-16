<?php
// Database configuration
$host = '127.0.0.1';
$db   = 'careercampus';
$user = 'root';
$pass = ''; // Leave blank if using default XAMPP setting
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     
     // Create admins table
     $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
     )");

     // Create default admin
     $username = 'maneetreehal';
     $password = password_hash('adminpass', PASSWORD_DEFAULT);
     
     $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
     $stmt->execute([$username]);
     if (!$stmt->fetch()) {
         $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
         $stmt->execute([$username, $password]);
         echo "SUCCESS: Admin 'maneetreehal' created with password 'adminpass'.\n";
     } else {
         echo "INFO: Admin 'maneetreehal' already exists.\n";
     }

} catch (\PDOException $e) {
     echo "FAILURE: Connection error - " . $e->getMessage() . "\n";
}
?>
