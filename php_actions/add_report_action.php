<?php
/**
 * Action file for adding new security reports
 */

require_once '../constants/auth.php';

// التحقق من تسجيل الدخول وأن المستخدم مشرف
requireAuth('add_report.php', 'create');

$currentUser = getCurrentUser();

// التحقق من أن المستخدم له صلاحية إضافة البلاغات (مدير، مدير أمن، أو مشرف)
if (!in_array($currentUser['user_type'], ['admin', 'security_manager', 'supervisor'])) {
    header('Location: ../dashboard.php?error=no_permission');
    exit();
}

// الحصول على مشروع المستخدم
$userProject = getUserProject();

// للمديرين، يمكنهم اختيار مشروع أو العمل بدون مشروع محدد
if (!$userProject) {
    if ($currentUser['user_type'] === 'admin') {
        // المدير يمكنه اختيار أي مشروع نشط
        $projectsSql = "SELECT * FROM projects WHERE is_active = 1 ORDER BY project_name";
        $availableProjects = executeQuery($projectsSql);
        
        if (empty($availableProjects)) {
            header('Location: ../dashboard.php?error=no_projects_available');
            exit();
        }
        
        // استخدام أول مشروع متاح افتراضياً
        $userProject = $availableProjects[0];
    } else {
        header('Location: ../dashboard.php?error=no_project');
        exit();
    }
}

// الحصول على مدير الأمن للمشروع
$securityManagerSql = "SELECT id, full_name FROM users WHERE id = ? AND user_type = 'security_manager' AND is_active = 1";
$securityManager = fetchSingle($securityManagerSql, [$userProject['security_manager_id']]);

$response = ['success' => false, 'message' => '', 'errors' => []];

// معالجة إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reportTitle = sanitizeInput($_POST['report_title'] ?? '');
    $reportDescription = sanitizeInput($_POST['report_description'] ?? '');
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    // التحقق من CSRF Token
    if (!validateCSRFToken($csrfToken)) {
        $response['message'] = 'خطأ في الأمان. يرجى المحاولة مرة أخرى.';
    } elseif (empty($reportTitle)) {
        $response['message'] = 'عنوان البلاغ مطلوب.';
    } elseif (empty($reportDescription)) {
        $response['message'] = 'تفاصيل البلاغ مطلوبة.';
    } elseif (!$securityManager) {
        $response['message'] = 'لا يوجد مدير أمن مخصص لهذا المشروع.';
    } else {
        try {
            // إدراج البلاغ
            $insertSql = "INSERT INTO reports (report_title, report_description, project_id, submitted_by, security_manager_id, submission_date) 
                          VALUES (?, ?, ?, ?, ?, NOW())";
            
            $reportId = executeNonQuery($insertSql, [
                $reportTitle,
                $reportDescription,
                $userProject['id'],
                $currentUser['id'],
                $securityManager['id']
            ]);
            
            if ($reportId) {
                // معالجة رفع الملفات
                $uploadResults = handleFileUploads($reportId);
                
                // إرسال إشعار لمدير الأمن
                $notificationMessage = "تم استلام بلاغ جديد من {$currentUser['full_name']} بعنوان: {$reportTitle}";
                createNotification($securityManager['id'], 'new_report', $notificationMessage, $reportId);
                
                // تسجيل النشاط
                logUserActivity($currentUser['id'], 'create_report', "تم إنشاء بلاغ جديد: {$reportTitle}");
                
                $response['success'] = true;
                $response['message'] = "تم إرسال البلاغ بنجاح إلى مدير الأمن.";
                $response['report_id'] = $reportId;
                
                if ($uploadResults['errors']) {
                    $response['message'] .= " ملاحظة: " . implode(', ', $uploadResults['errors']);
                }
            } else {
                $response['message'] = 'فشل في إرسال البلاغ. يرجى المحاولة مرة أخرى.';
            }
            
        } catch (Exception $e) {
            error_log("Error creating report: " . $e->getMessage());
            $response['message'] = 'حدث خطأ في النظام. يرجى المحاولة مرة أخرى.';
        }
    }
}

/**
 * دالة معالجة رفع الملفات
 */
function handleFileUploads($reportId) {
    $uploadResults = ['success' => [], 'errors' => []];
    
    if (!isset($_FILES['attachments']) || empty($_FILES['attachments']['name'][0])) {
        return $uploadResults;
    }
    
    $config = getSystemConfig();
    $maxImageSize = intval($config['max_file_size_image'] ?? 5242880); // 5MB
    $maxVideoSize = intval($config['max_file_size_video'] ?? 52428800); // 50MB
    $allowedImages = explode(',', $config['allowed_image_types'] ?? 'jpg,jpeg,png,gif');
    $allowedVideos = explode(',', $config['allowed_video_types'] ?? 'mp4,avi,mov,wmv');
    
    $uploadCount = count($_FILES['attachments']['name']);
    
    for ($i = 0; $i < $uploadCount; $i++) {
        if ($_FILES['attachments']['error'][$i] === UPLOAD_ERR_OK) {
            $fileName = $_FILES['attachments']['name'][$i];
            $fileSize = $_FILES['attachments']['size'][$i];
            $fileTmpName = $_FILES['attachments']['tmp_name'][$i];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            // تحديد نوع الملف
            $fileType = '';
            $maxSize = 0;
            $uploadDir = '';
            
            if (in_array($fileExtension, $allowedImages)) {
                $fileType = 'image';
                $maxSize = $maxImageSize;
                $uploadDir = '../assests/uploads/';
            } elseif (in_array($fileExtension, $allowedVideos)) {
                $fileType = 'video';
                $maxSize = $maxVideoSize;
                $uploadDir = '../assests/uploads/';
            } else {
                $uploadResults['errors'][] = "نوع الملف {$fileName} غير مدعوم";
                continue;
            }
            
            // التحقق من حجم الملف
            if ($fileSize > $maxSize) {
                $uploadResults['errors'][] = "حجم الملف {$fileName} كبير جداً";
                continue;
            }
            
            // إنشاء اسم ملف فريد
            $uniqueFileName = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $fileName);
            $filePath = $uploadDir . $uniqueFileName;
            
            // نقل الملف
            if (move_uploaded_file($fileTmpName, $filePath)) {
                // إدراج معلومات الملف في قاعدة البيانات
                $insertFileSql = "INSERT INTO report_attachments (report_id, file_name, file_type, file_path, file_size) 
                                  VALUES (?, ?, ?, ?, ?)";
                
                // تصحيح مسار الملف للحفظ في قاعدة البيانات
                $dbFilePath = str_replace('../', '', $filePath);
                
                $fileInserted = executeNonQuery($insertFileSql, [
                    $reportId, $fileName, $fileType, $dbFilePath, $fileSize
                ]);
                
                if ($fileInserted) {
                    $uploadResults['success'][] = $fileName;
                } else {
                    $uploadResults['errors'][] = "فشل في حفظ معلومات الملف: {$fileName}";
                    unlink($filePath); // حذف الملف إذا فشل الإدراج
                }
            } else {
                $uploadResults['errors'][] = "فشل في رفع الملف: {$fileName}";
            }
        } else {
            $uploadResults['errors'][] = "خطأ في رفع الملف: " . $_FILES['attachments']['name'][$i];
        }
    }
    
    return $uploadResults;
}

// إرجاع الاستجابة
if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    if ($response['success']) {
        header('Location: ../add_report.php?success=' . urlencode($response['message']));
    } else {
        header('Location: ../add_report.php?error=' . urlencode($response['message']));
    }
}
exit();
?>
