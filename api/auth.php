<?php
/**
 * API Endpoints for Admin Authentication and Management
 */

require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/Admin.php';
require_once '../classes/Response.php';
require_once '../classes/Input.php';
require_once '../classes/Session.php';

// Set CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if (Input::get('REQUEST_METHOD') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$admin = new Admin();
$action = Input::get('action');

try {
    switch ($action) {
        case 'login':
            handleLogin($admin);
            break;
            
        case 'logout':
            handleLogout();
            break;
            
        case 'profile':
            handleProfile($admin);
            break;
            
        case 'change_password':
            handleChangePassword($admin);
            break;
            
        case 'check_session':
            handleCheckSession();
            break;
            
        default:
            Response::error('Invalid action', null, 400);
    }
} catch (Exception $e) {
    Response::serverError('An error occurred: ' . $e->getMessage());
}

/**
 * Handle admin login
 */
function handleLogin($admin) {
    if (!Input::isPost()) {
        Response::error('Method not allowed', null, 405);
    }
    
    $data = Input::json() ?: Input::post();
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        Response::error('Username and password are required');
    }
    
    // Authenticate admin
    $adminData = $admin->authenticate($username, $password);
    if (!$adminData) {
        error_log('LOGIN FAIL: username=' . $username . ', password=' . $password);
    }
    if ($adminData) {
        // Login successful
        Session::login($adminData);
        Response::success('Login successful', [
            'admin' => $adminData,
            'csrf_token' => Session::generateCSRFToken()
        ]);
    } else {
        Response::error('Invalid username or password', null, 401);
    }
}

/**
 * Handle admin logout
 */
function handleLogout() {
    Session::logout();
    Response::success('Logout successful');
}

/**
 * Handle get admin profile
 */
function handleProfile($admin) {
    // Check if admin is logged in
    if (!Session::isLoggedIn()) {
        Response::unauthorized();
    }
    
    if (Session::isExpired()) {
        Session::logout();
        Response::unauthorized('Session expired');
    }
    
    $adminData = Session::getAdmin();
    $fullAdminData = $admin->find($adminData['id']);
    
    if ($fullAdminData) {
        Session::refresh();
        Response::success('Profile retrieved', $fullAdminData);
    } else {
        Response::notFound('Admin not found');
    }
}

/**
 * Handle change password
 */
function handleChangePassword($admin) {
    if (!Input::isPost()) {
        Response::error('Method not allowed', null, 405);
    }
    
    // Check if admin is logged in
    if (!Session::isLoggedIn()) {
        Response::unauthorized();
    }
    
    if (Session::isExpired()) {
        Session::logout();
        Response::unauthorized('Session expired');
    }
    
    $data = Input::json() ?: Input::post();
    $currentPassword = $data['current_password'] ?? '';
    $newPassword = $data['new_password'] ?? '';
    $confirmPassword = $data['confirm_password'] ?? '';
    
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        Response::error('All password fields are required');
    }
    
    if ($newPassword !== $confirmPassword) {
        Response::error('New password and confirm password do not match');
    }
    
    if (strlen($newPassword) < 6) {
        Response::error('New password must be at least 6 characters');
    }
    
    $adminData = Session::getAdmin();
    $fullAdminData = $admin->find($adminData['id']);
    
    // Verify current password
    if (!password_verify($currentPassword, $fullAdminData['password'])) {
        Response::error('Current password is incorrect');
    }
    
    // Update password
    $result = $admin->updatePassword($adminData['id'], $newPassword);
    
    if ($result) {
        Response::success('Password updated successfully');
    } else {
        Response::error('Failed to update password');
    }
}

/**
 * Handle check session
 */
function handleCheckSession() {
    if (!Session::isLoggedIn()) {
        Response::json(['logged_in' => false]);
    }
    
    if (Session::isExpired()) {
        Session::logout();
        Response::json(['logged_in' => false, 'expired' => true]);
    }
    
    Session::refresh();
    Response::json([
        'logged_in' => true,
        'admin' => Session::getAdmin()
    ]);
}
?>
