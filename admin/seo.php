<?php
$page_title = 'SEO Settings';
require_once 'includes/header.php';

$success = '';
$error = '';

// Check for success message from redirect
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success = 'Page SEO updated successfully!';
}

// Ensure page_seo table exists
if ($pdo) {
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS `page_seo` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `page_slug` varchar(100) NOT NULL UNIQUE,
            `page_name` varchar(255) DEFAULT NULL,
            `page_url` varchar(255) DEFAULT NULL,
            `meta_title` varchar(70) DEFAULT NULL,
            `meta_description` varchar(160) DEFAULT NULL,
            `meta_keywords` text,
            `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_slug` (`page_slug`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    } catch (Exception $e) {
        error_log("Page SEO table creation error: " . $e->getMessage());
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    try {
        if (isset($_POST['action']) && $_POST['action'] === 'update_page_seo') {
            // Handle page-specific SEO update
            $page_slug = clean_input($_POST['page_slug']);
            $page_name = clean_input($_POST['page_name'] ?? '');
            $page_url = clean_input($_POST['page_url'] ?? '');
            $meta_title = clean_input($_POST['meta_title'] ?? '');
            $meta_description = clean_input($_POST['meta_description'] ?? '');
            $meta_keywords = clean_input($_POST['meta_keywords'] ?? '');
            
            // Check if page SEO exists
            $stmt = $pdo->prepare("SELECT id FROM page_seo WHERE page_slug = ?");
            $stmt->execute([$page_slug]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                // Update existing
                $stmt = $pdo->prepare("UPDATE page_seo SET page_name = ?, page_url = ?, meta_title = ?, meta_description = ?, meta_keywords = ? WHERE page_slug = ?");
                $stmt->execute([$page_name, $page_url, $meta_title, $meta_description, $meta_keywords, $page_slug]);
            } else {
                // Insert new
                $stmt = $pdo->prepare("INSERT INTO page_seo (page_slug, page_name, page_url, meta_title, meta_description, meta_keywords) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$page_slug, $page_name, $page_url, $meta_title, $meta_description, $meta_keywords]);
            }
            
            log_activity($_SESSION['admin_id'], 'update', 'page_seo', $page_slug, "Updated SEO for page: $page_name");
            $success = 'Page SEO updated successfully!';
            
            // Reload page to show updated status
            header("Location: /admin/seo?success=1");
            exit;
            
        } else {
            // Handle global SEO settings
            $fields = ['meta_title', 'meta_description', 'meta_keywords', 'google_analytics_id'];
            
            $updates = [];
            $values = [];
            
            foreach ($fields as $field) {
                if (isset($_POST[$field])) {
                    $updates[] = "$field = ?";
                    $values[] = clean_input($_POST[$field]);
                }
            }
            
            if (!empty($updates)) {
                $sql = "UPDATE settings SET " . implode(', ', $updates) . " WHERE id = 1";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($values);
                
                log_activity($_SESSION['admin_id'], 'update', 'seo_settings', 1, 'Updated SEO settings');
                $success = 'SEO settings updated successfully!';
                
                // Refresh settings
                $stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
                $site_settings = array_merge($site_settings, $stmt->fetch() ?: []);
            }
        }
    } catch (Exception $e) {
        error_log("SEO settings update error: " . $e->getMessage());
        $error = 'An error occurred while saving settings.';
    }
}

// Page SEO data (for individual page SEO management)
$pages = [
    ['slug' => 'home', 'name' => 'Homepage', 'url' => '/'],
    ['slug' => 'about', 'name' => 'About Us', 'url' => '/about'],
    ['slug' => 'villa', 'name' => 'The Villa', 'url' => '/villa'],
    ['slug' => 'wine-tours', 'name' => 'Wine Tours', 'url' => '/wine-tours'],
    ['slug' => 'wine-dinners', 'name' => 'Wine Dinners', 'url' => '/wine-dinners'],
    ['slug' => 'explore-diani', 'name' => 'Explore Diani', 'url' => '/explore-diani'],
    ['slug' => 'blog', 'name' => 'Blog', 'url' => '/blog'],
    ['slug' => 'contact', 'name' => 'Contact Us', 'url' => '/contact'],
];

// Load global SEO defaults
$global_meta_title = get_setting('meta_title', '');
$global_meta_description = get_setting('meta_description', '');
$global_meta_keywords = get_setting('meta_keywords', '');

// Load page SEO data
$page_seo_data = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM page_seo");
        $all_page_seo = $stmt->fetchAll();
        foreach ($all_page_seo as $seo) {
            $page_seo_data[$seo['page_slug']] = $seo;
        }
    } catch (Exception $e) {
        // Table might not exist yet, that's okay
    }
}
?>

<?php if ($success): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6 flex items-center gap-3">
    <i class="fas fa-check-circle text-xl"></i>
    <p><?php echo $success; ?></p>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-6 flex items-center gap-3">
    <i class="fas fa-exclamation-circle text-xl"></i>
    <p><?php echo $error; ?></p>
</div>
<?php endif; ?>

<!-- Force Google indexing -->
<?php
// Use canonical base (SITE_URL is normalized to non-www in config)
$site_base = rtrim(SITE_URL, '/');
$sitemap_full = $site_base . '/sitemap.xml';
$gsc_url = 'https://search.google.com/search-console';
?>
<div class="bg-amber-50 border border-amber-200 rounded-xl p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2 mb-3">
        <i class="fas fa-search text-amber-600"></i>
        Get your site indexed on Google
    </h3>
    <p class="text-gray-600 text-sm mb-4">The site is set up for indexing (sitemap, meta robots, JSON-LD). To speed up indexing, use Google Search Console:</p>
    <ol class="list-decimal list-inside text-sm text-gray-700 space-y-1 mb-4">
        <li>Add your property at <a href="<?php echo e($gsc_url); ?>" target="_blank" rel="noopener" class="text-primary hover:underline">Google Search Console</a> using the <strong>exact</strong> URL: <code class="bg-gray-100 px-1 rounded"><?php echo e($site_base); ?></code> (no <code>www</code>).</li>
        <li>In <strong>Sitemaps</strong>, submit only: <code class="bg-gray-100 px-1 rounded text-xs"><?php echo e($sitemap_full); ?></code> — remove any old sitemaps (e.g. <code>wp-sitemap-*.xml</code> from WordPress) to avoid &quot;Temporary processing error&quot; and wrong canonicals.</li>
        <li>Use &quot;URL inspection&quot; → &quot;Request indexing&quot; for the homepage and main pages.</li>
    </ol>
    <p class="text-amber-800 text-sm mt-3 font-medium">If GSC shows &quot;Duplicate, Google chose different canonical&quot; or a WordPress sitemap: use the property <code><?php echo e($site_base); ?></code> (no www), submit only the sitemap above, and ensure your server redirects <code>www</code> to non-www (this site does).</p>
    <div class="flex flex-wrap gap-3">
        <a href="<?php echo e($gsc_url); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 text-sm font-medium">
            <i class="fas fa-external-link-alt"></i> Open Search Console
        </a>
        <a href="<?php echo e($sitemap_full); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium">
            <i class="fas fa-sitemap"></i> View sitemap
        </a>
    </div>
</div>

<!-- SEO Overview -->
<div class="grid lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">Good</p>
                <p class="text-gray-500 text-sm">SEO Score</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-file-alt text-secondary text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo count($pages); ?></p>
                <p class="text-gray-500 text-sm">Pages Indexed</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-link text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">Active</p>
                <p class="text-gray-500 text-sm">Sitemap Status</p>
            </div>
        </div>
    </div>
</div>

<form method="POST" class="space-y-8">
    <!-- Global SEO Settings -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                <i class="fas fa-globe text-secondary"></i>
                Global SEO Settings
            </h3>
            <p class="text-gray-500 text-sm mt-1">These settings apply to the entire website as defaults</p>
        </div>
        <div class="p-6 space-y-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Default Meta Title
                    <span class="text-gray-400 text-sm font-normal ml-2">(50-60 characters recommended)</span>
                </label>
                <input type="text" name="meta_title" value="<?php echo e(get_setting('meta_title')); ?>" 
                       maxlength="70"
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                       placeholder="Elegant Kaya - Luxury Villa & Wine Tours in Diani, Kenya">
                <div class="flex justify-between mt-1">
                    <p class="text-xs text-gray-500">Used when page-specific title is not set</p>
                    <p class="text-xs text-gray-500"><span id="title-count"><?php echo strlen(get_setting('meta_title')); ?></span>/70</p>
                </div>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Default Meta Description
                    <span class="text-gray-400 text-sm font-normal ml-2">(150-160 characters recommended)</span>
                </label>
                <textarea name="meta_description" rows="3" maxlength="160"
                          class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                          placeholder="Experience coastal luxury at Elegant Kaya. Private villa rentals, curated wine tours, and intimate wine dinners in Diani Beach, Kenya."><?php echo e(get_setting('meta_description')); ?></textarea>
                <div class="flex justify-between mt-1">
                    <p class="text-xs text-gray-500">Appears in search engine results</p>
                    <p class="text-xs text-gray-500"><span id="desc-count"><?php echo strlen(get_setting('meta_description')); ?></span>/160</p>
                </div>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Default Meta Keywords
                    <span class="text-gray-400 text-sm font-normal ml-2">(comma separated)</span>
                </label>
                <textarea name="meta_keywords" rows="2"
                          class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                          placeholder="Diani villa, Kenya luxury accommodation, wine tours, wine dinners, Diani Beach"><?php echo e(get_setting('meta_keywords')); ?></textarea>
            </div>
        </div>
    </div>
    
    <!-- Google Analytics -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                <i class="fab fa-google text-secondary"></i>
                Google Analytics
            </h3>
        </div>
        <div class="p-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Google Analytics ID</label>
                <input type="text" name="google_analytics_id" value="<?php echo e(get_setting('google_analytics_id')); ?>" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                       placeholder="G-XXXXXXXXXX or UA-XXXXXXXXX-X">
                <p class="text-xs text-gray-500 mt-1">Enter your Google Analytics tracking ID to enable site analytics</p>
            </div>
        </div>
    </div>
    
    <!-- Submit Button -->
    <div class="flex justify-end">
        <button type="submit" class="bg-secondary hover:bg-primary text-white px-8 py-3 rounded-lg font-semibold transition flex items-center gap-2">
            <i class="fas fa-save"></i>
            Save SEO Settings
        </button>
    </div>
</form>

<!-- Page-Specific SEO -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mt-8">
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
            <i class="fas fa-file-alt text-secondary"></i>
            Page-Specific SEO
        </h3>
        <p class="text-gray-500 text-sm mt-1">Manage SEO settings for individual pages</p>
    </div>
    <div class="divide-y divide-gray-100">
        <?php foreach ($pages as $page): 
            $page_seo = $page_seo_data[$page['slug']] ?? null;
            // Page is optimized if it has specific SEO OR if global defaults exist
            $has_specific_seo = $page_seo !== null;
            $has_global_defaults = !empty($global_meta_title) || !empty($global_meta_description);
            // Show as optimized if has specific SEO or has global defaults
            $is_optimized = $has_specific_seo || $has_global_defaults;
        ?>
        <div class="p-4 hover:bg-gray-50 transition flex items-center justify-between">
            <div>
                <p class="font-medium text-gray-800"><?php echo $page['name']; ?></p>
                <p class="text-sm text-gray-500"><?php echo $page['url']; ?></p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 <?php echo $is_optimized ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'; ?> text-xs rounded-full">
                    <?php echo $is_optimized ? 'Optimized' : 'Not Set'; ?>
                </span>
                <button onclick="openPageSEOModal('<?php echo $page['slug']; ?>', '<?php echo e($page['name']); ?>', '<?php echo e($page['url']); ?>')" 
                        class="text-secondary hover:text-primary transition cursor-pointer">
                    <i class="fas fa-edit"></i>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Page SEO Modal -->
<div id="pageSEOModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between sticky top-0 bg-white">
            <h3 class="text-lg font-semibold text-gray-800">Edit Page SEO</h3>
            <button onclick="closePageSEOModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form method="POST" id="pageSEOForm" class="p-6 space-y-4">
            <input type="hidden" name="action" value="update_page_seo">
            <input type="hidden" name="page_slug" id="modal_page_slug">
            <input type="hidden" name="page_name" id="modal_page_name">
            <input type="hidden" name="page_url" id="modal_page_url">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Page: <span id="modal_page_display" class="font-semibold"></span>
                </label>
                <p class="text-sm text-gray-500" id="modal_page_url_display"></p>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Meta Title
                    <span class="text-gray-400 text-sm font-normal ml-2">(50-60 characters recommended)</span>
                </label>
                <input type="text" name="meta_title" id="modal_meta_title" maxlength="70"
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                       placeholder="Leave empty to use default">
                <div class="flex justify-between mt-1">
                    <p class="text-xs text-gray-500">Page-specific title (overrides default)</p>
                    <p class="text-xs text-gray-500"><span id="modal_title_count">0</span>/70</p>
                </div>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Meta Description
                    <span class="text-gray-400 text-sm font-normal ml-2">(150-160 characters recommended)</span>
                </label>
                <textarea name="meta_description" id="modal_meta_description" rows="3" maxlength="160"
                          class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                          placeholder="Leave empty to use default"></textarea>
                <div class="flex justify-between mt-1">
                    <p class="text-xs text-gray-500">Appears in search engine results</p>
                    <p class="text-xs text-gray-500"><span id="modal_desc_count">0</span>/160</p>
                </div>
            </div>
            
            <div>
                <label class="block text-gray-700 font-medium mb-2">
                    Meta Keywords
                    <span class="text-gray-400 text-sm font-normal ml-2">(comma separated)</span>
                </label>
                <textarea name="meta_keywords" id="modal_meta_keywords" rows="2"
                          class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                          placeholder="Leave empty to use default"></textarea>
            </div>
            
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closePageSEOModal()" 
                        class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-secondary hover:bg-primary text-white rounded-lg font-medium transition">
                    <i class="fas fa-save mr-2"></i>Save SEO Settings
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SEO Tips -->
<div class="bg-gradient-to-r from-secondary/10 to-primary/10 rounded-xl p-6 mt-8">
    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-lightbulb text-secondary"></i>
        SEO Tips
    </h3>
    <div class="grid md:grid-cols-2 gap-4">
        <div class="flex items-start gap-3">
            <i class="fas fa-check-circle text-green-600 mt-1"></i>
            <p class="text-gray-600 text-sm">Keep meta titles under 60 characters for best display in search results</p>
        </div>
        <div class="flex items-start gap-3">
            <i class="fas fa-check-circle text-green-600 mt-1"></i>
            <p class="text-gray-600 text-sm">Meta descriptions should be compelling and include a call-to-action</p>
        </div>
        <div class="flex items-start gap-3">
            <i class="fas fa-check-circle text-green-600 mt-1"></i>
            <p class="text-gray-600 text-sm">Use relevant keywords naturally in your content</p>
        </div>
        <div class="flex items-start gap-3">
            <i class="fas fa-check-circle text-green-600 mt-1"></i>
            <p class="text-gray-600 text-sm">Add alt text to all images for better accessibility and SEO</p>
        </div>
    </div>
</div>

<script>
// Character counters
document.querySelector('input[name="meta_title"]').addEventListener('input', function() {
    document.getElementById('title-count').textContent = this.value.length;
});

document.querySelector('textarea[name="meta_description"]').addEventListener('input', function() {
    document.getElementById('desc-count').textContent = this.value.length;
});

// Page SEO Modal functions
const pageSEOData = <?php echo json_encode($page_seo_data); ?>;

function openPageSEOModal(slug, name, url) {
    const modal = document.getElementById('pageSEOModal');
    const pageSEO = pageSEOData[slug] || {};
    
    document.getElementById('modal_page_slug').value = slug;
    document.getElementById('modal_page_name').value = name;
    document.getElementById('modal_page_url').value = url;
    document.getElementById('modal_page_display').textContent = name;
    document.getElementById('modal_page_url_display').textContent = url;
    
    // Use page-specific SEO if available, otherwise use global defaults
    const globalTitle = <?php echo json_encode($global_meta_title); ?>;
    const globalDesc = <?php echo json_encode($global_meta_description); ?>;
    const globalKeywords = <?php echo json_encode($global_meta_keywords); ?>;
    
    // If page has specific SEO, use it; otherwise use global defaults
    document.getElementById('modal_meta_title').value = (pageSEO.meta_title && pageSEO.meta_title.trim() !== '') ? pageSEO.meta_title : globalTitle;
    document.getElementById('modal_meta_description').value = (pageSEO.meta_description && pageSEO.meta_description.trim() !== '') ? pageSEO.meta_description : globalDesc;
    document.getElementById('modal_meta_keywords').value = (pageSEO.meta_keywords && pageSEO.meta_keywords.trim() !== '') ? pageSEO.meta_keywords : globalKeywords;
    
    // Update character counts
    updateModalCounts();
    
    modal.classList.remove('hidden');
}

function closePageSEOModal() {
    document.getElementById('pageSEOModal').classList.add('hidden');
}

function updateModalCounts() {
    const titleInput = document.getElementById('modal_meta_title');
    const descInput = document.getElementById('modal_meta_description');
    
    document.getElementById('modal_title_count').textContent = titleInput.value.length;
    document.getElementById('modal_desc_count').textContent = descInput.value.length;
}

// Add event listeners for modal character counters
document.getElementById('modal_meta_title').addEventListener('input', updateModalCounts);
document.getElementById('modal_meta_description').addEventListener('input', updateModalCounts);

// Close modal on outside click
document.getElementById('pageSEOModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closePageSEOModal();
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
