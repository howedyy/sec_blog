<?php
/**
 * الصفحة الرئيسية للنظام
 * System Index Page
 */

// التحقق من حالة النظام وتوجيه المستخدم للصفحة المناسبة

// التحقق من وجود قاعدة البيانات والنظام
$setupComplete = false;
$databaseWorking = false;

try {
    if (file_exists('config/database.php')) {
        require_once 'config/database.php';
        $testConnection = getDBConnection();
        if ($testConnection) {
            // اختبار وجود جدول المستخدمين
            $stmt = $testConnection->prepare("SELECT COUNT(*) FROM users LIMIT 1");
            $stmt->execute();
            $setupComplete = true;
            $databaseWorking = true;
        }
    }
} catch (Exception $e) {
    // قاعدة البيانات غير جاهزة
    $setupComplete = false;
}

// توجيه المستخدم بناءً على حالة النظام
if ($setupComplete && $databaseWorking) {
    // النظام جاهز - توجيه لصفحة تسجيل الدخول
    header('Location: login.php');
} else if (file_exists('setup.php')) {
    // النظام غير مُعد - توجيه لصفحة الإعداد
    header('Location: setup.php');
} else if (file_exists('test_login.php')) {
    // ملفات الاختبار متوفرة
    header('Location: test_login.php');
} else {
    // عرض صفحة خطأ
    echo '<!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <title>منصة إدارة البلاغات الأمنية</title>
        <link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="assests/font-awesome/css/font-awesome.min.css">
        <style>
            body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 50px; }
            .container { max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); text-align: center; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1><i class="fa fa-shield" style="color: #667eea;"></i> منصة إدارة البلاغات الأمنية</h1>
            <p class="lead">مرحباً بك في منصة إدارة البلاغات الأمنية</p>
            <hr>
            <div class="alert alert-warning">
                <h4><i class="fa fa-exclamation-triangle"></i> النظام غير مُعد بعد</h4>
                <p>يرجى إعداد النظام لأول مرة أو التأكد من وجود الملفات المطلوبة.</p>
            </div>
            <p>الملفات المتوفرة:</p>
            <ul style="text-align: right; display: inline-block;">
                <li>✅ الملفات الأساسية</li>
                <li>' . (file_exists('setup.php') ? '✅' : '❌') . ' ملف الإعداد (setup.php)</li>
                <li>' . (file_exists('config/database.php') ? '✅' : '❌') . ' إعدادات قاعدة البيانات</li>
                <li>' . (file_exists('constants/auth.php') ? '✅' : '❌') . ' ملفات المصادقة</li>
            </ul>
            <hr>
            <p><strong>تواصل مع مدير النظام لإعداد المنصة</strong></p>
        </div>
    </body>
    </html>';
}
exit();
?>
