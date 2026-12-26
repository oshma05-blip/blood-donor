<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: login.php');
    exit();
}

if(isset($_GET['id'])) {
    $donor_id = $_GET['id'];
    
    $check_sql = "SELECT * FROM donor_responses WHERE donor_id = '$donor_id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if(mysqli_num_rows($check_result) > 0) {
      
        $update_sql = "UPDATE donors SET verification_status = 'rejected' WHERE donor_id = '$donor_id'";
        if(mysqli_query($conn, $update_sql)) {
            $_SESSION['success'] = "Donor deactivated successfully!";
        } else {
            $_SESSION['error'] = "Error deactivating donor: " . mysqli_error($conn);
        }
    } else {
        $delete_sql = "DELETE FROM donors WHERE donor_id = '$donor_id'";
        if(mysqli_query($conn, $delete_sql)) {
            $_SESSION['success'] = "Donor deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting donor: " . mysqli_error($conn);
        }
    }
    
    header('Location: manage_users.php');
    exit();
} else {
    $_SESSION['error'] = "No donor ID specified!";
    header('Location: manage_users.php');
    exit();
}
?>