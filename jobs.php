<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$conn = getDBConnection();

// Get filter parameters
$area = isset($_GET['area']) ? sanitizeInput($_GET['area']) : '';
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';

// Build query
$query = "SELECT j.*, u.full_name as employer_name FROM jobs j 
          JOIN users u ON j.employer_id = u.user_id 
          WHERE j.status = 'active'";

if ($area) {
    $query .= " AND j.area LIKE '%$area%'";
}

if ($search) {
    $query .= " AND (j.job_title LIKE '%$search%' OR j.job_description LIKE '%$search%')";
}

$query .= " ORDER BY j.posted_at DESC";

$result = $conn->query($query);

// Get unique areas for filter
$areas_result = $conn->query("SELECT DISTINCT area FROM jobs WHERE status = 'active' ORDER BY area");

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Jobs - JobFinder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">JobFinder</a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="jobs.php">Browse Jobs</a></li>
                <?php if (isLoggedIn()): ?>
                    <?php if (isStudent()): ?>
                        <li><a href="student/dashboard.php">Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="employer/dashboard.php">Dashboard</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1>Browse Part-Time Jobs</h1>
        
        <!-- Search and Filter -->
        <div class="card" style="margin-top: 20px;">
            <form method="GET" action="jobs.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; margin: 0;">
                    <input type="text" name="search" placeholder="Search jobs..." 
                           value="<?php echo htmlspecialchars($search); ?>" 
                           style="width: 100%;">
                </div>
                
                <div class="form-group" style="flex: 1; margin: 0;">
                    <select name="area" style="width: 100%;">
                        <option value="">All Areas</option>
                        <?php while ($area_row = $areas_result->fetch_object()): ?>
                            <option value="<?php echo htmlspecialchars($area_row->area); ?>"
                                    <?php echo $area === $area_row->area ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($area_row->area); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>

        <!-- Jobs List -->
        <div class="jobs-grid" style="margin-top: 30px;">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($job = $result->fetch_object()): ?>
                    <div class="job-card">
                        <h3><?php echo htmlspecialchars($job->job_title); ?></h3>
                        <p class="area">📍 <?php echo htmlspecialchars($job->area); ?></p>
                        <p class="salary">Rs. <?php echo number_format($job->salary, 2); ?>/<?php echo $job->job_type; ?></p>
                        <p><?php echo substr(htmlspecialchars($job->job_description), 0, 150); ?>...</p>
                        <p style="margin: 10px 0; color: #666;">Posted by: <?php echo htmlspecialchars($job->employer_name); ?></p>
                        <?php if (isLoggedIn() && isStudent()): ?>
                            <a href="student/job_details.php?id=<?php echo $job->job_id; ?>" class="btn btn-primary">View & Apply</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary">Login to Apply</a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="card">
                    <p>No jobs found matching your criteria.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 JobFinder. All rights reserved.</p>
    </footer>
</body>
</html>
