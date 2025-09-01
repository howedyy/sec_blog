<?php
/**
 * صفحة إضافة بلاغ أمني جديد
 * Add New Security Report Page
 */

require_once 'constants/auth.php';

// التحقق من تسجيل الدخول وأن المستخدم مشرف
requireAuth('add_report.php', 'create');

$currentUser = getCurrentUser();

// التحقق من أن المستخدم له صلاحية إضافة البلاغات (مدير، مدير أمن، أو مشرف)
if (!in_array($currentUser['user_type'], ['admin', 'security_manager', 'supervisor'])) {
    header('Location: dashboard.php?error=no_permission');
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
            header('Location: dashboard.php?error=no_projects_available');
            exit();
        }
        
        // استخدام أول مشروع متاح افتراضياً
        $userProject = $availableProjects[0];
    } else {
        header('Location: dashboard.php?error=no_project');
        exit();
    }
}

// الحصول على مدير الأمن للمشروع
$securityManagerSql = "SELECT id, full_name FROM users WHERE id = ? AND user_type = 'security_manager' AND is_active = 1";
$securityManager = fetchSingle($securityManagerSql, [$userProject['security_manager_id']]);

$error = '';
$success = '';

// التحقق من الرسائل في URL
if (isset($_GET['success'])) {
    $success = $_GET['success'];
}
if (isset($_GET['error'])) {
    $error = $_GET['error'];
}

// إنشاء CSRF token
$csrfToken = generateCSRFToken();

// تم نقل دالة معالجة رفع الملفات إلى php_actions/add_report_action.php
?>

<?php require_once 'include/header.php'; ?>

<style>
    .report-form-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.form-header {
    text-align: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #667eea;
}

.form-header h2 {
    color: #333;
    margin-bottom: 10px;
}

.project-info {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid #667eea;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: bold;
    color: #333;
    margin-bottom: 8px;
    display: block;
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 2px solid #e1e5e9;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s ease;
    direction: rtl;
    text-align: right;
}

.form-control:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

textarea.form-control {
    min-height: 120px;
    resize: vertical;
}

.file-upload-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 2px dashed #ddd;
    text-align: center;
    margin-bottom: 20px;
    transition: all 0.3s ease;
}

.file-upload-section:hover {
    border-color: #667eea;
    background: #f0f4ff;
}

.file-upload-section.dragover {
    border-color: #667eea;
    background: #e3f2fd;
}

.file-input {
    margin-top: 15px;
}

.file-info {
    background: white;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 10px;
    margin-top: 10px;
    font-size: 12px;
    color: #666;
}

.submit-section {
    text-align: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.btn-submit {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 15px 40px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 200px;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-submit:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.file-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 15px;
}

.file-preview-item {
    position: relative;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 8px;
    background: white;
    display: flex;
    align-items: center;
    gap: 8px;
    max-width: 200px;
}

.file-preview-item .remove-file {
    color: #dc3545;
    cursor: pointer;
    font-weight: bold;
    margin-left: 5px;
}

.file-preview-item .file-icon {
    color: #667eea;
}

.alert {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.alert-success {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
}

.alert-danger {
    background-color: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
}

@media (max-width: 768px) {
    .report-form-container {
        margin: 10px;
        padding: 15px;
    }
    
    .btn-submit {
        width: 100%;
        padding: 12px;
    }
}
</style>

<div class="content-container">
    <div class="report-form-container">
        <div class="form-header">
            <h2><i class="fa fa-file-text"></i> إضافة بلاغ أمني جديد</h2>
            <p class="text-muted">قم بملء البيانات المطلوبة لإرسال البلاغ إلى مدير الأمن</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fa fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fa fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <div class="project-info">
            <h4><i class="fa fa-building"></i> معلومات المشروع</h4>
            <p><strong>اسم المشروع:</strong> <?php echo htmlspecialchars($userProject['project_name']); ?></p>
            <p><strong>رمز المشروع:</strong> <?php echo htmlspecialchars($userProject['project_code']); ?></p>
            <?php if ($securityManager): ?>
                <p><strong>مدير الأمن:</strong> <?php echo htmlspecialchars($securityManager['full_name']); ?></p>
            <?php endif; ?>
        </div>
        
                    <form method="POST" action="php_actions/add_report_action.php" enctype="multipart/form-data" id="reportForm">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            
            <div class="form-group">
                <label for="report_title">
                    <i class="fa fa-heading"></i> عنوان البلاغ *
                </label>
                <input type="text" 
                       id="report_title" 
                       name="report_title" 
                       class="form-control" 
                       placeholder="أدخل عنوان البلاغ"
                       required
                       maxlength="300"
                       value="<?php echo htmlspecialchars($_POST['report_title'] ?? ''); ?>">
                <small class="text-muted">الحد الأقصى 300 حرف</small>
            </div>
            
            <div class="form-group">
                <label for="report_description">
                    <i class="fa fa-align-right"></i> تفاصيل البلاغ *
                </label>
                <textarea id="report_description" 
                          name="report_description" 
                          class="form-control" 
                          placeholder="اكتب تفاصيل البلاغ بشكل واضح ومفصل..."
                          required
                          rows="8"><?php echo htmlspecialchars($_POST['report_description'] ?? ''); ?></textarea>
                <small class="text-muted">اكتب وصفاً مفصلاً للحادث أو المشكلة الأمنية</small>
            </div>
            
            <div class="form-group">
                <label>
                    <i class="fa fa-paperclip"></i> المرفقات (صور أو فيديوهات)
                </label>
                <div class="file-upload-section" id="fileUploadSection">
                    <div class="upload-icon">
                        <i class="fa fa-cloud-upload" style="font-size: 48px; color: #667eea; margin-bottom: 15px;"></i>
                    </div>
                    <p><strong>اسحب الملفات هنا أو انقر للاختيار</strong></p>
                    <p class="text-muted">يمكنك رفع صور (JPG, PNG, GIF) أو فيديوهات (MP4, AVI, MOV)</p>
                    <input type="file" 
                           name="attachments[]" 
                           id="fileInput" 
                           class="file-input" 
                           multiple 
                           accept="image/*,video/*"
                           style="display: none;">
                    <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('fileInput').click();">
                        <i class="fa fa-folder-open"></i> اختيار الملفات
                    </button>
                </div>
                
                <div class="file-info">
                    <small>
                        <i class="fa fa-info-circle"></i> 
                        <strong>معلومات مهمة:</strong><br>
                        • الحد الأقصى لحجم الصور: 5 ميجابايت<br>
                        • الحد الأقصى لحجم الفيديوهات: 50 ميجابايت<br>
                        • أنواع الصور المسموحة: JPG, JPEG, PNG, GIF<br>
                        • أنواع الفيديوهات المسموحة: MP4, AVI, MOV, WMV
                    </small>
                </div>
                
                <div class="file-preview" id="filePreview"></div>
            </div>
            
            <div class="submit-section">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fa fa-send"></i> إرسال البلاغ
                </button>
                <br><br>
                <p class="text-muted">
                    <small>سيتم إرسال البلاغ إلى مدير الأمن المسؤول عن المشروع للمراجعة والاعتماد</small>
                </p>
            </div>
        </form>
    </div>
</div>

<script>
let selectedFiles = [];

// إعداد drag and drop
document.addEventListener('DOMContentLoaded', function() {
    const fileUploadSection = document.getElementById('fileUploadSection');
    const fileInput = document.getElementById('fileInput');
    
    // Drag and drop events
    fileUploadSection.addEventListener('dragover', function(e) {
        e.preventDefault();
        fileUploadSection.classList.add('dragover');
    });
    
    fileUploadSection.addEventListener('dragleave', function(e) {
        e.preventDefault();
        fileUploadSection.classList.remove('dragover');
    });
    
    fileUploadSection.addEventListener('drop', function(e) {
        e.preventDefault();
        fileUploadSection.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        handleFileSelection(files);
    });
    
    // Click to select files
    fileUploadSection.addEventListener('click', function() {
        fileInput.click();
    });
    
    // File input change
    fileInput.addEventListener('change', function() {
        handleFileSelection(this.files);
    });
    
    // Form submission
    document.getElementById('reportForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> جاري الإرسال...';
    });
});

function handleFileSelection(files) {
    const maxFiles = 10;
    const maxImageSize = 5 * 1024 * 1024; // 5MB
    const maxVideoSize = 50 * 1024 * 1024; // 50MB
    const allowedImages = ['jpg', 'jpeg', 'png', 'gif'];
    const allowedVideos = ['mp4', 'avi', 'mov', 'wmv'];
    
    if (selectedFiles.length + files.length > maxFiles) {
        alert(`يمكنك رفع حد أقصى ${maxFiles} ملفات`);
        return;
    }
    
    for (let file of files) {
        const extension = file.name.split('.').pop().toLowerCase();
        let isValid = false;
        let maxSize = 0;
        
        if (allowedImages.includes(extension)) {
            isValid = true;
            maxSize = maxImageSize;
        } else if (allowedVideos.includes(extension)) {
            isValid = true;
            maxSize = maxVideoSize;
        }
        
        if (!isValid) {
            alert(`نوع الملف ${file.name} غير مدعوم`);
            continue;
        }
        
        if (file.size > maxSize) {
            const sizeMB = Math.round(maxSize / (1024 * 1024));
            alert(`حجم الملف ${file.name} كبير جداً. الحد الأقصى ${sizeMB} ميجابايت`);
            continue;
        }
        
        selectedFiles.push(file);
    }
    
    updateFilePreview();
    updateFileInput();
}

function updateFilePreview() {
    const preview = document.getElementById('filePreview');
    preview.innerHTML = '';
    
    selectedFiles.forEach((file, index) => {
        const div = document.createElement('div');
        div.className = 'file-preview-item';
        
        const extension = file.name.split('.').pop().toLowerCase();
        const isImage = ['jpg', 'jpeg', 'png', 'gif'].includes(extension);
        const icon = isImage ? 'fa-image' : 'fa-video-camera';
        
        div.innerHTML = `
            <i class="fa ${icon} file-icon"></i>
            <span title="${file.name}">${file.name.length > 20 ? file.name.substring(0, 20) + '...' : file.name}</span>
            <span class="remove-file" onclick="removeFile(${index})" title="حذف الملف">&times;</span>
        `;
        
        preview.appendChild(div);
    });
}

function removeFile(index) {
    selectedFiles.splice(index, 1);
    updateFilePreview();
    updateFileInput();
}

function updateFileInput() {
    const fileInput = document.getElementById('fileInput');
    const dataTransfer = new DataTransfer();
    
    selectedFiles.forEach(file => {
        dataTransfer.items.add(file);
    });
    
    fileInput.files = dataTransfer.files;
}

// تحسين تجربة المستخدم
document.getElementById('report_title').addEventListener('input', function() {
    const remaining = 300 - this.value.length;
    if (remaining < 50) {
        this.style.borderColor = remaining < 0 ? '#dc3545' : '#ffc107';
    } else {
        this.style.borderColor = '#e1e5e9';
    }
});

// منع فقدان البيانات عند مغادرة الصفحة
let formChanged = false;
document.querySelectorAll('input, textarea').forEach(element => {
    element.addEventListener('change', () => {
        formChanged = true;
    });
});

window.addEventListener('beforeunload', function(e) {
    if (formChanged && !document.getElementById('submitBtn').disabled) {
        e.preventDefault();
        e.returnValue = 'سيتم فقدان البيانات المدخلة. هل تريد المغادرة؟';
    }
});

document.getElementById('reportForm').addEventListener('submit', function() {
    formChanged = false;
});
</script>

<?php require_once 'include/footer.php'; ?>
