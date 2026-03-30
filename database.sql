CREATE DATABASE IF NOT EXISTS backerscollection;
USE backerscollection;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'Cash on Delivery',
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Insert default admin: admin / admin123
INSERT INTO admins (username, password) VALUES ('admin', '$2y$10$wzN4mG24Jq42Pox.J73uLeP.N1o06fV8Z/lZ5xL136LzN81cWbYUK');

-- Insert sample categories
INSERT INTO categories (name) VALUES ('Cake Tools'), ('Ingredients'), ('Decorations'), ('Party Supplies');

-- Insert sample products
INSERT INTO products (category_id, name, description, price, image_url) VALUES
(1, 'Silicone Spatula Set', 'High heat resistant silicone spatulas ideal for mixing and scraping.', 250.00, 'spatula.jpg'),
(2, 'Premium Cocoa Powder 500g', 'Rich, dark cocoa powder perfect for baking.', 450.00, 'cocoa.jpg'),
(3, 'Edible Gold Flakes', 'Add a touch of luxury to your cakes and desserts.', 300.00, 'gold_flakes.jpg'),
(4, 'Happy Birthday Cake Topper', 'Acrylic golden cake topper.', 150.00, 'topper.jpg');
