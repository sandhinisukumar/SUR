<?php
$page_title = "My Profile";
require_once '../includes/header.php';
requireLogin();

// Get user information
$user_id = $_SESSION['user_id'];
$user_query = "SELECT * FROM users WHERE user_id = $user_id";
$user_result = $conn->query($user_query);

if (!$user_result || $user_result->num_rows == 0) {
    header("Location: " . BASE_URL . "pages/logout.php");
    exit();
}

$user = $user_result->fetch_assoc();

// Handle form submission
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = sanitize($_POST['name']);
        $current_email = sanitize($_POST['current_email']);

        // Validate name
        if (empty($name)) {
            $error = "Name cannot be empty.";
        } elseif (strlen($name) < 2) {
            $error = "Name must be at least 2 characters long.";
        } else {
            // Check if email is being changed
            if ($current_email != $user['email']) {
                // Check if new email is already taken
                $email_check = $conn->query("SELECT user_id FROM users WHERE email = '$current_email' AND user_id != $user_id");
                if ($email_check && $email_check->num_rows > 0) {
                    $error = "Email address is already in use.";
                }
            }

            if (empty($error)) {
                $update_sql = "UPDATE users SET name = '$name'";
                if ($current_email != $user['email']) {
                    $update_sql .= ", email = '$current_email'";
                }
                $update_sql .= " WHERE user_id = $user_id";

                if ($conn->query($update_sql)) {
                    $success = "Profile updated successfully!";
                    // Update session if email changed
                    if ($current_email != $user['email']) {
                        $_SESSION['user_email'] = $current_email;
                    }
                    // Refresh user data
                    $user['name'] = $name;
                    $user['email'] = $current_email;
                } else {
                    $error = "Failed to update profile. Please try again.";
                }
            }
        }
    } elseif (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Validate current password
        if (!password_verify($current_password, $user['password'])) {
            $error = "Current password is incorrect.";
        } elseif (empty($new_password)) {
            $error = "New password cannot be empty.";
        } elseif (strlen($new_password) < 6) {
            $error = "New password must be at least 6 characters long.";
        } elseif ($new_password != $confirm_password) {
            $error = "New passwords do not match.";
        } else {
            // Hash new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update_sql = "UPDATE users SET password = '$hashed_password' WHERE user_id = $user_id";

            if ($conn->query($update_sql)) {
                $success = "Password changed successfully!";
            } else {
                $error = "Failed to change password. Please try again.";
            }
        }
    }
}

// Get account status text
$status_text = '';
$status_class = '';
if ($user['approved'] == 1 && $user['active'] == 1) {
    $status_text = 'Active';
    $status_class = 'status-active';
} elseif ($user['approved'] == 0) {
    $status_text = 'Pending Approval';
    $status_class = 'status-pending';
} elseif ($user['active'] == 0) {
    $status_text = 'Deactivated';
    $status_class = 'status-inactive';
} else {
    $status_text = 'Rejected';
    $status_class = 'status-inactive';
}
?>

<section>
    <div class="container">
        <h1>My Profile</h1>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="profile-container">
            <!-- Profile Information -->
            <div class="profile-section">
                <h2>Profile Information</h2>
                <div class="profile-info">
                    <div class="info-row">
                        <label>Account Status:</label>
                        <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                    </div>
                    <div class="info-row">
                        <label>Member Since:</label>
                        <span><?php echo date('F j, Y', strtotime($user['created_at'])); ?></span>
                    </div>
                </div>
            </div>

            <!-- Update Profile Form -->
            <div class="profile-section">
                <h2>Update Profile</h2>
                <form method="POST" class="profile-form">
                    <div class="form-group">
                        <label for="name">Full Name:</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="current_email">Email Address:</label>
                        <input type="email" id="current_email" name="current_email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        <small style="color: #666; font-size: 12px;">Changing email may require re-verification</small>
                    </div>

                    <button type="submit" name="update_profile" class="btn">Update Profile</button>
                </form>
            </div>

            <!-- Change Password Form -->
            <div class="profile-section">
                <h2>Change Password</h2>
                <form method="POST" class="profile-form">
                    <div class="form-group">
                        <label for="current_password">Current Password:</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">New Password:</label>
                        <input type="password" id="new_password" name="new_password" required minlength="6">
                        <small style="color: #666; font-size: 12px;">Minimum 6 characters</small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password:</label>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                    </div>

                    <button type="submit" name="change_password" class="btn">Change Password</button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
.profile-container {
    max-width: 800px;
    margin: 0 auto;
}

.profile-section {
    background: white;
    border-radius: 12px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    border: 1px solid rgba(255,255,255,0.8);
}

.profile-section h2 {
    color: #2c3e50;
    font-size: 24px;
    font-weight: 600;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #3498db;
}

.profile-info {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}

.info-row:last-child {
    border-bottom: none;
}

.info-row label {
    font-weight: 600;
    color: #555;
}

.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-active {
    background: #d4edda;
    color: #155724;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-inactive {
    background: #f8d7da;
    color: #721c24;
}

.profile-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.form-group label {
    font-weight: 600;
    color: #333;
}

.form-group input {
    padding: 12px;
    border: 2px solid #e1e8ed;
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.btn {
    background: linear-gradient(135deg, #4a7c59 0%, #2d5016 100%);
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    align-self: flex-start;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(74, 124, 89, 0.3);
}

.alert {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

@media (max-width: 768px) {
    .profile-section {
        padding: 20px;
    }

    .info-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>