<?php
// Login page logic

// Session
session_start();

// Database
require_once '../config/db.php';

$error = '';

// Form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if fields are not empty
    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        // Check user
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Match passwords
        if ($user && password_verify($password, $user['password'])) {
            // Session storage
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Redirect
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="center-screen" style="background-color: var(--bg-body);">
    <div class="card auth-container" style="padding: 48px; max-width: 440px; box-shadow: var(--shadow-lg);">
        <div style="text-align: center; margin-bottom: 40px;">
            <div class="brand" style="justify-content: center; margin-bottom: 24px; padding: 0;">
                <i class="ph ph-briefcase-metal" style="font-size: 32px; color: var(--blue);"></i>
            </div>
            <div style="font-size: 28px; font-weight: 800; color: var(--text-dark); margin-top: 16px;">Welcome back
            </div>
            <p style="color: var(--text-gray); margin-top: 8px;">Log in to your money tracker</p>
        </div>

        <?php if ($error): ?>
            <div
                style="margin-bottom: 24px; background: var(--danger-bg); border: 1px solid var(--danger); color: var(--danger); padding: 12px; border-radius: var(--radius-md); font-size: 14px; text-align: center;">
                <i class="ph ph-warning-circle" style="vertical-align: middle; margin-right: 8px;"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <div style="position: relative;">
                    <i class="ph ph-envelope-simple"
                        style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="email" name="email" required placeholder="name@company.com"
                        style="padding-left: 42px;">
                </div>
            </div>

            <div class="form-group" style="margin-top: 24px;">
                <label>Password</label>
                <div style="position: relative;">
                    <i class="ph ph-lock-simple"
                        style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="password" name="password" required placeholder="********" style="padding-left: 42px;">
                </div>
            </div>

            <button type="submit" class="btn btn-primary"
                style="width: 100%; padding: 14px; margin-top: 32px; font-weight: 700;">Log In</button>
        </form>

        <div style="margin-top: 32px; text-align: center; font-size: 14px; color: var(--text-gray);">
            New here? <a href="signup.php" style="color: var(--blue); font-weight: 700; text-decoration: none;">Create
                an account</a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>