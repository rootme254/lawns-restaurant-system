<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/../vendor/autoload.php';

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'simongersonuk@gmail.com';
    $mail->Password   = 'YOUR_APP_PASSWORD_HERE';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->SMTPDebug  = 2;
    $mail->setFrom('simongersonuk@gmail.com', 'The Lawns');
    $mail->addAddress('gersonmaina@gmail.com');
    $mail->Subject = 'Test Email - The Lawns';
    $mail->Body    = 'Email is working correctly!';
    $mail->send();
    echo '<h2 style="color:green;font-family:Arial">SUCCESS - Email sent! Check your inbox.</h2>';
} catch (Exception $e) {
    echo '<h2 style="color:red;font-family:Arial">FAILED: ' . $mail->ErrorInfo . '</h2>';
}
?>
