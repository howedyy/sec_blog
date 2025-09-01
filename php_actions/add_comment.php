<?php
/**
 * إضافة تعليق على البلاغ
 * Add Comment to Report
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

// التحقق من البيانات المطلوبة
$reportId = intval($_POST['report_id'] ?? 0);
$commentText = trim($_POST['comment_text'] ?? '');

if ($reportId <= 0) {
    echo json_encode(['success' => false, 'message' => 'معرف البلاغ غير صحيح']);
    exit();
}

if (empty($commentText)) {
    echo json_encode(['success' => false, 'message' => 'نص التعليق مطلوب']);
    exit();
}

// التحقق من صلاحية الوصول للبلاغ
if (!canAccessReport($reportId)) {
    echo json_encode(['success' => false, 'message' => 'ليس لديك صلاحية للتعليق على هذا البلاغ']);
    exit();
}

// التحقق من أن المستخدم ليس مشرف (المشرفون لا يستطيعون التعليق)
$currentUser = getCurrentUser();
if ($currentUser['user_type'] === 'supervisor') {
    echo json_encode(['success' => false, 'message' => 'ليس لديك صلاحية لإضافة تعليقات']);
    exit();
}

try {
    // تنظيف النص
    $commentText = sanitizeInput($commentText);
    
    // إدراج التعليق
    $sql = "INSERT INTO report_comments (report_id, user_id, comment_text, comment_date) 
            VALUES (?, ?, ?, NOW())";
    
    $result = executeNonQuery($sql, [$reportId, $currentUser['id'], $commentText]);
    
    if ($result) {
        // الحصول على معلومات البلاغ لإرسال إشعارات
        $reportSql = "SELECT * FROM reports WHERE id = ?";
        $report = fetchSingle($reportSql, [$reportId]);
        
        if ($report) {
            // إرسال إشعار لمقدم البلاغ
            if ($report['submitted_by'] != $currentUser['id']) {
                $message = "تم إضافة تعليق جديد على البلاغ: " . $report['report_title'];
                createNotification($report['submitted_by'], 'new_comment', $message, $reportId);
            }
            
            // إرسال إشعار لمدير الأمن إذا لم يكن هو من علق
            if ($report['security_manager_id'] != $currentUser['id']) {
                $message = "تم إضافة تعليق جديد على البلاغ: " . $report['report_title'];
                createNotification($report['security_manager_id'], 'new_comment', $message, $reportId);
            }
        }
        
        echo json_encode([
            'success' => true, 
            'message' => 'تم إضافة التعليق بنجاح',
            'comment_id' => $result
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في إضافة التعليق']);
    }
    
} catch (Exception $e) {
    error_log("Error adding comment: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'خطأ في النظام']);
}
?>
