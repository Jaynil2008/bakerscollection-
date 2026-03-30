<?php
require_once 'config/db.php';

// Initialize cart if not exists
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Cart Actions
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    
    if($action == 'add' && $product_id > 0) {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if(isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    } 
    elseif($action == 'update' && $product_id > 0) {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }
    elseif($action == 'remove' && $product_id > 0) {
        unset($_SESSION['cart'][$product_id]);
    }
    elseif($action == 'clear') {
        $_SESSION['cart'] = [];
    }
    
    // Redirect back to cart page to prevent form resubmission
    header("Location: cart.php");
    exit;
}

include 'includes/header.php';
?>

<div class="container mt-4" style="min-height: 60vh;">
    <h1 class="text-center">Your Shopping Cart</h1>
    
    <div style="margin-top: 30px;">
        <?php if(empty($_SESSION['cart'])): ?>
            <div style="background: var(--light); padding: 50px; text-align: center; border-radius: 10px; box-shadow: var(--shadow);">
                <i class="fa-solid fa-cart-shopping" style="font-size: 48px; color: #ccc; margin-bottom: 20px;"></i>
                <h2>Your cart is currently empty.</h2>
                <a href="products.php" class="btn mt-4">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div style="background: var(--light); padding: 20px; border-radius: 10px; box-shadow: var(--shadow);">
                <table class="table">
                    <thead>
                        <tr>
                            <th width="10%">Image</th>
                            <th width="40%">Product</th>
                            <th width="15%">Price</th>
                            <th width="15%">Quantity</th>
                            <th width="15%">Total</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_price = 0;
                        foreach($_SESSION['cart'] as $pid => $qty): 
                            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                            $stmt->execute([$pid]);
                            $p = $stmt->fetch();
                            if($p):
                                $subtotal = $p['price'] * $qty;
                                $total_price += $subtotal;
                                $img = $p['image_url'] ? 'uploads/'.$p['image_url'] : 'https://via.placeholder.com/50x50';
                        ?>
                        <tr>
                            <td><img src="<?= htmlspecialchars($img) ?>" alt="Product" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;"></td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td>₹<?= number_format($p['price'], 2) ?></td>
                            <td>
                                <form action="cart.php" method="POST" style="display: flex; align-items: center; gap: 5px;">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="product_id" value="<?= $pid ?>">
                                    <input type="number" name="quantity" value="<?= $qty ?>" min="1" class="form-control" style="width: 60px; padding: 5px;">
                                    <button type="submit" class="btn btn-outline" style="padding: 5px 10px;"><i class="fa-solid fa-rotate-right"></i></button>
                                </form>
                            </td>
                            <td style="font-weight: 600;">₹<?= number_format($subtotal, 2) ?></td>
                            <td>
                                <form action="cart.php" method="POST">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?= $pid ?>">
                                    <button type="submit" class="btn" style="background: #dc3545; padding: 5px 10px;"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </tbody>
                </table>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px; padding-top: 20px; border-top: 2px solid #eee;">
                    <form action="cart.php" method="POST">
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn btn-outline" style="border-color: #dc3545; color: #dc3545;">Clear Cart</button>
                    </form>
                    
                    <div style="text-align: right;">
                        <h3 style="margin-bottom: 15px;">Cart Total: <span style="font-size: 32px; color: var(--primary);">₹<?= number_format($total_price, 2) ?></span></h3>
                        
                        <div style="display: flex; gap: 15px; justify-content: flex-end;">
                            <?php 
                            $order_details = "Hello, I would like to place an order for:\n\n";
                            foreach($_SESSION['cart'] as $pid => $qty) {
                                $stmt = $pdo->prepare("SELECT name, price FROM products WHERE id = ?");
                                $stmt->execute([$pid]);
                                $p = $stmt->fetch();
                                if($p) {
                                    $order_details .= "- " . $p['name'] . " x " . $qty . " (₹" . number_format($p['price'] * $qty, 2) . ")\n";
                                }
                            }
                            $order_details .= "\nTotal Amount: ₹" . number_format($total_price, 2);
                            ?>
                            
                            <a href="https://wa.me/919974439123?text=<?= urlencode($order_details) ?>" target="_blank" class="btn" style="background: #25D366; font-size: 16px; padding: 12px 25px;">
                                <i class="fa-brands fa-whatsapp"></i> WhatsApp Order
                            </a>
                            
                            <a href="checkout.php" class="btn" style="font-size: 16px; padding: 12px 25px;">
                                <i class="fa-solid fa-credit-card"></i> Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
