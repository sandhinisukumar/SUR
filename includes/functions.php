<?php
session_start();

// Function to sanitize input
function sanitize($input) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags($input)));
}

// Function to format currency in INR
function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

// Function to get products
function getProducts() {
    global $conn;
    $sql = "SELECT * FROM products WHERE active = 1 ORDER BY product_id DESC";
    $result = $conn->query($sql);
    if (!$result) {
        error_log("Database Query Error: " . $conn->error);
        return [];
    }
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Function to get product by ID
function getProductById($id) {
    global $conn;
    $id = sanitize($id);
    $sql = "SELECT * FROM products WHERE product_id = $id AND active = 1";
    $result = $conn->query($sql);
    if (!$result) {
        error_log("Database Query Error: " . $conn->error);
        return null;
    }
    return $result->fetch_assoc();
}

// Function to get categories
function getCategories() {
    global $conn;
    $sql = "SELECT * FROM categories WHERE active = 1";
    $result = $conn->query($sql);
    if (!$result) {
        error_log("Database Query Error: " . $conn->error);
        return [];
    }
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Function to get products by category
function getProductsByCategory($category_id) {
    if (!$result) {
        error_log("Database Query Error: " . $conn->error);
        return [];
    }
    global $conn;
    $category_id = sanitize($category_id);
    $sql = "SELECT * FROM products WHERE category_id = $category_id AND active = 1";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Function to add item to cart
function addToCart($product_id, $quantity) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $product_id = sanitize($product_id);
    $quantity = (int)$quantity;
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

// Function to remove item from cart
function removeFromCart($product_id) {
    $product_id = sanitize($product_id);
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

// Function to get cart total
function getCartTotal() {
    global $conn;
    $total = 0;
    
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product = getProductById($product_id);
            if ($product) {
                $total += $product['price'] * $quantity;
            }
        }
    }
    
    return $total;
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if current user is active
function isCurrentUserActive() {
    if (!isLoggedIn()) return true;
    global $conn;
    $user_id = (int)$_SESSION['user_id'];
    $sql = "SELECT active FROM users WHERE user_id = $user_id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        return isset($user['active']) ? (bool)$user['active'] : true;
    }
    return true;
}

// Function to check if current user is admin
function isAdmin() {
    return isset($_SESSION['user_email']) && $_SESSION['user_email'] === 'admin@surgicalequipment.com';
}

// Function to require login
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: " . BASE_URL . "pages/login.php");
        exit();
    }
}

// Function to add order
function addOrder($user_id, $total, $status = 'placed') {
    global $conn;
    $user_id = (int)$user_id;
    $total = (float)$total;
    $status = sanitize($status);
    
    $sql = "INSERT INTO orders (user_id, total, order_date, status) 
            VALUES ($user_id, $total, NOW(), '$status')";
    
    if ($conn->query($sql)) {
        return $conn->insert_id;
    }
    return false;
}

// Function to decrement product stock safely
function decrementProductStock($product_id, $quantity) {
    global $conn;
    $product_id = (int)$product_id;
    $quantity = (int)$quantity;

    $sql = "UPDATE products SET stock = stock - $quantity 
            WHERE product_id = $product_id AND stock >= $quantity";

    if ($conn->query($sql)) {
        return $conn->affected_rows > 0;
    }
    return false;
}

// Function to add order items
function addOrderItem($order_id, $product_id, $quantity, $price) {
    global $conn;
    $order_id = (int)$order_id;
    $product_id = (int)$product_id;
    $quantity = (int)$quantity;
    $price = (float)$price;
    
    $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
            VALUES ($order_id, $product_id, $quantity, $price)";
    
    return $conn->query($sql);
}

// Function to get user orders
function getUserOrders($user_id) {
    global $conn;
    $user_id = (int)$user_id;
    $sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC";
    $result = $conn->query($sql);
    if (!$result) {
        error_log("Database Query Error: " . $conn->error);
        return [];
    }
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Function to get order details
function getOrderDetails($order_id) {
    global $conn;
    $order_id = (int)$order_id;
    $sql = "SELECT o.*, oi.product_id, oi.quantity, oi.price, p.name 
            FROM order_items oi 
            JOIN orders o ON oi.order_id = o.order_id 
            JOIN products p ON oi.product_id = p.product_id 
            WHERE o.order_id = $order_id";
    $result = $conn->query($sql);
    if (!$result) {
        error_log("Database Query Error: " . $conn->error);
        return [];
    }
    return $result->fetch_all(MYSQLI_ASSOC);
}
?>
