<?php
// Auto-install script for SANGAM SOFT SOLUTIONS contact form

header('Content-Type: text/html');

// Database configuration
$host = 'localhost:3307';
$dbname = 'sangam_soft_solutions';
$username = 'root';
$password = '';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Database Setup - SANGAM SOFT SOLUTIONS</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        .status {
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid;
        }
        .status.success {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        .status.error {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
        .status.info {
            background: #d1ecf1;
            border-color: #17a2b8;
            color: #0c5460;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🚀 Database Setup</h1>
";

try {
    // Try to connect to MySQL without specifying database
    echo "<div class='status info'>📡 Connecting to MySQL server...</div>";
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='status success'>✅ Connected to MySQL successfully!</div>";
    
    // Create database if it doesn't exist
    echo "<div class='status info'>📊 Creating database '$dbname'...</div>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<div class='status success'>✅ Database '$dbname' created successfully!</div>";
    
    // Connect to the database
    echo "<div class='status info'>🔌 Connecting to database '$dbname'...</div>";
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='status success'>✅ Connected to database successfully!</div>";
    
    // Create table if it doesn't exist
    echo "<div class='status info'>📋 Creating table 'contact_messages'...</div>";
    $sql = "
    CREATE TABLE IF NOT EXISTS `contact_messages` (
        `id` INT PRIMARY KEY AUTO_INCREMENT,
        `name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100) NOT NULL,
        `subject` VARCHAR(200) NOT NULL,
        `message` TEXT NOT NULL,
        `status` ENUM('new', 'read', 'replied') DEFAULT 'new',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_status (status),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $pdo->exec($sql);
    echo "<div class='status success'>✅ Table 'contact_messages' created successfully!</div>";
    
    // Verify table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'contact_messages'");
    if ($stmt->rowCount() > 0) {
        echo "<div class='status success'>✅ Database setup completed successfully!</div>";
        echo "<div class='status info'>📝 You can now use the contact form and dashboard.</div>";
    }
    
} catch(PDOException $e) {
    echo "<div class='status error'>❌ Error: " . $e->getMessage() . "</div>";
    echo "<div class='status info'>💡 Make sure MySQL is running in XAMPP Control Panel</div>";
}

echo "
        <div class='text-center'>
            <a href='dashboard.php' class='btn'>Go to Dashboard</a>
        </div>
    </div>
</body>
</html>
";
?>