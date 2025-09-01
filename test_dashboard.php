<?php
/**
 * لوحة تحكم الاختبار المبسطة
 * Simple Test Dashboard
 */

session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: test_login.php');
    exit();
}

$user = [
    'username' => $_SESSION['username'] ?? 'admin',
    'full_name' => $_SESSION['full_name'] ?? 'مدير النظام',
    'user_type' => $_SESSION['user_type'] ?? 'admin'
];
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - اختبار منصة إدارة البلاغات</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assests/font-awesome/css/font-awesome.min.css">
    
    <style>
        body {
            background: #f8f9fa;
            padding-top: 70px;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .navbar-brand, .navbar-nav > li > a {
            color: white !important;
        }
        
        .navbar-nav > li > a:hover {
            color: #f0f0f0 !important;
            background: rgba(255,255,255,0.1) !important;
        }
        
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .welcome-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .feature-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .status-item {
            background: #e9ecef;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        
        .success {
            color: #28a745;
        }
        
        .warning {
            color: #ffc107;
        }
        
        .error {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-default navbar-fixed-top">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#">
                    <i class="fa fa-shield"></i> منصة إدارة البلاغات (اختبار)
                </a>
            </div>
            
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="#"><i class="fa fa-home"></i> الرئيسية</a></li>
                    <li><a href="#"><i class="fa fa-file-text"></i> البلاغات</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="fa fa-user"></i> <?php echo htmlspecialchars($user['full_name']); ?>
                            <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="test_logout.php"><i class="fa fa-sign-out"></i> تسجيل الخروج</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <h1><i class="fa fa-check-circle success"></i> مرحباً <?php echo htmlspecialchars($user['full_name']); ?>!</h1>
            <p class="lead">تم تسجيل الدخول بنجاح إلى النظام</p>
            <p class="text-muted">هذه لوحة تحكم اختبار للتأكد من عمل السيرفر والنظام</p>
        </div>

        <!-- System Status -->
        <div class="row">
            <div class="col-md-8">
                <div class="feature-card">
                    <h3><i class="fa fa-cogs"></i> حالة النظام</h3>
                    
                    <div class="status-item">
                        <i class="fa fa-check success"></i>
                        <strong>السيرفر:</strong> يعمل بنجاح
                    </div>
                    
                    <div class="status-item">
                        <i class="fa fa-check success"></i>
                        <strong>PHP:</strong> <?php echo PHP_VERSION; ?>
                    </div>
                    
                    <div class="status-item">
                        <i class="fa fa-check success"></i>
                        <strong>الجلسات:</strong> تعمل بنجاح
                    </div>
                    
                    <div class="status-item">
                        <i class="fa fa-check success"></i>
                        <strong>Bootstrap & Font Awesome:</strong> محملة بنجاح
                    </div>
                    
                    <div class="status-item">
                        <i class="fa fa-exclamation-triangle warning"></i>
                        <strong>قاعدة البيانات:</strong> لم يتم الاختبار بعد
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <h3><i class="fa fa-info-circle"></i> معلومات الجلسة</h3>
                    
                    <p><strong>معرف المستخدم:</strong> <?php echo $_SESSION['user_id']; ?></p>
                    <p><strong>اسم المستخدم:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                    <p><strong>نوع المستخدم:</strong> <?php echo htmlspecialchars($user['user_type']); ?></p>
                    <p><strong>الاسم الكامل:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
                    
                    <hr>
                    
                    <a href="test_logout.php" class="btn btn-danger btn-block">
                        <i class="fa fa-sign-out"></i> تسجيل الخروج
                    </a>
                </div>
            </div>
        </div>

        <!-- Next Steps -->
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fa fa-database"></i>
                </div>
                <h3>الخطوة التالية</h3>
                <p>إعداد قاعدة البيانات باستخدام <code>setup.php</code></p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fa fa-cog"></i>
                </div>
                <h3>إعداد النظام</h3>
                <p>تكوين النظام الكامل مع جميع الوظائف</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fa fa-users"></i>
                </div>
                <h3>إضافة المستخدمين</h3>
                <p>إنشاء حسابات المشرفين ومديري الأمن</p>
            </div>
        </div>
        
        <!-- Instructions -->
        <div class="feature-card" style="margin-top: 30px;">
            <h3><i class="fa fa-lightbulb-o"></i> تعليمات</h3>
            <div style="text-align: right;">
                <p><strong>1.</strong> إذا رأيت هذه الصفحة، فهذا يعني أن السيرفر يعمل بشكل صحيح</p>
                <p><strong>2.</strong> الآن يمكنك إعداد قاعدة البيانات بزيارة: <code>setup.php</code></p>
                <p><strong>3.</strong> بعد إعداد قاعدة البيانات، استخدم <code>login.php</code> الأصلي</p>
                <p><strong>4.</strong> يمكنك حذف ملفات الاختبار بعد التأكد من عمل النظام</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assests/jquery/jquery-3.6.0.min.js"></script>
    <script src="assests/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
