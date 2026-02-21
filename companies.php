<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Companies - JobPortal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f7fc;
        }

        nav {
            background-color: white;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            text-decoration: none;
        }

        .logo span {
            color: #3498db;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #34495e;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover, .nav-links a.active {
            color: #3498db;
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .login-btn, .register-btn, .dashboard-btn, .logout-btn {
            padding: 8px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .login-btn {
            background-color: transparent;
            border: 2px solid #3498db;
            color: #3498db;
        }

        .login-btn:hover {
            background-color: #3498db;
            color: white;
        }

        .register-btn {
            background-color: #3498db;
            color: white;
            border: 2px solid #3498db;
        }

        .register-btn:hover {
            background-color: #2980b9;
        }

        .dashboard-btn {
            background-color: #27ae60;
            color: white;
            border: 2px solid #27ae60;
        }

        .dashboard-btn:hover {
            background-color: #229954;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            border: 2px solid #e74c3c;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        .user-name {
            color: #3498db;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .user-name i {
            font-size: 1.2rem;
        }

        .companies-container {
            margin-top: 80px;
            padding: 40px 5%;
        }

        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .page-header h1 {
            font-size: 42px;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .page-header p {
            font-size: 18px;
            color: #7f8c8d;
        }

        .search-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 40px;
        }

        .company-search {
            display: flex;
            gap: 15px;
            max-width: 600px;
            margin: 0 auto;
        }

        .company-search input {
            flex: 1;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 16px;
        }

        .company-search input:focus {
            outline: none;
            border-color: #3498db;
        }

        .company-search button {
            padding: 15px 30px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .company-search button:hover {
            background-color: #2980b9;
        }

        .featured-companies {
            margin-bottom: 50px;
        }

        .section-title {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title span {
            font-size: 16px;
            color: #7f8c8d;
            font-weight: normal;
        }

        .companies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .company-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .company-card:hover {
            transform: translateY(-5px);
        }

        .company-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100px;
            position: relative;
        }

        .company-logo-large {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 10px;
            position: absolute;
            bottom: -40px;
            left: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .company-info {
            padding: 50px 20px 20px;
        }

        .company-info h3 {
            font-size: 20px;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .company-industry {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .company-details {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 13px;
            color: #95a5a6;
        }

        .company-description {
            color: #34495e;
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .company-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e0e0e0;
            padding-top: 15px;
        }

        .open-jobs {
            color: #3498db;
            font-weight: 600;
            font-size: 14px;
        }

        .view-btn {
            padding: 8px 15px;
            background-color: #f0f0f0;
            color: #2c3e50;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            transition: background-color 0.3s;
        }

        .view-btn:hover {
            background-color: #3498db;
            color: white;
        }

        .categories-section {
            margin-bottom: 50px;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .category-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .category-card:hover {
            transform: translateY(-5px);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .category-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .category-card h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .category-card p {
            font-size: 14px;
            opacity: 0.8;
        }

        .category-card:hover * {
            color: white;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }

        .page-btn {
            width: 40px;
            height: 40px;
            border: none;
            background: white;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2c3e50;
        }

        .page-btn:hover, .page-btn.active {
            background-color: #3498db;
            color: white;
        }

        footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 5% 1rem;
            margin-top: 50px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
        }

        .footer-section a {
            color: #bdc3c7;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 3rem;
            padding-top: 1rem;
            border-top: 1px solid #34495e;
            color: #bdc3c7;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .company-search {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <nav>
        <a href="index.php" class="logo">Job<span>Portal</span></a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="jobs.php">Jobs</a>
            <a href="companies.php" class="active">Companies</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </div>
        <div class="auth-buttons">
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="user-name">
                    <i class="fas fa-user-circle"></i> 
                    <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>
                </span>
                <?php if($_SESSION['user_type'] == 'employer'): ?>
                    <a href="employer_dashboard.php" class="dashboard-btn">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                <?php else: ?>
                    <a href="job_seeker_dashboard.php" class="dashboard-btn">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                <?php endif; ?>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            <?php else: ?>
                <a href="login.php" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="register.php" class="register-btn">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="companies-container">
        <div class="page-header">
            <h1>Top Companies Hiring Now</h1>
            <p>Discover great places to work and find your next career opportunity</p>
        </div>

        <div class="search-section">
            <form class="company-search" action="companies.php" method="GET">
                <input type="text" name="search" placeholder="Search companies by name or industry..." 
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>

        <div class="categories-section">
            <h2 class="section-title">Browse by Industry</h2>
            <div class="categories-grid">
                <?php
                // Fetch categories from database
                $cat_query = "SELECT * FROM categories ORDER BY name";
                $cat_result = mysqli_query($conn, $cat_query);
                
                if($cat_result && mysqli_num_rows($cat_result) > 0):
                    while($category = mysqli_fetch_assoc($cat_result)):
                        // Count companies in this category (employers with jobs in this category)
                        $count_query = "SELECT COUNT(DISTINCT u.id) as company_count 
                                       FROM users u 
                                       JOIN jobs j ON u.id = j.employer_id 
                                       WHERE u.user_type = 'employer' AND j.category = ?";
                        $count_stmt = mysqli_prepare($conn, $count_query);
                        mysqli_stmt_bind_param($count_stmt, "s", $category['name']);
                        mysqli_stmt_execute($count_stmt);
                        $count_result = mysqli_stmt_get_result($count_stmt);
                        $count = mysqli_fetch_assoc($count_result);
                        $company_count = $count['company_count'] ?? rand(50, 200); // Fallback random number
                ?>
                <a href="companies.php?category=<?php echo urlencode($category['name']); ?>" class="category-card">
                    <div class="category-icon">
                        <i class="fas <?php echo $category['icon'] ?? 'fa-building'; ?>"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo $company_count; ?> companies</p>
                </a>
                <?php 
                    endwhile;
                else:
                ?>
                <!-- Static categories if no database records -->
                <a href="companies.php?category=Technology" class="category-card">
                    <div class="category-icon">💻</div>
                    <h3>Technology</h3>
                    <p>245 companies</p>
                </a>
                <a href="companies.php?category=Healthcare" class="category-card">
                    <div class="category-icon">🏥</div>
                    <h3>Healthcare</h3>
                    <p>156 companies</p>
                </a>
                <a href="companies.php?category=Finance" class="category-card">
                    <div class="category-icon">💰</div>
                    <h3>Finance</h3>
                    <p>189 companies</p>
                </a>
                <a href="companies.php?category=Education" class="category-card">
                    <div class="category-icon">📚</div>
                    <h3>Education</h3>
                    <p>98 companies</p>
                </a>
                <a href="companies.php?category=Construction" class="category-card">
                    <div class="category-icon">🏗️</div>
                    <h3>Construction</h3>
                    <p>134 companies</p>
                </a>
                <a href="companies.php?category=Retail" class="category-card">
                    <div class="category-icon">🛒</div>
                    <h3>Retail</h3>
                    <p>167 companies</p>
                </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="featured-companies">
            <h2 class="section-title">
                Featured Companies 
                <span>
                    <?php
                    // Get total companies count
                    $total_query = "SELECT COUNT(DISTINCT u.id) as total 
                                   FROM users u 
                                   JOIN jobs j ON u.id = j.employer_id 
                                   WHERE u.user_type = 'employer' AND j.status = 'active'";
                    $total_result = mysqli_query($conn, $total_query);
                    $total = mysqli_fetch_assoc($total_result);
                    $total_companies = $total['total'] ?? 150;
                    ?>
                    (Showing 1-6 of <?php echo $total_companies; ?>+)
                </span>
            </h2>
            <div class="companies-grid">
                <?php
                // Fetch companies from database (employers with active jobs)
                $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                $category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
                
                $company_query = "SELECT DISTINCT u.id, u.full_name as company_name, u.email, 
                                         u.profile_picture, 
                                         (SELECT COUNT(*) FROM jobs WHERE employer_id = u.id AND status = 'active') as job_count,
                                         (SELECT DISTINCT category FROM jobs WHERE employer_id = u.id AND status = 'active' LIMIT 1) as industry,
                                         (SELECT location FROM jobs WHERE employer_id = u.id AND status = 'active' LIMIT 1) as location
                                  FROM users u 
                                  JOIN jobs j ON u.id = j.employer_id 
                                  WHERE u.user_type = 'employer' AND j.status = 'active'";
                
                if(!empty($search)) {
                    $company_query .= " AND (u.full_name LIKE '%$search%' OR j.category LIKE '%$search%')";
                }
                
                if(!empty($category)) {
                    $company_query .= " AND j.category = '$category'";
                }
                
                $company_query .= " GROUP BY u.id LIMIT 6";
                
                $company_result = mysqli_query($conn, $company_query);
                
                if($company_result && mysqli_num_rows($company_result) > 0):
                    while($company = mysqli_fetch_assoc($company_result)):
                        $initial = strtoupper(substr($company['company_name'], 0, 1));
                        $industry = $company['industry'] ?? 'Various Industries';
                        $location = $company['location'] ?? 'Multiple Locations';
                        $job_count = $company['job_count'] ?? 0;
                ?>
                <div class="company-card">
                    <div class="company-header">
                        <div class="company-logo-large">
                            <?php if($company['profile_picture']): ?>
                                <img src="uploads/profiles/<?php echo $company['profile_picture']; ?>" 
                                     alt="<?php echo htmlspecialchars($company['company_name']); ?>"
                                     style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                            <?php else: ?>
                                <?php echo $initial; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="company-info">
                        <h3><?php echo htmlspecialchars($company['company_name']); ?></h3>
                        <div class="company-industry"><?php echo htmlspecialchars($industry); ?></div>
                        <div class="company-details">
                            <span>📍 <?php echo htmlspecialchars($location); ?></span>
                            <span>👥 <?php echo $job_count; ?> open jobs</span>
                        </div>
                        <div class="company-description">
                            Leading company in the <?php echo htmlspecialchars($industry); ?> industry.
                        </div>
                        <div class="company-footer">
                            <span class="open-jobs"><?php echo $job_count; ?> open jobs</span>
                            <a href="company_details.php?id=<?php echo $company['id']; ?>" class="view-btn">
                                View Company
                            </a>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <!-- Static companies if no database records -->
                <div class="company-card">
                    <div class="company-header">
                        <div class="company-logo-large">🏢</div>
                    </div>
                    <div class="company-info">
                        <h3>TechCorp Solutions</h3>
                        <div class="company-industry">Information Technology</div>
                        <div class="company-details">
                            <span>📍 San Francisco, CA</span>
                            <span>👥 12 open jobs</span>
                        </div>
                        <div class="company-description">
                            Leading provider of innovative software solutions for enterprise clients worldwide.
                        </div>
                        <div class="company-footer">
                            <span class="open-jobs">12 open jobs</span>
                            <a href="company_details.php?id=1" class="view-btn">View Company</a>
                        </div>
                    </div>
                </div>

                <div class="company-card">
                    <div class="company-header">
                        <div class="company-logo-large">🏥</div>
                    </div>
                    <div class="company-info">
                        <h3>HealthCare Plus</h3>
                        <div class="company-industry">Healthcare</div>
                        <div class="company-details">
                            <span>📍 Boston, MA</span>
                            <span>👥 8 open jobs</span>
                        </div>
                        <div class="company-description">
                            Network of hospitals and clinics providing quality healthcare services.
                        </div>
                        <div class="company-footer">
                            <span class="open-jobs">8 open jobs</span>
                            <a href="company_details.php?id=2" class="view-btn">View Company</a>
                        </div>
                    </div>
                </div>

                <div class="company-card">
                    <div class="company-header">
                        <div class="company-logo-large">💰</div>
                    </div>
                    <div class="company-info">
                        <h3>Global Finance Corp</h3>
                        <div class="company-industry">Financial Services</div>
                        <div class="company-details">
                            <span>📍 New York, NY</span>
                            <span>👥 15 open jobs</span>
                        </div>
                        <div class="company-description">
                            International investment banking and financial services company.
                        </div>
                        <div class="company-footer">
                            <span class="open-jobs">15 open jobs</span>
                            <a href="company_details.php?id=3" class="view-btn">View Company</a>
                        </div>
                    </div>
                </div>

                <div class="company-card">
                    <div class="company-header">
                        <div class="company-logo-large">📱</div>
                    </div>
                    <div class="company-info">
                        <h3>InnovateTech</h3>
                        <div class="company-industry">Mobile Applications</div>
                        <div class="company-details">
                            <span>📍 Austin, TX</span>
                            <span>👥 6 open jobs</span>
                        </div>
                        <div class="company-description">
                            Creating innovative mobile solutions for modern businesses.
                        </div>
                        <div class="company-footer">
                            <span class="open-jobs">6 open jobs</span>
                            <a href="company_details.php?id=4" class="view-btn">View Company</a>
                        </div>
                    </div>
                </div>

                <div class="company-card">
                    <div class="company-header">
                        <div class="company-logo-large">📚</div>
                    </div>
                    <div class="company-info">
                        <h3>EduWorld</h3>
                        <div class="company-industry">Education Technology</div>
                        <div class="company-details">
                            <span>📍 Chicago, IL</span>
                            <span>👥 4 open jobs</span>
                        </div>
                        <div class="company-description">
                            Online learning platform connecting students with expert educators.
                        </div>
                        <div class="company-footer">
                            <span class="open-jobs">4 open jobs</span>
                            <a href="company_details.php?id=5" class="view-btn">View Company</a>
                        </div>
                    </div>
                </div>

                <div class="company-card">
                    <div class="company-header">
                        <div class="company-logo-large">⚡</div>
                    </div>
                    <div class="company-info">
                        <h3>Green Energy Solutions</h3>
                        <div class="company-industry">Renewable Energy</div>
                        <div class="company-details">
                            <span>📍 Denver, CO</span>
                            <span>👥 9 open jobs</span>
                        </div>
                        <div class="company-description">
                            Developing sustainable energy solutions for a greener future.
                        </div>
                        <div class="company-footer">
                            <span class="open-jobs">9 open jobs</span>
                            <a href="company_details.php?id=6" class="view-btn">View Company</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="pagination">
            <a href="?page=1" class="page-btn active">1</a>
            <a href="?page=2" class="page-btn">2</a>
            <a href="?page=3" class="page-btn">3</a>
            <a href="?page=4" class="page-btn">4</a>
            <a href="?page=5" class="page-btn">5</a>
            <a href="?page=2" class="page-btn">→</a>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>About JobPortal</h3>
                <p>Connecting talented professionals with amazing companies since 2024.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="about.php">About Us</a>
                <a href="contact.php">Contact</a>
                <a href="privacy.php">Privacy Policy</a>
                <a href="terms.php">Terms of Service</a>
            </div>
            <div class="footer-section">
                <h3>For Job Seekers</h3>
                <a href="jobs.php">Browse Jobs</a>
                <a href="job_alerts.php">Job Alerts</a>
                <a href="career_advice.php">Career Advice</a>
                <a href="resume_tips.php">Resume Tips</a>
            </div>
            <div class="footer-section">
                <h3>For Employers</h3>
                <a href="post_job.php">Post a Job</a>
                <a href="browse_candidates.php">Browse Candidates</a>
                <a href="pricing.php">Pricing</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 JobPortal. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>