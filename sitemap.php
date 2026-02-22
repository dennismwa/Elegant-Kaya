<?php
/**
 * Elegant Kaya - XML Sitemap Generator
 * All URLs are canonical: https://elegantkaya.com only (no www, no WordPress).
 */

require_once 'config.php';
require_once 'functions.php';

// Set content type to XML
header('Content-Type: application/xml; charset=utf-8');

// Canonical base URL only (SITE_URL is https://elegantkaya.com on production)
$site_url = rtrim(SITE_URL, '/');
$sitemap_url = $site_url . '/sitemap.xml';

// Notify Google and Bing of sitemap (helps force indexing)
@file_get_contents('https://www.google.com/ping?sitemap=' . urlencode($sitemap_url), false, stream_context_create(['http' => ['timeout' => 3]]));
@file_get_contents('https://www.bing.com/ping?sitemap=' . urlencode($sitemap_url), false, stream_context_create(['http' => ['timeout' => 3]]));

// Start XML output
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

// Function to output URL entry
function output_url($loc, $lastmod = null, $changefreq = 'monthly', $priority = '0.8', $images = []) {
    $lastmod = $lastmod ? date('Y-m-d', strtotime($lastmod)) : date('Y-m-d');
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc>\n";
    echo "    <lastmod>$lastmod</lastmod>\n";
    echo "    <changefreq>$changefreq</changefreq>\n";
    echo "    <priority>$priority</priority>\n";
    
    // Add images if provided
    if (!empty($images)) {
        foreach ($images as $image) {
            if (!empty($image['url'])) {
                echo "    <image:image>\n";
                echo "      <image:loc>" . htmlspecialchars($image['url'], ENT_XML1, 'UTF-8') . "</image:loc>\n";
                if (!empty($image['title'])) {
                    echo "      <image:title>" . htmlspecialchars($image['title'], ENT_XML1, 'UTF-8') . "</image:title>\n";
                }
                if (!empty($image['caption'])) {
                    echo "      <image:caption>" . htmlspecialchars($image['caption'], ENT_XML1, 'UTF-8') . "</image:caption>\n";
                }
                echo "    </image:image>\n";
            }
        }
    }
    
    echo "  </url>\n";
}

// Main Pages (High Priority) - Updated with current date for faster indexing
$current_date = date('Y-m-d');
$main_pages = [
    ['url' => '/', 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => $current_date],
    ['url' => '/about', 'priority' => '0.9', 'changefreq' => 'monthly', 'lastmod' => $current_date],
    ['url' => '/villa', 'priority' => '1.0', 'changefreq' => 'weekly', 'lastmod' => $current_date],
    ['url' => '/wine-tours', 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => $current_date],
    ['url' => '/wine-dinners', 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => $current_date],
    ['url' => '/explore-diani', 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => $current_date],
    ['url' => '/blog', 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => $current_date],
    ['url' => '/contact', 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => $current_date],
];

foreach ($main_pages as $page) {
    $images = [];
    if ($page['url'] === '/') {
        // Add multiple images for homepage (helps with indexing)
        $images[] = [
            'url' => $site_url . '/elegant_Kaya_Diani_logo.png',
            'title' => 'Elegant Kaya - Luxury Villa in Diani Beach, Kenya',
            'caption' => 'Elegant Kaya - Where coastal luxury meets fine wine culture'
        ];
        $images[] = [
            'url' => $site_url . '/IMG_4243.jpg',
            'title' => 'Elegant Kaya Villa - Luxury Accommodation in Diani Beach',
            'caption' => 'Experience coastal luxury at Elegant Kaya'
        ];
        $images[] = [
            'url' => $site_url . '/IMG_4306.jpg',
            'title' => 'Elegant Kaya Villa Exterior',
            'caption' => 'Luxury villa with private pool in Diani Beach'
        ];
    } else {
        // Add company logo to all main pages for brand recognition
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/elegant_Kaya_Diani_logo.png')) {
            $images[] = [
                'url' => $site_url . '/elegant_Kaya_Diani_logo.png',
                'title' => get_setting('site_name', 'Elegant Kaya'),
                'caption' => get_setting('site_tagline', 'Where coastal luxury meets fine wine culture')
            ];
        }
    }
    output_url($site_url . $page['url'], $page['lastmod'], $page['changefreq'], $page['priority'], $images);
}

// Blog Posts
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT slug, updated_at, published_at, featured_image, title FROM blog_posts WHERE status = 'published' ORDER BY published_at DESC");
        $posts = $stmt->fetchAll();
        
        foreach ($posts as $post) {
            $images = [];
            if (!empty($post['featured_image'])) {
                $images[] = [
                    'url' => $site_url . '/' . $post['featured_image'],
                    'title' => htmlspecialchars($post['title'], ENT_XML1, 'UTF-8'),
                    'caption' => htmlspecialchars($post['title'], ENT_XML1, 'UTF-8')
                ];
            }
            // Use published_at if updated_at is not available
            $lastmod = !empty($post['updated_at']) ? $post['updated_at'] : ($post['published_at'] ?? $current_date);
            output_url($site_url . '/blog/' . $post['slug'], $lastmod, 'weekly', '0.7', $images);
        }
    } catch (Exception $e) {
        error_log("Sitemap blog posts error: " . $e->getMessage());
    }
}

// Wine Tours
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT slug, updated_at, created_at, image, name FROM wine_tours WHERE status = 'active' ORDER BY sort_order ASC");
        $tours = $stmt->fetchAll();
        
        foreach ($tours as $tour) {
            $images = [];
            if (!empty($tour['image'])) {
                $images[] = [
                    'url' => $site_url . '/' . $tour['image'],
                    'title' => htmlspecialchars($tour['name'], ENT_XML1, 'UTF-8'),
                    'caption' => htmlspecialchars($tour['name'] . ' - Elegant Kaya Wine Tours', ENT_XML1, 'UTF-8')
                ];
            }
            // Use updated_at or created_at, fallback to current date
            $lastmod = !empty($tour['updated_at']) ? $tour['updated_at'] : ($tour['created_at'] ?? $current_date);
            output_url($site_url . '/wine-tour/' . $tour['slug'], $lastmod, 'weekly', '0.8', $images);
        }
    } catch (Exception $e) {
        error_log("Sitemap wine tours error: " . $e->getMessage());
    }
}

// Note: Wine Dinners and Villas are displayed on listing pages only, not individual pages
// They are already covered by /wine-dinners and /villa main pages

// Close XML
echo '</urlset>';

// Output statistics for debugging (commented out in production)
// Uncomment to see sitemap stats
/*
$stats = [
    'main_pages' => count($main_pages),
    'blog_posts' => isset($posts) ? count($posts) : 0,
    'wine_tours' => isset($tours) ? count($tours) : 0,
    'total_urls' => count($main_pages) + (isset($posts) ? count($posts) : 0) + (isset($tours) ? count($tours) : 0)
];
// error_log("Sitemap generated: " . json_encode($stats));
*/

