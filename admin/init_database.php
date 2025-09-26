<?php
// Database initialization script
// This script creates the necessary tables and inserts default data

require_once __DIR__ . '/../config/database.php';

$success_messages = [];
$error_messages = [];

try {
    // First, try to connect without specifying a database to create it if it doesn't exist
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $success_messages[] = "Database '" . DB_NAME . "' created/verified successfully.";
    
    // Now connect to the specific database
    $pdo = getDBConnection();
    
    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS `users` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `full_name` varchar(255) NOT NULL,
        `email` varchar(255) NOT NULL UNIQUE,
        `password` varchar(255) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    $success_messages[] = "Users table created/verified successfully.";
    
    // Create sessions table
    $sql = "CREATE TABLE IF NOT EXISTS `sessions` (
        `id` varchar(128) NOT NULL,
        `user_id` int(11) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `expires_at` timestamp NOT NULL,
        PRIMARY KEY (`id`),
        KEY `user_id` (`user_id`),
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    $success_messages[] = "Sessions table created/verified successfully.";
    
    // Check if admin user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['admin@coffeebliss.com']);
    
    if (!$stmt->fetch()) {
        // Insert default admin user (password: admin123)
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO `users` (`full_name`, `email`, `password`) VALUES (?, ?, ?)");
        $stmt->execute(['Admin User', 'admin@coffeebliss.com', $hashedPassword]);
        $success_messages[] = "Default admin user created successfully. Email: admin@coffeebliss.com, Password: admin123";
    } else {
        $success_messages[] = "Admin user already exists.";
    }
    
    // Clean up old sessions
    $pdo->exec("DELETE FROM sessions WHERE expires_at < NOW()");
    $success_messages[] = "Old sessions cleaned up.";
    
} catch (Exception $e) {
    $error_messages[] = "Database initialization failed: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Initialization - Coffee Bliss</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #6b4226;
            text-align: center;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #28a745;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #dc3545;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #6b4226;
            text-decoration: none;
            font-weight: bold;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #17a2b8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>☕ Coffee Bliss Database Initialization</h1>
        
        <?php foreach ($success_messages as $message): ?>
            <div class="success">✅ <?php echo htmlspecialchars($message); ?></div>
        <?php endforeach; ?>
        
        <?php foreach ($error_messages as $message): ?>
            <div class="error">❌ <?php echo htmlspecialchars($message); ?></div>
        <?php endforeach; ?>
        
        <?php if (empty($error_messages)): ?>
            <div class="info">
                <h3>Database Setup Complete!</h3>
                <p>Your Coffee Bliss application is ready to use. Here are your login credentials:</p>
                <ul>
                    <li><strong>Email:</strong> admin@coffeebliss.com</li>
                    <li><strong>Password:</strong> admin123</li>
                </ul>
                <p>Please change these credentials after your first login for security.</p>
            </div>
        <?php endif; ?>
        
        <a href="../index.php" class="back-link">← Back to Coffee Bliss</a>
        
        <?php if (empty($error_messages)): ?>
            <br>
            <a href="../login.php" class="back-link">Login Now →</a>
        <?php endif; ?>
    </div>
</body>
</html>
