<?php
/**
 * صفحة المساعدة والدعم الفني
 * Help and Support Page
 */

require_once 'constants/auth.php';

// يمكن عرض المساعدة حتى بدون تسجيل دخول
$currentUser = getCurrentUser();
?>

<?php if ($currentUser): ?>
    <?php require_once 'include/header.php'; ?>
<?php else: ?>
    <!DOCTYPE html>
    <html dir="rtl" lang="ar">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>المساعدة - منصة إدارة البلاغات الأمنية</title>
        <link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="assests/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="custom/css/custom.css">
    </head>
    <body style="padding-top: 20px;">
<?php endif; ?>

<style>
.help-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
    background: #f8f9fa;
    min-height: calc(100vh - 70px);
}

.help-header {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    text-align: center;
}

.help-header h1 {
    color: #333;
    margin-bottom: 15px;
}

.help-section {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    overflow: hidden;
}

.section-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-content {
    padding: 20px;
    display: none;
}

.section-content.active {
    display: block;
}

.faq-item {
    border-bottom: 1px solid #eee;
    padding: 15px 0;
}

.faq-item:last-child {
    border-bottom: none;
}

.faq-question {
    font-weight: bold;
    color: #333;
    cursor: pointer;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 5px;
    margin-bottom: 10px;
}

.faq-answer {
    padding: 10px 20px;
    color: #555;
    line-height: 1.6;
    display: none;
}

.faq-answer.active {
    display: block;
}

.contact-info {
    background: #e9ecef;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.feature-card {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid #667eea;
}

.feature-card h4 {
    color: #333;
    margin-bottom: 10px;
}

.step-list {
    counter-reset: step-counter;
}

.step-item {
    counter-increment: step-counter;
    margin-bottom: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    position: relative;
    padding-right: 50px;
}

.step-item::before {
    content: counter(step-counter);
    position: absolute;
    right: 15px;
    top: 15px;
    background: #667eea;
    color: white;
    width: 25px;
    height: 25px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 12px;
}

@media (max-width: 768px) {
    .help-container {
        padding: 10px;
    }
    
    .feature-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="help-container">
    <div class="help-header">
        <h1><i class="fa fa-question-circle"></i> مركز المساعدة والدعم الفني</h1>
        <p class="text-muted">دليلك الشامل لاستخدام منصة إدارة البلاغات الأمنية</p>
        <?php if (!$currentUser): ?>
            <a href="login.php" class="btn btn-primary" style="margin-top: 15px;">
                <i class="fa fa-sign-in"></i> تسجيل الدخول
            </a>
        <?php endif; ?>
    </div>

    <!-- نظرة عامة على النظام -->
    <div class="help-section">
        <div class="section-header" onclick="toggleSection(this)">
            <span><i class="fa fa-info-circle"></i> نظرة عامة على النظام</span>
            <i class="fa fa-chevron-down"></i>
        </div>
        <div class="section-content">
            <p>منصة إدارة البلاغات الأمنية هي نظام إلكتروني شامل مصمم لإدارة البلاغات الأمنية عبر 8 مشاريع مختلفة. النظام يوفر:</p>
            
            <div class="feature-grid">
                <div class="feature-card">
                    <h4><i class="fa fa-users"></i> إدارة المستخدمين</h4>
                    <p>نظام أدوار محدد يضمن وصول كل مستخدم للوظائف المناسبة لدوره فقط.</p>
                </div>
                <div class="feature-card">
                    <h4><i class="fa fa-file-text"></i> إدارة البلاغات</h4>
                    <p>إضافة ومراجعة واعتماد ونشر البلاغات مع نظام تتبع شامل لجميع المراحل.</p>
                </div>
                <div class="feature-card">
                    <h4><i class="fa fa-bell"></i> نظام الإشعارات</h4>
                    <p>إشعارات فورية لجميع التطورات والتحديثات على البلاغات.</p>
                </div>
                <div class="feature-card">
                    <h4><i class="fa fa-shield"></i> الأمان</h4>
                    <p>حماية شاملة للبيانات والمعلومات مع أعلى معايير الأمان.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- دليل المستخدمين -->
    <div class="help-section">
        <div class="section-header" onclick="toggleSection(this)">
            <span><i class="fa fa-user"></i> دليل المستخدمين</span>
            <i class="fa fa-chevron-down"></i>
        </div>
        <div class="section-content">
            <h3><i class="fa fa-user-circle"></i> للمشرفين</h3>
            <div class="step-list">
                <div class="step-item">
                    <strong>تسجيل الدخول:</strong> استخدم بيانات الدخول المُعطاة من مدير النظام
                </div>
                <div class="step-item">
                    <strong>إضافة بلاغ:</strong> اذهب إلى "البلاغات الأمنية" > "إضافة بلاغ جديد"
                </div>
                <div class="step-item">
                    <strong>رفع المرفقات:</strong> يمكنك رفع الصور والفيديوهات التي توضح البلاغ
                </div>
                <div class="step-item">
                    <strong>متابعة البلاغات:</strong> راقب حالة بلاغاتك من صفحة "بلاغاتي"
                </div>
            </div>

            <h3 style="margin-top: 30px;"><i class="fa fa-user-shield"></i> لمديري الأمن</h3>
            <div class="step-list">
                <div class="step-item">
                    <strong>مراجعة البلاغات:</strong> اذهب إلى "البلاغات الأمنية" > "مراجعة البلاغات"
                </div>
                <div class="step-item">
                    <strong>اعتماد البلاغ:</strong> حدد مستوى الخطورة وأضف ملاحظاتك
                </div>
                <div class="step-item">
                    <strong>نشر البلاغ:</strong> بعد الاعتماد، قم بنشر البلاغ للإدارة العليا
                </div>
                <div class="step-item">
                    <strong>المتابعة:</strong> راقب التعليقات والتفاعل مع البلاغات المنشورة
                </div>
            </div>
        </div>
    </div>

    <!-- الأسئلة الشائعة -->
    <div class="help-section">
        <div class="section-header" onclick="toggleSection(this)">
            <span><i class="fa fa-question"></i> الأسئلة الشائعة</span>
            <i class="fa fa-chevron-down"></i>
        </div>
        <div class="section-content">
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    كيف يمكنني تغيير كلمة المرور؟
                </div>
                <div class="faq-answer">
                    اضغط على أيقونة المستخدم في الأعلى > "الإعدادات الشخصية" > "تغيير كلمة المرور". ستحتاج لإدخال كلمة المرور القديمة والجديدة.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    ما هي أنواع الملفات المدعومة للرفع؟
                </div>
                <div class="faq-answer">
                    يمكنك رفع الصور (JPG, JPEG, PNG, GIF) والفيديوهات (MP4, AVI, MOV, WMV). الحد الأقصى للصور 5 ميجابايت وللفيديوهات 50 ميجابايت.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    متى يمكنني تعديل أو حذف البلاغ؟
                </div>
                <div class="faq-answer">
                    يمكنك تعديل أو حذف البلاغ طالما أنه في حالة "قيد المراجعة". بعد اعتماد البلاغ من مدير الأمن، لا يمكن تعديله أو حذفه.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    كيف أعرف إذا تم اعتماد بلاغي؟
                </div>
                <div class="faq-answer">
                    ستحصل على إشعار فوري في النظام عند اعتماد البلاغ. كما يمكنك متابعة حالة البلاغ من صفحة "بلاغاتي".
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    ماذا يعني مستوى الخطورة؟
                </div>
                <div class="faq-answer">
                    مستوى الخطورة يحدده مدير الأمن ويتدرج كالتالي:<br>
                    • <strong>عالي:</strong> يتطلب تدخل فوري<br>
                    • <strong>متوسط:</strong> يتطلب متابعة ضمن الوقت المحدد<br>
                    • <strong>منخفض:</strong> للمتابعة والمراقبة
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    لماذا لا أستطيع رؤية جميع البلاغات؟
                </div>
                <div class="faq-answer">
                    كل مستخدم يرى البلاغات حسب دوره:<br>
                    • المشرفون: يرون بلاغاتهم الشخصية فقط<br>
                    • مديرو الأمن: يرون بلاغات مشاريعهم<br>
                    • الإدارة العليا: ترى البلاغات المنشورة فقط
                </div>
            </div>
        </div>
    </div>

    <!-- مشاكل تقنية -->
    <div class="help-section">
        <div class="section-header" onclick="toggleSection(this)">
            <span><i class="fa fa-wrench"></i> حل المشاكل التقنية</span>
            <i class="fa fa-chevron-down"></i>
        </div>
        <div class="section-content">
            <h3>المشاكل الشائعة وحلولها:</h3>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    لا أستطيع تسجيل الدخول
                </div>
                <div class="faq-answer">
                    • تأكد من صحة اسم المستخدم وكلمة المرور<br>
                    • تأكد من أن حسابك مفعل<br>
                    • جرب مسح cache المتصفح<br>
                    • تواصل مع مدير النظام إذا استمرت المشكلة
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    فشل في رفع الملف
                </div>
                <div class="faq-answer">
                    • تأكد من أن حجم الملف لا يتجاوز الحد المسموح<br>
                    • تأكد من أن نوع الملف مدعوم<br>
                    • جرب رفع ملف أصغر حجماً<br>
                    • تأكد من سرعة الإنترنت
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    الإشعارات لا تعمل
                </div>
                <div class="faq-answer">
                    • تأكد من تفعيل JavaScript في المتصفح<br>
                    • أعد تحميل الصفحة<br>
                    • تأكد من اتصال الإنترنت<br>
                    • جرب متصفح آخر
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    الصفحة لا تعمل بشكل صحيح على الموبايل
                </div>
                <div class="faq-answer">
                    • تأكد من تحديث المتصفح لآخر إصدار<br>
                    • جرب متصفح آخر (Chrome, Firefox, Safari)<br>
                    • تأكد من أن الجهاز يدعم JavaScript<br>
                    • أعد تشغيل التطبيق
                </div>
            </div>
        </div>
    </div>

    <!-- معلومات الاتصال -->
    <div class="help-section">
        <div class="section-header" onclick="toggleSection(this)">
            <span><i class="fa fa-phone"></i> معلومات الاتصال والدعم</span>
            <i class="fa fa-chevron-down"></i>
        </div>
        <div class="section-content">
            <div class="contact-info">
                <h3><i class="fa fa-headphones"></i> فريق الدعم الفني</h3>
                <p>إذا لم تجد الإجابة على سؤالك، تواصل معنا:</p>
                
                <div class="row" style="margin-top: 20px;">
                    <div class="col-md-4">
                        <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                            <i class="fa fa-envelope" style="color: #667eea; font-size: 24px;"></i>
                            <h4>البريد الإلكتروني</h4>
                            <p>support@company.com</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                            <i class="fa fa-phone" style="color: #667eea; font-size: 24px;"></i>
                            <h4>الهاتف</h4>
                            <p>920000000</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                            <i class="fa fa-clock-o" style="color: #667eea; font-size: 24px;"></i>
                            <h4>ساعات العمل</h4>
                            <p>الأحد - الخميس<br>8:00 ص - 5:00 م</p>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 20px; padding: 15px; background: white; border-radius: 8px;">
                    <h4><i class="fa fa-exclamation-triangle"></i> للحالات الطارئة</h4>
                    <p>في حالة الطوارئ الأمنية، تواصل مباشرة مع مدير الأمن أو الإدارة العليا</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assests/jquery/jquery-3.6.0.min.js"></script>
<script src="assests/bootstrap/js/bootstrap.min.js"></script>

<script>
function toggleSection(header) {
    var content = header.nextElementSibling;
    var icon = header.querySelector('i:last-child');
    
    if (content.classList.contains('active')) {
        content.classList.remove('active');
        icon.className = 'fa fa-chevron-down';
    } else {
        // إغلاق جميع الأقسام الأخرى
        document.querySelectorAll('.section-content').forEach(function(section) {
            section.classList.remove('active');
        });
        document.querySelectorAll('.section-header i:last-child').forEach(function(icon) {
            icon.className = 'fa fa-chevron-down';
        });
        
        // فتح القسم المحدد
        content.classList.add('active');
        icon.className = 'fa fa-chevron-up';
    }
}

function toggleFAQ(question) {
    var answer = question.nextElementSibling;
    
    if (answer.classList.contains('active')) {
        answer.classList.remove('active');
    } else {
        // إغلاق جميع الإجابات الأخرى
        document.querySelectorAll('.faq-answer').forEach(function(ans) {
            ans.classList.remove('active');
        });
        
        // فتح الإجابة المحددة
        answer.classList.add('active');
    }
}

// فتح القسم الأول تلقائياً
document.addEventListener('DOMContentLoaded', function() {
    var firstSection = document.querySelector('.section-header');
    if (firstSection) {
        toggleSection(firstSection);
    }
});
</script>

<?php if ($currentUser): ?>
    <?php require_once 'include/footer.php'; ?>
<?php else: ?>
    </body>
    </html>
<?php endif; ?>
