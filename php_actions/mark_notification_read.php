<?php
/**
 * تحديد إشعار واحد كمقروء
 * Mark Single Notification as Read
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

$notificationId = intval($_POST['notification_id'] ?? 0);

if ($notificationId <= 0) {
    echo json_encode(['success' => false, 'message' => 'معرف الإشعار غير صحيح']);
    exit();
}

try {
    $currentUser = getCurrentUser();
    
    // التحقق من أن الإشعار يخص المستخدم الحالي
    $sql = "SELECT id FROM notifications WHERE id = ? AND user_id = ?";
    $notification = fetchSingle($sql, [$notificationId, $currentUser['id']]);
    
    if (!$notification) {
        echo json_encode(['success' => false, 'message' => 'الإشعار غير موجود أو لا تملك صلاحية للوصول إليه']);
        exit();
    }
    
    // تحديث الإشعار ليصبح مقروءاً
    $updateSql = "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?";
    $result = executeNonQuery($updateSql, [$notificationId, $currentUser['id']]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'تم تحديد الإشعار كمقروء'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في تحديث الإشعار']);
    }
    
} catch (Exception $e) {
    error_log("Error marking notification as read: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'خطأ في النظام']);
}
?>
