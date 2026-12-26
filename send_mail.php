<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
include 'connect.php';
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'oshmaheath@gmail.com';
    $mail->Password   = 'voua upmy ilgh sgui';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('oshmaheath@gmail.com', 'Blood Donor Management System');
    $mail->addAddress($user['email']);

    $mail->isHTML(true);
    $mail->Subject = 'PHPMailer Test';
    $mail->Body    = '<h3>Email sent successfully using PHPMailer!</h3>';
    $mail->AltBody = 'Email sent successfully using PHPMailer!';

    $mail->send();
    echo 'Mail sent successfully';
} catch (Exception $e) {
    echo "Mail failed: {$mail->ErrorInfo}";
}