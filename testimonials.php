<?php 
$page_title = "Testimonials";
require_once 'includes/header.php'; 
?>

    <!-- Page Header -->
    <section class="hero" style="padding-top: 150px; padding-bottom: 80px; text-align: center;">
        <div class="container">
            <h1 style="color: var(--secondary-color);">Client <span style="color: var(--accent-color);">Testimonials</span></h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">Don't just take my word for it. Read what students and clients have to say about their experience.</p>
        </div>
    </section>

    <!-- Testimonials Grid -->
    <section class="container" style="padding: 100px 20px;">
        <div class="section-title">
            <h2>Success Stories</h2>
            <p class="section-subtitle">Real feedback from actual clients and mentorship students worldwide.</p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            
            <!-- Testimonial 1 -->
            <div style="background: #fff; padding: 40px; border-radius: 15px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); position: relative;">
                <i class="fas fa-quote-left" style="font-size: 3rem; color: rgba(0, 11, 59, 0.05); position: absolute; top: 20px; left: 20px;"></i>
                <div style="position: relative; z-index: 1;">
                    <p style="color: var(--text-muted); font-style: italic; margin-bottom: 20px;">"I was completely lost trying to buy Bitcoin on my own. The 1-on-1 consultation was phenomenal. I got my cold wallet set up securely within an hour."</p>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="Client Avatar" style="width: 50px; height: 50px; border-radius: 50%;">
                        <div>
                            <h4 style="font-size: 1rem; margin-bottom: 0;">Michael R.</h4>
                            <span style="color: var(--accent-color); font-size: 0.85rem;">Consultation Client</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div style="background: #fff; padding: 40px; border-radius: 15px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); position: relative;">
                <i class="fas fa-quote-left" style="font-size: 3rem; color: rgba(0, 11, 59, 0.05); position: absolute; top: 20px; left: 20px;"></i>
                <div style="position: relative; z-index: 1;">
                    <p style="color: var(--text-muted); font-style: italic; margin-bottom: 20px;">"The best and fastest crypto exchange service I've ever used. The rates are highly competitive, and the fiat transfer hit my account in minutes."</p>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="Client Avatar" style="width: 50px; height: 50px; border-radius: 50%;">
                        <div>
                            <h4 style="font-size: 1rem; margin-bottom: 0;">Sarah T.</h4>
                            <span style="color: var(--accent-color); font-size: 0.85rem;">Exchange Client</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div style="background: #fff; padding: 40px; border-radius: 15px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); position: relative;">
                <i class="fas fa-quote-left" style="font-size: 3rem; color: rgba(0, 11, 59, 0.05); position: absolute; top: 20px; left: 20px;"></i>
                <div style="position: relative; z-index: 1;">
                    <p style="color: var(--text-muted); font-style: italic; margin-bottom: 20px;">"The Mentorship Program changed how I view market cycles. I've stopped emotional trading and now use structured risk-to-reward ratios."</p>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="Client Avatar" style="width: 50px; height: 50px; border-radius: 50%;">
                        <div>
                            <h4 style="font-size: 1rem; margin-bottom: 0;">David K.</h4>
                            <span style="color: var(--accent-color); font-size: 0.85rem;">Mentorship Student</span>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
        <div style="text-align: center; margin-top: 60px;">
            <a href="/CRYPTO/mentorship.php" class="btn btn-primary">Start Your Success Story</a>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
