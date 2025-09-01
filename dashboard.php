<?php
/**
 * لوحة التحكم الرئيسية
 * Main Dashboard
 */

require_once 'constants/auth.php';

// التحقق من تسجيل الدخول
requireAuth();

// الحصول على بيانات المستخدم الحالي
$currentUser = getCurrentUser();

// الحصول على الإحصائيات
$stats = fetchSingle("SELECT * FROM dashboard_stats");

// الحصول على المشاريع حسب صلاحية المستخدم
$projects = getUserProjects();

// الحصول على أحدث البلاغات المنشورة
$recentReports = [];
if ($currentUser['user_type'] === 'admin') {
    $sql = "SELECT * FROM report_details WHERE status = 'published' ORDER BY publish_date DESC LIMIT 10";
    $recentReports = executeQuery($sql);
} elseif ($currentUser['user_type'] === 'security_manager') {
    $sql = "SELECT * FROM report_details WHERE status = 'published' AND security_manager_username = ? ORDER BY publish_date DESC LIMIT 10";
    $recentReports = executeQuery($sql, [$currentUser['username']]);
} else {
    $sql = "SELECT * FROM report_details WHERE status = 'published' ORDER BY publish_date DESC LIMIT 10";
    $recentReports = executeQuery($sql);
}

// الحصول على البلاغ المحدد إذا تم اختياره
$selectedReport = null;
$selectedReportAttachments = [];
$selectedReportComments = [];
if (isset($_GET['report_id']) && !empty($_GET['report_id'])) {
    $reportId = intval($_GET['report_id']);
    
    // التحقق من صلاحية الوصول للبلاغ
    if (canAccessReport($reportId) || $currentUser['user_type'] === 'admin') {
        $sql = "SELECT * FROM report_details WHERE id = ?";
        $selectedReport = fetchSingle($sql, [$reportId]);
        
        if ($selectedReport) {
            // الحصول على مرفقات البلاغ
            $sql = "SELECT * FROM report_attachments WHERE report_id = ? ORDER BY upload_date ASC";
            $selectedReportAttachments = executeQuery($sql, [$reportId]);
            
            // الحصول على تعليقات البلاغ
            $sql = "SELECT rc.*, u.full_name, u.user_type 
                    FROM report_comments rc 
                    JOIN users u ON rc.user_id = u.id 
                    WHERE rc.report_id = ? AND rc.is_active = 1 
                    ORDER BY rc.comment_date ASC";
            $selectedReportComments = executeQuery($sql, [$reportId]);
        }
    }
}

?>

<?php require_once 'include/header.php'; ?>

<style>
.dashboard-container {
    display: flex;
    height: calc(100vh - 70px);
    gap: 10px;
    padding: 10px;
    background-color: #f8f9fa;
}

.left-panel {
    width: 300px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow-y: auto;
}

.right-panel {
    width: 300px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow-y: auto;
}

.center-panel {
    flex: 1;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow-y: auto;
    padding: 20px;
}

.panel-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px;
    border-radius: 8px 8px 0 0;
    text-align: center;
    font-weight: bold;
}

.panel-content {
    padding: 15px;
}

.project-item {
    padding: 12px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 5px;
    margin-bottom: 5px;
}

.project-item:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
}

.project-item.active {
    background-color: #e3f2fd;
    border-left: 4px solid #2196f3;
}

.project-code {
    font-weight: bold;
    color: #333;
    font-size: 14px;
}

.project-name {
    color: #666;
    font-size: 12px;
    margin-top: 3px;
}

.report-item {
    padding: 12px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 5px;
    margin-bottom: 8px;
}

.report-item:hover {
    background-color: #f8f9fa;
    transform: translateX(-5px);
}

.report-item.active {
    background-color: #e8f5e8;
    border-right: 4px solid #4caf50;
}

.report-title {
    font-weight: bold;
    color: #333;
    font-size: 13px;
    margin-bottom: 3px;
}

.report-meta {
    font-size: 11px;
    color: #666;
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

.report-detail {
    text-align: center;
}

.report-detail h3 {
    color: #333;
    margin-bottom: 20px;
    border-bottom: 2px solid #667eea;
    padding-bottom: 10px;
}

.report-meta-info {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: right;
}

.slideshow-container {
    position: relative;
    max-width: 100%;
    margin: auto;
    margin-bottom: 20px;
}

.slide {
    display: none;
    text-align: center;
}

.slide.active {
    display: block;
}

.slide img, .slide video {
    width: 100%;
    max-height: 400px;
    object-fit: contain;
    border-radius: 8px;
}

.prev, .next {
    cursor: pointer;
    position: absolute;
    top: 50%;
    width: auto;
    padding: 16px;
    margin-top: -22px;
    color: white;
    font-weight: bold;
    font-size: 18px;
    transition: 0.3s ease;
    border-radius: 0 3px 3px 0;
    background-color: rgba(0,0,0,0.5);
    user-select: none;
}

.next {
    right: 0;
    border-radius: 3px 0 0 3px;
}

.prev:hover, .next:hover {
    background-color: rgba(0,0,0,0.8);
}

.dots-container {
    text-align: center;
    margin-top: 10px;
}

.dot {
    cursor: pointer;
    height: 15px;
    width: 15px;
    margin: 0 5px;
    background-color: #bbb;
    border-radius: 50%;
    display: inline-block;
    transition: background-color 0.3s ease;
}

.dot.active, .dot:hover {
    background-color: #717171;
}

.comment-section {
    margin-top: 30px;
    border-top: 2px solid #eee;
    padding-top: 20px;
}

.comment-item {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
    border-left: 4px solid #667eea;
}

.comment-header {
    font-weight: bold;
    color: #333;
    margin-bottom: 5px;
}

.comment-meta {
    font-size: 12px;
    color: #666;
    margin-bottom: 10px;
}

.comment-text {
    color: #444;
    line-height: 1.5;
}

.no-selection {
    text-align: center;
    color: #666;
    padding: 50px 20px;
}

.no-selection i {
    font-size: 64px;
    color: #ddd;
    margin-bottom: 20px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
}

.stat-number {
    font-size: 32px;
    font-weight: bold;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 14px;
    opacity: 0.9;
}

/* Report cards styles */
.reports-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.report-card {
    background: white;
    border: 1px solid #e1e5e9;
    border-radius: 10px;
    padding: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.report-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    border-color: #667eea;
}

.report-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f0f0f0;
}

.report-card-header h4 {
    margin: 0;
    color: #333;
    font-size: 16px;
    line-height: 1.4;
    flex: 1;
    margin-left: 10px;
}

.report-card-content {
    text-align: right;
}

.report-description {
    color: #666;
    line-height: 1.5;
    margin-bottom: 15px;
    font-size: 14px;
}

.report-card-meta {
    font-size: 12px;
    color: #888;
}

.report-card-meta > div {
    margin-bottom: 5px;
}

.report-card-meta i {
    width: 15px;
    margin-left: 5px;
    color: #667eea;
}

.attachments-info {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #f0f0f0;
}

.attachments-info span {
    margin-left: 15px;
    color: #667eea;
    font-weight: bold;
}

.recent-reports-display h3 {
    color: #333;
    margin-bottom: 20px;
    text-align: center;
    padding-bottom: 15px;
    border-bottom: 2px solid #667eea;
}

@media (max-width: 768px) {
    .dashboard-container {
        flex-direction: column;
        height: auto;
    }
    
    .left-panel, .right-panel {
        width: 100%;
        margin-bottom: 10px;
    }
    
    .center-panel {
        min-height: 400px;
    }
    
    .reports-grid {
        grid-template-columns: 1fr;
    }
    
    .report-card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .report-card-header h4 {
        margin-bottom: 10px;
        margin-left: 0;
    }
}
</style>

<div class="dashboard-container">
    <!-- Left Panel - Projects -->
    <div class="left-panel">
        <div class="panel-header">
            <i class="fa fa-building"></i> المشاريع
        </div>
        <div class="panel-content">
            <?php if (empty($projects)): ?>
                <p class="text-muted text-center">لا توجد مشاريع متاحة</p>
            <?php else: ?>
                <?php foreach ($projects as $project): ?>
                    <div class="project-item" onclick="filterReportsByProject(<?php echo $project['id']; ?>)">
                        <div class="project-code"><?php echo htmlspecialchars($project['project_code']); ?></div>
                        <div class="project-name"><?php echo htmlspecialchars($project['project_name']); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Center Panel - Report Detail -->
    <div class="center-panel">
        <?php if ($selectedReport): ?>
            <div class="report-detail">
                <h3><i class="fa fa-file-text"></i> <?php echo htmlspecialchars($selectedReport['report_title']); ?></h3>
                
                <div class="report-meta-info">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>المشروع:</strong> <?php echo htmlspecialchars($selectedReport['project_name']); ?><br>
                            <strong>مقدم البلاغ:</strong> <?php echo htmlspecialchars($selectedReport['submitted_by_name']); ?><br>
                            <strong>تاريخ التقديم:</strong> <?php echo date('Y-m-d H:i', strtotime($selectedReport['submission_date'])); ?>
                        </div>
                        <div class="col-md-6">
                            <strong>مستوى الخطورة:</strong> 
                            <?php if ($selectedReport['danger_level']): ?>
                                <span class="danger-level <?php echo $selectedReport['danger_level']; ?>">
                                    <?php 
                                    $levels = ['low' => 'منخفض', 'medium' => 'متوسط', 'high' => 'عالي'];
                                    echo $levels[$selectedReport['danger_level']];
                                    ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted">غير محدد</span>
                            <?php endif; ?>
                            <br>
                            <strong>الحالة:</strong> 
                            <?php 
                            $statusLabels = [
                                'pending' => 'قيد المراجعة',
                                'approved' => 'معتمد',
                                'published' => 'منشور',
                                'rejected' => 'مرفوض'
                            ];
                            echo $statusLabels[$selectedReport['status']];
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Slideshow for attachments -->
                <?php if (!empty($selectedReportAttachments)): ?>
                    <div class="slideshow-container">
                        <?php foreach ($selectedReportAttachments as $index => $attachment): ?>
                            <div class="slide <?php echo $index === 0 ? 'active' : ''; ?>">
                                <?php if ($attachment['file_type'] === 'image'): ?>
                                    <img src="<?php echo htmlspecialchars($attachment['file_path']); ?>" 
                                         alt="صورة البلاغ" onerror="this.src='assests/icons/report.png'">
                                <?php else: ?>
                                    <video controls>
                                        <source src="<?php echo htmlspecialchars($attachment['file_path']); ?>" type="video/mp4">
                                        المتصفح لا يدعم تشغيل الفيديو
                                    </video>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        
                        <?php if (count($selectedReportAttachments) > 1): ?>
                            <a class="prev" onclick="changeSlide(-1)">&#10094;</a>
                            <a class="next" onclick="changeSlide(1)">&#10095;</a>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (count($selectedReportAttachments) > 1): ?>
                        <div class="dots-container">
                            <?php foreach ($selectedReportAttachments as $index => $attachment): ?>
                                <span class="dot <?php echo $index === 0 ? 'active' : ''; ?>" 
                                      onclick="currentSlide(<?php echo $index + 1; ?>)"></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Report Description -->
                <div class="panel" style="margin-top: 20px; text-align: right;">
                    <h4><i class="fa fa-align-right"></i> وصف البلاغ</h4>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; line-height: 1.6;">
                        <?php echo nl2br(htmlspecialchars($selectedReport['report_description'])); ?>
                    </div>
                </div>

                <!-- Comments Section -->
                <?php if (!empty($selectedReportComments)): ?>
                    <div class="comment-section">
                        <h4><i class="fa fa-comments"></i> التعليقات</h4>
                        <?php foreach ($selectedReportComments as $comment): ?>
                            <div class="comment-item">
                                <div class="comment-header">
                                    <?php echo htmlspecialchars($comment['full_name']); ?>
                                    <?php if ($comment['user_type'] === 'security_manager'): ?>
                                        <span class="badge badge-primary">مدير أمن</span>
                                    <?php elseif ($comment['user_type'] === 'admin'): ?>
                                        <span class="badge badge-danger">مدير النظام</span>
                                    <?php endif; ?>
                                </div>
                                <div class="comment-meta">
                                    <i class="fa fa-clock-o"></i> 
                                    <?php echo date('Y-m-d H:i', strtotime($comment['comment_date'])); ?>
                                </div>
                                <div class="comment-text">
                                    <?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Add Comment Form (for authorized users) -->
                <?php if ($currentUser['user_type'] !== 'supervisor'): ?>
                    <div style="margin-top: 30px;">
                        <h4><i class="fa fa-plus"></i> إضافة تعليق</h4>
                        <form id="commentForm" style="text-align: right;">
                            <input type="hidden" name="report_id" value="<?php echo $selectedReport['id']; ?>">
                            <div class="form-group">
                                <textarea name="comment_text" class="form-control" rows="3" 
                                          placeholder="اكتب تعليقك هنا..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-send"></i> إرسال التعليق
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Display recent published reports when no specific report is selected -->
            <div class="recent-reports-display">
                <h3><i class="fa fa-newspaper-o"></i> أحدث البلاغات المنشورة</h3>
                
                <?php if (!empty($recentReports)): ?>
                    <div class="reports-grid">
                        <?php foreach ($recentReports as $report): ?>
                            <div class="report-card" onclick="selectReport(<?php echo $report['id']; ?>)">
                                <div class="report-card-header">
                                    <h4><?php echo htmlspecialchars($report['report_title']); ?></h4>
                                    <span class="danger-level <?php echo $report['danger_level'] ?: 'low'; ?>">
                                        <?php 
                                        $levels = ['low' => 'منخفض', 'medium' => 'متوسط', 'high' => 'عالي'];
                                        echo $levels[$report['danger_level']] ?? 'غير محدد';
                                        ?>
                                    </span>
                                </div>
                                <div class="report-card-content">
                                    <p class="report-description">
                                        <?php echo htmlspecialchars(substr($report['report_description'], 0, 150)) . (strlen($report['report_description']) > 150 ? '...' : ''); ?>
                                    </p>
                                    <div class="report-card-meta">
                                        <div><i class="fa fa-building"></i> <?php echo htmlspecialchars($report['project_name']); ?></div>
                                        <div><i class="fa fa-user"></i> <?php echo htmlspecialchars($report['submitted_by_name']); ?></div>
                                        <div><i class="fa fa-clock-o"></i> <?php echo date('Y-m-d H:i', strtotime($report['publish_date'])); ?></div>
                                        <?php if ($report['image_count'] > 0 || $report['video_count'] > 0): ?>
                                        <div class="attachments-info">
                                            <?php if ($report['image_count'] > 0): ?>
                                                <span><i class="fa fa-image"></i> <?php echo $report['image_count']; ?> صور</span>
                                            <?php endif; ?>
                                            <?php if ($report['video_count'] > 0): ?>
                                                <span><i class="fa fa-video-camera"></i> <?php echo $report['video_count']; ?> فيديو</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-selection">
                        <i class="fa fa-file-text-o"></i>
                        <h3>لا توجد بلاغات منشورة</h3>
                        <p>لم يتم نشر أي بلاغات بعد</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Right Panel - Recent Reports -->
    <div class="right-panel">
        <div class="panel-header">
            <i class="fa fa-clock-o"></i> أحدث البلاغات
        </div>
        <div class="panel-content" id="reportsContainer">
            <?php if (empty($recentReports)): ?>
                <p class="text-muted text-center">لا توجد بلاغات منشورة</p>
            <?php else: ?>
                <?php foreach ($recentReports as $report): ?>
                    <div class="report-item <?php echo isset($_GET['report_id']) && $_GET['report_id'] == $report['id'] ? 'active' : ''; ?>" 
                         onclick="selectReport(<?php echo $report['id']; ?>)">
                        <div class="report-title"><?php echo htmlspecialchars(substr($report['report_title'], 0, 50)) . (strlen($report['report_title']) > 50 ? '...' : ''); ?></div>
                        <div class="report-meta">
                            <span class="danger-level <?php echo $report['danger_level'] ?: 'low'; ?>">
                                <?php 
                                $levels = ['low' => 'منخفض', 'medium' => 'متوسط', 'high' => 'عالي'];
                                echo $levels[$report['danger_level']] ?? 'غير محدد';
                                ?>
                            </span>
                            <br>
                            <i class="fa fa-building"></i> <?php echo htmlspecialchars($report['project_name']); ?>
                            <br>
                            <i class="fa fa-clock-o"></i> <?php echo date('Y-m-d', strtotime($report['publish_date'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Statistics at the top if admin -->
<?php if ($currentUser['user_type'] === 'admin' && $stats): ?>
<script>
$(document).ready(function() {
    // إضافة الإحصائيات في أعلى الصفحة
    var statsHtml = `
        <div class="stats-grid" style="margin: 20px;">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_reports']; ?></div>
                <div class="stat-label">إجمالي البلاغات</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['pending_reports']; ?></div>
                <div class="stat-label">بلاغات قيد المراجعة</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['published_reports']; ?></div>
                <div class="stat-label">بلاغات منشورة</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_projects']; ?></div>
                <div class="stat-label">المشاريع</div>
            </div>
        </div>
    `;
    $('body').prepend(statsHtml);
});
</script>
<?php endif; ?>

<script>
// متغيرات للسلايد شو
let slideIndex = 0;

function changeSlide(n) {
    showSlide(slideIndex += n);
}

function currentSlide(n) {
    showSlide(slideIndex = n - 1);
}

function showSlide(n) {
    let slides = document.querySelectorAll('.slide');
    let dots = document.querySelectorAll('.dot');
    
    if (n >= slides.length) slideIndex = 0;
    if (n < 0) slideIndex = slides.length - 1;
    
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    
    if (slides[slideIndex]) {
        slides[slideIndex].classList.add('active');
    }
    if (dots[slideIndex]) {
        dots[slideIndex].classList.add('active');
    }
}

// اختيار البلاغ
function selectReport(reportId) {
    window.location.href = `dashboard.php?report_id=${reportId}`;
}

// تصفية البلاغات حسب المشروع
function filterReportsByProject(projectId) {
    $.ajax({
        url: 'php_actions/get_project_reports.php',
        method: 'POST',
        data: { project_id: projectId },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                updateReportsContainer(response.reports);
            }
        },
        error: function() {
            console.log('خطأ في تحميل بلاغات المشروع');
        }
    });
}

// تحديث حاوية البلاغات
function updateReportsContainer(reports) {
    let html = '';
    if (reports.length === 0) {
        html = '<p class="text-muted text-center">لا توجد بلاغات لهذا المشروع</p>';
    } else {
        reports.forEach(function(report) {
            let dangerLevel = report.danger_level || 'low';
            let dangerText = {'low': 'منخفض', 'medium': 'متوسط', 'high': 'عالي'}[dangerLevel];
            
            html += `
                <div class="report-item" onclick="selectReport(${report.id})">
                    <div class="report-title">${report.report_title.substring(0, 50)}${report.report_title.length > 50 ? '...' : ''}</div>
                    <div class="report-meta">
                        <span class="danger-level ${dangerLevel}">${dangerText}</span><br>
                        <i class="fa fa-building"></i> ${report.project_name}<br>
                        <i class="fa fa-clock-o"></i> ${new Date(report.publish_date).toLocaleDateString('ar-SA')}
                    </div>
                </div>
            `;
        });
    }
    $('#reportsContainer').html(html);
}

// إرسال التعليق
$('#commentForm').on('submit', function(e) {
    e.preventDefault();
    
    let formData = $(this).serialize();
    
    $.ajax({
        url: 'php_actions/add_comment.php',
        method: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                location.reload(); // إعادة تحميل الصفحة لإظهار التعليق الجديد
            } else {
                alert('خطأ في إضافة التعليق: ' + response.message);
            }
        },
        error: function() {
            alert('خطأ في الشبكة');
        }
    });
});

// تحديث الإشعارات كل دقيقة
setInterval(function() {
    checkNotifications();
}, 60000);

function checkNotifications() {
    $.ajax({
        url: 'php_actions/check_notifications.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.unread_count > 0) {
                // تحديث عداد الإشعارات في الـ header
                updateNotificationBadge(response.unread_count);
            }
        }
    });
}

function updateNotificationBadge(count) {
    let badge = $('.notification-badge');
    if (badge.length === 0) {
        // إنشاء بادج الإشعارات إذا لم يكن موجوداً
        $('#userDropdown').before(`
            <li style="position: relative;">
                <a href="#" onclick="showNotifications()">
                    <i class="fa fa-bell"></i>
                    <span class="notification-badge badge badge-danger" style="position: absolute; top: 5px; right: 5px; font-size: 10px;">${count}</span>
                </a>
            </li>
        `);
    } else {
        badge.text(count).show();
    }
}

function showNotifications() {
    // يمكن إضافة modal أو dropdown للإشعارات هنا
    window.location.href = 'notifications.php';
}
</script>

<?php require_once 'include/footer.php'; ?>
