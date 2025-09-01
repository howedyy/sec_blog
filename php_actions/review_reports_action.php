<?php
/**
 * Action file for reviewing reports (approve, publish, reject, update)
 */

require_once '../constants/auth.php';

// التحقق من تسجيل الدخول وأن المستخدم مدير أمن
requireAuth('review_reports.php', 'view');

$currentUser = getCurrentUser();

// التحقق من أن المستخدم مدير أمن أو أدمن
if (!in_array($currentUser['user_type'], ['security_manager', 'admin'])) {
    header('Location: ../dashboard.php?error=no_permission');
    exit();
}

$response = ['success' => false, 'message' => ''];

// معالجة أكشن تحديث حالة البلاغ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $reportId = intval($_POST['report_id'] ?? 0);
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    // التحقق من CSRF Token
    if (!validateCSRFToken($csrfToken)) {
        $response['message'] = 'خطأ في الأمان. يرجى المحاولة مرة أخرى.';
    } elseif (!canAccessReport($reportId)) {
        $response['message'] = 'ليس لديك صلاحية للوصول لهذا البلاغ.';
    } else {
        switch ($action) {
            case 'approve':
                $result = approveReport($reportId, $_POST);
                $response = $result;
                break;
                
            case 'publish':
                $result = publishReport($reportId);
                $response = $result;
                break;
                
            case 'reject':
                $result = rejectReport($reportId, $_POST['notes'] ?? '');
                $response = $result;
                break;
                
            case 'update':
                $result = updateReport($reportId, $_POST);
                $response = $result;
                break;
                
            default:
                $response['message'] = 'إجراء غير صحيح';
        }
    }
}

/**
 * دالة الموافقة على البلاغ
 */
function approveReport($reportId, $postData) {
    $dangerLevel = sanitizeInput($postData['danger_level'] ?? '');
    $notes = sanitizeInput($postData['notes'] ?? '');
    
    if (!in_array($dangerLevel, ['low', 'medium', 'high'])) {
        return ['success' => false, 'message' => 'يجب تحديد مستوى الخطورة'];
    }
    
    $sql = "UPDATE reports SET 
            status = 'approved', 
            danger_level = ?, 
            notes = ?, 
            approval_date = NOW() 
            WHERE id = ?";
    
    $result = executeNonQuery($sql, [$dangerLevel, $notes, $reportId]);
    
    if ($result) {
        // إرسال إشعار لمقدم البلاغ
        $reportData = fetchSingle("SELECT * FROM reports WHERE id = ?", [$reportId]);
        if ($reportData) {
            $message = "تم اعتماد البلاغ: " . $reportData['report_title'];
            createNotification($reportData['submitted_by'], 'report_approved', $message, $reportId);
        }
        
        return ['success' => true, 'message' => 'تم اعتماد البلاغ بنجاح'];
    }
    
    return ['success' => false, 'message' => 'فشل في اعتماد البلاغ'];
}

/**
 * دالة نشر البلاغ
 */
function publishReport($reportId) {
    // التحقق من أن البلاغ معتمد
    $report = fetchSingle("SELECT * FROM reports WHERE id = ? AND status = 'approved'", [$reportId]);
    if (!$report) {
        return ['success' => false, 'message' => 'يجب اعتماد البلاغ أولاً قبل النشر'];
    }
    
    $sql = "UPDATE reports SET 
            status = 'published', 
            publish_date = NOW() 
            WHERE id = ? AND status = 'approved'";
    
    $result = executeNonQuery($sql, [$reportId]);
    
    if ($result) {
        // إرسال إشعار لمقدم البلاغ
        $message = "تم نشر البلاغ: " . $report['report_title'];
        createNotification($report['submitted_by'], 'report_published', $message, $reportId);
        
        // إرسال إشعار لجميع مديري الأمن والإدارة العليا
        $usersSql = "SELECT id FROM users WHERE user_type IN ('security_manager', 'admin') AND is_active = 1 AND id != ?";
        $users = executeQuery($usersSql, [$report['security_manager_id']]);
        
        foreach ($users as $user) {
            createNotification($user['id'], 'report_published', $message, $reportId);
        }
        
        // إرسال رسالة واتساب (يمكن تطوير هذه الوظيفة لاحقاً)
        // sendWhatsAppMessage($reportId);
        
        return ['success' => true, 'message' => 'تم نشر البلاغ بنجاح'];
    }
    
    return ['success' => false, 'message' => 'فشل في نشر البلاغ'];
}

/**
 * دالة رفض البلاغ
 */
function rejectReport($reportId, $notes) {
    if (empty($notes)) {
        return ['success' => false, 'message' => 'يجب إدخال سبب الرفض'];
    }
    
    $sql = "UPDATE reports SET 
            status = 'rejected', 
            notes = ? 
            WHERE id = ?";
    
    $result = executeNonQuery($sql, [$notes, $reportId]);
    
    if ($result) {
        // إرسال إشعار لمقدم البلاغ
        $reportData = fetchSingle("SELECT * FROM reports WHERE id = ?", [$reportId]);
        if ($reportData) {
            $message = "تم رفض البلاغ: " . $reportData['report_title'] . " - السبب: " . $notes;
            createNotification($reportData['submitted_by'], 'report_rejected', $message, $reportId);
        }
        
        return ['success' => true, 'message' => 'تم رفض البلاغ'];
    }
    
    return ['success' => false, 'message' => 'فشل في رفض البلاغ'];
}

/**
 * دالة تحديث البلاغ
 */
function updateReport($reportId, $postData) {
    $reportTitle = sanitizeInput($postData['report_title'] ?? '');
    $reportDescription = sanitizeInput($postData['report_description'] ?? '');
    
    if (empty($reportTitle) || empty($reportDescription)) {
        return ['success' => false, 'message' => 'العنوان والوصف مطلوبان'];
    }
    
    $sql = "UPDATE reports SET 
            report_title = ?, 
            report_description = ?, 
            updated_at = NOW() 
            WHERE id = ?";
    
    $result = executeNonQuery($sql, [$reportTitle, $reportDescription, $reportId]);
    
    if ($result) {
        return ['success' => true, 'message' => 'تم تحديث البلاغ بنجاح'];
    }
    
    return ['success' => false, 'message' => 'فشل في تحديث البلاغ'];
}

// إرجاع الاستجابة
if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    if ($response['success']) {
        header('Location: ../review_reports.php?success=' . urlencode($response['message']));
    } else {
        header('Location: ../review_reports.php?error=' . urlencode($response['message']));
    }
}
exit();
?>
