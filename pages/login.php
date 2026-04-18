<?php
$page_title = "Login";
require_once '../includes/header.php';

$error = '';
if (isLoggedIn()) {
    header("Location: ../");
    exit();
}

// Ensure the approved column exists
$column_check = $conn->query("SHOW COLUMNS FROM users LIKE 'approved'");
if (!$column_check || $column_check->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN approved INT DEFAULT 1");
}

if (isset($_SESSION['success_message'])) {
    echo '<div class="message success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
    unset($_SESSION['success_message']);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // Check if account is approved
        $is_approved = isset($user['approved']) ? $user['approved'] : 1;
        if (!$is_approved) {
            $error = 'Your account is pending admin approval. Please wait for approval notification.';
        } elseif (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_active'] = isset($user['active']) ? $user['active'] : 1;
            
            if ($user['email'] === 'admin@surgicalequipment.com') {
                header("Location: ../admin/");
            } else {
                header("Location: ../");
            }
            exit();
        } else {
            $error = 'Invalid email or password';
        }
    } else {
        $error = 'Invalid email or password';
    }
}
?>

<?php if ($error): ?>
    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<section class="page-section" style="max-width: 500px; margin: 0 auto;">
    <h2>Login to Your Account</h2>
    
    <form method="POST">
        <div class="form-group">
            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-block">Login</button>
    </form>

    <p style="text-align: center; margin-top: 20px;">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
</section>

<?php require_once '../includes/footer.php'; ?>
