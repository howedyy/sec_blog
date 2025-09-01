<?php
/**
 * Action file for system setup
 */

$response = ['success' => false, 'message' => ''];

// محاولة تنفيذ السكريبت
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup'])) {
    try {
        // إعدادات قاعدة البيانات
        $host = $_POST['db_host'] ?? 'localhost';
        $username = $_POST['db_username'] ?? 'root';
        $password = $_POST['db_password'] ?? '';
        $database = $_POST['db_name'] ?? 'security_reports_db';
        
        // اتصال بقاعدة البيانات
        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // قراءة وتنفيذ سكريبت قاعدة البيانات
        $sqlScript = file_get_contents('../database.sql');
        
        // تقسيم السكريبت إلى استعلامات منفصلة
        $statements = explode(';', $sqlScript);
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }
        
        // إنشاء مستخدم أدمن
        $adminUsername = $_POST['admin_username'] ?? 'admin';
        $adminPassword = $_POST['admin_password'] ?? 'admin123';
        $adminEmail = $_POST['admin_email'] ?? 'admin@company.com';
        $adminName = $_POST['admin_name'] ?? 'مدير النظام';
        
        $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);
        
        // حذف المستخدم الافتراضي وإنشاء الجديد
        $pdo->exec("USE $database");
        $pdo->exec("DELETE FROM users WHERE username = 'admin'");
        
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email, full_name, user_type, phone, is_active) VALUES (?, ?, ?, ?, 'admin', '966500000000', 1)");
        $stmt->execute([$adminUsername, $hashedPassword, $adminEmail, $adminName]);
        
        $response['success'] = true;
        $response['message'] = 'تم إعداد النظام بنجاح! يمكنك الآن تسجيل الدخول.';
        $response['redirect'] = '../login.php';
        
    } catch (Exception $e) {
        $response['message'] = 'خطأ في إعداد النظام: ' . $e->getMessage();
    }
}

// إرجاع الاستجابة
if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    if ($response['success']) {
        header('Location: ../setup.php?success=' . urlencode($response['message']));
    } else {
        header('Location: ../setup.php?error=' . urlencode($response['message']));
    }
}
exit();
?>
