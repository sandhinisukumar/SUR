<?php
$page_title = "Checkout";
require_once '../includes/header.php';
require_once '../includes/razorpay_config.php';
requireLogin();

$error = '';
$success = false;

// Ensure the active and approved columns exist
$column_check = $conn->query("SHOW COLUMNS FROM users LIKE 'active'");
if (!$column_check || $column_check->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN active INT DEFAULT 1");
}

$column_check = $conn->query("SHOW COLUMNS FROM users LIKE 'approved'");
if (!$column_check || $column_check->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN approved INT DEFAULT 1");
}

if (empty($_SESSION['cart'])) {
    echo "<div class='page-section'><p>Your cart is empty. <a href='products.php'>Continue shopping</a></p></div>";
    require_once '../includes/footer.php';
    exit();
}

// Get user details for payment
$user_query = "SELECT * FROM users WHERE user_id = " . $_SESSION['user_id'];
$user_result = $conn->query($user_query);
$user = $user_result->fetch_assoc();

// Calculate totals
$cart_total = getCartTotal();
$shipping = $cart_total > 500 ? 0 : 25; // Same logic as cart: FREE if > 500, otherwise 25
$subtotal_with_shipping = $cart_total + $shipping;
$gst_rate = 0.18; // 18% GST
$gst_amount = $subtotal_with_shipping * $gst_rate; // GST on (Subtotal + Shipping)
$total_with_gst_and_shipping = $subtotal_with_shipping + $gst_amount;

// Handle payment success callback
if (isset($_POST['razorpay_payment_id']) && isset($_POST['razorpay_order_id']) && isset($_POST['razorpay_signature'])) {
    $payment_id = $_POST['razorpay_payment_id'];
    $order_id = $_POST['razorpay_order_id'];
    $signature = $_POST['razorpay_signature'];

    // Verify payment
    $payment = verifyRazorpayPayment($payment_id, $order_id, $signature);

    if ($payment && $payment->status == 'captured') {
        // Payment successful, place the order
        placeOrderAfterPayment($payment, $total_with_gst_and_shipping);
        $success = true;
        $_SESSION['cart'] = [];
    } else {
        $error = 'Payment verification failed. Please contact support if money was debited.';
    }
}

// Handle payment initiation
if (isset($_POST['initiate_payment'])) {
    // Check if user account is still active
    $user_check = $conn->query("SELECT active FROM users WHERE user_id = " . $_SESSION['user_id']);
    if ($user_check && $user_check->num_rows > 0) {
        $user_status = $user_check->fetch_assoc();
        $is_active = isset($user_status['active']) ? $user_status['active'] : 1;
        if (!$is_active) {
            $error = 'Your account is currently deactivated. <a href="request-unblock.php">Request unblocking</a> to continue purchasing.';
        }
    }

    if (!$error) {
        // Validate stock for all cart items
        $can_place_order = true;
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product = getProductById($product_id);
            if (!$product || $product['stock'] < $quantity) {
                $can_place_order = false;
                $error = 'Some items in your cart are no longer available in the requested quantity. Please update your cart.';
                break;
            }
        }

        if ($can_place_order) {
            // Create Razorpay order
            $customerDetails = [
                'name' => $user['name'],
                'email' => $user['email'],
                'contact' => 'Customer Contact' // You might want to add phone field to users table
            ];

            $razorpayOrder = createRazorpayOrder($total_with_gst_and_shipping, 'temp_' . time(), $customerDetails);

            if ($razorpayOrder) {
                $_SESSION['razorpay_order_id'] = $razorpayOrder->id;
                $_SESSION['order_amount'] = $total_with_gst_and_shipping;
            } else {
                $error = 'Unable to initiate payment. Please try again.';
            }
        }
    }
}

function placeOrderAfterPayment($payment, $total) {
    global $conn;

    $conn->begin_transaction();

    try {
        // Add order to database
        $order_id = addOrder($_SESSION['user_id'], $total, 'paid');

        if ($order_id) {
            // Add payment details to database
            $payment_amount = $payment->amount / 100;
            $payment_sql = "INSERT INTO payments (order_id, payment_id, amount, currency, status, method, created_at)
                           VALUES ($order_id, '$payment->id', $payment_amount, '$payment->currency', 'completed', '$payment->method', NOW())";
            $conn->query($payment_sql);

            // Add order items and decrement stock
            foreach ($_SESSION['cart'] as $product_id => $quantity) {
                $product = getProductById($product_id);
                if (!$product || $product['stock'] < $quantity) {
                    throw new Exception('Stock changed during payment processing');
                }

                if (!addOrderItem($order_id, $product_id, $quantity, $product['price']) || !decrementProductStock($product_id, $quantity)) {
                    throw new Exception('Error processing order items');
                }
            }

            $conn->commit();
            $_SESSION['order_id'] = $order_id;
        } else {
            throw new Exception('Error creating order');
        }
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
}
?>

<?php if ($success): ?>
    <div class='message success'> Payment successful! Order placed successfully! Order ID: <?php echo $_SESSION['order_id']; ?></div>
    <p style="text-align: center; margin-top: 20px;">
        <a href="orders.php" class="btn">View Your Orders</a>
    </p>
<?php else: ?>

<section class="page-section" style="max-width: 800px; margin: 0 auto;">
    <h2>Checkout & Payment</h2>

    <?php if ($error): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Order Summary -->
    <div class="checkout-summary"'>
        <h3>Order Summary</h3>
        <div class="cart-items"'>
            <?php foreach ($_SESSION['cart'] as $product_id => $quantity): ?>
                <?php $product = getProductById($product_id); ?>
                <?php if ($product): ?>
                    <div class="cart-item"'>
                        <div class="item-details"'>
                            <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                            <p>Quantity: <?php echo $quantity; ?>  <?php echo formatCurrency($product['price']); ?></p>
                        </div>
                        <div class="item-total"'>
                            <?php echo formatCurrency($product['price'] * $quantity); ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="order-totals"'>
            <div class="total-row"'>
                <span>Subtotal:</span>
                <span><?php echo formatCurrency($cart_total); ?></span>
            </div>
            <div class="total-row"'>
                <span>Shipping:</span>
                <span><?php echo $shipping == 0 ? '₹0.00 (FREE)' : formatCurrency($shipping); ?></span>
            </div>
            <div class="total-row">
                <span>Subtotal + Shipping:</span>
                <span><?php echo formatCurrency($subtotal_with_shipping); ?></span>
            </div>
            <div class="total-row">
                <span>GST (18%):</span>
                <span><?php echo formatCurrency($gst_amount); ?></span>
            </div>
            <div class="total-row total"'>
                <span><strong>Total:</strong></span>
                <span><strong><?php echo formatCurrency($total_with_gst_and_shipping); ?></strong></span>
            </div>
        </div>
    </div>

    <!-- Payment Section -->
    <div class="payment-section"'>
        <h3>Payment Details</h3>
        <div class="customer-info"'>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        </div>

        <?php if (!isset($_SESSION['razorpay_order_id'])): ?>
            <!-- Payment Initiation Form -->
            <form method="POST" class="payment-form"'>
                <button type="submit" name="initiate_payment" class="btn btn-payment"'>
                    Proceed to Payment (₹<?php echo number_format($total_with_gst_and_shipping, 2); ?>)
                </button>
            </form>
        <?php else: ?>
            <!-- Razorpay Payment Form -->
            <div class="payment-form"'>
                <p>Click the button below to complete your payment securely:</p>
                <button id="rzp-button1" class="btn btn-payment">Pay ₹<?php echo number_format($total_with_gst_and_shipping, 2); ?> with Razorpay</button>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Razorpay Payment Success Form (Hidden) -->
<form id="payment-success-form" method="POST" style="display: none;"'>
    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id"'>
    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id"'>
    <input type="hidden" name="razorpay_signature" id="razorpay_signature"'>
</form>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
<?php if (isset($_SESSION['razorpay_order_id'])): ?>
var options = {
    "key": "<?php echo RAZORPAY_KEY_ID; ?>",
    "amount": "<?php echo $total_with_gst_and_shipping * 100; ?>",
    "currency": "INR",
    "name": "NEERAJ SURGICAL",
    "description": "Surgical Equipment Purchase",
    "order_id": "<?php echo $_SESSION['razorpay_order_id']; ?>",
    "handler": function (response){
        // Handle successful payment
        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
        document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
        document.getElementById('razorpay_signature').value = response.razorpay_signature;
        document.getElementById('payment-success-form').submit();
    },
    "prefill": {
        "name": "<?php echo htmlspecialchars($user['name']); ?>",
        "email": "<?php echo htmlspecialchars($user['email']); ?>"
    },
    "theme": {
        "color": "#4a7c59"
    }
};

var rzp1 = new Razorpay(options);
document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
<?php endif; ?>
</script>

<style>
.checkout-summary, .payment-section {
    background: white;
    border-radius: 12px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    border: 1px solid rgba(255,255,255,0.8);
}

.checkout-summary h3, .payment-section h3 {
    color: #2c3e50;
    font-size: 24px;
    font-weight: 600;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #3498db;
}

.cart-items {
    margin-bottom: 30px;
}

.cart-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.cart-item:last-child {
    border-bottom: none;
}

.item-details h4 {
    margin: 0 0 5px 0;
    color: #333;
    font-size: 16px;
}

.item-details p {
    margin: 0;
    color: #666;
    font-size: 14px;
}

.item-total {
    font-weight: 600;
    color: #2c3e50;
}

.order-totals {
    border-top: 2px solid #eee;
    padding-top: 20px;
}

.total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
}

.total-row.total {
    border-top: 2px solid #4a7c59;
    padding-top: 15px;
    margin-top: 10px;
    font-size: 18px;
    color: #2c3e50;
}

.customer-info {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.customer-info p {
    margin: 5px 0;
    color: #555;
}

.payment-form {
    text-align: center;
}

.btn-payment {
    background: linear-gradient(135deg, #4a7c59 0%, #2d5016 100%);
    color: white;
    padding: 15px 30px;
    border: none;
    border-radius: 8px;
    font-size: 18px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-block;
}

.btn-payment:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(74, 124, 89, 0.3);
}

.message {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.message.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.message.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

@media (max-width: 768px) {
    .checkout-summary, .payment-section {
        padding: 20px;
    }

    .cart-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .total-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
}
</style>

<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
