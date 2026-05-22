<?php
// ==================== DATABASE CONFIGURATION ====================
$host       = "localhost";
$dbname     = "bloom_boutique";      
$username   = "madudb";              
$password   = "Madubashini@123";     

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2 style='color:green'>✅ Connected Successfully!</h2>";

   
    $conn->exec("DROP TABLE IF EXISTS order_payments");
    $conn->exec("DROP TABLE IF EXISTS order_details");
    $conn->exec("DROP TABLE IF EXISTS order_items");
    $conn->exec("DROP TABLE IF EXISTS orders");
    $conn->exec("DROP TABLE IF EXISTS products");
    $conn->exec("DROP TABLE IF EXISTS users");

    echo "<p style='color:orange'>Old tables dropped.</p>";

    

    // 1. Users Table
    $conn->exec("CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        email VARCHAR(150) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        address TEXT,
        role ENUM('customer', 'admin') DEFAULT 'customer',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 2. Products Table
    $conn->exec("CREATE TABLE products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        stock INT DEFAULT 0,
        category VARCHAR(100),
        image VARCHAR(255),
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 3. Orders Table
    $conn->exec("CREATE TABLE orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id VARCHAR(50) UNIQUE NOT NULL,
        user_id INT NULL,
        total_amount DECIMAL(10,2) NOT NULL,
        status ENUM('pending', 'processing', 'delivered', 'cancelled') DEFAULT 'pending',
        payment_method VARCHAR(50),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    )");

    // 4. Order Items
    $conn->exec("CREATE TABLE order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
    )");

    // 5. Order Details
    $conn->exec("CREATE TABLE order_details (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        shipping_address TEXT NOT NULL,
        delivery_notes TEXT NULL,
        estimated_delivery DATE NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
    )");

    // 6. Order Payments
    $conn->exec("CREATE TABLE order_payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        payment_method VARCHAR(20) NOT NULL,
        card_name VARCHAR(150) NULL,
        masked_card VARCHAR(20) NULL,
        expiry VARCHAR(10) NULL,
        hashed_pin VARCHAR(255) NULL,
        transaction_id VARCHAR(100) NULL,
        status ENUM('pending', 'success', 'failed') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
    )");
       $conn->exec("CREATE TABLE IF NOT EXISTS blog_posts (
       id INT AUTO_INCREMENT PRIMARY KEY,
       title VARCHAR(255) NOT NULL,
       slug VARCHAR(255) UNIQUE NOT NULL,
       content TEXT NOT NULL,
       image VARCHAR(255),
       category VARCHAR(100),
       status ENUM('published', 'draft') DEFAULT 'published',
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    );");

    echo "<h3 style='color:green'>🎉 All Tables Created Successfully!</h3>";

    // ====================  ADMIN ====================
    $admin_email = "admin@bloomboutique.lk";
    $admin_password = password_hash("admin123", PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT IGNORE INTO users 
        (first_name, last_name, email, password, role) 
        VALUES ('Super', 'Admin', ?, ?, 'admin')");
    $stmt->execute([$admin_email, $admin_password]);

    echo "<h3 style='color:green'>👑 Default Admin Account Created</h3>";
    echo "<p><strong>Email:</strong> admin@bloomboutique.lk</p>";
    echo "<p><strong>Password:</strong> admin123</p>";

    //  SAMPLE PRODUCTS 
    $sample_products = [
        ["Rose Bouquet", "Beautiful fresh red roses", 4500.00, 25, "Flowers", "https://picsum.photos/id/1015/600/400"],
        ["Lily Arrangement", "Elegant white lilies with greenery", 5200.00, 18, "Flowers", "https://picsum.photos/id/201/600/400"],
        ["Tulip Mix", "Colorful tulips for any occasion", 3800.00, 30, "Flowers", "https://picsum.photos/id/251/600/400"],
        ["Orchid Plant", "Premium orchid in decorative pot", 6800.00, 12, "Plants", "https://picsum.photos/id/870/600/400"]
    ];

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, category, image) VALUES (?, ?, ?, ?, ?, ?)");

    foreach ($sample_products as $p) {
        $stmt->execute($p);
    }

    echo "<h3 style='color:green'>🌸 Sample Products Added</h3>";

} catch(PDOException $e) {
    echo "<h2 style='color:red'>❌ Error: " . $e->getMessage() . "</h2>";
}
?>