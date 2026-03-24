<?php
session_start();
include '../db.php';

// Check if admin is logged in
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get form data
$student_id = intval($_POST['student_id'] ?? 0);
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validate input
if (empty($student_id) || empty($new_password) || empty($confirm_password)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

if ($new_password !== $confirm_password) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
    exit();
}

if (strlen($new_password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters long']);
    exit();
}

try {
    // Verify student exists and is a student
    $verify_query = "SELECT username FROM users WHERE id = ? AND role = 'student'";
    $verify_stmt = $conn->prepare($verify_query);
    $verify_stmt->bind_param("i", $student_id);
    $verify_stmt->execute();
    $verify_result = $verify_stmt->get_result();
    
    if ($verify_result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
        exit();
    }
    
    $student_data = $verify_result->fetch_assoc();
    $student_username = $student_data['username'];
    
    // Hash the new password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    // Update password in database
    $update_query = "UPDATE users SET password = ? WHERE id = ? AND role = 'student'";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("si", $hashed_password, $student_id);
    
    if ($update_stmt->execute()) {
        if ($update_stmt->affected_rows > 0) {
            // Log the password change
            $log_message = "Admin '" . $_SESSION['username'] . "' changed password for student '" . $student_username . "'";
            error_log($log_message);
            
            echo json_encode([
                'success' => true, 
                'message' => "Password successfully updated for student: " . $student_username
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No changes made or student not found']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
    
    $verify_stmt->close();
    $update_stmt->close();
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
?>