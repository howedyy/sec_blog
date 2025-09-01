<?php
/**
 * صفحة تسجيل الدخول
 * Login Page
 */

// محاولة تحميل ملفات النظام مع التعامل مع الأخطاء
try {
    if (file_exists('constants/auth.php')) {
        require_once 'constants/auth.php';
    } else {
        throw new Exception('ملفات النظام غير موجودة. يرجى إعداد النظام أولاً.');
    }
} catch (Exception $e) {
    // إذا كان هناك خطأ في تحميل النظام، إعادة التوجيه لصفحة الإعداد
    $setupExists = file_exists('setup.php');
    $testExists = file_exists('test_login.php');
    
    echo '<!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <title>خطأ في النظام</title>
        <link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
        <style>
            body { background: #f8f9fa; padding: 50px; }
            .error-container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        </style>
    </head>
    <body>
        <div class="error-container">
            <h2 style="color: #dc3545;"><i class="fa fa-exclamation-triangle"></i> خطأ في النظام</h2>
            <p><strong>الخطأ:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>
            <hr>
            <h4>الحلول المتاحة:</h4>
            <ul>';
    
    if ($setupExists) {
        echo '<li><a href="setup.php" class="btn btn-primary">إعداد النظام لأول مرة</a></li>';
    }
    
    if ($testExists) {
        echo '<li><a href="test_login.php" class="btn btn-success">اختبار تسجيل الدخول البسيط</a></li>';
    }
    
    echo '      <li>تأكد من وجود ملفات النظام وقاعدة البيانات</li>
            </ul>
        </div>
    </body>
    </html>';
    exit();
}

// إعادة توجيه إذا كان المستخدم مسجل دخول بالفعل
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

// التحقق من الرسائل في URL
if (isset($_GET['error'])) {
    $error = $_GET['error'];
}

// إنشاء CSRF token للنموذج
$csrf_token = generateCSRFToken();
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - منصة إدارة البلاغات الأمنية</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assests/bootstrap/css/bootstrap-theme.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assests/font-awesome/css/font-awesome.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="custom/css/custom.css">
    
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
        
        .login-header p {
            color: #666;
            font-size: 14px;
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
        
        .input-group-addon {
            background: transparent;
            border: 2px solid #e1e5e9;
            border-left: none;
            border-radius: 0 10px 10px 0;
            color: #666;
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
        
        .company-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .company-logo img {
            max-height: 80px;
            width: auto;
        }
        
        .footer-text {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 12px;
        }
        
        @media (max-width: 576px) {
            .login-card {
                padding: 30px 20px;
                margin: 10px;
            }
            
            .login-header h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="company-logo">
                <img src="logo.png" alt="شعار الشركة" onerror="this.style.display='none'">
            </div>
            
            <div class="login-header">
                <h2><i class="fa fa-shield"></i> منصة إدارة البلاغات الأمنية</h2>
                <p>يرجى تسجيل الدخول للوصول إلى النظام</p>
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
            
            <form method="POST" action="php_actions/login_action.php">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="fa fa-user"></i>
                        </span>
                        <input type="text" 
                               name="username" 
                               class="form-control" 
                               placeholder="اسم المستخدم"
                               required
                               autocomplete="username"
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon">
                            <i class="fa fa-lock"></i>
                        </span>
                        <input type="password" 
                               name="password" 
                               class="form-control" 
                               placeholder="كلمة المرور"
                               required
                               autocomplete="current-password">
                    </div>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-login">
                        <i class="fa fa-sign-in"></i> تسجيل الدخول
                    </button>
                </div>
            </form>
            
            <div class="footer-text">
                <p>&copy; <?php echo date('Y'); ?> جميع الحقوق محفوظة</p>
                <p>منصة إدارة البلاغات الأمنية</p>
            </div>
        </div>
    </div>
    
    <!-- jQuery -->
    <script src="assests/jquery/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="assests/bootstrap/js/bootstrap.min.js"></script>
    
    <script>
        // تركيز على حقل اسم المستخدم عند تحميل الصفحة
        $(document).ready(function() {
            $('input[name="username"]').focus();
            
            // إظهار/إخفاء كلمة المرور
            $('.input-group-addon i.fa-lock').parent().css('cursor', 'pointer').click(function() {
                var passwordField = $(this).siblings('input[type="password"], input[type="text"]');
                var icon = $(this).find('i');
                
                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    icon.removeClass('fa-lock').addClass('fa-unlock');
                } else {
                    passwordField.attr('type', 'password');
                    icon.removeClass('fa-unlock').addClass('fa-lock');
                }
            });
            
            // تحسين تجربة المستخدم على الأجهزة المحمولة
            if (window.innerWidth <= 768) {
                $('input').attr('autocomplete', 'on');
            }
        });
        
        // منع إرسال النموذج المتعدد
        $('form').on('submit', function() {
            $(this).find('button[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري التحقق...');
        });
    </script>
</body>
</html>
