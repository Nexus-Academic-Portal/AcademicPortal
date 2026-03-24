<?php
session_start();
include '../../db.php';

// Check if admin is logged in
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid input data']);
    exit();
}

// Validate required fields
if (empty($input['id']) || empty($input['title']) || empty($input['location']) || empty($input['time']) || empty($input['date'])) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit();
}

try {
    // Prepare event data
    $id = intval($input['id']);
    $title = trim($input['title']);
    $location = trim($input['location']);
    $time = $input['time'];
    $duration = intval($input['duration']) ?: 1;
    $description = trim($input['description']) ?: '';
    $date = $input['date'];
    
    // Combine date and time for start datetime
    $start_datetime = $date . ' ' . $time;
    
    // Calculate end datetime based on duration
    $end_datetime = date('Y-m-d H:i:s', strtotime($start_datetime . ' +' . $duration . ' hours'));
    
    // Update event in database
    $stmt = $conn->prepare("UPDATE events SET title = ?, location = ?, time = ?, duration = ?, description = ?, start_date = ?, end_date = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->bind_param("sssisssi", $title, $location, $time, $duration, $description, $start_datetime, $end_datetime, $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true, 
                'message' => 'Event updated successfully'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No changes made or event not found']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
?>