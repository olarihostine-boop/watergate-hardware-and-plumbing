<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Path to PHPMailer files
require 'PHPMailer-master/PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/PHPMailer-master/src/SMTP.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = strip_tags(trim($_POST["phone"]));
    $subject = strip_tags(trim($_POST["subject"]));
    $message = trim($_POST["message"]);

    if (empty($name) || empty($phone) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9]{10}$/', $phone)) {
        echo json_encode(['status' => 'error', 'message' => 'Please provide a valid 10-digit phone number.']);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'olarihostine@gmail.com';
        $mail->Password   = 'apkr mtpj kmwm annf'; // User's App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('olarihostine@gmail.com', 'Watergate Website');
        $mail->addAddress('olarihostine@gmail.com'); // Admin email
        $mail->addReplyTo($email, $name); // Important: so you can just hit 'Reply'

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Website Contact: $subject";
        $safeMessage = nl2br(htmlspecialchars($message));
        $mail->Body    = "
            <!DOCTYPE html>
            <html>
            <body style='font-family: Arial, Helvetica, sans-serif; background-color: #f4f7f6; padding: 20px; margin: 0;'>
                <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);'>
                    <div style='background: linear-gradient(135deg, #0d47a1, #1976d2); color: #ffffff; padding: 30px; text-align: center;'>
                        <h2 style='margin: 0; font-size: 24px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px;'>New Customer Inquiry</h2>
                        <p style='margin: 10px 0 0; font-size: 16px; opacity: 0.9;'>From your <strong style='color: #ffeb3b; font-size: 18px;'>WATERGATE HARDWARE AND PLUMBING SERVICES</strong> website</p>
                    </div>
                    
                    <div style='padding: 30px;'>
                        <table style='width: 100%; border-collapse: collapse; margin-bottom: 25px;'>
                            <tr>
                                <td style='padding: 12px 0; border-bottom: 1px solid #eeeeee; font-weight: 600; color: #555; width: 35%;'>Customer Name</td>
                                <td style='padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #222;'>$name</td>
                            </tr>
                            <tr>
                                <td style='padding: 12px 0; border-bottom: 1px solid #eeeeee; font-weight: 600; color: #555;'>Email Address</td>
                                <td style='padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #1976d2;'><a href='mailto:$email' style='color: #1976d2; text-decoration: none;'>$email</a></td>
                            </tr>
                            <tr>
                                <td style='padding: 12px 0; border-bottom: 1px solid #eeeeee; font-weight: 600; color: #555;'>Phone Number</td>
                                <td style='padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #222;'><a href='tel:$phone' style='color: #1976d2; text-decoration: none;'>$phone</a></td>
                            </tr>
                            <tr>
                                <td style='padding: 12px 0; border-bottom: 1px solid #eeeeee; font-weight: 600; color: #555;'>Subject</td>
                                <td style='padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #222; font-weight: bold;'>$subject</td>
                            </tr>
                        </table>
                        
                        <h3 style='color: #0d47a1; font-size: 18px; margin-bottom: 15px; border-bottom: 2px solid #e0e0e0; padding-bottom: 8px;'>Message Content</h3>
                        <div style='background-color: #f9f9f9; padding: 20px; border-radius: 6px; border-left: 4px solid #1976d2; font-size: 15px; line-height: 1.6; color: #333;'>
                            $safeMessage
                        </div>
                        
                        <div style='text-align: center; margin-top: 35px;'>
                            <a href='mailto:$email?subject=Re: $subject' style='display: inline-block; padding: 14px 28px; background-color: #0d47a1; color: #ffffff; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 16px; box-shadow: 0 4px 6px rgba(13, 71, 161, 0.3);'>Reply to $name</a>
                        </div>
                    </div>
                    
                    <div style='background-color: #f1f5f9; padding: 20px; text-align: center; font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0;'>
                        <p style='margin: 0;'>This inquiry was generated automatically from the contact form on your website.</p>
                        <p style='margin: 6px 0 0;'>&copy; " . date('Y') . " Watergate Hardware and Plumbing Services.</p>
                    </div>
                </div>
            </body>
            </html>
        ";
        $mail->AltBody = "Name: $name\nEmail: $email\nPhone: $phone\nSubject: $subject\nMessage: $message";

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Thank you! Your message has been sent.']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
