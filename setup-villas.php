<?php
/**
 * Setup Default Villa Packages
 * Run this file once to add the default villa packages to your database
 * DELETE THIS FILE AFTER RUNNING
 */

require_once 'config.php';

if (!$pdo) {
    die("Database connection failed. Please check your config.php file.");
}

try {
    // Check if villas already exist
    $stmt = $pdo->query("SELECT COUNT(*) FROM villas");
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        echo "<h2>Villa packages already exist ({$count} found)</h2>";
        echo "<p>If you want to reset them, please delete them from the admin panel first.</p>";
    } else {
        // Insert default villa packages
        $villas = [
            [
                'name' => 'High Season Package',
                'slug' => 'high-season',
                'season_type' => 'high',
                'description' => 'Experience the best of Diani during peak travel season. Perfect weather, pristine beaches, and our premium hospitality await you.',
                'features' => 'Most Popular - Premium Experience',
                'bedrooms' => 3,
                'bathrooms' => 3,
                'max_guests' => 6,
                'price_per_night' => 350.00,
                'deposit_percentage' => 30.00,
                'amenities' => "Private Pool\nWelcome Wine\nDaily Housekeeping\nConcierge Service\nFree WiFi\nFully Equipped Kitchen\nFree Parking\n24/7 Security",
                'images' => 'IMG_4306.jpg',
                'status' => 'active',
                'sort_order' => 1
            ],
            [
                'name' => 'Peak Season Package',
                'slug' => 'peak-season',
                'season_type' => 'peak',
                'description' => 'Celebrate the holidays in ultimate luxury. Our most exclusive package includes everything you need for an unforgettable festive escape.',
                'features' => 'Ultimate Luxury - VIP Service',
                'bedrooms' => 3,
                'bathrooms' => 3,
                'max_guests' => 6,
                'price_per_night' => 500.00,
                'deposit_percentage' => 30.00,
                'amenities' => "VIP Service\nAirport Transfer\nPremium Wine Selection\nFestive Dining Experience\nPrivate Pool\nDaily Housekeeping\n24/7 Concierge\nFree WiFi",
                'images' => 'IMG_4267.jpg',
                'status' => 'active',
                'sort_order' => 2
            ],
            [
                'name' => 'Low Season Package',
                'slug' => 'low-season',
                'season_type' => 'low',
                'description' => 'Discover the serene beauty of Diani at our most accessible rates. Fewer crowds, peaceful beaches, and the same exceptional experience.',
                'features' => 'Best Value - Serene Escape',
                'bedrooms' => 3,
                'bathrooms' => 3,
                'max_guests' => 6,
                'price_per_night' => 250.00,
                'deposit_percentage' => 30.00,
                'amenities' => "Private Pool\nDaily Housekeeping\nBeach Access\nFree WiFi\nFully Equipped Kitchen\nFree Parking\n24/7 Security\nFresh Linens",
                'images' => 'IMG_4243.jpg',
                'status' => 'active',
                'sort_order' => 3
            ]
        ];
        
        $sql = "INSERT INTO villas (name, slug, season_type, description, features, bedrooms, bathrooms, max_guests, price_per_night, deposit_percentage, amenities, images, status, sort_order) 
                VALUES (:name, :slug, :season_type, :description, :features, :bedrooms, :bathrooms, :max_guests, :price_per_night, :deposit_percentage, :amenities, :images, :status, :sort_order)";
        
        $stmt = $pdo->prepare($sql);
        
        foreach ($villas as $villa) {
            $stmt->execute($villa);
        }
        
        echo "<h2 style='color: green;'>✓ Successfully added 3 default villa packages!</h2>";
        echo "<ul>";
        foreach ($villas as $villa) {
            echo "<li><strong>{$villa['name']}</strong> - \${$villa['price_per_night']}/night</li>";
        }
        echo "</ul>";
    }
    
    echo "<br><br>";
    echo "<a href='/admin/villas' style='background: #c9a227; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold;'>Go to Villa Management →</a>";
    echo "<br><br>";
    echo "<p style='color: #e74c3c; font-weight: bold;'>⚠️ IMPORTANT: Delete this file (setup-villas.php) after use for security!</p>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>Error: " . $e->getMessage() . "</h2>";
}
?>

