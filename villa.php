<?php
require_once 'config.php';
require_once 'functions.php';

track_page_view('/villa', 'The Villa - Elegant Kaya');

$page_meta = get_page_meta(
    'The Villa - Elegant Kaya | Luxury 3-Bedroom Villa in Diani Beach',
    'Book our exclusive 3-bedroom villa in Diani Beach, Kenya. Features private pool, gourmet kitchen, beach access, and personalized service. From $250/night.',
    'Diani villa rental, luxury villa Kenya, Diani Beach accommodation, private villa Diani, beach house Kenya, holiday villa Diani'
);
?>
<?php include 'includes/header.php'; ?>

<!-- Page Hero -->
<section class="relative h-[70vh] min-h-[600px] flex items-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="/IMG_4243.jpg" alt="Elegant Kaya Villa" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-primary/90 via-primary/70 to-transparent"></div>
    </div>
    
    <div class="container mx-auto px-4 lg:px-6 relative z-10">
        <div class="max-w-3xl">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Luxury Coastal Retreat</span>
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-white mb-6" data-aos="fade-up" data-aos-delay="100">
                Elegant Kaya Villa
            </h1>
            <p class="text-xl text-white/80 leading-relaxed mb-8" data-aos="fade-up" data-aos-delay="200">
                Where coastal elegance meets timeless luxury. Your private paradise awaits in the heart of Diani Beach.
            </p>
            <div class="flex flex-wrap gap-4" data-aos="fade-up" data-aos-delay="300">
                <a href="#booking" class="bg-secondary hover:bg-white text-white hover:text-primary px-8 py-4 font-semibold transition-all inline-flex items-center gap-2">
                    Reserve Your Stay
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="#gallery" class="border-2 border-white/50 hover:border-white hover:bg-white/10 text-white px-8 py-4 font-semibold transition-all inline-flex items-center gap-2">
                    <i class="fas fa-images"></i>
                    View Gallery
                </a>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="absolute bottom-0 left-0 right-0 bg-white/95 backdrop-blur-sm">
        <div class="container mx-auto px-4 lg:px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 py-6 gap-6">
                <div class="text-center">
                    <div class="text-3xl font-serif font-bold text-primary">3</div>
                    <div class="text-gray-500 text-sm">Luxury Bedrooms</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-serif font-bold text-primary">6</div>
                    <div class="text-gray-500 text-sm">Guests Maximum</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-serif font-bold text-primary">∞</div>
                    <div class="text-gray-500 text-sm">Ocean Views</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-serif font-bold text-primary">5★</div>
                    <div class="text-gray-500 text-sm">Guest Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Villa Overview -->
<section class="section-luxury bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Content -->
            <div data-aos="fade-right">
                <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block">Your Private Paradise</span>
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary mb-8">
                    An Unforgettable Escape
                </h2>
                
                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    Elegant Kaya is a meticulously designed sanctuary that seamlessly blends modern luxury with coastal charm. 
                    Every space has been thoughtfully curated to provide comfort, elegance, and an authentic Diani experience.
                </p>
                
                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    From the moment you arrive, you'll be enveloped in an atmosphere of refined relaxation. 
                    Our villa offers the perfect balance of privacy and personalized service, ensuring your stay is nothing short of exceptional.
                </p>
                
                <!-- Highlights -->
                <div class="grid grid-cols-2 gap-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-secondary/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-secondary"></i>
                        </div>
                        <span class="text-gray-700">Private Pool</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-secondary/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-secondary"></i>
                        </div>
                        <span class="text-gray-700">Gourmet Kitchen</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-secondary/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-secondary"></i>
                        </div>
                        <span class="text-gray-700">6-8 min walk to beach</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-secondary/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-secondary"></i>
                        </div>
                        <span class="text-gray-700">24/7 Security</span>
                    </div>
                </div>
            </div>
            
            <!-- Images -->
            <div class="relative" data-aos="fade-left">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="rounded-2xl overflow-hidden shadow-xl img-zoom">
                            <img src="/IMG_4050.jpg" alt="Living Room" class="w-full h-64 object-cover">
                        </div>
                        <div class="rounded-2xl overflow-hidden shadow-xl img-zoom">
                            <img src="/IMG_4081.jpg" alt="Bedroom" class="w-full h-48 object-cover">
                        </div>
                    </div>
                    <div class="space-y-4 pt-8">
                        <div class="rounded-2xl overflow-hidden shadow-xl img-zoom">
                            <img src="/IMG_4306.jpg" alt="Pool" class="w-full h-48 object-cover">
                        </div>
                        <div class="rounded-2xl overflow-hidden shadow-xl img-zoom">
                            <img src="/IMG_4050.jpg" alt="Garden" class="w-full h-64 object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Villa Features -->
<section class="section-luxury bg-cream">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Villa Features</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                Rooms & Amenities
            </h2>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Luxury Bedrooms -->
            <div class="bg-white rounded-2xl p-8 shadow-lg card-luxury" data-aos="fade-up">
                <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-bed text-secondary text-2xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-primary mb-4">Luxury Bedrooms</h3>
                <p class="text-gray-600 leading-relaxed">
                    Three spacious bedrooms with en-suite bathrooms, premium Egyptian cotton linens, 
                    and breathtaking ocean or garden views.
                </p>
            </div>
            
            <!-- Pool -->
            <div class="bg-white rounded-2xl p-8 shadow-lg card-luxury" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-swimming-pool text-secondary text-2xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-primary mb-4">Private Pool</h3>
                <p class="text-gray-600 leading-relaxed">
                    Stunning pool perfect for sunrise yoga sessions or sunset cocktails. 
                    Your private oasis for relaxation.
                </p>
            </div>
            
            <!-- Gourmet Kitchen -->
            <div class="bg-white rounded-2xl p-8 shadow-lg card-luxury" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-utensils text-secondary text-2xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-primary mb-4">Gourmet Kitchen</h3>
                <p class="text-gray-600 leading-relaxed">
                    Fully equipped modern kitchen with premium appliances, perfect for cooking 
                    or hosting private chef experiences.
                </p>
            </div>
            
            <!-- Beach Proximity -->
            <div class="bg-white rounded-2xl p-8 shadow-lg card-luxury" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-umbrella-beach text-secondary text-2xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-primary mb-4">Beach Proximity</h3>
                <p class="text-gray-600 leading-relaxed">
                    6 to 8 minutes walk to Diani's pristine white sand beaches, one of the 
                    most beautiful coastlines in the world.
                </p>
            </div>
            
            <!-- Tropical Gardens -->
            <div class="bg-white rounded-2xl p-8 shadow-lg card-luxury" data-aos="fade-up" data-aos-delay="400">
                <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-leaf text-secondary text-2xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-primary mb-4">Tropical Gardens</h3>
                <p class="text-gray-600 leading-relaxed">
                    Lush tropical gardens with indigenous plants, perfect for morning coffee 
                    or intimate wine dinners under the stars.
                </p>
            </div>
            
            <!-- Security & Privacy -->
            <div class="bg-white rounded-2xl p-8 shadow-lg card-luxury" data-aos="fade-up" data-aos-delay="500">
                <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-shield-alt text-secondary text-2xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-primary mb-4">Security & Privacy</h3>
                <p class="text-gray-600 leading-relaxed">
                    24/7 professional security, gated compound, and complete privacy for 
                    your exclusive use and peace of mind.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section id="gallery" class="section-luxury bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Visual Tour</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                Gallery
            </h2>
        </div>
        
        <!-- Gallery Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php 
            $gallery_images = [
                ['src' => '/IMG_4243.jpg', 'alt' => 'Villa Overview', 'span' => 'col-span-2 row-span-2'],
                ['src' => '/IMG_4050.jpg', 'alt' => 'Living Room'],
                ['src' => '/IMG_4081.jpg', 'alt' => 'Bedroom'],
                ['src' => '/IMG_4306.jpg', 'alt' => 'Pool'],
                ['src' => '/IMG_4024.jpg', 'alt' => 'Bed Room'],
                ['src' => '/IMG_4261.jpg', 'alt' => 'Interior'],
                ['src' => '/IMG_4068.jpg', 'alt' => 'Dining'],
                ['src' => '/IMG_4005.jpg', 'alt' => 'Kitchen'],
                ['src' => '/IMG_4411.jpg', 'alt' => 'Outdoor'],
            ];
            foreach ($gallery_images as $index => $image): 
            $span = $image['span'] ?? '';
            $height = $span ? 'h-full min-h-[400px]' : 'h-48 md:h-56';
            ?>
            <div class="relative overflow-hidden rounded-xl img-zoom cursor-pointer <?php echo $span; ?>" data-aos="zoom-in" data-aos-delay="<?php echo $index * 50; ?>">
                <img src="<?php echo $image['src']; ?>" alt="<?php echo $image['alt']; ?>" class="w-full <?php echo $height; ?> object-cover" loading="lazy">
                <div class="absolute inset-0 bg-primary/0 hover:bg-primary/30 transition-colors flex items-center justify-center">
                    <i class="fas fa-expand text-white text-2xl opacity-0 hover:opacity-100 transition-opacity"></i>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Rates Section -->
<section id="packages" class="section-luxury bg-cream">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-semibold mb-4 block" data-aos="fade-up">Investment in Memories</span>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                Rates & Packages
            </h2>
            <p class="text-xl text-gray-600 mt-6 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
                Choose your perfect season and book your luxury escape
            </p>
        </div>
        
        <!-- Pricing Cards -->
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Low Season -->
            <div id="low-season" class="bg-white rounded-3xl overflow-hidden shadow-xl card-premium group" data-aos="fade-up">
                <div class="relative h-56 overflow-hidden">
                    <img src="/IMG_4265.jpg" alt="Serene Escape" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/90 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <span class="inline-block bg-white/20 backdrop-blur-sm text-white px-4 py-1 rounded-full text-sm mb-2">Serene Escape</span>
                        <p class="text-white/80 text-sm">April - June, November</p>
                    </div>
                </div>
                
                <div class="p-8">
                    <div class="text-center mb-6">
                        <div class="flex items-baseline justify-center gap-1">
                            <span class="text-2xl text-gray-400">$</span>
                            <span class="text-6xl font-serif font-bold text-primary">250</span>
                            <span class="text-gray-500">/night</span>
                        </div>
                    </div>
                    
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3 text-gray-600">
                            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-secondary text-xs"></i>
                            </div>
                            <span>Full villa (3 bedrooms)</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-secondary text-xs"></i>
                            </div>
                            <span>Up to 6 guests</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-secondary text-xs"></i>
                            </div>
                            <span>Private pool access</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-secondary text-xs"></i>
                            </div>
                            <span>Daily housekeeping</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-secondary text-xs"></i>
                            </div>
                            <span>6-8 min walk to beach</span>
                        </li>
                    </ul>
                    
                    <a href="/checkout?package=low-season" class="block w-full text-center py-4 border-2 border-primary text-primary hover:bg-primary hover:text-white font-semibold transition-all rounded-xl">
                        Book This Package
                    </a>
                </div>
            </div>
            
            <!-- High Season - Featured -->
            <div id="high-season" class="bg-primary rounded-3xl overflow-hidden shadow-2xl relative transform md:-translate-y-6 group" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute top-0 left-0 right-0 bg-secondary text-white text-center py-2 text-sm font-semibold tracking-wider z-10">
                    <i class="fas fa-star mr-2"></i>MOST POPULAR
                </div>
                
                <div class="relative h-56 overflow-hidden mt-8">
                    <img src="/IMG_4243.jpg" alt="Premium Experience" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-primary to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <span class="inline-block bg-secondary text-white px-4 py-1 rounded-full text-sm mb-2">Premium Experience</span>
                        <p class="text-white/80 text-sm">July - October, Dec - March</p>
                    </div>
                </div>
                
                <div class="p-8">
                    <div class="text-center mb-6">
                        <div class="flex items-baseline justify-center gap-1">
                            <span class="text-2xl text-white/50">$</span>
                            <span class="text-6xl font-serif font-bold text-white">350</span>
                            <span class="text-white/60">/night</span>
                        </div>
                    </div>
                    
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3 text-white/90">
                            <div class="w-6 h-6 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <span>Full villa (3 bedrooms)</span>
                        </li>
                        <li class="flex items-center gap-3 text-white/90">
                            <div class="w-6 h-6 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <span>Up to 6 guests</span>
                        </li>
                        <li class="flex items-center gap-3 text-white/90">
                            <div class="w-6 h-6 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <span>Private pool access</span>
                        </li>
                        <li class="flex items-center gap-3 text-white/90">
                            <div class="w-6 h-6 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <span>Daily housekeeping</span>
                        </li>
                        <li class="flex items-center gap-3 text-white/90">
                            <div class="w-6 h-6 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <span>Concierge service</span>
                        </li>
                    </ul>
                    
                    <a href="/checkout?package=high-season" class="block w-full text-center py-4 bg-secondary hover:bg-white text-white hover:text-primary font-semibold transition-all rounded-xl">
                        Book This Package
                    </a>
                </div>
            </div>
            
            <!-- Peak Season -->
            <div id="peak-season" class="bg-white rounded-3xl overflow-hidden shadow-xl card-premium group" data-aos="fade-up" data-aos-delay="200">
                <div class="relative h-56 overflow-hidden">
                    <img src="/IMG_4306.jpg" alt="Ultimate Luxury" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/90 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <span class="inline-block bg-white/20 backdrop-blur-sm text-white px-4 py-1 rounded-full text-sm mb-2">Ultimate Luxury</span>
                        <p class="text-white/80 text-sm">Dec 20 - Jan 5</p>
                    </div>
                </div>
                
                <div class="p-8">
                    <div class="text-center mb-6">
                        <div class="flex items-baseline justify-center gap-1">
                            <span class="text-2xl text-gray-400">$</span>
                            <span class="text-6xl font-serif font-bold text-primary">500</span>
                            <span class="text-gray-500">/night</span>
                        </div>
                    </div>
                    
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3 text-gray-600">
                            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-secondary text-xs"></i>
                            </div>
                            <span>Full villa (3 bedrooms)</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-secondary text-xs"></i>
                            </div>
                            <span>Premium wine selection</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-secondary text-xs"></i>
                            </div>
                            <span>Private pool access</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-secondary text-xs"></i>
                            </div>
                            <span>24/7 concierge service</span>
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <div class="w-6 h-6 bg-secondary/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-secondary text-xs"></i>
                            </div>
                            <span>Festive dining experience</span>
                        </li>
                    </ul>
                    
                    <a href="/checkout?package=peak-season" class="block w-full text-center py-4 border-2 border-primary text-primary hover:bg-primary hover:text-white font-semibold transition-all rounded-xl">
                        Book This Package
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Payment Options Info -->
        <div class="mt-20 max-w-4xl mx-auto" data-aos="fade-up">
            <div class="bg-white rounded-2xl p-8 lg:p-10 shadow-lg">
                <h3 class="text-2xl font-serif font-bold text-primary mb-6 text-center">Flexible Payment Options</h3>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-14 h-14 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-credit-card text-secondary text-xl"></i>
                        </div>
                        <h4 class="font-semibold text-primary mb-2">Pay in Full</h4>
                        <p class="text-gray-600 text-sm">Pay the full amount and secure your booking instantly</p>
                    </div>
                    <div class="text-center">
                        <div class="w-14 h-14 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-hand-holding-usd text-secondary text-xl"></i>
                        </div>
                        <h4 class="font-semibold text-primary mb-2">30% Deposit</h4>
                        <p class="text-gray-600 text-sm">Pay 30% now, balance due 7 days before arrival</p>
                    </div>
                    <div class="text-center">
                        <div class="w-14 h-14 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-calendar-alt text-secondary text-xl"></i>
                        </div>
                        <h4 class="font-semibold text-primary mb-2">Payment Plan</h4>
                        <p class="text-gray-600 text-sm">Split into 2 installments for your convenience</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Additional Info -->
        <div class="grid md:grid-cols-3 gap-8 mt-16 max-w-5xl mx-auto text-center">
            <div data-aos="fade-up">
                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-white"></i>
                </div>
                <h4 class="font-semibold text-primary mb-2">Guest Capacity</h4>
                <p class="text-gray-600">Maximum 6 guests (3 bedrooms)</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="100">
                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-white"></i>
                </div>
                <h4 class="font-semibold text-primary mb-2">Check-in / Check-out</h4>
                <p class="text-gray-600">Check-in: 2:00 PM • Check-out: 11:00 AM</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="200">
                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-white"></i>
                </div>
                <h4 class="font-semibold text-primary mb-2">Secure Booking</h4>
                <p class="text-gray-600">256-bit SSL encrypted payments</p>
            </div>
        </div>
    </div>
</section>

<!-- What's Included -->
<section class="section-luxury bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid lg:grid-cols-2 gap-16">
            <!-- Complimentary Services -->
            <div data-aos="fade-right">
                <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block">What's Included</span>
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary mb-8">
                    Complimentary Services
                </h2>
                
                <div class="grid grid-cols-2 gap-6">
                    <div class="flex items-center gap-4 p-4 bg-cream rounded-xl">
                        <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-broom text-secondary"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary">Daily Housekeeping</h4>
                            <p class="text-gray-500 text-sm">Professional service</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 p-4 bg-cream rounded-xl">
                        <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-wifi text-secondary"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary">High-Speed WiFi</h4>
                            <p class="text-gray-500 text-sm">Stay connected</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 p-4 bg-cream rounded-xl">
                        <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-shield-alt text-secondary"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary">24/7 Security</h4>
                            <p class="text-gray-500 text-sm">Complete safety</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 p-4 bg-cream rounded-xl">
                        <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-umbrella-beach text-secondary"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary">Beach Towels</h4>
                            <p class="text-gray-500 text-sm">Ready for the ocean</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Add-On Experiences -->
            <div data-aos="fade-left">
                <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block">Enhance Your Stay</span>
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary mb-8">
                    Add-On Experiences
                </h2>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-4 p-6 bg-cream rounded-xl">
                        <div class="w-14 h-14 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-concierge-bell text-white text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary text-lg mb-2">Private Chef Service</h4>
                            <p class="text-gray-600">Experience gourmet dining with our talented private chef. Custom menus tailored to your preferences.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4 p-6 bg-cream rounded-xl">
                        <div class="w-14 h-14 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-wine-glass-alt text-white text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary text-lg mb-2">Wine Tasting Dinner</h4>
                            <p class="text-gray-600">Intimate candlelit wine pairing dinner at the villa with curated wines and gourmet cuisine.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4 p-6 bg-cream rounded-xl">
                        <div class="w-14 h-14 bg-secondary rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-compass text-white text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary text-lg mb-2">Excursions & Activities</h4>
                            <p class="text-gray-600">Safari trips, snorkeling adventures, skydiving, and more curated experiences.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-luxury bg-primary relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <img src="/IMG_4306.jpg" alt="" class="w-full h-full object-cover">
    </div>
    
    <div class="container mx-auto px-4 lg:px-8 relative">
        <div class="max-w-4xl mx-auto text-center">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-semibold mb-4 block" data-aos="fade-up">Start Your Journey</span>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-white mb-6" data-aos="fade-up" data-aos-delay="100">
                Ready to Experience Elegant Kaya?
            </h2>
            <p class="text-xl text-white/70 mb-10" data-aos="fade-up" data-aos-delay="200">
                Book your stay and create unforgettable memories in Diani's most elegant coastal retreat
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="300">
                <a href="/checkout?package=high-season" class="btn-luxury bg-secondary hover:bg-white text-white hover:text-primary px-10 py-5 text-lg font-semibold inline-flex items-center justify-center gap-3">
                    <i class="fas fa-calendar-check"></i>
                    Book Now
                </a>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', get_setting('whatsapp_number', '')); ?>" target="_blank" class="border-2 border-white/30 hover:border-white hover:bg-white/10 text-white px-10 py-5 text-lg font-semibold transition-all inline-flex items-center justify-center gap-3">
                    <i class="fab fa-whatsapp"></i>
                    Chat With Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="py-20 bg-cream">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-8 max-w-4xl mx-auto">
            <div>
                <h3 class="text-2xl font-serif font-bold text-primary mb-2">Have Questions?</h3>
                <p class="text-gray-600">We're here to help plan your perfect stay.</p>
            </div>
            <div class="flex flex-wrap gap-4">
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', get_setting('whatsapp_number', '16493479242')); ?>" target="_blank" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 font-semibold transition-all inline-flex items-center gap-2 rounded-lg">
                    <i class="fab fa-whatsapp text-xl"></i>
                    WhatsApp Us
                </a>
                <a href="/contact" class="bg-primary hover:bg-accent text-white px-6 py-3 font-semibold transition-all inline-flex items-center gap-2 rounded-lg">
                    <i class="fas fa-envelope"></i>
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
