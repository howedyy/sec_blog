<?php
/**
 * Action file for user login
 */

// محاولة تحميل ملفات النظام مع التعامل مع الأخطاء
try {
    if (file_exists('../constants/auth.php')) {
        require_once '../constants/auth.php';
    } else {
        throw new Exception('ملفات النظام غير موجودة. يرجى إعداد النظام أولاً.');
    }
} catch (Exception $e) {
    header('Location: ../login.php?error=' . urlencode($e->getMessage()));
    exit();
}

// إعادة توجيه إذا كان المستخدم مسجل دخول بالفعل
if (isLoggedIn()) {
    header('Location: ../dashboard.php');
    exit();
}

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // التحقق من CSRF Token
    if (!validateCSRFToken($csrf_token)) {
        $response['message'] = 'خطأ في الأمان. يرجى المحاولة مرة أخرى.';
    } elseif (empty($username) || empty($password)) {
        $response['message'] = 'يرجى إدخال اسم المستخدم وكلمة المرور.';
    } else {
        if (login($username, $password)) {
            $response['success'] = true;
            $response['message'] = 'تم تسجيل الدخول بنجاح';
            $response['redirect'] = '../dashboard.php';
        } else {
            $response['message'] = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
        }
    }
}

// إرجاع الاستجابة
if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    if ($response['success']) {
        header('Location: ../dashboard.php');
    } else {
        header('Location: ../login.php?error=' . urlencode($response['message']));
    }
}
exit();
?>
