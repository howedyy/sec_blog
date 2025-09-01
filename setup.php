<?php
/**
 * صفحة إعداد النظام
 * System Setup Page
 */

$setupCompleted = false;
$error = '';
$success = '';

// التحقق من الرسائل في URL
if (isset($_GET['success'])) {
    $success = $_GET['success'];
    $setupCompleted = true;
}
if (isset($_GET['error'])) {
    $error = $_GET['error'];
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعداد النظام - منصة إدارة البلاغات الأمنية</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assests/font-awesome/css/font-awesome.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
            padding: 20px 0;
        }
        
        .setup-container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 40px;
            backdrop-filter: blur(10px);
        }
        
        .setup-header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 20px;
        }
        
        .setup-header h1 {
            color: #333;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .form-section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
            display: block;
        }
        
        .form-control {
            padding: 12px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 14px;
            direction: rtl;
            transition: border-color 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-setup {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-setup:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
            padding: 15px;
        }
        
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        .requirements {
            background: #e9ecef;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .requirements h3 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .requirements ul {
            margin: 0;
            padding-right: 20px;
        }
        
        .requirements li {
            margin-bottom: 8px;
            color: #555;
        }
        
        .success-message {
            text-align: center;
            padding: 40px;
        }
        
        .success-message i {
            font-size: 64px;
            color: #28a745;
            margin-bottom: 20px;
        }
        
        .btn-login {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        
        .btn-login:hover {
            background: #218838;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-header">
            <h1><i class="fa fa-shield"></i> إعداد منصة إدارة البلاغات الأمنية</h1>
            <p class="text-muted">مرحباً بك! قم بإعداد النظام لأول مرة</p>
        </div>
        
        <?php if ($setupCompleted): ?>
            <div class="success-message">
                <i class="fa fa-check-circle"></i>
                <h2>تم إعداد النظام بنجاح!</h2>
                <p>تم إنشاء قاعدة البيانات وحساب المدير بنجاح.</p>
                <a href="login.php" class="btn-login">
                    <i class="fa fa-sign-in"></i> تسجيل الدخول
                </a>
            </div>
        <?php else: ?>
            <div class="requirements">
                <h3><i class="fa fa-info-circle"></i> متطلبات النظام</h3>
                <ul>
                    <li>PHP 7.4 أو أحدث</li>
                    <li>MySQL 5.7 أو أحدث</li>
                    <li>إضافة PDO MySQL</li>
                    <li>إضافة GD Library لمعالجة الصور</li>
                    <li>صلاحيات كتابة في مجلدات uploads</li>
                </ul>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-triangle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fa fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="php_actions/setup_action.php">
                <div class="form-section">
                    <h3><i class="fa fa-database"></i> إعدادات قاعدة البيانات</h3>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>عنوان السيرفر</label>
                                <input type="text" name="db_host" class="form-control" value="localhost" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>اسم قاعدة البيانات</label>
                                <input type="text" name="db_name" class="form-control" value="security_reports_db" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>اسم المستخدم</label>
                                <input type="text" name="db_username" class="form-control" value="root" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>كلمة المرور</label>
                                <input type="password" name="db_password" class="form-control" placeholder="اترك فارغاً إذا لم تكن هناك كلمة مرور">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3><i class="fa fa-user-shield"></i> إعدادات مدير النظام</h3>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>اسم المستخدم</label>
                                <input type="text" name="admin_username" class="form-control" value="admin" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>كلمة المرور</label>
                                <input type="password" name="admin_password" class="form-control" value="admin123" required>
                                <small class="text-muted">يُنصح بتغيير كلمة المرور بعد الدخول</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>البريد الإلكتروني</label>
                                <input type="email" name="admin_email" class="form-control" value="admin@company.com" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>الاسم الكامل</label>
                                <input type="text" name="admin_name" class="form-control" value="مدير النظام" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button type="submit" name="setup" class="btn-setup">
                    <i class="fa fa-cog"></i> تثبيت النظام
                </button>
            </form>
            
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center;">
                <p class="text-muted">
                    <small>
                        تأكد من إنشاء مجلدات uploads/images و uploads/videos وإعطائها صلاحيات الكتابة قبل البدء.
                    </small>
                </p>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- jQuery -->
    <script src="assests/jquery/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="assests/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
