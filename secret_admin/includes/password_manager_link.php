<?php
// Get pending password requests count
$pending_query = $conn->query("SELECT COUNT(*) as count FROM password_requests WHERE status = 'pending'");
$pending_count = $pending_query ? $pending_query->fetch_assoc()['count'] : 0;

// Generate the password manager link with glow effect
$password_manager_class = basename($_SERVER['PHP_SELF']) == 'password_manager.php' ? 'active' : '';
if ($pending_count > 0) {
    $password_manager_class .= ' password-manager-glow';
}

echo '<li>
    <a href="password_manager.php" class="' . trim($password_manager_class) . '">
        <i class="fas fa-key"></i> <span>Password Manager</span>';
        
if ($pending_count > 0) {
    echo '<span class="notification-badge">' . $pending_count . '</span>';
}

echo '</a>
</li>';
?>