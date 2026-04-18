<?php
// Razorpay Configuration
define('RAZORPAY_KEY_ID', 'YOUR_ACTUAL_KEY_ID_HERE'); // Replace with your actual Key ID
define('RAZORPAY_KEY_SECRET', 'YOUR_ACTUAL_KEY_SECRET_HERE'); // Replace with your actual Key Secret

// Include Razorpay SDK
require_once dirname(__DIR__) . '/vendor/autoload.php';
use Razorpay\Api\Api;

// Initialize Razorpay API
$api = new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);

// Function to create Razorpay order
function createRazorpayOrder($amount, $orderId, $customerDetails = []) {
    global $api;

    // Amount should be in paisa (multiply by 100)
    $amountInPaisa = $amount * 100;

    $orderData = [
        'receipt' => 'order_' . $orderId,
        'amount' => $amountInPaisa,
        'currency' => 'INR',
        'payment_capture' => 1, // Auto capture
    ];

    // Add customer details if provided
    if (!empty($customerDetails)) {
        $orderData['notes'] = $customerDetails;
    }

    try {
        $razorpayOrder = $api->order->create($orderData);
        return $razorpayOrder;
    } catch (Exception $e) {
        error_log('Razorpay Order Creation Error: ' . $e->getMessage());
        return false;
    }
}

// Function to verify payment
function verifyRazorpayPayment($paymentId, $orderId, $signature) {
    global $api;

    try {
        // Generate expected signature
        $expectedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, RAZORPAY_KEY_SECRET);

        if ($signature === $expectedSignature) {
            // Verify payment details
            $payment = $api->payment->fetch($paymentId);
            return $payment;
        }
        return false;
    } catch (Exception $e) {
        error_log('Razorpay Payment Verification Error: ' . $e->getMessage());
        return false;
    }
}

// Function to get payment details
function getRazorpayPayment($paymentId) {
    global $api;

    try {
        return $api->payment->fetch($paymentId);
    } catch (Exception $e) {
        error_log('Razorpay Payment Fetch Error: ' . $e->getMessage());
        return false;
    }
}
?>