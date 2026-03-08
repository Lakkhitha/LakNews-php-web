<?php

session_start();

define('SITE_NAME', 'LakNews');
define('SITE_TITLE', 'LakNews - Sri Lankan News Portal');
define('SITE_DESCRIPTION', 'Latest news from Sri Lanka and around the world');
define('SITE_URL', 'http://localhost/LakNews');
define('ADMIN_URL', SITE_URL . '/admin');

define('ITEMS_PER_PAGE', 12);
define('FEATURED_NEWS_COUNT', 4);

date_default_timezone_set('Asia/Colombo');

require_once __DIR__ . '/database.php';

?>
