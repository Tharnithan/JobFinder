<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

if (!isStudent()) {
    header("Location: ../employer/dashboard.php");
    exit();
}

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get existing NIC verification if any
$stmt = $conn->prepare("SELECT * FROM nic_verification WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$existing_nic = $result->fetch_object();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nic_number = sanitizeInput($_POST['nic_number']);
    
    if (!validateNIC($nic_number)) {
        $error = "Invalid NIC number format. Please enter a valid Sri Lankan NIC number.";
    } else {
        $upload_dir = '../uploads/nic/';
        
        // Upload NIC front image
        $front_result = uploadFile($_FILES['nic_front'], ['jpg', 'jpeg', 'png', 'pdf'], $upload_dir);
        if (!$front_result['success']) {
            $error = "NIC Front: " . $front_result['message'];
        } else {
            // Upload NIC back image
            $back_result = uploadFile($_FILES['nic_back'], ['jpg', 'jpeg', 'png', 'pdf'], $upload_dir);
            if (!$back_result['success']) {
                $error = "NIC Back: " . $back_result['message'];
            } else {
                $front_image = $front_result['filename'];
                $back_image = $back_result['filename'];
                
                // Insert or update NIC verification
                if ($existing_nic) {
                    $stmt = $conn->prepare("UPDATE nic_verification SET nic_number = ?, nic_front_image = ?, nic_back_image = ?, verification_status = 'pending' WHERE user_id = ?");
                    $stmt->bind_param("sssi", $nic_number, $front_image, $back_image, $user_id);
                } else {
                    $stmt = $conn->prepare("INSERT INTO nic_verification (user_id, nic_number, nic_front_image, nic_back_image) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("isss", $user_id, $nic_number, $front_image, $back_image);
                }
                
                if ($stmt->execute()) {
                    $success = "NIC verification submitted successfully! It will be reviewed shortly.";
                } else {
                    $error = "Failed to submit NIC verification. Please try again.";
                }
            }
        }
    }
}

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NIC Verification - JobFinder</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="../index.php" class="logo">JobFinder</a>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="browse_jobs.php">Browse Jobs</a></li>
                <li><a href="my_applications.php">My Applications</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="form-container">
            <h2 style="text-align: center; margin-bottom: 30px;">NIC Verification</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($existing_nic && $existing_nic->verification_status === 'verified'): ?>
                <div class="alert alert-success">
                    Your NIC is already verified!
                    <br><a href="dashboard.php">Back to Dashboard</a>
                </div>
            <?php elseif ($existing_nic && $existing_nic->verification_status === 'pending'): ?>
                <div class="alert alert-warning">
                    Your NIC verification is pending review. You can update it below if needed.
                </div>
            <?php endif; ?>
            
            <form method="POST" action="verify_nic.php" enctype="multipart/form-data">
                <div class="form-group">
                    <label>NIC Number *</label>
                    <input type="text" name="nic_number" 
                           value="<?php echo $existing_nic ? htmlspecialchars($existing_nic->nic_number) : ''; ?>" 
                           placeholder="e.g., 123456789V or 199912345678"
                           required>
                    <small>Old format: 9 digits + V/X, New format: 12 digits</small>
                </div>
                
                <div class="form-group">
                    <label>NIC Front Image *</label>
                    <input type="file" name="nic_front" accept="image/*,application/pdf" required>
                    <small>Upload clear image of NIC front side (JPG, PNG, or PDF, max 5MB)</small>
                </div>
                
                <div class="form-group">
                    <label>NIC Back Image *</label>
                    <input type="file" name="nic_back" accept="image/*,application/pdf" required>
                    <small>Upload clear image of NIC back side (JPG, PNG, or PDF, max 5MB)</small>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Submit NIC Verification</button>
                
                <p style="text-align: center; margin-top: 20px;">
                    <a href="dashboard.php">Back to Dashboard</a>
                </p>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 JobFinder. All rights reserved.</p>
    </footer>
</body>
</html>
