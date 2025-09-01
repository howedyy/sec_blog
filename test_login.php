<?php
/**
 * ملف اختبار تسجيل الدخول المبسط
 * Simple Test Login File
 */

// تشغيل الجلسة
session_start();

$error = '';
$success = '';

// معالجة تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // اختبار بسيط - مستخدم وهمي
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = 'admin';
        $_SESSION['user_type'] = 'admin';
        $_SESSION['full_name'] = 'مدير النظام';
        
        $success = 'تم تسجيل الدخول بنجاح!';
        header('refresh:2;url=test_dashboard.php');
    } else {
        $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختبار تسجيل الدخول - منصة إدارة البلاغات الأمنية</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assests/font-awesome/css/font-awesome.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
        }
        
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            backdrop-filter: blur(10px);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h2 {
            color: #333;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-control {
            height: 50px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            padding: 15px;
            font-size: 16px;
            transition: all 0.3s ease;
            direction: rtl;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-login {
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .status-info {
            background: #e9ecef;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2><i class="fa fa-shield"></i> اختبار منصة إدارة البلاغات</h2>
                <p>اختبار تسجيل الدخول بدون قاعدة بيانات</p>
            </div>
            
            <div class="status-info">
                <strong>Test Credentials:</strong><br>
                Username: <code>admin</code><br>
                Password: <code>admin123</code>
                <hr style="margin: 10px 0;">
                <small>
                    <strong>🔧 Need test users for the full system?</strong><br>
                    <a href="create_test_users.php" class="btn btn-sm btn-info" style="margin-top: 5px;">
                        <i class="fa fa-users"></i> Create Manager & Supervisor Users
                    </a>
                </small>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-triangle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fa fa-check-circle"></i> <?php echo $success; ?>
                    <br><small>سيتم تحويلك تلقائياً...</small>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>اسم المستخدم</label>
                    <input type="text" 
                           name="username" 
                           class="form-control" 
                           placeholder="admin"
                           required
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" 
                           name="password" 
                           class="form-control" 
                           placeholder="admin123"
                           required>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-login">
                        <i class="fa fa-sign-in"></i> تسجيل الدخول
                    </button>
                </div>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <small class="text-muted">
                    هذا ملف اختبار مؤقت للتأكد من عمل السيرفر
                </small>
            </div>
        </div>
    </div>
    
    <!-- jQuery -->
    <script src="assests/jquery/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="assests/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
