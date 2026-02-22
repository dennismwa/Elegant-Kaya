<?php
/**
 * Elegant Kaya - Helper Functions
 */

// Sanitize input
function clean_input($data) {
    if ($data === null) return '';
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Generate slug from title
function generate_slug($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    if (function_exists('iconv')) {
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    }
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    if (empty($text)) {
        return 'n-a';
    }
    return $text;
}

// Format price
function format_price($amount, $currency = 'USD') {
    $symbols = [
        'USD' => '$',
        'KES' => 'KES ',
        'EUR' => '€',
        'GBP' => '£'
    ];
    $symbol = $symbols[$currency] ?? $currency . ' ';
    return $symbol . number_format($amount, 0);
}

// Time ago function
function time_ago($datetime) {
    if (!$datetime) return 'N/A';
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return $diff . ' seconds ago';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    if ($diff < 2592000) return floor($diff / 604800) . ' weeks ago';
    if ($diff < 31536000) return floor($diff / 2592000) . ' months ago';
    return floor($diff / 31536000) . ' years ago';
}

// Generate booking reference
function generate_booking_reference($type = 'VILLA') {
    $prefix = strtoupper(substr($type, 0, 3));
    return $prefix . '-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
}

// Send email function
function send_email($to, $subject, $message, $from_name = 'Elegant Kaya') {
    $from_email = get_setting('email', 'info@elegantkaya.com');
    $headers = "From: $from_name <$from_email>\r\n";
    $headers .= "Reply-To: $from_email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return @mail($to, $subject, $message, $headers);
}

// Get page meta tags
function get_page_meta($title = '', $description = '', $keywords = '', $image = '') {
    $site_name = get_setting('site_name', 'Elegant Kaya');
    $default_title = get_setting('meta_title', 'Elegant Kaya - Luxury Villa in Diani, Kenya');
    $default_description = get_setting('meta_description', 'Experience coastal luxury at Elegant Kaya villa in Diani Beach, Kenya.');
    $default_keywords = get_setting('meta_keywords', 'Diani villa, Kenya luxury accommodation, wine tours');
    
    $page_title = $title ? $title : $default_title;
    $page_description = $description ? $description : $default_description;
    $page_keywords = $keywords ? $keywords : $default_keywords;
    
    // Default to company logo for all pages (Google search result logo)
    $default_logo = SITE_URL . '/elegant_Kaya_Diani_logo.png';
    // Check if logo exists, otherwise fallback
    if (!file_exists($_SERVER['DOCUMENT_ROOT'] . '/elegant_Kaya_Diani_logo.png')) {
        $default_logo = SITE_URL . '/IMG_4243.jpg';
    }
    
    $page_image = $image ? $image : $default_logo;
    
    return [
        'title' => $page_title,
        'description' => $page_description,
        'keywords' => $page_keywords,
        'image' => $page_image
    ];
}

// Log activity
function log_activity($admin_id, $action, $entity_type = null, $entity_id = null, $description = null) {
    global $pdo;
    if (!$pdo) return false;
    
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_log (admin_id, action, entity_type, entity_id, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$admin_id, $action, $entity_type, $entity_id, $description, $ip, $user_agent]);
        return true;
    } catch (Exception $e) {
        error_log("Activity log error: " . $e->getMessage());
        return false;
    }
}

// Track page view
function track_page_view($page_url, $page_title = null) {
    global $pdo;
    if (!$pdo) return false;
    
    $visit_date = date('Y-m-d');
    
    try {
        $stmt = $pdo->prepare("INSERT INTO page_views (page_url, page_title, visit_date, visit_count) VALUES (?, ?, ?, 1) ON DUPLICATE KEY UPDATE visit_count = visit_count + 1, updated_at = CURRENT_TIMESTAMP");
        $stmt->execute([$page_url, $page_title, $visit_date]);
        return true;
    } catch (Exception $e) {
        error_log("Page view tracking error: " . $e->getMessage());
        return false;
    }
}

// Upload file
function upload_file($file, $folder = 'general') {
    $target_dir = UPLOAD_PATH . $folder . '/';
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'ico', 'svg'];
    
    if (!in_array($file_extension, $allowed_types)) {
        return false;
    }
    
    if ($file['size'] > 10000000) { // 10MB
        return false;
    }
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        // Return relative path from root
        return 'uploads/' . $folder . '/' . $new_filename;
    }
    
    return false;
}

// Pagination
function paginate($total_records, $per_page = 10, $current_page = 1) {
    $total_pages = ceil($total_records / $per_page);
    $offset = ($current_page - 1) * $per_page;
    
    return [
        'total_pages' => $total_pages,
        'current_page' => $current_page,
        'per_page' => $per_page,
        'offset' => $offset,
        'total_records' => $total_records
    ];
}

// Get testimonials
function get_testimonials($limit = 6) {
    global $pdo;
    if (!$pdo) return [];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE status = 'active' ORDER BY id DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Get testimonials error: " . $e->getMessage());
        return [];
    }
}

// Get blog posts
function get_blog_posts($limit = null, $offset = 0) {
    global $pdo;
    if (!$pdo) return [];
    
    try {
        $sql = "SELECT * FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC";
        if ($limit) $sql .= " LIMIT " . intval($limit) . " OFFSET " . intval($offset);
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Get blog posts error: " . $e->getMessage());
        return [];
    }
}

// Check admin authentication
function check_admin_auth() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: /admin/login');
        exit;
    }
}

// Check admin permission
function has_permission($permission) {
    if (!isset($_SESSION['admin_role'])) return false;
    if ($_SESSION['admin_role'] === 'super_admin') return true;
    
    $permissions = json_decode($_SESSION['admin_permissions'] ?? '[]', true);
    return in_array($permission, $permissions);
}

// Escape output
function e($string) {
    if ($string === null) return '';
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Get current URL (path only for canonical - no query string)
function current_url() {
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = (strpos($uri, '?') !== false) ? substr($uri, 0, strpos($uri, '?')) : $uri;
    $path = ($path === '') ? '/' : $path;
    if ($path !== '/' && substr($path, -1) === '/') {
        $path = rtrim($path, '/');
    }
    return rtrim(SITE_URL, '/') . ($path === '/' ? '/' : $path);
}

// Redirect helper
function redirect($url, $status = 302) {
    header("Location: $url", true, $status);
    exit;
}

// JSON response
function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Generate SEO schema
function generate_schema($type, $data = []) {
    $schemas = [
        'organization' => [
            "@context" => "https://schema.org",
            "@type" => "Organization",
            "name" => get_setting('site_name', 'Elegant Kaya'),
            "url" => SITE_URL,
            "logo" => SITE_URL . '/elegant_Kaya_Diani_logo.png',
            "image" => SITE_URL . '/elegant_Kaya_Diani_logo.png',
            "contactPoint" => [
                "@type" => "ContactPoint",
                "telephone" => get_setting('phone'),
                "contactType" => "customer service",
                "email" => get_setting('email')
            ],
            "address" => [
                "@type" => "PostalAddress",
                "addressLocality" => "Diani",
                "addressCountry" => "KE"
            ]
        ],
        'local_business' => [
            "@context" => "https://schema.org",
            "@type" => "LodgingBusiness",
            "name" => get_setting('site_name', 'Elegant Kaya'),
            "image" => $data['image'] ?? SITE_URL . '/IMG_4243.jpg',
            "url" => SITE_URL,
            "telephone" => get_setting('phone'),
            "priceRange" => "$$$",
            "address" => [
                "@type" => "PostalAddress",
                "streetAddress" => get_setting('address'),
                "addressLocality" => "Diani",
                "addressCountry" => "KE"
            ]
        ]
    ];
    
    return '<script type="application/ld+json">' . json_encode($schemas[$type] ?? []) . '</script>';
}
