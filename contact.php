<?php
require_once 'config.php';
require_once 'functions.php';

track_page_view('/contact', 'Contact Us - Elegant Kaya');

$page_meta = get_page_meta(
    'Contact Us - Elegant Kaya | Get In Touch',
    'Contact Elegant Kaya for villa bookings, wine tours, and inquiries. Located in Diani Beach, Kenya. Phone: +1 (649) 347-9242',
    'contact Elegant Kaya, Diani villa booking, Kenya accommodation inquiry, wine tour booking'
);

// Handle form submission
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $phone = clean_input($_POST['phone'] ?? '');
    $subject = clean_input($_POST['subject'] ?? '');
    $message = clean_input($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            if ($pdo) {
                $stmt = $pdo->prepare("INSERT INTO leads (name, email, phone, subject, message, source, lead_type, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, 'contact_form', 'general', ?, ?)");
                $stmt->execute([$name, $email, $phone, $subject, $message, $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);
            }
            
            // Send email notification
            $email_body = "New contact form submission:\n\n";
            $email_body .= "Name: $name\n";
            $email_body .= "Email: $email\n";
            $email_body .= "Phone: $phone\n";
            $email_body .= "Subject: $subject\n";
            $email_body .= "Message:\n$message";
            
            send_email(get_setting('email', 'info@elegantkaya.com'), 'New Contact Form: ' . $subject, $email_body);
            
            $success = true;
        } catch (Exception $e) {
            error_log("Contact form error: " . $e->getMessage());
            $error = 'An error occurred. Please try again later.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<!-- Page Hero -->
<section class="relative min-h-[60vh] flex items-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="/IMG_4243.jpg" alt="Contact Us" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/60"></div>
    </div>
    
    <div class="container mx-auto px-4 lg:px-8 relative z-10 pt-24">
        <div class="max-w-3xl">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-semibold mb-6 block" data-aos="fade-up">Get In Touch</span>
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-white mb-8 leading-[1.1]" data-aos="fade-up" data-aos-delay="100">
                Contact Us
            </h1>
            <p class="text-xl md:text-2xl text-white/80 leading-relaxed font-light" data-aos="fade-up" data-aos-delay="200">
                We'd love to hear from you. Reach out for bookings, inquiries, or just to say hello.
            </p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section-luxury bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid lg:grid-cols-3 gap-12">
            <!-- Contact Info -->
            <div class="lg:col-span-1" data-aos="fade-right">
                <h2 class="text-3xl font-serif font-bold text-primary mb-8">Our Contact Information</h2>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-secondary text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary mb-1">Phone Number</h4>
                            <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', get_setting('phone', '+16493479242')); ?>" class="text-gray-600 hover:text-secondary transition-colors">
                                <?php echo get_setting('phone', '+1 (649) 347-9242'); ?>
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-secondary text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary mb-1">Email</h4>
                            <a href="mailto:<?php echo get_setting('email', 'info@elegantkaya.com'); ?>" class="text-gray-600 hover:text-secondary transition-colors">
                                <?php echo get_setting('email', 'info@elegantkaya.com'); ?>
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-secondary text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary mb-1">Our Address</h4>
                            <a href="https://maps.app.goo.gl/WZsWPUAFNN5aKUaW7" target="_blank" rel="noopener noreferrer" class="text-gray-600 hover:text-secondary transition-colors">
                                <?php echo get_setting('address', 'Elegant Kaya, Diani, Kenya'); ?>
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fab fa-whatsapp text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary mb-1">WhatsApp</h4>
                            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', get_setting('whatsapp_number', '16493479242')); ?>" target="_blank" class="text-gray-600 hover:text-green-600 transition-colors">
                                Chat with us on WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Social Links -->
                <div class="mt-10">
                    <h4 class="font-semibold text-primary mb-4">Follow Us</h4>
                    <div class="flex gap-3">
                        <a href="https://www.facebook.com/share/1BGryhYNRt/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" class="w-12 h-12 bg-cream hover:bg-secondary rounded-full flex items-center justify-center text-gray-600 hover:text-white transition-all">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/elegantkaya_luxury?igsh=ZTh6bGs0ZmM3bXBw&utm_source=qr" target="_blank" rel="noopener noreferrer" class="w-12 h-12 bg-cream hover:bg-secondary rounded-full flex items-center justify-center text-gray-600 hover:text-white transition-all">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.youtube.com/@Elegantkaya" target="_blank" rel="noopener noreferrer" class="w-12 h-12 bg-cream hover:bg-secondary rounded-full flex items-center justify-center text-gray-600 hover:text-white transition-all">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="https://www.tiktok.com/@elegantkayadiani?_r=1&_t=ZS-93YaQBKMFs8" target="_blank" rel="noopener noreferrer" class="w-12 h-12 bg-cream hover:bg-secondary rounded-full flex items-center justify-center text-gray-600 hover:text-white transition-all">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="lg:col-span-2" data-aos="fade-left">
                <div class="bg-cream rounded-2xl p-8 md:p-12">
                    <h2 class="text-3xl font-serif font-bold text-primary mb-8">Send Us a Message</h2>
                    
                    <?php if ($success): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-xl"></i>
                            <p>Thank you for your message! We'll get back to you within 24 hours.</p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-6">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-exclamation-circle text-xl"></i>
                            <p><?php echo $error; ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <form action="/contact" method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                            <div>
                                <label for="contact-name" class="block text-gray-700 font-medium mb-2">Full Name *</label>
                                <input type="text" id="contact-name" name="name" required 
                                    class="w-full px-4 py-3 sm:py-3.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition text-gray-800 placeholder-gray-400"
                                    placeholder="Your name">
                            </div>
                            <div>
                                <label for="contact-email" class="block text-gray-700 font-medium mb-2">Email Address *</label>
                                <input type="email" id="contact-email" name="email" required 
                                    class="w-full px-4 py-3 sm:py-3.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition text-gray-800 placeholder-gray-400"
                                    placeholder="your@email.com">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                            <div>
                                <label for="contact-phone" class="block text-gray-700 font-medium mb-2">Phone Number</label>
                                <input type="tel" id="contact-phone" name="phone" 
                                    class="w-full px-4 py-3 sm:py-3.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition text-gray-800 placeholder-gray-400"
                                    placeholder="+1 234 567 890">
                            </div>
                            <div>
                                <label for="contact-subject" class="block text-gray-700 font-medium mb-2">Subject</label>
                                <select id="contact-subject" name="subject" 
                                    class="w-full px-4 py-3 sm:py-3.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition text-gray-800 bg-white">
                                    <option value="General Inquiry">General Inquiry</option>
                                    <option value="Villa Booking">Villa Booking</option>
                                    <option value="Wine Tours">Wine Tours</option>
                                    <option value="Wine Dinners">Wine Dinners</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div>
                            <label for="contact-message" class="block text-gray-700 font-medium mb-2">Your Message *</label>
                            <textarea id="contact-message" name="message" rows="5" required 
                                class="w-full px-4 py-3 sm:py-3.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition text-gray-800 placeholder-gray-400 resize-y min-h-[120px]"
                                placeholder="How can we help you?"></textarea>
                        </div>
                        
                        <button type="submit" class="w-full sm:w-auto bg-secondary hover:bg-primary text-white px-8 sm:px-10 py-3.5 font-semibold rounded-xl transition-all inline-flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:ring-offset-2">
                            Send Message
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="h-96 bg-gray-200">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3985.0234567890123!2d39.5678!3d-4.3167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNMKwMTknMDAuMCJTIDM5wrAzNCcwNC4wIkU!5e0!3m2!1sen!2ske!4v1234567890123"
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade"
        title="Elegant Kaya Location">
    </iframe>
</section>

<!-- Quick Contact CTA -->
<section class="py-16 bg-primary">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="text-white text-center md:text-left">
                <h3 class="text-2xl font-serif font-bold mb-2">Need Immediate Assistance?</h3>
                <p class="text-white/70">Our team is available to help you plan your perfect stay.</p>
            </div>
            <div class="flex flex-wrap gap-4">
                <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', get_setting('phone', '+16493479242')); ?>" class="bg-white text-primary hover:bg-secondary hover:text-white px-6 py-3 font-semibold transition-all inline-flex items-center gap-2 rounded-lg">
                    <i class="fas fa-phone"></i>
                    Call Now
                </a>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', get_setting('whatsapp_number', '16493479242')); ?>" target="_blank" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 font-semibold transition-all inline-flex items-center gap-2 rounded-lg">
                    <i class="fab fa-whatsapp text-xl"></i>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
