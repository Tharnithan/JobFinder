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
$job_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$success = '';

// Get job details
$stmt = $conn->prepare("SELECT j.*, u.full_name as employer_name, u.email as employer_email, u.phone as employer_phone 
                        FROM jobs j 
                        JOIN users u ON j.employer_id = u.user_id 
                        WHERE j.job_id = ?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$job = $stmt->get_result()->fetch_object();

if (!$job) {
    header("Location: browse_jobs.php");
    exit();
}

// Check if already applied
$stmt = $conn->prepare("SELECT application_id FROM job_applications WHERE job_id = ? AND student_id = ?");
$stmt->bind_param("ii", $job_id, $user_id);
$stmt->execute();
$already_applied = $stmt->get_result()->num_rows > 0;

// Check verification status
$stmt = $conn->prepare("SELECT 
    (SELECT verification_status FROM nic_verification WHERE user_id = ?) as nic_status,
    (SELECT verification_status FROM bank_details WHERE user_id = ?) as bank_status");
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$verification = $stmt->get_result()->fetch_object();
$is_verified = ($verification->nic_status === 'verified' && $verification->bank_status === 'verified');

// Handle application submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$already_applied) {
    if (!$is_verified) {
        $error = "Please complete NIC and Bank verification before applying.";
    } else {
        $cover_letter = sanitizeInput($_POST['cover_letter']);
        
        $stmt = $conn->prepare("INSERT INTO job_applications (job_id, student_id, cover_letter) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $job_id, $user_id, $cover_letter);
        
        if ($stmt->execute()) {
            $success = "Application submitted successfully!";
            $already_applied = true;
        } else {
            $error = "Failed to submit application. Please try again.";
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
    <title><?php echo htmlspecialchars($job->job_title); ?> - JobFinder</title>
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
        <div class="card" style="margin-top: 20px;">
            <h1><?php echo htmlspecialchars($job->job_title); ?></h1>
            
            <div style="margin: 20px 0;">
                <p><strong>📍 Location:</strong> <?php echo htmlspecialchars($job->area); ?></p>
                <p><strong>💰 Salary:</strong> Rs. <?php echo number_format($job->salary, 2); ?>/<?php echo $job->job_type; ?></p>
                <p><strong>👤 Posted by:</strong> <?php echo htmlspecialchars($job->employer_name); ?></p>
                <p><strong>📅 Posted on:</strong> <?php echo date('M d, Y', strtotime($job->posted_at)); ?></p>
                <p><strong>Status:</strong> <span style="color: green; font-weight: bold;"><?php echo strtoupper($job->status); ?></span></p>
            </div>

            <div style="border-top: 2px solid #eee; padding-top: 20px; margin-top: 20px;">
                <h3>Job Description</h3>
                <p style="white-space: pre-line;"><?php echo htmlspecialchars($job->job_description); ?></p>
            </div>

            <?php if ($job->requirements): ?>
                <div style="border-top: 2px solid #eee; padding-top: 20px; margin-top: 20px;">
                    <h3>Requirements</h3>
                    <p style="white-space: pre-line;"><?php echo htmlspecialchars($job->requirements); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Application Form -->
        <div class="card" style="margin-top: 20px;">
            <h2>Apply for this Job</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($already_applied): ?>
                <div class="alert alert-success">
                    You have already applied for this job. Check your <a href="my_applications.php">applications</a> for status updates.
                </div>
            <?php elseif (!$is_verified): ?>
                <div class="alert alert-warning">
                    You need to complete NIC and Bank verification before applying for jobs.
                    <br><a href="verify_nic.php" class="btn btn-primary" style="margin-top: 10px; padding: 5px 15px;">Verify NIC</a>
                    <a href="verify_bank.php" class="btn btn-primary" style="margin-top: 10px; padding: 5px 15px;">Verify Bank</a>
                </div>
            <?php else: ?>
                <form method="POST" action="job_details.php?id=<?php echo $job_id; ?>">
                    <div class="form-group">
                        <label>Cover Letter (Optional)</label>
                        <textarea name="cover_letter" rows="6" 
                                  placeholder="Tell the employer why you're a good fit for this job..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit Application</button>
                </form>
            <?php endif; ?>
        </div>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="browse_jobs.php" class="btn btn-secondary">← Back to Jobs</a>
        </p>
    </div>

    <footer>
        <p>&copy; 2024 JobFinder. All rights reserved.</p>
    </footer>
</body>
</html>
