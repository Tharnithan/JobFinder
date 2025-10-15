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

// Get employer's active jobs count
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM jobs WHERE employer_id = ? AND status = 'active'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$active_jobs = $stmt->get_result()->fetch_object()->count;

// Get total applications count
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM job_applications ja 
                        JOIN jobs j ON ja.job_id = j.job_id 
                        WHERE j.employer_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_applications = $stmt->get_result()->fetch_object()->count;

// Get recent jobs
$stmt = $conn->prepare("SELECT * FROM jobs WHERE employer_id = ? ORDER BY posted_at DESC LIMIT 5");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_jobs = $stmt->get_result();

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Dashboard - JobFinder</title>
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
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
        
        <!-- Quick Stats -->
        <div class="jobs-grid" style="margin-top: 30px;">
            <div class="card">
                <h3>Active Jobs</h3>
                <p style="font-size: 2rem; color: #667eea; font-weight: bold;"><?php echo $active_jobs; ?></p>
                <a href="my_jobs.php" class="btn btn-primary" style="padding: 5px 15px;">View All Jobs</a>
            </div>
            
            <div class="card">
                <h3>Total Applications</h3>
                <p style="font-size: 2rem; color: #764ba2; font-weight: bold;"><?php echo $total_applications; ?></p>
            </div>
            
            <div class="card">
                <h3>Quick Action</h3>
                <p style="margin: 20px 0;">Post a new job to find students</p>
                <a href="post_job.php" class="btn btn-success" style="padding: 10px 20px;">Post New Job</a>
            </div>
        </div>

        <!-- Recent Jobs -->
        <div class="card" style="margin-top: 30px;">
            <div class="card-header">Recent Jobs</div>
            
            <?php if ($recent_jobs->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Area</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th>Posted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($job = $recent_jobs->fetch_object()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($job->job_title); ?></td>
                                <td><?php echo htmlspecialchars($job->area); ?></td>
                                <td>Rs. <?php echo number_format($job->salary, 2); ?></td>
                                <td>
                                    <span style="color: <?php echo $job->status === 'active' ? 'green' : 'gray'; ?>; font-weight: bold;">
                                        <?php echo strtoupper($job->status); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($job->posted_at)); ?></td>
                                <td>
                                    <a href="view_applications.php?job_id=<?php echo $job->job_id; ?>" class="btn btn-primary" style="padding: 5px 10px;">
                                        View Applications
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>You haven't posted any jobs yet. <a href="post_job.php">Post your first job</a> to find students!</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 JobFinder. All rights reserved.</p>
    </footer>
</body>
</html>
