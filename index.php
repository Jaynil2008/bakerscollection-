<?php 
require_once 'config/db.php';
include 'includes/header.php'; 

// Fetch categories
$stmt = $pdo->query("SELECT * FROM categories LIMIT 4");
$categories = $stmt->fetchAll();

// Fetch featured products
$stmt2 = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 4");
$featured_products = $stmt2->fetchAll();
?>
<section class="hero">
    <div class="container">
        <h1>Affordable Baking Supplies</h1>
        <p>Your one-stop shop for premium cake tools, ingredients, and decorations in Surat.</p>
        <a href="products.php" class="btn">Shop Now</a>
    </div>
</section>

<section class="container mt-4">
    <h2 class="text-center">Shop by Category</h2>
    <div class="product-grid">
        <?php foreach($categories as $cat): ?>
        <div class="product-card" style="padding: 40px 20px; background: var(--accent);">
            <h3><?= htmlspecialchars($cat['name']) ?></h3>
            <a href="products.php?category=<?= $cat['id'] ?>" class="btn btn-outline" style="margin-top: 15px;">View</a>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="container mt-4">
    <h2 class="text-center">Featured Products</h2>
    <div class="product-grid">
        <?php foreach($featured_products as $prod): ?>
        <div class="product-card">
            <?php $img = $prod['image_url'] ? 'uploads/'.$prod['image_url'] : 'https://via.placeholder.com/300x200?text=No+Image'; ?>
            <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($prod['name']) ?>">
            <h3><?= htmlspecialchars($prod['name']) ?></h3>
            <div class="price">₹<?= number_format($prod['price'], 2) ?></div>
            <a href="product.php?id=<?= $prod['id'] ?>" class="btn">View Details</a>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
