<?php
/**
 * Reset Verification Status & Regenerate Code
 * 
 * This script allows you to reset an account's verification status
 * and generate a new verification code for testing.
 * 
 * Access: https://abacoosv2.abacoos.net/reset-verification.php?email=YOUR_EMAIL
 */

require_once 'global-library/database.php';
require_once 'include/functions.php';

header('Content-Type: application/json');

$email = trim($_GET['email'] ?? '');

if (!$email) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Email parameter required. Usage: ?email=your@email.com'
    ]);
    exit;
}

try {
    // Check if user exists
    $check = $conn->prepare("SELECT user_id, first_name, last_name FROM bs_user WHERE email = :email AND is_deleted != '1'");
    $check->execute([':email' => $email]);
    $user = $check->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode([
            'status' => 'error',
            'message' => 'User not found with email: ' . $email
        ]);
        exit;
    }
    
    $userId = $user['user_id'];
    $firstName = $user['first_name'];
    $lastName = $user['last_name'];
    
    // Generate new verification code
    $verifyCode = generateVerificationCode(6);
    $verifyCodeHash = password_hash($verifyCode, PASSWORD_DEFAULT);
    
    // Update user: reset verification and set new code
    $update = $conn->prepare("UPDATE bs_user 
                              SET is_verified = '0', 
                                  verification_code = :verification_code 
                              WHERE user_id = :user_id");
    $update->execute([
        ':verification_code' => $verifyCodeHash,
        ':user_id' => $userId
    ]);
    
    // Send new verification email
    include 'include/send-verification-code-email.php';
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Verification reset successfully!',
        'data' => [
            'email' => $email,
            'user_id' => $userId,
            'verification_code' => $verifyCode,
            'verification_code_hash' => $verifyCodeHash,
            'note' => 'New verification code has been sent to your email'
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
