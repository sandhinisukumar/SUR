<?php
$page_title = "Order Details";
require_once '../includes/header.php';
requireLogin();

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = (int)$_GET['id'];
$order_items = getOrderDetails($order_id);

if (empty($order_items)) {
    echo "<div class='page-section'><p>Order not found.</p></div>";
    require_once '../includes/footer.php';
    exit();
}

$order = $order_items[0];
?>

<section class="page-section">
    <h2>Order #<?php echo $order['order_id']; ?></h2>
    
    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <p><strong>Order Date:</strong> <?php echo date('F d, Y', strtotime($order['order_date'])); ?></p>
                <p><strong>Ordered By:</strong> <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
            </div>
            <div>
                <p><strong>Status:</strong> <span style="padding: 5px 10px; background: #d4edda; color: #155724; border-radius: 4px;">✓ <?php echo ucfirst($order['status']); ?></span></p>
            </div>
        </div>
    </div>

    <h3>Order Items</h3>
    <table class="cart-table" style="margin-bottom: 30px;">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total = 0;
            foreach ($order_items as $item): 
                $item_total = $item['quantity'] * $item['price'];
                $total = $order['total'];
            ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo formatCurrency($item['price']); ?></td>
                <td><?php echo formatCurrency($item_total); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="cart-summary" style="max-width: 300px;">
        <div class="summary-row total">
            <span>Order Total:</span>
            <span><?php echo formatCurrency($total); ?></span>
        </div>
    </div>

    <a href="orders.php" class="btn" style="margin-top: 30px;">← Back to Orders</a>
</section>

<?php require_once '../includes/footer.php'; ?>
