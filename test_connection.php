<?php
header('Content-Type: text/html');

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Test Connection - SANGAM SOFT SOLUTIONS</title>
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
            max-width: 800px;
            width: 100%;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .test-section {
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
            border-left: 4px solid;
        }
        .test-section.success {
            background: #d4edda;
            border-color: #28a745;
        }
        .test-section.error {
            background: #f8d7da;
            border-color: #dc3545;
        }
        .test-section.warning {
            background: #fff3cd;
            border-color: #ffc107;
        }
        .test-title {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 10px;
        }
        .test-result {
            margin-top: 10px;
            font-family: monospace;
            background: rgba(0,0,0,0.05);
            padding: 10px;
            border-radius: 4px;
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
            margin-right: 10px;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Connection Test</h1>
";

// Test 1: Check if config.php exists
echo "<div class='test-section " . (file_exists('config.php') ? 'success' : 'error') . "'>";
echo "<div class='test-title'>1. Config File</div>";
if (file_exists('config.php')) {
    echo "<div>✅ config.php found</div>";
    require_once 'config.php';
    echo "<div class='test-result'>Host: " . DB_HOST . "<br>Database: " . DB_NAME . "<br>User: " . DB_USER . "</div>";
} else {
    echo "<div>❌ config.php not found</div>";
}
echo "</div>";

// Test 2: Check MySQL connection
echo "<div class='test-section " . (class_exists('PDO') ? 'success' : 'error') . "'>";
echo "<div class='test-title'>2. PHP PDO Extension</div>";
if (class_exists('PDO')) {
    echo "<div>✅ PDO is available</div>";
} else {
    echo "<div>❌ PDO not available</div>";
}
echo "</div>";

// Test 3: Try to connect to MySQL
if (class_exists('PDO') && file_exists('config.php')) {
    require_once 'config.php';
    
    echo "<div class='test-section'>";
    echo "<div class='test-title'>3. MySQL Connection</div>";
    
    try {
        // Try without database first
        $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
        echo "<div class='test-result'>✅ Connected to MySQL server successfully!</div>";
        
        // Check if database exists
        $stmt = $pdo->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
        if ($stmt->rowCount() > 0) {
            echo "<div>✅ Database '" . DB_NAME . "' exists</div>";
            
            // Try to connect to the database
            try {
                $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
                echo "<div>✅ Connected to database successfully!</div>";
                
                // Check if table exists
                $stmt = $pdo->query("SHOW TABLES LIKE 'contact_messages'");
                if ($stmt->rowCount() > 0) {
                    echo "<div>✅ Table 'contact_messages' exists</div>";
                    
                    // Count records
                    $count = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
                    echo "<div class='test-result'>Total messages: $count</div>";
                } else {
                    echo "<div>⚠️ Table 'contact_messages' does NOT exist</div>";
                    echo "<div>👉 Run install.php to create it</div>";
                }
            } catch(PDOException $e) {
                echo "<div>❌ Cannot connect to database: " . $e->getMessage() . "</div>";
            }
        } else {
            echo "<div>⚠️ Database '" . DB_NAME . "' does NOT exist</div>";
            echo "<div>👉 Run install.php to create it</div>";
        }
    } catch(PDOException $e) {
        echo "<div class='test-result'>❌ MySQL Connection Failed:<br>" . $e->getMessage() . "</div>";
        echo "<div style='margin-top: 10px;'><strong>Solutions:</strong><br>";
        echo "1. Start MySQL in XAMPP Control Panel<br>";
        echo "2. Check if MySQL is running on port 3307<br>";
        echo "3. Update config.php with correct password if MySQL has one</div>";
    }
    echo "</div>";
}

// Test 4: Check if submit_form.php is accessible
echo "<div class='test-section " . (file_exists('submit_form.php') ? 'success' : 'error') . "'>";
echo "<div class='test-title'>4. Form Handler File</div>";
if (file_exists('submit_form.php')) {
    echo "<div>✅ submit_form.php found</div>";
} else {
    echo "<div>❌ submit_form.php not found</div>";
}
echo "</div>";

echo "
        <div style='text-align: center; margin-top: 30px;'>
            <a href='install.php' class='btn'>Run Database Setup</a>
            <a href='dashboard.php' class='btn'>Go to Dashboard</a>
            <a href='contact.html' class='btn'>Test Contact Form</a>
        </div>
        
        <div style='margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;'>
            <h3 style='margin-bottom: 15px;'>📋 Next Steps:</h3>
            <ol style='line-height: 2;'>
                <li>If MySQL connection failed: Start MySQL in XAMPP</li>
                <li>If database doesn't exist: Click 'Run Database Setup' above</li>
                <li>After setup: Click 'Go to Dashboard' to login</li>
                <li>Test form: Click 'Test Contact Form'</li>
            </ol>
        </div>
    </div>
</body>
</html>
";
?>