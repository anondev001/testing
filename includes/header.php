<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . " | Crypto Expert" : "Crypto Expert | Buy, Sell & Exchange"; ?></title>
    <meta name="description" content="Trusted Crypto Guidance, Exchange, and Mentorship. Buy, sell, and exchange crypto with confidence.">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/CRYPTO/css/style.css">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="container nav-container">
            <a href="/CRYPTO/index.php" class="logo">Crypto<span>Expert</span></a>
            
            <ul class="nav-links">
                <li><a href="/CRYPTO/index.php">Home</a></li>
                <li><a href="/CRYPTO/about.php">About</a></li>
                <li><a href="/CRYPTO/services.php">Services</a></li>
                <li><a href="/CRYPTO/mentorship.php">Mentorship</a></li>
                <li><a href="/CRYPTO/testimonials.php">Testimonials</a></li>
                <li><a href="/CRYPTO/blog.php">Blog</a></li>
                <li><a href="/CRYPTO/contact.php">Contact</a></li>
            </ul>
            
            <div class="nav-buttons">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="/CRYPTO/dashboard.php" class="btn btn-primary">Dashboard</a>
                    <a href="/CRYPTO/logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="/CRYPTO/login.php" class="btn btn-outline">Login</a>
                    <a href="/CRYPTO/register.php" class="btn btn-primary">Get Started</a>
                <?php endif; ?>
                <button class="mobile-menu-btn"><i class="fas fa-bars"></i></button>
            </div>
        </div>
    </header>

    <!-- Offcanvas Mobile Menu -->
    <div class="offcanvas-overlay"></div>
    <div class="offcanvas">
        <div class="offcanvas-header">
            <a href="/CRYPTO/index.php" class="logo">Crypto<span>Expert</span></a>
            <button class="colse-menu-btn"><i class="fas fa-times"></i></button>
        </div>
        <ul class="offcanvas-links">
            <li><a href="/CRYPTO/index.php"><i class="fas fa-home me-2"></i> Home</a></li>
            <li><a href="/CRYPTO/about.php"><i class="fas fa-user ms-2"></i> About</a></li>
            <li><a href="/CRYPTO/services.php"><i class="fas fa-briefcase ms-2"></i> Services</a></li>
            <li><a href="/CRYPTO/mentorship.php"><i class="fas fa-graduation-cap ms-2"></i> Mentorship</a></li>
            <li><a href="/CRYPTO/testimonials.php"><i class="fas fa-star ms-2"></i> Testimonials</a></li>
            <li><a href="/CRYPTO/blog.php"><i class="fas fa-blog ms-2"></i> Blog</a></li>
            <li><a href="/CRYPTO/contact.php"><i class="fas fa-envelope ms-2"></i> Contact</a></li>
        </ul>
        <div style="margin-top: 30px; display: flex; flex-direction: column; gap: 15px;">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="/CRYPTO/dashboard.php" class="btn btn-primary" style="text-align: center;">Dashboard</a>
                <a href="/CRYPTO/logout.php" class="btn btn-outline" style="text-align: center;">Logout</a>
            <?php else: ?>
                <a href="/CRYPTO/login.php" class="btn btn-outline" style="text-align: center;">Login</a>
                <a href="/CRYPTO/register.php" class="btn btn-primary" style="text-align: center;">Get Started</a>
            <?php endif; ?>
        </div>
    </div>
