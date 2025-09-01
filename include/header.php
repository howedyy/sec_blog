<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
<!--<link rel="icon" type="image/x-icon" href="favicon.ico">-->

	<title>Title</title>
<!-- bootstrap -->
	<link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
	<!-- bootstrap theme-->
	<link rel="stylesheet" href="assests/bootstrap/css/bootstrap-theme.min.css">
	<!-- font awesome -->
	<link rel="stylesheet" href="assests/font-awesome/css/font-awesome.min.css">

  <!-- custom css -->
  <link rel="stylesheet" href="custom/css/custom.css">
  <!-- jquery -->
	<!--<script src="assests/jquery/jquery.min.js"></script>-->
	<script src="assests/jquery/jquery-3.6.0.min.js"></script>
  <!-- jquery ui -->  
  <link rel="stylesheet" href="assests/jquery-ui/jquery-ui.min.css">
  <script src="assests/jquery-ui/jquery-ui.min.js"></script>
<script src="assests/bootstrap/js/bootstrap.min.js"></script>	

<!-- Enhanced Mobile Navigation Styles -->
<style>
/* Fix navbar height and ensure proper mobile functionality */
.navbar {
    min-height: 60px !important;
    height: auto !important;
}

.navbar-header {
    height: auto !important;
}

/* Enhanced mobile toggle button */
.navbar-toggle {
    margin-top: 13px;
    margin-right: 15px;
    padding: 9px 10px;
    background-color: #007bff !important;
    border: 1px solid #007bff !important;
    border-radius: 4px;
    cursor: pointer;
    z-index: 9999;
    position: relative;
    display: none; /* Hidden by default, shown on mobile */
    min-width: 44px; /* Better touch target */
    min-height: 44px; /* Better touch target */
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.navbar-toggle:hover,
.navbar-toggle:focus {
    background-color: #0056b3 !important;
    border-color: #0056b3 !important;
}

.navbar-toggle .icon-bar {
    display: block;
    width: 22px;
    height: 2px;
    background-color: #fff !important;
    margin: 4px 0;
    transition: all 0.2s;
}

/* Ensure mobile menu appears correctly */
@media (max-width: 767px) {
    /* Improved mobile navigation structure */
    .navbar-collapse {
        border-top: 1px solid #ddd;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.1);
        margin-top: 10px;
        padding-top: 10px;
        width: 100%;
        clear: both;
        overflow-y: auto;
        max-height: calc(100vh - 70px);
        display: none !important;
    }
    
    /* Show the navbar when active */
    .navbar-collapse.in {
        display: block !important;
        overflow-y: visible;
    }
    
    .navbar-nav {
        margin: 0;
        width: 100%;
    }
    
    .navbar-nav > li {
        float: none;
        width: 100%;
        display: block;
        clear: both;
    }
    
    /* Better touch targets on mobile */
    .navbar-nav > li > a,
    .navbar-nav .dropdown-toggle {
        padding: 12px 15px !important;
        color: #333 !important;
        width: 100%;
        display: block;
        font-size: 16px;
    }
    
    .navbar-nav > li > a:hover,
    .navbar-nav > li > a:active,
    .navbar-nav > li > a:focus {
        background-color: #f5f5f5 !important;
        color: #007bff !important;
    }
    
    /* Enhanced mobile dropdown styles */
    .navbar-nav .dropdown-menu {
        position: static !important;
        float: none;
        width: 100%;
        margin: 0;
        padding: 5px 0;
        background-color: #f8f9fa;
        border: none;
        box-shadow: none;
        border-radius: 0;
        display: none;
    }
    
    .navbar-nav .dropdown-menu > li {
        width: 100%;
    }
    
    .navbar-nav .dropdown-menu > li > a {
        padding: 10px 25px !important;
        color: #555 !important;
        font-size: 15px;
        display: block;
        width: 100%;
    }
    
    .navbar-nav .dropdown-menu > li > a:hover,
    .navbar-nav .dropdown-menu > li > a:active {
        background-color: #e9ecef !important;
        color: #007bff !important;
    }
    
    /* Ensure dropdowns appear below their parent */
    .navbar-nav .dropdown.open .dropdown-menu {
        display: block !important;
        width: 100%;
        margin-top: 0;
        max-height: 350px; /* Limit height on mobile to prevent covering too much of the screen */
        overflow-y: auto;
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch; /* Smooth scrolling on iOS */
    }
    
    /* Clear styling for caret and make it more visible */
    .caret {
        display: inline-block !important;
        margin-left: 8px;
        border-top: 6px solid;
        border-right: 6px solid transparent;
        border-left: 6px solid transparent;
        vertical-align: middle;
    }
    
    /* All dropdown menus should be left-aligned on mobile */
    .dropdown.open .dropdown-menu {
        right: auto !important;
        left: 0 !important;
        top: 100% !important;
        width: 100% !important;
    }
    
    /* Add visual indicator for dropdown sections */
    .navbar-nav .dropdown > a {
        position: relative;
        background-color: #f0f0f0;
        border-bottom: 1px solid #ddd;
        font-weight: bold;
    }
    
    /* Make the current open dropdown more visible */
    .navbar-nav .dropdown.open > a {
        background-color: #e0e0e0 !important;
        border-bottom: 2px solid #007bff !important;
    }
    
    /* Fix for user icon dropdown */
    #navSetting > a {
        display: flex !important;
        align-items: center !important;
    }
    
    #navSetting img {
        max-height: 25px !important;
    }
}

/* Logo adjustment */
.navbar-brand {
    padding: 5px 15px !important;
}

.navbar-brand img {
    max-height: 50px;
    width: auto;
}

/* Improved dropdown styles for all dropdowns */
.dropdown {
    position: relative;
}

.dropdown-toggle {
    cursor: pointer;
}

/* Show dropdown menu when .open class is present */
.dropdown.open .dropdown-menu {
    display: block;
}

/* Right-align the user dropdown menu */
#navSetting.open .dropdown-menu {
    right: 0;
    left: auto;
}

/* Make the user icon clickable */
#navSetting img {
    cursor: pointer;
}

/* Fix positioning issues with dropdowns */
.dropdown-menu {
    position: absolute;
    top: 100%;
    z-index: 1000;
    min-width: 160px;
    background-color: #fff;
    border: 1px solid rgba(0,0,0,.15);
    border-radius: 4px;
    box-shadow: 0 6px 12px rgba(0,0,0,.175);
}

/* Ensure content doesn't overlap with fixed navbar */
body {
    padding-top: 70px;
}

/* Fix for the navbar toggle button on mobile */
@media (max-width: 767px) {
    .navbar-toggle {
        display: block !important;
        float: right;
        margin-right: 15px;
    }
    
    .navbar-collapse {
        border-top: 1px solid #e7e7e7;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.1);
        padding-left: 15px;
        padding-right: 15px;
        transition: all 0.3s ease-in-out;
    }
    
    .navbar-collapse.collapse {
        display: none !important;
        height: 0 !important;
        padding-top: 0;
        padding-bottom: 0;
        overflow: hidden;
    }
    
    .navbar-collapse.in {
        display: block !important;
        overflow-y: auto;
        height: auto !important;
        padding-top: 10px;
        padding-bottom: 10px;
    }
    
    .navbar-fixed-top .navbar-collapse {
        max-height: calc(100vh - 70px);
        overflow-y: auto;
    }
    
    .navbar-header {
        float: none;
    }
    
    /* Improve touch interactions */
    .navbar-nav > li > a,
    .dropdown-toggle {
        -webkit-tap-highlight-color: rgba(0,0,0,0.1);
        touch-action: manipulation;
    }
    
    /* Ensure better spacing on mobile */
    .navbar-brand {
        float: left;
        margin-right: 0;
    }
    
    /* Animation for the hamburger icon when menu is open */
    .navbar-toggle.collapsed .icon-bar:nth-child(2) {
        transform: rotate(0deg);
    }
    
    .navbar-toggle:not(.collapsed) .icon-bar:nth-child(2) {
        transform: rotate(45deg);
        position: relative;
        top: 6px;
    }
    
    .navbar-toggle:not(.collapsed) .icon-bar:nth-child(3) {
        opacity: 0;
    }
    
    .navbar-toggle:not(.collapsed) .icon-bar:nth-child(4) {
        transform: rotate(-45deg);
        position: relative;
        top: -6px;
    }
}
</style>
</head>
<body>

	<nav class="navbar navbar-default navbar-fixed-top">
		<div class="container">
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false" onclick="simpleToggle()">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>        
      </button>
      <a class="navbar-brand" href="start_page.php">
		<img src="logo.png" alt="Logo" width="130" height="40">
	  </a>
    </div>

    <!-- Collect the nav links, forms, and other content for toggling -->
   <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
    <ul class="nav navbar-nav navbar-right">
        
        <?php 
        require_once "constants/auth.php"; 
        $currentUser = getCurrentUser();
        ?>

        <!-- الصفحة الرئيسية - محظورة للمشرفين -->
        <?php if ($currentUser['user_type'] !== 'supervisor'): ?>
        <li>
            <a href="dashboard.php">
                <i class="fa fa-home"></i> الرئيسية
            </a>
        </li>
        <?php endif; ?>

        <!-- قائمة البلاغات الأمنية -->
        <?php if (isLoggedIn()): ?>
            <li class="dropdown" id="navReports">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                    <span style="color: #c62828;"><i class="fa fa-shield"></i> البلاغات الأمنية</span> <span class="caret"></span>
                </a>
                <ul class="dropdown-menu">
                    <?php if (in_array($currentUser['user_type'], ['admin', 'security_manager', 'supervisor'])): ?>
                        <li><a href="add_report.php"><i class="fa fa-plus"></i> إضافة بلاغ جديد</a></li>
                        <li><a href="my_reports.php"><i class="fa fa-list"></i> بلاغاتي</a></li>
                    <?php endif; ?>
                    
                    <?php if (in_array($currentUser['user_type'], ['security_manager', 'admin'])): ?>
                        <li><a href="review_reports.php"><i class="fa fa-clipboard"></i> مراجعة البلاغات</a></li>
                        <li><a href="published_reports.php"><i class="fa fa-globe"></i> البلاغات المنشورة</a></li>
                    <?php endif; ?>
                    
                    <?php if ($currentUser['user_type'] === 'admin'): ?>
                        <li class="divider"></li>
                        <li><a href="reports_analytics.php"><i class="fa fa-bar-chart"></i> تحليلات البلاغات</a></li>
                    <?php endif; ?>
                </ul>
            </li>
        <?php endif; ?>

        <!-- إدارة المشاريع (للأدمن فقط) -->
        <?php if (isLoggedIn() && $currentUser['user_type'] === 'admin'): ?>
            <li class="dropdown" id="navProjects">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                    <span style="color: #2e7d32;"><i class="fa fa-building"></i> المشاريع</span> <span class="caret"></span>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="projects.php"><i class="fa fa-list"></i> جميع المشاريع</a></li>
                    <li><a href="add_project.php"><i class="fa fa-plus"></i> إضافة مشروع</a></li>
                </ul>
            </li>
        <?php endif; ?>

        <!-- الإشعارات -->
        <?php if (isLoggedIn()): ?>
            <li class="dropdown" id="navNotifications">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-bell"></i>
                    <span class="notification-badge" id="notificationBadge" style="display: none;"></span>
                </a>
                <ul class="dropdown-menu" id="notificationsDropdown" style="width: 350px; max-height: 400px; overflow-y: auto;">
                    <li class="dropdown-header">
                        <i class="fa fa-bell"></i> الإشعارات
                        <a href="javascript:void(0)" onclick="markAllAsRead()" style="float: left; font-size: 12px;">
                            تحديد الكل كمقروء
                        </a>
                    </li>
                    <li class="divider"></li>
                    <li id="notificationsContent">
                        <div style="text-align: center; padding: 20px; color: #666;">
                            <i class="fa fa-spinner fa-spin"></i> جاري التحميل...
                        </div>
                    </li>
                    <li class="divider"></li>
                    <li>
                        <a href="notifications.php" style="text-align: center; font-weight: bold;">
                            <i class="fa fa-list"></i> عرض جميع الإشعارات
                        </a>
                    </li>
                </ul>
            </li>
        <?php endif; ?>
        
       <!--- User Settings -->
        <li class="dropdown" id="navSetting">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="display: flex; align-items: center; padding: 10px 15px;">
                <img src="assests/icons/user-icon.png" style="max-height: 30px; width: auto; margin-right: 5px;">
                <!--<span style="margin-right: 5px;"><?php echo isLoggedIn() ? htmlspecialchars($currentUser['full_name']) : 'Guest'; ?></span>-->
                <span class="caret"></span>
            </a>
           <ul class="dropdown-menu" id="userDropdown">
                <?php if (isLoggedIn()): ?>
                    <li class="dropdown-header">
                        <i class="fa fa-user"></i> <?php echo htmlspecialchars($currentUser['full_name']); ?>
                        <br><small class="text-muted"><?php 
                            $userTypes = [
                                'admin' => 'مدير النظام',
                                'security_manager' => 'مدير الأمن', 
                                'supervisor' => 'مشرف'
                            ];
                            echo $userTypes[$currentUser['user_type']] ?? ucfirst($currentUser['user_type']); 
                        ?></small>
                    </li>
                    <li class="divider"></li>
                    
                    <?php if (isAdmin()): ?>
                        <li>
                            <a href="admin_panel.php"><i class="fa fa-cogs"></i> Admin Panel</a>
                        </li>
                        <li>
                            <a href="users_management.php"><i class="fa fa-users"></i> Users Management</a>
                        </li>
                        <li>
                            <a href="system_settings.php"><i class="fa fa-gear"></i> System Settings</a>
                        </li>
                        <li class="divider"></li>
                    <?php endif; ?>
                    
                    <li>
                        <a href="profile.php"><i class="fa fa-user-circle"></i> My Profile</a>
                    </li>
                    <li>
                        <a href="change_password.php"><i class="fa fa-lock"></i> Change Password</a>
                    </li>
                    <li>
                        <a href="help.php"><i class="fa fa-question-circle"></i> Help</a>
                    </li>
                    <li class="divider"></li>
                    <li>
                        <a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="login.php"><i class="fa fa-sign-in"></i> Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </li>
    </ul>
</div><!-- /.navbar-collapse -->

  </div><!-- /.container -->
</nav>

<!-- Simple and Reliable Mobile Menu JavaScript -->
<script>
// Ultra-simple toggle function that should always work
function simpleToggle() {
    console.log('Simple toggle called');
    var menu = document.getElementById('bs-example-navbar-collapse-1');
    if (menu) {
        console.log('Current display:', window.getComputedStyle(menu).display);
        if (menu.style.display === 'block') {
            menu.style.display = 'none';
            console.log('Menu hidden');
        } else {
            menu.style.display = 'block';
            console.log('Menu shown');
        }
    } else {
        console.log('Menu element not found');
    }
}

// Simple toggle function for mobile menu
function toggleMobileMenu() {
    console.log('Toggle mobile menu called');
    var navbar = document.getElementById('bs-example-navbar-collapse-1');
    var button = document.querySelector('.navbar-toggle');
    
    console.log('Navbar element:', navbar);
    console.log('Button element:', button);
    
    if (!navbar || !button) {
        console.log('Elements not found');
        return;
    }
    
    // Check if menu is currently open
    var isOpen = navbar.classList.contains('in');
    console.log('Menu is open:', isOpen);
    
    if (isOpen) {
        // Close menu
        navbar.classList.remove('in');
        navbar.style.display = 'none';
        button.classList.add('collapsed');
        button.setAttribute('aria-expanded', 'false');
        console.log('Menu closed');
        
        // Close all dropdowns
        var dropdowns = document.querySelectorAll('.dropdown');
        dropdowns.forEach(function(dropdown) {
            dropdown.classList.remove('open');
        });
    } else {
        // Open menu
        navbar.classList.add('in');
        navbar.style.display = 'block';
        button.classList.remove('collapsed');
        button.setAttribute('aria-expanded', 'true');
        console.log('Menu opened');
    }
}

// Simple dropdown toggle
function toggleDropdown(dropdownId) {
    var dropdown = document.getElementById(dropdownId);
    if (!dropdown) return;
    
    var isOpen = dropdown.classList.contains('open');
    
    // Close all other dropdowns first
    var allDropdowns = document.querySelectorAll('.dropdown');
    allDropdowns.forEach(function(dd) {
        dd.classList.remove('open');
    });
    
    // Toggle this dropdown
    if (!isOpen) {
        dropdown.classList.add('open');
    }
}

// Document ready handler
$(document).ready(function() {
    console.log('Document ready, jQuery version:', $.fn.jquery);
    console.log('Toggle buttons found:', $('.navbar-toggle').length);
    
    // Make sure toggle button works
    $('.navbar-toggle').off('click').on('click', function(e) {
        console.log('Toggle button clicked!');
        e.preventDefault();
        e.stopPropagation();
        toggleMobileMenu();
    });
    
    // Enhanced dropdown functionality for all dropdowns
    function initializeDropdowns() {
        // Remove any existing Bootstrap dropdown handlers to avoid conflicts
        $('.dropdown-toggle').off('click.bs.dropdown');
        
        // Handle all dropdown clicks uniformly
        $('.dropdown-toggle').off('click.custom').on('click.custom', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var $dropdown = $(this).closest('.dropdown');
            var isOpen = $dropdown.hasClass('open');
            
            console.log('Dropdown clicked:', $dropdown.attr('id'), 'Currently open:', isOpen);
            
            // Close all other dropdowns first
            $('.dropdown').not($dropdown).removeClass('open');
            
            // Toggle this dropdown
            if (!isOpen) {
                $dropdown.addClass('open');
                $(this).attr('aria-expanded', 'true');
            } else {
                $dropdown.removeClass('open');
                $(this).attr('aria-expanded', 'false');
            }
        });
    }
    
    // Initialize dropdowns
    initializeDropdowns();
    
    // Close menu when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.navbar').length) {
            var navbar = document.getElementById('bs-example-navbar-collapse-1');
            var button = document.querySelector('.navbar-toggle');
            
            if (navbar && navbar.classList.contains('in')) {
                toggleMobileMenu();
            }
            
            // Close all dropdowns and reset aria-expanded
            $('.dropdown').removeClass('open');
            $('.dropdown-toggle').attr('aria-expanded', 'false');
        }
    });
    
    // Prevent dropdown links from closing the dropdown unnecessarily
    $('.dropdown-menu a').on('click', function(e) {
        // Only close dropdown if it's a navigation link (not a button/action)
        if ($(this).attr('href') && $(this).attr('href') !== '#' && !$(this).attr('onclick')) {
            $(this).closest('.dropdown').removeClass('open');
        }
    });
    
    // Close mobile menu when clicking a navigation link
    $('.navbar-nav a[href]:not(.dropdown-toggle)').on('click', function() {
        var navbar = document.getElementById('bs-example-navbar-collapse-1');
        if (navbar && navbar.classList.contains('in')) {
            setTimeout(function() {
                toggleMobileMenu();
            }, 100);
        }
    });
    
    // Handle window resize
    $(window).on('resize', function() {
        if (window.innerWidth > 767) {
            // Desktop mode - ensure menu is visible and reset mobile styles
            var navbar = document.getElementById('bs-example-navbar-collapse-1');
            var button = document.querySelector('.navbar-toggle');
            
            if (navbar) {
                navbar.classList.remove('in');
                navbar.style.display = '';
            }
            
            if (button) {
                button.classList.add('collapsed');
                button.setAttribute('aria-expanded', 'false');
            }
        }
    });
});

// إعداد نظام الإشعارات
<?php if (isLoggedIn()): ?>
// CSS للإشعارات
var notificationCSS = `
.notification-badge {
    background-color: #dc3545;
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 10px;
    font-weight: bold;
    position: absolute;
    top: 8px;
    right: 8px;
    min-width: 18px;
    height: 18px;
    line-height: 14px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.notification-item {
    padding: 10px 15px;
    border-bottom: 1px solid #eee;
    transition: background-color 0.3s ease;
    cursor: pointer;
}

.notification-item:hover {
    background-color: #f8f9fa;
}

.notification-item.unread {
    background-color: #e3f2fd;
    border-left: 3px solid #2196f3;
}

.notification-message {
    font-size: 13px;
    color: #333;
    margin-bottom: 5px;
    line-height: 1.4;
}

.notification-time {
    font-size: 11px;
    color: #666;
}

.notification-type-icon {
    color: #667eea;
    margin-right: 5px;
}

#notificationsDropdown {
    direction: rtl;
    text-align: right;
}

#notificationsDropdown .dropdown-header {
    direction: rtl;
    text-align: right;
    background: #667eea;
    color: white;
    font-weight: bold;
}

/* Enhanced User Dropdown Styling */
#userDropdown {
    min-width: 220px;
    padding: 0;
    border-radius: 8px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    border: none;
    direction: rtl;
    text-align: right;
}

#userDropdown .dropdown-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 12px 20px;
    margin: 0;
    border-radius: 8px 8px 0 0;
    text-align: center;
    font-weight: bold;
}

#userDropdown .dropdown-header small {
    opacity: 0.9;
    font-size: 11px;
}

#userDropdown li a {
    padding: 10px 20px !important;
    color: #333 !important;
    transition: all 0.3s ease;
    border-bottom: 1px solid #f0f0f0;
}

#userDropdown li a:hover {
    background: #f8f9fa !important;
    color: #667eea !important;
    padding-right: 25px !important;
}

#userDropdown li a i {
    width: 20px;
    margin-left: 10px;
    text-align: center;
}

#userDropdown .divider {
    margin: 0;
    background: #e9ecef;
}

/* User dropdown icon improvements */
#navSetting .dropdown-toggle {
    transition: all 0.3s ease;
}

#navSetting .dropdown-toggle:hover {
    background: rgba(255,255,255,0.1) !important;
    border-radius: 25px;
}

#navSetting.open .dropdown-toggle {
    background: rgba(255,255,255,0.15) !important;
    border-radius: 25px;
}

/* Universal Dropdown Styling */
.navbar-nav .dropdown-menu {
    min-width: 200px;
    padding: 0;
    border-radius: 8px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    border: none;
    margin-top: 8px;
    animation: dropdownFadeIn 0.3s ease;
}

@keyframes dropdownFadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.navbar-nav .dropdown-menu li a {
    padding: 12px 20px !important;
    color: #333 !important;
    transition: all 0.3s ease;
    border-bottom: 1px solid #f0f0f0;
    display: block;
}

.navbar-nav .dropdown-menu li:last-child a {
    border-bottom: none;
}

.navbar-nav .dropdown-menu li a:hover {
    background: #f8f9fa !important;
    color: #667eea !important;
    padding-right: 25px !important;
    transform: translateX(-5px);
}

.navbar-nav .dropdown-menu li a i {
    width: 20px;
    margin-left: 10px;
    text-align: center;
    font-size: 14px;
}

.navbar-nav .dropdown-menu .divider {
    margin: 5px 0;
    background: #e9ecef;
    height: 1px;
}

/* Reports Dropdown Specific Styling */
#navReports .dropdown-menu {
    direction: rtl;
    text-align: right;
}

#navReports .dropdown-menu li a {
    border-right: 3px solid transparent;
}

#navReports .dropdown-menu li a:hover {
    border-right-color: #c62828;
}

/* Projects Dropdown Specific Styling */
#navProjects .dropdown-menu {
    direction: rtl;
    text-align: right;
}

#navProjects .dropdown-menu li a {
    border-right: 3px solid transparent;
}

#navProjects .dropdown-menu li a:hover {
    border-right-color: #2e7d32;
}

/* Enhanced Dropdown Toggle Hover Effects */
.navbar-nav .dropdown > .dropdown-toggle {
    transition: all 0.3s ease;
    border-radius: 5px;
    position: relative;
}

.navbar-nav .dropdown > .dropdown-toggle:hover {
    background: rgba(255,255,255,0.1) !important;
    transform: translateY(-1px);
}

.navbar-nav .dropdown.open > .dropdown-toggle {
    background: rgba(255,255,255,0.15) !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Caret Animation */
.navbar-nav .dropdown .caret {
    transition: transform 0.3s ease;
}

.navbar-nav .dropdown.open .caret {
    transform: rotate(180deg);
}

/* Mobile Dropdown Adjustments */
@media (max-width: 767px) {
    .navbar-nav .dropdown-menu {
        position: static !important;
        float: none;
        width: auto;
        margin-top: 0;
        background-color: #f8f9fa;
        border: 0;
        box-shadow: none;
        border-radius: 0;
        animation: none;
    }
    
    .navbar-nav .dropdown-menu li a {
        padding: 12px 25px !important;
        border-bottom: 1px solid #e9ecef;
    }
    
    .navbar-nav .dropdown-menu li a:hover {
        transform: none;
        padding-right: 30px !important;
    }
}
`;

// إضافة CSS للصفحة
var style = document.createElement('style');
style.textContent = notificationCSS;
document.head.appendChild(style);

// متغيرات الإشعارات
let notificationCheckInterval;
let lastNotificationCheck = 0;

// تحميل الإشعارات عند تحميل الصفحة
$(document).ready(function() {
    loadNotifications();
    startNotificationCheck();
    
    // إعداد dropdown الإشعارات
    $('#navNotifications .dropdown-toggle').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var dropdown = $('#navNotifications');
        var isOpen = dropdown.hasClass('open');
        
        // إغلاق جميع dropdowns الأخرى
        $('.dropdown').removeClass('open');
        
        if (!isOpen) {
            dropdown.addClass('open');
            loadNotifications(); // تحديث الإشعارات عند فتح القائمة
        }
    });
});

// تحميل الإشعارات
function loadNotifications() {
    $.ajax({
        url: 'php_actions/check_notifications.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            console.log('Notification response:', response);
            if (response.success) {
                updateNotificationBadge(response.unread_count);
                updateNotificationsDropdown(response.notifications);
            } else {
                console.log('Notification error:', response.message);
                var content = $('#notificationsContent');
                content.html('<div style="text-align: center; padding: 20px; color: #dc3545;"><i class="fa fa-exclamation-triangle"></i><br>' + response.message + '</div>');
            }
        },
        error: function(xhr, status, error) {
            console.log('خطأ في تحميل الإشعارات:', {
                status: status,
                error: error,
                response: xhr.responseText
            });
            
            // إظهار رسالة خطأ في الـ dropdown
            var content = $('#notificationsContent');
            content.html('<div style="text-align: center; padding: 20px; color: #dc3545;"><i class="fa fa-exclamation-triangle"></i><br>خطأ في تحميل الإشعارات<br><small>' + error + '</small></div>');
        }
    });
}

// تحديث بادج الإشعارات
function updateNotificationBadge(count) {
    var badge = $('#notificationBadge');
    if (count > 0) {
        badge.text(count > 99 ? '99+' : count).show();
    } else {
        badge.hide();
    }
}

// تحديث dropdown الإشعارات
function updateNotificationsDropdown(notifications) {
    var content = $('#notificationsContent');
    var html = '';
    
    if (notifications.length === 0) {
        html = '<div style="text-align: center; padding: 20px; color: #666;"><i class="fa fa-bell-slash"></i><br>لا توجد إشعارات</div>';
    } else {
        notifications.forEach(function(notification) {
            var typeIcon = getNotificationIcon(notification.notification_type);
            var unreadClass = notification.is_read == 0 ? 'unread' : '';
            
            html += `
                <li class="notification-item ${unreadClass}" onclick="handleNotificationClick(${notification.id}, '${notification.report_id || ''}')">
                    <div class="notification-message">
                        <i class="fa ${typeIcon} notification-type-icon"></i>
                        ${notification.message}
                    </div>
                    <div class="notification-time">
                        <i class="fa fa-clock-o"></i> ${notification.formatted_date}
                    </div>
                </li>
            `;
        });
    }
    
    content.html(html);
}

// الحصول على أيقونة نوع الإشعار
function getNotificationIcon(type) {
    switch(type) {
        case 'new_report': return 'fa-file-text';
        case 'report_approved': return 'fa-check-circle';
        case 'report_published': return 'fa-globe';
        case 'new_comment': return 'fa-comment';
        default: return 'fa-bell';
    }
}

// التعامل مع النقر على الإشعار
function handleNotificationClick(notificationId, reportId) {
    // تحديد الإشعار كمقروء
    markNotificationAsRead(notificationId);
    
    // الانتقال إلى البلاغ إذا كان مرتبط بإشعار
    if (reportId) {
        window.location.href = 'dashboard.php?report_id=' + reportId;
    }
    
    // إغلاق dropdown
    $('#navNotifications').removeClass('open');
}

// تحديد إشعار كمقروء
function markNotificationAsRead(notificationId) {
    $.ajax({
        url: 'php_actions/mark_notification_read.php',
        method: 'POST',
        data: { notification_id: notificationId },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                loadNotifications(); // إعادة تحميل الإشعارات
            }
        }
    });
}

// تحديد جميع الإشعارات كمقروءة
function markAllAsRead() {
    $.ajax({
        url: 'php_actions/mark_all_notifications_read.php',
        method: 'POST',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                loadNotifications(); // إعادة تحميل الإشعارات
                $('#navNotifications').removeClass('open');
            }
        }
    });
}

// بدء فحص الإشعارات دورياً
function startNotificationCheck() {
    // فحص كل دقيقة
    notificationCheckInterval = setInterval(function() {
        loadNotifications();
    }, 60000);
}

// إيقاف فحص الإشعارات
function stopNotificationCheck() {
    if (notificationCheckInterval) {
        clearInterval(notificationCheckInterval);
    }
}

// فحص الإشعارات عند العودة للتبويب
document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
        loadNotifications();
    }
});

<?php endif; ?>
});
</script>

</body>
</html>