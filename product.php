<?php
require_once 'config/db.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if(!$product) {
    echo "<div class='container mt-4' style='min-height: 60vh;'><h2 class='text-center'>Product not found.</h2><div class='text-center mt-4'><a href='products.php' class='btn'>Back to Shop</a></div></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="container mt-4" style="min-height: 60vh;">
    <a href="products.php" class="btn btn-outline" style="margin-bottom: 20px;"><i class="fa-solid fa-arrow-left"></i> Back to Products</a>
    
    <div style="background: var(--light); padding: 40px; border-radius: 10px; box-shadow: var(--shadow); display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
        <div>
            <?php $img = $product['image_url'] ? 'uploads/'.$product['image_url'] : 'https://via.placeholder.com/600x400?text=No+Image'; ?>
            <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; border-radius: 10px; object-fit: cover;">
        </div>
        <div>
            <div style="color: var(--primary); font-weight: 500; margin-bottom: 10px;"><?= htmlspecialchars($product['category_name']) ?></div>
            <h1 style="margin-bottom: 15px; font-size: 36px;"><?= htmlspecialchars($product['name']) ?></h1>
            <div style="font-size: 28px; color: var(--primary); font-weight: 700; margin-bottom: 20px;">
                ₹<?= number_format($product['price'], 2) ?>
            </div>
            
            <p style="font-size: 16px; line-height: 1.8; color: #555; margin-bottom: 30px;">
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </p>
            
            <form action="cart.php" method="POST" style="display: flex; gap: 15px; margin-bottom: 20px;">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <input type="number" name="quantity" value="1" min="1" class="form-control" style="width: 80px; text-align: center;">
                <button type="submit" class="btn" style="flex: 1;"><i class="fa-solid fa-cart-shopping"></i> Add to Cart</button>
            </form>
            
            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd;">
                <?php 
                $wa_msg = "Hello! I am interested in your product: " . $product['name'] . " (Price: ₹" . number_format($product['price'], 2) . "). Can you provide more details?";
                ?>
                <a href="https://wa.me/919974439123?text=<?= urlencode($wa_msg) ?>" target="_blank" class="btn" style="width: 100%; text-align: center; background: #25D366;">
                    <i class="fa-brands fa-whatsapp"></i> Inquire on WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
