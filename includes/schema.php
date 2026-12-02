<?php
/**
 * Database schema bootstrap for the Fashion with Footwear e-commerce project.
 *
 * This file is responsible for creating all required tables (if they do not yet exist)
 * and seeding essential baseline data such as an administrator account, demo categories,
 * and a couple of starter products. It is idempotent so it can safely be included on
 * every request without duplicating data.
 */

declare(strict_types=1);

/**
 * Initialize the database schema and seed data when required.
 *
 * @param PDO $pdo The PDO connection instance.
 */
function initializeDatabase(PDO $pdo, bool $isNewDatabase = false): void
{
    $pdo->exec('SET sql_mode = "STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION"');

    createUsersTable($pdo);
    upgradeUsersTable($pdo);
    createCategoriesTable($pdo);
    upgradeCategoriesTable($pdo);
    createProductsTable($pdo);
    upgradeProductsTable($pdo);
    createProductImagesTable($pdo);
    createWishlistTable($pdo);
    createCartItemsTable($pdo);
    upgradeCartItemsTable($pdo);
    createOrdersTable($pdo);
    upgradeOrdersTable($pdo);
    createOrderItemsTable($pdo);
    upgradeOrderItemsTable($pdo);

    seedAdminUser($pdo);
    // Only seed default categories when the database was just created.
    if ($isNewDatabase) {
        seedDefaultCategories($pdo);
    }
}

/**
 * Create the `users` table.
 */
function createUsersTable(PDO $pdo): void
{
    // Check if table exists, if not create fresh
    $tableExists = $pdo->query("SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users'")->fetch();
    
    if (!$tableExists) {
        $pdo->exec(
            <<<SQL
            CREATE TABLE users (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                email VARCHAR(120) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                profile_pic VARCHAR(255) DEFAULT NULL,
                shipping_phone VARCHAR(25) DEFAULT NULL,
                shipping_address TEXT DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            SQL
        );
    }
}

/**
 * Keep older local databases aligned to the two supported roles.
 */
function upgradeUsersTable(PDO $pdo): void
{
    $columns = [
        'shipping_phone' => "ALTER TABLE users ADD shipping_phone VARCHAR(25) DEFAULT NULL AFTER profile_pic",
        'shipping_address' => "ALTER TABLE users ADD shipping_address TEXT DEFAULT NULL AFTER shipping_phone",
    ];

    foreach ($columns as $column => $statement) {
        if (!tableColumnExists($pdo, 'users', $column)) {
            $pdo->exec($statement);
        }
    }

    $stmt = $pdo->prepare(
        "SELECT COLUMN_TYPE
         FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = 'users'
           AND COLUMN_NAME = 'role'"
    );
    $stmt->execute();
    $columnType = (string) $stmt->fetchColumn();

    if ($columnType !== '') {
        $pdo->exec("UPDATE users SET role = 'admin' WHERE role = 'seller'");
        $pdo->exec("ALTER TABLE users MODIFY role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer'");
    }
}

/**
 * Create the `categories` table.
 */
function createCategoriesTable(PDO $pdo): void
{
    $pdo->exec(
        <<<SQL
        CREATE TABLE IF NOT EXISTS categories (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            parent_id INT UNSIGNED DEFAULT NULL,
            name VARCHAR(120) NOT NULL,
            slug VARCHAR(150) NOT NULL UNIQUE,
            description TEXT DEFAULT NULL,
            image VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_categories_parent (parent_id),
            UNIQUE KEY uniq_categories_parent_name (parent_id, name),
            CONSTRAINT fk_categories_parent FOREIGN KEY (parent_id)
                REFERENCES categories(id)
                ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL
    );
}

function upgradeCategoriesTable(PDO $pdo): void
{
    if (!tableColumnExists($pdo, 'categories', 'parent_id')) {
        $pdo->exec("ALTER TABLE categories ADD parent_id INT UNSIGNED DEFAULT NULL AFTER id");
    }

    if (!tableIndexExists($pdo, 'categories', 'idx_categories_parent')) {
        $pdo->exec("ALTER TABLE categories ADD INDEX idx_categories_parent (parent_id)");
    }

    if (tableIndexIsUnique($pdo, 'categories', 'name')) {
        $pdo->exec("ALTER TABLE categories DROP INDEX name");
    }

    if (!tableIndexExists($pdo, 'categories', 'uniq_categories_parent_name')) {
        $pdo->exec("ALTER TABLE categories ADD UNIQUE KEY uniq_categories_parent_name (parent_id, name)");
    }

    if (!tableConstraintExists($pdo, 'categories', 'fk_categories_parent')) {
        $pdo->exec(
            "ALTER TABLE categories
             ADD CONSTRAINT fk_categories_parent FOREIGN KEY (parent_id)
             REFERENCES categories(id)
             ON DELETE SET NULL ON UPDATE CASCADE"
        );
    }

    removeFemaleCategories($pdo);
    promoteMaleCategories($pdo);
}

/** Remove female-only categories and their descendants from the storefront. */
function removeFemaleCategories(PDO $pdo): void
{
    $stmt = $pdo->query(
        "SELECT id
         FROM categories
         WHERE LOWER(TRIM(name)) IN ('female', 'females', 'women', 'womens', 'women''s', 'ladies', 'lady')"
    );
    $categoryIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

    if ($categoryIds === []) {
        return;
    }

    $allIds = $categoryIds;
    do {
        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $childrenStmt = $pdo->prepare("SELECT id FROM categories WHERE parent_id IN ({$placeholders})");
        $childrenStmt->execute($categoryIds);
        $categoryIds = array_map('intval', $childrenStmt->fetchAll(PDO::FETCH_COLUMN));
        $allIds = array_values(array_unique(array_merge($allIds, $categoryIds)));
    } while ($categoryIds !== []);

    $placeholders = implode(',', array_fill(0, count($allIds), '?'));
    $deleteStmt = $pdo->prepare("DELETE FROM categories WHERE id IN ({$placeholders})");
    $deleteStmt->execute($allIds);
}

/** Promote the children of the legacy Male category to top-level categories. */
function promoteMaleCategories(PDO $pdo): void
{
    $stmt = $pdo->query(
        "SELECT id
         FROM categories
         WHERE LOWER(TRIM(name)) IN ('male', 'males', 'men', 'mens', 'men''s')"
    );
    $parentIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

    if ($parentIds === []) {
        return;
    }

    $placeholders = implode(',', array_fill(0, count($parentIds), '?'));
    $promoteStmt = $pdo->prepare(
        "UPDATE categories
         SET parent_id = NULL
         WHERE parent_id IN ({$placeholders})"
    );
    $promoteStmt->execute($parentIds);

    $deleteStmt = $pdo->prepare("DELETE FROM categories WHERE id IN ({$placeholders})");
    $deleteStmt->execute($parentIds);
}

/**
 * Create the `products` table.
 */
function createProductsTable(PDO $pdo): void
{
    $pdo->exec(
        <<<SQL
        CREATE TABLE IF NOT EXISTS products (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            category_id INT UNSIGNED DEFAULT NULL,
            name VARCHAR(180) NOT NULL,
            slug VARCHAR(200) NOT NULL UNIQUE,
            description TEXT DEFAULT NULL,
            price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            stock INT UNSIGNED NOT NULL DEFAULT 0,
            sizes TEXT DEFAULT NULL,
            image VARCHAR(255) DEFAULT NULL,
            is_featured TINYINT(1) NOT NULL DEFAULT 0,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT fk_products_category FOREIGN KEY (category_id)
                REFERENCES categories(id)
                ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL
    );
}

function upgradeProductsTable(PDO $pdo): void
{
    if (!tableColumnExists($pdo, 'products', 'sizes')) {
        $pdo->exec("ALTER TABLE products ADD sizes TEXT DEFAULT NULL AFTER stock");
        $pdo->exec("UPDATE products SET sizes = '[\"6\",\"7\",\"8\",\"9\",\"10\"]' WHERE sizes IS NULL");
    }
}

function createProductImagesTable(PDO $pdo): void
{
    $pdo->exec(
        <<<SQL
        CREATE TABLE IF NOT EXISTS product_images (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            product_id INT UNSIGNED NOT NULL,
            image_path VARCHAR(255) NOT NULL,
            sort_order INT UNSIGNED NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_product_images_product (product_id),
            CONSTRAINT fk_product_images_product FOREIGN KEY (product_id)
                REFERENCES products(id)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL
    );
}

/**
 * Create the `wishlist` table.
 */
function createWishlistTable(PDO $pdo): void
{
    $pdo->exec(
        <<<SQL
        CREATE TABLE IF NOT EXISTS wishlist (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            product_id INT UNSIGNED NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_user_product (user_id, product_id),
            CONSTRAINT fk_wishlist_user FOREIGN KEY (user_id)
                REFERENCES users(id)
                ON DELETE CASCADE ON UPDATE CASCADE,
            CONSTRAINT fk_wishlist_product FOREIGN KEY (product_id)
                REFERENCES products(id)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL
    );
}

/**
 * Create the `cart_items` table.
 */
function createCartItemsTable(PDO $pdo): void
{
    $pdo->exec(
        <<<SQL
        CREATE TABLE IF NOT EXISTS cart_items (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            product_id INT UNSIGNED NOT NULL,
            selected_size VARCHAR(20) NOT NULL DEFAULT 'One Size',
            quantity INT UNSIGNED NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_cart_user_product_size (user_id, product_id, selected_size),
            CONSTRAINT fk_cart_user FOREIGN KEY (user_id)
                REFERENCES users(id)
                ON DELETE CASCADE ON UPDATE CASCADE,
            CONSTRAINT fk_cart_product FOREIGN KEY (product_id)
                REFERENCES products(id)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL
    );
}

/**
 * Create the `orders` table.
 */
function upgradeCartItemsTable(PDO $pdo): void
{
    if (!tableColumnExists($pdo, 'cart_items', 'selected_size')) {
        $pdo->exec("ALTER TABLE cart_items ADD selected_size VARCHAR(20) NOT NULL DEFAULT 'One Size' AFTER product_id");
    }
    if (!tableIndexExists($pdo, 'cart_items', 'idx_cart_product')) {
        $pdo->exec('ALTER TABLE cart_items ADD INDEX idx_cart_product (product_id)');
    }
    if (tableIndexExists($pdo, 'cart_items', 'uniq_cart_user_product')) {
        $pdo->exec('ALTER TABLE cart_items DROP FOREIGN KEY fk_cart_user, DROP FOREIGN KEY fk_cart_product');
        $pdo->exec('ALTER TABLE cart_items DROP INDEX uniq_cart_user_product');
        $pdo->exec('ALTER TABLE cart_items ADD INDEX idx_cart_user (user_id)');
        $pdo->exec(
            'ALTER TABLE cart_items
             ADD CONSTRAINT fk_cart_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
             ADD CONSTRAINT fk_cart_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE'
        );
    }
    if (!tableIndexExists($pdo, 'cart_items', 'uniq_cart_user_product_size')) {
        $pdo->exec('ALTER TABLE cart_items ADD UNIQUE KEY uniq_cart_user_product_size (user_id, product_id, selected_size)');
    }
}

function createOrdersTable(PDO $pdo): void
{
    $pdo->exec(
        <<<SQL
        CREATE TABLE IF NOT EXISTS orders (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            status ENUM('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
            payment_status ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
            total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            shipping_method VARCHAR(60) DEFAULT NULL,
            shipping_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            payment_method VARCHAR(60) DEFAULT NULL,
            razorpay_order_id VARCHAR(120) DEFAULT NULL,
            razorpay_payment_id VARCHAR(120) DEFAULT NULL,
            razorpay_signature VARCHAR(255) DEFAULT NULL,
            order_notes TEXT DEFAULT NULL,
            shipping_name VARCHAR(150) DEFAULT NULL,
            shipping_phone VARCHAR(25) DEFAULT NULL,
            shipping_address TEXT DEFAULT NULL,
            estimated_delivery_date DATE DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT fk_orders_user FOREIGN KEY (user_id)
                REFERENCES users(id)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL
    );
}

/**
 * Add checkout metadata columns to older local databases.
 */
function upgradeOrdersTable(PDO $pdo): void
{
    $columns = [
        'shipping_method' => "ALTER TABLE orders ADD shipping_method VARCHAR(60) DEFAULT NULL AFTER total",
        'shipping_fee'    => "ALTER TABLE orders ADD shipping_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER shipping_method",
        'payment_method'  => "ALTER TABLE orders ADD payment_method VARCHAR(60) DEFAULT NULL AFTER shipping_fee",
        'razorpay_order_id' => "ALTER TABLE orders ADD razorpay_order_id VARCHAR(120) DEFAULT NULL AFTER payment_method",
        'razorpay_payment_id' => "ALTER TABLE orders ADD razorpay_payment_id VARCHAR(120) DEFAULT NULL AFTER razorpay_order_id",
        'razorpay_signature' => "ALTER TABLE orders ADD razorpay_signature VARCHAR(255) DEFAULT NULL AFTER razorpay_payment_id",
        'order_notes'     => "ALTER TABLE orders ADD order_notes TEXT DEFAULT NULL AFTER razorpay_signature",
        'shipping_name'   => "ALTER TABLE orders ADD shipping_name VARCHAR(150) DEFAULT NULL AFTER order_notes",
        'shipping_phone'  => "ALTER TABLE orders ADD shipping_phone VARCHAR(25) DEFAULT NULL AFTER shipping_name",
        'shipping_address' => "ALTER TABLE orders ADD shipping_address TEXT DEFAULT NULL AFTER shipping_phone",
        'estimated_delivery_date' => "ALTER TABLE orders ADD estimated_delivery_date DATE DEFAULT NULL AFTER shipping_address",
    ];

    foreach ($columns as $column => $statement) {
        if (!tableColumnExists($pdo, 'orders', $column)) {
            $pdo->exec($statement);
        }
    }
}

function tableColumnExists(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table
           AND COLUMN_NAME = :column"
    );
    $stmt->execute([
        ':table'  => $table,
        ':column' => $column,
    ]);

    return (int) $stmt->fetchColumn() > 0;
}

function tableIndexExists(PDO $pdo, string $table, string $index): bool
{
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM INFORMATION_SCHEMA.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table
           AND INDEX_NAME = :index_name"
    );
    $stmt->execute([
        ':table'      => $table,
        ':index_name' => $index,
    ]);

    return (int) $stmt->fetchColumn() > 0;
}

function tableIndexIsUnique(PDO $pdo, string $table, string $index): bool
{
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM INFORMATION_SCHEMA.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table
           AND INDEX_NAME = :index_name
           AND NON_UNIQUE = 0"
    );
    $stmt->execute([
        ':table'      => $table,
        ':index_name' => $index,
    ]);

    return (int) $stmt->fetchColumn() > 0;
}

function tableConstraintExists(PDO $pdo, string $table, string $constraint): bool
{
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
         WHERE CONSTRAINT_SCHEMA = DATABASE()
           AND TABLE_NAME = :table
           AND CONSTRAINT_NAME = :constraint_name"
    );
    $stmt->execute([
        ':table'           => $table,
        ':constraint_name' => $constraint,
    ]);

    return (int) $stmt->fetchColumn() > 0;
}

/**
 * Create the `order_items` table.
 */
function createOrderItemsTable(PDO $pdo): void
{
    $pdo->exec(
        <<<SQL
        CREATE TABLE IF NOT EXISTS order_items (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            order_id INT UNSIGNED NOT NULL,
            product_id INT UNSIGNED NOT NULL,
            selected_size VARCHAR(20) NOT NULL DEFAULT 'One Size',
            quantity INT UNSIGNED NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_order_items_order FOREIGN KEY (order_id)
                REFERENCES orders(id)
                ON DELETE CASCADE ON UPDATE CASCADE,
            CONSTRAINT fk_order_items_product FOREIGN KEY (product_id)
                REFERENCES products(id)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        SQL
    );
}

function upgradeOrderItemsTable(PDO $pdo): void
{
    if (!tableColumnExists($pdo, 'order_items', 'selected_size')) {
        $pdo->exec("ALTER TABLE order_items ADD selected_size VARCHAR(20) NOT NULL DEFAULT 'One Size' AFTER product_id");
    }
}

/**
 * Seed a default administrator if no admin account exists.
 */
function seedAdminUser(PDO $pdo): void
{
    // Admin user is handled with static credentials in admin/login.php
    // No admin data in users table
}

/**
 * Seed a baseline set of categories if the table is empty.
 */
function seedDefaultCategories(PDO $pdo): void
{
    $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
    if ((int) $stmt->fetchColumn() > 0) {
        return;
    }

    $categories = [
        ['Sneakers', 'Casual sneakers for everyday comfort', 'Image/shoes.jpeg'],
        ['Formal Shoes', 'Elegant designs suitable for office and events', 'Image/shoes1.jpeg'],
        ['Sportswear', 'High-performance footwear for fitness enthusiasts', 'https://via.placeholder.com/400x300?text=Sportswear'],
    ];

    $insert = $pdo->prepare(
        "INSERT INTO categories (name, slug, description, image) VALUES (:name, :slug, :description, :image)"
    );

    foreach ($categories as [$name, $description, $image]) {
        $insert->execute([
            ':name'        => $name,
            ':slug'        => generateSlug($name),
            ':description' => $description,
            ':image'       => $image,
        ]);
    }
}

/**
 * Seed sample products if none exist.
 */
function seedSampleProducts(PDO $pdo): void
{
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    if ((int) $stmt->fetchColumn() > 0) {
        return;
    }

    $stmt = $pdo->query("SELECT id, name FROM categories");
    $categories = $stmt->fetchAll();

    if (empty($categories)) {
        return;
    }

    $products = [
        [
            'name'        => 'Velocity Runner',
            'description' => 'Lightweight running shoe with breathable mesh upper and responsive cushioning.',
            'price'       => 89.99,
            'image'       => 'https://via.placeholder.com/400x300?text=Velocity+Runner',
            'stock'       => 25,
            'is_featured' => 1,
        ],
        [
            'name'        => 'Executive Oxford',
            'description' => 'Polished oxford crafted from premium leather with padded insoles for day-long comfort.',
            'price'       => 129.50,
            'image'       => 'https://via.placeholder.com/400x300?text=Executive+Oxford',
            'stock'       => 15,
            'is_featured' => 1,
        ],
        [
            'name'        => 'Trail Blazer',
            'description' => 'Rugged outdoor shoe with superior grip and water-resistant upper.',
            'price'       => 99.00,
            'image'       => 'https://via.placeholder.com/400x300?text=Trail+Blazer',
            'stock'       => 18,
            'is_featured' => 0,
        ],
    ];

    $insert = $pdo->prepare(
        "INSERT INTO products (category_id, name, slug, description, price, stock, image, is_featured) 
         VALUES (:category_id, :name, :slug, :description, :price, :stock, :image, :is_featured)"
    );

    $categoryIds = array_column($categories, 'id');
    $categoryCount = count($categoryIds);

    foreach ($products as $product) {
        $categoryId = $categoryIds[array_rand($categoryIds)];
        $insert->execute([
            ':category_id' => $categoryId,
            ':name'        => $product['name'],
            ':slug'        => generateSlug($product['name']),
            ':description' => $product['description'],
            ':price'       => $product['price'],
            ':stock'       => $product['stock'],
            ':image'       => $product['image'],
            ':is_featured' => $product['is_featured'],
        ]);
    }
}

/**
 * Generate a URL friendly slug for a given string.
 */
function generateSlug(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/i', '-', $value);
    $value = trim($value, '-');

    return $value ?: uniqid();
}


