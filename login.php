<?php 
require_once __DIR__ . '/config.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id, full_name, password_hash, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];
        header('Location: index.php');
        exit;
    } else {
        $msg = "<div style='color:red; margin-bottom:15px;'>Invalid email or password.</div>";
    }
}

$page_title = "Login";
require_once 'includes/header.php'; 
?>

    <section style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--bg-light); padding: 100px 20px;">
        <div style="background: #fff; padding: 40px; border-radius: 15px; box-shadow: var(--shadow-md); width: 100%; max-width: 450px;">
            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="color: var(--primary-color);">Welcome Back</h2>
                <p style="color: var(--text-muted);">Please login to your account</p>
            </div>
            
            <?php echo $msg; ?>
            
            <form method="POST" action="">
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Email Address</label>
                    <input type="email" name="email" required style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Password</label>
                    <input type="password" name="password" required style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                    <label style="display:flex; align-items:center; gap:8px;">
                        <input type="checkbox"> Remember me
                    </label>
                    <a href="#" style="color:var(--accent-color); font-weight:600; font-size:0.95rem;">Forgot Password?</a>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; padding:15px; border-radius:8px; font-size:1.1rem;">Login</button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <p style="color:var(--text-muted);">Don't have an account? <a href="/CRYPTO/register.php" style="color:var(--accent-color); font-weight:600;">Create one</a></p>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
