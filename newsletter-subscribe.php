<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Invalid request method'], 405);
}

$email = clean_input($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['success' => false, 'message' => 'Please enter a valid email address'], 400);
}

if (!$pdo) {
    json_response(['success' => false, 'message' => 'Service temporarily unavailable'], 503);
}

try {
    // Check if already subscribed
    $stmt = $pdo->prepare("SELECT id, is_active FROM newsletter_subscribers WHERE email = ?");
    $stmt->execute([$email]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        if ($existing['is_active']) {
            json_response(['success' => true, 'message' => 'You are already subscribed!']);
        } else {
            // Reactivate subscription
            $stmt = $pdo->prepare("UPDATE newsletter_subscribers SET is_active = 1, subscribed_at = NOW() WHERE id = ?");
            $stmt->execute([$existing['id']]);
            json_response(['success' => true, 'message' => 'Welcome back! Your subscription has been reactivated.']);
        }
    } else {
        // New subscription
        $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email, is_active, subscribed_at) VALUES (?, 1, NOW())");
        $stmt->execute([$email]);
        json_response(['success' => true, 'message' => 'Thank you for subscribing! You\'ll receive our latest updates.']);
    }
} catch (Exception $e) {
    error_log("Newsletter subscription error: " . $e->getMessage());
    json_response(['success' => false, 'message' => 'Subscription failed. Please try again.'], 500);
}
