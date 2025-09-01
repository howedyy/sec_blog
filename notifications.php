<?php
/**
 * صفحة جميع الإشعارات
 * All Notifications Page
 */

require_once 'constants/auth.php';

// التحقق من تسجيل الدخول
requireAuth('notifications.php', 'view');

$currentUser = getCurrentUser();

// الحصول على جميع الإشعارات
$notifications = getRecentNotifications(50); // Get more notifications

// تحديد جميع الإشعارات كمقروءة عند دخول الصفحة
$sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0";
executeNonQuery($sql, [$currentUser['id']]);

?>

<?php require_once 'include/header.php'; ?>

<style>
.notifications-container {
    padding: 20px;
    background: #f8f9fa;
    min-height: calc(100vh - 70px);
}

.page-header {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    text-align: center;
}

.notifications-list {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow: hidden;
}

.notification-item {
    padding: 20px;
    border-bottom: 1px solid #eee;
    transition: background-color 0.3s ease;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 15px;
}

.notification-item:hover {
    background-color: #f8f9fa;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
}

.notification-icon.new_report {
    background: #2196f3;
}

.notification-icon.report_approved {
    background: #4caf50;
}

.notification-icon.report_published {
    background: #ff9800;
}

.notification-icon.new_comment {
    background: #9c27b0;
}

.notification-content {
    flex: 1;
    text-align: right;
}

.notification-message {
    font-size: 16px;
    color: #333;
    margin-bottom: 5px;
    line-height: 1.4;
}

.notification-time {
    font-size: 14px;
    color: #666;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.empty-state i {
    font-size: 64px;
    color: #ddd;
    margin-bottom: 20px;
}
</style>

<div class="notifications-container">
    <div class="page-header">
        <h2><i class="fa fa-bell"></i> جميع الإشعارات</h2>
        <p class="text-muted">عرض جميع الإشعارات الخاصة بك</p>
    </div>
    
    <div class="notifications-list">
        <?php if (empty($notifications)): ?>
            <div class="empty-state">
                <i class="fa fa-bell-slash"></i>
                <h3>لا توجد إشعارات</h3>
                <p>لم تستلم أي إشعارات بعد</p>
            </div>
        <?php else: ?>
            <?php foreach ($notifications as $notification): ?>
                <div class="notification-item" onclick="handleNotificationClick(<?php echo $notification['id']; ?>, '<?php echo $notification['report_id'] ?? ''; ?>')">
                    <div class="notification-icon <?php echo $notification['notification_type']; ?>">
                        <?php
                        $icons = [
                            'new_report' => 'fa-file-text',
                            'report_approved' => 'fa-check-circle', 
                            'report_published' => 'fa-globe',
                            'new_comment' => 'fa-comment'
                        ];
                        $icon = $icons[$notification['notification_type']] ?? 'fa-bell';
                        ?>
                        <i class="fa <?php echo $icon; ?>"></i>
                    </div>
                    
                    <div class="notification-content">
                        <div class="notification-message">
                            <?php echo htmlspecialchars($notification['message']); ?>
                        </div>
                        <div class="notification-time">
                            <i class="fa fa-clock-o"></i> 
                            <?php echo date('Y-m-d H:i', strtotime($notification['created_at'])); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
// التعامل مع النقر على الإشعار
function handleNotificationClick(notificationId, reportId) {
    // الانتقال إلى البلاغ إذا كان مرتبط بإشعار
    if (reportId && reportId !== '') {
        window.location.href = 'dashboard.php?report_id=' + reportId;
    }
}
</script>

<?php require_once 'include/footer.php'; ?>
