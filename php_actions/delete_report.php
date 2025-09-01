<?php
/**
 * حذف البلاغ
 * Delete Report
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

$reportId = intval($_POST['report_id'] ?? 0);
$csrfToken = $_POST['csrf_token'] ?? '';

// التحقق من CSRF Token
if (!validateCSRFToken($csrfToken)) {
    echo json_encode(['success' => false, 'message' => 'خطأ في الأمان. يرجى المحاولة مرة أخرى.']);
    exit();
}

if ($reportId <= 0) {
    echo json_encode(['success' => false, 'message' => 'معرف البلاغ غير صحيح']);
    exit();
}

try {
    $currentUser = getCurrentUser();
    
    // الحصول على معلومات البلاغ للتحقق من الصلاحيات
    $sql = "SELECT * FROM reports WHERE id = ?";
    $report = fetchSingle($sql, [$reportId]);
    
    if (!$report) {
        echo json_encode(['success' => false, 'message' => 'البلاغ غير موجود']);
        exit();
    }
    
    // التحقق من الصلاحيات
    $canDelete = false;
    
    if ($currentUser['user_type'] === 'admin') {
        $canDelete = true;
    } elseif ($currentUser['user_type'] === 'supervisor' && $report['submitted_by'] == $currentUser['id']) {
        // المشرف يمكنه حذف بلاغاته فقط إذا كانت قيد المراجعة
        if ($report['status'] === 'pending') {
            $canDelete = true;
        } else {
            echo json_encode(['success' => false, 'message' => 'لا يمكن حذف البلاغ بعد مراجعته']);
            exit();
        }
    }
    
    if (!$canDelete) {
        echo json_encode(['success' => false, 'message' => 'ليس لديك صلاحية لحذف هذا البلاغ']);
        exit();
    }
    
    // الحصول على ملفات البلاغ لحذفها
    $attachmentsSql = "SELECT file_path FROM report_attachments WHERE report_id = ?";
    $attachments = executeQuery($attachmentsSql, [$reportId]);
    
    // حذف البلاغ (سيحذف تلقائياً المرفقات والتعليقات والإشعارات بسبب CASCADE)
    $deleteSql = "DELETE FROM reports WHERE id = ?";
    $result = executeNonQuery($deleteSql, [$reportId]);
    
    if ($result) {
        // حذف الملفات الفعلية من السيرفر
        foreach ($attachments as $attachment) {
            $filePath = $attachment['file_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        // تسجيل النشاط
        logUserActivity($currentUser['id'], 'delete_report', "تم حذف البلاغ: " . $report['report_title']);
        
        echo json_encode([
            'success' => true,
            'message' => 'تم حذف البلاغ بنجاح'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في حذف البلاغ']);
    }
    
} catch (Exception $e) {
    error_log("Error deleting report: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'خطأ في النظام']);
}
?>
