<?php
$page_title = "Product Details";
require_once '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$product = getProductById($_GET['id']);

if (!$product) {
    echo "<div class='page-section'><p>Product not found.</p></div>";
    require_once '../includes/footer.php';
    exit();
}

$success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quantity = (int)$_POST['quantity'];
    if ($quantity > 0 && $quantity <= $product['stock']) {
        addToCart($product['product_id'], $quantity);
        $success = true;
    }
}
?>

<?php if ($success): ?>
    <div class="message success">✓ Product added to cart successfully!</div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
    <div>
        <div class="product-image" style="height: 400px; font-size: 96px;">
            <?php if (!empty($product['image']) && file_exists('../' . $product['image'])): ?>
                <img src="<?php echo BASE_URL . $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: contain; border-radius: 8px;">
            <?php else: ?>
                <img src="<?php echo BASE_URL; ?>assets/images/logo-ns.svg" alt="Neeraj Surgical" style="width: 100%; height: 100%; object-fit: contain; padding: 30px;">
            <?php endif; ?>
        </div>
    </div>
    <div>
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <div class="product-category">Category <?php echo htmlspecialchars($product['category_id']); ?></div>
        
        <div style="margin: 20px 0; padding: 20px; background: #f9f9f9; border-radius: 8px;">
            <div class="product-price"><?php echo formatCurrency($product['price']); ?></div>
            <div class="product-stock" style="font-size: 16px; margin-top: 10px;">
                <?php echo $product['stock'] > 0 ? "In Stock: " . $product['stock'] . " units" : "Out of Stock"; ?>
            </div>
        </div>

        <div style="margin: 30px 0;">
            <h3>Description</h3>
            <p><?php echo htmlspecialchars($product['description']); ?></p>
        </div>

        <?php if ($product['stock'] > 0): ?>
        <form method="POST" style="margin: 30px 0;">
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" min="1" max="<?php echo $product['stock']; ?>" value="1" required>
            </div>
            <button type="submit" class="btn btn-block">Add to Cart</button>
        </form>
        <?php else: ?>
        <div class="message error">This product is currently out of stock.</div>
        <?php endif; ?>

        <a href="products.php" class="btn btn-secondary btn-block" style="margin-top: 10px;">← Back to Products</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
