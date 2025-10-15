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

// Get job applications
$stmt = $conn->prepare("SELECT ja.*, j.job_title, j.area, j.salary, j.job_type, u.full_name as employer_name 
                        FROM job_applications ja 
                        JOIN jobs j ON ja.job_id = j.job_id 
                        JOIN users u ON j.employer_id = u.user_id 
                        WHERE ja.student_id = ? 
                        ORDER BY ja.applied_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$applications = $stmt->get_result();

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - JobFinder</title>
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
        <h1>My Applications</h1>
        
        <div class="card" style="margin-top: 20px;">
            <?php if ($applications->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Employer</th>
                            <th>Area</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th>Applied On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($app = $applications->fetch_object()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($app->job_title); ?></td>
                                <td><?php echo htmlspecialchars($app->employer_name); ?></td>
                                <td><?php echo htmlspecialchars($app->area); ?></td>
                                <td>Rs. <?php echo number_format($app->salary, 2); ?>/<?php echo $app->job_type; ?></td>
                                <td>
                                    <span style="color: <?php 
                                        echo $app->status === 'accepted' ? 'green' : 
                                             ($app->status === 'rejected' ? 'red' : 'orange'); 
                                    ?>; font-weight: bold;">
                                        <?php echo strtoupper($app->status); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($app->applied_at)); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>You haven't applied to any jobs yet. <a href="browse_jobs.php">Browse jobs</a> to get started!</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 JobFinder. All rights reserved.</p>
    </footer>
</body>
</html>
