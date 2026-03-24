<?php
session_start();
include '../db.php';

if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); 
    exit();
}

// Get all password requests
$requests_query = "SELECT pr.*, u.profile_picture FROM password_requests pr 
                   LEFT JOIN users u ON pr.student_id = u.id 
                   ORDER BY pr.created_at DESC";
$requests_result = $conn->query($requests_query);

// Count pending requests
$pending_count_query = "SELECT COUNT(*) as count FROM password_requests WHERE status = 'pending'";
$pending_count_result = $conn->query($pending_count_query);
$pending_count = $pending_count_result->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Manager - NEXUS Admin</title>
    <link rel="stylesheet" href="designs_admin/dashboard.css">
    <link rel="stylesheet" href="designs_admin/password_manager.css">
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
                <a href="password_manager.php" class="<?= basename($_SERVER['PHP_SELF']) == 'password_manager.php' ? 'active' : '' ?>">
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
        <div class="notifications-container">
            <div class="notifications-header">
                <div>
                    <h2><i class="fas fa-key"></i> Password Manager</h2>
                    <p>Review and manage student password change requests.</p>
                </div>
                <div class="header-stats">
                    <div class="stat-card pending">
                        <i class="fas fa-clock"></i>
                        <div>
                            <span class="stat-number"><?php echo $pending_count; ?></span>
                            <span class="stat-label">Pending</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="notifications-content">
                <?php if ($requests_result && $requests_result->num_rows > 0): ?>
                    <div class="requests-list">
                        <?php while($request = $requests_result->fetch_assoc()): ?>
                            <div class="request-card <?php echo $request['status']; ?>" data-request-id="<?php echo $request['id']; ?>">
                                <div class="request-header">
                                    <div class="student-info">
                                        <div class="student-avatar">
                                            <?php if (!empty($request['profile_picture']) && file_exists("../students/uploads/profiles/" . $request['profile_picture'])): ?>
                                                <img src="../students/uploads/profiles/<?php echo htmlspecialchars($request['profile_picture']); ?>" alt="Profile">
                                            <?php else: ?>
                                                <i class="fas fa-user"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="student-details">
                                            <h4><?php echo htmlspecialchars($request['username']); ?></h4>
                                            <p><?php echo htmlspecialchars($request['course'] . ' ' . $request['year'] . '-' . $request['block']); ?></p>
                                            <span class="email"><?php echo htmlspecialchars($request['email']); ?></span>
                                        </div>
                                    </div>
                                    <div class="request-status">
                                        <span class="status-badge <?php echo $request['status']; ?>">
                                            <?php 
                                            $icons = ['pending' => 'fa-clock', 'approved' => 'fa-check', 'rejected' => 'fa-times'];
                                            echo '<i class="fas ' . $icons[$request['status']] . '"></i> ' . ucfirst($request['status']);
                                            ?>
                                        </span>
                                        <span class="request-date"><?php echo date('M j, Y g:i A', strtotime($request['created_at'])); ?></span>
                                    </div>
                                </div>
                                
                                <div class="request-content">
                                    <p><strong>Password Change Request:</strong> Student is requesting to change their password.</p>
                                    <?php if (!empty($request['admin_response'])): ?>
                                        <div class="admin-response">
                                            <strong>Admin Response:</strong> <?php echo htmlspecialchars($request['admin_response']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <?php if ($request['status'] == 'pending'): ?>
                                    <div class="request-actions">
                                        <button class="btn-approve" onclick="showResponseModal(<?php echo $request['id']; ?>, 'approve', '<?php echo htmlspecialchars($request['username']); ?>')">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                        <button class="btn-reject" onclick="showResponseModal(<?php echo $request['id']; ?>, 'reject', '<?php echo htmlspecialchars($request['username']); ?>')">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="no-requests">
                        <i class="fas fa-bell-slash"></i>
                        <h3>No Password Requests</h3>
                        <p>There are currently no password change requests from students.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Response Modal -->
    <div class="modal-overlay" id="responseModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Respond to Request</h3>
                <button class="modal-close" onclick="closeResponseModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="responseForm">
                    <input type="hidden" id="requestId" name="request_id">
                    <input type="hidden" id="actionType" name="action">
                    
                    <div class="form-group">
                        <label for="adminResponse">Response Message (Optional):</label>
                        <textarea id="adminResponse" name="admin_response" rows="3" placeholder="Add a message for the student..."></textarea>
                    </div>
                    
                    <div class="modal-actions">
                        <button type="submit" class="btn-submit" id="submitBtn">
                            <i class="fas fa-check"></i> Confirm
                        </button>
                        <button type="button" class="btn-cancel" onclick="closeResponseModal()">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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

        // Modal functions
        function showResponseModal(requestId, action, username) {
            const modal = document.getElementById('responseModal');
            const title = document.getElementById('modalTitle');
            const submitBtn = document.getElementById('submitBtn');
            
            document.getElementById('requestId').value = requestId;
            document.getElementById('actionType').value = action;
            
            if (action === 'approve') {
                title.textContent = `Approve Password Change for ${username}`;
                submitBtn.innerHTML = '<i class="fas fa-check"></i> Approve Request';
                submitBtn.className = 'btn-submit approve';
            } else {
                title.textContent = `Reject Password Change for ${username}`;
                submitBtn.innerHTML = '<i class="fas fa-times"></i> Reject Request';
                submitBtn.className = 'btn-submit reject';
            }
            
            modal.style.display = 'flex';
        }

        function closeResponseModal() {
            const modal = document.getElementById('responseModal');
            modal.style.display = 'none';
            document.getElementById('responseForm').reset();
        }

        // Form submission
        document.getElementById('responseForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('process_password_request.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    closeResponseModal();
                    location.reload();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Network error. Please try again.');
            }
        });

        // Close modal when clicking outside
        document.getElementById('responseModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeResponseModal();
            }
        });
    </script>

</body>
</html>