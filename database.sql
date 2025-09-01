-- قاعدة بيانات منصة إدارة البلاغات الأمنية
-- Security Reports Management Platform Database

CREATE DATABASE IF NOT EXISTS security_reports_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE security_reports_db;

-- جدول المستخدمين
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150) NOT NULL,
    full_name VARCHAR(200) NOT NULL,
    user_type ENUM('admin', 'security_manager', 'supervisor') NOT NULL,
    project_id INT NULL, -- ربط بالمشروع للمشرفين ومديري الأمن
    phone VARCHAR(20),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- جدول المشاريع
CREATE TABLE projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_name VARCHAR(200) NOT NULL,
    project_code VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    security_manager_id INT, -- مدير الأمن المسؤول عن المشروع
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (security_manager_id) REFERENCES users(id) ON DELETE SET NULL
);

-- جدول البلاغات
CREATE TABLE reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_title VARCHAR(300) NOT NULL,
    report_description TEXT NOT NULL,
    project_id INT NOT NULL,
    submitted_by INT NOT NULL, -- المشرف الذي قدم البلاغ
    security_manager_id INT NOT NULL, -- مدير الأمن المسؤول
    danger_level ENUM('low', 'medium', 'high') NULL, -- يحدده مدير الأمن
    status ENUM('pending', 'approved', 'published', 'rejected') DEFAULT 'pending',
    whatsapp_sent TINYINT(1) DEFAULT 0, -- هل تم إرسال رسالة واتساب
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approval_date TIMESTAMP NULL,
    publish_date TIMESTAMP NULL,
    notes TEXT, -- ملاحظات من مدير الأمن
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (submitted_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (security_manager_id) REFERENCES users(id) ON DELETE CASCADE
);

-- جدول ملفات البلاغات (صور وفيديوهات)
CREATE TABLE report_attachments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_type ENUM('image', 'video') NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT, -- بالبايت
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE
);

-- جدول التعليقات على البلاغات
CREATE TABLE report_comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_id INT NOT NULL,
    user_id INT NOT NULL,
    comment_text TEXT NOT NULL,
    comment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active TINYINT(1) DEFAULT 1,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- جدول الإشعارات
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL, -- المستخدم المستهدف
    report_id INT, -- البلاغ المرتبط (إن وجد)
    notification_type ENUM('new_report', 'report_approved', 'report_published', 'new_comment') NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE
);

-- جدول إعدادات النظام
CREATE TABLE system_config (
    id INT PRIMARY KEY AUTO_INCREMENT,
    config_key VARCHAR(100) NOT NULL UNIQUE,
    config_value TEXT,
    config_description VARCHAR(300),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- إدراج بيانات إعدادات النظام الأساسية
INSERT INTO system_config (config_key, config_value, config_description) VALUES
('upload_path_images', 'uploads/images/', 'مسار رفع الصور'),
('upload_path_videos', 'uploads/videos/', 'مسار رفع الفيديوهات'),
('max_file_size_image', '5242880', 'الحد الأقصى لحجم الصور (5MB)'),
('max_file_size_video', '52428800', 'الحد الأقصى لحجم الفيديوهات (50MB)'),
('allowed_image_types', 'jpg,jpeg,png,gif', 'أنواع الصور المسموحة'),
('allowed_video_types', 'mp4,avi,mov,wmv', 'أنواع الفيديوهات المسموحة'),
('whatsapp_api_url', '', 'رابط API الواتساب'),
('whatsapp_group_id', '', 'معرف مجموعة الواتساب'),
('notification_check_interval', '60000', 'فترة فحص الإشعارات بالميلي ثانية');

-- إدراج بيانات المشاريع النموذجية
INSERT INTO projects (project_name, project_code, description) VALUES
('مشروع الرياض الجديد', 'RYD001', 'مشروع إسكان في شمال الرياض'),
('مشروع جدة السكني', 'JED001', 'مشروع سكني على كورنيش جدة'),
('مشروع الدمام التجاري', 'DAM001', 'مجمع تجاري في وسط الدمام'),
('مشروع الخبر الإداري', 'KHB001', 'مبنى إداري في مدينة الخبر'),
('مشروع الطائف السياحي', 'TAF001', 'منتجع سياحي في الطائف'),
('مشروع أبها الجبلي', 'ABH001', 'مشروع سكني في أبها'),
('مشروع تبوك الصناعي', 'TBK001', 'مجمع صناعي في تبوك'),
('مشروع المدينة التراثي', 'MED001', 'مشروع تراثي في المدينة المنورة');

-- إدراج مستخدم أدمن افتراضي
INSERT INTO users (username, password, email, full_name, user_type, phone) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@company.com', 'مدير النظام', 'admin', '966500000000');

-- إنشاء فهارس لتحسين الأداء
CREATE INDEX idx_reports_status ON reports(status);
CREATE INDEX idx_reports_project ON reports(project_id);
CREATE INDEX idx_reports_manager ON reports(security_manager_id);
CREATE INDEX idx_notifications_user ON notifications(user_id);
CREATE INDEX idx_notifications_unread ON notifications(user_id, is_read);
CREATE INDEX idx_users_project ON users(project_id);
CREATE INDEX idx_users_type ON users(user_type);

-- Views للاستعلامات المعقدة
-- عرض البلاغات مع تفاصيل المشروع والمستخدمين
CREATE VIEW report_details AS
SELECT 
    r.id,
    r.report_title,
    r.report_description,
    r.danger_level,
    r.status,
    r.submission_date,
    r.approval_date,
    r.publish_date,
    r.notes,
    p.project_name,
    p.project_code,
    u1.full_name as submitted_by_name,
    u1.username as submitted_by_username,
    u2.full_name as security_manager_name,
    u2.username as security_manager_username,
    (SELECT COUNT(*) FROM report_attachments WHERE report_id = r.id AND file_type = 'image') as image_count,
    (SELECT COUNT(*) FROM report_attachments WHERE report_id = r.id AND file_type = 'video') as video_count,
    (SELECT COUNT(*) FROM report_comments WHERE report_id = r.id AND is_active = 1) as comment_count
FROM reports r
JOIN projects p ON r.project_id = p.id
JOIN users u1 ON r.submitted_by = u1.id
JOIN users u2 ON r.security_manager_id = u2.id
WHERE r.is_active = 1;

-- عرض الإحصائيات
CREATE VIEW dashboard_stats AS
SELECT 
    (SELECT COUNT(*) FROM reports WHERE is_active = 1) as total_reports,
    (SELECT COUNT(*) FROM reports WHERE status = 'pending' AND is_active = 1) as pending_reports,
    (SELECT COUNT(*) FROM reports WHERE status = 'approved' AND is_active = 1) as approved_reports,
    (SELECT COUNT(*) FROM reports WHERE status = 'published' AND is_active = 1) as published_reports,
    (SELECT COUNT(*) FROM users WHERE is_active = 1) as total_users,
    (SELECT COUNT(*) FROM projects WHERE is_active = 1) as total_projects;
