<?php
session_start();
include 'connect.php';

if(isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    if($email == 'admin@gmail.com' && $password == md5('12345678')) {
        $_SESSION['admin'] = true;
        $_SESSION['admin_email'] = $email;
        
        $hospital_sql = "SELECT hospital_id, hospital_name FROM hospitals WHERE email='$email'";
        $hospital_result = mysqli_query($conn, $hospital_sql);
        if($hospital_result && mysqli_num_rows($hospital_result) == 1) {
            $hospital = mysqli_fetch_assoc($hospital_result);
            $_SESSION['hospital_id'] = $hospital['hospital_id'];
            $_SESSION['hospital_name'] = $hospital['hospital_name'];
        }
        
        header("Location: hospital-dashboard.php");
        exit();
    }

    $sql = "SELECT donor_id, email, password, verification_status FROM donors WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    $num = mysqli_num_rows($result);
    
    if($num > 0) {
        $row = mysqli_fetch_assoc($result);
        if($row['donor_token'] !== NULL) {
        echo "<script>
            alert('Please verify your email first. Check your inbox.');
            window.location.href = 'login.php';
        </script>";
        exit();
    }
        if($row['verification_status'] == 'approved') {
            $_SESSION['donor_id'] = $row['donor_id'];
            $_SESSION['donor_email'] = $row['email'];
            header("Location: donor-dashboard.php");
            exit();
        } else {
            echo "<script>
                alert('Your account is pending approval. Please wait for admin verification.');
                window.history.back();
            </script>";
            exit();
        }
    } else {
        echo "<script>
            alert('The email or password is invalid.');
            window.history.back();
        </script>";
        exit();
    }
    if($num > 0) {
    $row = mysqli_fetch_assoc($result);
    
 
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Blood Donor Management System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <nav>
            <div class="Links">
                <a href="index.html">Home</a>
                <a href="register-donor.php">Become Donor</a>
            </div>
            <div class="Registration">
                <a href="register-donor.php">Sign Up</a>
            </div>
        </nav>

        <div class="login">
            <div class="form">
                <h1>Login</h1>
                <form method="POST">
                    <div class="group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" class="submit" name="submit">Login</button>
                </form>
                <p class="registerlink">Don't have an account? <a href="register-donor.php">Register as Donor</a></p>
                <div style="margin-top: 30px; text-align: center;">
    <p style="color: #666; margin-bottom: 10px;">Didn't receive verification email?</p>
    <form method="POST" action="resend-verification.php" style="display: flex; gap: 10px; justify-content: center;">
        <input type="email" name="email" placeholder="Enter your email" required style="padding: 8px; border: 1px solid #ddd; border-radius: 3px; width: 250px;">
        <button type="submit" name="resend" style="background: #6c757d; color: white; padding: 8px 15px; border: none; border-radius: 3px; cursor: pointer;">
            Resend
        </button>
    </form>
</div>
            </div>
        </div>
    </div>
</body>
</html>