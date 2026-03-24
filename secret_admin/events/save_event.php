<?php
session_start();
include '../../db.php';

// Check if admin is logged in
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Please login as admin']);
    exit();
}

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid input data']);
    exit();
}

// Validate required fields
if (empty($input['title']) || empty($input['location']) || empty($input['time']) || empty($input['date'])) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit();
}

try {
    // Prepare event data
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
    
    // Create full event title with location and time
    $full_title = $title . ' @ ' . $location . ' (' . date('g:i A', strtotime($time)) . ')';
    
    // Insert into database
    $stmt = $conn->prepare("INSERT INTO events (title, location, time, duration, description, start_date, end_date, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssissss", $title, $location, $time, $duration, $description, $start_datetime, $end_datetime, $_SESSION['username']);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true, 
            'message' => 'Event created successfully',
            'event_id' => $conn->insert_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
?>