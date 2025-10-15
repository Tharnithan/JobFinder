<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

if (!isStudent()) {
    header("Location: ../employer/dashboard.php");
    exit();
}

$conn = getDBConnection();

// Get user info
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->fetch_object();

// Get student details
$stmt = $conn->prepare("SELECT * FROM student_details WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$student = $stmt->fetch_object();

// Get NIC verification status
$stmt = $conn->prepare("SELECT verification_status FROM nic_verification WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$nic_result = $stmt->get_result();
$nic_status = $nic_result->num_rows > 0 ? $nic_result->fetch_object()->verification_status : 'not_submitted';

// Get bank verification status
$stmt = $conn->prepare("SELECT verification_status FROM bank_details WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bank_result = $stmt->get_result();
$bank_status = $bank_result->num_rows > 0 ? $bank_result->fetch_object()->verification_status : 'not_submitted';

// Get recent jobs in student's area
$area = $student->area ?? '';
$stmt = $conn->prepare("SELECT j.*, u.full_name as employer_name FROM jobs j 
                        JOIN users u ON j.employer_id = u.user_id 
                        WHERE j.status = 'active' AND j.area LIKE ? 
                        ORDER BY j.posted_at DESC LIMIT 5");
$search_area = "%$area%";
$stmt->bind_param("s", $search_area);
$stmt->execute();
$recent_jobs = $stmt->get_result();

// Get application count
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM job_applications WHERE student_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$app_count = $stmt->fetch_object()->count;

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - JobFinder</title>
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
        <h1>Welcome, <?php echo htmlspecialchars($user->full_name); ?>!</h1>
        
        <!-- Verification Status -->
        <div class="card" style="margin-top: 20px;">
            <div class="card-header">Verification Status</div>
            <?php if ($nic_status !== 'verified' || $bank_status !== 'verified'): ?>
                <div class="alert alert-warning">
                    Please complete your verification to apply for jobs and receive payments.
                </div>
            <?php else: ?>
                <div class="alert alert-success">
                    Your account is fully verified!
                </div>
            <?php endif; ?>
            
            <div style="margin-top: 15px;">
                <p>
                    <strong>NIC Verification:</strong> 
                    <span style="color: <?php echo $nic_status === 'verified' ? 'green' : ($nic_status === 'pending' ? 'orange' : 'red'); ?>">
                        <?php echo strtoupper(str_replace('_', ' ', $nic_status)); ?>
                    </span>
                    <?php if ($nic_status !== 'verified'): ?>
                        <a href="verify_nic.php" class="btn btn-primary" style="margin-left: 10px; padding: 5px 15px;">
                            <?php echo $nic_status === 'not_submitted' ? 'Submit NIC' : 'Update'; ?>
                        </a>
                    <?php endif; ?>
                </p>
                
                <p style="margin-top: 10px;">
                    <strong>Bank Verification:</strong> 
                    <span style="color: <?php echo $bank_status === 'verified' ? 'green' : ($bank_status === 'pending' ? 'orange' : 'red'); ?>">
                        <?php echo strtoupper(str_replace('_', ' ', $bank_status)); ?>
                    </span>
                    <?php if ($bank_status !== 'verified'): ?>
                        <a href="verify_bank.php" class="btn btn-primary" style="margin-left: 10px; padding: 5px 15px;">
                            <?php echo $bank_status === 'not_submitted' ? 'Submit Bank Details' : 'Update'; ?>
                        </a>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="jobs-grid" style="margin-top: 30px;">
            <div class="card">
                <h3>Applications Submitted</h3>
                <p style="font-size: 2rem; color: #667eea; font-weight: bold;"><?php echo $app_count; ?></p>
            </div>
            
            <div class="card">
                <h3>Your Area</h3>
                <p style="font-size: 1.5rem; color: #764ba2; font-weight: bold;">
                    <?php echo $area ? htmlspecialchars($area) : 'Not Set'; ?>
                </p>
                <a href="profile.php" class="btn btn-primary" style="padding: 5px 15px;">Update Profile</a>
            </div>
        </div>

        <!-- Recent Jobs in Your Area -->
        <div class="card" style="margin-top: 30px;">
            <div class="card-header">Recent Jobs in Your Area</div>
            
            <?php if ($recent_jobs->num_rows > 0): ?>
                <div class="jobs-grid">
                    <?php while ($job = $recent_jobs->fetch_object()): ?>
                        <div class="job-card">
                            <h3><?php echo htmlspecialchars($job->job_title); ?></h3>
                            <p class="area">📍 <?php echo htmlspecialchars($job->area); ?></p>
                            <p class="salary">Rs. <?php echo number_format($job->salary, 2); ?>/<?php echo $job->job_type; ?></p>
                            <p style="margin: 10px 0;">Posted by: <?php echo htmlspecialchars($job->employer_name); ?></p>
                            <a href="job_details.php?id=<?php echo $job->job_id; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p>No jobs available in your area yet. <a href="browse_jobs.php">Browse all jobs</a></p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 JobFinder. All rights reserved.</p>
    </footer>
</body>
</html>
