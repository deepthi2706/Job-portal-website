<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user data
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Get user-specific data based on user type
$user_type = $_SESSION['user_type'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - JobPortal</title>
    <!-- Keep your existing CSS here -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Copy all your existing dashboard.html styles here */
        /* Add these additional styles for user info */
        .user-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        .user-type-badge {
            display: inline-block;
            padding: 0.3rem 1rem;
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            transition: background 0.3s;
        }
        .logout-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <!-- Add navigation bar with user info and logout -->
    <nav style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div class="logo">Job<span>Portal</span></div>
        <div style="display: flex; gap: 2rem; align-items: center;">
            <span style="color: #3498db; font-weight: 600;">
                <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($user['full_name']); ?>
            </span>
            <span style="background: #e8f4fd; color: #3498db; padding: 0.3rem 1rem; border-radius: 20px;">
                <i class="fas fa-tag"></i> <?php echo ucfirst(str_replace('_', ' ', $user['user_type'])); ?>
            </span>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <!-- User Info Section -->
        <div class="user-info">
            <h1>Welcome back, <?php echo htmlspecialchars($user['full_name']); ?>! 👋</h1>
            <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
            <?php if($user['phone']): ?>
                <p>Phone: <?php echo htmlspecialchars($user['phone']); ?></p>
            <?php endif; ?>
            <div class="user-type-badge">
                <?php echo ucfirst(str_replace('_', ' ', $user['user_type'])); ?> Account
            </div>
        </div>

        <!-- Keep all your existing dashboard.html content here -->
        <!-- Your existing HTML content goes below -->
        
        <?php if($user_type == 'employer'): ?>
            <!-- Employer-specific content -->
            <div style="margin-top: 2rem;">
                <h2>Employer Dashboard</h2>
                <!-- Add employer features here -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-top: 1rem;">
                    <div style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <i class="fas fa-plus-circle" style="font-size: 2rem; color: #3498db;"></i>
                        <h3>Post a Job</h3>
                        <a href="post_job.php" style="color: #3498db;">Create new job listing →</a>
                    </div>
                    <div style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <i class="fas fa-list" style="font-size: 2rem; color: #27ae60;"></i>
                        <h3>Manage Jobs</h3>
                        <a href="my_jobs.php" style="color: #27ae60;">View your job postings →</a>
                    </div>
                    <div style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <i class="fas fa-users" style="font-size: 2rem; color: #e67e22;"></i>
                        <h3>Applications</h3>
                        <a href="applications.php" style="color: #e67e22;">Review candidates →</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Job Seeker-specific content -->
            <div style="margin-top: 2rem;">
                <h2>Job Seeker Dashboard</h2>
                <!-- Add job seeker features here -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-top: 1rem;">
                    <div style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <i class="fas fa-search" style="font-size: 2rem; color: #3498db;"></i>
                        <h3>Browse Jobs</h3>
                        <a href="jobs.php" style="color: #3498db;">Find your dream job →</a>
                    </div>
                    <div style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <i class="fas fa-file-alt" style="font-size: 2rem; color: #27ae60;"></i>
                        <h3>My Applications</h3>
                        <a href="my_applications.php" style="color: #27ae60;">Track your applications →</a>
                    </div>
                    <div style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <i class="fas fa-bookmark" style="font-size: 2rem; color: #e67e22;"></i>
                        <h3>Saved Jobs</h3>
                        <a href="saved_jobs.php" style="color: #e67e22;">View saved jobs →</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Your existing dashboard content continues here -->
    </div>

    <!-- Keep your existing footer -->
</body>
</html>