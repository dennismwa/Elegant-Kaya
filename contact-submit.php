<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Invalid request method'], 405);
}

$name = clean_input($_POST['name'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$phone = clean_input($_POST['phone'] ?? '');
$interest = clean_input($_POST['interest'] ?? 'general');
$message = clean_input($_POST['message'] ?? '');

// Validation
if (empty($name) || empty($email)) {
    json_response(['success' => false, 'message' => 'Please fill in all required fields'], 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['success' => false, 'message' => 'Please enter a valid email address'], 400);
}

if (!$pdo) {
    json_response(['success' => false, 'message' => 'Service temporarily unavailable'], 503);
}

try {
    $stmt = $pdo->prepare("INSERT INTO leads (name, email, phone, interest, message, source, status, created_at) VALUES (?, ?, ?, ?, ?, 'contact_form', 'new', NOW())");
    $stmt->execute([$name, $email, $phone, $interest, $message]);
    
    // Send notification email to admin (optional)
    $admin_email = get_setting('contact_email', '');
    if ($admin_email) {
        $subject = "New Contact Form Submission - " . get_setting('site_name', 'Elegant Kaya');
        $body = "New inquiry received:\n\n";
        $body .= "Name: $name\n";
        $body .= "Email: $email\n";
        $body .= "Phone: $phone\n";
        $body .= "Interest: $interest\n";
        $body .= "Message:\n$message\n";
        
        send_email($admin_email, $subject, $body);
    }
    
    json_response(['success' => true, 'message' => 'Thank you for your inquiry! We\'ll get back to you within 24 hours.']);
    
} catch (Exception $e) {
    error_log("Contact form error: " . $e->getMessage());
    json_response(['success' => false, 'message' => 'Submission failed. Please try again.'], 500);
}

