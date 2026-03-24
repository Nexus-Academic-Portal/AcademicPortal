<?php
session_start();
include '../db.php';
include 'session_manager.php';

// Check if student is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['notifications']) || !is_array($input['notifications'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input data']);
    exit();
}

$student_username = $_SESSION['username'];
$marked_count = 0;

try {
    // Create table if it doesn't exist
    $create_table_query = "CREATE TABLE IF NOT EXISTS notification_reads (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id VARCHAR(50) NOT NULL,
        notification_type ENUM('announcement', 'event') NOT NULL,
        notification_id INT NOT NULL,
        read_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_student_type (student_id, notification_type),
        INDEX idx_notification (notification_type, notification_id)
    )";
    
    $conn->query($create_table_query);
    
    // Mark each notification as read
    foreach ($input['notifications'] as $notification) {
        if (isset($notification['type']) && isset($notification['id'])) {
            $type = $notification['type'];
            $notification_id = intval($notification['id']);
            
            // Check if already marked as read
            $check_query = "SELECT id FROM notification_reads 
                           WHERE student_id = ? AND notification_type = ? AND notification_id = ?";
            
            $stmt_check = $conn->prepare($check_query);
            $stmt_check->bind_param("ssi", $student_username, $type, $notification_id);
            $stmt_check->execute();
            $result = $stmt_check->get_result();
            
            if ($result->num_rows == 0) {
                // Mark as read
                $insert_query = "INSERT INTO notification_reads (student_id, notification_type, notification_id) 
                                VALUES (?, ?, ?)";
                
                $stmt_insert = $conn->prepare($insert_query);
                $stmt_insert->bind_param("ssi", $student_username, $type, $notification_id);
                
                if ($stmt_insert->execute()) {
                    $marked_count++;
                }
            }
        }
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Notifications marked as read',
        'marked_count' => $marked_count
    ]);
    
} catch (Exception $e) {
    error_log("Mark as read error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error marking notifications as read: ' . $e->getMessage()
    ]);
}

$conn->close();
?>

<!-- AFK Detector Script -->
<script src="afk_detector.js"></script>
