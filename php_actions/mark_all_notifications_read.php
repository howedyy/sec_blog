<?php
/**
 * تحديد جميع الإشعارات كمقروءة
 * Mark All Notifications as Read
 */

require_once '../constants/auth.php';

header('Content-Type: application/json');

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'غير مخول']);
    exit();
}

// التحقق من طريقة الطلب
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'طريقة غير مسموحة']);
    exit();
}

try {
    $currentUser = getCurrentUser();
    
    // تحديث جميع الإشعارات غير المقروءة للمستخدم الحالي
    $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0";
    $result = executeNonQuery($sql, [$currentUser['id']]);
    
    if ($result !== false) {
        echo json_encode([
            'success' => true,
            'message' => 'تم تحديد جميع الإشعارات كمقروءة'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في تحديث الإشعارات']);
    }
    
} catch (Exception $e) {
    error_log("Error marking all notifications as read: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'خطأ في النظام']);
}
?>
