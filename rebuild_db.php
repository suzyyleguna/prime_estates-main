<?php
// rebuild_db.php — Script to recreate and seed the primeestates_db database.
// Uses the actual model classes to encrypt and hash data properly.

require_once __DIR__ . '/config/database.php';

try {
    echo "Starting database rebuild for database: " . Database::getInstance()->getConnection()->query("SELECT DATABASE()")->fetchColumn() . "\n";

    // Disable foreign key checks for dropping tables
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");

    // Drop tables if they exist
    $tables = ['payments', 'inquiries', 'agent_profiles', 'properties', 'activity_logs', 'settings', 'user_roles', 'roles', 'users'];
    foreach ($tables as $table) {
        $pdo->exec("DROP TABLE IF EXISTS `$table` CASCADE;");
        echo "Dropped table (if existed): $table\n";
    }

    // Enable foreign key checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    // 1. Roles table
    $pdo->exec("
        CREATE TABLE `roles` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(50) NOT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "Created table: roles\n";

    $pdo->exec("INSERT INTO `roles` (`id`, `name`) VALUES (1, 'admin'), (2, 'user'), (3, 'agent');");
    echo "Seeded roles table.\n";

    // 2. Users table (username and email are encrypted, password is hashed)
    $pdo->exec("
        CREATE TABLE `users` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `username` varchar(255) NOT NULL,
            `email` varchar(255) NOT NULL,
            `password` varchar(255) NOT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "Created table: users\n";

    // 3. User Roles table
    $pdo->exec("
        CREATE TABLE `user_roles` (
            `user_id` int(11) NOT NULL,
            `role_id` int(11) NOT NULL,
            PRIMARY KEY (`user_id`, `role_id`),
            KEY `role_id` (`role_id`),
            CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "Created table: user_roles\n";

    // 4. Settings table
    $pdo->exec("
        CREATE TABLE `settings` (
            `setting_key` varchar(100) NOT NULL,
            `setting_value` text DEFAULT NULL,
            PRIMARY KEY (`setting_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "Created table: settings\n";

    $pdo->exec("
        INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
        ('contact_email', 'support@primeestates.com'),
        ('footer_text', '© 2026 Prime Estates Management System'),
        ('system_name', 'PrimeEstates');
    ");
    echo "Seeded settings table.\n";

    // 5. Properties table
    $pdo->exec("
        CREATE TABLE `properties` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` text NOT NULL,
            `description` text DEFAULT NULL,
            `price` decimal(15,2) DEFAULT 0.00,
            `location` text DEFAULT NULL,
            `property_type` varchar(50) DEFAULT NULL,
            `image_url` text DEFAULT NULL,
            `owner_type` varchar(20) DEFAULT 'admin',
            `agent_id` int(11) DEFAULT NULL,
            `status` varchar(20) DEFAULT 'available',
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "Created table: properties\n";

    // 6. Inquiries table
    $pdo->exec("
        CREATE TABLE `inquiries` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `property_id` int(11) DEFAULT NULL,
            `name` text NOT NULL,
            `email` text NOT NULL,
            `message` text NOT NULL,
            `reply` text DEFAULT NULL,
            `replied_at` timestamp NULL DEFAULT NULL,
            `client_replied` tinyint(4) DEFAULT 0,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            CONSTRAINT `inquiries_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "Created table: inquiries\n";

    // 7. Agent Profiles table
    $pdo->exec("
        CREATE TABLE `agent_profiles` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL,
            `bio` text DEFAULT NULL,
            `phone` varchar(50) DEFAULT NULL,
            `photo_url` varchar(255) DEFAULT NULL,
            `license_number` varchar(100) DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            CONSTRAINT `agent_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "Created table: agent_profiles\n";

    // 8. Payments table
    $pdo->exec("
        CREATE TABLE `payments` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL,
            `property_id` int(11) NOT NULL,
            `inquiry_id` int(11) NOT NULL,
            `amount` decimal(15,2) NOT NULL,
            `status` varchar(20) DEFAULT 'completed',
            `notified` tinyint(1) DEFAULT 0,
            `paid_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
            CONSTRAINT `payments_ibfk_3` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "Created table: payments\n";

    // 9. Activity Logs table
    $pdo->exec("
        CREATE TABLE `activity_logs` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) DEFAULT NULL,
            `action` varchar(255) NOT NULL,
            `details` text DEFAULT NULL,
            `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo "Created table: activity_logs\n";

    // Seed Users using user class/encryption logic
    $userModel = new User();

    // Admin
    $adminId = $userModel->create([
        'username' => 'admin',
        'email' => 'admin@primeestates.com',
        'password' => password_hash('Admin@123!', PASSWORD_DEFAULT)
    ]);
    $pdo->exec("INSERT INTO user_roles (user_id, role_id) VALUES ($adminId, 1);");
    echo "Admin user created successfully (username: admin, email: admin@primeestates.com, pwd: Admin@123!)\n";

    // Agent
    $agentUserId = $userModel->create([
        'username' => 'agent',
        'email' => 'agent@primeestates.com',
        'password' => password_hash('Agent@123!', PASSWORD_DEFAULT)
    ]);
    $pdo->exec("INSERT INTO user_roles (user_id, role_id) VALUES ($agentUserId, 3);");
    
    // Seed Agent Profile
    $stmt = $pdo->prepare("INSERT INTO agent_profiles (user_id, bio, phone, photo_url, license_number) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $agentUserId,
        'Professional Real Estate Broker specialized in Dar es Salaam properties.',
        '+255 712 345 678',
        'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=200',
        'PE-2026-0001'
    ]);
    $agentProfileId = $pdo->lastInsertId();
    echo "Agent user and profile created successfully (username: agent, email: agent@primeestates.com, pwd: Agent@123!)\n";

    // Client/User
    $clientId = $userModel->create([
        'username' => 'client',
        'email' => 'client@primeestates.com',
        'password' => password_hash('Client@123!', PASSWORD_DEFAULT)
    ]);
    $pdo->exec("INSERT INTO user_roles (user_id, role_id) VALUES ($clientId, 2);");
    echo "Client user created successfully (username: client, email: client@primeestates.com, pwd: Client@123!)\n";

    // Seed Properties
    $propertyModel = new Property();

    $properties = [
        [
            'name' => 'Modern Coastal Villa',
            'description' => 'A stunning villa with ocean views and modern amenities.',
            'price' => 18500000.00,
            'location' => 'Dar es Salaam',
            'property_type' => 'House',
            'image_url' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&q=80&w=800',
            'owner_type' => 'admin',
            'agent_id' => null
        ],
        [
            'name' => 'Urban Sky Apartment',
            'description' => 'Contemporary living in the heart of Arusha.',
            'price' => 45000000.00,
            'location' => 'Arusha',
            'property_type' => 'Apartment',
            'image_url' => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&q=80&w=800',
            'owner_type' => 'admin',
            'agent_id' => null
        ],
        [
            'name' => 'Lakeside Retreat',
            'description' => 'Serene lakeside living with private dock access.',
            'price' => 62000000.00,
            'location' => 'Mwanza',
            'property_type' => 'House',
            'image_url' => 'https://images.unsplash.com/photo-1599809275372-e1cb338b2586?auto=format&fit=crop&q=80&w=800',
            'owner_type' => 'admin',
            'agent_id' => null
        ],
        [
            'name' => 'Tropical White Villa',
            'description' => 'Exotic white villa surrounded by palm trees.',
            'price' => 75500000.00,
            'location' => 'Zanzibar',
            'property_type' => 'Villa',
            'image_url' => 'https://images.unsplash.com/photo-1627140499211-12c8b072b0fc?auto=format&fit=crop&q=80&w=800',
            'owner_type' => 'agent',
            'agent_id' => $agentProfileId
        ],
        [
            'name' => 'Dodoma Family Haven',
            'description' => 'Perfect family home with spacious backyard.',
            'price' => 32000000.00,
            'location' => 'Dodoma',
            'property_type' => 'House',
            'image_url' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&q=80&w=800',
            'owner_type' => 'agent',
            'agent_id' => $agentProfileId
        ],
        [
            'name' => 'Kilimanjaro Peak View',
            'description' => 'Luxury home with breathtaking views of the mountain.',
            'price' => 58000000.00,
            'location' => 'Kilimanjaro',
            'property_type' => 'House',
            'image_url' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&q=80&w=800',
            'owner_type' => 'agent',
            'agent_id' => $agentProfileId
        ]
    ];

    foreach ($properties as $p) {
        $propertyModel->create($p);
    }
    echo "Sample properties seeded successfully (3 by admin, 3 by agent).\n";

    echo "Database rebuild completed successfully!\n";

} catch (Exception $e) {
    echo "Fatal Error: " . $e->getMessage() . "\n";
}
