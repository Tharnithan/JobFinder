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
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_title = sanitizeInput($_POST['job_title']);
    $job_description = sanitizeInput($_POST['job_description']);
    $area = sanitizeInput($_POST['area']);
    $salary = floatval($_POST['salary']);
    $job_type = sanitizeInput($_POST['job_type']);
    $requirements = sanitizeInput($_POST['requirements']);
    
    if (empty($job_title) || empty($job_description) || empty($area) || $salary <= 0) {
        $error = "All required fields must be filled correctly.";
    } else {
        $stmt = $conn->prepare("INSERT INTO jobs (employer_id, job_title, job_description, area, salary, job_type, requirements) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssdss", $user_id, $job_title, $job_description, $area, $salary, $job_type, $requirements);
        
        if ($stmt->execute()) {
            $success = "Job posted successfully!";
        } else {
            $error = "Failed to post job. Please try again.";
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
    <title>Post Job - JobFinder</title>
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
        <div class="form-container">
            <h2 style="text-align: center; margin-bottom: 30px;">Post a New Job</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                    <br><a href="my_jobs.php">View your jobs</a>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="post_job.php">
                <div class="form-group">
                    <label>Job Title *</label>
                    <input type="text" name="job_title" required 
                           placeholder="e.g., Data Entry Clerk, Customer Service Representative">
                </div>
                
                <div class="form-group">
                    <label>Job Description *</label>
                    <textarea name="job_description" rows="6" required 
                              placeholder="Describe the job responsibilities and what the role involves..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>Area/Location *</label>
                    <input type="text" name="area" required 
                           placeholder="e.g., Colombo, Kandy, Galle">
                </div>
                
                <div class="form-group">
                    <label>Salary (Rs.) *</label>
                    <input type="number" name="salary" step="0.01" min="0" required 
                           placeholder="e.g., 500.00">
                </div>
                
                <div class="form-group">
                    <label>Payment Type *</label>
                    <select name="job_type" required>
                        <option value="hourly">Per Hour</option>
                        <option value="daily">Per Day</option>
                        <option value="weekly">Per Week</option>
                        <option value="monthly">Per Month</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Requirements</label>
                    <textarea name="requirements" rows="4" 
                              placeholder="List any specific requirements or qualifications..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Post Job</button>
                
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
