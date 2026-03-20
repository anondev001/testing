<?php 
$page_title = "User Dashboard";
require_once 'includes/header.php'; 

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

    <section class="bg-primary" style="padding-top: 150px; padding-bottom: 80px; text-align: center;">
        <div class="container">
            <h1 style="color: var(--secondary-color);">My <span style="color: var(--accent-color);">Dashboard</span></h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">Welcome back, <?php echo htmlspecialchars($user['full_name']); ?>.</p>
        </div>
    </section>

    <section class="container" style="padding: 100px 20px; min-height: 50vh;">
        <div style="display: grid; grid-template-columns: 250px 1fr; gap: 40px;">
            
            <!-- Sidebar -->
            <div style="background: #fff; padding: 30px 20px; border-radius: 15px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); height: fit-content;">
                <ul style="list-style: none;">
                    <li style="margin-bottom: 15px;"><a href="#" style="color: var(--primary-color); font-weight: 600; display: block; padding: 10px; background: var(--bg-light); border-radius: 8px;"><i class="fas fa-home" style="width:25px;"></i> Overview</a></li>
                    <li style="margin-bottom: 15px;"><a href="#" style="color: var(--text-muted); font-weight: 500; display: block; padding: 10px;"><i class="fas fa-shopping-cart" style="width:25px;"></i> My Transactions</a></li>
                    <li style="margin-bottom: 15px;"><a href="#" style="color: var(--text-muted); font-weight: 500; display: block; padding: 10px;"><i class="fas fa-graduation-cap" style="width:25px;"></i> My Mentorship</a></li>
                    <li style="margin-bottom: 15px;"><a href="/CRYPTO/logout.php" style="color: #dc3545; font-weight: 500; display: block; padding: 10px;"><i class="fas fa-sign-out-alt" style="width:25px;"></i> Logout</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div style="background: #fff; padding: 40px; border-radius: 15px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color);">
                <h3 style="margin-bottom: 30px;">Account Overview</h3>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
                    <div style="padding: 20px; background: var(--bg-light); border-radius: 10px; border-left: 4px solid var(--accent-color);">
                        <p style="color: var(--text-muted); font-size: 0.9rem; font-weight: 600; text-transform: uppercase;">Active Services</p>
                        <h2 style="margin: 10px 0; color: var(--primary-color);">0</h2>
                    </div>
                    <div style="padding: 20px; background: var(--bg-light); border-radius: 10px; border-left: 4px solid var(--accent-color);">
                        <p style="color: var(--text-muted); font-size: 0.9rem; font-weight: 600; text-transform: uppercase;">Mentorship Status</p>
                        <h2 style="margin: 10px 0; color: var(--primary-color); font-size: 1.2rem;">Not Started</h2>
                    </div>
                </div>

                <div style="padding: 20px; background: rgba(0, 229, 255, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <h4 style="color: var(--primary-color); margin-bottom: 5px;">Ready to start trading securely?</h4>
                        <p style="color: var(--text-main); font-size: 0.95rem;">Request a new transaction or enroll in a mentorship cohort today.</p>
                    </div>
                    <div>
                        <a href="/CRYPTO/services.php" class="btn btn-primary btn-sm">View Services</a>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
