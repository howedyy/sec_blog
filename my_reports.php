<?php
/**
 * صفحة بلاغاتي - للمشرفين
 * My Reports Page - For Supervisors
 */

require_once 'constants/auth.php';

// التحقق من تسجيل الدخول وأن المستخدم مشرف
requireAuth('my_reports.php', 'view');

$currentUser = getCurrentUser();

// التحقق من أن المستخدم مشرف
if ($currentUser['user_type'] !== 'supervisor') {
    header('Location: dashboard.php?error=no_permission');
    exit();
}

// الحصول على بلاغات المستخدم الحالي
$sql = "SELECT * FROM report_details WHERE submitted_by_username = ? ORDER BY submission_date DESC";
$myReports = executeQuery($sql, [$currentUser['username']]);

?>

<?php require_once 'include/header.php'; ?>

<style>
.my-reports-container {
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

.stats-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    text-align: center;
    border-left: 4px solid #667eea;
}

.stat-number {
    font-size: 28px;
    font-weight: bold;
    color: #667eea;
    margin-bottom: 5px;
}

.stat-label {
    color: #666;
    font-size: 14px;
}

.reports-table-container {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow: hidden;
}

.table-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
    font-weight: bold;
}

.reports-table {
    width: 100%;
    border-collapse: collapse;
}

.reports-table th,
.reports-table td {
    padding: 12px 15px;
    text-align: right;
    border-bottom: 1px solid #eee;
}

.reports-table th {
    background: #f8f9fa;
    font-weight: bold;
    color: #333;
}

.reports-table tr:hover {
    background: #f8f9fa;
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

.action-btn {
    padding: 4px 8px;
    margin: 0 2px;
    border: none;
    border-radius: 3px;
    font-size: 11px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn-view {
    background: #17a2b8;
    color: white;
}

.btn-edit {
    background: #ffc107;
    color: #212529;
}

.btn-delete {
    background: #dc3545;
    color: white;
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

.add-report-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 25px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    transition: transform 0.3s ease;
    margin-top: 20px;
}

.add-report-btn:hover {
    transform: translateY(-2px);
    color: white;
    text-decoration: none;
}

@media (max-width: 768px) {
    .my-reports-container {
        padding: 10px;
    }
    
    .stats-cards {
        grid-template-columns: 1fr;
    }
    
    .reports-table {
        font-size: 12px;
    }
    
    .reports-table th,
    .reports-table td {
        padding: 8px 10px;
    }
}
</style>

<div class="my-reports-container">
    <div class="page-header">
        <h2><i class="fa fa-list-alt"></i> بلاغاتي</h2>
        <p class="text-muted">عرض جميع البلاغات التي قمت بتقديمها</p>
    </div>
    
    <!-- إحصائيات البلاغات -->
    <?php
    $stats = [
        'total' => count($myReports),
        'pending' => count(array_filter($myReports, fn($r) => $r['status'] === 'pending')),
        'approved' => count(array_filter($myReports, fn($r) => $r['status'] === 'approved')),
        'published' => count(array_filter($myReports, fn($r) => $r['status'] === 'published')),
        'rejected' => count(array_filter($myReports, fn($r) => $r['status'] === 'rejected'))
    ];
    ?>
    
    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total']; ?></div>
            <div class="stat-label">إجمالي البلاغات</div>
        </div>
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
    
    <?php if (empty($myReports)): ?>
        <div class="reports-table-container">
            <div class="table-header">
                <i class="fa fa-list"></i> بلاغاتي
            </div>
            <div class="empty-state">
                <i class="fa fa-file-text-o"></i>
                <h3>لم تقم بتقديم أي بلاغات بعد</h3>
                <p>ابدأ بإضافة بلاغك الأول</p>
                <a href="add_report.php" class="add-report-btn">
                    <i class="fa fa-plus"></i> إضافة بلاغ جديد
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="reports-table-container">
            <div class="table-header">
                <i class="fa fa-list"></i> بلاغاتي (<?php echo count($myReports); ?> بلاغ)
                <a href="add_report.php" class="add-report-btn" style="float: left; margin-top: -5px; padding: 8px 16px;">
                    <i class="fa fa-plus"></i> إضافة بلاغ جديد
                </a>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="reports-table">
                    <thead>
                        <tr>
                            <th>عنوان البلاغ</th>
                            <th>المشروع</th>
                            <th>الحالة</th>
                            <th>مستوى الخطورة</th>
                            <th>تاريخ التقديم</th>
                            <th>مرفقات</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($myReports as $report): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($report['report_title']); ?></strong>
                                    <br>
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars(substr($report['report_description'], 0, 80)) . (strlen($report['report_description']) > 80 ? '...' : ''); ?>
                                    </small>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($report['project_name']); ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo htmlspecialchars($report['project_code']); ?></small>
                                </td>
                                <td>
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
                                </td>
                                <td>
                                    <?php if ($report['danger_level']): ?>
                                        <span class="danger-level <?php echo $report['danger_level']; ?>">
                                            <?php 
                                            $levels = ['low' => 'منخفض', 'medium' => 'متوسط', 'high' => 'عالي'];
                                            echo $levels[$report['danger_level']];
                                            ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">غير محدد</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo date('Y-m-d', strtotime($report['submission_date'])); ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo date('H:i', strtotime($report['submission_date'])); ?></small>
                                </td>
                                <td>
                                    <?php if ($report['image_count'] > 0 || $report['video_count'] > 0): ?>
                                        <small>
                                            <?php if ($report['image_count'] > 0): ?>
                                                <i class="fa fa-image"></i> <?php echo $report['image_count']; ?>
                                            <?php endif; ?>
                                            <?php if ($report['video_count'] > 0): ?>
                                                <i class="fa fa-video-camera"></i> <?php echo $report['video_count']; ?>
                                            <?php endif; ?>
                                        </small>
                                    <?php else: ?>
                                        <span class="text-muted">لا يوجد</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="dashboard.php?report_id=<?php echo $report['id']; ?>" class="action-btn btn-view" title="عرض التفاصيل">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <?php if ($report['status'] === 'pending'): ?>
                                        <a href="edit_report.php?id=<?php echo $report['id']; ?>" class="action-btn btn-edit" title="تعديل">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button class="action-btn btn-delete" onclick="deleteReport(<?php echo $report['id']; ?>)" title="حذف">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function deleteReport(reportId) {
    if (confirm('هل أنت متأكد من حذف هذا البلاغ؟ لا يمكن التراجع عن هذا الإجراء.')) {
        $.ajax({
            url: 'php_actions/delete_report.php',
            method: 'POST',
            data: { 
                report_id: reportId,
                csrf_token: '<?php echo generateCSRFToken(); ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('تم حذف البلاغ بنجاح');
                    location.reload();
                } else {
                    alert('خطأ في حذف البلاغ: ' + response.message);
                }
            },
            error: function() {
                alert('خطأ في الشبكة');
            }
        });
    }
}

// تحديث الصفحة كل 5 دقائق للحصول على آخر التحديثات
setInterval(function() {
    location.reload();
}, 300000);
</script>

<?php require_once 'include/footer.php'; ?>
