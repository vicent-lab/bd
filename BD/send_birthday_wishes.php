<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


header('Content-Type: application/json; charset=utf-8');


function sendJsonResponse($success, $message) {
    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);
    exit;
}


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; 


$senderName = $_POST['senderName'] ?? '';
$senderEmail = $_POST['senderEmail'] ?? '';
$birthdayMessage = $_POST['birthdayMessage'] ?? '';


if (empty($senderName) || empty($senderEmail) || empty($birthdayMessage)) {
    sendJsonResponse(false, 'All fields are required.');
}

if (!filter_var($senderEmail, FILTER_VALIDATE_EMAIL)) {
    sendJsonResponse(false, 'Please enter a valid email address.');
}

try {
    // Email configuration
    $to = "mabikkekomp@gmail.com";
    $subject = "Birthday Wishes to you from " . $senderName;

    // Email content
    $htmlMessage = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; color: white; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 10px 10px; }
            .message-box { background: white; padding: 15px; border-left: 4px solid #667eea; margin: 15px 0; font-style: italic; }
            .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🎉 Happy Birthday Rheinah! 🎂</h1>
            </div>
            <div class='content'>
                <p>You've received birthday wishes from <strong>{$senderName}</strong></p>
                <div class='message-box'>
                    <p>{$birthdayMessage}</p>
                </div>
                <p>Wishing you a fantastic birthday celebration! 🥳</p>
            </div>
            <div class='footer'>
                <p>This message was sent from your birthday celebration website.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    $plainMessage = "Happy Birthday Rheinah!\n\n";
    $plainMessage .= "You've received birthday wishes from {$senderName} ({$senderEmail}):\n\n";
    $plainMessage .= "\"{$birthdayMessage}\"\n\n";
    $plainMessage .= "Wishing you a fantastic birthday!\n\n";
    $plainMessage .= "This message was sent from your birthday celebration website.";

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'mabikkekomp@ggmail.com'; 
    $mail->Password   = 'itvi abuy yvvo vfgy';   
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('mabikkekomp@gamil.com', 'Birthday Website');
    $mail->addAddress($to, 'Rheinah');
    $mail->addReplyTo($senderEmail, $senderName);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $htmlMessage;
    $mail->AltBody = $plainMessage;

    $mail->send();
    sendJsonResponse(true, 'Your birthday wishes have been sent to Rheinah! Thank you for celebrating with her!');
    
} catch (Exception $e) {
    sendJsonResponse(false, 'Mailer Error: ' . $e->getMessage());
}
?>