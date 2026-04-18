<?php
$page_title = "Register";
require_once '../includes/header.php';

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = sanitize($_POST['password']);
    $password_confirm = sanitize($_POST['password_confirm']);

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required';
    } elseif ($password != $password_confirm) {
        $error = 'Passwords do not match';
    } else {
        // Ensure the approved column exists
        $column_check = $conn->query("SHOW COLUMNS FROM users LIKE 'approved'");
        if (!$column_check || $column_check->num_rows === 0) {
            $conn->query("ALTER TABLE users ADD COLUMN approved INT DEFAULT 1");
        }
        
        // Check if email already exists
        $check_sql = "SELECT * FROM users WHERE email = '$email'";
        $check_result = $conn->query($check_sql);
        
        if ($check_result->num_rows > 0) {
            $error = 'Email already registered';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Create account with pending approval (approved = 0)
            $sql = "INSERT INTO users (name, email, password, created_at, approved) 
                    VALUES ('$name', '$email', '$hashed_password', NOW(), 0)";
            
            if ($conn->query($sql)) {
                $_SESSION['success_message'] = 'Registration successful! Your account is pending admin approval. You will be notified once approved.';
                header("Location: login.php");
                exit();
            } else {
                error_log("Registration DB Error: " . $conn->error);
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<?php if ($error): ?>
    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<section class="page-section" style="max-width: 500px; margin: 0 auto;">
    <h2>Create Account</h2>
    
    <form method="POST">
        <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="password_confirm">Confirm Password:</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </div>

        <button type="submit" class="btn btn-block">Register</button>
    </form>

    <p style="text-align: center; margin-top: 20px;">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</section>

<?php require_once '../includes/footer.php'; ?>
