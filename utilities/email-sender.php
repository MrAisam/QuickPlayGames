<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../PHPMailer/src/Exception.php';
require __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer/src/SMTP.php';


define('GMAIL_USER', 'aisamshaikh2006@gmail.com');  
define('GMAIL_PASS', 'uvzs yjei zkhk mpat');     

function sendWelcomeEmail($email, $username) {
    $mail = new PHPMailer(true);
    
    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = GMAIL_USER;
        $mail->Password = GMAIL_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        // Email settings
        $mail->setFrom(GMAIL_USER, 'QuickPlay Team');
        $mail->addAddress($email, $username);
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to QuickPlay!';
        
        $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f4f6f9; }
                .header { background: linear-gradient(135deg, #106f43, #086743); color: white; padding: 30px; text-align: center; border-radius: 8px; }
                .content { background: white; padding: 30px; margin-top: 20px; border-radius: 8px; }
                .button { display: inline-block; background: #175120; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; margin-top: 20px; }
                ul { text-align: left; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🎮 Welcome to QuickPlay!</h1>
                </div>
                <div class='content'>
                    <h2>Hello $username,</h2>
                    <p>Thank you for registering! Your account has been successfully created.</p>
                    <p>You now have access to our exciting collection of games:</p>
                    <ul>
                        <li>🧠 Quiz Master - Test your knowledge</li>
                        <li>🔢 Quick Math - Sharpen your calculation skills</li>
                        <li>🃏 Memory Match - Challenge your memory</li>
                        <li>🔤 Word Guesser - Expand your vocabulary</li>
                    </ul>
                    <p style='text-align: center;'>
                        <a href='http://localhost/QuickPlayPhp/auth/login.php' class='button'>Login & Start Playing</a>
                    </p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->send();
        
        // Log success
        $logMessage = date('[Y-m-d H:i:s] ') . "✓ Welcome email sent to $email ($username)\n";
        file_put_contents(__DIR__ . '/../email_logs.txt', $logMessage, FILE_APPEND);
        
        return true;
    } catch (Exception $e) {
        // Log error
        $logMessage = date('[Y-m-d H:i:s] ') . "✗ Email failed to $email: {$mail->ErrorInfo}\n";
        file_put_contents(__DIR__ . '/../email_logs.txt', $logMessage, FILE_APPEND);
        
        return false;
    }
}

function sendFeedbackReplyEmail($email, $username, $subject, $reply) {
    $mail = new PHPMailer(true);
    
    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = GMAIL_USER;
        $mail->Password = GMAIL_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        // Email settings
        $mail->setFrom(GMAIL_USER, 'QuickPlay Team');
        $mail->addAddress($email, $username);
        $mail->isHTML(true);
        $mail->Subject = "QuickPlay: Your Feedback - $subject";
        
        $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f4f6f9; }
                .header { background: linear-gradient(135deg, #007BFF, #0056b3); color: white; padding: 30px; text-align: center; border-radius: 8px; }
                .content { background: white; padding: 30px; margin-top: 20px; border-radius: 8px; }
                .feedback-box { background: #f8f9fa; padding: 15px; border-left: 4px solid #007BFF; margin: 20px 0; border-radius: 4px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>💬 Feedback Response</h1>
                </div>
                <div class='content'>
                    <h2>Hello $username,</h2>
                    <p>Thank you for your feedback regarding: <strong>$subject</strong></p>
                    <div class='feedback-box'>
                        <strong>Admin Response:</strong><br><br>
                        " . nl2br(htmlspecialchars($reply)) . "
                    </div>
                    <p>We appreciate you taking the time to share your thoughts with us!</p>
                    <p>Best regards,<br>The QuickPlay Team</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->send();
        
        // Log success
        $logMessage = date('[Y-m-d H:i:s] ') . "✓ Feedback reply sent to $email ($username)\n";
        file_put_contents(__DIR__ . '/../email_logs.txt', $logMessage, FILE_APPEND);
        
        return true;
    } catch (Exception $e) {
        // Log error
        $logMessage = date('[Y-m-d H:i:s] ') . "✗ Email failed to $email: {$mail->ErrorInfo}\n";
        file_put_contents(__DIR__ . '/../email_logs.txt', $logMessage, FILE_APPEND);
        
        return false;
    }
}
?>