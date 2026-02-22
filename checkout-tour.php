<?php
require_once 'config.php';
require_once 'functions.php';

$slug = $_GET['tour'] ?? '';

if (empty($slug)) {
    header('Location: /wine-tours');
    exit;
}

// Get tour from database
$tour = null;
if ($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM wine_tours WHERE slug = ? AND status = 'active'");
        $stmt->execute([$slug]);
        $tour = $stmt->fetch();
    } catch (Exception $e) {
        error_log("Tour fetch error: " . $e->getMessage());
    }
}

if (!$tour) {
    header('Location: /wine-tours');
    exit;
}

track_page_view('/checkout-tour', 'Book ' . $tour['title'] . ' - Elegant Kaya');

$page_meta = get_page_meta(
    'Book ' . $tour['title'] . ' - Elegant Kaya',
    'Complete your booking for ' . $tour['title'] . '. Secure your spot on this curated wine experience.',
    'wine tour booking, ' . $tour['title']
);

// Parse includes
$includes = !empty($tour['includes']) ? array_map('trim', explode(',', $tour['includes'])) : [];

// Handle form submission
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    try {
        $tour_date = clean_input($_POST['tour_date'] ?? '');
        $guests = intval($_POST['guests'] ?? 1);
        $name = clean_input($_POST['name'] ?? '');
        $email = clean_input($_POST['email'] ?? '');
        $phone = clean_input($_POST['phone'] ?? '');
        $special_requests = clean_input($_POST['special_requests'] ?? '');
        $payment_option = clean_input($_POST['payment_option'] ?? 'full');
        
        // Validation
        if (empty($tour_date) || empty($name) || empty($email)) {
            $error = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strtotime($tour_date) < strtotime('today')) {
            $error = 'Tour date cannot be in the past.';
        } elseif ($guests > $tour['max_participants']) {
            $error = 'Maximum ' . $tour['max_participants'] . ' guests allowed for this tour.';
        } else {
            // Calculate total
            $total_amount = $guests * $tour['price'];
            
            // Calculate deposit based on payment option
            $deposit_amount = 0;
            if ($payment_option === 'deposit') {
                $deposit_amount = $total_amount * ($tour['deposit_percentage'] / 100);
            } elseif ($payment_option === 'installment') {
                $deposit_amount = $total_amount * 0.5; // 50% first installment
            }
            
            // Generate reference
            $reference = 'WT-' . strtoupper(substr(md5(uniqid()), 0, 8));
            
            // Insert booking
            $stmt = $pdo->prepare("INSERT INTO bookings (
                reference_id, booking_type, customer_name, customer_email, customer_phone,
                event_date, number_of_guests, total_amount, deposit_amount, paid_amount,
                booking_status, payment_status, special_requests, notes, created_at
            ) VALUES (?, 'wine_tour', ?, ?, ?, ?, ?, ?, ?, 0, 'pending', 'pending', ?, ?, NOW())");
            
            $stmt->execute([
                $reference, $name, $email, $phone,
                $tour_date, $guests, $total_amount, $deposit_amount, $special_requests,
                'Tour: ' . $tour['title'] . ' | Slug: ' . $tour['slug']
            ]);
            
            $booking_id = $pdo->lastInsertId();
            
            // Store in session for payment
            $_SESSION['booking'] = [
                'id' => $booking_id,
                'reference' => $reference,
                'type' => 'wine_tour',
                'total' => $total_amount,
                'deposit' => $deposit_amount,
                'payment_option' => $payment_option,
                'guests' => $guests,
                'tour_name' => $tour['title']
            ];
            
            // Redirect to payment
            header('Location: /payment?ref=' . $reference);
            exit;
        }
    } catch (Exception $e) {
        error_log("Wine tour booking error: " . $e->getMessage());
        $error = 'An error occurred. Please try again.';
    }
}
?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="relative py-24 lg:py-32 bg-primary overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <?php if (!empty($tour['images'])): 
            $images = explode(',', $tour['images']);
            $main_image = trim($images[0]);
        ?>
        <img src="/<?php echo e($main_image); ?>" alt="" class="w-full h-full object-cover">
        <?php else: ?>
        <img src="/IMG_4284.jpg" alt="" class="w-full h-full object-cover">
        <?php endif; ?>
    </div>
    <div class="container mx-auto px-4 lg:px-8 relative">
        <div class="max-w-3xl">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-semibold">Wine Tour Booking</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-white mt-4 mb-6">
                <?php echo e($tour['title']); ?>
            </h1>
            <p class="text-xl text-white/70">
                <?php echo e($tour['duration']); ?> • Up to <?php echo $tour['max_participants']; ?> guests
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
                    
                    <!-- Tour Details -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <h2 class="text-2xl font-serif font-bold text-primary mb-6 flex items-center gap-3">
                            <span class="w-10 h-10 bg-secondary/10 rounded-full flex items-center justify-center text-secondary">1</span>
                            Tour Details
                        </h2>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Tour Date *</label>
                                <input type="date" name="tour_date" id="tour_date" required
                                       min="<?php echo date('Y-m-d'); ?>"
                                       class="input-luxury w-full rounded-xl">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Number of Guests *</label>
                                <select name="guests" id="guests" class="input-luxury w-full rounded-xl">
                                    <?php for ($i = 1; $i <= $tour['max_participants']; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo $i == 2 ? 'selected' : ''; ?>><?php echo $i; ?> Guest<?php echo $i > 1 ? 's' : ''; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Guest Information -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <h2 class="text-2xl font-serif font-bold text-primary mb-6 flex items-center gap-3">
                            <span class="w-10 h-10 bg-secondary/10 rounded-full flex items-center justify-center text-secondary">2</span>
                            Contact Information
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
                            <textarea name="special_requests" rows="3" placeholder="Dietary requirements, accessibility needs, etc..."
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
                            <label class="flex items-start gap-4 p-5 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-secondary transition-colors payment-option border-secondary bg-secondary/5">
                                <input type="radio" name="payment_option" value="full" checked class="mt-1 w-5 h-5 text-secondary">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-primary">Pay in Full</span>
                                        <span class="text-secondary font-bold" id="full-amount">$0</span>
                                    </div>
                                    <p class="text-gray-500 text-sm mt-1">Pay the full amount now and secure your spot instantly</p>
                                </div>
                            </label>
                            
                            <label class="flex items-start gap-4 p-5 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-secondary transition-colors payment-option">
                                <input type="radio" name="payment_option" value="deposit" class="mt-1 w-5 h-5 text-secondary">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-primary"><?php echo $tour['deposit_percentage']; ?>% Deposit</span>
                                        <span class="text-secondary font-bold" id="deposit-amount">$0</span>
                                    </div>
                                    <p class="text-gray-500 text-sm mt-1">Pay <?php echo $tour['deposit_percentage']; ?>% now, remaining balance due 7 days before the tour</p>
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
                    
                    <!-- Tour Image -->
                    <div class="relative rounded-xl overflow-hidden mb-6">
                        <?php if (!empty($tour['images'])): 
                            $images = explode(',', $tour['images']);
                            $main_image = trim($images[0]);
                        ?>
                        <img src="/<?php echo e($main_image); ?>" alt="<?php echo e($tour['title']); ?>" class="w-full h-48 object-cover">
                        <?php else: ?>
                        <img src="/IMG_4284.jpg" alt="<?php echo e($tour['title']); ?>" class="w-full h-48 object-cover">
                        <?php endif; ?>
                        <div class="absolute top-4 left-4 bg-secondary text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Wine Tour
                        </div>
                    </div>
                    
                    <h4 class="font-semibold text-primary text-lg"><?php echo e($tour['title']); ?></h4>
                    <p class="text-gray-500 text-sm mb-4"><?php echo e($tour['duration']); ?></p>
                    
                    <!-- What's Included -->
                    <?php if (!empty($includes)): ?>
                    <div class="border-t border-gray-100 pt-4 mb-6">
                        <p class="text-sm font-semibold text-gray-700 mb-3">What's Included:</p>
                        <ul class="space-y-2">
                            <?php foreach (array_slice($includes, 0, 5) as $item): ?>
                            <li class="flex items-center gap-2 text-sm text-gray-600">
                                <i class="fas fa-check text-secondary text-xs"></i>
                                <?php echo e($item); ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Price Breakdown -->
                    <div class="border-t border-gray-100 pt-4 space-y-3">
                        <div class="flex justify-between text-gray-600">
                            <span>$<?php echo number_format($tour['price']); ?> x <span id="guests-count">2</span> guest(s)</span>
                            <span id="subtotal">$<?php echo number_format($tour['price'] * 2); ?></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Service fee</span>
                            <span>Included</span>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-200 mt-4 pt-4">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-primary text-lg">Total</span>
                            <span class="font-bold text-2xl text-primary" id="total-price">$<?php echo number_format($tour['price'] * 2); ?></span>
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
    const pricePerPerson = <?php echo $tour['price']; ?>;
    const depositPercent = <?php echo $tour['deposit_percentage']; ?>;
    const guestsSelect = document.getElementById('guests');
    const guestsCount = document.getElementById('guests-count');
    const subtotal = document.getElementById('subtotal');
    const totalPrice = document.getElementById('total-price');
    const fullAmount = document.getElementById('full-amount');
    const depositAmount = document.getElementById('deposit-amount');
    const paymentDue = document.getElementById('payment-due');
    const paymentOptions = document.querySelectorAll('input[name="payment_option"]');
    
    function calculateTotal() {
        const guests = parseInt(guestsSelect.value);
        const total = guests * pricePerPerson;
        
        guestsCount.textContent = guests;
        subtotal.textContent = '$' + total.toLocaleString();
        totalPrice.textContent = '$' + total.toLocaleString();
        fullAmount.textContent = '$' + total.toLocaleString();
        depositAmount.textContent = '$' + Math.round(total * depositPercent / 100).toLocaleString();
        
        updatePaymentDue();
    }
    
    function updatePaymentDue() {
        const selected = document.querySelector('input[name="payment_option"]:checked').value;
        const total = parseInt(totalPrice.textContent.replace(/[^0-9]/g, ''));
        
        if (selected === 'full') {
            paymentDue.textContent = 'Full payment due now';
        } else {
            paymentDue.textContent = '$' + Math.round(total * depositPercent / 100).toLocaleString() + ' due now, balance before tour';
        }
    }
    
    guestsSelect.addEventListener('change', calculateTotal);
    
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
    
    // Initial calculation
    calculateTotal();
});
</script>

<?php include 'includes/footer.php'; ?>

