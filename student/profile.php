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

// Get student details
$stmt = $conn->prepare("SELECT sd.*, u.full_name, u.email, u.phone FROM student_details sd 
                        JOIN users u ON sd.user_id = u.user_id 
                        WHERE sd.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_object();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitizeInput($_POST['full_name']);
    $phone = sanitizeInput($_POST['phone']);
    $university = sanitizeInput($_POST['university']);
    $student_id_number = sanitizeInput($_POST['student_id_number']);
    $year_of_study = intval($_POST['year_of_study']);
    $area = sanitizeInput($_POST['area']);
    
    // Update user info
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ? WHERE user_id = ?");
    $stmt->bind_param("ssi", $full_name, $phone, $user_id);
    $stmt->execute();
    
    // Update student details
    $stmt = $conn->prepare("UPDATE student_details SET university = ?, student_id_number = ?, year_of_study = ?, area = ? WHERE user_id = ?");
    $stmt->bind_param("ssisi", $university, $student_id_number, $year_of_study, $area, $user_id);
    
    if ($stmt->execute()) {
        $success = "Profile updated successfully!";
        // Refresh student data
        $stmt = $conn->prepare("SELECT sd.*, u.full_name, u.email, u.phone FROM student_details sd 
                                JOIN users u ON sd.user_id = u.user_id 
                                WHERE sd.user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_object();
    } else {
        $error = "Failed to update profile. Please try again.";
    }
}

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - JobFinder</title>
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
            <h2 style="text-align: center; margin-bottom: 30px;">Update Profile</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="profile.php">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($student->full_name); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" value="<?php echo htmlspecialchars($student->email); ?>" disabled>
                    <small>Email cannot be changed</small>
                </div>
                
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($student->phone ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>University</label>
                    <input type="text" name="university" value="<?php echo htmlspecialchars($student->university ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Student ID Number</label>
                    <input type="text" name="student_id_number" value="<?php echo htmlspecialchars($student->student_id_number ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Year of Study</label>
                    <select name="year_of_study">
                        <option value="1" <?php echo $student->year_of_study == 1 ? 'selected' : ''; ?>>Year 1</option>
                        <option value="2" <?php echo $student->year_of_study == 2 ? 'selected' : ''; ?>>Year 2</option>
                        <option value="3" <?php echo $student->year_of_study == 3 ? 'selected' : ''; ?>>Year 3</option>
                        <option value="4" <?php echo $student->year_of_study == 4 ? 'selected' : ''; ?>>Year 4</option>
                        <option value="5" <?php echo $student->year_of_study == 5 ? 'selected' : ''; ?>>Year 5+</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Your Area/Location</label>
                    <input type="text" name="area" value="<?php echo htmlspecialchars($student->area ?? ''); ?>" 
                           placeholder="e.g., Colombo, Kandy, Galle">
                    <small>This helps us show you jobs in your area</small>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Profile</button>
                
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
