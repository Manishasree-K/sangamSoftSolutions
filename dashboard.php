<?php
session_start();

// Include configuration
require_once 'config.php';

// Simple admin authentication
$admin_password = ADMIN_PASSWORD;

if (isset($_POST['login'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $login_error = 'Invalid password';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: dashboard.php');
    exit;
}

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    // Show login form
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login - SANGAM SOFT SOLUTIONS</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .login-container {
                background: white;
                padding: 40px;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                width: 100%;
                max-width: 400px;
            }
            .login-header {
                text-align: center;
                margin-bottom: 30px;
            }
            .login-header h1 {
                color: #333;
                font-size: 24px;
                margin-bottom: 10px;
            }
            .login-header p {
                color: #666;
                font-size: 14px;
            }
            .form-group {
                margin-bottom: 20px;
            }
            .form-group label {
                display: block;
                margin-bottom: 8px;
                color: #333;
                font-weight: 500;
            }
            .form-group input {
                width: 100%;
                padding: 12px 15px;
                border: 2px solid #e0e0e0;
                border-radius: 8px;
                font-size: 14px;
                transition: border-color 0.3s;
            }
            .form-group input:focus {
                outline: none;
                border-color: #667eea;
            }
            .btn-login {
                width: 100%;
                padding: 12px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: transform 0.2s;
            }
            .btn-login:hover {
                transform: translateY(-2px);
            }
            .error-message {
                background: #fee;
                color: #c33;
                padding: 12px;
                border-radius: 8px;
                margin-bottom: 20px;
                border-left: 4px solid #c33;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="login-header">
                <h1>Admin Dashboard</h1>
                <p>SANGAM SOFT SOLUTIONS</p>
            </div>
            <?php if (isset($login_error)): ?>
                <div class="error-message"><?php echo $login_error; ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required autofocus>
                </div>
                <button type="submit" name="login" class="btn-login">Login</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage() . "<br><br>Please make sure:<br>1. XAMPP is running<br>2. MySQL service is started<br>3. Database 'sangam_soft_solutions' exists<br><br><a href='database.sql'>Click here to download database.sql</a>");
}

// Handle actions
if (isset($_POST['action'])) {
    $id = $_POST['id'];
    
    if ($_POST['action'] == 'mark_read') {
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = :id");
        $stmt->execute([':id' => $id]);
    } elseif ($_POST['action'] == 'mark_replied') {
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'replied' WHERE id = :id");
        $stmt->execute([':id' => $id]);
    } elseif ($_POST['action'] == 'delete') {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
    
    header('Location: dashboard.php');
    exit;
}

// Get statistics
$stats = [
    'total' => $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn(),
    'new' => $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'")->fetchColumn(),
    'read' => $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'read'")->fetchColumn(),
    'replied' => $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'replied'")->fetchColumn()
];

// Get all messages
$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SANGAM SOFT SOLUTIONS</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
        }
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-content h1 {
            font-size: 28px;
        }
        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 20px;
            border: 2px solid white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-logout:hover {
            background: white;
            color: #667eea;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: -30px auto 30px;
            max-width: 1400px;
            padding: 0 20px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .messages-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }
        .message-card {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .message-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        .message-card.status-new {
            border-left-color: #f59e0b;
            background: #fffbeb;
        }
        .message-card.status-read {
            border-left-color: #3b82f6;
            background: #eff6ff;
        }
        .message-card.status-replied {
            border-left-color: #10b981;
            background: #f0fdf4;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }
        .message-info h3 {
            font-size: 18px;
            color: #333;
            margin-bottom: 5px;
        }
        .message-info p {
            color: #666;
            font-size: 14px;
        }
        .message-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-new {
            background: #f59e0b;
            color: white;
        }
        .status-read {
            background: #3b82f6;
            color: white;
        }
        .status-replied {
            background: #10b981;
            color: white;
        }
        .message-subject {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        .message-content {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
            padding: 15px;
            background: white;
            border-radius: 6px;
        }
        .message-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
        }
        .message-date {
            color: #666;
            font-size: 13px;
        }
        .message-actions {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
        }
        .btn-success {
            background: #10b981;
            color: white;
        }
        .btn-success:hover {
            background: #059669;
        }
        .btn-danger {
            background: #ef4444;
            color: white;
        }
        .btn-danger:hover {
            background: #dc2626;
        }
        .no-messages {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        .no-messages-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        .no-messages h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }
        @media (max-width: 768px) {
            .message-header {
                flex-direction: column;
                gap: 10px;
            }
            .message-actions {
                flex-wrap: wrap;
            }
            .btn {
                flex: 1;
                min-width: 100px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-header">
        <div class="container">
            <div class="header-content">
                <div>
                    <h1>📬 Contact Messages Dashboard</h1>
                    <p style="margin-top: 5px; opacity: 0.9;">SANGAM SOFT SOLUTIONS</p>
                </div>
                <a href="?logout=1" class="btn-logout">Logout</a>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total']; ?></div>
            <div class="stat-label">Total Messages</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['new']; ?></div>
            <div class="stat-label">New Messages</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['read']; ?></div>
            <div class="stat-label">Read</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['replied']; ?></div>
            <div class="stat-label">Replied</div>
        </div>
    </div>

    <div class="container">
        <div class="messages-section">
            <h2 class="section-title">All Messages</h2>
            
            <?php if (count($messages) > 0): ?>
                <?php foreach ($messages as $message): ?>
                    <div class="message-card status-<?php echo $message['status']; ?>">
                        <div class="message-header">
                            <div class="message-info">
                                <h3><?php echo htmlspecialchars($message['name']); ?></h3>
                                <p><?php echo htmlspecialchars($message['email']); ?></p>
                            </div>
                            <span class="message-status status-<?php echo $message['status']; ?>">
                                <?php echo ucfirst($message['status']); ?>
                            </span>
                        </div>
                        
                        <div class="message-subject">
                            <?php echo htmlspecialchars($message['subject']); ?>
                        </div>
                        
                        <div class="message-content">
                            <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                        </div>
                        
                        <div class="message-meta">
                            <div class="message-date">
                                📅 <?php echo date('F j, Y g:i A', strtotime($message['created_at'])); ?>
                            </div>
                            <div class="message-actions">
                                <?php if ($message['status'] == 'new'): ?>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $message['id']; ?>">
                                        <input type="hidden" name="action" value="mark_read">
                                        <button type="submit" class="btn btn-primary">Mark as Read</button>
                                    </form>
                                <?php endif; ?>
                                
                                <?php if ($message['status'] != 'replied'): ?>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $message['id']; ?>">
                                        <input type="hidden" name="action" value="mark_replied">
                                        <button type="submit" class="btn btn-success">Mark as Replied</button>
                                    </form>
                                <?php endif; ?>
                                
                                <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                    <input type="hidden" name="id" value="<?php echo $message['id']; ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-messages">
                    <div class="no-messages-icon">📭</div>
                    <h3>No messages yet</h3>
                    <p>When users submit the contact form, their messages will appear here.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>