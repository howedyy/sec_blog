<?php
/**
 * الحصول على بلاغات مشروع معين
 * Get Project Reports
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

$projectId = intval($_POST['project_id'] ?? 0);

if ($projectId <= 0) {
    echo json_encode(['success' => false, 'message' => 'معرف المشروع غير صحيح']);
    exit();
}

try {
    $currentUser = getCurrentUser();
    
    // بناء الاستعلام حسب نوع المستخدم
    $sql = "SELECT * FROM report_details WHERE project_id = ? AND status = 'published'";
    $params = [$projectId];
    
    // إذا كان مدير أمن، يرى بلاغات مشروعه فقط
    if ($currentUser['user_type'] === 'security_manager') {
        $sql .= " AND security_manager_username = ?";
        $params[] = $currentUser['username'];
    }
    
    $sql .= " ORDER BY publish_date DESC LIMIT 20";
    
    $reports = executeQuery($sql, $params);
    
    if ($reports === false) {
        echo json_encode(['success' => false, 'message' => 'خطأ في الاستعلام']);
        exit();
    }
    
    // تحسين البيانات للعرض
    foreach ($reports as &$report) {
        $report['report_title'] = htmlspecialchars($report['report_title']);
        $report['project_name'] = htmlspecialchars($report['project_name']);
        $report['publish_date'] = date('Y-m-d H:i', strtotime($report['publish_date']));
    }
    
    echo json_encode([
        'success' => true,
        'reports' => $reports,
        'count' => count($reports)
    ]);
    
} catch (Exception $e) {
    error_log("Error getting project reports: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'خطأ في النظام']);
}
?>
