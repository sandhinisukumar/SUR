<?php
$page_title = "Home";
require_once 'includes/header.php';
$products = getProducts();
?>

<div class="hero">
    <h1>Welcome to NEERAJ SURGICAL</h1>
    <p>Premium quality surgical equipment and cone devices for medical professionals</p>
    <a href="<?php echo BASE_URL; ?>pages/products.php" class="btn">Shop Now</a>
</div>

<section class="page-section">
    <h2>Featured Products</h2>
    <?php if (empty($products)): ?>
        <div class="message info">
            ⚠️ Database not initialized. Please run <a href="setup.php">setup.php</a> to create the database and load sample products.
        </div>
    <?php else: ?>
    <div class="products-grid">
        <?php 
        $featured = array_slice($products, 0, 6);
        foreach ($featured as $product): 
        ?>
        <div class="product-card">
            <div class="product-image">
                <?php if (!empty($product['image']) && file_exists($product['image'])): ?>
                    <img src="<?php echo BASE_URL . $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                <?php else: ?>
                    <img src="<?php echo BASE_URL; ?>assets/images/logo-ns.svg" alt="Neeraj Surgical" style="width: 100%; height: 100%; object-fit: contain; padding: 30px;">
                <?php endif; ?>
            </div>
            <div class="product-info">
                <div class="product-category"><?php echo htmlspecialchars($product['category_id']); ?></div>
                <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                <div class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 50)); ?>...</div>
                <div class="product-price"><?php echo formatCurrency($product['price']); ?></div>
                <div class="product-stock">Stock: <?php echo $product['stock'] > 0 ? 'Available' : 'Out of Stock'; ?></div>
                <a href="<?php echo BASE_URL; ?>pages/product-detail.php?id=<?php echo $product['product_id']; ?>" class="btn btn-small btn-block">View Details</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

<section class="page-section">
    <h2>Why Choose Us?</h2>
    <ul style="list-style-position: inside; margin-left: 20px;">
        <li>✓ High-quality surgical equipment from trusted manufacturers</li>
        <li>✓ Competitive pricing with bulk discounts available</li>
        <li>✓ Fast and secure delivery</li>
        <li>✓ Expert support and consultation</li>
        <li>✓ Certified and compliant equipment</li>
        <li>✓ Easy returns and warranty support</li>
    </ul>
</section>

<?php require_once 'includes/footer.php'; ?>
