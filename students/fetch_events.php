<?php
// Student-accessible events fetcher
include '../db.php';

try {
    // Fetch all events from database (students can view all events)
    $query = "SELECT id, title, location, time, duration, description, start_date, end_date FROM events ORDER BY start_date ASC";
    $result = $conn->query($query);
    
    $events = array();
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Format time for display
            $formatted_time = date('g:i A', strtotime($row['time']));
            
            // Create display title with location and time
            $display_title = $row['title'] . ' @ ' . $row['location'] . ' (' . $formatted_time . ')';
            
            $events[] = array(
                'id' => $row['id'],
                'title' => $display_title,
                'start' => $row['start_date'],
                'end' => $row['end_date'],
                'backgroundColor' => '#3b82f6',
                'borderColor' => '#3b82f6',
                'textColor' => '#ffffff',
                'extendedProps' => array(
                    'originalTitle' => $row['title'],
                    'location' => $row['location'],
                    'time' => $formatted_time,
                    'timeValue' => $row['time'],
                    'duration' => $row['duration'],
                    'description' => $row['description'] ?? ''
                )
            );
        }
    }
    
    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($events);
    
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>