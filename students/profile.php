<?php
session_start();
include '../db.php';
include 'session_manager.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user data including profile picture
$stmt = $conn->prepare("SELECT username, profile_picture FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Nexus Portal</title>
    <link rel="stylesheet" href="designs/home.css">
    <link rel="stylesheet" href="designs/profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            <li><a href="events.php"><i class="fas fa-calendar-alt"></i> <span>Events</span></a></li>
            <li class="active"><a href="profile.php"><i class="fas fa-user"></i> <span>My Profile</span></a></li>
            <li><a href="about.php"><i class="fas fa-users"></i> <span>About Us</span></a></li>
            <li><a href="../logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </nav>

    <main class="main-content">
        <header class="top-header">
            <div class="user-info">
                <span>My <strong>Profile</strong></span>
            </div>
        </header>

        <section class="content-body">
            <div class="profile-container">
                <div class="profile-header">
                    <h2><i class="fas fa-user-edit"></i> Profile Settings</h2>
                    <p>Manage your profile information and settings.</p>
                </div>

                <div class="profile-content">
                    <div class="profile-picture-section">
                        <div class="current-picture">
                            <?php if ($user_data['profile_picture'] && file_exists($user_data['profile_picture'])): ?>
                                <img src="<?php echo htmlspecialchars($user_data['profile_picture']); ?>" alt="Profile Picture" id="profileImage">
                            <?php else: ?>
                                <div class="default-avatar" id="profileImage">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="picture-controls">
                            <h3>Profile Picture</h3>
                            <p>Upload a new profile picture. Max size: 5MB</p>
                            
                            <form id="profilePictureForm" enctype="multipart/form-data">
                                <div class="file-input-wrapper">
                                    <input type="file" id="profilePictureInput" name="profile_picture" accept="image/*" style="display: none;">
                                    <button type="button" class="btn-choose-file" onclick="document.getElementById('profilePictureInput').click()">
                                        <i class="fas fa-camera"></i> Choose Photo
                                    </button>
                                </div>
                                
                                <div class="upload-controls" id="uploadControls" style="display: none;">
                                    <button type="submit" class="btn-upload">
                                        <i class="fas fa-upload"></i> Upload
                                    </button>
                                    <button type="button" class="btn-cancel" onclick="cancelUpload()">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                            
                            <div class="upload-status" id="uploadStatus"></div>
                        </div>
                    </div>

                    <div class="profile-info-section">
                        <h3>Account Information</h3>
                        
                        <div class="info-group">
                            <label><i class="fas fa-user"></i> Username</label>
                            <div class="info-value"><?php echo htmlspecialchars($user_data['username']); ?></div>
                        </div>
                        
                        <div class="info-group">
                            <label><i class="fas fa-shield-alt"></i> Account Type</label>
                            <div class="info-value">Student</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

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

        // Profile picture upload functionality
        const profilePictureInput = document.getElementById('profilePictureInput');
        const uploadControls = document.getElementById('uploadControls');
        const uploadStatus = document.getElementById('uploadStatus');
        const profileForm = document.getElementById('profilePictureForm');

        profilePictureInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                uploadControls.style.display = 'flex';
                uploadStatus.innerHTML = '<div class="status-info"><i class="fas fa-info-circle"></i> File selected: ' + this.files[0].name + '</div>';
            }
        });

        profileForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const fileInput = document.getElementById('profilePictureInput');
            if (!fileInput.files || !fileInput.files[0]) {
                uploadStatus.innerHTML = '<div class="status-error"><i class="fas fa-exclamation-triangle"></i> Please select a file first.</div>';
                return;
            }

            const formData = new FormData();
            formData.append('profile_picture', fileInput.files[0]);

            uploadStatus.innerHTML = '<div class="status-loading"><i class="fas fa-spinner fa-spin"></i> Uploading...</div>';

            try {
                const response = await fetch('upload_profile_picture.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    uploadStatus.innerHTML = '<div class="status-success"><i class="fas fa-check-circle"></i> ' + result.message + '</div>';
                    
                    // Update profile image
                    const profileImage = document.getElementById('profileImage');
                    if (profileImage.tagName === 'IMG') {
                        profileImage.src = result.profile_picture + '?t=' + new Date().getTime();
                    } else {
                        // Replace default avatar with actual image
                        profileImage.outerHTML = '<img src="' + result.profile_picture + '?t=' + new Date().getTime() + '" alt="Profile Picture" id="profileImage">';
                    }
                    
                    // Hide upload controls
                    uploadControls.style.display = 'none';
                    fileInput.value = '';
                } else {
                    uploadStatus.innerHTML = '<div class="status-error"><i class="fas fa-exclamation-triangle"></i> ' + result.message + '</div>';
                }
            } catch (error) {
                uploadStatus.innerHTML = '<div class="status-error"><i class="fas fa-exclamation-triangle"></i> Upload failed. Please try again.</div>';
            }
        });

        function cancelUpload() {
            document.getElementById('profilePictureInput').value = '';
            uploadControls.style.display = 'none';
            uploadStatus.innerHTML = '';
        }
    </script>

    <!-- AFK Detector Script -->
    <script src="afk_detector.js"></script>
</body>
</html>
