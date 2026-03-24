<?php
session_start();
include '../db.php';
include 'session_manager.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Events - Nexus Portal</title>
    <link rel="stylesheet" href="designs/home.css">
    <link rel="stylesheet" href="designs/events.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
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
            <li><a href="home.php"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
            <li><a href="subjects.php"><i class="fas fa-book"></i> <span>Subjects</span></a></li>
            <li><a href="view_grades.php"><i class="fas fa-file-invoice"></i> <span>View Grades</span></a></li>
            <li><a href="announcements.php"><i class="fas fa-bullhorn"></i> <span>Announcements</span></a></li>
            <li class="active"><a href="events.php"><i class="fas fa-calendar-alt"></i> <span>Events</span></a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> <span>My Profile</span></a></li>
            <li><a href="about.php"><i class="fas fa-users"></i> <span>About Us</span></a></li>
            <li><a href="../logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </nav>

    <main class="main-content">
        <header class="top-header">
            <div class="user-info">
                <span>School <strong>Events Calendar</strong></span>
            </div>
        </header>

        <section class="content-body">
            <div class="events-container">
                <div class="events-header-text">
                    <h2>School Events & Activities</h2>
                    <p>Stay updated with all upcoming school events, activities, and important dates.</p>
                </div>

                <div class="calendar-wrapper">
                    <div id='calendar'></div>
                </div>
            </div>
        </section>
    </main>

    <!-- Event Details Modal -->
    <div id="eventDetailsModal" class="event-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle"><i class="fas fa-calendar-check"></i> Event Details</h3>
                <button class="close-btn" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="event-info">
                <div class="event-title" id="eventTitle"></div>
                <div class="event-meta">
                    <div class="meta-item">
                        <i class="fas fa-calendar-day"></i>
                        <span id="eventDate"></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-clock"></i>
                        <span id="eventTime"></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span id="eventLocation"></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-hourglass-half"></i>
                        <span id="eventDuration"></span>
                    </div>
                </div>
                
                <div class="event-description" id="descriptionItem" style="display: none;">
                    <h4><i class="fas fa-info-circle"></i> Description</h4>
                    <p id="eventDescription"></p>
                </div>
            </div>
        </div>
    </div>

    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script>
        const btn = document.getElementById('hamburger-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }
        btn.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                editable: false,
                selectable: false,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                // Load events from student-accessible endpoint
                events: 'fetch_events.php',
                
                // Handle date click - show event details if exists
                dateClick: function(info) {
                    // Get events for this date
                    const eventsOnDate = calendar.getEvents().filter(event => {
                        const eventDate = event.start.toISOString().split('T')[0];
                        return eventDate === info.dateStr;
                    });
                    
                    if (eventsOnDate.length > 0) {
                        showEventDetails(eventsOnDate[0]);
                    }
                },
                
                // View event details when clicking event directly
                eventClick: function(info) {
                    info.jsEvent.preventDefault();
                    showEventDetails(info.event);
                }
            });
            calendar.render();
        });
        
        // Function to show event details modal
        function showEventDetails(eventData) {
            const modal = document.getElementById('eventDetailsModal');
            
            // Populate modal with event data
            document.getElementById('eventTitle').textContent = eventData.extendedProps?.originalTitle || eventData.title || 'No Title';
            
            // Format date
            const date = new Date(eventData.start);
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            document.getElementById('eventDate').textContent = date.toLocaleDateString('en-US', options);
            
            // Set other details
            document.getElementById('eventTime').textContent = eventData.extendedProps?.time || 'No time specified';
            document.getElementById('eventLocation').textContent = eventData.extendedProps?.location || 'No location specified';
            
            const duration = eventData.extendedProps?.duration || 1;
            document.getElementById('eventDuration').textContent = duration + (duration === 1 ? ' hour' : ' hours');
            
            // Handle description
            const description = eventData.extendedProps?.description;
            const descriptionItem = document.getElementById('descriptionItem');
            if (description && description.trim() !== '' && description !== '0') {
                document.getElementById('eventDescription').textContent = description;
                descriptionItem.style.display = 'block';
            } else {
                descriptionItem.style.display = 'none';
            }
            
            // Show modal
            modal.style.display = 'block';
        }
        
        // Function to close modal
        function closeModal() {
            const modal = document.getElementById('eventDetailsModal');
            modal.style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('eventDetailsModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>

    <!-- AFK Detector Script -->
    <script src="afk_detector.js"></script>

</body>
</html>
