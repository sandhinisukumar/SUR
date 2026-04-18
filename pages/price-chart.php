<?php
$page_title = "Price Chart";
require_once '../includes/header.php';
$products = getProducts();
?>

<section class="page-section">
    <h2>Complete Price Chart</h2>
    <?php if (empty($products)): ?>
        <div class="message info">
            ⚠️ Database not initialized. Please run <a href="<?php echo BASE_URL; ?>setup.php">setup.php</a> to create the database.
        </div>
    <?php else: ?>
    <div class="price-chart">
        <table class="price-chart-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Unit Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                    <td>Category <?php echo htmlspecialchars($product['category_id']); ?></td>
                    <td><?php echo htmlspecialchars($product['description']); ?></td>
                    <td class="price"><?php echo formatCurrency($product['price']); ?></td>
                    <td><?php echo $product['stock'] > 0 ? $product['stock'] . ' left' : 'Out of stock'; ?></td>
                    <td><?php echo $product['stock'] > 0 ? '<span style="color: green;">✓ Available</span>' : '<span style="color: red;">Out of Stock</span>'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <div style="margin-top: 30px; padding: 20px; background: #f9f9f9; border-radius: 8px;">
        <h3>Pricing Information</h3>
        <ul>
            <li><strong>Bulk Orders:</strong> 10% off on orders above 50 units</li>
            <li><strong>Wholesale:</strong> 15% off on orders above 100 units</li>
            <li><strong>Corporate Accounts:</strong> Custom pricing available</li>
            <li><strong>Shipping:</strong> Free shipping on orders above ₹500</li>
            <li><strong>Payment Terms:</strong> 30 days net for registered businesses</li>
        </ul>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
