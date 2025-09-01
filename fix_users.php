<?php
/**
 * Fix user passwords script
 * Run this in your browser to create/update users with correct passwords
 */

require_once 'constants/auth.php';

// Check if we can connect to database
try {
    $connection = getDBConnection();
    if (!$connection) {
        die("Cannot connect to database. Please check your database configuration.");
    }
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

$message = "";
$error = "";

if (isset($_GET['action']) && $_GET['action'] === 'fix_passwords') {
    try {
        // Generate proper password hashes
        $adminHash = password_hash('admin123', PASSWORD_DEFAULT);
        $managerHash = password_hash('manager123', PASSWORD_DEFAULT);
        $supervisorHash = password_hash('supervisor123', PASSWORD_DEFAULT);
        
        // Update/Insert admin user
        $adminSql = "UPDATE users SET password = ? WHERE username = 'admin'";
        executeNonQuery($adminSql, [$adminHash]);
        
        // Delete existing manager and supervisor to avoid conflicts
        $deleteSql = "DELETE FROM users WHERE username IN ('manager', 'supervisor')";
        executeNonQuery($deleteSql);
        
        // Insert manager user
        $managerSql = "INSERT INTO users (username, password, email, full_name, user_type, project_id, phone, is_active) 
                       VALUES ('manager', ?, 'manager@company.com', 'مدير الأمن', 'security_manager', 1, '966500000001', 1)";
        executeNonQuery($managerSql, [$managerHash]);
        
        // Insert supervisor user
        $supervisorSql = "INSERT INTO users (username, password, email, full_name, user_type, project_id, phone, is_active) 
                          VALUES ('supervisor', ?, 'supervisor@company.com', 'مشرف المشروع', 'supervisor', 1, '966500000002', 1)";
        executeNonQuery($supervisorSql, [$supervisorHash]);
        
        // Update project security manager
        $updateProjectSql = "UPDATE projects SET security_manager_id = (SELECT id FROM users WHERE username = 'manager') WHERE id = 1";
        executeNonQuery($updateProjectSql);
        
        $message = "✅ Users created/updated successfully!";
        
    } catch (Exception $e) {
        $error = "❌ Error: " . $e->getMessage();
    }
}

// Get current users
$usersSql = "SELECT id, username, email, full_name, user_type, is_active FROM users WHERE username IN ('admin', 'manager', 'supervisor') ORDER BY id";
$users = executeQuery($usersSql) ?: [];

?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix Users - Security Blog</title>
    <link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
    <style>
        body { padding: 20px; background: #f8f9fa; }
        .container { max-width: 800px; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .alert { margin: 20px 0; }
        .user-table { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔧 Fix Users and Passwords</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="alert alert-info">
            <h4>Current Login Credentials:</h4>
            <ul>
                <li><strong>Admin:</strong> admin / admin123</li>
                <li><strong>Manager:</strong> manager / manager123</li>
                <li><strong>Supervisor:</strong> supervisor / supervisor123</li>
            </ul>
        </div>
        
        <?php if (empty($users)): ?>
            <div class="alert alert-warning">
                No users found. Click the button below to create them.
            </div>
        <?php else: ?>
            <h3>Current Users:</h3>
            <table class="table table-striped user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Full Name</th>
                        <th>User Type</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td>
                                <span class="label label-<?php 
                                    echo $user['user_type'] === 'admin' ? 'danger' : 
                                        ($user['user_type'] === 'security_manager' ? 'warning' : 'info'); 
                                ?>">
                                    <?php echo $user['user_type']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="label label-<?php echo $user['is_active'] ? 'success' : 'default'; ?>">
                                    <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <div style="margin-top: 30px;">
            <a href="?action=fix_passwords" class="btn btn-primary btn-lg">
                🔧 Fix/Create Users with Correct Passwords
            </a>
            <a href="login.php" class="btn btn-success" style="margin-left: 10px;">
                🔐 Go to Login Page
            </a>
        </div>
        
        <div class="alert alert-info" style="margin-top: 30px;">
            <h4>What this script does:</h4>
            <ol>
                <li>Updates admin password to: <strong>admin123</strong></li>
                <li>Creates manager user with password: <strong>manager123</strong></li>
                <li>Creates supervisor user with password: <strong>supervisor123</strong></li>
                <li>Sets up proper permissions and project assignments</li>
            </ol>
        </div>
    </div>
</body>
</html>
