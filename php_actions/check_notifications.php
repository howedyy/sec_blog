<?php
/**
 * فحص الإشعارات الجديدة
 * Check New Notifications
 */

require_once '../constants/auth.php';

header('Content-Type: application/json');

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'غير مخول']);
    exit();
}

try {
    $currentUser = getCurrentUser();
    
    if (!$currentUser) {
        echo json_encode(['success' => false, 'message' => 'فشل في الحصول على بيانات المستخدم']);
        exit();
    }
    
    // الحصول على عدد الإشعارات غير المقروءة
    $unreadCount = getUnreadNotificationsCount();
    
    // الحصول على أحدث الإشعارات
    $recentNotifications = getRecentNotifications(5);
    
    // تحويل التاريخ إلى صيغة أكثر قابلية للقراءة
    if (is_array($recentNotifications)) {
        foreach ($recentNotifications as &$notification) {
            if (isset($notification['created_at'])) {
                $notification['formatted_date'] = timeAgo($notification['created_at']);
            } else {
                $notification['formatted_date'] = 'غير محدد';
            }
        }
    } else {
        $recentNotifications = [];
    }
    
    echo json_encode([
        'success' => true,
        'unread_count' => (int)$unreadCount,
        'notifications' => $recentNotifications,
        'debug' => [
            'user_id' => $currentUser['id'],
            'notifications_count' => count($recentNotifications)
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Error checking notifications: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'خطأ في النظام',
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}

/**
 * تحويل التاريخ إلى صيغة "منذ كذا"
 */
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) {
        return 'منذ ' . $time . ' ثانية';
    } elseif ($time < 3600) {
        return 'منذ ' . round($time/60) . ' دقيقة';
    } elseif ($time < 86400) {
        return 'منذ ' . round($time/3600) . ' ساعة';
    } elseif ($time < 2592000) {
        return 'منذ ' . round($time/86400) . ' يوم';
    } elseif ($time < 31536000) {
        return 'منذ ' . round($time/2592000) . ' شهر';
    } else {
        return 'منذ ' . round($time/31536000) . ' سنة';
    }
}
?>
