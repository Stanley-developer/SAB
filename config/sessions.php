<?php
// Secure session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) ? 1 : 0);
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_lifetime', 0);

session_start();

 class SessionManager {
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
         session_destroy();
     }

     public static function isLoggedIn() {
         return self::has('user_id');
     }

     public static function getUserId() {
         return self::get('user_id');
     }

     public static function getUserEmail() {
         return self::get('user_email');
     }
     
     public static function getCSRFToken() {
         if (empty($_SESSION['csrf_token'])) {
             $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
         }
         return $_SESSION['csrf_token'];
     }
     
     public static function validateCSRFToken($token) {
         return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
     }
 }

function display_errors() {
    if (SessionManager::has('errors')) {
        $errors = SessionManager::get('errors');
        SessionManager::remove('errors');
        foreach ($errors as $error) {
            echo '<div class="alert alert-danger" role="alert"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:8px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>' . htmlspecialchars($error) . '</div>';
        }
    }
}

function add_error($message) {
    $errors = SessionManager::get('errors', []);
    $errors[] = $message;
    SessionManager::set('errors', $errors);
}

function display_success() {
    if (SessionManager::has('success')) {
        $message = SessionManager::get('success');
        SessionManager::remove('success');
        echo '<div class="alert alert-success" role="alert"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:8px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>' . htmlspecialchars($message) . '</div>';
    }
}