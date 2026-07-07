<?php
// includes/db.php
$db_file = __DIR__ . '/../database.sqlite';
$is_new = !file_exists($db_file);

try {
    $db = new PDO('sqlite:' . $db_file);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    if ($is_new) {
        // Initialize tables
        $db->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                role TEXT NOT NULL DEFAULT 'user'
            );
            
            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                description TEXT,
                price REAL NOT NULL,
                image_url TEXT
            );

            CREATE TABLE IF NOT EXISTS orders (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                total_amount REAL NOT NULL,
                status TEXT NOT NULL DEFAULT 'PROCESSING',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id)
            );

            CREATE TABLE IF NOT EXISTS order_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_id INTEGER NOT NULL,
                product_id INTEGER NOT NULL,
                quantity INTEGER NOT NULL,
                price REAL NOT NULL,
                FOREIGN KEY (order_id) REFERENCES orders(id),
                FOREIGN KEY (product_id) REFERENCES products(id)
            );
        ");

        // Create default admin user (password: admin123)
        $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
        $db->exec("INSERT INTO users (username, password, role) VALUES ('admin', '$hashed_password', 'admin')");

        // Insert initial mock products
        $db->exec("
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
            ('Imperial Silk Scarf', 'Elegant silk scarf featuring dark geometric patterns and gold motifs.', 320.00, 'assets/images/scarf.png')
        ");
    }
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
