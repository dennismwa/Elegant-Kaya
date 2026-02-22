<?php
require_once 'config.php';
require_once 'functions.php';

track_page_view('/checkout', 'Book Your Stay - Elegant Kaya');

$page_meta = get_page_meta(
    'Book Your Stay - Elegant Kaya Villa',
    'Complete your booking at Elegant Kaya. Secure your luxury villa stay in Diani Beach, Kenya.',
    'book villa Diani, Diani Beach booking, Kenya villa reservation'
);

// Get package from URL
$package = $_GET['package'] ?? 'high-season';
$packages = [
    'low-season' => [
        'name' => 'Serene Escape',
        'season' => 'Low Season',
        'dates' => 'April - June, November',
        'price' => 250,
        'features' => ['Full villa (3 bedrooms, 3 bathrooms)', 'Up to 6 guests', 'Private pool access', 'Daily housekeeping', '6-8 min walk to beach', 'Free WiFi', 'Fully equipped kitchen', 'Free parking']
    ],
    'high-season' => [
        'name' => 'Premium Experience',
        'season' => 'High Season',
        'dates' => 'July - October, Dec - March',
        'price' => 350,
        'features' => ['Full villa (3 bedrooms, 3 bathrooms)', 'Up to 6 guests', 'Daily housekeeping', '6-8 min walk to beach', 'Concierge service', 'Free WiFi', 'Fully equipped kitchen', 'Free parking']
    ],
    'peak-season' => [
        'name' => 'Ultimate Luxury',
        'season' => 'Peak Season',
        'dates' => 'Dec 20 - Jan 5',
        'price' => 500,
        'features' => ['Full villa (3 bedrooms, 3 bathrooms)', 'Up to 6 guests', 'Premium wine selection', '24/7 concierge service', 'Festive dining experience', 'Free WiFi', 'Fully equipped kitchen', 'Free parking']
    ]
];

$selected_package = $packages[$package] ?? $packages['high-season'];

// Handle form submission
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    try {
        $check_in = clean_input($_POST['check_in'] ?? '');
        $check_out = clean_input($_POST['check_out'] ?? '');
        $guests = intval($_POST['guests'] ?? 2);
        $name = clean_input($_POST['name'] ?? '');
        $email = clean_input($_POST['email'] ?? '');
        $phone = clean_input($_POST['phone'] ?? '');
        $special_requests = clean_input($_POST['special_requests'] ?? '');
        $payment_option = clean_input($_POST['payment_option'] ?? 'full');
        
        // Validation
        if (empty($check_in) || empty($check_out) || empty($name) || empty($email)) {
            $error = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strtotime($check_in) >= strtotime($check_out)) {
            $error = 'Check-out date must be after check-in date.';
        } elseif (strtotime($check_in) < strtotime('today')) {
            $error = 'Check-in date cannot be in the past.';
        } else {
            // Calculate nights and total
            $nights = (strtotime($check_out) - strtotime($check_in)) / 86400;
            $total_amount = $nights * $selected_package['price'];
            
            // Calculate deposit based on payment option
            $deposit_amount = 0;
            if ($payment_option === 'deposit') {
                $deposit_amount = $total_amount * 0.3; // 30% deposit
            } elseif ($payment_option === 'installment') {
                $deposit_amount = $total_amount * 0.5; // 50% first installment
            } else {
                $deposit_amount = $total_amount; // Full payment
            }
            
            // Generate reference
            $reference = generate_booking_reference();
            
            // Insert booking
            $stmt = $pdo->prepare("INSERT INTO bookings (
                reference_id, booking_type, customer_name, customer_email, customer_phone,
                check_in_date, check_out_date, number_of_guests, total_amount, deposit_amount, paid_amount,
                booking_status, payment_status, special_requests, created_at
            ) VALUES (?, 'villa', ?, ?, ?, ?, ?, ?, ?, ?, 0, 'pending', 'pending', ?, NOW())");
            
            $stmt->execute([
                $reference, $name, $email, $phone,
                $check_in, $check_out, $guests, $total_amount, $deposit_amount, $special_requests
            ]);
            
            $booking_id = $pdo->lastInsertId();
            
            // Store in session for payment
            $_SESSION['booking'] = [
                'id' => $booking_id,
                'reference' => $reference,
                'total' => $total_amount,
                'deposit' => $deposit_amount,
                'payment_option' => $payment_option,
                'nights' => $nights,
                'package' => $selected_package['name']
            ];
            
            // Redirect to payment
            header('Location: /payment?ref=' . $reference);
            exit;
        }
    } catch (Exception $e) {
        error_log("Booking error: " . $e->getMessage());
        $error = 'An error occurred. Please try again.';
    }
}
?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="relative py-24 lg:py-32 bg-primary overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <img src="/IMG_4243.jpg" alt="" class="w-full h-full object-cover">
    </div>
    <div class="container mx-auto px-4 lg:px-8 relative">
        <div class="max-w-3xl">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-semibold">Secure Booking</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-white mt-4 mb-6">
                Complete Your Reservation
            </h1>
            <p class="text-xl text-white/70">
                You're booking the <span class="text-secondary font-semibold"><?php echo e($selected_package['name']); ?></span> package
            </p>
        </div>
    </div>
</section>

<!-- Checkout Content -->
<section class="section-luxury bg-cream">
    <div class="container mx-auto px-4 lg:px-8">
        
        <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-8 flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-xl"></i>
            <p><?php echo e($error); ?></p>
        </div>
        <?php endif; ?>
        
        <div class="grid lg:grid-cols-3 gap-10">
            
            <!-- Booking Form -->
            <div class="lg:col-span-2">
                <form method="POST" id="booking-form" class="space-y-8">
                    
                    <!-- Stay Details -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <h2 class="text-2xl font-serif font-bold text-primary mb-6 flex items-center gap-3">
                            <span class="w-10 h-10 bg-secondary/10 rounded-full flex items-center justify-center text-secondary">1</span>
                            Stay Details
                        </h2>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Check-in Date *</label>
                                <input type="date" name="check_in" id="check_in" required
                                       min="<?php echo date('Y-m-d'); ?>"
                                       class="input-luxury w-full rounded-xl">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Check-out Date *</label>
                                <input type="date" name="check_out" id="check_out" required
                                       min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                                       class="input-luxury w-full rounded-xl">
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <label class="block text-gray-700 font-medium mb-2">Number of Guests *</label>
                            <select name="guests" class="input-luxury w-full rounded-xl">
                                <option value="1">1 Guest</option>
                                <option value="2" selected>2 Guests</option>
                                <option value="3">3 Guests</option>
                                <option value="4">4 Guests</option>
                                <option value="5">5 Guests</option>
                                <option value="6">6 Guests</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Guest Information -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <h2 class="text-2xl font-serif font-bold text-primary mb-6 flex items-center gap-3">
                            <span class="w-10 h-10 bg-secondary/10 rounded-full flex items-center justify-center text-secondary">2</span>
                            Guest Information
                        </h2>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-medium mb-2">Full Name *</label>
                                <input type="text" name="name" required placeholder="Enter your full name"
                                       class="input-luxury w-full rounded-xl">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Email Address *</label>
                                <input type="email" name="email" required placeholder="your@email.com"
                                       class="input-luxury w-full rounded-xl">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Phone Number *</label>
                                <input type="tel" name="phone" required placeholder="+254 700 000 000"
                                       class="input-luxury w-full rounded-xl">
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <label class="block text-gray-700 font-medium mb-2">Special Requests (Optional)</label>
                            <textarea name="special_requests" rows="3" placeholder="Any special requests or requirements..."
                                      class="input-luxury w-full rounded-xl"></textarea>
                        </div>
                    </div>
                    
                    <!-- Payment Options -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <h2 class="text-2xl font-serif font-bold text-primary mb-6 flex items-center gap-3">
                            <span class="w-10 h-10 bg-secondary/10 rounded-full flex items-center justify-center text-secondary">3</span>
                            Payment Option
                        </h2>
                        
                        <div class="space-y-4">
                            <label class="flex items-start gap-4 p-5 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-secondary transition-colors payment-option">
                                <input type="radio" name="payment_option" value="full" checked class="mt-1 w-5 h-5 text-secondary">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-primary">Pay in Full</span>
                                        <span class="text-secondary font-bold" id="full-amount">$0</span>
                                    </div>
                                    <p class="text-gray-500 text-sm mt-1">Pay the full amount now and secure your booking instantly</p>
                                </div>
                            </label>
                            
                            <label class="flex items-start gap-4 p-5 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-secondary transition-colors payment-option">
                                <input type="radio" name="payment_option" value="deposit" class="mt-1 w-5 h-5 text-secondary">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-primary">30% Deposit</span>
                                        <span class="text-secondary font-bold" id="deposit-amount">$0</span>
                                    </div>
                                    <p class="text-gray-500 text-sm mt-1">Pay 30% now, remaining balance due 7 days before check-in</p>
                                </div>
                            </label>
                            
                            <label class="flex items-start gap-4 p-5 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-secondary transition-colors payment-option">
                                <input type="radio" name="payment_option" value="installment" class="mt-1 w-5 h-5 text-secondary">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-primary">Payment Plan (2 Installments)</span>
                                        <span class="text-secondary font-bold" id="installment-amount">$0</span>
                                    </div>
                                    <p class="text-gray-500 text-sm mt-1">Pay 50% now, 50% due 14 days before check-in</p>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Submit -->
                    <button type="submit" class="w-full btn-luxury bg-secondary hover:bg-primary text-white py-5 text-lg font-semibold rounded-xl flex items-center justify-center gap-3">
                        <i class="fas fa-lock"></i>
                        Proceed to Payment
                    </button>
                    
                    <p class="text-center text-gray-500 text-sm">
                        <i class="fas fa-shield-alt text-green-600 mr-2"></i>
                        Your payment is secured with 256-bit SSL encryption
                    </p>
                </form>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl p-8 shadow-lg sticky top-32">
                    <h3 class="text-xl font-serif font-bold text-primary mb-6">Booking Summary</h3>
                    
                    <!-- Package Image -->
                    <div class="relative rounded-xl overflow-hidden mb-6">
                        <img src="/IMG_4243.jpg" alt="<?php echo e($selected_package['name']); ?>" class="w-full h-48 object-cover">
                        <div class="absolute top-4 left-4 bg-secondary text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <?php echo e($selected_package['season']); ?>
                        </div>
                    </div>
                    
                    <h4 class="font-semibold text-primary text-lg"><?php echo e($selected_package['name']); ?></h4>
                    <p class="text-gray-500 text-sm mb-4"><?php echo e($selected_package['dates']); ?></p>
                    
                    <!-- Features -->
                    <div class="border-t border-gray-100 pt-4 mb-6">
                        <p class="text-sm font-semibold text-gray-700 mb-3">Package Includes:</p>
                        <ul class="space-y-2">
                            <?php foreach (array_slice($selected_package['features'], 0, 5) as $feature): ?>
                            <li class="flex items-center gap-2 text-sm text-gray-600">
                                <i class="fas fa-check text-secondary text-xs"></i>
                                <?php echo e($feature); ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <!-- Price Breakdown -->
                    <div class="border-t border-gray-100 pt-4 space-y-3">
                        <div class="flex justify-between text-gray-600">
                            <span>$<?php echo number_format($selected_package['price']); ?> x <span id="nights-count">0</span> nights</span>
                            <span id="subtotal">$0</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Service fee</span>
                            <span>Included</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Taxes</span>
                            <span>Included</span>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-200 mt-4 pt-4">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-primary text-lg">Total</span>
                            <span class="font-bold text-2xl text-primary" id="total-price">$0</span>
                        </div>
                        <p class="text-gray-500 text-sm mt-1" id="payment-due">Full payment due now</p>
                    </div>
                    
                    <!-- Trust Badges -->
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <div class="flex items-center justify-center gap-4 text-gray-400">
                            <i class="fab fa-cc-visa text-2xl"></i>
                            <i class="fab fa-cc-mastercard text-2xl"></i>
                            <i class="fab fa-cc-amex text-2xl"></i>
                            <i class="fab fa-cc-paypal text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Need Help -->
                <div class="mt-6 bg-primary/5 rounded-2xl p-6 text-center">
                    <p class="text-gray-600 mb-3">Need help with your booking?</p>
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', get_setting('whatsapp_number', '')); ?>" class="inline-flex items-center gap-2 text-secondary font-semibold hover:text-primary transition-colors">
                        <i class="fab fa-whatsapp"></i>
                        Chat with us on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const pricePerNight = <?php echo $selected_package['price']; ?>;
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const nightsCount = document.getElementById('nights-count');
    const subtotal = document.getElementById('subtotal');
    const totalPrice = document.getElementById('total-price');
    const fullAmount = document.getElementById('full-amount');
    const depositAmount = document.getElementById('deposit-amount');
    const installmentAmount = document.getElementById('installment-amount');
    const paymentDue = document.getElementById('payment-due');
    const paymentOptions = document.querySelectorAll('input[name="payment_option"]');
    
    function calculateTotal() {
        if (checkIn.value && checkOut.value) {
            const start = new Date(checkIn.value);
            const end = new Date(checkOut.value);
            const nights = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
            
            if (nights > 0) {
                const total = nights * pricePerNight;
                
                nightsCount.textContent = nights;
                subtotal.textContent = '$' + total.toLocaleString();
                totalPrice.textContent = '$' + total.toLocaleString();
                fullAmount.textContent = '$' + total.toLocaleString();
                depositAmount.textContent = '$' + Math.round(total * 0.3).toLocaleString();
                installmentAmount.textContent = '$' + Math.round(total * 0.5).toLocaleString() + ' x 2';
                
                updatePaymentDue();
            }
        }
    }
    
    function updatePaymentDue() {
        const selected = document.querySelector('input[name="payment_option"]:checked').value;
        const total = parseInt(totalPrice.textContent.replace(/[^0-9]/g, ''));
        
        if (selected === 'full') {
            paymentDue.textContent = 'Full payment due now';
        } else if (selected === 'deposit') {
            paymentDue.textContent = '$' + Math.round(total * 0.3).toLocaleString() + ' due now, balance before check-in';
        } else {
            paymentDue.textContent = '$' + Math.round(total * 0.5).toLocaleString() + ' due now, 2nd payment in 14 days';
        }
    }
    
    checkIn.addEventListener('change', function() {
        const minCheckout = new Date(this.value);
        minCheckout.setDate(minCheckout.getDate() + 1);
        checkOut.min = minCheckout.toISOString().split('T')[0];
        calculateTotal();
    });
    
    checkOut.addEventListener('change', calculateTotal);
    
    paymentOptions.forEach(option => {
        option.addEventListener('change', updatePaymentDue);
    });
    
    // Highlight selected payment option
    document.querySelectorAll('.payment-option').forEach(option => {
        option.addEventListener('click', function() {
            document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('border-secondary', 'bg-secondary/5'));
            this.classList.add('border-secondary', 'bg-secondary/5');
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>

