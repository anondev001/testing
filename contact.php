<?php 
$page_title = "Contact Me";
require_once 'includes/header.php'; 

$request_msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_form'])) {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    if ($name && $email && $message) {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $phone, $subject, $message])) {
            $request_msg = "<div style='color:green; padding:15px; background:#e8fae8; border-radius:5px; margin-bottom:20px;'>Message sent successfully! We generally respond within 24 hours.</div>";
        } else {
            $request_msg = "<div style='color:red; padding:15px; background:#fae8e8; border-radius:5px; margin-bottom:20px;'>Error submitting message. Try again later.</div>";
        }
    } else {
        $request_msg = "<div style='color:red; padding:15px; background:#fae8e8; border-radius:5px; margin-bottom:20px;'>Please fill all required fields.</div>";
    }
}
?>

    <!-- Page Header -->
    <section class="hero" style="padding-top: 150px; padding-bottom: 80px; text-align: center;">
        <div class="container">
            <h1 style="color: var(--secondary-color);">Get In <span style="color: var(--accent-color);">Touch</span></h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">Reach out for exchange inquiries, technical support, or mentorship program questions.</p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="container" style="padding: 100px 20px;">
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 50px;">
            
            <!-- Contact Info -->
            <div>
                <h3>Contact Information</h3>
                <p style="color:var(--text-muted); margin-bottom:30px;">I'm available across multiple channels. Choose whatever works best for you. Please allow up to 24 hours for non-urgent inquiries.</p>
                
                <div style="margin-bottom:20px; display:flex; gap:15px; align-items:center;">
                    <div style="width:50px; height:50px; border-radius:50%; background:var(--primary-color); display:flex; justify-content:center; align-items:center; color:white;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <strong style="display:block;">Email Address</strong>
                        <span style="color:var(--text-muted);">hello@cryptoexpert.com</span>
                    </div>
                </div>

                <div style="margin-bottom:20px; display:flex; gap:15px; align-items:center;">
                    <div style="width:50px; height:50px; border-radius:50%; background:var(--primary-color); display:flex; justify-content:center; align-items:center; color:white;">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div>
                        <strong style="display:block;">Phone Support</strong>
                        <span style="color:var(--text-muted);">+1 (234) 567-890</span>
                    </div>
                </div>

                <div style="margin-bottom:20px; display:flex; gap:15px; align-items:center;">
                    <div style="width:50px; height:50px; border-radius:50%; background:var(--primary-color); display:flex; justify-content:center; align-items:center; color:white;">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div>
                        <strong style="display:block;">WhatsApp & Telegram</strong>
                        <span style="color:var(--text-muted);">Instant messaging available</span>
                        <a href="#" style="display:block; color:var(--accent-color); font-weight:600; margin-top:5px;">Chat Now</a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div style="background:#fff; padding:40px; border-radius:15px; box-shadow:var(--shadow-sm); border:1px solid var(--border-color);">
                <h3>Send a Message</h3>
                <p style="color:var(--text-muted); margin-bottom:30px;">Fill out the form below securely.</p>
                <?php echo $request_msg; ?>
                <form method="POST" action="">
                    <input type="hidden" name="contact_form" value="1">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <input type="text" name="name" placeholder="Full Name *" required style="width:100%; padding:15px; border:1px solid var(--border-color); border-radius:8px;">
                        </div>
                        <div>
                            <input type="email" name="email" placeholder="Email Address *" required style="width:100%; padding:15px; border:1px solid var(--border-color); border-radius:8px;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <input type="text" name="phone" placeholder="Phone Number" style="width:100%; padding:15px; border:1px solid var(--border-color); border-radius:8px;">
                        </div>
                        <div>
                            <select name="subject" style="width:100%; padding:15px; border:1px solid var(--border-color); border-radius:8px;">
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Buy Crypto">I want to Buy Crypto</option>
                                <option value="Sell Crypto">I want to Sell Crypto</option>
                                <option value="Mentorship">Mentorship Query</option>
                            </select>
                        </div>
                    </div>
                    <textarea name="message" rows="5" placeholder="Your Message *" required style="width:100%; padding:15px; border:1px solid var(--border-color); border-radius:8px; margin-bottom:20px;"></textarea>
                    <button type="submit" class="btn btn-primary" style="width:100%; padding:15px; border-radius:8px;">Submit Request</button>
                </form>
            </div>
            
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
