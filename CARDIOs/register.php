<?php
session_start();
require_once 'config.php';

// Set content type
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
    exit;
}

$required_fields = ['fullName', 'email', 'password', 'confirmPassword'];
foreach ($required_fields as $field) {
    if (!isset($input[$field]) || empty(trim($input[$field]))) {
        echo json_encode([
            'success' => false, 
            'message' => 'Missing required field: ' . $field
        ]);
        exit;
    }
}

$fullName = trim($input['fullName']);
$email = trim($input['email']);
$password = $input['password'];
$confirmPassword = $input['confirmPassword'];
$contact = isset($input['contact']) ? trim($input['contact']) : '';
$isAdmin = isset($input['adminRegister']) && $input['adminRegister'] === true;

$errors = [];

if (strlen($fullName) < 2) {
    $errors[] = 'Full name must be at least 2 characters long';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address';
}

if (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters long';
}

if ($password !== $confirmPassword) {
    $errors[] = 'Passwords do not match';
}

if (!$isAdmin && strlen($contact) < 10) {
    $errors[] = 'Please enter a valid contact number (at least 10 digits)';
}

if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => implode('. ', $errors)
    ]);
    exit;
}

try {
    $pdo = getConnection();
    
    // Check if email already exists in both tables
    $stmt = $pdo->prepare("SELECT email FROM users WHERE email = ? UNION SELECT email FROM admins WHERE email = ?");
    $stmt->execute([$email, $email]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'An account with this email already exists'
        ]);
        exit;
    }
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    if ($isAdmin) {
        $stmt = $pdo->prepare("INSERT INTO admins (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$fullName, $email, $hashedPassword]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Admin account created successfully! You can now sign in.',
            'user_type' => 'admin'
        ]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, contact, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$fullName, $email, $contact, $hashedPassword]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Account created successfully! You can now sign in.',
            'user_type' => 'user'
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Registration error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Registration failed. Please try again.'
    ]);
}
?>