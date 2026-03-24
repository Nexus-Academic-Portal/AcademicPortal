<?php
session_start();
include '../db.php';
include 'session_manager.php';

if (!isset($_SESSION['username']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; 

// Get user profile picture
$profile_picture = null;
$stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();
    $profile_picture = $user_data['profile_picture'] ?? null;
    $stmt->close();
} 

$subject_count = 0;
$sub_query = "SELECT COUNT(*) as total FROM subjects WHERE student_id = ?";
$stmt_sub = $conn->prepare($sub_query);
if ($stmt_sub) {
    $stmt_sub->bind_param("i", $user_id);
    $stmt_sub->execute();
    $subject_count = $stmt_sub->get_result()->fetch_assoc()['total'];
}

$display_gpa = "0.00";
$grade_query = "SELECT AVG((prelim + midterm + finals) / 3) as gpa 
                FROM grades 
                WHERE student_id = ? 
                AND prelim IS NOT NULL 
                AND midterm IS NOT NULL 
                AND finals IS NOT NULL";

$stmt_grade = $conn->prepare($grade_query);
if ($stmt_grade) {
    $stmt_grade->bind_param("i", $user_id);
    $stmt_grade->execute();
    $res = $stmt_grade->get_result()->fetch_assoc();
    $display_gpa = ($res && $res['gpa'] !== null) ? number_format($res['gpa'], 2) : "N/A";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Portal - Dashboard</title>
    <link rel="stylesheet" href="designs/home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Page Transition */
        .main-content {
            animation: pageFadeIn 0.8s ease-out;
        }
        @keyframes pageFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebar-overlay"></div>
    <div class="hamburger-btn" id="hamburger-btn">
        <i class="fas fa-bars"></i>
    </div>

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="../images/olshco.jpg" alt="Logo" class="sidebar-logo">
            <h3>NEXUS <span>Academic Portal</span></h3>
        </div>
        <ul class="nav-links">
            <li class="active"><a href="home.php"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
            <li><a href="subjects.php"><i class="fas fa-book"></i> <span>Subjects</span></a></li>
            <li><a href="view_grades.php"><i class="fas fa-file-invoice"></i> <span>View Grades</span></a></li>
            <li><a href="announcements.php" class="<?= basename($_SERVER['PHP_SELF']) == 'announcements.php' ? 'active' : '' ?>"><i class="fas fa-bullhorn"></i> <span>Announcements</span></a></li>
            <li><a href="events.php"><i class="fas fa-calendar-alt"></i> <span>Events</span></a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> <span>My Profile</span></a></li>
            <li><a href="password_requests.php"><i class="fas fa-key"></i> <span>Password Requests</span></a></li>
            <li><a href="about.php"><i class="fas fa-users"></i> <span>About Us</span></a></li>
            <li><a href="../logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </nav>

    <main class="main-content">
        <header class="top-header">
            <div class="user-info">
                <?php if ($profile_picture && file_exists($profile_picture)): ?>
                    <img src="<?php echo htmlspecialchars($profile_picture); ?>" alt="Profile" class="profile-picture">
                <?php else: ?>
                    <i class="fas fa-user-circle profile-icon"></i>
                <?php endif; ?>
                <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</span>
            </div>
            <div class="notification-area">
                <button class="notification-btn" id="notificationBtn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge" id="notificationBadge" style="display: none;">0</span>
                </button>
            </div>
        </header>

        <section class="content-body">
            <h2>Student Dashboard</h2>
            <div class="cards-container">
                <a href="subjects.php" class="card-link">
                    <div class="card">
                        <i class="fas fa-layer-group"></i>
                        <h3>Subjects</h3>
                        <p><?php echo $subject_count; ?> Enrolled</p>
                    </div>
                </a>

                <a href="view_grades.php" class="card-link">
                    <div class="card">
                        <i class="fas fa-star"></i>
                        <h3>GPA</h3>
                        <p><?php echo $display_gpa; ?></p>
                    </div>
                </a>

                <a href="academic_progress.php" class="card-link">
                    <div class="card">
                        <i class="fas fa-chart-line"></i>
                        <h3>Academic Progress</h3>
                        <p id="progress-text">Loading...</p>
                    </div>
                </a>
            </div>
        </section>
    </main>

    <!-- Notification Panel -->
    <div class="notification-panel" id="notificationPanel">
        <div class="notification-header">
            <h3><i class="fas fa-bell"></i> Notifications</h3>
            <button class="close-notifications" id="closeNotifications">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="notification-content" id="notificationContent">
            <div class="loading-notifications">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Loading notifications...</p>
            </div>
        </div>
    </div>
    
    <div class="notification-overlay" id="notificationOverlay"></div>
    </main>

    <div id="chat-container" style="display:none;">
        <div id="chat-header">
            <span><i class="fas fa-robot"></i> Nexus AI Assistant</span>
            <button id="close-chat"><i class="fas fa-times"></i></button>
        </div>
        <div id="chat-box">
            <div class="bot-msg">Kumusta! Ako ang iyong Nexus Assistant. May maipaglilingkod ba ako sa iyo?</div>
        </div>
        <div id="chat-input-area">
            <input type="text" id="user-input" placeholder="Ask here...">
            <button id="send-btn"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <button id="chat-toggle-btn">
        <i class="fas fa-comment-dots"></i>
    </button>


    <script>
        const btn = document.getElementById('hamburger-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            const icon = btn.querySelector('i');
            if (sidebar.classList.contains('active')) { icon.classList.replace('fa-bars', 'fa-times'); } 
            else { icon.classList.replace('fa-times', 'fa-bars'); }
        }
        btn.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        const chatToggle = document.getElementById('chat-toggle-btn');
        const chatContainer = document.getElementById('chat-container');
        const closeChat = document.getElementById('close-chat');
        const sendBtn = document.getElementById('send-btn');
        const userInput = document.getElementById('user-input');
        const chatBox = document.getElementById('chat-box');

        chatToggle.onclick = () => { chatContainer.style.display = (chatContainer.style.display === 'none') ? 'flex' : 'none'; };
        closeChat.onclick = () => chatContainer.style.display = 'none';

        async function sendMessage() {
            const message = userInput.value.trim();
            if (!message) return;
            chatBox.innerHTML += `<div class="user-msg">${message}</div>`;
            userInput.value = '';
            chatBox.scrollTop = chatBox.scrollHeight;
            try {
                const response = await fetch('chat_handler.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: message })
                });
                const text = await response.text();
                try {
                    const data = JSON.parse(text);
                    if (data.choices && data.choices[0]) {
                        chatBox.innerHTML += `<div class="bot-msg">${data.choices[0].message.content}</div>`;
                    }
                } catch (jsonErr) { chatBox.innerHTML += `<div class="bot-msg" style="color:red;">Server Error.</div>`; }
            } catch (netErr) { chatBox.innerHTML += `<div class="bot-msg" style="color:red;">Network Error.</div>`; }
            chatBox.scrollTop = chatBox.scrollHeight;
        }
        sendBtn.onclick = sendMessage;
        userInput.onkeypress = (e) => { if(e.key === 'Enter') sendMessage(); };
        
        // Notification System
        const notificationBtn = document.getElementById('notificationBtn');
        const notificationPanel = document.getElementById('notificationPanel');
        const notificationOverlay = document.getElementById('notificationOverlay');
        const closeNotifications = document.getElementById('closeNotifications');
        const notificationContent = document.getElementById('notificationContent');
        const notificationBadge = document.getElementById('notificationBadge');
        
        // Toggle notification panel
        notificationBtn.addEventListener('click', function() {
            notificationPanel.classList.toggle('active');
            notificationOverlay.classList.toggle('active');
            if (notificationPanel.classList.contains('active')) {
                loadNotifications();
            }
        });
        
        // Close notification panel
        closeNotifications.addEventListener('click', function() {
            notificationPanel.classList.remove('active');
            notificationOverlay.classList.remove('active');
        });
        
        notificationOverlay.addEventListener('click', function() {
            notificationPanel.classList.remove('active');
            notificationOverlay.classList.remove('active');
        });
        
        // Load notifications
        async function loadNotifications() {
            try {
                const response = await fetch('fetch_notifications_new.php');
                const text = await response.text();
                console.log('Raw response:', text);
                
                const data = JSON.parse(text);
                console.log('Parsed data:', data);
                
                if (data.success) {
                    displayNotifications(data.notifications);
                    updateNotificationBadge(data.count); // This is now unread count only
                    if (data.debug) {
                        console.log('Debug info:', data.debug);
                        console.log('Total notifications:', data.total_notifications);
                        console.log('Unread notifications:', data.count);
                    }
                } else {
                    console.error('Error:', data.message);
                    notificationContent.innerHTML = `<div class="no-notifications"><i class="fas fa-exclamation-triangle"></i><p>Error: ${data.message}</p><small>Check console for details</small></div>`;
                }
            } catch (error) {
                console.error('Error loading notifications:', error);
                notificationContent.innerHTML = `<div class="no-notifications"><i class="fas fa-exclamation-triangle"></i><p>Network Error</p><small>${error.message}</small></div>`;
            }
        }
        
        // Display notifications
        function displayNotifications(notifications) {
            if (notifications.length === 0) {
                notificationContent.innerHTML = '<div class="no-notifications"><i class="fas fa-bell-slash"></i><p>No notifications</p></div>';
                return;
            }
            
            let html = '';
            notifications.forEach(notification => {
                const readClass = notification.is_read ? 'read' : 'unread';
                html += `
                    <div class="notification-item ${notification.color} ${readClass}" data-type="${notification.type}" data-id="${notification.id}">
                        <div class="notification-icon">
                            <i class="${notification.icon}"></i>
                        </div>
                        <div class="notification-details">
                            <h4>${notification.title}</h4>
                            <p>${notification.message}</p>
                            <span class="notification-time">${notification.time_ago}</span>
                        </div>
                        <div class="notification-type">
                            <span class="type-badge ${notification.type}">${notification.type.charAt(0).toUpperCase() + notification.type.slice(1)}</span>
                        </div>
                    </div>
                `;
            });
            
            notificationContent.innerHTML = html;
            
            // Mark only unread notifications as read after displaying them
            const unreadNotifications = notifications.filter(n => !n.is_read);
            if (unreadNotifications.length > 0) {
                markNotificationsAsRead(unreadNotifications);
            }
        }
        
        // Update notification badge
        function updateNotificationBadge(count) {
            if (count > 0) {
                notificationBadge.textContent = count > 99 ? '99+' : count;
                notificationBadge.style.display = 'block';
            } else {
                notificationBadge.style.display = 'none';
            }
        }
        
        // Mark notifications as read
        async function markNotificationsAsRead(notifications) {
            try {
                const response = await fetch('mark_notifications_read.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ notifications: notifications })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    console.log('Marked', data.marked_count, 'notifications as read');
                    // Update badge to show 0 since all visible notifications are now read
                    updateNotificationBadge(0);
                } else {
                    console.error('Error marking notifications as read:', data.message);
                }
            } catch (error) {
                console.error('Error marking notifications as read:', error);
            }
        }
        
        // Load notifications on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Load notification count initially
            fetch('fetch_notifications_new.php')
                .then(response => response.text())
                .then(text => {
                    console.log('Initial load response:', text);
                    const data = JSON.parse(text);
                    if (data.success) {
                        updateNotificationBadge(data.count); // Show only unread count
                        console.log('Initial notification count (unread):', data.count);
                        console.log('Total notifications:', data.total_notifications);
                    } else {
                        console.error('Initial load error:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error loading notification count:', error);
                });
        });
    </script>
    
    <!-- AFK Detector Script -->
    <script src="afk_detector.js"></script>
</body>
</html>
