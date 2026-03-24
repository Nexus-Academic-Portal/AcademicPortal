<?php
include '../db.php';
session_start();

$message = "";

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND (role='admin' OR role='faculty')");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['user_id'] = $user['id'];
            
            // Redirect based on role
            if($user['role'] == 'admin') {
                header("Location: dashboard.php");
            } else if($user['role'] == 'faculty') {
                header("Location: faculty/faculty_dashboard.php");
            }
            exit();
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "Username not found or invalid role.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" type="text/css" href="designs_admin/adminlogin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="admin-badge">
            <i class="fas fa-shield-alt"></i>
            Admin Access
        </div>
        
        <h2>Admin Login</h2>
        
        <?php if($message != "") echo "<p>$message</p>"; ?>
        
        <form class="login-form" method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" id="username" placeholder="Username" required>
            </div>
            
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
            </div>
            
            <input type="submit" name="login" value="Sign In to Dashboard">
        </form>
    </div>

</body>
</html>