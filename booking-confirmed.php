<?php
require_once 'config.php';
require_once 'functions.php';

$page_meta = get_page_meta(
    'Booking Confirmed - Elegant Kaya',
    'Your booking at Elegant Kaya has been confirmed.',
    'booking confirmation'
);

$reference = $_GET['ref'] ?? '';
$booking = null;

if ($reference && $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM bookings WHERE reference_id = ?");
        $stmt->execute([$reference]);
        $booking = $stmt->fetch();
    } catch (Exception $e) {}
}

if (!$booking) {
    header('Location: /');
    exit;
}

$nights = (strtotime($booking['check_out_date']) - strtotime($booking['check_in_date'])) / 86400;
?>
<?php include 'includes/header.php'; ?>

<!-- Confirmation Content -->
<section class="min-h-screen bg-cream flex items-center justify-center py-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-2xl mx-auto text-center">
            
            <!-- Success Icon -->
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-8 animate-bounce">
                <i class="fas fa-check text-green-600 text-4xl"></i>
            </div>
            
            <h1 class="text-4xl md:text-5xl font-serif font-bold text-primary mb-6">
                Booking Confirmed!
            </h1>
            
            <p class="text-xl text-gray-600 mb-8">
                Thank you for choosing Elegant Kaya. We're excited to host you!
            </p>
            
            <!-- Booking Details Card -->
            <div class="bg-white rounded-2xl p-8 shadow-lg text-left mb-8">
                <div class="flex items-center justify-between pb-6 border-b border-gray-100 mb-6">
                    <div>
                        <p class="text-gray-500 text-sm">Booking Reference</p>
                        <p class="text-2xl font-mono font-bold text-secondary"><?php echo e($reference); ?></p>
                    </div>
                    <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-home text-secondary text-2xl"></i>
                    </div>
                </div>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Guest Name</p>
                        <p class="font-semibold text-primary"><?php echo e($booking['customer_name']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Email</p>
                        <p class="font-semibold text-primary"><?php echo e($booking['customer_email']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Check-in</p>
                        <p class="font-semibold text-primary"><?php echo date('l, F j, Y', strtotime($booking['check_in_date'])); ?></p>
                        <p class="text-gray-500 text-xs">From 2:00 PM</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Check-out</p>
                        <p class="font-semibold text-primary"><?php echo date('l, F j, Y', strtotime($booking['check_out_date'])); ?></p>
                        <p class="text-gray-500 text-xs">By 11:00 AM</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Duration</p>
                        <p class="font-semibold text-primary"><?php echo $nights; ?> Night<?php echo $nights > 1 ? 's' : ''; ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Guests</p>
                        <p class="font-semibold text-primary"><?php echo $booking['number_of_guests']; ?> Guest<?php echo $booking['number_of_guests'] > 1 ? 's' : ''; ?></p>
                    </div>
                </div>
                
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Total Amount</p>
                            <p class="text-2xl font-bold text-primary">$<?php echo number_format($booking['total_amount']); ?></p>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-500 text-sm">Amount Paid</p>
                            <p class="text-2xl font-bold text-green-600">$<?php echo number_format($booking['paid_amount']); ?></p>
                        </div>
                    </div>
                    <?php if ($booking['paid_amount'] < $booking['total_amount']): ?>
                    <p class="text-yellow-600 text-sm mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Balance of $<?php echo number_format($booking['total_amount'] - $booking['paid_amount']); ?> due before check-in
                    </p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- What's Next -->
            <div class="bg-primary/5 rounded-2xl p-8 text-left mb-8">
                <h3 class="font-semibold text-primary text-lg mb-4">What's Next?</h3>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-envelope text-secondary mt-1"></i>
                        <span>A confirmation email has been sent to <?php echo e($booking['customer_email']); ?></span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-secondary mt-1"></i>
                        <span>We'll send you detailed directions and check-in instructions 3 days before arrival</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fab fa-whatsapp text-secondary mt-1"></i>
                        <span>Feel free to reach out on WhatsApp for any questions</span>
                    </li>
                </ul>
            </div>
            
            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/" class="btn-luxury bg-secondary hover:bg-primary text-white px-8 py-4 font-semibold rounded-xl inline-flex items-center justify-center gap-2">
                    <i class="fas fa-home"></i>
                    Back to Home
                </a>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', get_setting('whatsapp_number', '')); ?>?text=Hi! I just booked a stay (Ref: <?php echo e($reference); ?>)" 
                   target="_blank"
                   class="border-2 border-primary text-primary hover:bg-primary hover:text-white px-8 py-4 font-semibold rounded-xl transition-all inline-flex items-center justify-center gap-2">
                    <i class="fab fa-whatsapp"></i>
                    Chat with Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

