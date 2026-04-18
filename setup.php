<?php
/*
    DATABASE SETUP SCRIPT
    Run this script once to create all necessary tables and sample data.
    Access: http://localhost/SUR/setup.php
*/

$conn = new mysqli('localhost', 'root', '', '');

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS surgical_equipment";
$conn->query($sql);

// Select database
$conn->select_db("surgical_equipment");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    active INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql);

// Ensure active column exists for existing user tables
$result = $conn->query("SHOW COLUMNS FROM users LIKE 'active'");
if ($result && $result->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN active INT DEFAULT 1");
}

// Create categories table
$sql = "CREATE TABLE IF NOT EXISTS categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    active INT DEFAULT 1
)";
$conn->query($sql);

// Create products table
$sql = "CREATE TABLE IF NOT EXISTS products (
    product_id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    active INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
)";
$conn->query($sql);

// Ensure image column exists for existing product tables
$result = $conn->query("SHOW COLUMNS FROM products LIKE 'image'");
if ($result && $result->num_rows === 0) {
    $conn->query("ALTER TABLE products ADD COLUMN image VARCHAR(255)");
}

// Create orders table
$sql = "CREATE TABLE IF NOT EXISTS orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(user_id)
)";
$conn->query($sql);

// Create order_items table
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
)";
$conn->query($sql);

// Insert sample categories
$categories = [
    ['name' => 'Cone Equipment', 'description' => 'Surgical cone and aspiration equipment'],
    ['name' => 'Surgical Instruments', 'description' => 'Precision surgical instruments'],
    ['name' => 'Diagnostic Equipment', 'description' => 'Medical diagnostic devices'],
    ['name' => 'Protective Equipment', 'description' => 'Gloves, masks, and protective gear'],
];

foreach ($categories as $cat) {
    $sql = "INSERT IGNORE INTO categories (name, description) VALUES ('{$cat['name']}', '{$cat['description']}')";
    $conn->query($sql);
}

// Insert sample products - Cone Equipment
$products = [
    // Cone Equipment
    [1, 'Surgical Aspiration Cone', 'High-precision surgical aspiration cone for precise tissue removal. Made from medical-grade stainless steel.', 149.99, 50, 'uploads/surgical-aspiration-cone.svg'],
    [1, 'Cone Tip Applicator Set (10pc)', 'Set of 10 sterile cone tip applicators for surgical procedures. Single-use, individually packaged.', 79.99, 100, 'uploads/cone-tip-applicator-set.svg'],
    [1, 'Dual Action Surgical Cone', 'Advanced dual-action aspiration cone with variable suction control for enhanced surgical precision.', 299.99, 30, 'uploads/dual-action-surgical-cone.svg'],
    [1, 'Titanium Surgical Cone', 'Premium titanium surgical cone with superior durability and biocompatibility. Reusable and sterilizable.', 449.99, 20, 'uploads/titanium-surgical-cone.svg'],
    
    // Surgical Instruments
    [2, 'Precision Forceps Set', 'Complete set of 5 precision surgical forceps with ergonomic handles and replaceable tips.', 189.99, 40, 'uploads/precision-forceps-set.svg'],
    [2, 'Surgical Retractor Kit', 'Multi-purpose surgical retractor kit with 8 different blade sizes for various procedures.', 259.99, 35, 'uploads/surgical-retractor-kit.svg'],
    [2, 'Microsuction Handpiece', 'Professional-grade microsuction handpiece for ENT and surgical procedures.', 399.99, 15, 'uploads/microsuction-handpiece.svg'],
    
    // Diagnostic Equipment
    [3, 'Digital Otoscope', 'High-definition digital otoscope with integrated camera and video recording capability.', 549.99, 10, 'uploads/digital-otoscope.svg'],
    [3, 'LED Surgical Headlight', 'Adjustable LED surgical headlight with rechargeable battery and multiple intensity levels.', 199.99, 25, 'uploads/led-surgical-headlight.svg'],
    [3, 'Portable Ultrasound System', 'Compact portable ultrasound diagnostic system with multiple probe options.', 2499.99, 5, 'uploads/portable-ultrasound-system.svg'],
    
    // Protective Equipment
    [4, 'Medical Gloves Box (100pc)', 'Box of 100 sterile latex-free medical examination gloves, hypoallergenic and textured.', 24.99, 200, 'uploads/medical-gloves-box.svg'],
    [4, 'Surgical Face Masks (50pc)', 'Box of 50 3-ply surgical face masks with adjustable ear loops and comfortable fit.', 19.99, 300, 'uploads/surgical-face-masks.svg'],
    [4, 'Full Body Protective Suit', 'Disposable full body protective suit with hood, boots, and gloves. Type 5/6 certified.', 49.99, 150, 'uploads/full-body-protective-suit.svg'],
];

foreach ($products as $prod) {
    $sql = "INSERT IGNORE INTO products (category_id, name, description, price, stock, image) 
            VALUES ({$prod[0]}, '{$prod[1]}', '{$prod[2]}', {$prod[3]}, {$prod[4]}, '{$prod[5]}')";
    $conn->query($sql);
}

// Insert admin user
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT IGNORE INTO users (name, email, password) VALUES ('Admin', 'admin@surgicalequipment.com', '$admin_password')";
$conn->query($sql);

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Setup Complete</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f4f4f4; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #2d5016; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #2d5016; color: white; }
        a { color: #2d5016; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✓ Database Setup Complete!</h1>
        <div class="success">All tables have been created and sample data has been inserted successfully.</div>
        
        <h2>Database Information</h2>
        <table>
            <tr>
                <th>Item</th>
                <th>Details</th>
            </tr>
            <tr>
                <td><strong>Database Name</strong></td>
                <td>surgical_equipment</td>
            </tr>
            <tr>
                <td><strong>Tables Created</strong></td>
                <td>users, categories, products, orders, order_items</td>
            </tr>
            <tr>
                <td><strong>Sample Categories</strong></td>
                <td>4 (Cone Equipment, Surgical Instruments, Diagnostic Equipment, Protective Equipment)</td>
            </tr>
            <tr>
                <td><strong>Sample Products</strong></td>
                <td>13 surgical equipment items with cone equipment focus</td>
            </tr>
            <tr>
                <td><strong>Admin Credentials</strong></td>
                <td>Email: admin@surgicalequipment.com | Password: admin123</td>
            </tr>
        </table>

        <div class="info" style="margin-top: 20px;">
            <h3>Next Steps:</h3>
            <ul>
                <li>Visit <a href="http://localhost/SUR/">http://localhost/SUR/</a> to view the website</li>
                <li>Login with admin credentials to access the admin panel</li>
                <li>Delete this setup.php file after setup is complete</li>
                <li>Create user accounts and start shopping!</li>
            </ul>
        </div>

        <div style="margin-top: 30px; text-align: center;">
            <a href="http://localhost/SUR/" style="display: inline-block; padding: 12px 24px; background: #2d5016; color: white; border-radius: 4px; text-decoration: none;">Go to Website</a>
        </div>
    </div>
</body>
</html>
