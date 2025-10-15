<?php
// Session management
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Security functions
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is a student
function isStudent() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'student';
}

// Check if user is an employer
function isEmployer() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'employer';
}

// Redirect to login if not authenticated
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /login.php");
        exit();
    }
}

// Redirect if already logged in
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        if (isStudent()) {
            header("Location: /student/dashboard.php");
        } else {
            header("Location: /employer/dashboard.php");
        }
        exit();
    }
}

// Hash password securely
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Validate NIC number (Sri Lankan format)
function validateNIC($nic) {
    // Old format: 9 digits followed by V or X
    // New format: 12 digits
    $pattern = '/^([0-9]{9}[VvXx]|[0-9]{12})$/';
    return preg_match($pattern, $nic);
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Upload file securely
function uploadFile($file, $allowedTypes, $uploadDir) {
    $targetFile = $uploadDir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    
    // Check if file is allowed type
    if (!in_array($imageFileType, $allowedTypes)) {
        return ["success" => false, "message" => "Only " . implode(", ", $allowedTypes) . " files are allowed."];
    }
    
    // Check file size (max 5MB)
    if ($file["size"] > 5000000) {
        return ["success" => false, "message" => "File is too large. Maximum size is 5MB."];
    }
    
    // Generate unique filename
    $uniqueFilename = uniqid() . '_' . time() . '.' . $imageFileType;
    $targetFile = $uploadDir . $uniqueFilename;
    
    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        return ["success" => true, "filename" => $uniqueFilename];
    } else {
        return ["success" => false, "message" => "Error uploading file."];
    }
}
?>
