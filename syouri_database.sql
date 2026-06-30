-- 1. جدول المستخدمين والتجار
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150_CONNECTION) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    company_name VARCHAR(150), -- اسم محل التاجر أو شركته
    role ENUM('admin', 'merchant') DEFAULT 'merchant',
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending', -- الأدمن لازم يوافق عليه أولاً
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. جدول الأقسام الفئات (شنط، بكل، ساعات، إكسسوارات)
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    image VARCHAR(255), -- صورة القسم الدائرية مثل الموقع الأصلي
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. جدول المنتجات وأسعار الجملة
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    wholesale_price DECIMAL(10, 2) NOT NULL, -- سعر الجملة بالشيكل
    min_quantity INT DEFAULT 12, -- الحد الأدنى للطلب من هذا الصنف (مثلاً دستة)
    image VARCHAR(255) NOT NULL,
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);