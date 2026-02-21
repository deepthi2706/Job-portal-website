<?php
session_start();
require_once 'config.php';

// Handle form submission
$message_sent = false;
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format";
    } else {
        // Here you would typically send an email or save to database
        // For now, we'll just show a success message
        
        // You can save to database if you want
        $insert_query = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);
        
        if (mysqli_stmt_execute($stmt)) {
            $message_sent = true;
            
            // Optional: Send email notification
            $to = "support@jobportal.com";
            $email_subject = "New Contact Form Message: $subject";
            $email_body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
            $headers = "From: $email";
            
            // Uncomment to actually send email
            // mail($to, $email_subject, $email_body, $headers);
            
            mysqli_stmt_close($stmt);
        } else {
            $error_message = "Failed to send message. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - JobPortal</title>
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

        .contact-container {
            margin-top: 80px;
        }

        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 5%;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .hero-section p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
        }

        .contact-content {
            padding: 60px 5%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .contact-info {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .contact-info h2 {
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .info-item {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
        }

        .info-details h3 {
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 18px;
        }

        .info-details p {
            color: #7f8c8d;
            line-height: 1.6;
        }

        .map-container {
            margin-top: 30px;
            border-radius: 10px;
            overflow: hidden;
        }

        .map-container iframe {
            width: 100%;
            height: 250px;
            border: none;
        }

        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .contact-form h2 {
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3498db;
        }

        .form-group textarea {
            height: 150px;
            resize: vertical;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .submit-btn:hover {
            opacity: 0.9;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .faq-section {
            padding: 60px 5%;
            background: #f8f9fa;
        }

        .section-title {
            text-align: center;
            font-size: 36px;
            color: #2c3e50;
            margin-bottom: 50px;
        }

        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .faq-item {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .faq-item h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .faq-item p {
            color: #7f8c8d;
            line-height: 1.6;
        }

        .office-section {
            padding: 60px 5%;
            background: white;
        }

        .office-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .office-card {
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .office-icon {
            font-size: 40px;
            margin-bottom: 20px;
        }

        .office-card h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .office-card p {
            color: #7f8c8d;
            line-height: 1.6;
            margin-bottom: 5px;
        }

        footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 5% 1rem;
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
            
            .contact-content {
                grid-template-columns: 1fr;
            }
            
            .faq-grid {
                grid-template-columns: 1fr;
            }
            
            .hero-section h1 {
                font-size: 36px;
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
            <a href="companies.php">Companies</a>
            <a href="about.php">About</a>
            <a href="contact.php" class="active">Contact</a>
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

    <div class="contact-container">
        <div class="hero-section">
            <h1>Get in Touch</h1>
            <p>Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>

        <div class="contact-content">
            <div class="contact-info">
                <h2>Contact Information</h2>
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-details">
                        <h3>Visit Us</h3>
                        <p>123 Business Avenue<br>Suite 100<br>San Francisco, CA 94105</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-details">
                        <h3>Call Us</h3>
                        <p>+1 (555) 123-4567<br>Mon-Fri, 9am-6pm PT</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">✉️</div>
                    <div class="info-details">
                        <h3>Email Us</h3>
                        <p>support@jobportal.com<br>careers@jobportal.com</p>
                    </div>
                </div>
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.086029612672!2d-122.4194184846819!3d37.77492977975966!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085808c4e6b8c8d%3A0x6b7c5b3b7b5b7b5b!2sSan%20Francisco%2C%20CA!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

            <div class="contact-form">
                <h2>Send a Message</h2>
                
                <?php if($message_sent): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> 
                        Thank you for your message! We'll get back to you soon.
                    </div>
                <?php endif; ?>
                
                <?php if($error_message): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> 
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="form-group">
                        <label>Your Name *</label>
                        <input type="text" name="name" placeholder="Enter your full name" required
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : (isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" placeholder="Enter your email" required
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : (isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Subject *</label>
                        <select name="subject" required>
                            <option value="">Select a subject</option>
                            <option value="General Inquiry" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'General Inquiry') ? 'selected' : ''; ?>>General Inquiry</option>
                            <option value="Job Seeker Support" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Job Seeker Support') ? 'selected' : ''; ?>>Job Seeker Support</option>
                            <option value="Employer Support" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Employer Support') ? 'selected' : ''; ?>>Employer Support</option>
                            <option value="Partnership Opportunities" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Partnership Opportunities') ? 'selected' : ''; ?>>Partnership Opportunities</option>
                            <option value="Technical Support" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Technical Support') ? 'selected' : ''; ?>>Technical Support</option>
                            <option value="Billing Question" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Billing Question') ? 'selected' : ''; ?>>Billing Question</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" placeholder="Type your message here..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>

        <div class="office-section">
            <h2 class="section-title">Our Global Offices</h2>
            <div class="office-grid">
                <div class="office-card">
                    <div class="office-icon">🗽</div>
                    <h3>New York</h3>
                    <p>456 Wall Street</p>
                    <p>New York, NY 10005</p>
                    <p>+1 (555) 234-5678</p>
                </div>
                <div class="office-card">
                    <div class="office-icon">🌉</div>
                    <h3>San Francisco</h3>
                    <p>123 Business Avenue</p>
                    <p>San Francisco, CA 94105</p>
                    <p>+1 (555) 123-4567</p>
                </div>
                <div class="office-card">
                    <div class="office-icon">🇬🇧</div>
                    <h3>London</h3>
                    <p>789 Oxford Street</p>
                    <p>London, UK W1D 1BS</p>
                    <p>+44 20 1234 5678</p>
                </div>
            </div>
        </div>

        <div class="faq-section">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <h3>How quickly do you respond to inquiries?</h3>
                    <p>We aim to respond to all inquiries within 24-48 hours during business days. For urgent matters, we recommend calling our support line.</p>
                </div>
                <div class="faq-item">
                    <h3>Can I schedule a demo for my company?</h3>
                    <p>Yes! We offer free demos for companies interested in our recruitment solutions. Please select "Partnership Opportunities" in the subject line.</p>
                </div>
                <div class="faq-item">
                    <h3>Do you offer support for job seekers?</h3>
                    <p>Absolutely! Our support team is dedicated to helping job seekers with any questions about using the platform, applying for jobs, or managing their profile.</p>
                </div>
                <div class="faq-item">
                    <h3>What are your support hours?</h3>
                    <p>Our support team is available Monday through Friday, 9:00 AM to 6:00 PM PT. We also have an extensive help center available 24/7.</p>
                </div>
            </div>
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