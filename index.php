<?php 
$page_title = "Home";
require_once 'includes/header.php'; 
?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <div class="hero-text">
                <h1>Buy, Sell, Exchange <span>Crypto</span> with Confidence</h1>
                <p>Trusted Crypto Guidance, Exchange, and Mentorship. Secure your financial future with expert one-on-one consultation.</p>
                <div class="hero-btns">
                    <a href="/CRYPTO/services.php" class="btn btn-primary">Explore Services</a>
                    <a href="/CRYPTO/contact.php" class="btn btn-outline">Contact Me</a>
                </div>
            </div>
            <div class="hero-image">
                <div class="hero-blob"></div>
                <img src="https://images.unsplash.com/photo-1621504450181-5d356f61d307?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Crypto Exchange Dashboard" style="border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.3);">
            </div>
        </div>
    </section>

    <!-- About Preview Section -->
    <section class="container" style="padding: 100px 20px;">
        <div class="about-preview">
            <div class="about-img">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Crypto Expert Mentor">
            </div>
            <div class="about-text">
                <p style="color:var(--accent-color); font-weight:700; text-transform:uppercase; letter-spacing:2px;">About Me</p>
                <h2>Your Trusted Crypto Exchange Specialist</h2>
                <p>With years of experience in the volatile cryptocurrency market, I help individuals navigate buying, selling, and exchanging digital assets securely and profitably.</p>
                <p>My mission is to demystify crypto for beginners and provide secure exchange avenues for seasoned traders.</p>
                <div class="features-list">
                    <div class="feature-item">
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Years of verified market experience</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle feature-icon"></i>
                        <span>Secure & fast transactions</span>
                    </div>
                </div>
                <a href="/CRYPTO/about.php" class="btn btn-primary" style="margin-top:20px;">More About Me</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="bg-primary">
        <div class="container">
            <div class="section-title">
                <h2>My Premium Services</h2>
                <p class="section-subtitle" style="color:var(--text-light);">Comprehensive solutions tailored for your cryptocurrency journey, from beginners to advanced traders.</p>
            </div>
            
            <div class="services-grid">
                <!-- Service 1 -->
                <div class="service-card">
                    <div class="service-icon"><i class="fab fa-bitcoin"></i></div>
                    <h3>Buy Crypto</h3>
                    <p>Securely purchase top cryptocurrencies with low fees and instant transfer into your wallet.</p>
                    <a href="/CRYPTO/services.php" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <!-- Service 2 -->
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-wallet"></i></div>
                    <h3>Sell Crypto</h3>
                    <p>Convert your crypto into fiat currency quickly with highly competitive market rates.</p>
                    <a href="/CRYPTO/services.php" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <!-- Service 3 -->
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-exchange-alt"></i></div>
                    <h3>Crypto Exchange</h3>
                    <p>Swap different tokens seamlessly without the hassle of centralized exchange limits.</p>
                    <a href="/CRYPTO/services.php" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <!-- Service 4 -->
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h3>Crypto Mentorship</h3>
                    <p>Step-by-step guidance to help you understand market cycles, security, and investing strategies.</p>
                    <a href="/CRYPTO/mentorship.php" class="service-link">Join Program <i class="fas fa-arrow-right"></i></a>
                </div>
                <!-- Service 5 -->
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-users"></i></div>
                    <h3>Student Training</h3>
                    <p>Dedicated cohorts for complete beginners. Learn the foundations safely and effectively.</p>
                    <a href="/CRYPTO/mentorship.php" class="service-link">View Details <i class="fas fa-arrow-right"></i></a>
                </div>
                <!-- Service 6 -->
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-comments"></i></div>
                    <h3>1-ON-1 Consultation</h3>
                    <p>Book a tailored session to discuss your portfolio, risks, and strategies with a pro.</p>
                    <a href="/CRYPTO/contact.php" class="service-link">Book Now <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Me -->
    <section class="container">
        <div class="section-title">
            <h2>Why Choose My Guidance?</h2>
            <p class="section-subtitle">A proven track record of security, speed, and continuous support.</p>
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:30px; text-align:center;">
            <div style="padding:20px;">
                <i class="fas fa-bolt" style="font-size:3rem; color:var(--accent-hover); margin-bottom:20px;"></i>
                <h4 style="font-size:1.2rem; margin-bottom:10px;">Fast Response</h4>
                <p style="color:var(--text-muted); font-size:0.95rem;">Rapid replies to market queries and fast processing of exchange requests.</p>
            </div>
            <div style="padding:20px;">
                <i class="fas fa-shield-alt" style="font-size:3rem; color:var(--accent-hover); margin-bottom:20px;"></i>
                <h4 style="font-size:1.2rem; margin-bottom:10px;">Trusted Service</h4>
                <p style="color:var(--text-muted); font-size:0.95rem;">Over hundreds of secure transactions and satisfied students worldwide.</p>
            </div>
            <div style="padding:20px;">
                <i class="fas fa-hands-helping" style="font-size:3rem; color:var(--accent-hover); margin-bottom:20px;"></i>
                <h4 style="font-size:1.2rem; margin-bottom:10px;">Beginner Friendly</h4>
                <p style="color:var(--text-muted); font-size:0.95rem;">No complex jargon. Just straightforward advice and actionable mentorship.</p>
            </div>
            <div style="padding:20px;">
                <i class="fas fa-headset" style="font-size:3rem; color:var(--accent-hover); margin-bottom:20px;"></i>
                <h4 style="font-size:1.2rem; margin-bottom:10px;">Professional Support</h4>
                <p style="color:var(--text-muted); font-size:0.95rem;">Always available to help troubleshoot wallets and technical hurdles.</p>
            </div>
        </div>
    </section>

    <!-- Contact CTA -->
    <div style="display:flex; justify-content:center;">
        <section class="cta-section">
            <div class="container" style="position:relative; z-index:2;">
                <h2 style="font-size:2.5rem; margin-bottom:20px;">Ready to start your Crypto Journey?</h2>
                <p style="font-size:1.2rem; margin-bottom:40px; max-width:600px; margin-left:auto; margin-right:auto;">Whether you need to instantly swap tokens or start learning the fundamentals, I'm here to help.</p>
                <div style="display:flex; justify-content:center; gap:20px; flex-wrap:wrap;">
                    <a href="/CRYPTO/contact.php" class="btn btn-primary">Send a Message</a>
                    <a href="https://wa.me/1234567890" target="_blank" class="btn btn-outline" style="background:white; color:var(--primary-color); border-color:white;"><i class="fab fa-whatsapp"></i> Chat on WhatsApp</a>
                </div>
            </div>
        </section>
    </div>

<?php require_once 'includes/footer.php'; ?>
