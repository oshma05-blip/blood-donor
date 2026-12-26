<?php
session_start();
include 'connect.php';

function sendVerificationEmail($conn, $donor_id, $email, $name) {
    
    $token = bin2hex(random_bytes(32));
    $expiry = date('Y-m-d H:i:s', strtotime('+24 hours'));
    
    
    $update_sql = "UPDATE donors SET donor_token = '$token', token_expiry = '$expiry' WHERE donor_id = '$donor_id'";
    mysqli_query($conn, $update_sql);
    
    
$verify_link = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . "/verify.php?token=$token&email=" . urlencode($email);    
    
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'maharjanheath@gmail.com';
        $mail->Password   = 'voua upmy ilgh sgui';
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        $mail->setFrom('maharjanheath@gmail.com', 'Blood Donor Management');
        $mail->addAddress($email, $name);
        
        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Email';
        $mail->Body    = "
        <h3>Hello $name,</h3>
        <p>Verify your email address:</p>
        <p><a href='$verify_link'>Click here to verify</a></p>
        <p>Link expires in 24 hours.</p>
        <p>If you didn't register, ignore this email.</p>
        ";
        $mail->AltBody = "Verify your email: $verify_link";
        
        $mail->send();
        return true;
  } catch (Exception $e) {
    die("Mail error: " . $mail->ErrorInfo);
}
}

if(isset($_POST['resend']) && isset($_POST['email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $sql = "SELECT donor_id, full_name, verification_status, donor_token FROM donors WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) > 0) {
        $donor = mysqli_fetch_assoc($result);
        
        if($donor['verification_status'] != 'pending') {
            $_SESSION['message'] = "Account already verified.";
        } else if($donor['donor_token'] === NULL) {
            $_SESSION['message'] = "Your email is already verified. Waiting for admin approval.";
        } else {
            if(sendVerificationEmail($conn, $donor['donor_id'], $email, $donor['full_name'])) {
                $_SESSION['success'] = "Verification email sent.";
            } else {
                $_SESSION['error'] = "Failed to send email.";
            }
        }
    } else {
        $_SESSION['error'] = "Email not found.";
    }
    
    header('Location: login.php');
    exit();
}
?>