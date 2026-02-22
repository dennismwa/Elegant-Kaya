<?php
require_once 'config.php';
require_once 'functions.php';

track_page_view('/wine-dinners', 'Wine Dinners - Elegant Kaya');

// Fetch wine dinners from database
$dinners = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM wine_dinners WHERE status = 'active' ORDER BY sort_order ASC, created_at DESC");
        $dinners = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Wine dinners fetch error: " . $e->getMessage());
    }
}

$page_meta = get_page_meta(
    'Wine Dinners - Elegant Kaya | Intimate Culinary Experiences',
    'Experience intimate candlelit wine dinners at Elegant Kaya. 5-course gourmet meals with exceptional wines in Diani Beach, Kenya.',
    'wine dinners Diani, gourmet dining Kenya, intimate dining experience, wine tasting dinner, candlelit dinner Diani'
);
?>
<?php include 'includes/header.php'; ?>
<style>
  .wd-hero-section { position: relative; height: 70vh; overflow: hidden; }
  .wd-hero-bg {
    position: absolute; inset: 0;
    background-image: url('/IMG_4204.jpg');
    background-size: cover; background-position: center;
    transform: scale(1.05); transition: transform 3000ms;
  }
  .wd-hero-bg:hover { transform: scale(1); }
  .wd-hero-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.4), rgba(0,51,62,0.9));
  }
  .wd-hero-content {
    position: relative; z-index: 10;
    height: 100%; display: flex; align-items: center; justify-content: center;
  }
  .wd-hero-text { text-align: center; color: white; padding: 0 1rem; max-width: 36rem; }
  .wd-hero-badge {
    display: inline-block; padding: 0.5rem 1.5rem;
    background-color: rgba(201,168,106,0.2); backdrop-filter: blur(4px);
    border: 1px solid rgba(201,168,106,0.4); border-radius: 9999px;
    color: #C9A86A; font-size: 0.875rem; font-weight: 500;
    letter-spacing: 0.1em; margin-bottom: 1.5rem;
  }
  .wd-hero-title { font-size: 3rem; margin-bottom: 1.5rem; line-height: 1.2; color: white; }
  .wd-hero-subtitle { font-size: 1.25rem; color: rgba(255,255,255,0.9); font-weight: 300; }
  .wd-scroll-indicator { position: absolute; bottom: 2rem; left: 50%; transform: translateX(-50%); animation: wd-bounce 1s infinite; }
  .wd-scroll-icon { width: 1.5rem; height: 1.5rem; color: rgba(255,255,255,0.7); }
  @keyframes wd-bounce {
    0%, 100% { transform: translateY(0) translateX(-50%); }
    50% { transform: translateY(-10px) translateX(-50%); }
  }
  @media (min-width: 768px) {
    .wd-hero-title { font-size: 3.5rem; }
    .wd-hero-subtitle { font-size: 1.35rem; }
  }
</style>

<!-- Page Hero (Explore Diani style) -->
<section class="wd-hero-section">
    <div class="wd-hero-bg"></div>
    <div class="wd-hero-overlay"></div>
    <div class="wd-hero-content">
        <div class="wd-hero-text">
            <span class="wd-hero-badge">Intimate Culinary Experience</span>
            <h1 class="wd-hero-title font-serif">Wine Dinners</h1>
            <p class="wd-hero-subtitle">Where fine wine meets gourmet cuisine. An unforgettable sensory journey.</p>
        </div>
    </div>
    <div class="wd-scroll-indicator">
        <svg class="wd-scroll-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
    </div>
</section>

<!-- Overview Section -->
<section class="section-luxury bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block">An Unforgettable Evening</span>
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary mb-8">
                    A Sensory Journey
                </h2>
                
                <p class="text-lg text-gray-600 leading-relaxed mb-6">
                    Experience an intimate evening at Elegant Kaya. 
                    Our candlelit wine dinners combine carefully selected wines from around the world with 
                    gourmet cuisine, creating a sensory journey that celebrates both local flavors and global wine culture.
                </p>
                
                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    Perfect for romantic evenings, celebrations, or simply indulging in the finer things in life.
                </p>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-center p-4 bg-cream rounded-xl">
                        <div class="text-3xl font-serif font-bold text-secondary">5</div>
                        <div class="text-gray-500 text-sm">Course Menu</div>
                    </div>
                    <div class="text-center p-4 bg-cream rounded-xl">
                        <div class="text-3xl font-serif font-bold text-secondary">3</div>
                        <div class="text-gray-500 text-sm">Hours Duration</div>
                    </div>
                    <div class="text-center p-4 bg-cream rounded-xl">
                        <div class="text-3xl font-serif font-bold text-secondary">12</div>
                        <div class="text-gray-500 text-sm">Guests Max</div>
                    </div>
                </div>
            </div>
            
            <div class="relative" data-aos="fade-left">
                <div class="rounded-2xl overflow-hidden shadow-2xl img-zoom">
                    <img src="/Spanish wine adventure.jpg
" alt="Wine Dinner Experience" class="w-full h-[500px] object-cover">
                </div>
                <div class="absolute -bottom-6 -left-6 w-full h-full border-2 border-secondary/30 rounded-2xl -z-10"></div>
            </div>
        </div>
    </div>
</section>

<!-- Experience Highlights -->
<section class="section-luxury bg-cream">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">What Makes It Special</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                Experience Highlights
            </h2>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white rounded-2xl p-8 text-center card-luxury" data-aos="fade-up">
                <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-wine-glass-alt text-secondary text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-primary mb-4">Curated Wines</h3>
                <p class="text-gray-600">Exceptional wines from around the world selected by our sommelier.</p>
            </div>
            
            <div class="bg-white rounded-2xl p-8 text-center card-luxury" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-fire text-secondary text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-primary mb-4">Intimate Setting</h3>
                <p class="text-gray-600">Candlelit ambiance in our elegant dining space, creating a romantic atmosphere.</p>
            </div>
            
            <div class="bg-white rounded-2xl p-8 text-center card-luxury" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-utensils text-secondary text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-primary mb-4">Gourmet Cuisine</h3>
                <p class="text-gray-600">Chef-prepared dishes using the finest ingredients and local Kenyan specialties.</p>
            </div>
            
            <div class="bg-white rounded-2xl p-8 text-center card-luxury" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-concierge-bell text-secondary text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-primary mb-4">Personalized Service</h3>
                <p class="text-gray-600">Attentive service with details on each wine and dish.</p>
            </div>
        </div>
    </div>
</section>

<!-- Wine Dinner Experiences (Dynamic) -->
<?php if (!empty($dinners)): ?>
<section id="dinners" class="section-luxury bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Our Offerings</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                Wine Dinner Experiences
            </h2>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="150">
                Choose from our curated selection of wine dinner themes, each offering a unique culinary journey
            </p>
        </div>
        
        <div class="space-y-12">
            <?php foreach ($dinners as $index => $dinner): 
                $is_reversed = $index % 2 === 1;
                $image = !empty($dinner['images']) ? '/' . $dinner['images'] : '/IMG_4204.jpg';
            ?>
            <div class="bg-cream rounded-3xl overflow-hidden shadow-xl" data-aos="fade-up">
                <div class="grid lg:grid-cols-2 lg:items-start">
                    <!-- Image -->
                    <div class="relative h-80 lg:h-auto <?php echo $is_reversed ? 'lg:order-2' : ''; ?>">
                        <img src="<?php echo e($image); ?>" alt="<?php echo e($dinner['title']); ?>" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent lg:hidden"></div>
                        <?php if (!empty($dinner['event_date']) && strtotime($dinner['event_date']) >= strtotime('today')): ?>
                        <div class="absolute top-4 left-4 bg-secondary text-white px-4 py-2 rounded-full text-sm font-semibold">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <?php echo date('M d, Y', strtotime($dinner['event_date'])); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <!-- Content: even spacing between description, icons, divider, button -->
                    <div class="p-6 lg:p-8 <?php echo $is_reversed ? 'lg:order-1' : ''; ?>">
                        <h3 class="text-2xl lg:text-3xl font-serif font-bold text-primary mb-5"><?php echo e($dinner['title']); ?></h3>
                        <?php if (!empty($dinner['description'])): ?>
                        <p class="text-gray-600 leading-relaxed mb-5"><?php echo e($dinner['description']); ?></p>
                        <?php endif; ?>
                        <div class="flex flex-wrap gap-4 mb-5 text-gray-600">
                            <span><i class="fas fa-users text-secondary mr-2"></i>Up to <?php echo $dinner['max_guests']; ?> guests</span>
                            <span><i class="fas fa-percentage text-secondary mr-2"></i><?php echo $dinner['deposit_percentage']; ?>% deposit</span>
                        </div>
                        <div class="pt-5 border-t border-gray-200">
                            <a href="/contact" class="inline-flex items-center justify-center gap-2 bg-secondary hover:bg-primary text-white px-8 py-3 font-semibold rounded-lg transition-all">
                                Book Now <i class="fas fa-arrow-right"></i>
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
<!-- Static Wine Dinner Themes (Fallback - no dinners in DB) -->
<section class="section-luxury bg-white py-16 lg:py-20">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-10">
            <span class="text-secondary uppercase tracking-[0.2em] text-xs font-medium mb-2 block" data-aos="fade-up">Culinary Themes</span>
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                Wine Dinner Experiences
            </h2>
        </div>
        <div class="grid md:grid-cols-2 gap-6 max-w-4xl mx-auto">
            <div class="bg-cream rounded-xl p-6 card-luxury" data-aos="fade-up">
                <h3 class="text-xl font-serif font-bold text-primary mb-2">A Taste of Italy, One Glass at a Time</h3>
                <p class="text-gray-600 text-sm leading-snug">Travel through Italy's iconic wine regions with a thoughtfully curated wine experience where the wines lead the journey. Each dinner is uniquely crafted around selected Italian wines, creating an intimate evening of discovery, culture, and connection.</p>
            </div>
            <div class="bg-cream rounded-xl p-6 card-luxury" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-xl font-serif font-bold text-primary mb-2">From French Vineyards to Your Glass</h3>
                <p class="text-gray-600 text-sm leading-snug">Discover the essence of French winemaking through an intimate wine experience inspired by iconic regions such as Bordeaux, Burgundy, and Champagne. Every gathering is curated around the wines themselves, creating a journey of flavor, culture, and connection.</p>
            </div>
            <div class="bg-cream rounded-xl p-6 card-luxury" data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-xl font-serif font-bold text-primary mb-2">Discover the Spirit of South African Wine</h3>
                <p class="text-gray-600 text-sm leading-snug">From vibrant Chenin Blancs to structured reds, this intimate wine experience explores the diversity and depth of South African winemaking. Every gathering is curated around the wines themselves, creating a journey rooted in place, story, and flavor.</p>
            </div>
            <div class="bg-cream rounded-xl p-6 card-luxury" data-aos="fade-up" data-aos-delay="300">
                <h3 class="text-xl font-serif font-bold text-primary mb-2">Coastal Sunset Wine Dinner</h3>
                <p class="text-gray-600 text-sm leading-snug">As the sun dips below the horizon, enjoy an intimate wine experience inspired by the beauty of the coast. This curated dinner is designed around selected wines, allowing flavors, conversation, and golden-hour views to shape the evening.</p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Wine Selection -->
<section class="section-luxury bg-primary relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <img src="/IMG_4284.jpg" alt="" class="w-full h-full object-cover">
    </div>
    
    <div class="container mx-auto px-4 lg:px-6 relative">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Curated Collection</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-white" data-aos="fade-up" data-aos-delay="100">
                Featured Wine Selection
            </h2>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 text-center" data-aos="fade-up">
                <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-champagne-glasses text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white mb-2">Champagne & Sparkling</h3>
                <p class="text-white/60 text-sm mb-4">France, Italy, Spain</p>
                <p class="text-white/80">Premium sparkling wines to start your evening with elegance.</p>
            </div>
            
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-wine-glass text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white mb-2">White Wines</h3>
                <p class="text-white/60 text-sm mb-4">Burgundy, Loire, Napa</p>
                <p class="text-white/80">Carefully selected Chardonnay, Sauvignon Blanc, and Riesling.</p>
            </div>
            
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-wine-bottle text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white mb-2">Red Wines</h3>
                <p class="text-white/60 text-sm mb-4">Bordeaux, Tuscany, Napa</p>
                <p class="text-white/80">Exceptional Cabernet, Pinot Noir, and Italian reds.</p>
            </div>
            
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-glass-whiskey text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white mb-2">Dessert Wines</h3>
                <p class="text-white/60 text-sm mb-4">Sauternes, Port, Moscato</p>
                <p class="text-white/80">Sweet finishes with premium dessert wines.</p>
            </div>
        </div>
    </div>
</section>

<!-- What's Included -->
<section class="section-luxury bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid lg:grid-cols-2 gap-16">
            <!-- Complimentary -->
            <div data-aos="fade-right">
                <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block">What's Included</span>
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary mb-8">
                    Complimentary Services
                </h2>
                
                <ul class="space-y-4">
                    <li class="flex items-center gap-4 p-4 bg-cream rounded-xl">
                        <i class="fas fa-check text-secondary text-xl"></i>
                        <span class="text-gray-700">5-course gourmet dinner</span>
                    </li>
                    <li class="flex items-center gap-4 p-4 bg-cream rounded-xl">
                        <i class="fas fa-check text-secondary text-xl"></i>
                        <span class="text-gray-700">Sommelier wine explanations</span>
                    </li>
                    <li class="flex items-center gap-4 p-4 bg-cream rounded-xl">
                        <i class="fas fa-check text-secondary text-xl"></i>
                        <span class="text-gray-700">Chef's menu presentation</span>
                    </li>
                    <li class="flex items-center gap-4 p-4 bg-cream rounded-xl">
                        <i class="fas fa-check text-secondary text-xl"></i>
                        <span class="text-gray-700">Candlelit ambiance</span>
                    </li>
                </ul>
            </div>
            
            <!-- Add-Ons -->
            <div data-aos="fade-left">
                <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block">Enhance Your Evening</span>
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary mb-8">
                    Add-On Services
                </h2>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-4 p-6 bg-cream rounded-xl">
                        <div class="w-14 h-14 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-camera text-white text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary text-lg mb-2">Professional Photography</h4>
                            <p class="text-gray-600">Capture your special evening with professional photos.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4 p-6 bg-cream rounded-xl">
                        <div class="w-14 h-14 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-heart text-white text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary text-lg mb-2">Special Decorations</h4>
                            <p class="text-gray-600">Romantic or celebratory setup with flowers and personalized touches.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4 p-6 bg-cream rounded-xl">
                        <div class="w-14 h-14 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-wine-bottle text-white text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary text-lg mb-2">Personalized Wine Bottles</h4>
                            <p class="text-gray-600">Custom labels for special occasions and celebrations.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="relative py-32 overflow-hidden">
    <div class="absolute inset-0">
        <img src="/IMG_4204.jpg" alt="Reserve Wine Dinner" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-primary/85"></div>
    </div>
    
    <div class="container mx-auto px-4 lg:px-6 relative">
        <div class="max-w-3xl mx-auto text-center text-white">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Reserve Your Evening</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold mb-6" data-aos="fade-up" data-aos-delay="100">
                Ready for an Unforgettable Experience?
            </h2>
            <p class="text-xl text-white/80 mb-10" data-aos="fade-up" data-aos-delay="200">
                Book your intimate wine dinner at Elegant Kaya and indulge in an evening of exceptional wines, 
                gourmet cuisine, and unforgettable memories.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="300">
                <?php if (!empty($dinners)): ?>
                <a href="#dinners" class="bg-secondary hover:bg-white text-white hover:text-primary px-10 py-4 font-semibold transition-all inline-flex items-center justify-center gap-2">
                    View Dinners
                    <i class="fas fa-arrow-right"></i>
                </a>
                <?php else: ?>
                <a href="/contact" class="bg-secondary hover:bg-white text-white hover:text-primary px-10 py-4 font-semibold transition-all inline-flex items-center justify-center gap-2">
                    Contact Us
                    <i class="fas fa-arrow-right"></i>
                </a>
                <?php endif; ?>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', get_setting('whatsapp_number', '16493479242')); ?>" target="_blank" class="border-2 border-white/50 hover:border-white hover:bg-white/10 text-white px-10 py-4 font-semibold transition-all inline-flex items-center justify-center gap-2">
                    <i class="fab fa-whatsapp"></i>
                    WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
