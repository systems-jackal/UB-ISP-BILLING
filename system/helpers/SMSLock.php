<?php

class SMSLock {
    
    /**
     * Directory to store lock files
     */
    private static function getLockDir() {
        // Use the system cache directory or a temp directory
        $dir = __DIR__ . '/../cache/sms_locks/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        return $dir;
    }

    /**
     * Remove locks older than 5 minutes
     */
    public static function cleanOldLocks() {
        $lockDir = self::getLockDir();
        $files = glob($lockDir . '*');
        $now = time();
        
        if ($files) {
            foreach ($files as $file) {
                if (is_file($file)) {
                    // If lock is older than 5 minutes (300 seconds), delete it
                    if ($now - filemtime($file) >= 300) {
                        @unlink($file);
                    }
                }
            }
        }
    }

    /**
     * Try to lock a specific message for a phone number
     * Returns true if lock acquired (safe to send), false if already locked (duplicate)
     */
    public static function acquireLock($phone, $message) {
        $lockDir = self::getLockDir();
        $hash = md5($phone . $message);
        $file = $lockDir . $hash . '.lock';
        
        if (file_exists($file)) {
            // Check if still valid (double check)
            if (time() - filemtime($file) < 300) {
                return false; // Locked, do not send
            }
            @unlink($file); // Expired, remove it
        }
        
        // Create lock file
        return file_put_contents($file, time()) !== false;
    }

    /**
     * Manually release a lock (e.g. after successful send or error)
     */
    public static function releaseLock($phone, $message) {
        $lockDir = self::getLockDir();
        $hash = md5($phone . $message);
        $file = $lockDir . $hash . '.lock';
        
        if (file_exists($file)) {
            @unlink($file);
        }
    }
}