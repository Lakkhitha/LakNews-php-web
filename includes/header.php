<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_TITLE; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : SITE_DESCRIPTION; ?>">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="breaking-news-bar">
            <div class="container">
                <div class="breaking-news-content">
                    <span class="breaking-label">Breaking News</span>
                    <div class="breaking-text">
                        <span>Parliament Passes New Economic Reform Bill</span>
                        <span>Sri Lankan Cricket Team Wins International Series</span>
                        <span>5G Network Launch Announced for Major Cities</span>
                        <span>Stock Market Reaches Five-Year High</span>
                        <span>New Cardiac Center Opens in Colombo</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="top-bar">
            <div class="container">
                <div class="top-bar-content">
                    <div class="date-time">
                        <i class="far fa-calendar"></i> <?php echo date('l, F j, Y'); ?>
                    </div>
                    <div class="contact-info">
                        <span><i class="fas fa-phone"></i> 076-754-8229</span>
                        <span><i class="fas fa-map-marker-alt"></i> Homagama, Sri Lanka</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="main-header">
            <div class="container">
                <div class="header-content">
                    <div class="logo">
                        <a href="<?php echo SITE_URL; ?>">
                            <span class="logo-text">Lak</span><span class="logo-highlight">News</span>
                        </a>
                        <p class="tagline">Your Trusted Sri Lankan News Source</p>
                    </div>
                    
                    <div class="header-right">
                        <form action="<?php echo SITE_URL; ?>/search.php" method="GET" class="search-form">
                            <input type="text" name="q" placeholder="Search news..." required>
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <nav class="main-nav">
            <div class="container">
                <div class="nav-wrapper">
                    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <ul class="nav-menu" id="navMenu">
                        <li><a href="<?php echo SITE_URL; ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
                        <?php
                        $categories = getCategories();
                        $displayed = 0;
                        foreach ($categories as $cat):
                            if ($displayed < 6):
                        ?>
                        <li><a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo $cat['slug']; ?>"><?php echo $cat['name']; ?></a></li>
                        <?php
                            $displayed++;
                            endif;
                        endforeach;
                        ?>
                        <li><a href="<?php echo SITE_URL; ?>/about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
                        <?php if (isLoggedIn()): ?>
                        <li><a href="<?php echo ADMIN_URL; ?>"><i class="fas fa-user-shield"></i> Admin</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <main class="main-content">
