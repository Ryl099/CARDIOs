<?php
session_start();
require_once 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$raw_input = file_get_contents('php://input');
$input = json_decode($raw_input, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
    exit;
}

if (!isset($input['email']) || !isset($input['password'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Email and password are required'
    ]);
    exit;
}

$email = trim($input['email']);
$password = $input['password'];
$isAdminLogin = isset($input['isAdmin']) && $input['isAdmin'] === true;

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter a valid email address'
    ]);
    exit;
}

try {
    $pdo = getConnection();
    
    if ($isAdminLogin) {
        $stmt = $pdo->prepare("SELECT id, full_name, email, password FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['user_type'] = 'admin';
            
            echo json_encode([
                'success' => true,
                'message' => 'Admin login successful!',
                'redirect' => 'admin/admin_dashboard.php',
                'user_type' => 'admin',
                'user_data' => [
                    'id' => $admin['id'],
                    'name' => $admin['full_name'],
                    'email' => $admin['email']
                ]
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $admin ? 'Invalid admin password' : 'Admin account not found'
            ]);
        }
    } else {
        $stmt = $pdo->prepare("SELECT id, full_name, email, contact, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_contact'] = $user['contact'];
            $_SESSION['user_type'] = 'user';
            
            echo json_encode([
                'success' => true,
                'message' => 'Login successful!',
                'redirect' => 'user/user_dashboard.php',
                'user_type' => 'user',
                'user_data' => [
                    'id' => $user['id'],
                    'name' => $user['full_name'],
                    'email' => $user['email'],
                    'contact' => $user['contact']
                ]
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => $user ? 'Invalid password' : 'User account not found'
            ]);
        }
    }
    
} catch (PDOException $e) {
    error_log("Login error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Login failed. Please try again.'
    ]);
}
?>