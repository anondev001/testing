<?php 
$page_title = "Terms & Conditions";
require_once 'includes/header.php'; 
?>

    <section class="hero" style="padding-top: 150px; padding-bottom: 80px; text-align: center;">
        <div class="container">
            <h1 style="color: var(--secondary-color);">Terms and <span style="color: var(--accent-color);">Conditions</span></h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">Please read these terms carefully before utilizing our services or accessing our platform.</p>
        </div>
    </section>

    <section class="container" style="padding: 100px 20px;">
        <div style="background:#fff; padding:50px; border-radius:15px; box-shadow:var(--shadow-sm); max-width:900px; margin:0 auto; line-height:1.8;">
            
            <p style="color:var(--text-muted); font-size:0.95rem; margin-bottom:30px;">Last Updated: <?php echo date("F d, Y"); ?></p>

            <h3 style="margin:30px 0 15px;">1. Agreement to Terms</h3>
            <p style="color:var(--text-muted);">By accessing or using the Crypto Expert website, exchange services, or mentorship courses, you agree to be bound by these Terms. If you disagree with any part of the terms, then you may not access the Service.</p>

            <h3 style="margin:30px 0 15px;">2. Mentorship and Educational Purposes</h3>
            <p style="color:var(--text-muted);">All materials provided under the "Mentorship", "Student Training", and "Consultation" programs are strictly for educational purposes. We do not provide licensed financial advice. Cryptocurrency is a highly volatile asset class, and any decisions you make based on the education provided are strictly at your own financial risk.</p>

            <h3 style="margin:30px 0 15px;">3. Exchange Services and Liability</h3>
            <p style="color:var(--text-muted);">When participating in "Buy", "Sell", or "Crypto Exchange" transactions:<br>
                - We are not responsible for incorrectly entered wallet addresses provided by the client.<br>
                - All transactions are final once confirmed on the blockchain and cannot be reversed by network principle.<br>
                - Market rates fluctuate rapidly. Rates are only locked in once an explicit agreement/invoice confirmation is exchanged during a 1-on-1 desk transaction.
            </p>

            <h3 style="margin:30px 0 15px;">4. Self-Custody Understanding</h3>
            <p style="color:var(--text-muted);">We are a non-custodial service when it operates outside of the brief exchange settlement window. Users are required to have their own hardware or software wallets. We will never ask for your seed phrases or private keys. Any party contacting you claiming to be us and asking for these items is a scammer.</p>

            <h3 style="margin:30px 0 15px;">5. Account Registration</h3>
            <p style="color:var(--text-muted);">When you create an account with us, you must provide us with information that is accurate, complete, and current at all times. Failure to do so constitutes a breach of the Terms, which may result in immediate termination of your account on our Service.</p>

        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
