<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

if (!isEmployer()) {
    header("Location: ../student/dashboard.php");
    exit();
}

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];
$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;

// Verify that this job belongs to this employer
$stmt = $conn->prepare("SELECT * FROM jobs WHERE job_id = ? AND employer_id = ?");
$stmt->bind_param("ii", $job_id, $user_id);
$stmt->execute();
$job = $stmt->get_result()->fetch_object();

if (!$job) {
    header("Location: my_jobs.php");
    exit();
}

// Get applications for this job
$stmt = $conn->prepare("SELECT ja.*, u.full_name, u.email, u.phone, sd.university, sd.year_of_study 
                        FROM job_applications ja 
                        JOIN users u ON ja.student_id = u.user_id 
                        LEFT JOIN student_details sd ON u.user_id = sd.user_id 
                        WHERE ja.job_id = ? 
                        ORDER BY ja.applied_at DESC");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$applications = $stmt->get_result();

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications for <?php echo htmlspecialchars($job->job_title); ?> - JobFinder</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="../index.php" class="logo">JobFinder</a>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="my_jobs.php">My Jobs</a></li>
                <li><a href="post_job.php">Post Job</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1>Applications for: <?php echo htmlspecialchars($job->job_title); ?></h1>
        
        <div class="card" style="margin-top: 20px;">
            <h3>Job Details</h3>
            <p><strong>Area:</strong> <?php echo htmlspecialchars($job->area); ?></p>
            <p><strong>Salary:</strong> Rs. <?php echo number_format($job->salary, 2); ?>/<?php echo $job->job_type; ?></p>
            <p><strong>Status:</strong> <?php echo strtoupper($job->status); ?></p>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <div class="card-header">Applications Received</div>
            
            <?php if ($applications->num_rows > 0): ?>
                <?php while ($app = $applications->fetch_object()): ?>
                    <div class="card" style="margin-top: 15px; border: 1px solid #ddd;">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <h3><?php echo htmlspecialchars($app->full_name); ?></h3>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($app->email); ?></p>
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($app->phone ?? 'N/A'); ?></p>
                                <?php if ($app->university): ?>
                                    <p><strong>University:</strong> <?php echo htmlspecialchars($app->university); ?></p>
                                    <p><strong>Year:</strong> Year <?php echo $app->year_of_study; ?></p>
                                <?php endif; ?>
                                <p><strong>Applied on:</strong> <?php echo date('M d, Y H:i', strtotime($app->applied_at)); ?></p>
                            </div>
                            <div>
                                <span style="color: <?php 
                                    echo $app->status === 'accepted' ? 'green' : 
                                         ($app->status === 'rejected' ? 'red' : 'orange'); 
                                ?>; font-weight: bold;">
                                    <?php echo strtoupper($app->status); ?>
                                </span>
                            </div>
                        </div>
                        
                        <?php if ($app->cover_letter): ?>
                            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee;">
                                <strong>Cover Letter:</strong>
                                <p style="white-space: pre-line; margin-top: 5px;"><?php echo htmlspecialchars($app->cover_letter); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No applications received yet.</p>
            <?php endif; ?>
        </div>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="my_jobs.php" class="btn btn-secondary">← Back to My Jobs</a>
        </p>
    </div>

    <footer>
        <p>&copy; 2024 JobFinder. All rights reserved.</p>
    </footer>
</body>
</html>
