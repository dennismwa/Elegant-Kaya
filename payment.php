<?php
require_once 'config.php';
require_once 'functions.php';

track_page_view('/payment', 'Payment - Elegant Kaya');

$page_meta = get_page_meta(
    'Complete Payment - Elegant Kaya',
    'Complete your payment securely for your Elegant Kaya villa booking.',
    'payment, booking confirmation, Diani villa'
);

// Get booking reference
$reference = $_GET['ref'] ?? '';
$booking = null;

if ($reference && $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM bookings WHERE reference_id = ?");
        $stmt->execute([$reference]);
        $booking = $stmt->fetch();
    } catch (Exception $e) {
        error_log("Payment page error: " . $e->getMessage());
    }
}

if (!$booking) {
    header('Location: /');
    exit;
}

// Calculate amounts
$total = $booking['total_amount'];
$session_booking = $_SESSION['booking'] ?? [];
$payment_option = $session_booking['payment_option'] ?? 'full';

$amount_due = $total;
if ($payment_option === 'deposit') {
    $amount_due = $total * 0.3;
} elseif ($payment_option === 'installment') {
    $amount_due = $total * 0.5;
}

$nights = $session_booking['nights'] ?? 1;

// Handle payment simulation (in production, integrate real payment gateway)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_payment'])) {
    try {
        $stmt = $pdo->prepare("UPDATE bookings SET booking_status = 'confirmed', payment_status = ?, paid_amount = ? WHERE id = ?");
        $stmt->execute([
            $payment_option === 'full' ? 'paid' : 'partial',
            $amount_due,
            $booking['id']
        ]);
        
        // Clear session
        unset($_SESSION['booking']);
        
        // Redirect to confirmation
        header('Location: /booking-confirmed?ref=' . $reference);
        exit;
    } catch (Exception $e) {
        error_log("Payment error: " . $e->getMessage());
    }
}
?>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="relative py-20 bg-primary">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-3xl">
            <div class="flex items-center gap-4 mb-4">
                <span class="w-10 h-10 bg-secondary rounded-full flex items-center justify-center text-white">
                    <i class="fas fa-lock"></i>
                </span>
                <span class="text-white/70 uppercase tracking-wider text-sm">Secure Payment</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-serif font-bold text-white mb-4">
                Complete Your Payment
            </h1>
            <p class="text-xl text-white/70">
                Booking Reference: <span class="text-secondary font-mono"><?php echo e($reference); ?></span>
            </p>
        </div>
    </div>
</section>

<!-- Payment Content -->
<section class="section-luxury bg-cream">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-10">
            
            <!-- Payment Methods -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <h2 class="text-2xl font-serif font-bold text-primary mb-8">Select Payment Method</h2>
                    
                    <?php /* Payment Tabs - Card and M-Pesa commented out for now
                    <div class="flex border-b border-gray-200 mb-8">
                        <button class="payment-tab active px-6 py-4 font-semibold text-primary border-b-2 border-secondary" data-tab="card">
                            <i class="fas fa-credit-card mr-2"></i>Card
                        </button>
                        <button class="payment-tab px-6 py-4 font-semibold text-gray-500 hover:text-primary transition-colors" data-tab="mpesa">
                            <i class="fas fa-mobile-alt mr-2"></i>M-Pesa
                        </button>
                        <button class="payment-tab px-6 py-4 font-semibold text-gray-500 hover:text-primary transition-colors" data-tab="bank">
                            <i class="fas fa-university mr-2"></i>Bank Transfer
                        </button>
                    </div>
                    */ ?>
                    
                    <?php /* Card Payment Form - commented out for now
                    <div id="card-form" class="payment-content">
                        <form method="POST" class="space-y-6">
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Card Number</label>
                                <div class="relative">
                                    <input type="text" placeholder="1234 5678 9012 3456" maxlength="19"
                                           class="input-luxury w-full rounded-xl pl-12"
                                           oninput="this.value = this.value.replace(/[^\d]/g, '').replace(/(.{4})/g, '$1 ').trim()">
                                    <i class="fas fa-credit-card absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Expiry Date</label>
                                    <input type="text" placeholder="MM/YY" maxlength="5"
                                           class="input-luxury w-full rounded-xl"
                                           oninput="this.value = this.value.replace(/[^\d]/g, '').replace(/(\d{2})(\d)/, '$1/$2')">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">CVV</label>
                                    <input type="text" placeholder="123" maxlength="4"
                                           class="input-luxury w-full rounded-xl"
                                           oninput="this.value = this.value.replace(/[^\d]/g, '')">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Cardholder Name</label>
                                <input type="text" placeholder="Name on card"
                                       class="input-luxury w-full rounded-xl">
                            </div>
                            <div class="flex items-center gap-3 p-4 bg-green-50 rounded-xl">
                                <i class="fas fa-shield-alt text-green-600 text-xl"></i>
                                <p class="text-green-700 text-sm">Your payment is secured with 256-bit SSL encryption</p>
                            </div>
                            <button type="submit" name="confirm_payment" class="w-full btn-luxury bg-secondary hover:bg-primary text-white py-5 text-lg font-semibold rounded-xl">
                                Pay Now
                            </button>
                        </form>
                    </div>
                    */ ?>
                    
                    <?php /* M-Pesa Payment - commented out for now
                    <div id="mpesa-form" class="payment-content hidden">
                        <form method="POST" class="space-y-6">
                            <div class="text-center py-8">
                                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <i class="fas fa-mobile-alt text-green-600 text-3xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-primary mb-2">Pay with M-Pesa</h3>
                                <p class="text-gray-600 mb-6">Enter your M-Pesa phone number to receive a payment prompt</p>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">M-Pesa Phone Number</label>
                                <div class="relative">
                                    <input type="tel" placeholder="0712 345 678"
                                           class="input-luxury w-full rounded-xl pl-20">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">+254</span>
                                </div>
                            </div>
                            <button type="submit" name="confirm_payment" class="w-full btn-luxury bg-green-600 hover:bg-green-700 text-white py-5 text-lg font-semibold rounded-xl">
                                <i class="fas fa-paper-plane mr-2"></i>Send M-Pesa Request
                            </button>
                        </form>
                    </div>
                    */ ?>
                    
                    <!-- Bank Transfer -->
                    <div id="bank-form" class="payment-content">
                        <div class="space-y-6">
                            <p class="text-gray-600 text-sm">Choose the account that matches your payment currency. Use your booking reference as the payment reference.</p>
                            
                            <!-- USD -->
                            <div class="border border-gray-200 rounded-xl overflow-hidden">
                                <div class="bg-primary text-white px-5 py-3">
                                    <h3 class="font-semibold text-lg">USD Payments / Refunds</h3>
                                </div>
                                <div class="p-5 sm:p-6 bg-white space-y-3 text-sm">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4 py-2 border-b border-gray-100">
                                        <span class="text-gray-500 font-medium sm:w-40 flex-shrink-0">Bank Name</span>
                                        <span class="text-gray-800 font-medium">Kenya Commercial Bank</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4 py-2 border-b border-gray-100">
                                        <span class="text-gray-500 font-medium sm:w-40 flex-shrink-0">Account Name (Beneficiary)</span>
                                        <span class="text-gray-800 font-medium">James Chege and Mary Ngugi</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4 py-2 border-b border-gray-100">
                                        <span class="text-gray-500 font-medium sm:w-40 flex-shrink-0">Account Number</span>
                                        <span class="text-gray-800 font-mono font-medium">1333119941</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4 py-2">
                                        <span class="text-gray-500 font-medium sm:w-40 flex-shrink-0">SWIFT/BIC Code</span>
                                        <span class="text-gray-800 font-mono font-medium">KCBLKENX</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- KES -->
                            <div class="border border-gray-200 rounded-xl overflow-hidden">
                                <div class="bg-secondary text-white px-5 py-3">
                                    <h3 class="font-semibold text-lg">Kenya Shillings (KES) Payments / Refunds</h3>
                                </div>
                                <div class="p-5 sm:p-6 bg-white space-y-3 text-sm">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4 py-2 border-b border-gray-100">
                                        <span class="text-gray-500 font-medium sm:w-40 flex-shrink-0">Bank Name</span>
                                        <span class="text-gray-800 font-medium">Kenya Commercial Bank</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4 py-2 border-b border-gray-100">
                                        <span class="text-gray-500 font-medium sm:w-40 flex-shrink-0">Account Name (Beneficiary)</span>
                                        <span class="text-gray-800 font-medium">James and Mary</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4 py-2">
                                        <span class="text-gray-500 font-medium sm:w-40 flex-shrink-0">Account Number</span>
                                        <span class="text-gray-800 font-mono font-medium">1289635862</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Paybill / M-Pesa placeholder -->
                            <div class="border border-dashed border-gray-300 rounded-xl p-6 bg-gray-50/50">
                                <h3 class="font-semibold text-primary mb-2 flex items-center gap-2">
                                    <i class="fas fa-mobile-alt text-gray-400"></i>
                                    Paybill / M-Pesa
                                </h3>
                                <p class="text-gray-500 text-sm">Details for Paybill and M-Pesa payments will be available here when applicable.</p>
                            </div>
                            
                            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                                <p class="text-amber-800 text-sm">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Please use your booking reference <strong><?php echo e($reference); ?></strong> as the payment reference.
                                    Your booking will be confirmed once we receive the payment (usually within 24 hours).
                                </p>
                            </div>
                            
                            <form method="POST">
                                <button type="submit" name="confirm_payment" class="w-full btn-luxury bg-secondary hover:bg-primary text-white py-5 text-lg font-semibold rounded-xl">
                                    I've Made the Transfer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl p-8 shadow-lg sticky top-32">
                    <h3 class="text-xl font-serif font-bold text-primary mb-6">Order Summary</h3>
                    
                    <div class="space-y-4 pb-6 border-b border-gray-100">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Package</span>
                            <span class="font-medium"><?php echo e($session_booking['package'] ?? 'Villa Stay'); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Check-in</span>
                            <span class="font-medium"><?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Check-out</span>
                            <span class="font-medium"><?php echo date('M d, Y', strtotime($booking['check_out_date'])); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nights</span>
                            <span class="font-medium"><?php echo $nights; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Guests</span>
                            <span class="font-medium"><?php echo $booking['number_of_guests']; ?></span>
                        </div>
                    </div>
                    
                    <div class="py-6 border-b border-gray-100">
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Subtotal</span>
                            <span>$<?php echo number_format($total); ?></span>
                        </div>
                        <?php if ($payment_option !== 'full'): ?>
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Payment Option</span>
                            <span><?php echo $payment_option === 'deposit' ? '30% Deposit' : '50% First Payment'; ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="pt-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-semibold text-primary text-lg">Amount Due Now</span>
                            <span class="font-bold text-2xl text-secondary">$<?php echo number_format($amount_due); ?></span>
                        </div>
                        <?php if ($payment_option !== 'full'): ?>
                        <p class="text-gray-500 text-sm">
                            Remaining: $<?php echo number_format($total - $amount_due); ?> due before check-in
                        </p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Guest Info -->
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <h4 class="font-semibold text-gray-700 mb-3">Guest Details</h4>
                        <p class="text-gray-600"><?php echo e($booking['customer_name']); ?></p>
                        <p class="text-gray-500 text-sm"><?php echo e($booking['customer_email']); ?></p>
                        <p class="text-gray-500 text-sm"><?php echo e($booking['customer_phone']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.payment-tab');
    const contents = document.querySelectorAll('.payment-content');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const target = this.dataset.tab;
            
            // Update tabs
            tabs.forEach(t => {
                t.classList.remove('active', 'text-primary', 'border-secondary');
                t.classList.add('text-gray-500');
            });
            this.classList.add('active', 'text-primary', 'border-secondary');
            this.classList.remove('text-gray-500');
            
            // Update content
            contents.forEach(c => c.classList.add('hidden'));
            document.getElementById(target + '-form').classList.remove('hidden');
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>

