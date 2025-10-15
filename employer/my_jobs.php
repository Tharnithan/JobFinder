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

// Get all jobs posted by this employer
$stmt = $conn->prepare("SELECT * FROM jobs WHERE employer_id = ? ORDER BY posted_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$jobs = $stmt->get_result();

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Jobs - JobFinder</title>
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
        <h1>My Posted Jobs</h1>
        
        <div style="margin: 20px 0;">
            <a href="post_job.php" class="btn btn-success">Post New Job</a>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <?php if ($jobs->num_rows > 0): ?>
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
                        <?php while ($job = $jobs->fetch_object()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($job->job_title); ?></td>
                                <td><?php echo htmlspecialchars($job->area); ?></td>
                                <td>Rs. <?php echo number_format($job->salary, 2); ?>/<?php echo $job->job_type; ?></td>
                                <td>
                                    <span style="color: <?php echo $job->status === 'active' ? 'green' : 'gray'; ?>; font-weight: bold;">
                                        <?php echo strtoupper($job->status); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($job->posted_at)); ?></td>
                                <td>
                                    <a href="view_applications.php?job_id=<?php echo $job->job_id; ?>" 
                                       class="btn btn-primary" style="padding: 5px 10px;">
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
