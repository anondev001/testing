<?php 
$page_title = "About Me";
require_once 'includes/header.php'; 
?>

    <!-- Page Header -->
    <section class="hero" style="padding-top: 150px; padding-bottom: 80px; text-align: center;">
        <div class="container">
            <h1 style="color: var(--secondary-color);">About <span style="color: var(--accent-color);">Me</span></h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">Dedicated to simplifying cryptocurrency exchange and providing world-class mentorship to navigate the digital asset landscape safely.</p>
        </div>
    </section>

    <!-- Who I Am & Professional Story -->
    <section class="container" style="padding: 100px 20px;">
        <div class="about-preview">
            <div class="about-img">
                <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Professional Crypto Trader">
            </div>
            <div class="about-text">
                <h2 style="margin-bottom: 20px;">Who I Am & My Story</h2>
                <p>Hello! I'm a passionate Crypto Specialist and Educator. Years ago, I started just like many of you—curious but confused by the volatile and complex world of cryptocurrency. After experiencing the highs, the lows, and the pitfalls of untrusted exchanges natively, I decided to master the space.</p>
                <p>Today, I run a trusted crypto exchange service and mentorship program designed to bridge the gap between complete beginners and seasoned investors.</p>
                <p>My core philosophy is simple: Information should be accessible, transactions should be secure, and support should be human.</p>
                
                <div class="features-list">
                    <div class="feature-item">
                        <i class="fas fa-certificate feature-icon"></i>
                        <span>Certified Blockchain Expert</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-chart-line feature-icon"></i>
                        <span>Over 5+ Years Active Market Experience</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- My Mission & Why Trust Me -->
    <section class="bg-primary">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px;">
                <!-- Mission -->
                <div style="background: rgba(255,255,255,0.05); padding: 40px; border-radius: 20px;">
                    <i class="fas fa-bullseye" style="font-size: 3rem; color: var(--accent-color); margin-bottom: 20px;"></i>
                    <h3 style="color: var(--secondary-color);">My Mission</h3>
                    <p style="color: rgba(255,255,255,0.8);">To democratize access to digital assets by providing seamless, secure exchange services and comprehensive education. I aim to build a community of confident, independent traders who understand how to protect their wealth.</p>
                </div>
                <!-- Trust -->
                <div style="background: rgba(255,255,255,0.05); padding: 40px; border-radius: 20px;">
                    <i class="fas fa-shield-alt" style="font-size: 3rem; color: var(--accent-color); margin-bottom: 20px;"></i>
                    <h3 style="color: var(--secondary-color);">Why Trust Me?</h3>
                    <p style="color: rgba(255,255,255,0.8);">I prioritize transparency above all else. With hundreds of successful transactions processed and a growing community of mentored students, my reputation is built on reliability, zero hidden fees, and unwavering support.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <div style="display:flex; justify-content:center;">
        <section class="cta-section">
            <div class="container" style="position:relative; z-index:2;">
                <h2 style="font-size:2.5rem; margin-bottom:20px;">Let's Work Together</h2>
                <p style="font-size:1.2rem; margin-bottom:40px; max-width:600px; margin-left:auto; margin-right:auto;">Whether you're looking to make your first crypto purchase or need advanced portfolio review, I'm just a click away.</p>
                <div style="display:flex; justify-content:center; gap:20px; flex-wrap:wrap;">
                    <a href="/CRYPTO/services.php" class="btn btn-primary">My Services</a>
                    <a href="/CRYPTO/contact.php" class="btn btn-outline" style="background:white; color:var(--primary-color); border-color:white;">Contact Me</a>
                </div>
            </div>
        </section>
    </div>

<?php require_once 'includes/footer.php'; ?>
