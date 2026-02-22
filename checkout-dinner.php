<?php
require_once 'config.php';
require_once 'functions.php';

$slug = $_GET['slug'] ?? '';
$selected_dinner = null;

// Fetch the selected dinner
if ($pdo && !empty($slug)) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM wine_dinners WHERE slug = ? AND status = 'active'");
        $stmt->execute([$slug]);
        $selected_dinner = $stmt->fetch();
    } catch (Exception $e) {
        error_log("Dinner fetch error: " . $e->getMessage());
    }
}

// If no dinner found, redirect
if (!$selected_dinner) {
    header('Location: /wine-dinners');
    exit;
}

$errors = [];
$success = false;
$booking_reference = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $name = clean_input($_POST['name'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $phone = clean_input($_POST['phone'] ?? '');
    $dinner_date = $_POST['dinner_date'] ?? '';
    $guests = intval($_POST['guests'] ?? 2);
    $special_requests = clean_input($_POST['special_requests'] ?? '');
    $payment_type = $_POST['payment_type'] ?? 'deposit';
    
    // Validation
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($phone)) $errors[] = 'Phone number is required';
    if (empty($dinner_date)) $errors[] = 'Dinner date is required';
    if ($guests < 1) $errors[] = 'At least 1 guest is required';
    if ($guests > $selected_dinner['max_guests']) $errors[] = 'Maximum ' . $selected_dinner['max_guests'] . ' guests allowed';
    
    // Check if date is valid (must be in the future)
    if (!empty($dinner_date) && strtotime($dinner_date) < strtotime('today')) {
        $errors[] = 'Dinner date must be in the future';
    }
    
    if (empty($errors)) {
        try {
            // Calculate amounts
            $total_amount = $selected_dinner['price_per_person'] * $guests;
            $deposit_percentage = $selected_dinner['deposit_percentage'] ?? 30;
            $deposit_amount = $payment_type === 'deposit' ? ($total_amount * $deposit_percentage / 100) : $total_amount;
            
            // Generate reference
            $reference = 'WD-' . strtoupper(substr(md5(uniqid()), 0, 8));
            
            // Insert booking
            $stmt = $pdo->prepare("INSERT INTO bookings (
                reference_id, booking_type, customer_name, customer_email, customer_phone,
                event_date, number_of_guests, total_amount, deposit_amount, paid_amount,
                booking_status, payment_status, special_requests, notes, created_at
            ) VALUES (?, 'wine_dinner', ?, ?, ?, ?, ?, ?, ?, 0, 'pending', 'pending', ?, ?, NOW())");
            
            $stmt->execute([
                $reference, $name, $email, $phone,
                $dinner_date, $guests, $total_amount, $deposit_amount, $special_requests,
                'Dinner: ' . $selected_dinner['title'] . ' | Slug: ' . $selected_dinner['slug']
            ]);
            
            $booking_reference = $reference;
            $success = true;
            
            // Redirect to payment page
            header("Location: /payment.php?ref=" . $reference);
            exit;
            
        } catch (Exception $e) {
            $errors[] = "Booking failed: " . $e->getMessage();
        }
    }
}

// Calculate pricing
$base_price = $selected_dinner['price_per_person'];
$deposit_percentage = $selected_dinner['deposit_percentage'] ?? 30;

$page_meta = get_page_meta(
    'Book ' . $selected_dinner['title'] . ' - Elegant Kaya',
    'Reserve your spot for ' . $selected_dinner['title'] . ' wine dinner experience at Elegant Kaya.',
    'wine dinner booking, ' . $selected_dinner['title'] . ', Diani wine dinner'
);
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="relative min-h-[50vh] flex items-center overflow-hidden">
    <div class="absolute inset-0">
        <?php $image = !empty($selected_dinner['images']) ? '/' . $selected_dinner['images'] : '/IMG_4204.jpg'; ?>
        <img src="<?php echo e($image); ?>" alt="<?php echo e($selected_dinner['title']); ?>" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/85 to-primary/70"></div>
    </div>
    
    <div class="container mx-auto px-4 lg:px-8 relative z-10 pt-24">
        <div class="max-w-3xl">
            <a href="/wine-dinners" class="inline-flex items-center gap-2 text-secondary hover:text-white transition mb-6">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Wine Dinners</span>
            </a>
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-semibold mb-4 block">Reserve Your Experience</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-white mb-4">
                <?php echo e($selected_dinner['title']); ?>
            </h1>
            <p class="text-xl text-white/80 leading-relaxed">
                Complete your reservation for an unforgettable wine dinner experience
            </p>
        </div>
    </div>
</section>

<!-- Booking Section -->
<section class="section-luxury bg-cream">
    <div class="container mx-auto px-4 lg:px-8">
        <?php if (!empty($errors)): ?>
        <div class="max-w-4xl mx-auto mb-8">
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
                    <div>
                        <h4 class="font-semibold text-red-800 mb-1">Please fix the following errors:</h4>
                        <ul class="text-red-700 text-sm space-y-1">
                            <?php foreach ($errors as $error): ?>
                            <li><?php echo e($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="grid lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Booking Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="bg-primary px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-calendar-check"></i>
                            Reservation Details
                        </h2>
                    </div>
                    
                    <form method="POST" class="p-6 lg:p-8 space-y-6">
                        <!-- Date & Guests -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-calendar text-secondary mr-1"></i>
                                    Dinner Date *
                                </label>
                                <input type="date" name="dinner_date" required
                                       min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                                       value="<?php echo $_POST['dinner_date'] ?? ($selected_dinner['event_date'] ?? ''); ?>"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                                <?php if (!empty($selected_dinner['event_date'])): ?>
                                <p class="text-xs text-secondary mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Scheduled event: <?php echo date('F d, Y', strtotime($selected_dinner['event_date'])); ?>
                                </p>
                                <?php endif; ?>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-users text-secondary mr-1"></i>
                                    Number of Guests *
                                </label>
                                <select name="guests" id="guests" required
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition bg-white">
                                    <?php for ($i = 1; $i <= $selected_dinner['max_guests']; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($i == ($_POST['guests'] ?? 2)) ? 'selected' : ''; ?>>
                                        <?php echo $i; ?> <?php echo $i === 1 ? 'Guest' : 'Guests'; ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">Maximum <?php echo $selected_dinner['max_guests']; ?> guests</p>
                            </div>
                        </div>
                        
                        <!-- Contact Information -->
                        <div class="border-t border-gray-100 pt-6">
                            <h3 class="text-lg font-semibold text-primary mb-4">Contact Information</h3>
                            
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name *</label>
                                    <input type="text" name="name" required
                                           value="<?php echo e($_POST['name'] ?? ''); ?>"
                                           placeholder="John Doe"
                                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address *</label>
                                    <input type="email" name="email" required
                                           value="<?php echo e($_POST['email'] ?? ''); ?>"
                                           placeholder="john@example.com"
                                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                                </div>
                                
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number *</label>
                                    <input type="tel" name="phone" required
                                           value="<?php echo e($_POST['phone'] ?? ''); ?>"
                                           placeholder="+254 700 000 000"
                                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Special Requests -->
                        <div class="border-t border-gray-100 pt-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-comment text-secondary mr-1"></i>
                                Special Requests or Dietary Requirements
                            </label>
                            <textarea name="special_requests" rows="3"
                                      placeholder="Any allergies, dietary restrictions, or special occasions..."
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"><?php echo e($_POST['special_requests'] ?? ''); ?></textarea>
                        </div>
                        
                        <!-- Payment Options -->
                        <div class="border-t border-gray-100 pt-6">
                            <h3 class="text-lg font-semibold text-primary mb-4">Payment Option</h3>
                            
                            <div class="grid md:grid-cols-2 gap-4">
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="payment_type" value="deposit" class="peer sr-only" checked>
                                    <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-secondary peer-checked:bg-secondary/5 transition">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="font-semibold text-primary">Pay Deposit</span>
                                            <span class="text-secondary font-bold"><?php echo $deposit_percentage; ?>%</span>
                                        </div>
                                        <p class="text-sm text-gray-500">Secure your reservation with a deposit. Pay the balance before the dinner.</p>
                                    </div>
                                </label>
                                
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="payment_type" value="full" class="peer sr-only">
                                    <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-secondary peer-checked:bg-secondary/5 transition">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="font-semibold text-primary">Pay in Full</span>
                                            <span class="text-secondary font-bold">100%</span>
                                        </div>
                                        <p class="text-sm text-gray-500">Complete payment now and enjoy peace of mind.</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit" class="w-full bg-secondary hover:bg-primary text-white py-4 rounded-xl font-semibold text-lg transition-all shadow-lg shadow-secondary/25 flex items-center justify-center gap-2">
                                <i class="fas fa-lock"></i>
                                Proceed to Payment
                            </button>
                            <p class="text-center text-xs text-gray-500 mt-3">
                                <i class="fas fa-shield-alt mr-1"></i>
                                Your payment information is secure and encrypted
                            </p>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden sticky top-24">
                    <div class="bg-primary px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-receipt"></i>
                            Booking Summary
                        </h2>
                    </div>
                    
                    <div class="p-6">
                        <!-- Dinner Info -->
                        <div class="mb-6 pb-6 border-b border-gray-100">
                            <?php if (!empty($selected_dinner['images'])): ?>
                            <img src="/<?php echo e($selected_dinner['images']); ?>" alt="" class="w-full h-40 object-cover rounded-xl mb-4">
                            <?php endif; ?>
                            <h3 class="text-xl font-bold text-primary mb-2"><?php echo e($selected_dinner['title']); ?></h3>
                            <div class="flex flex-wrap gap-3 text-sm text-gray-600">
                                <span><i class="fas fa-users text-secondary mr-1"></i>Up to <?php echo $selected_dinner['max_guests']; ?> guests</span>
                            </div>
                        </div>
                        
                        <!-- Pricing -->
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Price per person</span>
                                <span class="font-semibold"><?php echo format_price($base_price); ?></span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Guests</span>
                                <span class="font-semibold" id="summary-guests">2</span>
                            </div>
                            <div class="flex justify-between text-gray-600 pt-3 border-t border-gray-100">
                                <span>Subtotal</span>
                                <span class="font-semibold" id="summary-subtotal"><?php echo format_price($base_price * 2); ?></span>
                            </div>
                        </div>
                        
                        <!-- Total -->
                        <div class="bg-cream rounded-xl p-4 mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-700 font-medium">Total Amount</span>
                                <span class="text-2xl font-bold text-primary" id="summary-total"><?php echo format_price($base_price * 2); ?></span>
                            </div>
                            <div class="flex justify-between items-center text-secondary">
                                <span class="text-sm">Deposit (<?php echo $deposit_percentage; ?>%)</span>
                                <span class="font-semibold" id="summary-deposit"><?php echo format_price($base_price * 2 * $deposit_percentage / 100); ?></span>
                            </div>
                        </div>
                        
                        <!-- Wine Pairings -->
                        <?php if (!empty($selected_dinner['wine_pairings'])): 
                            $wines = array_filter(array_map('trim', explode("\n", $selected_dinner['wine_pairings'])));
                        ?>
                        <div class="mb-6">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Included Wines</h4>
                            <ul class="space-y-2">
                                <?php foreach (array_slice($wines, 0, 4) as $wine): ?>
                                <li class="flex items-center gap-2 text-sm text-gray-600">
                                    <i class="fas fa-wine-glass-alt text-secondary text-xs"></i>
                                    <?php echo e($wine); ?>
                                </li>
                                <?php endforeach; ?>
                                <?php if (count($wines) > 4): ?>
                                <li class="text-sm text-secondary">+ <?php echo count($wines) - 4; ?> more wines</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Policies -->
                        <div class="text-xs text-gray-500 space-y-2">
                            <p><i class="fas fa-info-circle text-secondary mr-1"></i>Free cancellation up to 48 hours before the dinner</p>
                            <p><i class="fas fa-clock text-secondary mr-1"></i>Balance due on arrival</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const guestsSelect = document.getElementById('guests');
    const pricePerPerson = <?php echo $base_price; ?>;
    const depositPercentage = <?php echo $deposit_percentage; ?>;
    
    function formatPrice(amount) {
        return '$' + amount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }
    
    function updateSummary() {
        const guests = parseInt(guestsSelect.value);
        const total = pricePerPerson * guests;
        const deposit = total * depositPercentage / 100;
        
        document.getElementById('summary-guests').textContent = guests;
        document.getElementById('summary-subtotal').textContent = formatPrice(total);
        document.getElementById('summary-total').textContent = formatPrice(total);
        document.getElementById('summary-deposit').textContent = formatPrice(deposit);
    }
    
    guestsSelect.addEventListener('change', updateSummary);
    updateSummary();
});
</script>

<?php include 'includes/footer.php'; ?>

