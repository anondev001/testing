<?php 
$page_title = "Frequently Asked Questions";
require_once 'includes/header.php'; 
?>

    <!-- Page Header -->
    <section class="hero" style="padding-top: 150px; padding-bottom: 80px; text-align: center;">
        <div class="container">
            <h1 style="color: var(--secondary-color);">Frequently Asked <span style="color: var(--accent-color);">Questions</span></h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">Find answers to common questions about cryptocurrency, exchange services, and our mentorship program.</p>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="container" style="padding: 100px 20px;">
        <div class="section-title">
            <h2>Common Inquiries</h2>
            <p class="section-subtitle">Everything you need to know about navigating digital assets securely.</p>
        </div>
        
        <div style="max-width: 800px; margin: 0 auto; display:flex; flex-direction:column; gap:20px;">
            
            <!-- FAQ 1 -->
            <div class="faq-item active" style="background:#fff; border-radius:10px; border:1px solid var(--border-color); overflow:hidden;">
                <div class="faq-header" style="background:var(--bg-light); padding:20px 25px; cursor:pointer; display:flex; justify-content:space-between; align-items:center; font-weight:600;">
                    <span style="font-size:1.1rem;">Is crypto exchange safe with you?</span>
                    <i class="fas fa-chevron-down toggle-icon" style="transition:0.3s;"></i>
                </div>
                <div class="faq-body" style="padding:20px 25px; color:var(--text-muted); display:block; border-top:1px solid var(--border-color);">
                    Yes, entirely. We prioritize strict security measures. When you purchase crypto, it is sent directly to your private cold/hot wallet. When selling, funds are securely dispersed to your selected bank or payment processor securely and rapidly. We don't hold customer keys.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="faq-item" style="background:#fff; border-radius:10px; border:1px solid var(--border-color); overflow:hidden;">
                <div class="faq-header" style="background:var(--bg-light); padding:20px 25px; cursor:pointer; display:flex; justify-content:space-between; align-items:center; font-weight:600;">
                    <span style="font-size:1.1rem;">Do I need prior experience to join the mentorship?</span>
                    <i class="fas fa-chevron-down toggle-icon" style="transition:0.3s;"></i>
                </div>
                <div class="faq-body" style="padding:0; height:0; overflow:hidden; transition:0.3s; color:var(--text-muted);">
                    <div style="padding:20px 25px; border-top:1px solid var(--border-color);">
                        Absolutely not. Our mentorship cohorts are organized by experience levels. If you are an absolute beginner, we start from the very fundamentals—like setting up a secure wallet and understanding how blockchains function.
                    </div>
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="faq-item" style="background:#fff; border-radius:10px; border:1px solid var(--border-color); overflow:hidden;">
                <div class="faq-header" style="background:var(--bg-light); padding:20px 25px; cursor:pointer; display:flex; justify-content:space-between; align-items:center; font-weight:600;">
                    <span style="font-size:1.1rem;">Which cryptocurrencies do you support for exchange?</span>
                    <i class="fas fa-chevron-down toggle-icon" style="transition:0.3s;"></i>
                </div>
                <div class="faq-body" style="padding:0; height:0; overflow:hidden; transition:0.3s; color:var(--text-muted);">
                    <div style="padding:20px 25px; border-top:1px solid var(--border-color);">
                        We work with all top-tier and high-volume liquid assets including Bitcoin (BTC), Ethereum (ETH), Solana (SOL), and stablecoins like USDT and USDC. For specific token availability, please initiate a transfer request.
                    </div>
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="faq-item" style="background:#fff; border-radius:10px; border:1px solid var(--border-color); overflow:hidden;">
                <div class="faq-header" style="background:var(--bg-light); padding:20px 25px; cursor:pointer; display:flex; justify-content:space-between; align-items:center; font-weight:600;">
                    <span style="font-size:1.1rem;">How long does a typical transaction take?</span>
                    <i class="fas fa-chevron-down toggle-icon" style="transition:0.3s;"></i>
                </div>
                <div class="faq-body" style="padding:0; height:0; overflow:hidden; transition:0.3s; color:var(--text-muted);">
                    <div style="padding:20px 25px; border-top:1px solid var(--border-color);">
                        Most straightforward exchange transactions are fulfilled within 10-15 minutes of payment confirmation, depending strictly on the blockchain's network congestion at the time of transfer. 
                    </div>
                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="faq-item" style="background:#fff; border-radius:10px; border:1px solid var(--border-color); overflow:hidden;">
                <div class="faq-header" style="background:var(--bg-light); padding:20px 25px; cursor:pointer; display:flex; justify-content:space-between; align-items:center; font-weight:600;">
                    <span style="font-size:1.1rem;">Do you manage users' portfolios?</span>
                    <i class="fas fa-chevron-down toggle-icon" style="transition:0.3s;"></i>
                </div>
                <div class="faq-body" style="padding:0; height:0; overflow:hidden; transition:0.3s; color:var(--text-muted);">
                    <div style="padding:20px 25px; border-top:1px solid var(--border-color);">
                        No. We believe in self-custody ("Not your keys, not your crypto"). We educate you on how to manage your own portfolio, allocate risk, and keep your seed phrases secure. We do not hold or manage customer funds long-term.
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Support CTA -->
    <div style="text-align: center; padding: 0 20px 100px;">
        <h4 style="margin-bottom: 20px;">Still have questions?</h4>
        <a href="/CRYPTO/contact.php" class="btn btn-primary">Contact Support</a>
    </div>

<style>
/* Small inline fix for FAQ toggling until fully integrated in main.js */
.faq-body { transition: height 0.3s ease; }
.faq-item:not(.active) .faq-body { display: none; }
.faq-item.active .toggle-icon { transform: rotate(180deg); }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const header = item.querySelector('.faq-header');
        header.addEventListener('click', () => {
            const isActive = item.classList.contains('active');
            faqItems.forEach(faq => {
                faq.classList.remove('active');
                faq.querySelector('.faq-body').style.display = 'none';
            });
            if (!isActive) {
                item.classList.add('active');
                item.querySelector('.faq-body').style.display = 'block';
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
