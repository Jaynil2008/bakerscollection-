<?php
require_once 'config/db.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if(empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->fetch()) {
            $error = "Email already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if($stmt->execute([$name, $email, $hashed])) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
include 'includes/header.php';
?>
<div class="container mt-4" style="min-height: 60vh; display: flex; justify-content: center; align-items: center;">
    <div style="background: var(--light); padding: 40px; border-radius: 10px; box-shadow: var(--shadow); width: 100%; max-width: 400px; margin-bottom: 40px;">
        <h2 class="text-center" style="margin-bottom: 20px;">Create Account</h2>
        <?php if($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        <?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        
        <form action="register.php" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn" style="width: 100%; padding: 12px; font-size: 16px;">Register</button>
        </form>
        <div class="text-center" style="margin-top: 15px; font-size: 14px;">
            Already have an account? <a href="login.php" style="color: var(--primary); font-weight: 600;">Login here</a>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
