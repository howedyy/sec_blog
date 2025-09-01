<?php
/**
 * Create Test Users Script
 * This script creates test users: 1 Security Manager and 1 Supervisor
 */

require_once 'constants/auth.php';

$message = '';
$error = '';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_users'])) {
    try {
        // Test database connection
        $pdo = getDBConnection();
        if (!$pdo) {
            throw new Exception('Cannot connect to database. Please check your database configuration.');
        }
        
        // Create Security Manager
        $managerData = [
            'username' => 'security_manager',
            'password' => hashPassword('manager123'),
            'email' => 'manager@company.com',
            'full_name' => 'John Smith - Security Manager',
            'user_type' => 'security_manager',
            'project_id' => 1, // First project
            'phone' => '966501234567'
        ];
        
        // Create Supervisor
        $supervisorData = [
            'username' => 'supervisor',
            'password' => hashPassword('supervisor123'),
            'email' => 'supervisor@company.com',
            'full_name' => 'Ahmed Ali - Supervisor',
            'user_type' => 'supervisor',
            'project_id' => 1, // Same project
            'phone' => '966507654321'
        ];
        
        // Check if users already exist
        $checkSql = "SELECT username FROM users WHERE username IN (?, ?)";
        $existingUsers = executeQuery($checkSql, ['security_manager', 'supervisor']);
        
        if (!empty($existingUsers)) {
            $message .= "⚠️ Some users already exist. Updating existing users...<br>";
            
            // Update existing users
            $updateSql = "UPDATE users SET password = ?, email = ?, full_name = ?, user_type = ?, project_id = ?, phone = ?, updated_at = NOW() WHERE username = ?";
            
            executeNonQuery($updateSql, [
                $managerData['password'],
                $managerData['email'],
                $managerData['full_name'],
                $managerData['user_type'],
                $managerData['project_id'],
                $managerData['phone'],
                'security_manager'
            ]);
            
            executeNonQuery($updateSql, [
                $supervisorData['password'],
                $supervisorData['email'],
                $supervisorData['full_name'],
                $supervisorData['user_type'],
                $supervisorData['project_id'],
                $supervisorData['phone'],
                'supervisor'
            ]);
            
        } else {
            // Insert new users
            $insertSql = "INSERT INTO users (username, password, email, full_name, user_type, project_id, phone, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 1, NOW())";
            
            // Insert Security Manager
            executeNonQuery($insertSql, [
                $managerData['username'],
                $managerData['password'],
                $managerData['email'],
                $managerData['full_name'],
                $managerData['user_type'],
                $managerData['project_id'],
                $managerData['phone']
            ]);
            
            // Insert Supervisor
            executeNonQuery($insertSql, [
                $supervisorData['username'],
                $supervisorData['password'],
                $supervisorData['email'],
                $supervisorData['full_name'],
                $supervisorData['user_type'],
                $supervisorData['project_id'],
                $supervisorData['phone']
            ]);
        }
        
        // Update project to assign security manager
        $updateProjectSql = "UPDATE projects SET security_manager_id = (SELECT id FROM users WHERE username = 'security_manager'), updated_at = NOW() WHERE id = 1";
        executeNonQuery($updateProjectSql);
        
        $message = "✅ <strong>Test users created successfully!</strong><br><br>";
        $message .= "<div class='user-info'>";
        $message .= "<h4>🔐 Login Credentials:</h4>";
        $message .= "<div class='credential-card'>";
        $message .= "<h5>Security Manager:</h5>";
        $message .= "Username: <code>security_manager</code><br>";
        $message .= "Password: <code>manager123</code><br>";
        $message .= "Role: Security Manager<br>";
        $message .= "</div>";
        $message .= "<div class='credential-card'>";
        $message .= "<h5>Supervisor:</h5>";
        $message .= "Username: <code>supervisor</code><br>";
        $message .= "Password: <code>supervisor123</code><br>";
        $message .= "Role: Supervisor<br>";
        $message .= "</div>";
        $message .= "</div>";
        
    } catch (Exception $e) {
        $error = "❌ Error creating users: " . $e->getMessage();
    }
}

// Get current user count
$userCount = 0;
try {
    $userCount = fetchValue("SELECT COUNT(*) FROM users");
} catch (Exception $e) {
    $userCount = "Error loading";
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Test Users - Security Reports Platform</title>
    
    <link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assests/font-awesome/css/font-awesome.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 40px;
            backdrop-filter: blur(10px);
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #333;
            font-weight: bold;
        }
        
        .status-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .credential-card {
            background: #e9ecef;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 3px solid #28a745;
        }
        
        .credential-card h5 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .user-info {
            background: #d4edda;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        
        .btn-create {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 15px 30px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 16px;
            transition: transform 0.3s ease;
            width: 100%;
        }
        
        .btn-create:hover {
            transform: translateY(-2px);
            color: white;
        }
        
        .alert {
            border-radius: 10px;
        }
        
        .navigation-links {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        
        .navigation-links a {
            margin: 0 10px;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 10px;
        }
        
        .navigation-links a:hover {
            background: #5a6268;
            color: white;
            text-decoration: none;
        }
        
        .navigation-links a.primary {
            background: #007bff;
        }
        
        .navigation-links a.primary:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fa fa-users"></i> Create Test Users</h1>
            <p class="lead">Security Reports Management Platform</p>
        </div>
        
        <div class="status-card">
            <h3><i class="fa fa-info-circle"></i> Current System Status</h3>
            <p><strong>Total Users in Database:</strong> <?php echo $userCount; ?></p>
            <p><strong>This script will create:</strong></p>
            <ul>
                <li>✨ <strong>Security Manager</strong> - Can review, approve, and publish reports</li>
                <li>✨ <strong>Supervisor</strong> - Can create and submit reports</li>
            </ul>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div style="text-align: center; margin: 30px 0;">
                <button type="submit" name="create_users" class="btn-create">
                    <i class="fa fa-user-plus"></i> Create Test Users
                </button>
            </div>
        </form>
        
        <div class="status-card">
            <h4><i class="fa fa-lightbulb-o"></i> What This Does:</h4>
            <ol>
                <li>Creates a <strong>Security Manager</strong> user who can manage reports</li>
                <li>Creates a <strong>Supervisor</strong> user who can submit reports</li>
                <li>Assigns both users to the first project in your database</li>
                <li>Sets up proper relationships between users and projects</li>
                <li>Provides you with login credentials for testing</li>
            </ol>
        </div>
        
        <div class="navigation-links">
            <h4>Quick Navigation:</h4>
            <a href="test_login.php"><i class="fa fa-flask"></i> Test Login</a>
            <a href="login.php" class="primary"><i class="fa fa-sign-in"></i> Main Login</a>
            <a href="dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a>
            <a href="setup.php"><i class="fa fa-cog"></i> Setup</a>
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <small class="text-muted">
                💡 You can run this script multiple times - it will update existing users if they already exist.
            </small>
        </div>
    </div>
    
    <script src="assests/jquery/jquery-3.6.0.min.js"></script>
    <script src="assests/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
