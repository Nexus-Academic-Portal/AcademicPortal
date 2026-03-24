<?php
class EmailConfig {
    // SMTP Settings
    const SMTP_HOST = 'smtp.gmail.com';
    const SMTP_PORT = 587;
    const SMTP_SECURE = 'tls';
    
    // UPDATE THESE WITH YOUR GMAIL CREDENTIALS!
    const SMTP_USERNAME = 'bautistazane51@gmail.com';        // Your Gmail address
    const SMTP_PASSWORD = 'ebyi yccd zztk ehnh';   // Gmail App Password (not regular password)
    
    // Sender Information
    const FROM_EMAIL = 'bautistazane51@gmail.com';           // Same as SMTP_USERNAME
    const FROM_NAME = 'NEXUS Academic Portal';
    
    // System Settings
    const ENABLE_EMAIL = true;  // Set to false to disable email sending
}

/*
GMAIL SETUP INSTRUCTIONS:

1. Enable 2-Factor Authentication on your Gmail account
2. Generate App Password:
   - Go to Google Account settings
   - Security > 2-Step Verification > App passwords
   - Generate password for "Mail"
   - Use this password in SMTP_PASSWORD above

3. Update the email addresses above with your actual Gmail

4. Test the configuration using test_email.php
*/
?>