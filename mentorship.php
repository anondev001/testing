<?php 
$page_title = "Crypto Mentorship";
require_once 'includes/header.php'; 

$request_msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mentorship_request'])) {
    $name = htmlspecialchars($_POST['full_name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $experience = htmlspecialchars($_POST['experience_level'] ?? '');
    $goal = htmlspecialchars($_POST['goal'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    if ($name && $email && $experience) {
        $stmt = $pdo->prepare("INSERT INTO mentorship_requests (full_name, email, phone, experience_level, goal, message) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $phone, $experience, $goal, $message])) {
            $request_msg = "<div style='color:green; padding:15px; background:#e8fae8; border-radius:5px; margin-bottom:20px;'>Your mentorship request has been submitted successfully! We will contact you soon.</div>";
        } else {
            $request_msg = "<div style='color:red; padding:15px; background:#fae8e8; border-radius:5px; margin-bottom:20px;'>Something went wrong. Please try again later.</div>";
        }
    } else {
        $request_msg = "<div style='color:red; padding:15px; background:#fae8e8; border-radius:5px; margin-bottom:20px;'>Please fill all required fields.</div>";
    }
}
?>

    <!-- Page Header -->
    <section class="hero" style="padding-top: 150px; padding-bottom: 80px; text-align: center;">
        <div class="container">
            <h1 style="color: var(--secondary-color);">Crypto <span style="color: var(--accent-color);">Mentorship</span></h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">Master the markets with personalized guidance, tailored specifically for your risk appetite and experience level.</p>
        </div>
    </section>

    <!-- Mentorship Details -->
    <section class="container" style="padding: 100px 20px;">
        <div class="about-preview">
            <div class="about-text">
                <h2 style="margin-bottom: 20px;">Why Join My Mentorship?</h2>
                <p>Navigating the cryptocurrency landscape alone can lead to costly mistakes. The sheer amount of information, misinformation, and technical barriers can overwhelm anyone.</p>
                <p>I structured this mentorship program to cut through the noise. We learn practically—setting up secure wallets, understanding exchange mechanics, and analyzing market charts objectively.</p>
                
                <h4 style="margin-top:30px; margin-bottom:15px;">What You'll Learn:</h4>
                <ul style="list-style: none; margin-bottom: 20px; color: var(--text-main);">
                    <li style="margin-bottom:10px;"><i class="fas fa-check-circle" style="color: var(--accent-color); margin-right: 10px;"></i> Secure Wallet Management (Cold vs. Hot Wallets)</li>
                    <li style="margin-bottom:10px;"><i class="fas fa-check-circle" style="color: var(--accent-color); margin-right: 10px;"></i> Fundamental and Basic Technical Analysis</li>
                    <li style="margin-bottom:10px;"><i class="fas fa-check-circle" style="color: var(--accent-color); margin-right: 10px;"></i> Executing Trades on Major Platforms securely</li>
                    <li style="margin-bottom:10px;"><i class="fas fa-check-circle" style="color: var(--accent-color); margin-right: 10px;"></i> Differentiating between legitimate projects and scams</li>
                </ul>

                <h4 style="margin-top:30px; margin-bottom:15px;">Who Is This For?</h4>
                <p style="color:var(--text-muted);">Beginners looking for a safe entry into crypto. Intermediate traders wanting to refine their risk strategies. Students eager to learn the future of finance.</p>

                <a href="#join-form" class="btn btn-primary" style="margin-top:20px;">Apply Now</a>
            </div>
            <div class="about-img">
                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Mentorship Training">
            </div>
        </div>
    </section>

    <!-- Application Form -->
    <section id="join-form" class="bg-primary" style="padding: 100px 20px;">
        <div class="container" style="max-width: 800px;">
            <div class="section-title">
                <h2>Join The Mentorship Program</h2>
                <p class="section-subtitle" style="color:var(--text-light);">Take the first step towards financial literacy in the crypto space. Fill out the application below.</p>
            </div>

            <div style="background:var(--secondary-color); color:var(--text-main); padding:40px; border-radius:15px; box-shadow:var(--shadow-lg);">
                <?php echo $request_msg; ?>
                <form method="POST" action="">
                    <input type="hidden" name="mentorship_request" value="1">
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display:block; margin-bottom:8px; font-weight:600;">Full Name *</label>
                            <input type="text" name="full_name" required style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                        </div>
                        <div>
                            <label style="display:block; margin-bottom:8px; font-weight:600;">Email Address *</label>
                            <input type="email" name="email" required style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display:block; margin-bottom:8px; font-weight:600;">Phone Number</label>
                            <input type="text" name="phone" style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                        </div>
                        <div>
                            <label style="display:block; margin-bottom:8px; font-weight:600;">Experience Level *</label>
                            <select name="experience_level" required style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                                <option value="">Select Level</option>
                                <option value="beginner">Absolute Beginner</option>
                                <option value="intermediate">Intermediate (Traded Before)</option>
                                <option value="advanced">Advanced</option>
                            </select>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display:block; margin-bottom:8px; font-weight:600;">What is your primary goal? *</label>
                        <input type="text" name="goal" required placeholder="e.g. Understand Bitcoin, Build Portfolio" style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display:block; margin-bottom:8px; font-weight:600;">Additional Message</label>
                        <textarea name="message" rows="4" style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%; border-radius:8px; font-size:1.1rem; padding:15px;">Submit Application</button>
                </form>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
