<?php
session_start();
include '../db.php';
include 'session_manager.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get student's password requests
$requests_query = "SELECT * FROM password_requests WHERE student_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($requests_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$requests_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Requests - NEXUS Portal</title>
    <link rel="stylesheet" href="designs/home.css">
    <link rel="stylesheet" href="designs/password_requests.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="hamburger-btn" id="hamburger-btn">
        <i class="fas fa-bars"></i>
    </div>

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="../images/olshco.jpg" alt="Logo" class="sidebar-logo">
            <h3>NEXUS <span>Portal</span></h3>
        </div>
        <ul class="nav-links">
            <li>
                <a href="home.php" class="<?= basename($_SERVER['PHP_SELF']) == 'home.php' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> <span>Home</span>
                </a>
            </li>
            <li>
                <a href="profile.php" class="<?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>">
                    <i class="fas fa-user"></i> <span>Profile</span>
                </a>
            </li>
            <li>
                <a href="password_requests.php" class="<?= basename($_SERVER['PHP_SELF']) == 'password_requests.php' ? 'active' : '' ?>">
                    <i class="fas fa-key"></i> <span>Password Requests</span>
                </a>
            </li>
            <li>
                <a href="subjects.php" class="<?= basename($_SERVER['PHP_SELF']) == 'subjects.php' ? 'active' : '' ?>">
                    <i class="fas fa-book"></i> <span>Subjects</span>
                </a>
            </li>
            <li>
                <a href="view_grades.php" class="<?= basename($_SERVER['PHP_SELF']) == 'view_grades.php' ? 'active' : '' ?>">
                    <i class="fas fa-chart-bar"></i> <span>Grades</span>
                </a>
            </li>
            <li>
                <a href="announcements.php" class="<?= basename($_SERVER['PHP_SELF']) == 'announcements.php' ? 'active' : '' ?>">
                    <i class="fas fa-bullhorn"></i> <span>Announcements</span>
                </a>
            </li>
            <li>
                <a href="events.php" class="<?= basename($_SERVER['PHP_SELF']) == 'events.php' ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt"></i> <span>Events</span>
                </a>
            </li>
            <li>
                <a href="about.php" class="<?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : '' ?>">
                    <i class="fas fa-info-circle"></i> <span>About</span>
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
        <div class="password-requests-container">
            <div class="page-header">
                <h2><i class="fas fa-key"></i> My Password Requests</h2>
                <p>Track the status of your password change requests.</p>
            </div>

            <div class="requests-content">
                <?php if ($requests_result && $requests_result->num_rows > 0): ?>
                    <div class="requests-list">
                        <?php while($request = $requests_result->fetch_assoc()): ?>
                            <div class="request-item <?php echo $request['status']; ?>">
                                <div class="request-header">
                                    <div class="request-info">
                                        <h4>Password Change Request</h4>
                                        <p class="request-date">
                                            <i class="fas fa-calendar"></i>
                                            Submitted on <?php echo date('F j, Y g:i A', strtotime($request['created_at'])); ?>
                                        </p>
                                    </div>
                                    <div class="status-badge <?php echo $request['status']; ?>">
                                        <?php 
                                        $icons = ['pending' => 'fa-clock', 'approved' => 'fa-check', 'rejected' => 'fa-times'];
                                        echo '<i class="fas ' . $icons[$request['status']] . '"></i> ' . ucfirst($request['status']);
                                        ?>
                                    </div>
                                </div>
                                
                                <div class="request-details">
                                    <div class="detail-item">
                                        <strong>Email:</strong> <?php echo htmlspecialchars($request['email']); ?>
                                    </div>
                                    <div class="detail-item">
                                        <strong>Section:</strong> <?php echo htmlspecialchars($request['course'] . ' ' . $request['year'] . '-' . $request['block']); ?>
                                    </div>
                                    
                                    <?php if (!empty($request['admin_response'])): ?>
                                        <div class="admin-response">
                                            <strong>Admin Response:</strong>
                                            <p><?php echo htmlspecialchars($request['admin_response']); ?></p>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($request['status'] != 'pending' && !empty($request['updated_at'])): ?>
                                        <div class="detail-item">
                                            <strong>Processed on:</strong> <?php echo date('F j, Y g:i A', strtotime($request['updated_at'])); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="no-requests">
                        <i class="fas fa-key"></i>
                        <h3>No Password Requests</h3>
                        <p>You haven't submitted any password change requests yet.</p>
                        <a href="pre-login.php" class="btn-request">
                            <i class="fas fa-plus"></i> Request Password Change
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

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
    </script>
</body>
</html>
