<?php

require_once 'constants/auth.php';

// إعادة التوجيه بناءً على حالة تسجيل الدخول
if (isLoggedIn()) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit();
?>
