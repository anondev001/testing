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
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $msg = "<div style='color:red; margin-bottom:15px;'>Passwords do not match.</div>";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $msg = "<div style='color:red; margin-bottom:15px;'>Email is already registered.</div>";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password_hash) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $phone, $hash])) {
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['user_name'] = $name;
                $_SESSION['user_role'] = 'user';
                header('Location: index.php');
                exit;
            } else {
                $msg = "<div style='color:red; margin-bottom:15px;'>Server error. Try again.</div>";
            }
        }
    }
}

$page_title = "Register";
require_once 'includes/header.php'; 
?>

    <section style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--bg-light); padding: 100px 20px;">
        <div style="background: #fff; padding: 40px; border-radius: 15px; box-shadow: var(--shadow-md); width: 100%; max-width: 500px;">
            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="color: var(--primary-color);">Create Account</h2>
                <p style="color: var(--text-muted);">Join our trusted crypto platform</p>
            </div>
            
            <?php echo $msg; ?>
            
            <form method="POST" action="">
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Full Name</label>
                    <input type="text" name="full_name" required style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Email Address</label>
                    <input type="email" name="email" required style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Phone Number</label>
                    <input type="text" name="phone" style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Password</label>
                    <input type="password" name="password" required style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600;">Confirm Password</label>
                    <input type="password" name="confirm_password" required style="width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px;">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; padding:15px; border-radius:8px; font-size:1.1rem;">Register</button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <p style="color:var(--text-muted);">Already have an account? <a href="/CRYPTO/login.php" style="color:var(--accent-color); font-weight:600;">Login here</a></p>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
