<?php
// job-details.php
require_once 'config.php';

$page_title = 'Job Details';

// Check if user is logged in (define this function if it doesn't exist in config.php)
if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
}

$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($job_id <= 0) {
    header("Location: jobs.php");
    exit();
}

// Get job details - using prepared statement to prevent SQL injection
$query = "SELECT j.*, 
                 u.full_name as company_name,
                 u.email as employer_email,
                 j.industry,
                 j.description as job_description,
                 j.requirements,
                 j.salary_min,
                 j.salary_max,
                 j.location,
                 j.job_type,
                 j.experience_level,
                 j.posted_date,
                 DATEDIFF(NOW(), j.posted_date) as days_ago
          FROM jobs j
          LEFT JOIN users u ON j.employer_id = u.id
          WHERE j.id = ? AND j.status = 'active'";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $job_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header("Location: jobs.php");
    exit();
}

$job = mysqli_fetch_assoc($result);

// Get similar jobs - using prepared statement
$similar_query = "SELECT j.*, u.full_name as company_name 
                 FROM jobs j
                 LEFT JOIN users u ON j.employer_id = u.id
                 WHERE j.category = ? 
                 AND j.id != ? 
                 AND j.status = 'active'
                 LIMIT 3";

$similar_stmt = mysqli_prepare($conn, $similar_query);
mysqli_stmt_bind_param($similar_stmt, "si", $job['category'], $job_id);
mysqli_stmt_execute($similar_stmt);
$similar_result = mysqli_stmt_get_result($similar_stmt);

include 'header.php';
?>

<style>
    .job-details-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 2rem;
    }

    .job-header {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
        display: flex;
        gap: 2rem;
        align-items: center;
    }

    .company-logo-large {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
        font-weight: bold;
        flex-shrink: 0;
    }

    .job-header-info {
        flex: 1;
    }

    .job-header-info h1 {
        font-size: 2rem;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .company-name {
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 1rem;
    }

    .job-meta-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin: 1.5rem 0;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        color: #555;
    }

    .meta-item i {
        width: 20px;
        color: #4a90e2;
    }

    .salary {
        font-size: 1.2rem;
        color: #28a745;
        font-weight: 600;
    }

    .job-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .btn-apply {
        background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
        color: white;
        border: none;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-apply:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(74, 144, 226, 0.4);
    }

    .btn-save {
        background: white;
        color: #4a90e2;
        border: 2px solid #4a90e2;
        padding: 1rem 2rem;
        border-radius: 50px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-save:hover {
        background: #4a90e2;
        color: white;
    }

    .job-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }

    .job-section {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.3rem;
        color: #333;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #4a90e2;
        display: inline-block;
    }

    .job-description {
        line-height: 1.8;
        color: #555;
    }

    .requirements-list {
        list-style: none;
        padding: 0;
    }

    .requirements-list li {
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #555;
    }

    .requirements-list li i {
        color: #28a745;
    }

    .company-sidebar {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        position: sticky;
        top: 100px;
    }

    .company-info-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        color: #555;
    }

    .company-info-item i {
        width: 20px;
        color: #4a90e2;
    }

    .company-website {
        display: block;
        margin-top: 1rem;
        padding: 0.8rem;
        background: #f0f7ff;
        color: #4a90e2;
        text-decoration: none;
        text-align: center;
        border-radius: 5px;
        transition: background 0.3s;
    }

    .company-website:hover {
        background: #4a90e2;
        color: white;
    }

    .similar-jobs {
        margin-top: 2rem;
    }

    .similar-job-card {
        padding: 1rem;
        border: 1px solid #eee;
        border-radius: 8px;
        margin-bottom: 1rem;
        transition: all 0.3s;
        text-decoration: none;
        display: block;
        color: inherit;
    }

    .similar-job-card:hover {
        border-color: #4a90e2;
        transform: translateX(5px);
    }

    .similar-job-card h4 {
        color: #333;
        margin-bottom: 0.3rem;
    }

    .similar-job-card p {
        color: #666;
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        .job-header {
            flex-direction: column;
            text-align: center;
        }
        
        .job-content {
            grid-template-columns: 1fr;
        }
        
        .job-actions {
            flex-direction: column;
        }
    }
</style>

<div class="job-details-container">
    <!-- Job Header -->
    <div class="job-header">
        <div class="company-logo-large">
            <?php 
            $initials = '';
            if (!empty($job['company_name'])) {
                $words = explode(' ', $job['company_name']);
                foreach ($words as $word) {
                    if (!empty($word)) {
                        $initials .= strtoupper(substr($word, 0, 1));
                    }
                }
            }
            echo !empty($initials) ? substr($initials, 0, 3) : 'JOB';
            ?>
        </div>
        <div class="job-header-info">
            <h1><?php echo htmlspecialchars($job['title'] ?? 'Job Title'); ?></h1>
            <p class="company-name">
                <i class="fas fa-building"></i> 
                <?php echo htmlspecialchars($job['company_name'] ?? 'Company Name'); ?>
                <?php if (!empty($job['industry'])): ?>
                    · <?php echo htmlspecialchars($job['industry']); ?>
                <?php endif; ?>
            </p>
            
            <div class="job-meta-grid">
                <div class="meta-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?php echo htmlspecialchars($job['location'] ?? 'Location not specified'); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-briefcase"></i>
                    <span><?php echo !empty($job['job_type']) ? str_replace('_', ' ', ucfirst($job['job_type'])) : 'Not specified'; ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-chart-line"></i>
                    <span><?php echo htmlspecialchars($job['experience_level'] ?? 'Not specified'); ?></span>
                </div>
                <div class="meta-item">
                    <i class="far fa-calendar"></i>
                    <span>
                        <?php 
                        if (isset($job['days_ago'])) {
                            if ($job['days_ago'] == 0) {
                                echo 'Posted Today';
                            } elseif ($job['days_ago'] == 1) {
                                echo 'Posted Yesterday';
                            } else {
                                echo 'Posted ' . $job['days_ago'] . ' days ago';
                            }
                        } else {
                            echo 'Recently Posted';
                        }
                        ?>
                    </span>
                </div>
            </div>
            
            <?php if (!empty($job['salary_min']) && !empty($job['salary_max'])): ?>
                <div class="salary">
                    <i class="fas fa-rupee-sign"></i> 
                    ₹<?php echo number_format($job['salary_min'] / 100000, 1); ?> LPA - 
                    ₹<?php echo number_format($job['salary_max'] / 100000, 1); ?> LPA
                </div>
            <?php endif; ?>
            
            <div class="job-actions">
                <?php if (isLoggedIn()): ?>
                    <?php if (isset($current_user['user_type']) && $current_user['user_type'] == 'job_seeker'): ?>
                        <a href="apply-job.php?id=<?php echo $job['id']; ?>" class="btn-apply">
                            <i class="fas fa-paper-plane"></i> Apply Now
                        </a>
                        <button class="btn-save" onclick="toggleSaveJob(<?php echo $job['id']; ?>)">
                            <i class="far fa-bookmark"></i> Save Job
                        </button>
                    <?php else: ?>
                        <a href="dashboard.php" class="btn-apply">
                            <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="btn-apply">
                        <i class="fas fa-sign-in-alt"></i> Login to Apply
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Job Content -->
    <div class="job-content">
        <div>
            <!-- Job Description -->
            <div class="job-section">
                <h2 class="section-title"><i class="fas fa-align-left"></i> Job Description</h2>
                <div class="job-description">
                    <?php echo !empty($job['job_description']) ? nl2br(htmlspecialchars($job['job_description'])) : 'No description provided.'; ?>
                </div>
            </div>

            <!-- Requirements -->
            <?php if (!empty($job['requirements'])): ?>
            <div class="job-section">
                <h2 class="section-title"><i class="fas fa-check-circle"></i> Requirements</h2>
                <ul class="requirements-list">
                    <?php 
                    $requirements = explode("\n", $job['requirements']);
                    foreach ($requirements as $req):
                        if (trim($req)):
                    ?>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <?php echo htmlspecialchars(trim($req)); ?>
                        </li>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>

        <div>
            <!-- Company Info Sidebar -->
            <div class="company-sidebar">
                <h3 style="margin-bottom: 1rem;">About Company</h3>
                
                <div class="company-info-item">
                    <i class="fas fa-building"></i>
                    <span><?php echo htmlspecialchars($job['company_name'] ?? 'N/A'); ?></span>
                </div>
                
                <?php if (!empty($job['industry'])): ?>
                <div class="company-info-item">
                    <i class="fas fa-industry"></i>
                    <span><?php echo htmlspecialchars($job['industry']); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($job['employer_email'])): ?>
                <div class="company-info-item">
                    <i class="fas fa-envelope"></i>
                    <span><?php echo htmlspecialchars($job['employer_email']); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Similar Jobs -->
            <?php if (isset($similar_result) && mysqli_num_rows($similar_result) > 0): ?>
                <div class="job-section similar-jobs">
                    <h3 style="margin-bottom: 1rem;">Similar Jobs</h3>
                    <?php while($similar = mysqli_fetch_assoc($similar_result)): ?>
                        <a href="job-details.php?id=<?php echo $similar['id']; ?>" class="similar-job-card">
                            <h4><?php echo htmlspecialchars($similar['title'] ?? 'Job Title'); ?></h4>
                            <p><?php echo htmlspecialchars($similar['company_name'] ?? 'Company'); ?></p>
                            <?php if (!empty($similar['salary_min']) && !empty($similar['salary_max'])): ?>
                                <p style="color: #4a90e2;">
                                    <i class="fas fa-rupee-sign"></i> 
                                    ₹<?php echo number_format($similar['salary_min'] / 100000, 1); ?>L - 
                                    ₹<?php echo number_format($similar['salary_max'] / 100000, 1); ?>L
                                </p>
                            <?php endif; ?>
                        </a>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleSaveJob(jobId) {
    fetch('ajax/toggle-save-job.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'job_id=' + jobId
    })
    .then(response => response.json())
    .then(data => {
        const button = document.querySelector('.btn-save');
        if (button) {
            const icon = button.querySelector('i');
            if (data.saved) {
                icon.className = 'fas fa-bookmark';
                button.innerHTML = '<i class="fas fa-bookmark"></i> Saved';
            } else {
                icon.className = 'far fa-bookmark';
                button.innerHTML = '<i class="far fa-bookmark"></i> Save Job';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>

<?php include 'footer.php'; ?>