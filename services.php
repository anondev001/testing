<?php 
$page_title = "My Services";
require_once 'includes/header.php'; 
?>

    <!-- Page Header -->
    <section class="hero" style="padding-top: 150px; padding-bottom: 80px; text-align: center;">
        <div class="container">
            <h1 style="color: var(--secondary-color);">Premium <span style="color: var(--accent-color);">Services</span></h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">From beginner mentorship to rapid digital asset exchange—everything you need in the crypto space in one place.</p>
        </div>
    </section>

    <!-- Services Detailed -->
    <section class="container" style="padding: 100px 20px;">
        <div class="section-title">
            <h2>What I Offer</h2>
            <p class="section-subtitle">Secure, fast, and reliable guidance every step of the way.</p>
        </div>
        
        <div style="display: flex; flex-direction: column; gap: 60px;">
            <!-- Service: Buy Crypto -->
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px; background: #fff; padding: 40px; border-radius: 15px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); align-items:center;">
                <div style="text-align: center;">
                    <i class="fab fa-bitcoin" style="font-size: 5rem; color: var(--primary-color);"></i>
                </div>
                <div>
                    <h3>Buy Cryptocurrency</h3>
                    <p style="color: var(--text-muted); margin-bottom: 15px;">Instantly purchase Bitcoin, Ethereum, USDT, and more with highly competitive rates. Avoid complex centralized exchange limitations.</p>
                    <ul style="list-style: none; margin-bottom: 20px; color: var(--text-muted);">
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> Instant wallet transfer</li>
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> Bank transfers & local payment methods accepted</li>
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> 100% Secure transactions</li>
                    </ul>
                    <a href="/CRYPTO/contact.php?service=buy" class="btn btn-primary btn-sm">Request to Buy</a>
                </div>
            </div>

            <!-- Service: Sell Crypto -->
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px; background: #fff; padding: 40px; border-radius: 15px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); align-items:center;">
                <div style="text-align: center;">
                    <i class="fas fa-wallet" style="font-size: 5rem; color: var(--primary-color);"></i>
                </div>
                <div>
                    <h3>Sell Cryptocurrency</h3>
                    <p style="color: var(--text-muted); margin-bottom: 15px;">Convert your active digital assets directly into your local bank account safely and swiftly.</p>
                    <ul style="list-style: none; margin-bottom: 20px; color: var(--text-muted);">
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> Rapid fiat disbursement</li>
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> Excellent market rates</li>
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> P2P Security</li>
                    </ul>
                    <a href="/CRYPTO/contact.php?service=sell" class="btn btn-primary btn-sm">Request to Sell</a>
                </div>
            </div>

            <!-- Service: Crypto Exchange -->
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px; background: #fff; padding: 40px; border-radius: 15px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); align-items:center;">
                <div style="text-align: center;">
                    <i class="fas fa-exchange-alt" style="font-size: 5rem; color: var(--primary-color);"></i>
                </div>
                <div>
                    <h3>Crypto Exchange</h3>
                    <p style="color: var(--text-muted); margin-bottom: 15px;">Swap seamlessly between blockchains without getting stuck in high gas-fee traps or central liquidity pools.</p>
                    <ul style="list-style: none; margin-bottom: 20px; color: var(--text-muted);">
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> Cross-chain swaps</li>
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> Minimal slippage</li>
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> High volume support</li>
                    </ul>
                    <a href="/CRYPTO/contact.php?service=exchange" class="btn btn-primary btn-sm">Exchange Crypto</a>
                </div>
            </div>

            <!-- Service: Crypto Mentorship & Training -->
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px; background: #fff; padding: 40px; border-radius: 15px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); align-items:center;">
                <div style="text-align: center;">
                    <i class="fas fa-graduation-cap" style="font-size: 5rem; color: var(--primary-color);"></i>
                </div>
                <div>
                    <h3>Mentorship & Student Training</h3>
                    <p style="color: var(--text-muted); margin-bottom: 15px;">Whether you're starting from zero or need advanced risk management tactics. Let's learn to invest wisely.</p>
                    <ul style="list-style: none; margin-bottom: 20px; color: var(--text-muted);">
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> Understand blockchain basics practically</li>
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> Portfolio allocation strategies</li>
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> Private student cohort access</li>
                    </ul>
                    <a href="/CRYPTO/mentorship.php" class="btn btn-outline" style="color: var(--primary-color); border-color: var(--primary-color);">View Mentorship Details</a>
                </div>
            </div>
            
            <!-- Service: Consultation -->
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px; background: #fff; padding: 40px; border-radius: 15px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); align-items:center;">
                <div style="text-align: center;">
                    <i class="fas fa-comments" style="font-size: 5rem; color: var(--primary-color);"></i>
                </div>
                <div>
                    <h3>1-ON-1 Consultation</h3>
                    <p style="color: var(--text-muted); margin-bottom: 15px;">Have questions about integrating crypto into your business? Need to review an ICO or recover keys? Book a call.</p>
                    <ul style="list-style: none; margin-bottom: 20px; color: var(--text-muted);">
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> 60-Minute Zoom Calls</li>
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> Business Integration Advice</li>
                        <li><i class="fas fa-check" style="color: var(--accent-color); margin-right: 10px;"></i> Security Audit of Wallets</li>
                    </ul>
                    <a href="/CRYPTO/contact.php?service=consultation" class="btn btn-primary btn-sm">Book Consultation</a>
                </div>
            </div>
            
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
