-- إضافة المستخدمين المطلوبين للنظام
-- Adding required users to the system

-- إضافة مدير أمن (security_manager) - سيعمل كـ "Manager"
-- Password: manager123
INSERT INTO users (username, password, email, full_name, user_type, project_id, phone, is_active) VALUES
('manager', '$2y$10$HfzIhGCCaxqyaVnVXMxW.eBRXuQAfcWYNAHAM6VcEf3dQdiw4qKGW', 'manager@company.com', 'مدير الأمن', 'security_manager', 1, '966500000001', 1);

-- إضافة مشرف (supervisor) 
-- Password: supervisor123
INSERT INTO users (username, password, email, full_name, user_type, project_id, phone, is_active) VALUES
('supervisor', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'supervisor@company.com', 'مشرف المشروع', 'supervisor', 1, '966500000002', 1);

-- تحديث المشروع الأول ليكون له مدير أمن
UPDATE projects SET security_manager_id = (SELECT id FROM users WHERE username = 'manager') WHERE id = 1;

-- عرض معلومات المستخدمين المضافين
SELECT 
    id,
    username,
    email,
    full_name,
    user_type,
    project_id,
    is_active,
    'Passwords: admin123, manager123, supervisor123' as note
FROM users 
WHERE username IN ('admin', 'manager', 'supervisor');
