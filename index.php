<?php
require_once 'config.php';
require_once 'functions.php';

track_page_view('/', 'Home - Luxury Villa in Diani Beach, Kenya');

$page_meta = get_page_meta(
    'Elegant Kaya - Luxury Villa & Wine Experiences in Diani Beach, Kenya',
    'Experience coastal luxury at Elegant Kaya. Private 3-bedroom villa, curated wine experiences in Diani Beach, Kenya. Book your unforgettable stay.',
    'Diani villa, Diani Beach accommodation, Kenya luxury villa, Diani holiday home, beach villa Kenya'
);

$testimonials = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY is_featured DESC, created_at DESC LIMIT 6");
        $testimonials = $stmt->fetchAll();
    } catch (Exception $e) {}
}
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section - Cinematic Full Screen -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background Video/Image Slideshow -->
    <div class="absolute inset-0">
        <div id="hero-slide-1" class="absolute inset-0 bg-cover bg-center transition-opacity duration-[2000ms] ease-in-out" style="background-image: url('/IMG_4243.jpg');" data-bg-preload></div>
        <div id="hero-slide-2" class="absolute inset-0 bg-cover bg-center transition-opacity duration-[2000ms] ease-in-out opacity-0" style="background-image: url('/IMG_4306.jpg');"></div>
        <div id="hero-slide-3" class="absolute inset-0 bg-cover bg-center transition-opacity duration-[2000ms] ease-in-out opacity-0" style="background-image: url('/IMG_4006.jpg');"></div>
        
        <!-- Cinematic Overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/70"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/50 via-transparent to-black/30"></div>
    </div>
    
    <!-- Decorative Elements -->
    <div class="absolute top-1/4 right-16 w-32 h-32 border border-secondary/20 rounded-full animate-pulse-slow hidden xl:block"></div>
    <div class="absolute bottom-1/3 left-16 w-20 h-20 border border-secondary/30 rounded-full animate-float hidden xl:block"></div>
    
    <!-- Hero Content -->
    <div class="relative z-10 container mx-auto px-4 lg:px-8 pt-20">
        <div class="max-w-5xl mx-auto text-center">
            <!-- Tagline -->
            <div class="flex items-center justify-center gap-4 mb-8" data-aos="fade-up">
                <span class="w-16 h-px bg-secondary"></span>
                <span class="text-secondary uppercase tracking-[0.4em] text-xs font-semibold">Diani Beach, Kenya</span>
                <span class="w-16 h-px bg-secondary"></span>
            </div>
            
            <!-- Main Heading -->
            <h1 class="text-5xl sm:text-6xl lg:text-7xl xl:text-8xl font-serif font-bold text-white mb-8 leading-[1.05]" data-aos="fade-up" data-aos-delay="100">
                Where Luxury<br>
                <span class="text-gold-gradient">Meets the Ocean</span>
            </h1>
            
            <!-- Subheading -->
            <p class="text-xl lg:text-2xl text-white/80 mb-12 max-w-3xl mx-auto leading-relaxed font-light" data-aos="fade-up" data-aos-delay="200">
                An exclusive coastal retreat offering unparalleled elegance and the serenity of Kenya's most beautiful beach
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-5 justify-center mb-20" data-aos="fade-up" data-aos-delay="300">
                <a href="#villa-packages" class="btn-luxury bg-secondary hover:bg-white text-white hover:text-primary px-12 py-5 text-lg font-semibold inline-flex items-center justify-center gap-3 group">
                    <span>View Our Packages</span>
                    <i class="fas fa-arrow-down group-hover:translate-y-1 transition-transform"></i>
                </a>
                <a href="/about" class="border-2 border-white/40 hover:border-white hover:bg-white/10 text-white px-12 py-5 text-lg font-medium transition-all duration-300 inline-flex items-center justify-center gap-3 backdrop-blur-sm">
                    <i class="fas fa-play-circle"></i>
                    <span>Our Story</span>
                </a>
            </div>
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 lg:gap-16 max-w-4xl mx-auto" data-aos="fade-up" data-aos-delay="400">
                <div class="text-center">
                    <div class="text-5xl lg:text-6xl font-serif font-bold text-secondary mb-2">3</div>
                    <div class="text-white/60 text-sm uppercase tracking-wider">Bedrooms</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl lg:text-6xl font-serif font-bold text-secondary mb-2">6</div>
                    <div class="text-white/60 text-sm uppercase tracking-wider">Guests Max</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl lg:text-6xl font-serif font-bold text-secondary mb-2">5★</div>
                    <div class="text-white/60 text-sm uppercase tracking-wider">Rating</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl lg:text-6xl font-serif font-bold text-secondary mb-2">6</div>
                    <div class="text-white/60 text-sm uppercase tracking-wider">Min to Beach</div><br>
                </div><br>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 text-white/50 animate-bounce">
        <div class="flex flex-col items-center gap-2">
            <span class="text-xs uppercase tracking-[0.2em]">Scroll</span>
            <i class="fas fa-chevron-down"></i>
        </div>
    </div>
    
    <!-- Slide Indicators -->
    <div class="absolute bottom-10 right-10 flex gap-3 z-20">
        <button class="hero-dot w-3 h-3 rounded-full bg-secondary transition-all" data-slide="0"></button>
        <button class="hero-dot w-3 h-3 rounded-full bg-white/40 hover:bg-white/60 transition-all" data-slide="1"></button>
        <button class="hero-dot w-3 h-3 rounded-full bg-white/40 hover:bg-white/60 transition-all" data-slide="2"></button>
    </div>
</section>

<!-- Welcome Section -->
<section class="py-16 lg:py-20 bg-cream relative overflow-hidden">
    <div class="absolute inset-0 opacity-30" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23c9a227\' fill-opacity=\'0.08\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="container mx-auto px-4 lg:px-8 relative">
        <div class="max-w-4xl mx-auto text-center">
            <div class="divider-gold mb-6" data-aos="fade-up">
                <i class="fas fa-gem text-secondary"></i>
            </div>
            
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-serif font-bold text-primary mb-4" data-aos="fade-up" data-aos-delay="100">
                Welcome to Elegant Kaya
            </h2>
            
            <p class="text-lg lg:text-xl text-gray-600 leading-relaxed mb-4" data-aos="fade-up" data-aos-delay="200">
                <em class="text-secondary font-serif">"Kaya"</em> — a Swahili word meaning home. 
                Here, luxury is not just seen but deeply felt.
            </p>
            
            <p class="text-base text-gray-500 leading-relaxed mb-8" data-aos="fade-up" data-aos-delay="250">
                Stay. Taste. Travel. Discover the world through wine from the comfort of Diani's most intimate villa.
            </p>
            
            <!-- Features -->
            <div class="flex flex-wrap justify-center gap-3 lg:gap-4" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-center gap-2 text-gray-600 bg-white px-4 py-2 rounded-full shadow-sm">
                    <div class="w-8 h-8 bg-secondary/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-wine-glass text-secondary text-sm"></i>
                    </div>
                    <span class="text-sm font-medium">Wine Culture</span>
                </div>
                <div class="flex items-center gap-2 text-gray-600 bg-white px-4 py-2 rounded-full shadow-sm">
                    <div class="w-8 h-8 bg-secondary/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-umbrella-beach text-secondary text-sm"></i>
                    </div>
                    <span class="text-sm font-medium">Coastal Living</span>
                </div>
                <div class="flex items-center gap-2 text-gray-600 bg-white px-4 py-2 rounded-full shadow-sm">
                    <div class="w-8 h-8 bg-secondary/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-heart text-secondary text-sm"></i>
                    </div>
                    <span class="text-sm font-medium">Slow Luxury</span>
                </div>
                <div class="flex items-center gap-2 text-gray-600 bg-white px-4 py-2 rounded-full shadow-sm">
                    <div class="w-8 h-8 bg-secondary/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-secondary text-sm"></i>
                    </div>
                    <span class="text-sm font-medium">Family-Run</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Villa Packages Section - Stunning Alternating Layout -->
<section id="villa-packages" class="relative overflow-hidden">
    <!-- Section Header -->
    <div class="bg-white py-12 lg:py-16">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center gap-4 mb-4" data-aos="fade-up">
                    <span class="w-12 h-px bg-secondary"></span>
                    <span class="text-secondary uppercase tracking-[0.4em] text-xs font-semibold">Exclusive Packages</span>
                    <span class="w-12 h-px bg-secondary"></span>
                </div>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-serif font-bold text-primary mb-4" data-aos="fade-up" data-aos-delay="100">
                    The Villa Experience
                </h2>
                <p class="text-lg lg:text-xl text-gray-500 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
                    Three distinct seasons, one unforgettable destination
                </p>
            </div>
        </div>
    </div>
    
    <!-- Package 1: High Season - Image Left, Content Right -->
    <div class="relative" data-aos="fade-up">
        <div class="grid lg:grid-cols-2 min-h-[420px] lg:min-h-[480px]">
            <!-- Image Side -->
            <div class="relative h-[35vh] lg:h-auto overflow-hidden group">
                <img src="/IMG_4261.jpg" alt="Elegant Kaya Villa - High Season" class="absolute inset-0 w-full h-full object-cover transition-transform duration-[2s] group-hover:scale-105" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent lg:bg-gradient-to-r lg:from-transparent lg:via-transparent lg:to-black/30"></div>
                
                <!-- Floating Badge -->
                <div class="absolute top-8 left-8 z-10">
                    <div class="bg-secondary/95 backdrop-blur-md text-white px-6 py-3 rounded-full shadow-2xl flex items-center gap-3 transform hover:scale-105 transition-transform">
                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-star text-sm"></i>
                        </div>
                        <span class="font-semibold tracking-wide">Most Popular</span>
                    </div>
                </div>
                
                <!-- Image Overlay Content (Mobile) -->
                <div class="absolute bottom-0 left-0 right-0 p-8 lg:hidden">
                    <span class="text-secondary text-sm font-semibold tracking-wider">JULY - OCTOBER, DEC - MARCH</span>
                    <h3 class="text-4xl font-serif font-bold text-white mt-2">High Season</h3>
                </div>
            </div>
            
            <!-- Content Side -->
            <div class="relative bg-primary flex items-center">
                <!-- Decorative Elements -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-secondary/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                
                <div class="relative w-full p-6 sm:p-8 lg:p-10 xl:p-12">
                    <div class="max-w-xl">
                        <!-- Season Label -->
                        <div class="hidden lg:flex items-center gap-3 mb-3">
                            <div class="w-8 h-px bg-secondary"></div>
                            <span class="text-secondary uppercase tracking-[0.2em] text-xs font-semibold">July - October, Dec - March</span>
                        </div>
                        
                        <!-- Title -->
                        <h3 class="hidden lg:block text-3xl xl:text-4xl font-serif font-bold text-white mb-3 leading-tight">
                            High Season
                        </h3>
                        
                        <!-- Description -->
                        <p class="text-white/70 text-base lg:text-lg leading-relaxed mb-5">
                            Experience the best of Diani during peak travel season. Perfect weather, pristine beaches, and our premium hospitality await you.
                        </p>
                        
                        <!-- Price Block -->
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 lg:p-5 mb-5">
                            <div class="flex items-baseline gap-2">
                                <span class="text-xs text-white/50 uppercase">From</span>
                                <span class="text-4xl lg:text-5xl font-serif font-bold text-secondary">$350</span>
                                <span class="text-white/50 text-sm">/ night</span>
                            </div>
                        </div>
                        
                        <!-- Features Grid -->
                        <div class="grid grid-cols-2 gap-x-4 gap-y-2 mb-5">
                            <div class="flex items-center gap-3 text-white/90">
                                <div class="w-8 h-8 bg-secondary/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-bed text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">3 Bedrooms</span>
                            </div>
                            <div class="flex items-center gap-3 text-white/90">
                                <div class="w-8 h-8 bg-secondary/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-users text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">Up to 6 Guests</span>
                            </div>
                            <div class="flex items-center gap-3 text-white/90">
                                <div class="w-8 h-8 bg-secondary/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-swimming-pool text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">Private Pool</span>
                            </div>
                            <div class="flex items-center gap-3 text-white/90">
                                <div class="w-8 h-8 bg-secondary/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-shield-alt text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">24/7 Security</span>
                            </div>
                        </div>
                        
                        <!-- CTA Button -->
                        <a href="/checkout?package=high-season" class="group inline-flex items-center gap-3 bg-secondary hover:bg-white text-white hover:text-primary px-6 py-3 text-sm font-semibold transition-all duration-300 rounded-full">
                            <span>Book High Season</span>
                            <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Package 2: Peak Season - Content Left, Image Right -->
    <div class="relative" data-aos="fade-up">
        <div class="grid lg:grid-cols-2 min-h-[420px] lg:min-h-[480px]">
            <!-- Content Side -->
            <div class="relative bg-gradient-to-br from-[#f8f6f3] to-[#f0ebe4] flex items-center order-2 lg:order-1">
                <div class="relative w-full p-6 sm:p-8 lg:p-10 xl:p-12">
                    <div class="max-w-xl lg:ml-auto">
                        <!-- Season Label -->
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-8 h-px bg-secondary"></div>
                            <span class="text-secondary uppercase tracking-[0.2em] text-xs font-semibold">December 20 - January 5</span>
                        </div>
                        
                        <!-- Title -->
                        <h3 class="text-3xl xl:text-4xl font-serif font-bold text-primary mb-3 leading-tight">
                            Peak Season
                        </h3>
                        
                        <!-- Description -->
                        <p class="text-gray-600 text-base lg:text-lg leading-relaxed mb-5">
                            Celebrate the holidays in ultimate luxury. Our most exclusive package includes everything you need for an unforgettable festive escape.
                        </p>
                        
                        <!-- Price Block -->
                        <div class="bg-white rounded-xl p-4 lg:p-5 mb-5 shadow-lg border border-gray-100">
                            <div class="flex items-baseline gap-2">
                                <span class="text-xs text-gray-400 uppercase">From</span>
                                <span class="text-4xl lg:text-5xl font-serif font-bold text-primary">$500</span>
                                <span class="text-gray-400 text-sm">/ night</span>
                            </div>
                        </div>
                        
                        <!-- Features Grid -->
                        <div class="grid grid-cols-2 gap-x-4 gap-y-2 mb-5">
                            <div class="flex items-center gap-3 text-gray-700">
                                <div class="w-8 h-8 bg-secondary/10 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-bed text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">3 Bedrooms</span>
                            </div>
                            <div class="flex items-center gap-3 text-gray-700">
                                <div class="w-8 h-8 bg-secondary/10 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-users text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">Up to 6 Guests</span>
                            </div>
                            <div class="flex items-center gap-3 text-gray-700">
                                <div class="w-8 h-8 bg-secondary/10 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-swimming-pool text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">Private Pool</span>
                            </div>
                            <div class="flex items-center gap-3 text-gray-700">
                                <div class="w-8 h-8 bg-secondary/10 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-shield-alt text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">24/7 Security</span>
                            </div>
                        </div>
                        
                        <!-- CTA Button -->
                        <a href="/checkout?package=peak-season" class="group inline-flex items-center gap-3 bg-primary hover:bg-secondary text-white px-6 py-3 text-sm font-semibold transition-all duration-300 rounded-full">
                            <span>Book Peak Season</span>
                            <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Image Side -->
            <div class="relative h-[35vh] lg:h-auto overflow-hidden group order-1 lg:order-2">
                <img src="/IMG_4265.jpg" alt="Elegant Kaya Villa - Peak Season" class="absolute inset-0 w-full h-full object-cover transition-transform duration-[2s] group-hover:scale-105" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent lg:bg-gradient-to-l lg:from-transparent lg:via-transparent lg:to-black/20"></div>
                
                <!-- Floating Badge -->
                <div class="absolute top-8 right-8 z-10">
                    <div class="bg-white/95 backdrop-blur-md text-primary px-6 py-3 rounded-full shadow-2xl flex items-center gap-3 transform hover:scale-105 transition-transform">
                        <div class="w-8 h-8 bg-secondary/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-crown text-secondary text-sm"></i>
                        </div>
                        <span class="font-semibold tracking-wide">Ultimate Luxury</span>
                    </div>
                </div>
                
                <!-- Image Overlay Content (Mobile) -->
                <div class="absolute bottom-0 left-0 right-0 p-8 lg:hidden">
                    <span class="text-secondary text-sm font-semibold tracking-wider">DEC 20 - JAN 5</span>
                    <h3 class="text-4xl font-serif font-bold text-white mt-2">Peak Season</h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Package 3: Low Season - Image Left, Content Right -->
    <div class="relative" data-aos="fade-up">
        <div class="grid lg:grid-cols-2 min-h-[420px] lg:min-h-[480px]">
            <!-- Image Side -->
            <div class="relative h-[35vh] lg:h-auto overflow-hidden group">
                <img src="/IMG_4204.jpg" alt="Elegant Kaya Villa - Low Season" class="absolute inset-0 w-full h-full object-cover transition-transform duration-[2s] group-hover:scale-105" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent lg:bg-gradient-to-r lg:from-transparent lg:via-transparent lg:to-black/30"></div>
                
                <!-- Floating Badge -->
                <div class="absolute top-8 left-8 z-10">
                    <div class="bg-white/95 backdrop-blur-md text-primary px-6 py-3 rounded-full shadow-2xl flex items-center gap-3 transform hover:scale-105 transition-transform">
                        <div class="w-8 h-8 bg-green-500/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-tag text-green-600 text-sm"></i>
                        </div>
                        <span class="font-semibold tracking-wide">Best Value</span>
                    </div>
                </div>
                
                <!-- Image Overlay Content (Mobile) -->
                <div class="absolute bottom-0 left-0 right-0 p-8 lg:hidden">
                    <span class="text-secondary text-sm font-semibold tracking-wider">APRIL - JUNE, NOVEMBER</span>
                    <h3 class="text-4xl font-serif font-bold text-white mt-2">Low Season</h3>
                </div>
            </div>
            
            <!-- Content Side -->
            <div class="relative bg-accent flex items-center overflow-hidden">
                <div class="relative w-full p-6 sm:p-8 lg:p-10 xl:p-12">
                    <div class="max-w-xl">
                        <!-- Season Label -->
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-8 h-px bg-secondary"></div>
                            <span class="text-secondary uppercase tracking-[0.2em] text-xs font-semibold">April - June, November</span>
                        </div>
                        
                        <!-- Title -->
                        <h3 class="hidden lg:block text-3xl xl:text-4xl font-serif font-bold text-white mb-3 leading-tight">
                            Low Season
                        </h3>
                        
                        <!-- Description -->
                        <p class="text-white/70 text-base lg:text-lg leading-relaxed mb-5">
                            Discover the serene beauty of Diani at our most accessible rates. Fewer crowds, peaceful beaches, and the same exceptional experience.
                        </p>
                        
                        <!-- Price Block -->
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 lg:p-5 mb-5 border border-white/10">
                            <div class="flex items-baseline gap-2">
                                <span class="text-xs text-white/50 uppercase">From</span>
                                <span class="text-4xl lg:text-5xl font-serif font-bold text-secondary">$250</span>
                                <span class="text-white/50 text-sm">/ night</span>
                            </div>
                        </div>
                        
                        <!-- Features Grid -->
                        <div class="grid grid-cols-2 gap-x-4 gap-y-2 mb-5">
                            <div class="flex items-center gap-3 text-white/90">
                                <div class="w-8 h-8 bg-secondary/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-bed text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">3 Bedrooms</span>
                            </div>
                            <div class="flex items-center gap-3 text-white/90">
                                <div class="w-8 h-8 bg-secondary/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-users text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">Up to 6 Guests</span>
                            </div>
                            <div class="flex items-center gap-3 text-white/90">
                                <div class="w-8 h-8 bg-secondary/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-swimming-pool text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">Private Pool</span>
                            </div>
                            <div class="flex items-center gap-3 text-white/90">
                                <div class="w-8 h-8 bg-secondary/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-shield-alt text-secondary text-xs"></i>
                                </div>
                                <span class="text-sm">24/7 Security</span>
                            </div>
                        </div>
                        
                        <!-- CTA Button -->
                        <a href="/checkout?package=low-season" class="group inline-flex items-center gap-3 bg-secondary hover:bg-white text-white hover:text-primary px-6 py-3 text-sm font-semibold transition-all duration-300 rounded-full">
                            <span>Book Low Season</span>
                            <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- All Packages Include -->
    <div class="bg-white py-16 lg:py-24 my-12 lg:my-16">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-8" data-aos="fade-up">
                    <span class="text-secondary uppercase tracking-[0.2em] text-xs font-semibold">Included in Every Stay</span>
                    <h4 class="text-2xl lg:text-3xl font-serif font-bold text-primary mt-2">All Packages Include</h4>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="group text-center p-4 rounded-xl bg-cream hover:bg-primary transition-all duration-300">
                        <div class="w-10 h-10 bg-secondary/10 group-hover:bg-secondary rounded-xl flex items-center justify-center mx-auto mb-2 transition-all">
                            <i class="fas fa-wifi text-secondary group-hover:text-white text-sm transition-colors"></i>
                        </div>
                        <span class="text-gray-700 group-hover:text-white text-sm font-medium transition-colors">Free WiFi</span>
                    </div>
                    <div class="group text-center p-4 rounded-xl bg-cream hover:bg-primary transition-all duration-300">
                        <div class="w-10 h-10 bg-secondary/10 group-hover:bg-secondary rounded-xl flex items-center justify-center mx-auto mb-2 transition-all">
                            <i class="fas fa-utensils text-secondary group-hover:text-white text-sm transition-colors"></i>
                        </div>
                        <span class="text-gray-700 group-hover:text-white text-sm font-medium transition-colors">Full Kitchen</span>
                    </div>
                    <div class="group text-center p-4 rounded-xl bg-cream hover:bg-primary transition-all duration-300">
                        <div class="w-10 h-10 bg-secondary/10 group-hover:bg-secondary rounded-xl flex items-center justify-center mx-auto mb-2 transition-all">
                            <i class="fas fa-car text-secondary group-hover:text-white text-sm transition-colors"></i>
                        </div>
                        <span class="text-gray-700 group-hover:text-white text-sm font-medium transition-colors">Free Parking</span>
                    </div>
                    <div class="group text-center p-4 rounded-xl bg-cream hover:bg-primary transition-all duration-300">
                        <div class="w-10 h-10 bg-secondary/10 group-hover:bg-secondary rounded-xl flex items-center justify-center mx-auto mb-2 transition-all">
                            <i class="fas fa-shield-alt text-secondary group-hover:text-white text-sm transition-colors"></i>
                        </div>
                        <span class="text-gray-700 group-hover:text-white text-sm font-medium transition-colors">24/7 Security</span>
                    </div>
                    <div class="group text-center p-4 rounded-xl bg-cream hover:bg-primary transition-all duration-300 col-span-2 md:col-span-1">
                        <div class="w-10 h-10 bg-secondary/10 group-hover:bg-secondary rounded-xl flex items-center justify-center mx-auto mb-2 transition-all">
                            <i class="fas fa-broom text-secondary group-hover:text-white text-sm transition-colors"></i>
                        </div>
                        <span class="text-gray-700 group-hover:text-white text-sm font-medium transition-colors">Daily Cleaning</span>
                    </div>
                </div>
                
                <div class="text-center mt-10" data-aos="fade-up" data-aos-delay="200">
                    <a href="/villa" class="inline-flex items-center gap-3 border-2 border-secondary text-secondary hover:bg-secondary hover:text-white px-8 py-4 font-semibold text-lg rounded-xl transition-all duration-300 group shadow-sm hover:shadow-lg">
                        <span>View Complete Villa Details</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-16 lg:py-20 bg-primary relative overflow-hidden">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-10">
            <span class="text-secondary uppercase tracking-[0.2em] text-xs font-semibold" data-aos="fade-up">Visual Journey</span>
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-white mt-2" data-aos="fade-up" data-aos-delay="100">
                A Glimpse Inside
            </h2>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">
            <div class="col-span-2 row-span-2 relative overflow-hidden rounded-2xl img-reveal" data-aos="zoom-in">
                <img src="/IMG_4050.jpg" alt="Villa Interior" class="w-full h-full min-h-[400px] object-cover" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-black/0 hover:bg-black/30 transition-colors flex items-center justify-center cursor-pointer group">
                    <i class="fas fa-expand text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity"></i>
                </div>
            </div>
            
            <div class="relative overflow-hidden rounded-2xl img-reveal" data-aos="zoom-in" data-aos-delay="50">
                <img src="/IMG_4005.jpg" alt="Pool Area" class="w-full h-48 object-cover" loading="lazy" decoding="async">
            </div>
            
            <div class="relative overflow-hidden rounded-2xl img-reveal" data-aos="zoom-in" data-aos-delay="100">
                <img src="/IMG_4030.jpg" alt="Living Space" class="w-full h-48 object-cover" loading="lazy" decoding="async">
            </div>
            
            <div class="relative overflow-hidden rounded-2xl img-reveal" data-aos="zoom-in" data-aos-delay="150">
                <img src="/IMG_4081.jpg" alt="Bedroom" class="w-full h-48 object-cover" loading="lazy" decoding="async">
            </div>
            
            <div class="relative overflow-hidden rounded-2xl img-reveal" data-aos="zoom-in" data-aos-delay="200">
                <img src="/IMG_4022.jpg" alt="Garden" class="w-full h-48 object-cover" loading="lazy" decoding="async">
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-16 lg:py-20 bg-cream relative">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-10">
            <span class="text-secondary uppercase tracking-[0.2em] text-xs font-semibold" data-aos="fade-up">Guest Stories</span>
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary mt-2" data-aos="fade-up" data-aos-delay="100">
                What Our Guests Say
            </h2>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            $display_testimonials = !empty($testimonials) ? $testimonials : [
                ['author_name' => 'Kevin T', 'author_title' => 'Traveller', 'content' => 'Stayed here for a short weekend trip and it was just what we needed. The rooms were comfortable, the place was easy to get around, and the staff were friendly.', 'rating' => 5],
                ['author_name' => 'Aisha K', 'author_title' => 'Guest', 'content' => 'We stayed here for three nights and honestly had a really good time. The place looks even better in person, very comfortable and well kept.', 'rating' => 5],
                ['author_name' => 'James M.', 'author_title' => 'Guest', 'content' => 'Booked a room while in Diani and ended up extending our stay. Everything worked as it should, the space was quiet, and the service was reliable.', 'rating' => 5],
            ];
            foreach (array_slice($display_testimonials, 0, 3) as $index => $testimonial): ?>
            <div class="bg-white rounded-3xl p-8 shadow-lg relative card-premium" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="absolute -top-5 left-8 w-12 h-12 bg-secondary rounded-full flex items-center justify-center shadow-lg">
                    <i class="fas fa-quote-left text-white"></i>
                </div>
                
                <div class="flex gap-1 text-secondary mb-6 pt-4">
                    <?php for ($i = 0; $i < ($testimonial['rating'] ?? 5); $i++): ?>
                    <i class="fas fa-star"></i>
                    <?php endfor; ?>
                </div>
                
                <p class="text-gray-600 leading-relaxed mb-8 text-lg italic">
                    "<?php echo e($testimonial['content']); ?>"
                </p>
                
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-primary rounded-full flex items-center justify-center text-white text-xl font-bold">
                        <?php echo strtoupper(substr($testimonial['author_name'], 0, 1)); ?>
                    </div>
                    <div>
                        <h4 class="font-bold text-primary text-lg"><?php echo e($testimonial['author_name']); ?></h4>
                        <p class="text-gray-500"><?php echo e($testimonial['author_title']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="relative py-16 lg:py-20 overflow-hidden">
    <div class="absolute inset-0">
        <img src="/IMG_4306.jpg" alt="Book Your Stay" class="w-full h-full object-cover" loading="lazy" decoding="async">
        <div class="absolute inset-0 bg-primary/90"></div>
    </div>
    
    <div class="container mx-auto px-4 lg:px-8 relative">
        <div class="max-w-3xl mx-auto text-center text-white">
            <h2 class="text-3xl md:text-4xl font-serif font-bold mb-4" data-aos="fade-up">
                Begin Your Journey
            </h2>
            
            <p class="text-lg text-white/80 mb-8" data-aos="fade-up" data-aos-delay="100">
                Reserve your private sanctuary at Elegant Kaya and experience the 
                perfect blend of coastal luxury and warm hospitality
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="200">
                <a href="#villa-packages" class="bg-secondary hover:bg-white text-white hover:text-primary px-8 py-3 font-semibold inline-flex items-center justify-center gap-2 transition-all">
                    <i class="fas fa-calendar-check"></i>
                    Reserve Now
                </a>
                <a href="/contact" class="border-2 border-white/50 hover:border-white hover:bg-white/10 text-white px-8 py-3 font-semibold transition-all inline-flex items-center justify-center gap-2">
                    <i class="fas fa-envelope"></i>
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Hero Slideshow Script -->
<script>
// Preload hero images immediately for faster loading
(function() {
    const heroImages = ['/IMG_4243.jpg', '/IMG_4306.jpg', '/IMG_4267.jpg'];
    heroImages.forEach(src => {
        const link = document.createElement('link');
        link.rel = 'preload';
        link.as = 'image';
        link.href = src;
        document.head.appendChild(link);
        
        // Also preload as Image object
        const img = new Image();
        img.src = src;
    });
})();

// Hero slideshow - defer until page is interactive
document.addEventListener('DOMContentLoaded', function() {
    const slides = [
        document.getElementById('hero-slide-1'),
        document.getElementById('hero-slide-2'),
        document.getElementById('hero-slide-3')
    ];
    const dots = document.querySelectorAll('.hero-dot');
    let currentSlide = 0;
    let interval;
    
    if (!slides[0] || slides.length === 0) return;
    
    function showSlide(index) {
        slides.forEach((slide, i) => {
            if (slide) slide.style.opacity = i === index ? '1' : '0';
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('bg-secondary', i === index);
            dot.classList.toggle('bg-white/40', i !== index);
        });
        currentSlide = index;
    }
    
    function nextSlide() {
        showSlide((currentSlide + 1) % slides.length);
    }
    
    function startSlideshow() {
        interval = setInterval(nextSlide, 6000);
    }
    
    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            clearInterval(interval);
            showSlide(i);
            startSlideshow();
        });
    });
    
    // Start slideshow after a short delay to ensure first image is loaded
    setTimeout(startSlideshow, 1000);
});
</script>

<?php echo generate_schema('organization', []); ?>
<?php echo generate_schema('local_business', ['image' => SITE_URL . '/IMG_4243.jpg']); ?>

<?php include 'includes/footer.php'; ?>
