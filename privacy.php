<?php 
$page_title = "Privacy Policy";
require_once 'includes/header.php'; 
?>

    <section class="hero" style="padding-top: 150px; padding-bottom: 80px; text-align: center;">
        <div class="container">
            <h1 style="color: var(--secondary-color);">Privacy <span style="color: var(--accent-color);">Policy</span></h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">How we collect, use, and handle your data and privacy securely on this platform.</p>
        </div>
    </section>

    <section class="container" style="padding: 100px 20px;">
        <div style="background:#fff; padding:50px; border-radius:15px; box-shadow:var(--shadow-sm); max-width:900px; margin:0 auto; line-height:1.8;">
            
            <p style="color:var(--text-muted); font-size:0.95rem; margin-bottom:30px;">Last Updated: <?php echo date("F d, Y"); ?></p>

            <h3 style="margin:30px 0 15px;">Information Collection</h3>
            <p style="color:var(--text-muted);">We collect information to provide better services to our users. The types of personal information we collect include:
            <ul style="color:var(--text-muted); padding-left:20px; margin-top:10px;">
                <li>Names, email addresses, phone numbers, and communication logs submitted via contact or mentorship forms.</li>
                <li>Wallet addresses shared during exchange requests.</li>
                <li>Registration information like passwords (which are securely hashed).</li>
            </ul></p>

            <h3 style="margin:30px 0 15px;">How we use your Information</h3>
            <p style="color:var(--text-muted);">Your information is strictly used to fulfill the services you request, whether that involves reserving a spot in our mentorship cohorts, responding to customer service queries, or arranging cross-chain exchange and P2P transfers. We do not sell your personal data to non-affiliated third parties for marketing purposes.</p>

            <h3 style="margin:30px 0 15px;">Security of Data</h3>
            <p style="color:var(--text-muted);">The security of your data is of absolute importance. While no method of transmission over the Internet is 100% secure, we use robust organizational and technical measures—such as password hashing and database encapsulation—to protect your personal information.</p>

            <h3 style="margin:30px 0 15px;">Blockchain Transparency</h3>
            <p style="color:var(--text-muted);">Please note that any transaction made on a public blockchain (like Bitcoin or Ethereum) is public by nature. While we protect the information you give us on this website, any wallet address you interact with during an exchange will be visible on its respective block explorer.</p>

        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
