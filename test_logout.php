<?php
/**
 * تسجيل خروج الاختبار
 * Test Logout
 */

session_start();
session_destroy();

header('Location: test_login.php?message=تم تسجيل الخروج بنجاح');
exit();
?>
