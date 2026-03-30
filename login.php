<?php
require_once 'config/db.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if(empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
include 'includes/header.php';
?>
<div class="container mt-4" style="min-height: 60vh; display: flex; justify-content: center; align-items: center;">
    <div style="background: var(--light); padding: 40px; border-radius: 10px; box-shadow: var(--shadow); width: 100%; max-width: 400px; margin-bottom: 40px;">
        <h2 class="text-center" style="margin-bottom: 20px;">Customer Login</h2>
        <?php if($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        
        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn" style="width: 100%; padding: 12px; font-size: 16px;">Login</button>
        </form>
        <div class="text-center" style="margin-top: 15px; font-size: 14px;">
            Don't have an account? <a href="register.php" style="color: var(--primary); font-weight: 600;">Register here</a>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
