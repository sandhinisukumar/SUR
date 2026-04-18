<?php
$page_title = "Request Account Unblock";
require_once '../includes/header.php';
requireLogin();

$error = '';
$success = false;

// Ensure the active column exists
$column_check = $conn->query("SHOW COLUMNS FROM users LIKE 'active'");
if (!$column_check || $column_check->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN active INT DEFAULT 1");
}

// Check if user account is deactivated
$user_check = $conn->query("SELECT active FROM users WHERE user_id = " . $_SESSION['user_id']);
if ($user_check && $user_check->num_rows > 0) {
    $user_status = $user_check->fetch_assoc();
    $is_active = isset($user_status['active']) ? $user_status['active'] : 1;
} else {
    $is_active = 1;
}

// Ensure the unblock_requests table exists
$table_check = $conn->query("SHOW TABLES LIKE 'unblock_requests'");
if (!$table_check || $table_check->num_rows === 0) {
    $conn->query("CREATE TABLE IF NOT EXISTS unblock_requests (
        request_id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
        user_id INT NOT NULL COMMENT 'Foreign key to users',
        reason TEXT COMMENT 'Reason for unblock request',
        status VARCHAR(50) DEFAULT 'pending' COMMENT 'pending, approved, rejected',
        requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date request was made',
        responded_at TIMESTAMP NULL COMMENT 'Date admin responded',
        response_reason TEXT COMMENT 'Admin response reason',
        
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id),
        INDEX idx_status (status),
        INDEX idx_requested_at (requested_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
      COMMENT='User requests to unblock deactivated accounts'");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reason = sanitize(isset($_POST['reason']) ? $_POST['reason'] : '');
    
    if (empty($reason)) {
        $error = 'Please provide a reason for the unblock request.';
    } else {
        // Check if user already has a pending request
        $existing = $conn->query("SELECT request_id FROM unblock_requests WHERE user_id = " . $_SESSION['user_id'] . " AND status = 'pending'");
        if ($existing && $existing->num_rows > 0) {
            $error = 'You already have a pending unblock request. Please wait for admin response.';
        } else {
            $reason = $conn->real_escape_string($reason);
            $sql = "INSERT INTO unblock_requests (user_id, reason, status) VALUES (" . $_SESSION['user_id'] . ", '$reason', 'pending')";
            if ($conn->query($sql)) {
                $success = true;
            } else {
                $error = 'Error submitting request. Please try again.';
            }
        }
    }
}

// Get pending request status
$pending_request = $conn->query("SELECT * FROM unblock_requests WHERE user_id = " . $_SESSION['user_id'] . " ORDER BY requested_at DESC LIMIT 1");
$has_pending = $pending_request && $pending_request->num_rows > 0;
$pending_data = $has_pending ? $pending_request->fetch_assoc() : null;
?>

<section class="page-section" style="max-width: 600px; margin: 0 auto;">
    <h2>Request Account Unblock</h2>

    <?php if ($is_active): ?>
        <div class="message success">Your account is currently active. You can make purchases.</div>
        <p><a href="products.php" class="btn">Continue Shopping</a></p>
    <?php else: ?>
        <?php if ($success): ?>
            <div class="message success">✓ Your unblock request has been submitted. An admin will review it shortly.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div style="background: #fff3cd; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ff6b6b;">
            <strong>⚠️ Account Status:</strong> Your account is currently <span style="color: #d9534f;">deactivated</span>. You cannot place orders until it's reactivated.
        </div>

        <?php if ($has_pending && $pending_data['status'] === 'pending'): ?>
            <div style="background: #d1ecf1; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #17a2b8;">
                <strong>📋 Pending Request:</strong>
                <p>Your unblock request was submitted on <strong><?php echo date('M d, Y at g:i A', strtotime($pending_data['requested_at'])); ?></strong></p>
                <p><strong>Your Reason:</strong> <?php echo htmlspecialchars($pending_data['reason']); ?></p>
                <p style="margin: 0; color: #555; font-size: 12px;">Waiting for admin response...</p>
            </div>
        <?php elseif ($has_pending && $pending_data['status'] === 'rejected'): ?>
            <div style="background: #f8d7da; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #d9534f;">
                <strong>❌ Request Rejected:</strong>
                <p>Your unblock request was rejected on <strong><?php echo date('M d, Y at g:i A', strtotime($pending_data['responded_at'])); ?></strong></p>
                <p><strong>Reason:</strong> <?php echo htmlspecialchars($pending_data['response_reason']); ?></p>
                <p style="margin: 0; color: #555; font-size: 12px;">You can submit another request below.</p>
            </div>
        <?php endif; ?>

        <?php if (!$has_pending || ($has_pending && $pending_data['status'] === 'rejected')): ?>
            <form method="POST" style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
                <div class="form-group">
                    <label for="reason"><strong>Why should your account be reactivated?</strong></label>
                    <textarea id="reason" name="reason" rows="6" required placeholder="Please explain your situation or why you believe your account should be reactivated..."></textarea>
                </div>

                <button type="submit" class="btn btn-block">Submit Unblock Request</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require_once '../includes/footer.php'; ?>
