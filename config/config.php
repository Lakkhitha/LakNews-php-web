<?php

/**
 * LakNews - Configuration File
 * Central configuration for the entire application
 */

// Start session
session_start();

// Environment
define('ENV', getenv('APP_ENV') ?: 'development');
define('DEBUG_MODE', ENV === 'development');

// Site Information
define('SITE_NAME', 'LakNews');
define('SITE_TITLE', 'LakNews - Sri Lankan News Portal');
define('SITE_DESCRIPTION', 'Latest news from Sri Lanka and around the world');
define('SITE_URL', 'http://localhost/LakNews');
define('ADMIN_URL', SITE_URL . '/admin');
define('SITE_VERSION', '1.0.0');

// Pagination
define('ITEMS_PER_PAGE', 12);
define('FEATURED_NEWS_COUNT', 4);

// Security
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_ATTEMPT_TIMEOUT', 300); // 5 minutes

// Timezone
date_default_timezone_set('Asia/Colombo');

// Error Reporting
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', 0);
}

// Load Required Files
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/ErrorHandler.php';
require_once __DIR__ . '/Cache.php';

// Initialize Error Handler
ErrorHandler::init(__DIR__ . '/../logs/errors.log');

// Initialize Cache
Cache::init(__DIR__ . '/../cache', 3600);

?>

