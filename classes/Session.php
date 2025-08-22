<?php
/**
 * Session Helper Class
 * Manages user sessions and authentication
 */

class Session {
    
    /**
     * Start session if not already started
     */
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Set session data
     */
    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }
    
    /**
     * Get session data
     */
    public static function get($key, $default = null) {
        self::start();
        return $_SESSION[$key] ?? $default;
    }
    
    /**
     * Check if session key exists
     */
    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }
    
    /**
     * Remove session data
     */
    public static function remove($key) {
        self::start();
        unset($_SESSION[$key]);
    }
    
    /**
     * Clear all session data
     */
    public static function clear() {
        self::start();
        $_SESSION = [];
    }
    
    /**
     * Destroy session
     */
    public static function destroy() {
        self::start();
        session_destroy();
    }
    
    /**
     * Login user
     */
    public static function login($admin) {
        self::set('admin_id', $admin['id']);
        self::set('admin_username', $admin['username']);
        self::set('admin_name', $admin['nama_lengkap']);
        self::set('admin_role', $admin['role']);
        self::set('login_time', time());
    }
    
    /**
     * Logout user
     */
    public static function logout() {
        self::clear();
        self::destroy();
    }
    
    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return self::has('admin_id');
    }
    
    /**
     * Get current admin data
     */
    public static function getAdmin() {
        if (!self::isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => self::get('admin_id'),
            'username' => self::get('admin_username'),
            'nama_lengkap' => self::get('admin_name'),
            'role' => self::get('admin_role')
        ];
    }
    
    /**
     * Check if session is expired
     */
    public static function isExpired() {
        $loginTime = self::get('login_time');
        if (!$loginTime) {
            return true;
        }
        
        return (time() - $loginTime) > SESSION_LIFETIME;
    }
    
    /**
     * Refresh session
     */
    public static function refresh() {
        self::set('login_time', time());
    }
    
    /**
     * Generate CSRF token
     */
    public static function generateCSRFToken() {
        $token = bin2hex(random_bytes(32));
        self::set('csrf_token', $token);
        return $token;
    }
    
    /**
     * Verify CSRF token
     */
    public static function verifyCSRFToken($token) {
        $sessionToken = self::get('csrf_token');
        return hash_equals($sessionToken, $token);
    }
    
    /**
     * Set flash message
     */
    public static function setFlash($type, $message) {
        self::set('flash', ['type' => $type, 'message' => $message]);
    }
    
    /**
     * Get and clear flash message
     */
    public static function getFlash() {
        $flash = self::get('flash');
        self::remove('flash');
        return $flash;
    }
}
?>
