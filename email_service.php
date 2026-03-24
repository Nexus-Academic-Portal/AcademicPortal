<?php
require_once 'config/email_config.php';
require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailService {
    
    public static function sendPasswordChangeNotification($studentEmail, $studentUsername, $status, $adminResponse = '') {
        if (!EmailConfig::ENABLE_EMAIL) {
            return ['success' => false, 'message' => 'Email service is disabled'];
        }
        
        try {
            $mail = new PHPMailer(true);
            
            // Server settings
            $mail->isSMTP();
            $mail->Host = EmailConfig::SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = EmailConfig::SMTP_USERNAME;
            $mail->Password = EmailConfig::SMTP_PASSWORD;
            $mail->SMTPSecure = EmailConfig::SMTP_SECURE;
            $mail->Port = EmailConfig::SMTP_PORT;
            
            // Recipients
            $mail->setFrom(EmailConfig::FROM_EMAIL, EmailConfig::FROM_NAME);
            $mail->addAddress($studentEmail, $studentUsername);
            
            // Content
            $mail->isHTML(true);
            
            if ($status === 'approved') {
                $mail->Subject = 'Password Change Request Approved - NEXUS Portal';
                $mail->Body = self::getApprovedEmailTemplate($studentUsername, $adminResponse);
            } else {
                $mail->Subject = 'Password Change Request Rejected - NEXUS Portal';
                $mail->Body = self::getRejectedEmailTemplate($studentUsername, $adminResponse);
            }
            
            $mail->send();
            return ['success' => true, 'message' => 'Email sent successfully'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Email error: ' . $mail->ErrorInfo];
        }
    }
    
    private static function getApprovedEmailTemplate($username, $adminResponse) {
        $response = !empty($adminResponse) ? $adminResponse : 'Your password has been updated successfully.';
        
        return "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: #10b981; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;'>
                <h1 style='margin: 0; font-size: 24px;'>NEXUS Academic Portal</h1>
                <p style='margin: 10px 0 0 0;'>Password Change Request Update</p>
            </div>
            <div style='background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px;'>
                <h2 style='color: #1e293b; margin-top: 0;'>Hello, {$username}!</h2>
                
                <div style='background: #d1fae5; color: #065f46; padding: 15px; border-radius: 6px; margin: 20px 0; border-left: 4px solid #10b981;'>
                    <strong>✅ Request Approved</strong><br>
                    Your password change request has been approved by the administrator.
                </div>
                
                <p><strong>Admin Message:</strong></p>
                <p style='background: white; padding: 15px; border-radius: 6px; border: 1px solid #e2e8f0;'>{$response}</p>
                
                <p>You can now log in to your account using your new password.</p>
                
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='http://localhost/AcademicPortal/students/pre-login.php' 
                       style='display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; 
                              text-decoration: none; border-radius: 6px; font-weight: bold;'>
                       Login to Portal
                    </a>
                </div>
                
                <p style='color: #ef4444; font-size: 14px;'><strong>Important:</strong> If you did not request this password change, please contact the administrator immediately.</p>
            </div>
            <div style='text-align: center; margin-top: 20px; color: #666; font-size: 12px;'>
                <p>This is an automated message from NEXUS Academic Portal.<br>
                Please do not reply to this email.</p>
            </div>
        </div>";
    }
    
    private static function getRejectedEmailTemplate($username, $adminResponse) {
        $response = !empty($adminResponse) ? $adminResponse : 'Your password change request has been rejected.';
        
        return "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: #ef4444; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;'>
                <h1 style='margin: 0; font-size: 24px;'>NEXUS Academic Portal</h1>
                <p style='margin: 10px 0 0 0;'>Password Change Request Update</p>
            </div>
            <div style='background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px;'>
                <h2 style='color: #1e293b; margin-top: 0;'>Hello, {$username}!</h2>
                
                <div style='background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 6px; margin: 20px 0; border-left: 4px solid #ef4444;'>
                    <strong>❌ Request Rejected</strong><br>
                    Your password change request has been rejected by the administrator.
                </div>
                
                <p><strong>Admin Message:</strong></p>
                <p style='background: white; padding: 15px; border-radius: 6px; border: 1px solid #e2e8f0;'>{$response}</p>
                
                <p>If you believe this is an error or need assistance, please contact the administrator.</p>
                
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='http://localhost/AcademicPortal/students/pre-login.php' 
                       style='display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; 
                              text-decoration: none; border-radius: 6px; font-weight: bold;'>
                       Back to Portal
                    </a>
                </div>
            </div>
            <div style='text-align: center; margin-top: 20px; color: #666; font-size: 12px;'>
                <p>This is an automated message from NEXUS Academic Portal.<br>
                Please do not reply to this email.</p>
            </div>
        </div>";
    }
}

class StudentEmailService {
    
    public static function sendWelcomeEmail($studentEmail, $username, $password, $course, $year, $block) {
        if (!EmailConfig::ENABLE_EMAIL) {
            return ['success' => false, 'message' => 'Email service is disabled'];
        }
        
        try {
            $mail = new PHPMailer(true);
            
            // Server settings
            $mail->isSMTP();
            $mail->Host = EmailConfig::SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = EmailConfig::SMTP_USERNAME;
            $mail->Password = EmailConfig::SMTP_PASSWORD;
            $mail->SMTPSecure = EmailConfig::SMTP_SECURE;
            $mail->Port = EmailConfig::SMTP_PORT;
            
            // Recipients
            $mail->setFrom(EmailConfig::FROM_EMAIL, EmailConfig::FROM_NAME);
            $mail->addAddress($studentEmail, $username);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Welcome to NEXUS Academic Portal - Your Account Details';
            $mail->Body = self::getWelcomeEmailTemplate($username, $password, $course, $year, $block);
            
            $mail->send();
            return ['success' => true, 'message' => 'Welcome email sent successfully'];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Email error: ' . $mail->ErrorInfo];
        }
    }
    
    private static function getWelcomeEmailTemplate($username, $password, $course, $year, $block) {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Welcome to NEXUS Academic Portal</title>
        </head>
        <body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f5f5f5;">
            <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff;">
                <!-- Header -->
                <div style="background: #3b82f6; color: white; padding: 30px 20px; text-align: center;">
                    <h1 style="margin: 0; font-size: 28px; font-weight: bold;">Welcome to NEXUS Academic Portal!</h1>
                    <p style="margin: 10px 0 0 0; font-size: 16px;">Your Student Account Has Been Created</p>
                </div>
                
                <!-- Content -->
                <div style="padding: 30px 20px;">
                    <h2 style="color: #1e293b; margin-top: 0; font-size: 24px;">Hello, ' . htmlspecialchars($username) . '!</h2>
                    
                    <!-- Success Notice -->
                    <div style="background: #dbeafe; color: #1e40af; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #3b82f6;">
                        <strong style="font-size: 16px;">Account Successfully Created</strong><br>
                        <span style="font-size: 14px;">Your student account has been set up by the administrator.</span>
                    </div>
                    
                    <!-- Account Details -->
                    <h3 style="color: #1e293b; margin: 30px 0 15px 0; font-size: 20px;">Your Account Details:</h3>
                    
                    <div style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; margin: 20px 0;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 16px;">
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px 0; font-weight: bold; color: #374151; width: 30%;">Username:</td>
                                <td style="padding: 12px 0; color: #1e293b; font-family: monospace; background: #ffffff; padding: 8px 12px; border-radius: 4px; border: 1px solid #d1d5db;">' . htmlspecialchars($username) . '</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px 0; font-weight: bold; color: #374151;">Password:</td>
                                <td style="padding: 12px 0; color: #1e293b; font-family: monospace; background: #ffffff; padding: 8px 12px; border-radius: 4px; border: 1px solid #d1d5db;">' . htmlspecialchars($password) . '</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px 0; font-weight: bold; color: #374151;">Course:</td>
                                <td style="padding: 12px 0; color: #1e293b; font-weight: 600;">' . htmlspecialchars($course) . '</td>
                            </tr>
                            <tr>
                                <td style="padding: 12px 0; font-weight: bold; color: #374151;">Year & Block:</td>
                                <td style="padding: 12px 0; color: #1e293b; font-weight: 600;">' . htmlspecialchars($year) . ' - ' . htmlspecialchars($block) . '</td>
                            </tr>
                        </table>
                    </div>
                    
                    <!-- Security Notice -->
                    <div style="background: #fef3c7; color: #92400e; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #f59e0b;">
                        <strong style="font-size: 16px;">Security Notice:</strong><br>
                        <span style="font-size: 14px;">Please change your password after your first login for security purposes.</span>
                    </div>
                    
                    <!-- Getting Started -->
                    <h3 style="color: #1e293b; margin: 30px 0 15px 0; font-size: 20px;">Getting Started:</h3>
                    <ol style="color: #374151; line-height: 1.8; font-size: 16px; padding-left: 20px;">
                        <li>Visit the NEXUS Academic Portal</li>
                        <li>Select your course and year/block</li>
                        <li>Login with the credentials above</li>
                        <li>Complete your profile information</li>
                        <li>Change your password in settings</li>
                    </ol>
                    
                    <!-- Login Button -->
                    <div style="text-align: center; margin: 40px 0;">
                        <a href="http://localhost/AcademicPortal/students/pre-login.php" 
                           style="display: inline-block; background: #3b82f6; color: white; padding: 15px 30px; 
                                  text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 18px;
                                  box-shadow: 0 4px 6px rgba(59, 130, 246, 0.3);">
                           Access Portal Now
                        </a>
                    </div>
                    
                    <!-- Help Section -->
                    <div style="background: #f1f5f9; padding: 20px; border-radius: 8px; margin: 30px 0;">
                        <h4 style="margin: 0 0 10px 0; color: #374151; font-size: 18px;">Need Help?</h4>
                        <p style="margin: 0; color: #6b7280; font-size: 14px; line-height: 1.5;">
                            If you have any questions or need assistance, please contact the administrator or IT support.
                        </p>
                    </div>
                </div>
                
                <!-- Footer -->
                <div style="background: #f8fafc; padding: 20px; text-align: center; border-top: 1px solid #e2e8f0;">
                    <p style="margin: 0; color: #6b7280; font-size: 12px;">
                        This is an automated message from NEXUS Academic Portal.<br>
                        Please do not reply to this email.
                    </p>
                    <p style="margin: 10px 0 0 0; color: #9ca3af; font-size: 11px;">
                        Copyright 2024 NEXUS Academic Portal. All rights reserved.
                    </p>
                </div>
            </div>
        </body>
        </html>';
    }
}
?>