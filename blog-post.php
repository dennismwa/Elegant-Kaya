<?php
require_once 'config.php';
require_once 'functions.php';

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header('Location: /blog');
    exit;
}

// Get blog post from database
$post = null;
if ($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT bp.*, a.full_name as author_name FROM blog_posts bp LEFT JOIN admins a ON bp.author_id = a.id WHERE bp.slug = ? AND bp.status = 'published'");
        $stmt->execute([$slug]);
        $post = $stmt->fetch();
        
        // Increment view count
        if ($post) {
            $pdo->prepare("UPDATE blog_posts SET views = views + 1 WHERE id = ?")->execute([$post['id']]);
        }
    } catch (Exception $e) {
        error_log("Blog post fetch error: " . $e->getMessage());
    }
}

// Redirect if post not found
if (!$post) {
    header('Location: /blog');
    exit;
}

// Calculate read time (approx 200 words per minute)
$word_count = str_word_count(strip_tags($post['content']));
$read_time = max(1, ceil($word_count / 200));

track_page_view('/blog/' . $slug, $post['title'] . ' - Elegant Kaya');

// Use meta title/description if set, otherwise use defaults
$meta_title = !empty($post['meta_title']) ? $post['meta_title'] : $post['title'] . ' | Blog - Elegant Kaya';
$meta_description = !empty($post['meta_description']) ? $post['meta_description'] : $post['excerpt'];

$page_meta = get_page_meta(
    $meta_title,
    $meta_description,
    ($post['tags'] ?? '') . ', ' . ($post['category'] ?? 'Blog')
);

// Get related posts
$related_posts = [];
if ($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE status = 'published' AND id != ? AND category = ? ORDER BY created_at DESC LIMIT 3");
        $stmt->execute([$post['id'], $post['category']]);
        $related_posts = $stmt->fetchAll();
        
        // If not enough related by category, get recent posts
        if (count($related_posts) < 3) {
            $exclude_ids = array_merge([$post['id']], array_column($related_posts, 'id'));
            $placeholders = implode(',', array_fill(0, count($exclude_ids), '?'));
            $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE status = 'published' AND id NOT IN ($placeholders) ORDER BY created_at DESC LIMIT " . (3 - count($related_posts)));
            $stmt->execute($exclude_ids);
            $related_posts = array_merge($related_posts, $stmt->fetchAll());
        }
    } catch (Exception $e) {
        error_log("Related posts error: " . $e->getMessage());
    }
}
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="relative min-h-[60vh] flex items-end overflow-hidden">
    <div class="absolute inset-0">
        <?php if (!empty($post['featured_image'])): ?>
        <img src="/<?php echo e($post['featured_image']); ?>" alt="<?php echo e($post['title']); ?>" class="w-full h-full object-cover">
        <?php else: ?>
        <img src="/IMG_4261.jpg" alt="<?php echo e($post['title']); ?>" class="w-full h-full object-cover">
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-black/20"></div>
    </div>
    
    <div class="relative z-10 container mx-auto px-4 lg:px-8 pb-16 pt-32">
        <div class="max-w-4xl" data-aos="fade-up">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-white/60 text-sm mb-6">
                <a href="/" class="hover:text-white transition">Home</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <a href="/blog" class="hover:text-white transition">Blog</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-white/80"><?php echo e($post['category'] ?? 'Article'); ?></span>
            </nav>
            
            <!-- Category Badge -->
            <span class="bg-secondary text-white px-5 py-2 rounded-full text-sm font-semibold mb-6 inline-block">
                <?php echo e($post['category'] ?? 'Blog'); ?>
            </span>
            
            <!-- Title -->
            <h1 class="text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-serif font-bold text-white mb-6 leading-tight">
                <?php echo e($post['title']); ?>
            </h1>
            
            <!-- Meta Info -->
            <div class="flex flex-wrap items-center gap-6 text-white/70">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-secondary rounded-full flex items-center justify-center text-white font-bold">
                        <?php echo strtoupper(substr($post['author_name'] ?? 'E', 0, 1)); ?>
                    </div>
                    <span class="font-medium text-white"><?php echo e($post['author_name'] ?? 'Elegant Kaya Team'); ?></span>
                </div>
                <span class="flex items-center gap-2">
                    <i class="far fa-calendar-alt"></i>
                    <?php echo date('M d, Y', strtotime($post['published_at'] ?? $post['created_at'])); ?>
                </span>
                <span class="flex items-center gap-2">
                    <i class="far fa-clock"></i>
                    <?php echo $read_time; ?> min read
                </span>
                <span class="flex items-center gap-2">
                    <i class="far fa-eye"></i>
                    <?php echo number_format($post['views'] ?? 0); ?> views
                </span>
            </div>
        </div>
    </div>
</section>

<!-- Article Content -->
<article class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-8">
                <!-- Excerpt -->
                <?php if (!empty($post['excerpt'])): ?>
                <p class="text-xl lg:text-2xl text-gray-700 font-serif leading-relaxed mb-10 border-l-4 border-secondary pl-6 italic">
                    <?php echo e($post['excerpt']); ?>
                </p>
                <?php endif; ?>
                
                <!-- Content -->
                <div class="prose prose-lg max-w-none blog-content">
                    <?php echo $post['content']; ?>
                </div>
                
                <!-- Tags -->
                <?php if (!empty($post['tags'])): ?>
                <div class="mt-12 pt-8 border-t border-gray-200">
                    <p class="font-semibold text-gray-800 mb-4">Tags:</p>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach (explode(',', $post['tags']) as $tag): ?>
                        <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-full text-sm hover:bg-secondary hover:text-white transition cursor-pointer">
                            <?php echo e(trim($tag)); ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Share -->
                <div class="mt-10 pt-8 border-t border-gray-200">
                    <p class="font-semibold text-gray-800 mb-4">Share this article:</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/blog/' . $slug); ?>" target="_blank"
                           class="bg-[#1877F2] text-white px-5 py-3 rounded-lg hover:opacity-90 transition flex items-center gap-2">
                            <i class="fab fa-facebook-f"></i> <span class="hidden sm:inline">Facebook</span>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/blog/' . $slug); ?>&text=<?php echo urlencode($post['title']); ?>" target="_blank"
                           class="bg-[#1DA1F2] text-white px-5 py-3 rounded-lg hover:opacity-90 transition flex items-center gap-2">
                            <i class="fab fa-twitter"></i> <span class="hidden sm:inline">Twitter</span>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(SITE_URL . '/blog/' . $slug); ?>&title=<?php echo urlencode($post['title']); ?>" target="_blank"
                           class="bg-[#0A66C2] text-white px-5 py-3 rounded-lg hover:opacity-90 transition flex items-center gap-2">
                            <i class="fab fa-linkedin-in"></i> <span class="hidden sm:inline">LinkedIn</span>
                        </a>
                        <a href="https://wa.me/?text=<?php echo urlencode($post['title'] . ' ' . SITE_URL . '/blog/' . $slug); ?>" target="_blank"
                           class="bg-[#25D366] text-white px-5 py-3 rounded-lg hover:opacity-90 transition flex items-center gap-2">
                            <i class="fab fa-whatsapp"></i> <span class="hidden sm:inline">WhatsApp</span>
                        </a>
                        <button onclick="navigator.clipboard.writeText('<?php echo SITE_URL . '/blog/' . $slug; ?>'); this.innerHTML='<i class=\'fas fa-check\'></i> Copied!';"
                           class="bg-gray-200 text-gray-700 px-5 py-3 rounded-lg hover:bg-gray-300 transition flex items-center gap-2">
                            <i class="fas fa-link"></i> <span class="hidden sm:inline">Copy Link</span>
                        </button>
                    </div>
                </div>
                
                <!-- Author Box -->
                <div class="mt-12 bg-cream rounded-2xl p-8">
                    <div class="flex items-start gap-6">
                        <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center text-white text-2xl font-bold flex-shrink-0">
                            <?php echo strtoupper(substr($post['author_name'] ?? 'E', 0, 1)); ?>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-primary mb-2"><?php echo e($post['author_name'] ?? 'Elegant Kaya Team'); ?></h4>
                            <p class="text-gray-600 leading-relaxed">
                                The Elegant Kaya team shares insights about travel, wine culture, and the beauty of Diani Beach. 
                                Follow our blog for tips, guides, and stories from Kenya's stunning coast.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <aside class="lg:col-span-4">
                <div class="sticky top-24 space-y-8">
                    <!-- Table of Contents (if content has headings) -->
                    <div class="bg-cream rounded-2xl p-6">
                        <h4 class="font-bold text-primary mb-4 flex items-center gap-2">
                            <i class="fas fa-list text-secondary"></i>
                            Quick Navigation
                        </h4>
                        <div id="toc" class="space-y-2 text-sm">
                            <!-- Will be populated by JS -->
                        </div>
                    </div>
                    
                    <!-- CTA Box -->
                    <div class="bg-primary rounded-2xl p-6 text-white">
                        <h4 class="font-bold text-xl mb-3">Stay at Elegant Kaya</h4>
                        <p class="text-white/70 text-sm mb-6">Experience the beauty of Diani Beach in our luxury villa.</p>
                        <a href="/villa" class="block w-full bg-secondary hover:bg-white text-white hover:text-primary text-center py-3 rounded-lg font-semibold transition">
                            View Villa
                        </a>
                    </div>
                    
                    <!-- Newsletter -->
                    <div class="bg-cream rounded-2xl p-6">
                        <h4 class="font-bold text-primary mb-3">Subscribe to Newsletter</h4>
                        <p class="text-gray-600 text-sm mb-4">Get travel tips and exclusive offers.</p>
                        <form action="/newsletter-subscribe" method="POST" class="space-y-3">
                            <input type="email" name="email" placeholder="Your email" required 
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:border-secondary">
                            <button type="submit" class="w-full bg-secondary text-white py-3 rounded-lg font-semibold hover:bg-primary transition">
                                Subscribe
                            </button>
                        </form>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</article>

<!-- Related Posts -->
<?php if (!empty($related_posts)): ?>
<section class="py-16 lg:py-24 bg-pearl">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-secondary uppercase tracking-[0.3em] text-sm font-semibold">Keep Reading</span>
            <h2 class="text-3xl lg:text-4xl font-serif font-bold text-primary mt-3">Related Articles</h2>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($related_posts as $related): ?>
            <article class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow" data-aos="fade-up">
                <div class="h-56 overflow-hidden">
                    <a href="/blog/<?php echo e($related['slug']); ?>">
                        <img src="/<?php echo e($related['featured_image'] ?? 'IMG_4243.jpg'); ?>" alt="<?php echo e($related['title']); ?>" 
                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                    </a>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="bg-secondary/10 text-secondary px-3 py-1 rounded-full text-xs font-medium">
                            <?php echo e($related['category'] ?? 'Blog'); ?>
                        </span>
                        <span class="text-gray-400 text-xs">
                            <?php echo date('M d, Y', strtotime($related['created_at'])); ?>
                        </span>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-primary mb-3 line-clamp-2">
                        <a href="/blog/<?php echo e($related['slug']); ?>" class="hover:text-secondary transition">
                            <?php echo e($related['title']); ?>
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm line-clamp-2 mb-4"><?php echo e($related['excerpt']); ?></p>
                    <a href="/blog/<?php echo e($related['slug']); ?>" class="inline-flex items-center gap-2 text-secondary font-semibold text-sm hover:gap-3 transition-all">
                        Read More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-12">
            <a href="/blog" class="inline-flex items-center gap-2 border-2 border-primary text-primary hover:bg-primary hover:text-white px-8 py-4 font-semibold transition-all rounded-lg">
                <i class="fas fa-arrow-left"></i>
                View All Articles
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<style>
.blog-content h2 {
    font-family: 'Playfair Display', serif;
    color: #5C2C35;
    font-size: 1.875rem;
    font-weight: 700;
    margin-top: 2.5rem;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #f3f4f6;
}
.blog-content h3 {
    font-family: 'Playfair Display', serif;
    color: #00333E;
    font-size: 1.375rem;
    font-weight: 600;
    margin-top: 2rem;
    margin-bottom: 0.75rem;
}
.blog-content p {
    color: #4b5563;
    line-height: 1.9;
    margin-bottom: 1.5rem;
}
.blog-content ul, .blog-content ol {
    padding-left: 1.5rem;
    margin-bottom: 1.5rem;
}
.blog-content ul {
    list-style-type: disc;
}
.blog-content ol {
    list-style-type: decimal;
}
.blog-content li {
    color: #4b5563;
    margin-bottom: 0.75rem;
    line-height: 1.7;
}
.blog-content strong {
    color: #1f2937;
    font-weight: 600;
}
.blog-content blockquote {
    border-left: 4px solid #c9a227;
    padding-left: 1.5rem;
    margin: 2rem 0;
    font-style: italic;
    color: #6b7280;
}
.blog-content img {
    border-radius: 1rem;
    margin: 2rem 0;
}
.blog-content a {
    color: #c9a227;
    text-decoration: underline;
}
.blog-content a:hover {
    color: #5C2C35;
}
</style>

<script>
// Generate Table of Contents
document.addEventListener('DOMContentLoaded', function() {
    const content = document.querySelector('.blog-content');
    const toc = document.getElementById('toc');
    const headings = content.querySelectorAll('h2, h3');
    
    if (headings.length > 0) {
        headings.forEach((heading, index) => {
            const id = 'section-' + index;
            heading.id = id;
            
            const link = document.createElement('a');
            link.href = '#' + id;
            link.textContent = heading.textContent;
            link.className = heading.tagName === 'H2' 
                ? 'block text-gray-700 hover:text-secondary transition py-1' 
                : 'block text-gray-500 hover:text-secondary transition py-1 pl-4 text-xs';
            
            toc.appendChild(link);
        });
    } else {
        toc.parentElement.style.display = 'none';
    }
});
</script>

<?php include 'includes/footer.php'; ?>
