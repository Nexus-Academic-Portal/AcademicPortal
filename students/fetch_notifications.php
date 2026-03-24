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

$student_username = $_SESSION['username'];
$student_id = $_SESSION['user_id'] ?? null;
$notifications = [];

try {
    // Debug: Check what we have in session
    error_log("Student username: " . $student_username);
    error_log("Student ID: " . $student_id);
    // Get recent announcements with flexible column structure (exclude read ones)
    $announcement_count = 0;
    
    try {
        // First try with 'content' column
        $announcements_query = "SELECT a.id, a.title, a.content, a.created_at 
                               FROM announcements a
                               LEFT JOIN notification_reads nr ON (nr.notification_type = 'announcement' 
                                                                   AND nr.notification_id = a.id 
                                                                   AND nr.student_id = ?)
                               WHERE a.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) 
                               AND nr.id IS NULL
                               ORDER BY a.created_at DESC 
                               LIMIT 5";
        
        $stmt_ann = $conn->prepare($announcements_query);
        $stmt_ann->bind_param("s", $student_username);
        $stmt_ann->execute();
        $announcements_result = $stmt_ann->get_result();
        
        if ($announcements_result) {
            while ($announcement = $announcements_result->fetch_assoc()) {
                $announcement_count++;
                $notifications[] = [
                    'type' => 'announcement',
                    'id' => $announcement['id'],
                    'title' => $announcement['title'],
                    'message' => substr($announcement['content'], 0, 100) . (strlen($announcement['content']) > 100 ? '...' : ''),
                    'time' => $announcement['created_at'],
                    'icon' => 'fas fa-bullhorn',
                    'color' => 'info'
                ];
            }
        }
    } catch (Exception $announcement_error) {
        error_log("Announcement query with 'content' failed: " . $announcement_error->getMessage());
        
        // Try with 'message' column instead
        try {
            $announcements_query2 = "SELECT a.id, a.title, a.message, a.created_at 
                                    FROM announcements a
                                    LEFT JOIN notification_reads nr ON (nr.notification_type = 'announcement' 
                                                                        AND nr.notification_id = a.id 
                                                                        AND nr.student_id = ?)
                                    WHERE a.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) 
                                    AND nr.id IS NULL
                                    ORDER BY a.created_at DESC 
                                    LIMIT 5";
            
            $stmt_ann2 = $conn->prepare($announcements_query2);
            $stmt_ann2->bind_param("s", $student_username);
            $stmt_ann2->execute();
            $announcements_result2 = $stmt_ann2->get_result();
            
            if ($announcements_result2) {
                while ($announcement = $announcements_result2->fetch_assoc()) {
                    $announcement_count++;
                    $notifications[] = [
                        'type' => 'announcement',
                        'id' => $announcement['id'],
                        'title' => $announcement['title'],
                        'message' => substr($announcement['message'], 0, 100) . (strlen($announcement['message']) > 100 ? '...' : ''),
                        'time' => $announcement['created_at'],
                        'icon' => 'fas fa-bullhorn',
                        'color' => 'info'
                    ];
                }
            }
        } catch (Exception $announcement_error2) {
            error_log("Announcement query with 'message' also failed: " . $announcement_error2->getMessage());
            
            // Try simple query to see what columns exist
            try {
                $simple_announcements_query = "SELECT a.* 
                                              FROM announcements a
                                              LEFT JOIN notification_reads nr ON (nr.notification_type = 'announcement' 
                                                                                  AND nr.notification_id = a.id 
                                                                                  AND nr.student_id = ?)
                                              WHERE nr.id IS NULL
                                              ORDER BY a.created_at DESC LIMIT 3";
                
                $stmt_ann3 = $conn->prepare($simple_announcements_query);
                $stmt_ann3->bind_param("s", $student_username);
                $stmt_ann3->execute();
                $simple_announcements_result = $stmt_ann3->get_result();
                
                if ($simple_announcements_result) {
                    while ($announcement = $simple_announcements_result->fetch_assoc()) {
                        $announcement_count++;
                        $notifications[] = [
                            'type' => 'announcement',
                            'id' => $announcement['id'],
                            'title' => $announcement['title'] ?? 'School Announcement',
                            'message' => 'New announcement posted. Check announcements page for details.',
                            'time' => $announcement['created_at'] ?? date('Y-m-d H:i:s'),
                            'icon' => 'fas fa-bullhorn',
                            'color' => 'info'
                        ];
                    }
                }
            } catch (Exception $simple_announcement_error) {
                error_log("Simple announcement query failed: " . $simple_announcement_error->getMessage());
            }
        }
    }
    
    error_log("Found announcements: " . $announcement_count);
    
    // Get upcoming events with flexible structure (exclude read ones)
    $event_count = 0;
    
    try {
        $events_query = "SELECT e.id, e.title, e.location, e.start_date, e.time 
                         FROM events e
                         LEFT JOIN notification_reads nr ON (nr.notification_type = 'event' 
                                                             AND nr.notification_id = e.id 
                                                             AND nr.student_id = ?)
                         WHERE e.start_date >= CURDATE() 
                         AND e.start_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) 
                         AND nr.id IS NULL
                         ORDER BY e.start_date ASC 
                         LIMIT 5";
        
        $stmt_event = $conn->prepare($events_query);
        $stmt_event->bind_param("s", $student_username);
        $stmt_event->execute();
        $events_result = $stmt_event->get_result();
        
        if ($events_result) {
            while ($event = $events_result->fetch_assoc()) {
                $event_count++;
                $event_date = date('M j, Y', strtotime($event['start_date']));
                $event_time = date('g:i A', strtotime($event['time']));
                
                $notifications[] = [
                    'type' => 'event',
                    'id' => $event['id'],
                    'title' => $event['title'],
                    'message' => $event_date . ' at ' . $event_time . ' - ' . $event['location'],
                    'time' => $event['start_date'] . ' ' . $event['time'],
                    'icon' => 'fas fa-calendar-alt',
                    'color' => 'warning'
                ];
            }
        }
    } catch (Exception $event_error) {
        error_log("Event query failed: " . $event_error->getMessage());
        
        // Try simpler event query
        try {
            $simple_events_query = "SELECT e.* 
                                   FROM events e
                                   LEFT JOIN notification_reads nr ON (nr.notification_type = 'event' 
                                                                       AND nr.notification_id = e.id 
                                                                       AND nr.student_id = ?)
                                   WHERE nr.id IS NULL
                                   ORDER BY e.start_date ASC LIMIT 3";
            
            $stmt_event2 = $conn->prepare($simple_events_query);
            $stmt_event2->bind_param("s", $student_username);
            $stmt_event2->execute();
            $simple_events_result = $stmt_event2->get_result();
            
            if ($simple_events_result) {
                while ($event = $simple_events_result->fetch_assoc()) {
                    $event_count++;
                    $notifications[] = [
                        'type' => 'event',
                        'id' => $event['id'],
                        'title' => $event['title'] ?? 'School Event',
                        'message' => 'Upcoming school event. Check events page for details.',
                        'time' => $event['start_date'] ?? date('Y-m-d'),
                        'icon' => 'fas fa-calendar-alt',
                        'color' => 'warning'
                    ];
                }
            }
        } catch (Exception $simple_event_error) {
            error_log("Simple event query failed: " . $simple_event_error->getMessage());
        }
    }
    
    error_log("Found events: " . $event_count);
    
    // If no notifications found, add some sample ones for testing
    if (empty($notifications)) {
        $notifications[] = [
            'type' => 'info',
            'title' => 'Welcome to Nexus Portal',
            'message' => 'Your notification system is working! New grades, announcements, and events will appear here.',
            'time' => date('Y-m-d H:i:s'),
            'icon' => 'fas fa-info-circle',
            'color' => 'info'
        ];
    }
    
    // Sort all notifications by time (newest first)
    usort($notifications, function($a, $b) {
        return strtotime($b['time']) - strtotime($a['time']);
    });
    
    // Limit to 10 most recent notifications
    $notifications = array_slice($notifications, 0, 10);
    
    // Format time for display
    foreach ($notifications as &$notification) {
        $time_diff = time() - strtotime($notification['time']);
        
        if ($time_diff < 60) {
            $notification['time_ago'] = 'Just now';
        } elseif ($time_diff < 3600) {
            $notification['time_ago'] = floor($time_diff / 60) . ' minutes ago';
        } elseif ($time_diff < 86400) {
            $notification['time_ago'] = floor($time_diff / 3600) . ' hours ago';
        } elseif ($time_diff < 604800) {
            $notification['time_ago'] = floor($time_diff / 86400) . ' days ago';
        } else {
            $notification['time_ago'] = date('M j, Y', strtotime($notification['time']));
        }
    }
    
    echo json_encode([
        'success' => true,
        'notifications' => $notifications,
        'count' => count($notifications),
        'debug' => [
            'student_username' => $student_username,
            'student_id' => $student_id,
            'announcements_found' => $announcement_count,
            'events_found' => $event_count
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Notification error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching notifications: ' . $e->getMessage(),
        'debug' => [
            'student_username' => $student_username ?? 'not set',
            'student_id' => $student_id ?? 'not set'
        ]
    ]);
}

$conn->close();
?>

<!-- AFK Detector Script -->
<script src="afk_detector.js"></script>
