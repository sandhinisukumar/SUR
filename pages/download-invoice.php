<?php
require_once '../includes/header.php';
require_once '../vendor/autoload.php';

// Check user login
if (!isLoggedIn()) {
    die('Access denied. Please login.');
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Get order details and verify it belongs to the current user
$sql = "SELECT o.*, u.name, u.email 
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        WHERE o.order_id = $order_id AND o.user_id = " . $_SESSION['user_id'];
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    die('Order not found or access denied.');
}

$order = $result->fetch_assoc();

// Get order items
$items_sql = "SELECT oi.*, p.name FROM order_items oi
              JOIN products p ON oi.product_id = p.product_id
              WHERE oi.order_id = $order_id";
$items_result = $conn->query($items_sql);
$order_items = $items_result ? $items_result->fetch_all(MYSQLI_ASSOC) : [];

// Generate PDF using MPDF
try {
    $mpdf = new \Mpdf\Mpdf([
        'margin_left' => 15,
        'margin_right' => 15,
        'margin_top' => 16,
        'margin_bottom' => 16,
        'margin_header' => 9,
        'margin_footer' => 9
    ]);

    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Invoice #' . $order_id . '</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: Arial, sans-serif; color: #333; background: white; font-size: 12px; line-height: 1.4; }
            .container { max-width: 800px; margin: 0 auto; padding: 20px; }
            .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
            h1 { font-size: 24px; margin-bottom: 5px; color: #333; }
            .invoice-info { font-size: 14px; margin-bottom: 10px; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px; }
            th { background: #f0f0f0; padding: 8px; text-align: left; border-bottom: 1px solid #333; font-weight: bold; }
            td { padding: 8px; border-bottom: 1px solid #ddd; }
            .info { display: table; width: 100%; margin-bottom: 30px; }
            .info > div { display: table-cell; width: 50%; vertical-align: top; padding-right: 20px; }
            .info p { margin: 3px 0; }
            .totals { width: 250px; margin-left: auto; border: 1px solid #ddd; border-radius: 4px; overflow: hidden; }
            .total-row { display: table; width: 100%; }
            .total-row > span { display: table-cell; padding: 6px 10px; }
            .total-row > span:first-child { border-right: 1px solid #ddd; }
            .total-row > span:last-child { text-align: right; }
            .total-final { border-top: 2px solid #333; font-weight: bold; font-size: 14px; }
            .total-final > span { padding: 8px 10px; }
            .signature-section { margin-top: 60px; border-top: 2px solid #ddd; padding-top: 20px; }
            .signature-title { font-weight: bold; font-size: 12px; margin-bottom: 20px; }
            .signature-block { display: table; width: 100%; margin-top: 20px; }
            .signature-item { display: table-cell; width: 33%; text-align: center; padding: 0 10px; vertical-align: top; }
            .sig-line { border-top: 1px solid #333; margin-top: 40px; padding-top: 5px; font-weight: bold; font-size: 11px; min-height: 15px; }
            .sig-title { font-size: 10px; color: #666; margin-top: 3px; }
            .footer { margin-top: 40px; text-align: center; font-size: 10px; color: #666; border-top: 1px solid #ddd; padding-top: 20px; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>INVOICE</h1>
                <div class="invoice-info">Invoice #: ' . str_pad($order_id, 6, '0', STR_PAD_LEFT) . ' | Date: ' . date('d-M-Y', strtotime($order['order_date'])) . '</div>
            </div>

            <div class="info">
                <div>
                    <strong>BILL TO:</strong><br>
                    ' . htmlspecialchars($order['name']) . '<br>
                    Email: ' . htmlspecialchars($order['email']) . '<br>
                    Customer ID: #' . str_pad($order['user_id'], 5, '0', STR_PAD_LEFT) . '
                </div>
                <div>
                    <strong>ORDER DETAILS:</strong><br>
                    Order Date: ' . date('d-M-Y', strtotime($order['order_date'])) . '<br>
                    Status: <strong>' . strtoupper($order['status']) . '</strong><br>
                    Payment: Completed
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th style="text-align: right;">Qty</th>
                        <th style="text-align: right;">Unit Price</th>
                        <th style="text-align: right;">Amount</th>
                    </tr>
                </thead>
                <tbody>';

    $subtotal = 0;
    foreach ($order_items as $item) {
        $item_total = $item['quantity'] * $item['price'];
        $subtotal += $item_total;

        $html .= '
                    <tr>
                        <td>' . htmlspecialchars($item['name']) . '</td>
                        <td style="text-align: right;">' . $item['quantity'] . '</td>
                        <td style="text-align: right;">' . formatCurrency($item['price']) . '</td>
                        <td style="text-align: right;">' . formatCurrency($item_total) . '</td>
                    </tr>';
    }

    $shipping_cost = $subtotal > 500 ? 0 : 25;
    $gst_rate = 0.18; // 18% GST
    $subtotal_with_shipping = $subtotal + $shipping_cost;
    $gst_amount = $subtotal_with_shipping * $gst_rate;
    $total = $subtotal_with_shipping + $gst_amount;

    $html .= '
                </tbody>
            </table>

            <div class="totals">
                <div class="total-row">
                    <span>Subtotal</span>
                    <span>' . formatCurrency($subtotal) . '</span>
                </div>
                <div class="total-row">
                    <span>Shipping</span>
                    <span>' . formatCurrency($shipping_cost) . '</span>
                </div>
                <div class="total-row">
                    <span>Subtotal + Shipping</span>
                    <span>' . formatCurrency($subtotal_with_shipping) . '</span>
                </div>
                <div class="total-row">
                    <span>GST (18%)</span>
                    <span>' . formatCurrency($gst_amount) . '</span>
                </div>
                <div class="total-row total-final">
                    <span>TOTAL</span>
                    <span>' . formatCurrency($total) . '</span>
                </div>
            </div>

            <div class="signature-section">
                <div class="signature-title">Authorized Signatures:</div>
                <div class="signature-block">
                    <div class="signature-item">
                        <div class="sig-line"></div>
                        <div class="sig-title">Authorized Officer</div>
                        <div style="font-size: 9px; margin-top: 2px; color: #999;">Signature & Date</div>
                    </div>
                    <div class="signature-item">
                        <div class="sig-line"></div>
                        <div class="sig-title">Account Manager</div>
                        <div style="font-size: 9px; margin-top: 2px; color: #999;">Signature & Date</div>
                    </div>
                    <div class="signature-item">
                        <div class="sig-line"></div>
                        <div class="sig-title">Director/Manager</div>
                        <div style="font-size: 9px; margin-top: 2px; color: #999;">Signature & Date</div>
                    </div>
                </div>
            </div>

            <div class="footer">
                Thank you for your business. For inquiries, contact info@neerajsurgical.com
            </div>
        </div>
    </body>
    </html>';

    $mpdf->WriteHTML($html);

    $filename = 'Invoice_' . str_pad($order_id, 6, '0', STR_PAD_LEFT) . '.pdf';
    $mpdf->Output($filename, 'D');
    exit();

} catch (\Mpdf\MpdfException $e) {
    die('Error generating PDF: ' . $e->getMessage());
}
?>
