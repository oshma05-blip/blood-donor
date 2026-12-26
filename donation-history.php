<?php
session_start();
include 'connect.php';

// Check if donor is logged in
if(!isset($_SESSION['donor_id']) || !isset($_SESSION['donor_email'])) {
    header('Location: login.php');
    exit();
}

$donor_id = $_SESSION['donor_id'];

// Get donor info
$donor_sql = "SELECT full_name, blood_type FROM donors WHERE donor_id='$donor_id'";
$donor_result = mysqli_query($conn, $donor_sql);
$donor = mysqli_fetch_assoc($donor_result);
$name = $donor['full_name'];
$blood_type = $donor['blood_type'];

// Get donation history
$history_sql = "SELECT d.*, 
                br.blood_type as requested_blood_type,
                br.units as requested_units,
                h.hospital_name
                FROM donations d
                LEFT JOIN blood_requests br ON d.request_id = br.request_id
                LEFT JOIN hospitals h ON br.hospital_id = h.hospital_id
                WHERE d.donor_id = '$donor_id' 
                ORDER BY d.donation_date DESC";
$history_result = mysqli_query($conn, $history_sql);
$donation_history = [];
if($history_result) {
    $donation_history = mysqli_fetch_all($history_result, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Donation History</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .page-wrapper {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .theader {
            background: #c73030;
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        .tbody {
            background: white;
        }
        
        .tbody td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        
        .tbody tr:hover {
            background: #f9f9f9;
        }
        
        .trow {
            border-bottom: 1px solid #eee;
        }
        
        .tcell {
            padding: 12px;
        }
        
        .blood-badge {
            background: #c73030;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        
        .status-completed {
            color: #28a745;
            font-weight: bold;
        }
        
        .status-scheduled {
            color: #ffc107;
            font-weight: bold;
        }
        
        .status-cancelled {
            color: #dc3545;
            font-weight: bold;
        }
        
        .no-history {
            text-align: center;
            padding: 40px;
            background: #f8f9fa;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .back-link {
            color: #c73030;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .page-title {
            color: #c73030;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <nav>
        <div class="brand">BloodConnect Hospital</div>
        <div class="links">
            <a href="donor-dashboard.php">Dashboard</a>
            <a href="donation-history.php" class="active">My Donations</a>
        </div>
        <div class="uinfo">
            <span>Welcome, <?php echo htmlspecialchars($name); ?></span>
            <a href="logout.php"><button class="logout">Logout</button></a>
        </div>
    </nav>
    
    <div class="dashboard">
        <div class="page-wrapper">
            <h1 class="page-title">My Donation History</h1>
            <p>Blood Type: <strong><?php echo $blood_type; ?></strong></p>
            
            <?php if(empty($donation_history)): ?>
                <div class="no-history">
                    <h3>No Donations Yet</h3>
                    <p>You haven't made any donations through our system.</p>
                    <p>Once you complete donations, they will appear here.</p>
                </div>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <thead>
                        <tr>
                            <th class="theader">Date</th>
                            <th class="theader">Hospital</th>
                            <th class="theader">Blood Type</th>
                            <th class="theader">Units</th>
                            <th class="theader">Status</th>
                            <th class="theader">Details</th>
                        </tr>
                    </thead>
                    <tbody class="tbody">
                        <?php foreach($donation_history as $donation): ?>
                        <tr class="trow">
                            <td class="tcell">
                                <?php echo date('M j, Y', strtotime($donation['donation_date'])); ?>
                            </td>
                            <td class="tcell">
                                <?php echo htmlspecialchars($donation['hospital_name'] ?? 'BloodConnect Hospital'); ?>
                            </td>
                            <td class="tcell">
                                <span class="blood-badge"><?php echo htmlspecialchars($donation['blood_type']); ?></span>
                            </td>
                            <td class="tcell">
                                <?php echo $donation['units_donated']; ?>
                            </td>
                            <td class="tcell">
                                <span class="status-<?php echo $donation['donation_status']; ?>">
                                    <?php echo ucfirst($donation['donation_status']); ?>
                                </span>
                            </td>
                            <td class="tcell">
                                <?php if(!empty($donation['request_id'])): ?>
                                    Request #<?php echo $donation['request_id']; ?>
                                <?php else: ?>
                                    <small>Standalone</small>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            
            <a href="donor-dashboard.php" class="back-link">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>