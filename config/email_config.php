<?php
class EmailConfig {
    // SMTP Settings
    const SMTP_HOST = 'smtp.gmail.com';
    const SMTP_PORT = 587;
    const SMTP_SECURE = 'tls';
    
    // GMAIL CREDENTIALS - UPDATED!
    const SMTP_USERNAME = 'bautistazane51@gmail.com';        // UPDATE: Put your actual Gmail here
    const SMTP_PASSWORD = 'ebyi yccd zztk ehnh';         // Your Gmail App Password
    
    // Sender Information
    const FROM_EMAIL = 'bautistazane51@gmail.com';           // UPDATE: Same as SMTP_USERNAME
    const FROM_NAME = 'NEXUS Academic Portal';
    
    // System Settings
    const ENABLE_EMAIL = true;  // Email sending is enabled
}

/*
GMAIL SETUP COMPLETE! ✅

Next steps:
1. Replace 'your-email@gmail.com' with your actual Gmail address
2. Test the email system using test_email.php
3. Try the full password request system

Your App Password: ebyi yccd zztk ehnh (already configured above)
*/
?>