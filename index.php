<?php
// index.php
require_once 'config.php';
$page_title = 'Home';

// Fetch featured jobs
$jobs_query = "SELECT j.*, u.full_name as company_name 
               FROM jobs j 
               JOIN users u ON j.employer_id = u.id 
               ORDER BY j.created_at DESC 
               LIMIT 6";
<?php
// index.php
require_once 'config.php';
$page_title = 'Home';

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch featured jobs
$jobs_query = "SELECT j.*, u.full_name as company_name 
               FROM jobs j 
               JOIN users u ON j.employer_id = u.id 
               ORDER BY j.created_at DESC 
               LIMIT 6";

// Execute query with error handling
$jobs_result = mysqli_query($conn, $jobs_query);

if (!$jobs_result) {
    // If the query fails, show the error
    die("Error in jobs query: " . mysqli_error($conn));
}

// Fetch categories
$categories_query = "SELECT * FROM job_categories";
$categories_result = mysqli_query($conn, $categories_query);

if (!$categories_result) {
    die("Error in categories query: " . mysqli_error($conn));
}

include 'header.php';
?>
// Fetch categories
$categories_query = "SELECT * FROM job_categories";
$categories_result = mysqli_query($conn, $categories_query);

include 'header.php';
?>

<style>
    /* Hero Section */
    .hero {
        background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        padding: 0 5%;
        margin-top: -80px;
    }

    .hero-content {
        max-width: 800px;
    }

    .hero h1 {
        font-size: 3.5rem;
        margin-bottom: 1rem;
        animation: fadeInUp 1s ease;
    }

    .hero p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        animation: fadeInUp 1s ease 0.2s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .stats {
        display: flex;
        justify-content: center;
        gap: 3rem;
        margin-bottom: 2rem;
        animation: fadeInUp 1s ease 0.3s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        display: block;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .search-box {
        background: white;
        padding: 0.5rem;
        border-radius: 50px;
        display: flex;
        gap: 0.5rem;
        animation: fadeInUp 1s ease 0.4s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .search-box input {
        flex: 1;
        padding: 1rem 1.5rem;
        border: none;
        outline: none;
        font-size: 1rem;
        border-radius: 50px;
    }

    .search-box button {
        background-color: #4a90e2;
        color: white;
        border: none;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        transition: background-color 0.3s;
    }

    .search-box button:hover {
        background-color: #357abd;
    }

    /* Featured Jobs Section */
    .featured-jobs {
        padding: 5rem 5%;
        background-color: #f8f9fa;
    }

    .section-title {
        text-align: center;
        margin-bottom: 3rem;
    }

    .section-title h2 {
        font-size: 2.5rem;
        color: #333;
        margin-bottom: 1rem;
    }

    .section-title p {
        color: #666;
        font-size: 1.1rem;
    }

    .job-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }

    .job-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .job-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    .company-logo {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        color: white;
        font-size: 1.5rem;
        font-weight: bold;
    }

    .job-title {
        font-size: 1.3rem;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .company-name {
        color: #666;
        margin-bottom: 1rem;
    }

    .job-details {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
        color: #777;
        font-size: 0.9rem;
    }

    .job-details i {
        margin-right: 5px;
        color: #4a90e2;
    }

    .job-tags {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .tag {
        background-color: #e9ecef;
        padding: 0.3rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        color: #555;
    }

    .view-all {
        text-align: center;
        margin-top: 3rem;
    }

    .btn-view-all {
        display: inline-block;
        padding: 1rem 2.5rem;
        background-color: transparent;
        color: #4a90e2;
        border: 2px solid #4a90e2;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-view-all:hover {
        background-color: #4a90e2;
        color: white;
    }

    /* Categories Section */
    .categories {
        padding: 5rem 5%;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }

    .category-card {
        text-align: center;
        padding: 2rem;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    .category-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .category-card h3 {
        color: #333;
        margin-bottom: 0.5rem;
    }

    .category-card p {
        color: #666;
        font-size: 0.9rem;
    }

    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
        padding: 5rem 5%;
        text-align: center;
        color: white;
    }

    .cta-section h2 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .cta-section p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        opacity: 0.9;
    }

    .cta-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
    }

    .btn-primary, .btn-secondary {
        padding: 1rem 2.5rem;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: transform 0.3s;
    }

    .btn-primary {
        background-color: white;
        color: #4a90e2;
    }

    .btn-secondary {
        background-color: transparent;
        color: white;
        border: 2px solid white;
    }

    .btn-primary:hover, .btn-secondary:hover {
        transform: translateY(-3px);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2.5rem;
        }

        .search-box {
            flex-direction: column;
            border-radius: 10px;
        }

        .search-box button {
            width: 100%;
        }

        .cta-buttons {
            flex-direction: column;
        }

        .stats {
            flex-direction: column;
            gap: 1rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Find Your Dream Job Today</h1>
        <p>Thousands of jobs available. Find the perfect career opportunity that matches your skills and passion.</p>
        
        <div class="stats">
            <div class="stat-item">
                <span class="stat-number">10,000+</span>
                <span class="stat-label">Jobs Available</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">5,000+</span>
                <span class="stat-label">Companies</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">15,000+</span>
                <span class="stat-label">Job Seekers</span>
            </div>
        </div>

        <form action="jobs.php" method="GET" class="search-box">
            <input type="text" name="search" placeholder="Job title, keywords, or company">
            <button type="submit">Search Jobs</button>
        </form>
    </div>
</section>

<!-- Featured Jobs -->
<section class="featured-jobs">
    <div class="section-title">
        <h2>Featured Jobs</h2>
        <p>Discover the most exciting opportunities available right now</p>
    </div>
    
    <div class="job-grid">
        <?php if (isset($jobs_result) && mysqli_num_rows($jobs_result) > 0): ?>
            <?php while($job = mysqli_fetch_assoc($jobs_result)): ?>
                <a href="job-details.php?id=<?php echo $job['id']; ?>" class="job-card">
                    <div class="company-logo">
                        <span><?php echo strtoupper(substr($job['company_name'], 0, 3)); ?></span>
                    </div>
                    <h3 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h3>
                    <p class="company-name"><?php echo htmlspecialchars($job['company_name']); ?></p>
                    <div class="job-details">
                        <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                        <span><i class="fas fa-briefcase"></i> <?php echo htmlspecialchars($job['job_type']); ?></span>
                    </div>
                    <?php if (isset($job['salary']) && $job['salary']): ?>
                        <div class="salary">
                            <i class="fas fa-rupee-sign"></i> <?php echo htmlspecialchars($job['salary']); ?>
                        </div>
                    <?php endif; ?>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; grid-column: 1/-1;">No jobs found.</p>
        <?php endif; ?>
    </div>

    <div class="view-all">
        <a href="jobs.php" class="btn-view-all">View All Jobs</a>
    </div>
</section>

<!-- Categories Section -->
<section class="categories">
    <div class="section-title">
        <h2>Popular Categories</h2>
        <p>Browse jobs by category</p>
    </div>
    
    <div class="category-grid">
        <?php if (isset($categories_result) && mysqli_num_rows($categories_result) > 0): ?>
            <?php while($category = mysqli_fetch_assoc($categories_result)): ?>
                <a href="jobs.php?category=<?php echo urlencode($category['category_name'] ?? ''); ?>" class="category-card">
                    <div class="category-icon"><?php echo $category['icon'] ?? '📋'; ?></div>
                    <h3><?php echo htmlspecialchars($category['category_name'] ?? 'Category'); ?></h3>
                    <p><?php echo number_format($category['job_count'] ?? 0); ?> jobs available</p>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; grid-column: 1/-1;">No categories found.</p>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <h2>Ready to Start Your Career Journey?</h2>
    <p>Join thousands of job seekers who found their dream jobs through JobPortal</p>
    <div class="cta-buttons">
        <?php if (!isset($current_user) || !$current_user): ?>
            <a href="register.php?type=employer" class="btn-primary">Post a Job</a>
            <a href="register.php?type=job_seeker" class="btn-secondary">Find Jobs</a>
        <?php else: ?>
            <a href="<?php echo $current_user['user_type'] == 'employer' ? 'post-job.php' : 'jobs.php'; ?>" class="btn-primary">
                <?php echo $current_user['user_type'] == 'employer' ? 'Post a Job' : 'Find Jobs'; ?>
            </a>
            <a href="dashboard.php" class="btn-secondary">Go to Dashboard</a>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>