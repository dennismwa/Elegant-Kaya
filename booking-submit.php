<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Invalid request method'], 405);
}

$booking_type = clean_input($_POST['booking_type'] ?? 'villa');
$name = clean_input($_POST['name'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$phone = clean_input($_POST['phone'] ?? '');
$guests = intval($_POST['guests'] ?? 1);
$check_in = clean_input($_POST['check_in'] ?? '');
$check_out = clean_input($_POST['check_out'] ?? '');
$special_requests = clean_input($_POST['special_requests'] ?? '');

// Validation
if (empty($name) || empty($email) || empty($phone)) {
    json_response(['success' => false, 'message' => 'Please fill in all required fields'], 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['success' => false, 'message' => 'Please enter a valid email address'], 400);
}

if ($booking_type === 'villa' && (empty($check_in) || empty($check_out))) {
    json_response(['success' => false, 'message' => 'Please select check-in and check-out dates'], 400);
}

try {
    // Generate reference
    $reference = generate_booking_reference($booking_type);
    
    // Calculate nights and estimated total (simplified)
    $nights = 0;
    $total_amount = 0;
    
    if ($booking_type === 'villa' && $check_in && $check_out) {
        $check_in_date = new DateTime($check_in);
        $check_out_date = new DateTime($check_out);
        $nights = $check_in_date->diff($check_out_date)->days;
        
        // Simple pricing (would be more complex in production)
        $base_rate = 450; // Default shoulder season
        $total_amount = $nights * $base_rate;
    }
    
    // Calculate deposit
    $deposit_amount = $total_amount * 0.30;
    $balance_amount = $total_amount - $deposit_amount;
    
    $booking_id = 0;
    
    // Insert booking if database is available
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO bookings (
                    booking_type, reference_id, customer_name, customer_email, customer_phone,
                    check_in_date, check_out_date, number_of_guests, special_requests,
                    total_amount, deposit_amount, balance_amount, currency,
                    booking_status, payment_status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'USD', 'pending', 'pending')
            ");
            
            $stmt->execute([
                $booking_type,
                $reference,
                $name,
                $email,
                $phone,
                $check_in ?: null,
                $check_out ?: null,
                $guests,
                $special_requests,
                $total_amount,
                $deposit_amount,
                $balance_amount
            ]);
            
            $booking_id = $pdo->lastInsertId();
            
            // Also save as lead
            $stmt = $pdo->prepare("INSERT INTO leads (source, lead_type, name, email, phone, message, status) VALUES (?, ?, ?, ?, ?, ?, 'new')");
            $stmt->execute([
                'booking_form',
                $booking_type . '_inquiry',
                $name,
                $email,
                $phone,
                "Booking Request: $reference\nDates: $check_in to $check_out\nGuests: $guests\nSpecial Requests: $special_requests"
            ]);
        } catch (Exception $e) {
            error_log("Database booking error: " . $e->getMessage());
        }
    }
    
    // Send confirmation email to customer
    $customer_subject = "Booking Request Received - $reference";
    $customer_message = "
    <html>
    <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
        <div style='background-color: #5C2C35; color: white; padding: 30px; text-align: center;'>
            <h1 style='margin: 0;'>Elegant Kaya</h1>
            <p style='margin: 10px 0 0 0;'>Booking Request Received</p>
        </div>
        <div style='padding: 30px; background-color: #f5f5f5;'>
            <h2 style='color: #5C2C35;'>Thank you, $name!</h2>
            <p>We have received your booking request and will get back to you shortly to confirm availability and payment details.</p>
            
            <div style='background-color: white; padding: 20px; border-radius: 8px; margin: 20px 0;'>
                <h3 style='color: #5C2C35; margin-top: 0;'>Booking Details</h3>
                <p><strong>Reference:</strong> $reference</p>
                <p><strong>Check-in:</strong> $check_in</p>
                <p><strong>Check-out:</strong> $check_out</p>
                <p><strong>Guests:</strong> $guests</p>
                " . ($nights > 0 ? "<p><strong>Nights:</strong> $nights</p>" : "") . "
                " . ($total_amount > 0 ? "<p><strong>Estimated Total:</strong> $" . number_format($total_amount) . "</p>" : "") . "
                " . ($special_requests ? "<p><strong>Special Requests:</strong> $special_requests</p>" : "") . "
            </div>
            
            <p>If you have any questions, please don't hesitate to contact us:</p>
            <p>
                <strong>Email:</strong> " . get_setting('email', 'info@elegantkaya.com') . "<br>
                <strong>Phone:</strong> " . get_setting('phone', '+1 (649) 347-9242') . "
            </p>
            
            <p style='margin-top: 30px;'>Best regards,<br>The Elegant Kaya Team</p>
        </div>
        <div style='background-color: #00333E; color: white; padding: 20px; text-align: center; font-size: 12px;'>
            <p>© " . date('Y') . " Elegant Kaya. All rights reserved.</p>
        </div>
    </body>
    </html>
    ";
    @send_email($email, $customer_subject, $customer_message);
    
    // Send notification to admin
    $admin_email = get_setting('email', 'info@elegantkaya.com');
    $admin_subject = "New Booking Request - $reference";
    $admin_message = "
    <html>
    <body style='font-family: Arial, sans-serif;'>
        <h2>New Booking Request</h2>
        <p><strong>Reference:</strong> $reference</p>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Check-in:</strong> $check_in</p>
        <p><strong>Check-out:</strong> $check_out</p>
        <p><strong>Guests:</strong> $guests</p>
        <p><strong>Special Requests:</strong> $special_requests</p>
        " . ($total_amount > 0 ? "<p><strong>Estimated Total:</strong> $" . number_format($total_amount) . "</p>" : "") . "
    </body>
    </html>
    ";
    @send_email($admin_email, $admin_subject, $admin_message);
    
    json_response([
        'success' => true,
        'message' => 'Booking request submitted successfully! We will contact you shortly.',
        'reference' => $reference,
        'booking_id' => $booking_id
    ]);
    
} catch (Exception $e) {
    error_log("Booking submission error: " . $e->getMessage());
    json_response(['success' => false, 'message' => 'An error occurred. Please try again or contact us directly.'], 500);
}
