CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'PROCESSING',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password, role) VALUES ('admin', '$2y$10$uB9NL.ITbZ5V.yA.e5LpJOfQD1tMPz6WgMgjvKXcBudo.M1GXXYmO', 'admin');

INSERT INTO products (name, description, price, image_url) VALUES 
('Aether Chronograph', 'Luxury mechanical watch with silver and gold accents.', 4500.00, 'assets/images/watch.png'),
('Noir Leather Tote', 'Minimalist designer handbag crafted from premium leather.', 2200.00, 'assets/images/handbag.png'),
('Velocity Sneakers', 'Sleek futuristic design with premium materials.', 850.00, 'assets/images/sneakers.png'),
('Eclipse Shades', 'Gold-framed sunglasses with dark tinted lenses.', 450.00, 'assets/images/sunglasses.png'),
('Aura Crystal Perfume', 'High-end designer perfume with notes of midnight orchid and amber.', 350.00, 'assets/images/perfume.png'),
('Onyx Stilettos', 'Elegant black stiletto high heels with subtle gold detailing.', 1250.00, 'assets/images/heels.png'),
('Signature Leather Wallet', 'Textured premium men''s leather wallet with silver emblem.', 580.00, 'assets/images/wallet.png'),
('Eternity Diamond Ring', 'Brilliant cut diamond engagement ring in a platinum setting.', 12500.00, 'assets/images/ring.png'),
('Executive Briefcase', 'Premium Italian leather briefcase with gold locks.', 3200.00, 'assets/images/briefcase.png'),
('Lumina Diamond Necklace', 'Elegant modern diamond necklace on velvet display.', 8500.00, 'assets/images/necklace.png'),
('Heritage Fountain Pen', 'Black lacquer finish fountain pen with gold trim.', 890.00, 'assets/images/pen.png'),
('Obsidian Cufflinks', 'Luxurious gold and onyx cufflinks for the modern gentleman.', 450.00, 'assets/images/cufflinks.png'),
('Acoustic Over-Ear Headphones', 'Matte black designer headphones with premium leather earcups.', 1100.00, 'assets/images/headphones.png'),
('Imperial Silk Scarf', 'Elegant silk scarf featuring dark geometric patterns and gold motifs.', 320.00, 'assets/images/scarf.png');
