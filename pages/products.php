<?php
$page_title = "Products";
require_once '../includes/header.php';
$products = getProducts();
?>

<section class="page-section">
    <h2>Our Products</h2>
    <?php if (empty($products)): ?>
        <div class="message info">
            ⚠️ No products available. Please run <a href="<?php echo BASE_URL; ?>setup.php">setup.php</a> to initialize the database.
        </div>
    <?php else: ?>
    <div class="products-grid">
        <?php foreach ($products as $product): ?>
        <div class="product-card">
            <div class="product-image">
                <?php if (!empty($product['image']) && file_exists('../' . $product['image'])): ?>
                    <img src="<?php echo BASE_URL . $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                <?php else: ?>
                    <img src="<?php echo BASE_URL; ?>assets/images/logo-ns.svg" alt="Neeraj Surgical" style="width: 100%; height: 100%; object-fit: contain; padding: 30px;">
                <?php endif; ?>
            </div>
            <div class="product-info">
                <div class="product-category">Category <?php echo htmlspecialchars($product['category_id']); ?></div>
                <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                <div class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 60)); ?></div>
                <div class="product-price"><?php echo formatCurrency($product['price']); ?></div>
                <div class="product-stock">Stock: <?php echo $product['stock'] > 0 ? 'Available' : 'Out of Stock'; ?></div>
                <a href="product-detail.php?id=<?php echo $product['product_id']; ?>" class="btn btn-small btn-block">View Details</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<?php require_once '../includes/footer.php'; ?>
