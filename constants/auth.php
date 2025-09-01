<?php
/**
 * نظام المصادقة والتحكم في الوصول
 * Authentication and Access Control System
 */

// محاولة تحميل إعدادات قاعدة البيانات مع التعامل مع الأخطاء
try {
    if (file_exists(__DIR__ . '/../config/database.php')) {
        require_once __DIR__ . '/../config/database.php';
        
        // اختبار الاتصال بقاعدة البيانات
        $testConnection = getDBConnection();
        if (!$testConnection) {
            throw new Exception('لا يمكن الاتصال بقاعدة البيانات. يرجى التحقق من الإعدادات.');
        }
    } else {
        throw new Exception('ملف إعدادات قاعدة البيانات غير موجود.');
    }
} catch (Exception $e) {
    // في حالة فشل الاتصال بقاعدة البيانات، إنشاء دوال مؤقتة
    if (!function_exists('getDBConnection')) {
        function getDBConnection() { return false; }
        function executeQuery($sql, $params = []) { return false; }
        function executeNonQuery($sql, $params = []) { return false; }
        function fetchSingle($sql, $params = []) { return false; }
        function fetchValue($sql, $params = []) { return false; }
        function getSystemConfig($key = null) { return false; }
        function updateSystemConfig($key, $value) { return false; }
        function sanitizeInput($data) { 
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
            return $data;
        }
        function validateEmail($email) { return filter_var($email, FILTER_VALIDATE_EMAIL); }
        function hashPassword($password) { return password_hash($password, PASSWORD_DEFAULT); }
        function verifyPassword($password, $hash) { return password_verify($password, $hash); }
        function generateCSRFToken() {
            if (session_status() === PHP_SESSION_NONE) session_start();
            if (!isset($_SESSION['csrf_token'])) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
            return $_SESSION['csrf_token'];
        }
        function validateCSRFToken($token) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
        }
    }
    
    // رفع الخطأ للمستوى الأعلى
    throw new Exception('خطأ في إعداد قاعدة البيانات: ' . $e->getMessage());
}

/**
 * دالة تسجيل الدخول
 */
function login($username, $password) {
    $sql = "SELECT id, username, password, email, full_name, user_type, project_id, is_active 
            FROM users 
            WHERE username = ? AND is_active = 1";
    
    $user = fetchSingle($sql, [$username]);
    
    if ($user && verifyPassword($password, $user['password'])) {
        // إنشاء الجلسة
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['project_id'] = $user['project_id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['login_time'] = time();
        
        // تسجيل عملية الدخول
        logUserActivity($user['id'], 'login', 'تسجيل دخول ناجح');
        
        return true;
    }
    
    return false;
}

/**
 * دالة تسجيل الخروج
 */
function logout() {
    if (isset($_SESSION['user_id'])) {
        logUserActivity($_SESSION['user_id'], 'logout', 'تسجيل خروج');
    }
    
    // إزالة جميع متغيرات الجلسة
    session_unset();
    session_destroy();
    
    // إعادة بدء جلسة جديدة
    session_start();
}

/**
 * التحقق من تسجيل الدخول
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * الحصول على معلومات المستخدم الحالي
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return false;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'full_name' => $_SESSION['full_name'],
        'user_type' => $_SESSION['user_type'],
        'project_id' => $_SESSION['project_id'],
        'email' => $_SESSION['email']
    ];
}

/**
 * التحقق من صلاحيات الوصول
 */
function hasAccess($page, $action = 'view') {
    if (!isLoggedIn()) {
        return false;
    }
    
    $userType = $_SESSION['user_type'];
    
    // المدير العام له كافة الصلاحيات
    if ($userType === 'admin') {
        return true;
    }
    
    // تحديد الصلاحيات حسب نوع المستخدم
    $permissions = [
        'security_manager' => [
            'dashboard.php' => ['view'],
            'reports.php' => ['view', 'edit', 'approve'],
            'review_reports.php' => ['view', 'edit', 'approve', 'publish'],
            'add_report.php' => ['view', 'create'], // إضافة صلاحية إنشاء التقارير للمدير
            'my_reports.php' => ['view'],
            'report_details.php' => ['view'],
            'add_comment.php' => ['create'],
            'profile.php' => ['view', 'edit']
        ],
        'supervisor' => [
            'add_report.php' => ['view', 'create'], // المشرف يمكنه فقط إضافة التقارير
            'my_reports.php' => ['view'],
            'report_details.php' => ['view'],
            'profile.php' => ['view', 'edit']
        ]
    ];
    
    if (isset($permissions[$userType][$page])) {
        return in_array($action, $permissions[$userType][$page]);
    }
    
    return false;
}

/**
 * إعادة توجيه غير المخولين
 */
function requireAuth($requiredPage = null, $requiredAction = 'view') {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
    
    if ($requiredPage && !hasAccess($requiredPage, $requiredAction)) {
        header('Location: dashboard.php?error=no_permission');
        exit();
    }
}

/**
 * التحقق من نوع المستخدم
 */
function isAdmin() {
    return isLoggedIn() && $_SESSION['user_type'] === 'admin';
}

function isSecurityManager() {
    return isLoggedIn() && $_SESSION['user_type'] === 'security_manager';
}

function isSupervisor() {
    return isLoggedIn() && $_SESSION['user_type'] === 'supervisor';
}

/**
 * الحصول على مشروع المستخدم
 */
function getUserProject() {
    if (!isLoggedIn() || !$_SESSION['project_id']) {
        return false;
    }
    
    $sql = "SELECT * FROM projects WHERE id = ? AND is_active = 1";
    return fetchSingle($sql, [$_SESSION['project_id']]);
}

/**
 * تسجيل نشاطات المستخدم
 */
function logUserActivity($userId, $action, $description) {
    $sql = "INSERT INTO user_activities (user_id, action, description, ip_address, user_agent, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    
    // إنشاء الجدول إذا لم يكن موجوداً
    createUserActivitiesTable();
    
    return executeNonQuery($sql, [$userId, $action, $description, $ipAddress, $userAgent]);
}

/**
 * إنشاء جدول نشاطات المستخدم
 */
function createUserActivitiesTable() {
    $sql = "CREATE TABLE IF NOT EXISTS user_activities (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        action VARCHAR(100) NOT NULL,
        description TEXT,
        ip_address VARCHAR(45),
        user_agent TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    return executeNonQuery($sql);
}

/**
 * الحصول على قائمة المشاريع للمستخدم
 */
function getUserProjects() {
    $userType = $_SESSION['user_type'];
    
    if ($userType === 'admin') {
        // المدير يرى جميع المشاريع
        $sql = "SELECT * FROM projects WHERE is_active = 1 ORDER BY project_name";
        return executeQuery($sql);
    } elseif ($userType === 'security_manager') {
        // مدير الأمن يرى مشروعه فقط
        $sql = "SELECT * FROM projects WHERE security_manager_id = ? AND is_active = 1";
        return executeQuery($sql, [$_SESSION['user_id']]);
    } elseif ($userType === 'supervisor') {
        // المشرف يرى مشروعه فقط
        $sql = "SELECT * FROM projects WHERE id = ? AND is_active = 1";
        return executeQuery($sql, [$_SESSION['project_id']]);
    }
    
    return [];
}

/**
 * الحصول على عدد الإشعارات غير المقروءة
 */
function getUnreadNotificationsCount() {
    if (!isLoggedIn()) {
        return 0;
    }
    
    $sql = "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0";
    return fetchValue($sql, [$_SESSION['user_id']]) ?: 0;
}

/**
 * الحصول على الإشعارات الحديثة
 */
function getRecentNotifications($limit = 10) {
    if (!isLoggedIn()) {
        return [];
    }
    
    $sql = "SELECT n.*, r.report_title 
            FROM notifications n 
            LEFT JOIN reports r ON n.report_id = r.id 
            WHERE n.user_id = ? 
            ORDER BY n.created_at DESC 
            LIMIT ?";
    
    return executeQuery($sql, [$_SESSION['user_id'], $limit]);
}

/**
 * إنشاء إشعار جديد
 */
function createNotification($userId, $type, $message, $reportId = null) {
    $sql = "INSERT INTO notifications (user_id, notification_type, message, report_id, created_at) 
            VALUES (?, ?, ?, ?, NOW())";
    
    return executeNonQuery($sql, [$userId, $type, $message, $reportId]);
}

/**
 * تحديد الإشعار كمقروء
 */
function markNotificationAsRead($notificationId) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $sql = "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?";
    return executeNonQuery($sql, [$notificationId, $_SESSION['user_id']]);
}

/**
 * تحديد جميع الإشعارات كمقروءة
 */
function markAllNotificationsAsRead() {
    if (!isLoggedIn()) {
        return false;
    }
    
    $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";
    return executeNonQuery($sql, [$_SESSION['user_id']]);
}

/**
 * الحصول على مديري الأمن لمشروع معين
 */
function getSecurityManagersForProject($projectId) {
    $sql = "SELECT u.* FROM users u 
            JOIN projects p ON u.id = p.security_manager_id 
            WHERE p.id = ? AND u.is_active = 1";
    
    return executeQuery($sql, [$projectId]);
}

/**
 * التحقق من ملكية البلاغ
 */
function canAccessReport($reportId) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $userType = $_SESSION['user_type'];
    $userId = $_SESSION['user_id'];
    
    if ($userType === 'admin') {
        return true;
    }
    
    $sql = "SELECT * FROM reports WHERE id = ?";
    $report = fetchSingle($sql, [$reportId]);
    
    if (!$report) {
        return false;
    }
    
    if ($userType === 'security_manager') {
        return $report['security_manager_id'] == $userId;
    } elseif ($userType === 'supervisor') {
        return $report['submitted_by'] == $userId;
    }
    
    return false;
}

/**
 * تنشيط المستخدم/إلغاء التنشيط
 */
function toggleUserStatus($userId) {
    if (!isAdmin()) {
        return false;
    }
    
    $sql = "UPDATE users SET is_active = 1 - is_active WHERE id = ?";
    return executeNonQuery($sql, [$userId]);
}
?>
