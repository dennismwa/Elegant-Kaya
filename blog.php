<?php
require_once 'config.php';
require_once 'functions.php';

track_page_view('/blog', 'Blog - Elegant Kaya');

$page_meta = get_page_meta(
    'Blog - Elegant Kaya | Travel Tips, Wine Guides & Diani Insights',
    'Explore our blog for travel tips, wine guides, destination weddings, solo travel advice, and insights about Diani Beach and Kenya tourism.',
    'Diani Beach blog, Kenya travel tips, wine tourism, destination wedding Kenya, solo travel guide, wine and food pairing'
);

// Get blog posts
$posts = get_blog_posts(12);
?>
<?php include 'includes/header.php'; ?>

<!-- Page Hero -->
<section class="relative min-h-[60vh] flex items-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="/IMG_4261.jpg" alt="Blog" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/60"></div>
    </div>
    
    <div class="container mx-auto px-4 lg:px-8 relative z-10 pt-24">
        <div class="max-w-3xl">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-semibold mb-6 block" data-aos="fade-up">Latest Insights</span>
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-white mb-8 leading-[1.1]" data-aos="fade-up" data-aos-delay="100">
                Blog
            </h1>
            <p class="text-xl md:text-2xl text-white/80 leading-relaxed font-light" data-aos="fade-up" data-aos-delay="200">
                Travel tips, wine guides, and insights from Diani Beach and beyond.
            </p>
        </div>
    </div>
</section>

<!-- Blog Posts -->
<section class="section-luxury bg-white">
    <div class="container mx-auto px-4 lg:px-6">
        <?php if (!empty($posts)): ?>
        <!-- Featured Post -->
        <?php $featured = $posts[0]; ?>
        <div class="mb-16" data-aos="fade-up">
            <div class="grid lg:grid-cols-2 gap-8 bg-cream rounded-2xl overflow-hidden">
                <div class="h-80 lg:h-auto img-zoom">
                    <img src="/<?php echo e($featured['featured_image'] ?? 'IMG_4243.jpg'); ?>" alt="<?php echo e($featured['title']); ?>" class="w-full h-full object-cover">
                </div>
                <div class="p-8 lg:p-12 flex flex-col justify-center">
                    <div class="flex items-center gap-4 mb-4">
                        <span class="bg-secondary/10 text-secondary px-4 py-1 rounded-full text-sm font-medium"><?php echo e($featured['category'] ?? 'Travel'); ?></span>
                        <span class="text-gray-500 text-sm"><?php echo date('M d, Y', strtotime($featured['created_at'])); ?></span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary mb-4">
                        <a href="/blog/<?php echo e($featured['slug']); ?>" class="hover:text-secondary transition-colors">
                            <?php echo e($featured['title']); ?>
                        </a>
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-6 line-clamp-3">
                        <?php echo e($featured['excerpt']); ?>
                    </p>
                    <a href="/blog/<?php echo e($featured['slug']); ?>" class="inline-flex items-center gap-2 text-secondary font-semibold hover:gap-4 transition-all">
                        Read More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Blog Grid -->
        <?php if (count($posts) > 1): ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach (array_slice($posts, 1) as $index => $post): ?>
            <article class="bg-cream rounded-2xl overflow-hidden card-luxury" data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 100; ?>">
                <div class="h-56 img-zoom">
                    <a href="/blog/<?php echo e($post['slug']); ?>">
                        <img src="/<?php echo e($post['featured_image'] ?? 'IMG_4243.jpg'); ?>" alt="<?php echo e($post['title']); ?>" class="w-full h-full object-cover">
                    </a>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-4 mb-4">
                        <span class="bg-secondary/10 text-secondary px-3 py-1 rounded-full text-xs font-medium"><?php echo e($post['category'] ?? 'Travel'); ?></span>
                        <span class="text-gray-500 text-xs"><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-primary mb-3 line-clamp-2">
                        <a href="/blog/<?php echo e($post['slug']); ?>" class="hover:text-secondary transition-colors">
                            <?php echo e($post['title']); ?>
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4 line-clamp-3">
                        <?php echo e($post['excerpt']); ?>
                    </p>
                    <a href="/blog/<?php echo e($post['slug']); ?>" class="inline-flex items-center gap-2 text-secondary text-sm font-semibold hover:gap-3 transition-all">
                        Read More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="w-24 h-24 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-newspaper text-secondary text-4xl"></i>
            </div>
            <h3 class="text-2xl font-serif font-bold text-primary mb-4">No Blog Posts Yet</h3>
            <p class="text-gray-600 max-w-md mx-auto">We're working on creating amazing content for you. Check back soon for travel tips, wine guides, and insights from Diani Beach!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Newsletter CTA -->
<section class="py-20 bg-primary">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="max-w-2xl mx-auto text-center text-white">
            <h2 class="text-3xl font-serif font-bold mb-4" data-aos="fade-up">Subscribe to Our Newsletter</h2>
            <p class="text-white/70 mb-8" data-aos="fade-up" data-aos-delay="100">
                Get the latest travel tips, wine guides, and exclusive offers delivered to your inbox.
            </p>
            <form action="/newsletter-subscribe" method="POST" class="flex flex-col sm:flex-row gap-4" data-aos="fade-up" data-aos-delay="200">
                <input type="email" name="email" placeholder="Your email address" required class="flex-1 px-6 py-4 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-secondary">
                <button type="submit" class="bg-secondary hover:bg-white text-white hover:text-primary px-8 py-4 font-semibold transition-all rounded-lg">
                    Subscribe
                </button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
