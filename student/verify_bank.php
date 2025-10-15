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

// Get existing bank details if any
$stmt = $conn->prepare("SELECT * FROM bank_details WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$existing_bank = $result->fetch_object();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bank_name = sanitizeInput($_POST['bank_name']);
    $account_number = sanitizeInput($_POST['account_number']);
    $account_holder_name = sanitizeInput($_POST['account_holder_name']);
    $branch_code = sanitizeInput($_POST['branch_code']);
    
    if (empty($bank_name) || empty($account_number) || empty($account_holder_name)) {
        $error = "All required fields must be filled.";
    } else {
        // Insert or update bank details
        if ($existing_bank) {
            $stmt = $conn->prepare("UPDATE bank_details SET bank_name = ?, account_number = ?, account_holder_name = ?, branch_code = ?, verification_status = 'pending' WHERE user_id = ?");
            $stmt->bind_param("ssssi", $bank_name, $account_number, $account_holder_name, $branch_code, $user_id);
        } else {
            $stmt = $conn->prepare("INSERT INTO bank_details (user_id, bank_name, account_number, account_holder_name, branch_code) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", $user_id, $bank_name, $account_number, $account_holder_name, $branch_code);
        }
        
        if ($stmt->execute()) {
            $success = "Bank details submitted successfully! It will be verified shortly.";
        } else {
            $error = "Failed to submit bank details. Please try again.";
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
    <title>Bank Verification - JobFinder</title>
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
            <h2 style="text-align: center; margin-bottom: 30px;">Bank Account Verification</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($existing_bank && $existing_bank->verification_status === 'verified'): ?>
                <div class="alert alert-success">
                    Your bank account is already verified!
                    <br><a href="dashboard.php">Back to Dashboard</a>
                </div>
            <?php elseif ($existing_bank && $existing_bank->verification_status === 'pending'): ?>
                <div class="alert alert-warning">
                    Your bank details are pending verification. You can update them below if needed.
                </div>
            <?php endif; ?>
            
            <form method="POST" action="verify_bank.php">
                <div class="form-group">
                    <label>Bank Name *</label>
                    <select name="bank_name" required>
                        <option value="">Select Bank</option>
                        <option value="Bank of Ceylon" <?php echo ($existing_bank && $existing_bank->bank_name === 'Bank of Ceylon') ? 'selected' : ''; ?>>Bank of Ceylon</option>
                        <option value="People's Bank" <?php echo ($existing_bank && $existing_bank->bank_name === "People's Bank") ? 'selected' : ''; ?>>People's Bank</option>
                        <option value="Commercial Bank" <?php echo ($existing_bank && $existing_bank->bank_name === 'Commercial Bank') ? 'selected' : ''; ?>>Commercial Bank</option>
                        <option value="Hatton National Bank" <?php echo ($existing_bank && $existing_bank->bank_name === 'Hatton National Bank') ? 'selected' : ''; ?>>Hatton National Bank</option>
                        <option value="Sampath Bank" <?php echo ($existing_bank && $existing_bank->bank_name === 'Sampath Bank') ? 'selected' : ''; ?>>Sampath Bank</option>
                        <option value="Seylan Bank" <?php echo ($existing_bank && $existing_bank->bank_name === 'Seylan Bank') ? 'selected' : ''; ?>>Seylan Bank</option>
                        <option value="DFCC Bank" <?php echo ($existing_bank && $existing_bank->bank_name === 'DFCC Bank') ? 'selected' : ''; ?>>DFCC Bank</option>
                        <option value="NDB Bank" <?php echo ($existing_bank && $existing_bank->bank_name === 'NDB Bank') ? 'selected' : ''; ?>>NDB Bank</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Account Holder Name *</label>
                    <input type="text" name="account_holder_name" 
                           value="<?php echo $existing_bank ? htmlspecialchars($existing_bank->account_holder_name) : ''; ?>" 
                           required>
                    <small>Name as it appears on your bank account</small>
                </div>
                
                <div class="form-group">
                    <label>Account Number *</label>
                    <input type="text" name="account_number" 
                           value="<?php echo $existing_bank ? htmlspecialchars($existing_bank->account_number) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label>Branch Code</label>
                    <input type="text" name="branch_code" 
                           value="<?php echo $existing_bank ? htmlspecialchars($existing_bank->branch_code) : ''; ?>">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Bank Details</button>
                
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
