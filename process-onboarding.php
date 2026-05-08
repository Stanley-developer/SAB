<?php
require_once __DIR__ . '/init.php';

if (!SessionManager::isLoggedIn()) {
    header('Location: auth.php#signin');
    exit;
}

// Check if registration is open
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT `value` FROM site_settings WHERE `key` = 'registration_open' LIMIT 1");
$stmt->execute();
$registrationOpen = $stmt->fetchColumn();
if ($registrationOpen !== '1' && $registrationOpen !== 1 && $registrationOpen !== true) {
    header('Location: auth.php#signin');
    exit;
}

$userId = SessionManager::getUserId();
$csrfToken = $_POST['csrf_token'] ?? '';

if (!SessionManager::validateCSRFToken($csrfToken)) {
    http_response_code(403);
    die('CSRF token validation failed');
}

$vehicleType = trim($_POST['vehicle_type'] ?? '');
$vehicleYear = trim($_POST['vehicle_year'] ?? '');
$services = $_POST['services'] ?? [];
$contactMethod = trim($_POST['contact_method'] ?? '');

// Validate vehicle year (must be 4 digits, reasonable range)
if (!preg_match('/^\d{4}$/', $vehicleYear) || $vehicleYear < 1900 || $vehicleYear > date('Y') + 1) {
    http_response_code(400);
    die('Invalid vehicle year');
}

// Validate vehicle type
$allowedVehicleTypes = ['sedan', 'suv', 'truck', 'van'];
if (!in_array(strtolower($vehicleType), $allowedVehicleTypes)) {
    http_response_code(400);
    die('Invalid vehicle type');
}

// Validate contact method
$allowedContactMethods = ['email', 'phone', 'text'];
if (!in_array(strtolower($contactMethod), $allowedContactMethods)) {
    http_response_code(400);
    die('Invalid contact method');
}

// Validate services
$allowedServices = ['windshield-replacement', 'window-replacement', 'chip-repair'];
$services = array_filter($services, function($s) use ($allowedServices) {
    return in_array($s, $allowedServices);
});

$stmt = $db->prepare("INSERT INTO user_profiles (user_id, vehicle_type, vehicle_year, contact_method) VALUES (?, ?, ?, ?)");
$stmt->execute([$userId, strtolower($vehicleType), (int)$vehicleYear, strtolower($contactMethod)]);

if (!empty($services)) {
    $profileId = $db->lastInsertId();
    $stmt = $db->prepare("INSERT INTO user_service_interests (profile_id, service) VALUES (?, ?)");
    foreach ($services as $service) {
        $stmt->execute([$profileId, $service]);
    }
}

SessionManager::set('needs_onboarding', false);

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success' => true, 'message' => 'Onboarding completed']);
exit;