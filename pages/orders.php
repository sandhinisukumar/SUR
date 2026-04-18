<?php
$page_title = "My Orders";
require_once '../includes/header.php';
requireLogin();

$orders = getUserOrders($_SESSION['user_id']);
?>

<section class="page-section">
    <h2>Your Orders</h2>

    <?php if (empty($orders)): ?>
        <p style="padding: 20px; background: #f9f9f9; border-radius: 8px; text-align: center;">
            You haven't placed any orders yet. <a href="products.php">Start shopping</a>
        </p>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong>#<?php echo $order['order_id']; ?></strong></td>
                    <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                    <td><?php echo formatCurrency($order['total']); ?></td>
                    <td>
                        <span style="padding: 8px 14px; border-radius: 20px; font-weight: 600; font-size: 12px; display: inline-block;
                            <?php 
                            $statusColor = [
                                'placed' => 'background: #e7f3ff; color: #004085;',
                                'accepted' => 'background: #d4edda; color: #155724;',
                                'pending' => 'background: #fff3cd; color: #856404;',
                                'processing' => 'background: #d1ecf1; color: #0c5460;',
                                'dispatched' => 'background: #cce5ff; color: #004085;',
                                'shipped' => 'background: #d4edda; color: #155724;',
                                'delivered' => 'background: #d4edda; color: #155724;',
                                'cancelled' => 'background: #f8d7da; color: #721c24;'
                            ];
                            echo isset($statusColor[$order['status']]) ? $statusColor[$order['status']] : 'background: #d4edda; color: #155724;';
                            ?>">
                            <?php 
                            $statusIcons = ['placed' => '📋', 'accepted' => '✅', 'pending' => '⏳', 'processing' => '⚙️', 'dispatched' => '📦', 'shipped' => '🚚', 'delivered' => '✓', 'cancelled' => '✗'];
                            echo (isset($statusIcons[$order['status']]) ? $statusIcons[$order['status']] : '') . ' ';
                            echo ucfirst($order['status']);
                            ?>
                        </span>
                    </td>
                    <td>
                        <a href="order-detail.php?id=<?php echo $order['order_id']; ?>" class="btn btn-small" style="margin-right: 5px;">View</a>
                        <a href="order-tracking.php?order_id=<?php echo $order['order_id']; ?>" class="btn btn-small" style="background: #27ae60; color: white;">📍 Track</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php require_once '../includes/footer.php'; ?>
