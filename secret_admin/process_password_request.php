<?php
session_start();
include '../db.php';
require_once '../email_service.php';

header('Content-Type: application/json');

if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$request_id = $_POST['request_id'] ?? '';
$action = $_POST['action'] ?? '';
$admin_response = trim($_POST['admin_response'] ?? '');

if(empty($request_id) || empty($action)) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit();
}

if(!in_array($action, ['approve', 'reject'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit();
}

try {
    // Get the password request details
    $stmt = $conn->prepare("SELECT * FROM password_requests WHERE id = ? AND status = 'pending'");
    $stmt->bind_param("i", $request_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Request not found or already processed']);
        exit();
    }
    
    $request = $result->fetch_assoc();
    
    if($action === 'approve') {
        // Update the student's password
        $update_password_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update_password_stmt->bind_param("si", $request['new_password'], $request['student_id']);
        
        if(!$update_password_stmt->execute()) {
            echo json_encode(['success' => false, 'message' => 'Failed to update password']);
            exit();
        }
        
        $status = 'approved';
        $default_response = 'Your password change request has been approved and your password has been updated.';
    } else {
        $status = 'rejected';
        $default_response = 'Your password change request has been rejected.';
    }
    
    // Update the request status
    $final_response = !empty($admin_response) ? $admin_response : $default_response;
    $update_request_stmt = $conn->prepare("UPDATE password_requests SET status = ?, admin_response = ?, updated_at = NOW() WHERE id = ?");
    $update_request_stmt->bind_param("ssi", $status, $final_response, $request_id);
    
    if($update_request_stmt->execute()) {
        // Send email notification
        $email_result = EmailService::sendPasswordChangeNotification(
            $request['email'], 
            $request['username'], 
            $status, 
            $final_response
        );
        
        $action_text = $action === 'approve' ? 'approved' : 'rejected';
        $message = "Password request has been {$action_text} successfully";
        
        if($email_result['success']) {
            $message .= " and email notification sent to student.";
        } else {
            $message .= " but email notification failed: " . $email_result['message'];
        }
        
        echo json_encode([
            'success' => true, 
            'message' => $message,
            'email_sent' => $email_result['success']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update request status']);
    }
    
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>