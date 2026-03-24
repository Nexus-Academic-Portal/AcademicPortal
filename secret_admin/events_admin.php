<?php
session_start();
include '../db.php';

if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); 
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Events Management - NEXUS</title>
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <link rel="stylesheet" href="designs_admin/dashboard.css">
    <link rel="stylesheet" href="designs_admin/events_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="hamburger-btn" id="hamburger-btn">
        <i class="fas fa-bars"></i>
    </div>

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="../images/olshco.jpg" alt="Logo" class="sidebar-logo">
            <h3>NEXUS <span>Admin</span></h3>
        </div>
        <ul class="nav-links">
            <li>
                <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fas fa-chart-line"></i> <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="add_student.php" class="<?= basename($_SERVER['PHP_SELF']) == 'add_student.php' ? 'active' : '' ?>">
                    <i class="fas fa-user-plus"></i> <span>Add Student</span>
                </a>
            </li>
            <li>
                <a href="view_students.php" class="<?= basename($_SERVER['PHP_SELF']) == 'view_students.php' ? 'active' : '' ?>">
                    <i class="fas fa-user-graduate"></i> <span>Students</span>
                </a>
            </li>
            <li>
                <a href="manage_students.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_students.php' ? 'active' : '' ?>">
                    <i class="fas fa-users-cog"></i> <span>Manage Students</span>
                </a>
            </li>
            <li>
                <a href="password_manager.php" class="<?= basename($_SERVER['PHP_SELF']) == 'password_manager.php' ? 'active' : '' ?><?php 
                    $pending_query = $conn->query("SELECT COUNT(*) as count FROM password_requests WHERE status = 'pending'");
                    $pending_count = $pending_query ? $pending_query->fetch_assoc()['count'] : 0;
                    echo ($pending_count > 0) ? ' password-manager-glow' : '';
                ?>">
                    <i class="fas fa-key"></i> <span>Password Manager</span>
                    <?php if($pending_count > 0): ?>
                        <span class="notification-badge"><?php echo $pending_count; ?></span>
                    <?php endif; ?>
                    </a>
            </li>
            <li>
                <a href="subject_select_student.php" class="<?= basename($_SERVER['PHP_SELF']) == 'subject_select_student.php' ? 'active' : '' ?>">
                    <i class="fas fa-book"></i> <span>Subjects</span>
                </a>
            </li>
            <li>
                <a href="grade_select_student.php" class="<?= basename($_SERVER['PHP_SELF']) == 'grade_select_student.php' ? 'active' : '' ?>">
                    <i class="fas fa-graduation-cap"></i> <span>Grades</span>
                </a>
            </li>
            <li>
                <a href="announcement.php" class="<?= basename($_SERVER['PHP_SELF']) == 'announcement.php' ? 'active' : '' ?>">
                    <i class="fas fa-bullhorn"></i> <span>Announcements</span>
                </a>
            </li>
            <li>
                <a href="events_admin.php" class="<?= basename($_SERVER['PHP_SELF']) == 'events_admin.php' ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt"></i> <span>Events</span>
                </a>
            </li>
            <li class="logout">
                <a href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <main class="main-content">
        <div class="events-container">
            <div class="events-header">
                <div>
                    <h2><i class="fas fa-calendar-alt"></i> School Events Calendar</h2>
                    <p>Manage and organize school events and activities.</p>
                </div>
                <a href="dashboard.php" class="btn-dashboard">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
            </div>
            
            <div id='calendar'></div>
        </div>
    </main>

    <!-- Event Modal -->
    <div id="eventModal" class="event-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle"><i class="fas fa-calendar-plus"></i> Add New Event</h3>
                <button class="close-btn" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="eventForm">
                <div class="selected-date" id="selectedDate"></div>
                
                <div class="form-group">
                    <label for="eventTitle">Event Title *</label>
                    <input type="text" id="eventTitle" name="title" placeholder="e.g. School Foundation Day" required>
                </div>
                
                <div class="form-group">
                    <label for="eventLocation">Location *</label>
                    <input type="text" id="eventLocation" name="location" placeholder="e.g. School Gymnasium" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="eventTime">Time *</label>
                        <input type="time" id="eventTime" name="time" required>
                    </div>
                    <div class="form-group">
                        <label for="eventDuration">Duration (hours)</label>
                        <input type="number" id="eventDuration" name="duration" placeholder="2" min="1" max="24">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="eventDescription">Description</label>
                    <textarea id="eventDescription" name="description" placeholder="Additional details about the event..."></textarea>
                </div>
                
                <input type="hidden" id="eventDate" name="date">
                <input type="hidden" id="eventId" name="id">
                
                <div class="modal-footer" id="modalFooter">
                    <button type="submit" class="btn-save" id="saveBtn">
                        <i class="fas fa-check"></i> Create Event
                    </button>
                    <button type="button" class="btn-cancel" onclick="closeModal()">
                        Cancel
                    </button>
                </div>
                
                <div class="modal-footer" id="editModalFooter" style="display: none;">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <button type="button" class="btn-cancel" onclick="closeModal()">
                        Cancel
                    </button>
                    <button type="button" class="btn-delete" id="deleteBtn">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </form>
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

        if(btn) btn.addEventListener('click', toggleSidebar);
        if(overlay) overlay.addEventListener('click', toggleSidebar);

        // Modal Functions
        let isEditMode = false;
        let currentEventId = null;
        
        function openModal(dateStr, eventData = null) {
            const modal = document.getElementById('eventModal');
            const modalTitle = document.getElementById('modalTitle');
            const selectedDateEl = document.getElementById('selectedDate');
            const eventDateInput = document.getElementById('eventDate');
            const modalFooter = document.getElementById('modalFooter');
            const editModalFooter = document.getElementById('editModalFooter');
            const saveBtn = document.getElementById('saveBtn');
            
            // Clear form first
            document.getElementById('eventForm').reset();
            
            if (eventData) {
                // Edit mode
                isEditMode = true;
                currentEventId = eventData.id;
                modalTitle.innerHTML = '<i class="fas fa-edit"></i> Edit Event';
                
                // Hide add footer, show edit footer
                modalFooter.style.display = 'none';
                editModalFooter.style.display = 'flex';
                
                // Populate form with existing data
                document.getElementById('eventTitle').value = eventData.extendedProps?.originalTitle || eventData.title || '';
                document.getElementById('eventLocation').value = eventData.extendedProps?.location || '';
                document.getElementById('eventTime').value = eventData.extendedProps?.timeValue || '';
                document.getElementById('eventDuration').value = eventData.extendedProps?.duration || '';
                document.getElementById('eventDescription').value = eventData.extendedProps?.description || '';
                document.getElementById('eventId').value = eventData.id;
                
                // Debug: Check description value
                console.log('Description from event data:', eventData.extendedProps?.description);
                console.log('Description field value:', document.getElementById('eventDescription').value);
                
                // Format date for display
                const date = new Date(eventData.start);
                const options = { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                };
                selectedDateEl.textContent = `Event Date: ${date.toLocaleDateString('en-US', options)}`;
                eventDateInput.value = eventData.start.toISOString().split('T')[0];
            } else {
                // Add mode
                isEditMode = false;
                currentEventId = null;
                modalTitle.innerHTML = '<i class="fas fa-calendar-plus"></i> Add New Event';
                
                // Show add footer, hide edit footer
                modalFooter.style.display = 'flex';
                editModalFooter.style.display = 'none';
                
                // Format date for display
                const date = new Date(dateStr);
                const options = { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                };
                selectedDateEl.textContent = `Selected Date: ${date.toLocaleDateString('en-US', options)}`;
                eventDateInput.value = dateStr;
            }
            
            modal.style.display = 'block';
            document.getElementById('eventTitle').focus();
        }
        
        function closeModal() {
            const modal = document.getElementById('eventModal');
            modal.style.display = 'none';
            document.getElementById('eventForm').reset();
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('eventModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                editable: true,
                selectable: true,
                selectMirror: true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                // Load events from DB
                events: 'events/fetch_events.php',
                
                // Handle date click - primary method
                dateClick: function(info) {
                    // Add small delay to ensure events are loaded
                    setTimeout(() => {
                        // Get all events for this date
                        const allEvents = calendar.getEvents();
                        const eventsOnDate = allEvents.filter(event => {
                            const eventDate = event.start.toISOString().split('T')[0];
                            return eventDate === info.dateStr;
                        });
                        
                        if (eventsOnDate.length > 0) {
                            // If event exists, open edit modal
                            openModal(null, eventsOnDate[0]);
                        } else {
                            // If no event, open add modal
                            openModal(info.dateStr);
                        }
                    }, 200);
                },
                
                // Disable select to avoid conflicts
                select: function(info) {
                    // Redirect to dateClick behavior
                    const clickInfo = {
                        dateStr: info.startStr
                    };
                    
                    // Get all events for this date
                    const eventsOnDate = calendar.getEvents().filter(event => {
                        const eventDate = event.start.toISOString().split('T')[0];
                        return eventDate === info.startStr;
                    });
                    
                    if (eventsOnDate.length > 0) {
                        // If event exists, open edit modal
                        openModal(null, eventsOnDate[0]);
                    } else {
                        // If no event, open add modal
                        openModal(info.startStr);
                    }
                },

                // Edit Event (Single Click Event)
                eventClick: function(info) {
                    info.jsEvent.preventDefault();
                    openModal(null, info.event);
                }
            });
            
            calendar.render();
            
            // Handle delete button
            document.getElementById('deleteBtn').addEventListener('click', function() {
                if (confirm(`Delete "${document.getElementById('eventTitle').value}"?\n\nThis action cannot be undone.`)) {
                    fetch('events/delete_event.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ id: currentEventId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            closeModal();
                            calendar.refetchEvents();
                        } else {
                            alert('Error deleting event: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting event');
                    });
                }
            });
            
            // Handle form submission
            document.getElementById('eventForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const eventData = {
                    title: formData.get('title'),
                    location: formData.get('location'),
                    time: formData.get('time'),
                    duration: formData.get('duration') || 1,
                    description: formData.get('description'),
                    date: formData.get('date')
                };
                
                if (isEditMode) {
                    eventData.id = currentEventId;
                }
                
                const endpoint = isEditMode ? 'events/update_event.php' : 'events/save_event.php';
                
                fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(eventData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        closeModal();
                        calendar.refetchEvents();
                    } else {
                        alert(`Error ${isEditMode ? 'updating' : 'creating'} event: ` + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert(`Error ${isEditMode ? 'updating' : 'creating'} event`);
                });
            });
        });
    </script>
</body>
</html>