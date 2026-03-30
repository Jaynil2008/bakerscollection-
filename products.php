<?php
require_once 'config/db.php';
include 'includes/header.php';

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if($category_id > 0) {
    $query .= " AND p.category_id = ?";
    $params[] = $category_id;
}
if(!empty($search)) {
    $query .= " AND p.name LIKE ?";
    $params[] = "%$search%";
}
$query .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Fetch categories for filter
$cat_stmt = $pdo->query("SELECT * FROM categories");
$categories = $cat_stmt->fetchAll();
?>

<div class="container mt-4" style="min-height: 60vh;">
    <h1 class="text-center">Our Products</h1>
    
    <div style="background: var(--light); padding: 20px; border-radius: 10px; margin-top: 20px; box-shadow: var(--shadow); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
        <form action="products.php" method="GET" style="display: flex; gap: 10px; flex: 1; max-width: 400px;">
            <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
            <?php if($category_id > 0): ?>
                <input type="hidden" name="category" value="<?= $category_id ?>">
            <?php endif; ?>
            <button type="submit" class="btn">Search</button>
        </form>
        
        <div style="display: flex; gap: 10px; overflow-x: auto; padding-bottom: 5px;">
            <a href="products.php" class="btn <?= ($category_id == 0) ? '' : 'btn-outline' ?>">All</a>
            <?php foreach($categories as $cat): ?>
                <a href="products.php?category=<?= $cat['id'] ?><?= !empty($search)?'&search='.urlencode($search):'' ?>" class="btn <?= ($category_id == $cat['id']) ? '' : 'btn-outline' ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="product-grid" style="margin-top: 40px;">
        <?php if(count($products) > 0): ?>
            <?php foreach($products as $prod): ?>
            <div class="product-card">
                <?php $img = $prod['image_url'] ? 'uploads/'.$prod['image_url'] : 'https://via.placeholder.com/300x200?text=No+Image'; ?>
                <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($prod['name']) ?>">
                <div style="font-size: 14px; color: #777; margin-bottom: 5px;"><?= htmlspecialchars($prod['category_name']) ?></div>
                <h3><?= htmlspecialchars($prod['name']) ?></h3>
                <div class="price">₹<?= number_format($prod['price'], 2) ?></div>
                <a href="product.php?id=<?= $prod['id'] ?>" class="btn">View Details</a>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                <h3>No products found matching your criteria.</h3>
                <a href="products.php" class="btn btn-outline" style="margin-top: 20px;">Clear Filters</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
