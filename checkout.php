<?php
require_once 'config/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if($_SERVER['REQUEST_METHOD'] !== 'POST' && empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$error = '';
$success = '';

// Calculate total
$total_price = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $pid => $qty) {
        $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $p = $stmt->fetch();
        if($p) {
            $total_price += $p['price'] * $qty;
        }
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment_method = $_POST['payment_method'] ?? 'Cash on Delivery';
    
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    if(empty($name) || empty($phone) || empty($address)) {
        $error = "Please fill all required fields.";
    } else {
        try {
            $pdo->beginTransaction();
            
            // Insert Order
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, email, phone, address, payment_method, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $name, $email, $phone, $address, $payment_method, $total_price]);
            $order_id = $pdo->lastInsertId();
            
            // Insert Order Items
            $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach($_SESSION['cart'] as $pid => $qty) {
                // Get price again just to be safe
                $p_stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
                $p_stmt->execute([$pid]);
                $p = $p_stmt->fetch();
                if($p) {
                    $item_stmt->execute([$order_id, $pid, $qty, $p['price']]);
                }
            }
            
            $pdo->commit();
            
            // Clear cart
            $_SESSION['cart'] = [];
            $success = "Order placed successfully! Your order ID is #$order_id.";
            
        } catch(Exception $e) {
            $pdo->rollBack();
            $error = "Failed to place order. Please try again. " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>
<div class="container mt-4" style="min-height: 60vh;">
    <h1 class="text-center">Checkout</h1>
    
    <?php if($success): ?>
        <div style="background: var(--light); padding: 50px; border-radius: 10px; box-shadow: var(--shadow); margin-top: 30px; text-align: center;">
            <i class="fa-solid fa-circle-check" style="color: #28a745; font-size: 64px; margin-bottom: 20px;"></i>
            <h2 style="color: #28a745;"><?= $success ?></h2>
            <p class="mt-2" style="font-size: 18px;">Thank you for shopping with Baker's Collection. We will contact you shortly to confirm your order.</p>
            <a href="products.php" class="btn mt-4">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 30px;">
            <div style="background: var(--light); padding: 30px; border-radius: 10px; box-shadow: var(--shadow);">
                <h3>Billing & Shipping Details</h3>
                <?php if($error): ?><div class="alert alert-error mt-2"><?= $error ?></div><?php endif; ?>
                
                <form action="checkout.php" method="POST" style="margin-top: 20px;">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" class="form-control" value="<?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Complete Shipping Address *</label>
                        <textarea name="address" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="Cash on Delivery">Cash on Delivery (COD)</option>
                            <option value="Online Payment">Online Payment (Mock)</option>
                        </select>
                    </div>
                    <input type="hidden" name="place_order" value="1">
                    <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 18px; margin-top: 10px;">Place Order</button>
                    <a href="cart.php" class="btn btn-outline mt-2" style="width: 100%; text-align: center; display: block; padding: 10px;">Back to Cart</a>
                </form>
            </div>
            
            <div style="background: var(--light); padding: 30px; border-radius: 10px; box-shadow: var(--shadow); height: fit-content;">
                <h3>Order Summary</h3>
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                    <?php if(isset($_SESSION['cart'])): 
                        foreach($_SESSION['cart'] as $pid => $qty): 
                            $stmt = $pdo->prepare("SELECT name, price FROM products WHERE id = ?");
                            $stmt->execute([$pid]);
                            $p = $stmt->fetch();
                            if($p):
                    ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span><?= htmlspecialchars($p['name']) ?> x <?= $qty ?></span>
                        <span>₹<?= number_format($p['price'] * $qty, 2) ?></span>
                    </div>
                    <?php endif; endforeach; endif;?>
                </div>
                <div style="display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 2px solid #ddd; font-weight: 700; font-size: 20px;">
                    <span>Total</span>
                    <span style="color: var(--primary);">₹<?= number_format($total_price, 2) ?></span>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
