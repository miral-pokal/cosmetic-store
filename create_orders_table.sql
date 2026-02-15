-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    zip_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    notes TEXT,
    payment_method VARCHAR(50) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    tax DECIMAL(10,2) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    order_date DATETIME NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create order_items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id VARCHAR(100) NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Create products table (if not exists)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id VARCHAR(100) UNIQUE NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    product_image VARCHAR(255),
    category VARCHAR(100),
    description TEXT,
    stock_quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample products
INSERT INTO products (product_id, product_name, product_price, product_image, category, description, stock_quantity) VALUES
('FOUND001', 'FOUNDATION', 175.00, 'img/foundation.jpeg', 'makeup', 'High-quality foundation for perfect coverage', 50),
('CONC001', 'CONSILER', 394.00, 'img/concealer.jpeg', 'makeup', 'Professional concealer for flawless finish', 30),
('PRIM001', 'PRIMER', 605.00, 'img/primer.jpeg', 'makeup', 'Long-lasting makeup primer', 25),
('COMP001', 'COMPACT', 421.00, 'img/compact.jpeg', 'makeup', 'Compact powder for touch-ups', 40),
('LIP001', 'MATTE ATTACK TRANSFERPROOF LIPSTICK', 749.00, 'img/logo.png', 'makeup', 'Long-lasting matte lipstick', 35),
('SER001', 'NATURAL SERUM', 299.00, 'img/serum1.png', 'natural', 'Natural skin serum', 45),
('OIL001', 'ESSENTIAL OIL', 199.00, 'img/oil1.png', 'natural', 'Pure essential oil', 60),
('MASK001', 'FACE MASK', 399.00, 'img/mask1.png', 'natural', 'Rejuvenating face mask', 30),
('FACE001', 'GRAND FINALE MATTE SETTING MIST', 374.00, 'img/face1.png', 'face', 'Long-lasting matte setting mist', 40),
('FACE002', 'CITRUS GOT REAL DAILY MOISTURIZER', 749.00, 'img/face2.png', 'face', 'Daily moisturizer with citrus extracts', 35),
('FACE003', 'SET THE TONE TINTED >>> POWDER', 749.00, 'img/face3.png', 'face', 'Tinted powder for perfect finish', 30),
('FACE004', 'MAGIC WAND WATERPROOF CONCEALER', 849.00, 'img/face4.png', 'face', 'Waterproof concealer for flawless coverage', 25),
('FACE005', 'FACE FWD >> CORRECTER STICK', 174.00, 'img/face5.png', 'face', 'Color correcting stick for blemishes', 45),
('FACE006', 'GRAND FINALE HIGHLIGHTING SETTING MIST', 749.00, 'img/face6.png', 'face', 'Highlighting setting mist for glow', 30),
('FACE007', 'FACE FWD >> PRIMER STICK', 799.00, 'img/face7.png', 'face', 'Primer stick for smooth application', 35),
('FACE008', 'POWDER PLAY BANANA COMPACT', 649.00, 'img/face8.png', 'face', 'Banana powder compact for brightening', 40),
('FACE009', 'AQUAHOLIC PRIMING MOSISURIZER', 649.00, 'img/face9.png', 'face', 'Hydrating priming moisturizer', 30),
('FACE010', 'BASE OF GLORY PORE MINIMIZE PRIMER', 849.00, 'img/face10.png', 'face', 'Pore minimizing primer for smooth base', 25);

-- Create indexes for better performance
CREATE INDEX idx_orders_order_id ON orders(order_id);
CREATE INDEX idx_orders_email ON orders(email);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_order_items_order_id ON order_items(order_id);
CREATE INDEX idx_products_category ON products(category);
