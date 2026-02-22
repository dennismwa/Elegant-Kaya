<?php
require_once 'config.php';
require_once 'functions.php';

track_page_view('/wine-tours', 'Wine Tours - Elegant Kaya');

$page_meta = get_page_meta(
    'Wine Tours - Elegant Kaya | Curated Wine Journeys Worldwide',
    'Discover curated wine tours to Kenya, South Africa, Europe, and California. Expert-led journeys to the world\'s finest wine regions with Elegant Kaya.',
    'wine tours Kenya, South Africa wine tours, wine travel, wine tourism, vineyard tours, wine tasting experiences, wine holidays'
);

// Get wine tours from database
$tours = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM wine_tours WHERE status = 'active' ORDER BY sort_order ASC, created_at DESC");
        $tours = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Wine tours fetch error: " . $e->getMessage());
    }
}
?>
<?php include 'includes/header.php'; ?>

<!-- Page Hero -->
<section class="relative min-h-[70vh] flex items-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="/IMG_4284.jpg" alt="Wine Tours" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/60"></div>
    </div>
    
    <div class="container mx-auto px-4 lg:px-8 relative z-10 pt-24">
        <div class="max-w-3xl">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-semibold mb-6 block" data-aos="fade-up">Curated Experiences</span>
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-white mb-8 leading-[1.1]" data-aos="fade-up" data-aos-delay="100">
                Wine Tours
            </h1>
            <p class="text-xl md:text-2xl text-white/80 leading-relaxed font-light" data-aos="fade-up" data-aos-delay="200">
                Travel the wine world — one region at a time. Curated journeys to the world's finest wine regions.
            </p>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce">
        <div class="w-8 h-12 border-2 border-white/30 rounded-full flex items-start justify-center p-2">
            <div class="w-1 h-3 bg-secondary rounded-full"></div>
        </div>
    </div>
</section>

<?php if (!empty($tours)): ?>
<!-- Wine Tours from Database -->
<section class="section-luxury bg-cream">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Available Tours</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                Book Your Wine Journey
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto mt-4" data-aos="fade-up" data-aos-delay="200">
                Expert-led tours to the world's most beautiful wine regions
            </p>
        </div>
        
        <div class="space-y-12">
            <?php foreach ($tours as $index => $tour): 
                $images = $tour['images'] ? array_map('trim', explode(',', $tour['images'])) : [];
                $main_image = !empty($images) ? $images[0] : 'IMG_4284.jpg';
                $includes = $tour['includes'] ? array_map('trim', explode(',', $tour['includes'])) : [];
                $is_reverse = $index % 2 !== 0;
            ?>
            <div class="bg-white rounded-2xl overflow-hidden shadow-xl" data-aos="fade-up">
                <div class="grid lg:grid-cols-2 lg:items-stretch">
                    <!-- Image: same height as content on desktop -->
                    <div class="h-80 lg:h-full min-h-0 img-zoom <?php echo $is_reverse ? 'order-2 lg:order-1' : ''; ?>">
                        <img src="/<?php echo e($main_image); ?>" alt="<?php echo e($tour['title']); ?>" class="w-full h-full object-cover">
                    </div>
                    
                    <!-- Content -->
                    <div class="p-8 lg:p-12 <?php echo $is_reverse ? 'order-1 lg:order-2' : ''; ?>">
                        <div class="flex flex-wrap items-center gap-3 mb-4">
                            <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-check-circle mr-1"></i> Available
                            </span>
                            <?php if ($tour['duration']): ?>
                            <span class="text-gray-500 text-sm"><?php echo e($tour['duration']); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <h3 class="text-3xl font-serif font-bold text-primary mb-2"><?php echo e($tour['title']); ?></h3>
                        
                        <p class="text-gray-600 mb-6">
                            <i class="fas fa-users text-secondary mr-2"></i>
                            Max <?php echo $tour['max_participants']; ?> guests
                        </p>
                        
                        <?php if (!empty($includes)): ?>
                        <h4 class="font-semibold text-primary mb-3">What's Included</h4>
                        <ul class="space-y-2 mb-6">
                            <?php foreach ($includes as $item): ?>
                            <li class="flex items-start gap-2 text-gray-600">
                                <i class="fas fa-check text-secondary mt-1"></i>
                                <span><?php echo e($item); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                        
                        <?php if (!empty($tour['description'])): 
                            $full_desc = strip_tags($tour['description']);
                            $char_limit = 220;
                            $is_long = strlen($full_desc) > $char_limit;
                            $short_desc = $is_long ? substr($full_desc, 0, $char_limit) . '...' : $full_desc;
                        ?>
                        <div class="mb-6">
                            <p class="text-gray-600 text-sm mb-1">
                                <span class="tour-desc-short" id="tour-short-<?php echo $index; ?>"><?php echo e($short_desc); ?></span>
                                <?php if ($is_long): ?>
                                <span class="tour-desc-full hidden" id="tour-full-<?php echo $index; ?>"><?php echo nl2br(e($full_desc)); ?></span>
                                <?php endif; ?>
                            </p>
                            <?php if ($is_long): ?>
                            <button type="button" class="read-more-btn text-secondary hover:text-primary font-semibold text-sm underline focus:outline-none mt-1" data-index="<?php echo $index; ?>" aria-label="Read more">
                                <span class="read-more-label">Read more</span>
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-end gap-4 pt-6 border-t border-gray-100">
                            <a href="/contact" class="bg-secondary hover:bg-primary text-white px-8 py-3 font-semibold transition-all inline-flex items-center justify-center gap-2 rounded-lg">
                                Book Now
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php else: ?>
<!-- No Tours Available - Show Coming Soon -->
<section class="section-luxury bg-cream">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Coming Soon</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                Discover Our Curated Wine Journeys
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto mt-4" data-aos="fade-up" data-aos-delay="200">
                Expert-led tours to the world's most beautiful wine regions
            </p>
        </div>
        
        <!-- Kenya Wine Tour -->
        <div id="kenya" class="bg-white rounded-2xl overflow-hidden shadow-xl mb-12" data-aos="fade-up">
            <div class="grid lg:grid-cols-2">
                <div class="h-80 lg:h-auto img-zoom">
                    <img src="/IMG_4267.jpg" alt="Kenya Wine Regions Discovery" class="w-full h-full object-cover">
                </div>
                <div class="p-8 lg:p-12">
                    <div class="flex flex-wrap items-center gap-3 mb-4">
                        <span class="bg-secondary/10 text-secondary px-4 py-1 rounded-full text-sm font-medium">Coming Soon</span>
                        <span class="text-gray-500 text-sm">4 Days 3 Nights</span>
                    </div>
                    <h3 class="text-3xl font-serif font-bold text-primary mb-2">Kenya Wine Regions Discovery</h3>
                    <p class="text-gray-500 mb-6">Naivasha & Rift Valley, Kenya</p>
                    
                    <p class="text-gray-600 mb-6">📅 Date Flexible | Group: 6–10 guests</p>
                    
                    <h4 class="font-semibold text-primary mb-3">Key Highlights</h4>
                    <ul class="space-y-2 mb-6">
                        <li class="flex items-start gap-2 text-gray-600">
                            <i class="fas fa-check text-secondary mt-1"></i>
                            <span>Rift Valley Wine Estate visit</span>
                        </li>
                        <li class="flex items-start gap-2 text-gray-600">
                            <i class="fas fa-check text-secondary mt-1"></i>
                            <span>Lake Naivasha boat safari</span>
                        </li>
                        <li class="flex items-start gap-2 text-gray-600">
                            <i class="fas fa-check text-secondary mt-1"></i>
                            <span>Hell's Gate National Park tour</span>
                        </li>
                        <li class="flex items-start gap-2 text-gray-600">
                            <i class="fas fa-check text-secondary mt-1"></i>
                            <span>Wine & Nyama Choma pairing experience</span>
                        </li>
                    </ul>
                    
                    <a href="/contact" class="bg-secondary hover:bg-primary text-white px-8 py-3 font-semibold transition-all inline-flex items-center gap-2 rounded-lg">
                        Inquire Now
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- South Africa Wine Tour -->
        <div id="south-africa" class="bg-white rounded-2xl overflow-hidden shadow-xl mb-12" data-aos="fade-up">
            <div class="grid lg:grid-cols-2">
                <div class="h-80 lg:h-auto img-zoom order-2 lg:order-1">
                    <img src="/IMG_4284.jpg" alt="Stellenbosch & Franschhoek" class="w-full h-full object-cover">
                </div>
                <div class="p-8 lg:p-12 order-1 lg:order-2">
                    <div class="flex flex-wrap items-center gap-3 mb-4">
                        <span class="bg-secondary/10 text-secondary px-4 py-1 rounded-full text-sm font-medium">Coming Soon</span>
                        <span class="text-gray-500 text-sm">8 Days 7 Nights</span>
                    </div>
                    <h3 class="text-3xl font-serif font-bold text-primary mb-2">Stellenbosch & Franschhoek</h3>
                    <p class="text-gray-500 mb-6">Cape Winelands, South Africa</p>
                    
                    <p class="text-gray-600 mb-6">📅 Date Flexible | Group: 8–12 guests</p>
                    
                    <h4 class="font-semibold text-primary mb-3">Key Highlights</h4>
                    <ul class="space-y-2 mb-6">
                        <li class="flex items-start gap-2 text-gray-600">
                            <i class="fas fa-check text-secondary mt-1"></i>
                            <span>Visit 8+ premium wine estates</span>
                        </li>
                        <li class="flex items-start gap-2 text-gray-600">
                            <i class="fas fa-check text-secondary mt-1"></i>
                            <span>Meet award-winning winemakers</span>
                        </li>
                        <li class="flex items-start gap-2 text-gray-600">
                            <i class="fas fa-check text-secondary mt-1"></i>
                            <span>Gourmet food pairings</span>
                        </li>
                        <li class="flex items-start gap-2 text-gray-600">
                            <i class="fas fa-check text-secondary mt-1"></i>
                            <span>Cape Town city exploration</span>
                        </li>
                    </ul>
                    
                    <a href="/contact" class="bg-secondary hover:bg-primary text-white px-8 py-3 font-semibold transition-all inline-flex items-center gap-2 rounded-lg">
                        Inquire Now
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Upcoming Tours / Waitlist -->
<section id="upcoming" class="section-luxury bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Stay Updated</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                Join Our Waitlist
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto mt-4" data-aos="fade-up" data-aos-delay="200">
                Be the first to know when new tours are announced
            </p>
        </div>
        
        <!-- Waitlist Form -->
        <div class="max-w-2xl mx-auto" data-aos="fade-up">
            <div class="bg-primary rounded-2xl p-8 md:p-12 text-center">
                <h3 class="text-2xl font-serif font-bold text-white mb-4">Get Notified</h3>
                <p class="text-white/70 mb-8">Receive updates about new wine tours and early-bird pricing.</p>
                
                <form action="/newsletter-subscribe" method="POST" class="flex flex-col sm:flex-row gap-4">
                    <input type="email" name="email" placeholder="Your email address" required class="flex-1 px-6 py-4 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-secondary">
                    <button type="submit" class="bg-secondary hover:bg-white text-white hover:text-primary px-8 py-4 font-semibold transition-all rounded-lg">
                        Join Waitlist
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="relative py-16 sm:py-20 lg:py-24 overflow-hidden">
    <div class="absolute inset-0">
        <img src="/IMG_4284.jpg" alt="Book Wine Tour" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-primary/85"></div>
    </div>
    
    <div class="container mx-auto px-4 lg:px-6 relative">
        <div class="max-w-3xl mx-auto text-center text-white">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-serif font-bold mb-4" data-aos="fade-up">
                Ready to Explore the Wine World?
            </h2>
            <p class="text-base sm:text-lg text-white/80 mb-6" data-aos="fade-up" data-aos-delay="100">
                Contact us to learn more about our curated wine tours and start planning your journey
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center" data-aos="fade-up" data-aos-delay="200">
                <a href="/contact" class="bg-secondary hover:bg-white text-white hover:text-primary px-8 py-3 font-semibold transition-all inline-flex items-center justify-center gap-2 rounded-lg text-sm sm:text-base">
                    Contact Us
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', get_setting('whatsapp_number', '16493479242')); ?>" target="_blank" class="border-2 border-white/50 hover:border-white hover:bg-white/10 text-white px-8 py-3 font-semibold transition-all inline-flex items-center justify-center gap-2 rounded-lg text-sm sm:text-base">
                    <i class="fab fa-whatsapp"></i>
                    WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.read-more-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var index = this.getAttribute('data-index');
            var shortEl = document.getElementById('tour-short-' + index);
            var fullEl = document.getElementById('tour-full-' + index);
            var label = this.querySelector('.read-more-label');
            if (!shortEl || !fullEl || !label) return;
            if (fullEl.classList.contains('hidden')) {
                shortEl.classList.add('hidden');
                fullEl.classList.remove('hidden');
                label.textContent = 'Read less';
            } else {
                shortEl.classList.remove('hidden');
                fullEl.classList.add('hidden');
                label.textContent = 'Read more';
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
