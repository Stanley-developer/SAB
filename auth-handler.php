<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/sessions.php';

// Security headers
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

$response = ['success' => false, 'message' => ''];

// Rate limiting (simple in-memory implementation)
$rateLimitFile = sys_get_temp_dir() . '/auth_rate_limit.json';
$rateLimit = [];
if (file_exists($rateLimitFile)) {
    $rateLimit = json_decode(file_get_contents($rateLimitFile), true) ?: [];
}

$clientIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$now = time();
$window = 300; // 5 minutes

if (!isset($rateLimit[$clientIp])) {
    $rateLimit[$clientIp] = [];
}

// Clean old attempts
$rateLimit[$clientIp] = array_filter($rateLimit[$clientIp], function($time) use ($now, $window) {
    return ($now - $time) < $window;
});

if (count($rateLimit[$clientIp]) >= 10) {
    $response['message'] = 'Too many attempts. Please try again later.';
    echo json_encode($response);
    exit;
}

$rateLimit[$clientIp][] = $now;
file_put_contents($rateLimitFile, json_encode($rateLimit));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method';
    echo json_encode($response);
    exit;
}

$action = $_POST['action'] ?? '';
$csrfToken = $_POST['csrf_token'] ?? '';

$db = Database::getInstance()->getConnection();

switch ($action) {
    case 'signup':
        handleSignup($db, $csrfToken);
        break;
    case 'signin':
        handleSignin($db, $csrfToken);
        break;
    case 'forgot_password':
        handleForgotPassword($db, $csrfToken);
        break;
    default:
        $response['message'] = 'Invalid action';
        echo json_encode($response);
}

function handleSignup($db, $csrfToken) {
    global $response;
    
    // Check if registration is open
    $stmt = $db->prepare("SELECT `value` FROM site_settings WHERE `key` = 'registration_open' LIMIT 1");
    $stmt->execute();
    $registrationOpen = $stmt->fetchColumn();
    if ($registrationOpen !== '1' && $registrationOpen !== 1 && $registrationOpen !== true) {
        $response['message'] = 'Registration is currently closed';
        echo json_encode($response);
        return;
    }
    
    if (!SessionManager::validateCSRFToken($csrfToken)) {
        $response['message'] = 'CSRF token validation failed';
        echo json_encode($response);
        return;
    }
    
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($fullName) || empty($email) || empty($phone) || empty($password)) {
        $response['message'] = 'All fields are required';
        echo json_encode($response);
        return;
    }
    
    if ($password !== $confirmPassword) {
        $response['message'] = 'Passwords do not match';
        echo json_encode($response);
        return;
    }
    
    if (strlen($password) < 8) {
        $response['message'] = 'Password must be at least 8 characters';
        echo json_encode($response);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Invalid email address';
        echo json_encode($response);
        return;
    }
    
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        $response['message'] = 'Email already exists';
        echo json_encode($response);
        return;
    }
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$fullName, $email, $phone, $hashedPassword])) {
        $userId = Database::getInstance()->lastInsertId();
        
        SessionManager::set('user_id', $userId);
        SessionManager::set('user_name', $fullName);
        SessionManager::set('user_email', $email);
        SessionManager::set('needs_onboarding', true);
        
        $response['success'] = true;
        $response['redirect'] = 'onboarding.php';
    } else {
        $response['message'] = 'Failed to create account';
    }
    
    echo json_encode($response);
}

function handleSignin($db, $csrfToken) {
    global $response;
    
    if (!SessionManager::validateCSRFToken($csrfToken)) {
        $response['message'] = 'CSRF token validation failed';
        echo json_encode($response);
        return;
    }
    
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $response['message'] = 'Email and password are required';
        echo json_encode($response);
        return;
    }
    
    $stmt = $db->prepare("SELECT id, full_name, email, password FROM users WHERE email = ? AND status = 'active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user || !password_verify($password, $user['password'])) {
        $response['message'] = 'Invalid email or password';
        echo json_encode($response);
        return;
    }
    
    SessionManager::set('user_id', $user['id']);
    SessionManager::set('user_name', $user['full_name']);
    SessionManager::set('user_email', $user['email']);
    
    // Check if user has completed onboarding
    $stmt = $db->prepare("SELECT id FROM user_profiles WHERE user_id = ? LIMIT 1");
    $stmt->execute([$user['id']]);
    if ($stmt->fetch()) {
        SessionManager::set('needs_onboarding', false);
    } else {
        SessionManager::set('needs_onboarding', true);
    }
    
    $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $stmt->execute([$user['id']]);
    
    $response['success'] = true;
    $response['message'] = 'Sign in successful';
    echo json_encode($response);
}

function handleForgotPassword($db, $csrfToken) {
    global $response;
    
    if (!SessionManager::validateCSRFToken($csrfToken)) {
        $response['message'] = 'CSRF token validation failed';
        echo json_encode($response);
        return;
    }
    
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        $response['message'] = 'Email is required';
        echo json_encode($response);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Invalid email address';
        echo json_encode($response);
        return;
    }
    
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        $stmt = $db->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$email, $token, $expiresAt]);
    }
    
    $response['success'] = true;
    $response['message'] = 'If the email exists, a reset link has been sent';
    echo json_encode($response);
}