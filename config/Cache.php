<?php

/**
 * Simple File-based Cache Class
 */

class Cache {
    private static $cacheDir = '/tmp/laknews_cache';
    private static $ttl = 3600; // 1 hour default

    public static function init($cacheDir = null, $ttl = 3600) {
        if ($cacheDir) {
            self::$cacheDir = $cacheDir;
        }
        self::$ttl = $ttl;
        
        if (!is_dir(self::$cacheDir)) {
            mkdir(self::$cacheDir, 0755, true);
        }
    }

    public static function get($key) {
        $filename = self::getCacheFile($key);
        
        if (!file_exists($filename)) {
            return false;
        }
        
        $data = unserialize(file_get_contents($filename));
        
        if (time() - $data['time'] > $data['ttl']) {
            unlink($filename);
            return false;
        }
        
        return $data['value'];
    }

    public static function set($key, $value, $ttl = null) {
        if ($ttl === null) {
            $ttl = self::$ttl;
        }
        
        $filename = self::getCacheFile($key);
        $data = [
            'value' => $value,
            'time' => time(),
            'ttl' => $ttl
        ];
        
        file_put_contents($filename, serialize($data));
        return true;
    }

    public static function delete($key) {
        $filename = self::getCacheFile($key);
        if (file_exists($filename)) {
            unlink($filename);
            return true;
        }
        return false;
    }

    public static function clear() {
        $files = glob(self::$cacheDir . '/*');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }

    private static function getCacheFile($key) {
        $filename = md5($key);
        return self::$cacheDir . '/' . $filename;
    }
}

?>
