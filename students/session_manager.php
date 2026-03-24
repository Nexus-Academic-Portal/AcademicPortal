<?php
// Session Manager for AFK Timeout
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Tukuyin kung anong page ang kasalukuyang binubuksan
$current_page = basename($_SERVER['PHP_SELF']);
$public_pages = ['pre-login.php', 'login.php', 'forgot_password.php'];

// KUNG ang page ay nasa labas (Public), huwag nang ituloy ang session timeout logic
if (in_array($current_page, $public_pages)) {
    return; // Stop execution para sa public pages
}

// --- SYSTEM ONLY LOGIC START ---
$timeout_duration = 60; // 1 minute (mas matagal sa JS para hindi mag-conflict)

if (isset($_SESSION['last_activity'])) {
    $time_since_last_activity = time() - $_SESSION['last_activity'];
    
    if ($time_since_last_activity > $timeout_duration) {
        session_unset();
        session_destroy();
        
        // Redirect pabalik sa login na may timeout flag
        header("Location: login.php?course=" . urlencode($_SESSION['course'] ?? '') . 
               "&year=" . urlencode($_SESSION['year'] ?? '') . 
               "&block=" . urlencode($_SESSION['block'] ?? '') . 
               "&timeout=1");
        exit();
    }
}

// I-update lang ang timestamp kung nasa LOOB ng system
$_SESSION['last_activity'] = time();
?>