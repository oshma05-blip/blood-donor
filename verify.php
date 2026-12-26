<?php
session_start();
include 'connect.php';

// Check if token and email are provided
if(!isset($_GET['token']) || !isset($_GET['email'])) {
    header('Location: login.php');
    exit();
}

$token = mysqli_real_escape_string($conn, $_GET['token']);
$email = mysqli_real_escape_string($conn, $_GET['email']);

// Find donor with this token and email
$sql = "SELECT donor_id, full_name, email, verification_status, donor_token, token_expiry 
        FROM donors 
        WHERE email = '$email' AND donor_token = '$token'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0) {
    $error = "Invalid verification link or email address.";
} else {
    $donor = mysqli_fetch_assoc($result);
    
    // Check if already verified
    if($donor['verification_status'] != 'pending') {
        $message = "Your email is already verified. You can login once admin approves your account.";
    } 
    // Check if token is expired (24 hours)
    else if(strtotime($donor['token_expiry']) < time()) {
        $error = "Verification link has expired. Please register again or contact support.";
    }
    else {
        // Verify the email - mark email as verified but still pending admin approval
        $update_sql = "UPDATE donors SET 
                      donor_token = NULL,
                      token_expiry = NULL
                      WHERE donor_id = '{$donor['donor_id']}'";
        
        if(mysqli_query($conn, $update_sql)) {
            $success = "Email verified successfully! Your registration has been submitted for admin approval.";
        } else {
            $error = "Error verifying email. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <style>
        body { font-family: Arial, sans-serif; 
        margin: 0; padding: 20px; 
        background: #f4f4f4; 
    }
        .box { 
            max-width: 500px; 
            margin: 50px auto; 
            background: white; 
            padding: 30px; 
            border-radius: 5px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
        }
        .success { 
            color: #28a745; 
        }
        .error { 
            color: #dc3545; 
        }
        .info {
             color: #17a2b8; 
            }
        .btn {
             display: inline-block; 
             background: #c73030; 
             color: white; 
             padding: 10px 25px; 
             text-decoration: none; 
             border-radius: 3px; 
             margin-top: 20px; }
    </style>
</head>
<body>
    <div class="box">
        <?php if(isset($success)): ?>
            <h2 class="success">✓ Email Verified</h2>
            <p><?php echo $success; ?></p>
            <a href="login.php" class="btn">Login</a>
        
        <?php elseif(isset($message)): ?>
            <h2 class="info">ℹ Already Verified</h2>
            <p><?php echo $message; ?></p>
            <a href="login.php" class="btn">Login</a>
        
        <?php elseif(isset($error)): ?>
            <h2 class="error">✗ Verification Failed</h2>
            <p><?php echo $error; ?></p>
            <a href="register-donor.php" class="btn" style="background: #6c757d;">Register</a>
        <?php endif; ?>
    </div>
</body>
</html>