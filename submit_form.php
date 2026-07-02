<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Include configuration
require_once 'config.php';

try {
    // Create database connection
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        echo json_encode([
            'success' => false,
            'message' => 'All fields are required'
        ]);
        exit;
    }
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email address'
        ]);
        exit;
    }
    
    // Insert message into database
    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (name, email, subject, message) 
        VALUES (:name, :email, :subject, :message)
    ");
    
    $result = $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message
    ]);
    
    if ($result) {
        // Send email notification to admin
        $to = ADMIN_EMAIL;
        $email_subject = "New Contact Form Submission: $subject";
        $email_body = "You have received a new message from your website contact form.\n\n";
        $email_body .= "Name: $name\n";
        $email_body .= "Email: $email\n";
        $email_body .= "Subject: $subject\n";
        $email_body .= "Message:\n$message\n";
        
        $headers = "From: " . FROM_EMAIL . "\r\n";
        $headers .= "Reply-To: $email\r\n";
        
        @mail($to, $email_subject, $email_body, $headers);
        
        echo json_encode([
            'success' => true,
            'message' => 'Message sent successfully!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to send message. Please try again.'
        ]);
    }
    
} catch(PDOException $e) {
    $errorMsg = $e->getMessage();
    
    // Provide user-friendly error messages
    if (strpos($errorMsg, 'Unknown database') !== false) {
        $errorMsg = 'Database not found. Please run install.php first.';
    } elseif (strpos($errorMsg, 'Access denied') !== false) {
        $errorMsg = 'Database access denied. Check MySQL credentials in config.php.';
    } elseif (strpos($errorMsg, 'Connection refused') !== false || strpos($errorMsg, 'Connection timed out') !== false) {
        $errorMsg = 'Cannot connect to MySQL. Start MySQL in XAMPP Control Panel.';
    }
    
    echo json_encode([
        'success' => false,
        'message' => $errorMsg
    ]);
}
?>