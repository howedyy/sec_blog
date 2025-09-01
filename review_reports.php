<?php
/**
 * صفحة مراجعة البلاغات لمديري الأمن
 * Review Reports Page for Security Managers
 */

require_once 'constants/auth.php';

// التحقق من تسجيل الدخول وأن المستخدم مدير أمن
requireAuth('review_reports.php', 'view');

$currentUser = getCurrentUser();

// التحقق من أن المستخدم مدير أمن أو أدمن
if (!in_array($currentUser['user_type'], ['security_manager', 'admin'])) {
    header('Location: dashboard.php?error=no_permission');
    exit();
}

$error = '';
$success = '';

// الحصول على البلاغات حسب نوع المستخدم
$reports = [];
if ($currentUser['user_type'] === 'admin') {
    // الأدمن يرى جميع البلاغات
    $sql = "SELECT * FROM report_details ORDER BY submission_date DESC";
    $reports = executeQuery($sql);
} else {
    // مدير الأمن يرى بلاغات مشروعه فقط
    $sql = "SELECT * FROM report_details WHERE security_manager_username = ? ORDER BY submission_date DESC";
    $reports = executeQuery($sql, [$currentUser['username']]);
}

// التحقق من الرسائل في URL
if (isset($_GET['success'])) {
    $success = $_GET['success'];
}
if (isset($_GET['error'])) {
    $error = $_GET['error'];
}

// تم نقل جميع دوال معالجة البلاغات إلى php_actions/review_reports_action.php

// إنشاء CSRF token
$csrfToken = generateCSRFToken();
?>

<?php require_once 'include/header.php'; ?>

<style>
.review-container {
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

.page-header h2 {
    color: #333;
    margin-bottom: 10px;
}

.filters-section {
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.reports-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
    gap: 20px;
}

.report-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.report-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.2);
}

.report-header {
    padding: 15px;
    border-bottom: 1px solid #eee;
    position: relative;
}

.report-title {
    font-weight: bold;
    color: #333;
    margin-bottom: 8px;
    font-size: 16px;
    line-height: 1.4;
}

.report-meta {
    font-size: 13px;
    color: #666;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
}

.status-badge.pending {
    background: #fff3cd;
    color: #856404;
}

.status-badge.approved {
    background: #d1ecf1;
    color: #0c5460;
}

.status-badge.published {
    background: #d4edda;
    color: #155724;
}

.status-badge.rejected {
    background: #f8d7da;
    color: #721c24;
}

.danger-level {
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: bold;
    text-transform: uppercase;
}

.danger-level.high {
    background-color: #ffebee;
    color: #c62828;
}

.danger-level.medium {
    background-color: #fff3e0;
    color: #ef6c00;
}

.danger-level.low {
    background-color: #e8f5e8;
    color: #2e7d32;
}

.report-content {
    padding: 15px;
}

.report-description {
    color: #555;
    line-height: 1.5;
    margin-bottom: 15px;
    max-height: 100px;
    overflow: hidden;
    position: relative;
}

.report-description.expanded {
    max-height: none;
}

.expand-btn {
    color: #667eea;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}

.attachments-info {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    font-size: 12px;
    color: #666;
    margin-bottom: 15px;
}

.report-actions {
    padding: 15px;
    border-top: 1px solid #eee;
    background: #f8f9fa;
}

.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn {
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-warning {
    background: #ffc107;
    color: #212529;
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-info {
    background: #17a2b8;
    color: white;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: white;
    margin: 5% auto;
    padding: 20px;
    border-radius: 10px;
    width: 90%;
    max-width: 600px;
    max-height: 80vh;
    overflow-y: auto;
}

.modal-header {
    border-bottom: 2px solid #667eea;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: #000;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
}

.form-control {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
}

.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
}

.stat-number {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 12px;
    opacity: 0.9;
}

@media (max-width: 768px) {
    .reports-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        margin-bottom: 5px;
    }
    
    .modal-content {
        margin: 10% auto;
        width: 95%;
    }
}
</style>

<div class="review-container">
    <div class="page-header">
        <h2><i class="fa fa-clipboard"></i> مراجعة البلاغات الأمنية</h2>
        <p class="text-muted">
            <?php if ($currentUser['user_type'] === 'admin'): ?>
                مراجعة جميع البلاغات في النظام
            <?php else: ?>
                مراجعة البلاغات الخاصة بمشاريعك
            <?php endif; ?>
        </p>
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
    
    <!-- إحصائيات سريعة -->
    <div class="stats-row">
        <?php
        $stats = [
            'pending' => count(array_filter($reports, fn($r) => $r['status'] === 'pending')),
            'approved' => count(array_filter($reports, fn($r) => $r['status'] === 'approved')),
            'published' => count(array_filter($reports, fn($r) => $r['status'] === 'published')),
            'rejected' => count(array_filter($reports, fn($r) => $r['status'] === 'rejected'))
        ];
        ?>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['pending']; ?></div>
            <div class="stat-label">قيد المراجعة</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['approved']; ?></div>
            <div class="stat-label">معتمد</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['published']; ?></div>
            <div class="stat-label">منشور</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['rejected']; ?></div>
            <div class="stat-label">مرفوض</div>
        </div>
    </div>
    
    <!-- فلاتر البحث -->
    <div class="filters-section">
        <div class="row">
            <div class="col-md-3">
                <select id="statusFilter" class="form-control">
                    <option value="">جميع الحالات</option>
                    <option value="pending">قيد المراجعة</option>
                    <option value="approved">معتمد</option>
                    <option value="published">منشور</option>
                    <option value="rejected">مرفوض</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="dangerFilter" class="form-control">
                    <option value="">جميع المستويات</option>
                    <option value="high">عالي</option>
                    <option value="medium">متوسط</option>
                    <option value="low">منخفض</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" id="searchFilter" class="form-control" placeholder="البحث في العناوين...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary" onclick="clearFilters()">
                    <i class="fa fa-refresh"></i> مسح الفلاتر
                </button>
            </div>
        </div>
    </div>
    
    <!-- شبكة البلاغات -->
    <div class="reports-grid" id="reportsGrid">
        <?php if (empty($reports)): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                <i class="fa fa-inbox" style="font-size: 64px; color: #ddd; margin-bottom: 20px;"></i>
                <h3 style="color: #666;">لا توجد بلاغات</h3>
                <p style="color: #999;">لم يتم العثور على أي بلاغات للمراجعة</p>
            </div>
        <?php else: ?>
            <?php foreach ($reports as $report): ?>
                <div class="report-card" 
                     data-status="<?php echo $report['status']; ?>" 
                     data-danger="<?php echo $report['danger_level'] ?? ''; ?>"
                     data-title="<?php echo strtolower($report['report_title']); ?>">
                    
                    <div class="report-header">
                        <div class="report-title"><?php echo htmlspecialchars($report['report_title']); ?></div>
                        <div class="report-meta">
                            <span>
                                <i class="fa fa-building"></i> <?php echo htmlspecialchars($report['project_name']); ?>
                            </span>
                            <span class="status-badge <?php echo $report['status']; ?>">
                                <?php 
                                $statusLabels = [
                                    'pending' => 'قيد المراجعة',
                                    'approved' => 'معتمد',
                                    'published' => 'منشور',
                                    'rejected' => 'مرفوض'
                                ];
                                echo $statusLabels[$report['status']];
                                ?>
                            </span>
                        </div>
                        <div class="report-meta" style="margin-top: 5px;">
                            <span>
                                <i class="fa fa-user"></i> <?php echo htmlspecialchars($report['submitted_by_name']); ?>
                            </span>
                            <?php if ($report['danger_level']): ?>
                                <span class="danger-level <?php echo $report['danger_level']; ?>">
                                    <?php 
                                    $levels = ['low' => 'منخفض', 'medium' => 'متوسط', 'high' => 'عالي'];
                                    echo $levels[$report['danger_level']];
                                    ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="report-meta" style="margin-top: 5px;">
                            <small>
                                <i class="fa fa-clock-o"></i> 
                                <?php echo date('Y-m-d H:i', strtotime($report['submission_date'])); ?>
                            </small>
                        </div>
                    </div>
                    
                    <div class="report-content">
                        <div class="report-description" id="desc_<?php echo $report['id']; ?>">
                            <?php echo nl2br(htmlspecialchars(substr($report['report_description'], 0, 200))); ?>
                            <?php if (strlen($report['report_description']) > 200): ?>
                                <span class="expand-btn" onclick="toggleDescription(<?php echo $report['id']; ?>)">
                                    ... عرض المزيد
                                </span>
                                <div style="display: none;" id="full_desc_<?php echo $report['id']; ?>">
                                    <?php echo nl2br(htmlspecialchars($report['report_description'])); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($report['image_count'] > 0 || $report['video_count'] > 0): ?>
                            <div class="attachments-info">
                                <i class="fa fa-paperclip"></i>
                                <?php if ($report['image_count'] > 0): ?>
                                    <?php echo $report['image_count']; ?> صورة
                                <?php endif; ?>
                                <?php if ($report['video_count'] > 0): ?>
                                    <?php echo $report['video_count']; ?> فيديو
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($report['notes']): ?>
                            <div style="background: #fff3cd; padding: 10px; border-radius: 5px; margin-bottom: 10px; font-size: 12px;">
                                <strong>ملاحظات:</strong> <?php echo nl2br(htmlspecialchars($report['notes'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="report-actions">
                        <div class="action-buttons">
                            <a href="dashboard.php?report_id=<?php echo $report['id']; ?>" class="btn btn-info">
                                <i class="fa fa-eye"></i> عرض التفاصيل
                            </a>
                            
                            <?php if ($report['status'] === 'pending'): ?>
                                <button class="btn btn-warning" onclick="showApproveModal(<?php echo $report['id']; ?>)">
                                    <i class="fa fa-check"></i> اعتماد
                                </button>
                                <button class="btn btn-danger" onclick="showRejectModal(<?php echo $report['id']; ?>)">
                                    <i class="fa fa-times"></i> رفض
                                </button>
                                <button class="btn btn-primary" onclick="showEditModal(<?php echo $report['id']; ?>, '<?php echo addslashes($report['report_title']); ?>', '<?php echo addslashes($report['report_description']); ?>')">
                                    <i class="fa fa-edit"></i> تعديل
                                </button>
                            <?php elseif ($report['status'] === 'approved'): ?>
                                <button class="btn btn-success" onclick="publishReport(<?php echo $report['id']; ?>)">
                                    <i class="fa fa-globe"></i> نشر
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Modal اعتماد البلاغ -->
<div id="approveModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <span class="close" onclick="closeModal('approveModal')">&times;</span>
            <h3><i class="fa fa-check"></i> اعتماد البلاغ</h3>
        </div>
        <form method="POST" action="php_actions/review_reports_action.php">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="approve">
            <input type="hidden" name="report_id" id="approve_report_id">
            
            <div class="form-group">
                <label for="danger_level">مستوى الخطورة *</label>
                <select name="danger_level" id="danger_level" class="form-control" required>
                    <option value="">اختر مستوى الخطورة</option>
                    <option value="low">منخفض</option>
                    <option value="medium">متوسط</option>
                    <option value="high">عالي</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="approve_notes">ملاحظات (اختياري)</label>
                <textarea name="notes" id="approve_notes" class="form-control" rows="3" 
                          placeholder="أضف أي ملاحظات حول البلاغ..."></textarea>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" class="btn btn-warning">
                    <i class="fa fa-check"></i> اعتماد البلاغ
                </button>
                <button type="button" class="btn" onclick="closeModal('approveModal')" style="background: #6c757d; color: white; margin-left: 10px;">
                    إلغاء
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal رفض البلاغ -->
<div id="rejectModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <span class="close" onclick="closeModal('rejectModal')">&times;</span>
            <h3><i class="fa fa-times"></i> رفض البلاغ</h3>
        </div>
        <form method="POST" action="php_actions/review_reports_action.php">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="reject">
            <input type="hidden" name="report_id" id="reject_report_id">
            
            <div class="form-group">
                <label for="reject_notes">سبب الرفض *</label>
                <textarea name="notes" id="reject_notes" class="form-control" rows="4" 
                          placeholder="يرجى كتابة سبب رفض البلاغ..." required></textarea>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" class="btn btn-danger">
                    <i class="fa fa-times"></i> رفض البلاغ
                </button>
                <button type="button" class="btn" onclick="closeModal('rejectModal')" style="background: #6c757d; color: white; margin-left: 10px;">
                    إلغاء
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal تعديل البلاغ -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <span class="close" onclick="closeModal('editModal')">&times;</span>
            <h3><i class="fa fa-edit"></i> تعديل البلاغ</h3>
        </div>
        <form method="POST" action="php_actions/review_reports_action.php">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="report_id" id="edit_report_id">
            
            <div class="form-group">
                <label for="edit_title">عنوان البلاغ *</label>
                <input type="text" name="report_title" id="edit_title" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="edit_description">تفاصيل البلاغ *</label>
                <textarea name="report_description" id="edit_description" class="form-control" rows="6" required></textarea>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> حفظ التغييرات
                </button>
                <button type="button" class="btn" onclick="closeModal('editModal')" style="background: #6c757d; color: white; margin-left: 10px;">
                    إلغاء
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// إظهار modal اعتماد البلاغ
function showApproveModal(reportId) {
    document.getElementById('approve_report_id').value = reportId;
    document.getElementById('approveModal').style.display = 'block';
}

// إظهار modal رفض البلاغ
function showRejectModal(reportId) {
    document.getElementById('reject_report_id').value = reportId;
    document.getElementById('rejectModal').style.display = 'block';
}

// إظهار modal تعديل البلاغ
function showEditModal(reportId, title, description) {
    document.getElementById('edit_report_id').value = reportId;
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_description').value = description;
    document.getElementById('editModal').style.display = 'block';
}

// إغلاق modal
function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// نشر البلاغ
function publishReport(reportId) {
    if (confirm('هل أنت متأكد من نشر هذا البلاغ؟ سيصبح متاحاً لجميع مديري الأمن والإدارة العليا.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'php_actions/review_reports_action.php';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = 'csrf_token';
        csrfInput.value = '<?php echo $csrfToken; ?>';
        
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'publish';
        
        const reportIdInput = document.createElement('input');
        reportIdInput.type = 'hidden';
        reportIdInput.name = 'report_id';
        reportIdInput.value = reportId;
        
        form.appendChild(csrfInput);
        form.appendChild(actionInput);
        form.appendChild(reportIdInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// توسيع/تصغير الوصف
function toggleDescription(reportId) {
    const shortDesc = document.getElementById('desc_' + reportId);
    const fullDesc = document.getElementById('full_desc_' + reportId);
    
    if (fullDesc.style.display === 'none') {
        shortDesc.style.display = 'none';
        fullDesc.style.display = 'block';
    } else {
        shortDesc.style.display = 'block';
        fullDesc.style.display = 'none';
    }
}

// فلترة البلاغات
function filterReports() {
    const statusFilter = document.getElementById('statusFilter').value;
    const dangerFilter = document.getElementById('dangerFilter').value;
    const searchFilter = document.getElementById('searchFilter').value.toLowerCase();
    
    const cards = document.querySelectorAll('.report-card');
    
    cards.forEach(card => {
        const status = card.dataset.status;
        const danger = card.dataset.danger;
        const title = card.dataset.title;
        
        let showCard = true;
        
        if (statusFilter && status !== statusFilter) {
            showCard = false;
        }
        
        if (dangerFilter && danger !== dangerFilter) {
            showCard = false;
        }
        
        if (searchFilter && !title.includes(searchFilter)) {
            showCard = false;
        }
        
        card.style.display = showCard ? 'block' : 'none';
    });
}

// مسح الفلاتر
function clearFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('dangerFilter').value = '';
    document.getElementById('searchFilter').value = '';
    filterReports();
}

// ربط أحداث الفلترة
document.getElementById('statusFilter').addEventListener('change', filterReports);
document.getElementById('dangerFilter').addEventListener('change', filterReports);
document.getElementById('searchFilter').addEventListener('input', filterReports);

// إغلاق modal عند النقر خارجها
window.onclick = function(event) {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
}
</script>

<?php require_once 'include/footer.php'; ?>
