<?php
require_once 'config.php';
require_once 'functions.php';

track_page_view('/about', 'About Us - Elegant Kaya');

$page_meta = get_page_meta(
    'About Us - Elegant Kaya | Our Story & Philosophy',
    'Discover the story behind Elegant Kaya. Founded by James and Mary, we bring refined luxury hospitality to Diani, Kenya with a focus on wine culture and community.',
    'Elegant Kaya story, Diani villa owners, Kenya hospitality, luxury accommodation Diani, wine culture Kenya'
);

$testimonials = get_testimonials(6);
?>
<?php include 'includes/header.php'; ?>

<!-- Page Hero -->
<section class="relative min-h-[70vh] flex items-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="/IMG_4081.jpg" alt="About Elegant Kaya" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/60"></div>
    </div>
    
    <div class="container mx-auto px-4 lg:px-8 relative z-10 pt-24">
        <div class="max-w-3xl">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-semibold mb-6 block" data-aos="fade-up">Our Story</span>
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-white mb-8 leading-[1.1]" data-aos="fade-up" data-aos-delay="100">
                About Elegant Kaya
            </h1>
            <p class="text-xl md:text-2xl text-white/80 leading-relaxed font-light" data-aos="fade-up" data-aos-delay="200">
                Where hospitality becomes a feeling, and every stay becomes a cherished memory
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

<!-- Our Story Section -->
<section class="section-luxury bg-white relative overflow-hidden">
    <div class="absolute inset-0 pattern-overlay"></div>
    
    <div class="container mx-auto px-4 lg:px-6 relative">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Content -->
            <div data-aos="fade-right">
                <div class="divider-elegant justify-start mb-8">
                    <i class="fas fa-heart text-secondary"></i>
                </div>
                
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary mb-8">
                    Elegant Kaya was born from a simple belief
                </h2>
                
                <div class="prose prose-lg text-gray-600">
                    <p class="text-xl leading-relaxed mb-6">
                        <em class="text-secondary font-serif">Hospitality is not just a service — it is a feeling.</em>
                    </p>
                    
                    <p class="leading-relaxed mb-6">
                        For James and Mary, hospitality has never been black and white. It is found in the small details, 
                        the warmth of a genuine welcome, and the way a space makes you feel long after you've left. 
                        Having spent years immersed in the world of refined, luxury hospitality abroad, we carried a 
                        deep desire to bring that same level of care, intention, and excellence back home to Kenya — 
                        to the people and places closest to our hearts.
                    </p>
                    
                    <p class="leading-relaxed">
                        Elegant Kaya is that dream brought to life.
                    </p>
                </div>
            </div>
            
            <!-- Images -->
            <div class="relative" data-aos="fade-left">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="rounded-2xl overflow-hidden shadow-xl img-zoom">
                            <img src="/IMG_4050.jpg" alt="Villa Interior" class="w-full h-64 object-cover">
                        </div>
                        <div class="rounded-2xl overflow-hidden shadow-xl img-zoom">
                            <img src="/IMG_4243.jpg" alt="Villa Exterior" class="w-full h-48 object-cover">
                        </div>
                    </div>
                    <div class="space-y-4 pt-8">
                        <div class="rounded-2xl overflow-hidden shadow-xl img-zoom">
                            <img src="/IMG_4306.jpg" alt="Pool Area" class="w-full h-48 object-cover">
                        </div>
                        <div class="rounded-2xl overflow-hidden shadow-xl img-zoom">
                            <img src="/IMG_4267.jpg" alt="Garden View" class="w-full h-64 object-cover">
                        </div>
                    </div>
                </div>
                
                <!-- Decorative -->
                <div class="absolute -bottom-6 -left-6 w-32 h-32 border-2 border-secondary/30 rounded-full -z-10"></div>
            </div>
        </div>
    </div>
</section>

<!-- The Name Section -->
<section class="section-luxury bg-cream">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="max-w-4xl mx-auto text-center">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">The Name</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary mb-8" data-aos="fade-up" data-aos-delay="100">
                Elegance with Soul
            </h2>
            
            <div class="prose prose-lg text-gray-600 mx-auto" data-aos="fade-up" data-aos-delay="200">
                <p class="text-xl leading-relaxed mb-6">
                    The name itself reflects what we stand for: <strong class="text-primary">elegance with soul</strong>. 
                    <em class="text-secondary">"Kaya"</em> speaks to home — a place of belonging, comfort, and connection.
                </p>
                
                <p class="leading-relaxed mb-6">
                    Every corner of Elegant Kaya has been thoughtfully curated to feel homely yet elevated, 
                    familiar yet special. This is a space where guests are not simply accommodated, but received.
                </p>
                
                <p class="leading-relaxed">
                    From the moment you walk through our doors, our hope is that you feel seen, valued, and at ease. 
                    Whether you're visiting for rest, celebration, work, or reconnection, Elegant Kaya is designed 
                    to be a place where memories are created — mornings that feel unhurried, evenings that feel warm, 
                    and moments that linger.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Our Vision Section -->
<section class="section-luxury bg-primary relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <img src="/IMG_4261.jpg" alt="" class="w-full h-full object-cover">
    </div>
    
    <div class="container mx-auto px-4 lg:px-6 relative">
        <div class="max-w-4xl mx-auto text-center text-white">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Our Vision</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold mb-8" data-aos="fade-up" data-aos-delay="100">
                True Hospitality Lives in How People Are Made to Feel
            </h2>
            
            <p class="text-xl text-white/80 leading-relaxed mb-8" data-aos="fade-up" data-aos-delay="200">
                It is in the welcome, the comfort, the care, and the intention behind every detail. 
                Our vision is for every guest who stays with us to leave not just satisfied, but touched — 
                and to return not as a visitor, but as a guest for life.
            </p>
            
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 md:p-12" data-aos="fade-up" data-aos-delay="300">
                <p class="text-2xl font-serif italic text-white mb-6">
                    "Elegant Kaya is more than a stay. It is our way of extending home, heart, 
                    and genuine hospitality — just as it was always meant to be felt."
                </p>
                <p class="text-secondary font-semibold">Welcome home.</p>
                <p class="text-white/60 mt-2">— James & Mary</p>
            </div>
        </div>
    </div>
</section>

<!-- What We Believe Section -->
<section class="section-luxury bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Our Values</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                What We Believe
            </h2>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Genuine Welcome -->
            <div class="text-center p-8 bg-cream rounded-2xl card-luxury" data-aos="fade-up">
                <div class="w-20 h-20 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-hand-holding-heart text-secondary text-3xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-primary mb-4">Genuine Welcome</h3>
                <p class="text-gray-600 leading-relaxed">
                    Every guest is received with warmth and sincerity, making you feel at home from the very first moment.
                </p>
            </div>
            
            <!-- Thoughtful Details -->
            <div class="text-center p-8 bg-cream rounded-2xl card-luxury" data-aos="fade-up" data-aos-delay="100">
                <div class="w-20 h-20 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-gem text-secondary text-3xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-primary mb-4">Thoughtful Details</h3>
                <p class="text-gray-600 leading-relaxed">
                    Excellence lives in the small things — every corner curated with intention and care.
                </p>
            </div>
            
            <!-- Lasting Connection -->
            <div class="text-center p-8 bg-cream rounded-2xl card-luxury" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-users text-secondary text-3xl"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-primary mb-4">Lasting Connection</h3>
                <p class="text-gray-600 leading-relaxed">
                    We create experiences that touch the heart — so guests return not as visitors, but as family.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Our Philosophy Section -->
<section class="section-luxury bg-cream">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Our Philosophy</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                The Elegant Kaya Way
            </h2>
        </div>
        
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Slow Luxury -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-luxury" data-aos="fade-up">
                <div class="h-64 img-zoom">
                    <img src="/IMG_4050.jpg" alt="Slow Luxury" class="w-full h-full object-cover">
                </div>
                <div class="p-8">
                    <div class="w-14 h-14 bg-secondary rounded-full flex items-center justify-center -mt-14 mb-6 shadow-lg relative z-10">
                        <i class="fas fa-spa text-white text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-serif font-bold text-primary mb-4">Slow Luxury</h3>
                    <p class="text-gray-600 leading-relaxed">
                        We believe in taking time to savor moments, appreciate beauty, and create meaningful connections. 
                        Life is best enjoyed slowly.
                    </p>
                </div>
            </div>
            
            <!-- Wine Culture -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-luxury" data-aos="fade-up" data-aos-delay="100">
                <div class="h-64 img-zoom">
                    <img src="/Wine-Tours-1-1024x682 (2).jpg" alt="Wine Culture" class="w-full h-full object-cover">
                </div>
                <div class="p-8">
                    <div class="w-14 h-14 bg-secondary rounded-full flex items-center justify-center -mt-14 mb-6 shadow-lg relative z-10">
                        <i class="fas fa-wine-glass-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-serif font-bold text-primary mb-4">Wine Culture</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Wine is more than a beverage—it's a gateway to understanding regions, traditions, and the art of living well.
                    </p>
                </div>
            </div>
            
            <!-- Community Impact -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-luxury" data-aos="fade-up" data-aos-delay="200">
                <div class="h-64 img-zoom">
                    <img src="/We-support-local-artisans_-women-cooperatives_-and-sustainable-community-development.jpg" alt="Community Impact" class="w-full h-full object-cover">
                </div>
                <div class="p-8">
                    <div class="w-14 h-14 bg-secondary rounded-full flex items-center justify-center -mt-14 mb-6 shadow-lg relative z-10">
                        <i class="fas fa-hands-helping text-white text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-serif font-bold text-primary mb-4">Community Impact</h3>
                    <p class="text-gray-600 leading-relaxed">
                        We support local artisans, women cooperatives, and sustainable community development. Tourism that gives back.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Family-Run Section -->
<section class="section-luxury bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Image -->
            <div class="relative" data-aos="fade-right">
                <div class="rounded-2xl overflow-hidden shadow-2xl img-zoom">
                    <img src="/IMG_4243.jpg" alt="Family-Run Villa" class="w-full h-[500px] object-cover">
                </div>
                <div class="absolute -bottom-6 -right-6 w-full h-full border-2 border-secondary/30 rounded-2xl -z-10"></div>
            </div>
            
            <!-- Content -->
            <div data-aos="fade-left">
                <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block">Our Heart</span>
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary mb-8">
                    A Family-Run Experience
                </h2>
                
                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    Elegant Kaya is more than a business—it's a family passion project. Every detail is personally curated, 
                    every guest is welcomed like family, and every experience is crafted with love and attention. 
                    We're not just hosting; we're sharing our home, our culture, and our vision for a more connected world.
                </p>
                
                <div class="grid grid-cols-3 gap-6">
                    <div class="text-center p-6 bg-cream rounded-xl">
                        <div class="text-4xl font-serif font-bold text-secondary mb-2">100%</div>
                        <p class="text-gray-600 text-sm">Family Owned</p>
                    </div>
                    <div class="text-center p-6 bg-cream rounded-xl">
                        <div class="text-4xl font-serif font-bold text-secondary mb-2">Personal</div>
                        <p class="text-gray-600 text-sm">Touch in Every Detail</p>
                    </div>
                    <div class="text-center p-6 bg-cream rounded-xl">
                        <div class="text-4xl font-serif font-bold text-secondary mb-2">Local</div>
                        <p class="text-gray-600 text-sm">Community Support</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section-luxury bg-cream">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-medium mb-4 block" data-aos="fade-up">Testimonials</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary" data-aos="fade-up" data-aos-delay="100">
                What Our Guests Say
            </h2>
        </div>
        
        <!-- Testimonials Slider -->
        <div class="swiper testimonials-swiper" data-aos="fade-up" data-aos-delay="200">
            <div class="swiper-wrapper pb-12">
                <?php 
                $display_testimonials = !empty($testimonials) ? $testimonials : [
                    ['name' => 'Kevin T', 'title' => 'Traveller', 'content' => 'Stayed here for a short weekend trip and it was just what we needed. The rooms were comfortable, the place was easy to get around, and the staff were friendly. Definitely made our trip more relaxing.', 'rating' => 5],
                    ['name' => 'Aisha K', 'title' => 'Guest', 'content' => 'We stayed here for three nights and honestly had a really good time. The place looks even better in person, very comfortable and well kept. Communication was smooth and we felt taken care of.', 'rating' => 5],
                    ['name' => 'James M.', 'title' => 'Guest', 'content' => 'Booked a room while in Diani and ended up extending our stay. Everything worked as it should, the space was quiet, and the service was reliable. No stress at all, which is exactly what we wanted.', 'rating' => 5],
                    ['name' => 'Fatima W', 'title' => 'Guest', 'content' => 'The villa was clean, spacious, and matched the photos. Staff were friendly and respectful of privacy. It felt like a good balance between comfort and calm, especially after long days out.', 'rating' => 5],
                    ['name' => 'Daniel O', 'title' => 'Traveller', 'content' => 'We came as a group and stayed in one of the villas. Plenty of space, good setup, and no issues during our stay. Any small requests we had were handled quickly. Would stay again.', 'rating' => 5],
                    ['name' => 'Sophia L', 'title' => 'Guest', 'content' => 'Simple, comfortable, and well run. The room was nice, the location worked well for us, and everything felt organized. It\'s the kind of place you\'re happy you booked.', 'rating' => 5],
                ];
                foreach ($display_testimonials as $testimonial): ?>
                <div class="swiper-slide">
                    <div class="bg-white rounded-2xl p-8 shadow-lg h-full">
                        <div class="flex gap-1 text-secondary mb-6">
                            <?php for ($i = 0; $i < ($testimonial['rating'] ?? 5); $i++): ?>
                            <i class="fas fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="text-gray-600 leading-relaxed mb-8 text-lg italic">
                            "<?php echo e($testimonial['content']); ?>"
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-primary rounded-full flex items-center justify-center text-white text-xl font-bold">
                                <?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary text-lg"><?php echo e($testimonial['name']); ?></h4>
                                <p class="text-gray-500"><?php echo e($testimonial['title']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="relative py-32 overflow-hidden">
    <div class="absolute inset-0">
        <img src="/IMG_4306.jpg" alt="Book Your Stay" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-primary/85"></div>
    </div>
    
    <div class="container mx-auto px-4 lg:px-6 relative">
        <div class="max-w-3xl mx-auto text-center text-white">
            <h2 class="text-4xl md:text-5xl font-serif font-bold mb-6" data-aos="fade-up">
                Ready to Experience Elegant Kaya?
            </h2>
            <p class="text-xl text-white/80 mb-10" data-aos="fade-up" data-aos-delay="100">
                Book your stay and discover the perfect blend of coastal luxury and warm hospitality
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="200">
                <a href="/villa#packages" class="bg-secondary hover:bg-white text-white hover:text-primary px-10 py-4 font-semibold transition-all inline-flex items-center justify-center gap-2">
                    Reserve Your Stay
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="/contact" class="border-2 border-white/50 hover:border-white hover:bg-white/10 text-white px-10 py-4 font-semibold transition-all inline-flex items-center justify-center gap-2">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Testimonials Swiper
    new Swiper('.testimonials-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
            },
            1024: {
                slidesPerView: 3,
            },
        },
    });
});
</script>

<?php include 'includes/footer.php'; ?>
