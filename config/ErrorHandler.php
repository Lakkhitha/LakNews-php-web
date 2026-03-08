<?php

/**
 * Error Handling and Logging Class
 */

class ErrorHandler {
    private static $errors = [];
    private static $warnings = [];
    private static $logFile = null;

    public static function init($logFilePath = null) {
        if ($logFilePath) {
            self::$logFile = $logFilePath;
        }
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
    }

    public static function handleError($errno, $errstr, $errfile, $errline) {
        $error = [
            'code' => $errno,
            'message' => $errstr,
            'file' => $errfile,
            'line' => $errline,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        self::$errors[] = $error;
        self::logError($error);
        
        return true;
    }

    public static function handleException($exception) {
        $error = [
            'code' => $exception->getCode(),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        self::$errors[] = $error;
        self::logError($error);
        
        // Show generic error message to user
        die("An unexpected error occurred. Please try again later.");
    }

    public static function addError($message) {
        self::$errors[] = [
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }

    public static function addWarning($message) {
        self::$warnings[] = [
            'message' => $message,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }

    public static function getErrors() {
        return self::$errors;
    }

    public static function getWarnings() {
        return self::$warnings;
    }

    public static function hasErrors() {
        return count(self::$errors) > 0;
    }

    public static function clearErrors() {
        self::$errors = [];
    }

    private static function logError($error) {
        if (self::$logFile && is_writable(dirname(self::$logFile))) {
            $logEntry = json_encode($error) . "\n";
            file_put_contents(self::$logFile, $logEntry, FILE_APPEND);
        }
    }
}

?>
