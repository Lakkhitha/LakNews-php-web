<?php

/**
 * Session Manager Class
 * Handles user sessions securely
 */

class SessionManager {
    private static $sessionTimeout = 3600; // 1 hour
    private static $renewThreshold = 300; // 5 minutes before timeout

    public static function init($timeout = 3600) {
        self::$sessionTimeout = $timeout;
        
        // Set secure session options
        ini_set('session.use_strict_mode', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_httponly', 1);
        
        // Regenerate session ID periodically
        if (!isset($_SESSION['created'])) {
            $_SESSION['created'] = time();
        } else if (time() - $_SESSION['created'] > self::$renewThreshold) {
            session_regenerate_id();
            $_SESSION['created'] = time();
        }
        
        // Check for session timeout
        if (isset($_SESSION['last_activity'])) {
            if (time() - $_SESSION['last_activity'] > self::$sessionTimeout) {
                self::destroy();
                header('Location: ' . SITE_URL . '/admin/login.php?expired=1');
                exit();
            }
        }
        
        $_SESSION['last_activity'] = time();
    }

    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    public static function has($key) {
        return isset($_SESSION[$key]);
    }

    public static function remove($key) {
        unset($_SESSION[$key]);
    }

    public static function destroy() {
        $_SESSION = [];
        session_destroy();
    }

    public static function isAuthenticated() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    public static function isAdmin() {
        return self::isAuthenticated() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
}

?>
