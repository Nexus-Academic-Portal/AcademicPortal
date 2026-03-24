<?php
include '../db.php';
include 'session_manager.php';

$course = $_GET['course'] ?? '';
$year = $_GET['year'] ?? '';
$block = $_GET['block'] ?? '';

if(empty($course) || empty($year) || empty($block)) {
    header("Location: pre-login.php");
    exit();
}

$message = "";
$messageType = "";

if(isset($_POST['submit_request'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if($new_password !== $confirm_password) {
        $message = "Passwords do not match!";
        $messageType = "error";
    } else if(strlen($new_password) < 6) {
        $message = "Password must be at least 6 characters long!";
        $messageType = "error";
    } else {
        // Check if student exists in the selected section
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? AND course=? AND year=? AND block=? AND role='student'");
        $stmt->bind_param("ssss", $username, $course, $year, $block);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0) {
            $student = $result->fetch_assoc();
            $student_id = $student['id'];
            
            // Insert password change request
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $request_stmt = $conn->prepare("INSERT INTO password_requests (student_id, username, email, new_password, course, year, block, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
            $request_stmt->bind_param("issssss", $student_id, $username, $email, $hashed_password, $course, $year, $block);
            
            if($request_stmt->execute()) {
                $message = "Password change request submitted successfully! Please wait for admin approval.";
                $messageType = "success";
            } else {
                $message = "Error submitting request. Please try again.";
                $messageType = "error";
            }
        } else {
            $message = "Username not found in this section.";
            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - NEXUS Portal</title>
    <link rel="stylesheet" href="designs/studentlogin.css">
    <link rel="stylesheet" href="designs/forgot_password.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <ul class="bubbles">
        <li class="bubble" style="left: 25%; width: 80px; height: 80px;"></li>
        <li class="bubble" style="left: 10%; width: 20px; height: 20px; animation-delay: 2s;"></li>
        <li class="bubble" style="left: 70%; width: 20px; height: 20px; animation-delay: 4s;"></li>
        <li class="bubble" style="left: 40%; width: 60px; height: 60px; animation-delay: 0s;"></li>
        <li class="bubble" style="left: 65%; width: 20px; height: 20px; animation-delay: 7s;"></li>
        <li class="bubble" style="left: 35%; width: 150px; height: 150px; animation-delay: 7s;"></li>
        <li class="bubble" style="left: 50%; width: 25px; height: 25px; animation-delay: 15s;"></li>
        <li class="bubble" style="left: 20%; width: 15px; height: 15px; animation-delay: 2s;"></li>
        <li class="bubble" style="left: 85%; width: 150px; height: 150px; animation-delay: 11s;"></li>
        <li class="bubble" style="left: 60%; width: 20px; height: 20px; animation-delay: 9s;"></li>
        <li class="bubble" style="left: 75%; width: 40px; height: 40px; animation-delay: 5s;"></li>
        <li class="bubble" style="left: 90%; width: 15px; height: 15px; animation-delay: 6s;"></li>
        <li class="bubble" style="left: 80%; width: 80px; height: 80px; animation-delay: 8s;"></li>
        <li class="bubble" style="left: 95%; width: 20px; height: 20px; animation-delay: 14s;"></li>
        <li class="bubble" style="left: 5%; width: 20px; height: 20px; animation-delay: 3s;"></li>
        <li class="bubble" style="left: 30%; width: 15px; height: 15px; animation-delay: 12s;"></li>
        <li class="bubble" style="left: 55%; width: 40px; height: 40px; animation-delay: 10s;"></li>
        <li class="bubble" style="left: 75%; width: 20px; height: 20px; animation-delay: 13s;"></li>
        <li class="bubble" style="left: 90%; width: 25px; height: 25px; animation-delay: 16s;"></li>
        <li class="bubble" style="left: 10%; width: 60px; height: 60px; animation-delay: 5s;"></li>
    </ul>

    <div class="main-container">
        <div class="left-side">
            <div class="side-content">
                <h1 class="portal-title-left">NEXUS <span>Academic Portal</span></h1>
                <img src="../images/olshco.jpg" class="side-logo" alt="Logo">
            </div>
        </div>

        <div class="right-side">
            <div class="form-wrapper">
                <div class="login-box forgot-password-box">
                    <h2><i class="fas fa-key"></i> Password Reset Request</h2>
                    <p class="sub-text">Request password change for <strong><?php echo htmlspecialchars("$course $year-$block"); ?></strong></p>
                    
                    <?php if($message != ""): ?>
                        <div class="message-box <?php echo $messageType; ?>">
                            <i class="fas <?php echo $messageType == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i> 
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" id="passwordRequestForm">
                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" name="username" placeholder="Your Username" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" placeholder="Your Email Address" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="new_password" id="newPassword" placeholder="New Password (min. 6 characters)" required minlength="6">
                                <button type="button" class="toggle-password" onclick="togglePassword('newPassword')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="input-group">
                            <div class="input-wrapper">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="confirm_password" id="confirmPassword" placeholder="Confirm New Password" required minlength="6">
                                <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="submit_request" class="login-btn">
                            <i class="fas fa-paper-plane"></i> Submit Request
                        </button>
                    </form>
                    
                    <div class="footer-links">
                        <a href="login.php?course=<?php echo urlencode($course); ?>&year=<?php echo urlencode($year); ?>&block=<?php echo urlencode($block); ?>">
                            <i class="fas fa-arrow-left"></i> Back to Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const button = input.parentElement.querySelector('.toggle-password');
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        // Form validation
        document.getElementById('passwordRequestForm').addEventListener('submit', function(e) {
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (newPassword.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long!');
                return false;
            }
        });
    </script>

    <!-- AFK Detector Script -->
    <script src="afk_detector.js"></script>

</body>
</html>
