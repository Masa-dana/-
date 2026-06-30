<?php
include 'db.php';

echo "<h2>جاري تهيئة وإنشاء جداول قاعدة بيانات السيوري...</h2>";

// 1. كود إنشاء جدول المستخدمين والتجار
$table_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    company_name VARCHAR(150),
    role ENUM('admin', 'merchant') DEFAULT 'merchant',
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// 2. كود إنشاء جدول الأقسام
$table_categories = "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// 3. كود إنشاء جدول المنتجات
$table_products = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    wholesale_price DECIMAL(10, 2) NOT NULL,
    min_quantity INT DEFAULT 12,
    image VARCHAR(255) NOT NULL,
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
)";

// تنفيذ الأوامر وفحص النجاح
if ($conn->query($table_users) === TRUE) {
    echo "<p style='color: green;'>✓ تم إنشاء جدول المستخدمين (users) بنجاح.</p>";
} else {
    echo "<p style='color: red;'>✗ خطأ في جدول المستخدمين: " . $conn->error . "</p>";
}

if ($conn->query($table_categories) === TRUE) {
    echo "<p style='color: green;'>✓ تم إنشاء جدول الأقسام (categories) بنجاح.</p>";
} else {
    echo "<p style='color: red;'>✗ خطأ في جدول الأقسام: " . $conn->error . "</p>";
}

if ($conn->query($table_products) === TRUE) {
    echo "<p style='color: green;'>✓ تم إنشاء جدول المنتجات (products) بنجاح.</p>";
} else {
    echo "<p style='color: red;'>✗ خطأ في جدول المنتجات: " . $conn->error . "</p>";
}

echo "<br><a href='index.php' style='padding: 10px 20px; background: #002D62; color: white; text-decoration: none; border-radius: 5px;'>الانتقال للصفحة الرئيسية للمتجر 🚀</a>";
?>