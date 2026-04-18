<?php
$page_title = "Order Tracking";
require_once '../includes/header.php';
requireLogin();

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Get order details
$sql = "SELECT o.*, u.name, u.email 
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        WHERE o.order_id = $order_id AND o.user_id = " . $_SESSION['user_id'];
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo "<div class='page-section'><p>Order not found or you don't have access to this order.</p></div>";
    require_once '../includes/footer.php';
    exit();
}

$order = $result->fetch_assoc();

// Get tracking history
$tracking_sql = "SELECT * FROM order_tracking WHERE order_id = $order_id ORDER BY status_date ASC";
$tracking_result = $conn->query($tracking_sql);
$tracking_history = $tracking_result ? $tracking_result->fetch_all(MYSQLI_ASSOC) : [];

// Get order items
$items_sql = "SELECT oi.*, p.name FROM order_items oi 
              JOIN products p ON oi.product_id = p.product_id 
              WHERE oi.order_id = $order_id";
$items_result = $conn->query($items_sql);
$order_items = $items_result ? $items_result->fetch_all(MYSQLI_ASSOC) : [];

// Status progression
$statuses = ['placed', 'accepted', 'processing', 'dispatched', 'shipped', 'delivered'];
$status_icons = [
    'placed' => '📋',
    'accepted' => '✅',
    'processing' => '⚙️',
    'dispatched' => '📦',
    'shipped' => '🚚',
    'delivered' => '✓'
];
$status_labels = [
    'placed' => 'Order Placed',
    'accepted' => 'Accepted',
    'processing' => 'Processing',
    'dispatched' => 'Dispatched',
    'shipped' => 'Shipped',
    'delivered' => 'Delivered'
];

$current_status_index = array_search($order['status'], $statuses);
?>

<section class="page-section">
    <h2>Order Tracking #<?php echo $order_id; ?></h2>
    
    <div style="background: #f8f9fa; padding: 20px; border-radius: 12px; margin-bottom: 30px;">
        <p><strong>Order Date:</strong> <?php echo date('M d, Y g:i A', strtotime($order['order_date'])); ?></p>
        <p><strong>Order Total:</strong> <span style="font-size: 20px; color: #27ae60; font-weight: bold;"><?php echo formatCurrency($order['total']); ?></span></p>
        <?php if (isset($order['tracking_number']) && $order['tracking_number']): ?>
            <p><strong>Tracking Number:</strong> <span style="font-family: monospace; background: white; padding: 8px 12px; border-radius: 6px; font-weight: 600;"><?php echo htmlspecialchars($order['tracking_number']); ?></span></p>
        <?php endif; ?>
    </div>

    <!-- Status Timeline -->
    <div style="margin: 40px 0;">
        <h3 style="margin-bottom: 25px;">📍 Delivery Timeline</h3>
        
        <div style="position: relative; padding: 20px 0;">
            <?php foreach ($statuses as $index => $status): ?>
            <?php 
            $is_completed = $index <= $current_status_index || $order['status'] === 'delivered';
            $is_current = $index === $current_status_index;
            $completion_date = '';
            
            if ($status === 'dispatched' && isset($order['dispatched_at']) && $order['dispatched_at']) {
                $completion_date = date('M d, Y g:i A', strtotime($order['dispatched_at']));
            } elseif ($status === 'shipped' && isset($order['shipped_at']) && $order['shipped_at']) {
                $completion_date = date('M d, Y g:i A', strtotime($order['shipped_at']));
            } elseif ($status === 'delivered' && isset($order['delivered_at']) && $order['delivered_at']) {
                $completion_date = date('M d, Y g:i A', strtotime($order['delivered_at']));
            }
            ?>
            <div style="display: flex; margin-bottom: 25px; position: relative;">
                <!-- Timeline line connector -->
                <?php if ($index < count($statuses) - 1): ?>
                <div style="position: absolute; left: 25px; top: 50px; width: 2px; height: 60px; background: <?php echo $is_completed ? '#27ae60' : '#ddd'; ?>; z-index: 0;"></div>
                <?php endif; ?>
                
                <!-- Status circle -->
                <div style="width: 50px; height: 50px; border-radius: 50%; background: <?php echo $is_completed ? '#27ae60' : '#e9ecef'; ?>; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0; z-index: 2;">
                    <?php 
                    if ($is_completed && $status !== 'placed') {
                        echo '✓';
                    } else {
                        echo $status_icons[$status];
                    }
                    ?>
                </div>
                
                <!-- Status text -->
                <div style="margin-left: 20px; flex: 1;">
                    <h4 style="margin: 0 0 5px 0; color: <?php echo $is_current ? '#27ae60' : '#2c3e50'; ?>; font-weight: <?php echo $is_completed ? '700' : '500'; ?>">
                        <?php echo $status_labels[$status]; ?>
                    </h4>
                    <?php if ($completion_date): ?>
                        <p style="margin: 5px 0; color: #7f8c8d; font-size: 14px;">
                            <?php echo $completion_date; ?>
                        </p>
                    <?php elseif ($is_current && $status !== 'placed'): ?>
                        <p style="margin: 5px 0; color: #ff9800; font-size: 14px; font-weight: 500;">
                            ⏳ Currently in progress...
                        </p>
                    <?php else: ?>
                        <p style="margin: 5px 0; color: #95a5a6; font-size: 14px;">
                            Pending
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Order Items -->
    <h3 style="margin-top: 40px; margin-bottom: 20px;">📦 Order Items</h3>
    <table class="cart-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order_items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo formatCurrency($item['price']); ?></td>
                <td><?php echo formatCurrency($item['price'] * $item['quantity']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Status Notes/History -->
    <?php if (!empty($tracking_history)): ?>
    <h3 style="margin-top: 40px; margin-bottom: 20px;">📝 Status Updates</h3>
    <div>
        <?php foreach ($tracking_history as $update): ?>
        <div style="background: #f8f9fa; padding: 15px; border-left: 4px solid #27ae60; border-radius: 8px; margin-bottom: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <strong style="color: #27ae60;"><?php echo ucfirst($update['status']); ?></strong>
                <span style="color: #7f8c8d; font-size: 13px;"><?php echo date('M d, Y g:i A', strtotime($update['status_date'])); ?></span>
            </div>
            <?php if ($update['notes']): ?>
                <p style="margin: 10px 0 0 0; color: #5a6c7d;"><?php echo htmlspecialchars($update['notes']); ?></p>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div style="margin-top: 30px; text-align: center;">
        <a href="<?php echo BASE_URL; ?>pages/orders.php" class="btn">← Back to Orders</a>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
