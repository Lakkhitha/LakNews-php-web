<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Admin - LakNews' : 'Admin Panel - LakNews'; ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h2><span class="logo-text">Lak</span><span class="logo-highlight">News</span></h2>
                <p>Admin Panel</p>
            </div>
            
            <div class="sidebar-user">
                <i class="fas fa-user-circle"></i>
                <div class="user-info">
                    <strong><?php echo $_SESSION['full_name']; ?></strong>
                    <span><?php echo ucfirst($_SESSION['role']); ?></span>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="<?php echo ADMIN_URL; ?>/index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-dashboard"></i> Dashboard
                </a>
                <a href="<?php echo ADMIN_URL; ?>/news.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'news.php' ? 'active' : ''; ?>">
                    <i class="fas fa-newspaper"></i> News Articles
                </a>
                <a href="<?php echo ADMIN_URL; ?>/categories.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                    <i class="fas fa-folder"></i> Categories
                </a>
                <a href="<?php echo ADMIN_URL; ?>/messages.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a href="<?php echo ADMIN_URL; ?>/users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Users
                </a>
                <a href="<?php echo SITE_URL; ?>" target="_blank">
                    <i class="fas fa-globe"></i> View Website
                </a>
                <a href="<?php echo ADMIN_URL; ?>/logout.php" class="logout-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>
        
        <main class="admin-main">
            <div class="admin-header">
                <button class="mobile-sidebar-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1><?php echo isset($page_title) ? $page_title : 'Admin Panel'; ?></h1>
            </div>
            
            <div class="admin-content">
