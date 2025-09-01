<?php
/**
 * صفحة تسجيل الخروج
 * Logout Page
 */

require_once 'constants/auth.php';

// تسجيل الخروج
logout();

// إعادة التوجيه إلى صفحة تسجيل الدخول
header('Location: login.php?message=logout_success');
exit();
?>
