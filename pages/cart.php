<?php
$page_title = "Shopping Cart";
require_once '../includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'remove') {
            removeFromCart($_POST['product_id']);
            $message = 'Item removed from cart';
        } elseif ($_POST['action'] == 'update') {
            $product_id = (int)$_POST['product_id'];
            $_SESSION['cart'][$product_id] = (int)$_POST['quantity'];
            $message = 'Cart updated';
        }
    }
}
?>

<?php if ($message): ?>
    <div class="message info"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<section class="page-section">
    <h2>Shopping Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <p style="padding: 20px; background: #f9f9f9; border-radius: 8px; text-align: center;">
            Your cart is empty. <a href="products.php">Continue shopping</a>
        </p>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $cart_total = 0;
                foreach ($_SESSION['cart'] as $product_id => $quantity) {
                    $product = getProductById($product_id);
                    if ($product) {
                        $item_total = $product['price'] * $quantity;
                        $cart_total += $item_total;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo formatCurrency($product['price']); ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                            <input type="number" name="quantity" value="<?php echo $quantity; ?>" min="1" max="<?php echo $product['stock']; ?>" style="width: 100px; padding: 10px; font-size: 16px; border: 1px solid #ddd; border-radius: 4px;">
                            <button type="submit" class="btn btn-small">Update</button>
                        </form>
                    </td>
                    <td><?php echo formatCurrency($item_total); ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                            <button type="submit" class="btn btn-small btn-secondary">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php 
                    }
                } 
                ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <div class="summary-row">
                <span>Subtotal:</span>
                <span><?php echo formatCurrency($cart_total); ?></span>
            </div>
            <div class="summary-row">
                <span>Shipping:</span>
                <span><?php $shipping_cost = $cart_total > 500 ? 0 : 25; echo $shipping_cost == 0 ? '₹0.00 (FREE)' : formatCurrency($shipping_cost); ?></span>
            </div>
            <div class="summary-row">
                <span>Subtotal + Shipping:</span>
                <span><?php $subtotal_with_shipping = $cart_total + $shipping_cost; echo formatCurrency($subtotal_with_shipping); ?></span>
            </div>
            <div class="summary-row">
                <span>GST (18%):</span>
                <span><?php $gst_amount = $subtotal_with_shipping * 0.18; echo formatCurrency($gst_amount); ?></span>
            </div>
            <div class="summary-row total">
                <span>Total:</span>
                <span><?php echo formatCurrency($subtotal_with_shipping + $gst_amount); ?></span>
            </div>
            <a href="<?php echo isLoggedIn() ? 'checkout.php' : 'login.php'; ?>" class="btn btn-block" style="margin-top: 20px;">
                <?php echo isLoggedIn() ? 'Proceed to Checkout' : 'Login to Continue'; ?>
            </a>
        </div>
    <?php endif; ?>
</section>

<?php require_once '../includes/footer.php'; ?>
