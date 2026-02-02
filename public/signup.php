<?php
// Signup page logic

// Start the session
session_start();

// Database

$error = '';

// Form handle
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Make sure all fields are filled
    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        // Check duplicate email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "This email is already registered.";
        } else {
            // Password hashing and insertion
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");

            if ($stmt->execute([$username, $email, $hashed])) {
                // Redirect to login
                $_SESSION['success'] = "Account created.";
                header("Location: login.php");
                exit;
            } else {
                $error = "Something went wrong. Please try again.";
            }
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
            <div style="font-size: 28px; font-weight: 800; color: var(--text-dark); margin-top: 16px;">Join MeroKhata
            </div>
            <p style="color: var(--text-gray); margin-top: 8px;">Start tracking your money today</p>
        </div>

        <?php if ($error): ?>
            <div
                style="margin-bottom: 24px; background: var(--danger-bg); border: 1px solid var(--danger); color: var(--danger); padding: 12px; border-radius: var(--radius-md); font-size: 14px; text-align: center;">
                <i class="ph ph-warning-circle" style="vertical-align: middle; margin-right: 8px;"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="signup.php" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <div style="position: relative;">
                    <i class="ph ph-user"
                        style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="text" name="username" required placeholder="John Doe" style="padding-left: 42px;">
                </div>
            </div>

            <div class="form-group" style="margin-top: 24px;">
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
                style="width: 100%; padding: 14px; margin-top: 32px; font-weight: 700;">Create Account</button>
        </form>

        <div style="margin-top: 40px; font-size: 14px; text-align: center; color: var(--text-secondary);">
            Already have an account? <a href="login.php"
                style="color: var(--primary); font-weight: 700; text-decoration: none;">Log in</a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>