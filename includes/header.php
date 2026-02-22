<?php
if (!isset($page_meta)) {
    $page_meta = get_page_meta();
}
$site_logo = get_setting('site_logo', '');
$sticky_logo = get_setting('sticky_logo', '');
$site_name = get_setting('site_name', 'Elegant Kaya');
$phone = get_setting('phone', '+254 700 000 000');

// Logo size settings
$logo_height_mobile = intval(get_setting('logo_height_mobile', 50));
$logo_height_desktop = intval(get_setting('logo_height_desktop', 60));
$logo_width_mobile = intval(get_setting('logo_width_mobile', 150));
$logo_width_desktop = intval(get_setting('logo_width_desktop', 200));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- SEO Meta Tags -->
    <title><?php echo e($page_meta['title']); ?></title>
    <meta name="description" content="<?php echo e($page_meta['description']); ?>">
    <meta name="keywords" content="<?php echo e($page_meta['keywords']); ?>">
    <meta name="author" content="<?php echo $site_name; ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="<?php echo current_url(); ?>">
    <link rel="sitemap" type="application/xml" href="<?php echo SITE_URL; ?>/sitemap.xml">
    
    <!-- Open Graph -->
    <?php 
    // Use company logo for all pages (Google search result logo)
    $og_image = SITE_URL . '/elegant_Kaya_Diani_logo.png';
    if (!file_exists($_SERVER['DOCUMENT_ROOT'] . '/elegant_Kaya_Diani_logo.png')) {
        $og_image = $page_meta['image']; // Fallback to page image if logo doesn't exist
    }
    ?>
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo current_url(); ?>">
    <meta property="og:title" content="<?php echo e($page_meta['title']); ?>">
    <meta property="og:description" content="<?php echo e($page_meta['description']); ?>">
    <meta property="og:image" content="<?php echo $og_image; ?>">
    <meta property="og:image:secure_url" content="<?php echo $og_image; ?>">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="<?php echo $site_name; ?>">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo e($page_meta['title']); ?>">
    <meta name="twitter:description" content="<?php echo e($page_meta['description']); ?>">
    <meta name="twitter:image" content="<?php echo $og_image; ?>">
    
    <!-- JSON-LD for Google indexing (Organization + WebSite) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Organization",
          "@id": "<?php echo rtrim(SITE_URL, '/'); ?>/#organization",
          "name": "<?php echo e($site_name); ?>",
          "url": "<?php echo rtrim(SITE_URL, '/'); ?>",
          "logo": { "@type": "ImageObject", "url": "<?php echo $og_image; ?>" },
          "contactPoint": { "@type": "ContactPoint", "telephone": "<?php echo e($phone); ?>", "contactType": "customer service", "areaServed": "KE" }
        },
        {
          "@type": "WebSite",
          "@id": "<?php echo rtrim(SITE_URL, '/'); ?>/#website",
          "url": "<?php echo rtrim(SITE_URL, '/'); ?>",
          "name": "<?php echo e($site_name); ?>",
          "publisher": { "@id": "<?php echo rtrim(SITE_URL, '/'); ?>/#organization" },
          "potentialAction": { "@type": "SearchAction", "target": "<?php echo rtrim(SITE_URL, '/'); ?>/contact?q={search_term_string}", "query-input": "required name=search_term_string" }
        }
      ]
    }
    </script>
    
    <!-- Favicon -->
    <?php $favicon = get_setting('favicon'); ?>
    <?php if ($favicon && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $favicon)): ?>
    <link rel="icon" type="image/png" href="/<?php echo e($favicon); ?>">
    <?php else: ?>
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <?php endif; ?>
    
    <!-- Preload Logos for Instant Switching -->
    <?php if ($site_logo && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $site_logo)): ?>
    <link rel="preload" as="image" href="/<?php echo e($site_logo); ?>">
    <?php endif; ?>
    <?php if ($sticky_logo && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $sticky_logo)): ?>
    <link rel="preload" as="image" href="/<?php echo e($sticky_logo); ?>">
    <?php endif; ?>
    
    <!-- Resource Hints for Performance -->
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://unpkg.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Premium Fonts - Load with font-display swap for instant text -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"></noscript>
    
    <!-- Tailwind CSS - Load immediately for instant styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '<?php echo get_setting('primary_color', '#1a1a2e'); ?>',
                        secondary: '<?php echo get_setting('secondary_color', '#c9a227'); ?>',
                        accent: '<?php echo get_setting('accent_color', '#16213e'); ?>',
                        dark: '#0a0a0f',
                        cream: '#faf8f5',
                        pearl: '#f5f3f0'
                    },
                    fontFamily: {
                        serif: ['Cormorant Garamond', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif']
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome - Defer loading -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>
    
    <!-- AOS Animation - Defer loading -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"></noscript>
    
    <!-- Swiper - Defer loading -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"></noscript>
    
    <style>
        :root {
            --primary: <?php echo get_setting('primary_color', '#1a1a2e'); ?>;
            --secondary: <?php echo get_setting('secondary_color', '#c9a227'); ?>;
            --accent: <?php echo get_setting('accent_color', '#16213e'); ?>;
        }
        
        * { -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
        html { scroll-behavior: smooth; }
        
        body {
            font-family: 'Inter', system-ui, sans-serif;
            font-weight: 400;
            line-height: 1.7;
            color: #1a1a2e;
            background: #faf8f5;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-weight: 600;
            line-height: 1.15;
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #faf8f5; }
        ::-webkit-scrollbar-thumb { background: var(--secondary); border-radius: 4px; }
        ::selection { background: var(--secondary); color: white; }
        
        /* Animations */
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Gold Gradient Text */
        .text-gold-gradient {
            background: linear-gradient(135deg, #c9a227 0%, #f7e7ce 50%, #c9a227 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Premium Buttons */
        .btn-luxury {
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }
        
        .btn-luxury:hover { transform: translateY(-2px); box-shadow: 0 15px 35px rgba(0,0,0,0.15); }
        
        /* Card Hover */
        .card-premium { transition: all 0.5s ease; }
        .card-premium:hover { transform: translateY(-8px); box-shadow: 0 25px 50px rgba(0,0,0,0.12); }
        
        /* Image Zoom */
        .img-reveal { overflow: hidden; }
        .img-reveal img { transition: transform 0.8s ease; }
        .img-reveal:hover img { transform: scale(1.06); }
        
        /* Section Spacing */
        .section-luxury { padding: 100px 0; }
        @media (min-width: 1024px) { .section-luxury { padding: 140px 0; } }
        
        /* Divider */
        .divider-gold {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }
        
        .divider-gold::before, .divider-gold::after {
            content: '';
            height: 1px;
            width: 60px;
            background: linear-gradient(90deg, transparent, var(--secondary), transparent);
        }
        
        /* Header */
        .site-header {
            transition: all 0.3s ease;
        }
        
        .site-header.scrolled {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.06);
        }
        
        .site-header.scrolled .nav-link { color: #1a1a2e; }
        .site-header.scrolled .nav-link:hover { color: var(--secondary); }
        .site-header.scrolled .logo-text { color: #1a1a2e; }
        .site-header.scrolled .header-phone { color: #1a1a2e; }
        .site-header.scrolled .menu-line { background: #1a1a2e; }
        
        /* Mobile Nav */
        .mobile-menu {
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .mobile-menu.open {
            opacity: 1;
            visibility: visible;
        }
        
        .mobile-menu-panel {
            transform: translateX(100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .mobile-menu.open .mobile-menu-panel {
            transform: translateX(0);
        }
        
        /* WhatsApp */
        .whatsapp-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 56px;
            height: 56px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 26px;
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.35);
            z-index: 999;
            transition: all 0.3s ease;
        }
        
        .whatsapp-btn:hover {
            transform: scale(1.08) translateY(-3px);
            box-shadow: 0 10px 30px rgba(37, 211, 102, 0.4);
        }
        
        /* Form Inputs */
        .input-luxury {
            border: 1px solid #e5e5e5;
            padding: 16px 20px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
        }
        
        .input-luxury:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(201, 162, 39, 0.1);
        }
        
        /* Line Clamp */
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        
        /* Responsive Logo */
        .header-logo,
        #header-logo-main,
        #header-logo-sticky {
            height: <?php echo $logo_height_mobile; ?>px !important;
            max-width: <?php echo $logo_width_mobile; ?>px !important;
            width: auto !important;
            object-fit: contain !important;
        }
        
        /* Logo container positioning */
        .header-logo.logo-main,
        .header-logo.logo-sticky {
            position: relative;
        }
        
        .header-logo.logo-main.absolute,
        .header-logo.logo-sticky.absolute {
            position: absolute;
            top: 0;
            left: 0;
        }
        
        @media (min-width: 1024px) {
            .header-logo,
            #header-logo-main,
            #header-logo-sticky {
                height: <?php echo $logo_height_desktop; ?>px !important;
                max-width: <?php echo $logo_width_desktop; ?>px !important;
            }
        }
    </style>
    
    <?php if (get_setting('google_analytics_id')): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo get_setting('google_analytics_id'); ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo get_setting('google_analytics_id'); ?>');
    </script>
    <?php endif; ?>
</head>
<body class="bg-cream">

<?php 
$isHomePage = (basename($_SERVER['PHP_SELF']) == 'index.php' || $_SERVER['REQUEST_URI'] == '/' || $_SERVER['REQUEST_URI'] == '/index.php' || $_SERVER['REQUEST_URI'] == '/index');
$headerTextClass = $isHomePage ? 'text-white' : 'text-primary';
?>

<!-- Header -->
<header id="site-header" class="site-header fixed top-0 left-0 right-0 z-50 <?php echo $isHomePage ? '' : 'scrolled'; ?>">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="flex items-center justify-between h-[70px] lg:h-20">
            
            <!-- Logo -->
            <a href="/" class="flex-shrink-0 relative z-50">
                <?php if ($site_logo && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $site_logo)): ?>
                    <?php 
                    $has_sticky_logo = ($sticky_logo && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $sticky_logo));
                    $show_sticky_initially = !$isHomePage || ($has_sticky_logo && !$isHomePage);
                    ?>
                    <!-- Main Logo (transparent) -->
                    <img src="/<?php echo e($site_logo); ?>?v=<?php echo time(); ?>" alt="<?php echo e($site_name); ?>" 
                         class="object-contain transition-opacity duration-300 header-logo logo-main <?php echo $has_sticky_logo && $show_sticky_initially ? 'opacity-0 absolute' : 'opacity-100'; ?>"
                         id="header-logo-main">
                    <!-- Sticky Logo -->
                    <?php if ($has_sticky_logo): ?>
                    <img src="/<?php echo e($sticky_logo); ?>?v=<?php echo time(); ?>" alt="<?php echo e($site_name); ?>" 
                         class="object-contain transition-opacity duration-300 header-logo logo-sticky <?php echo $show_sticky_initially ? 'opacity-100' : 'opacity-0 absolute'; ?>"
                         id="header-logo-sticky">
                    <?php endif; ?>
                <?php else: ?>
                    <span class="logo-text text-xl lg:text-2xl font-serif font-semibold <?php echo $headerTextClass; ?> transition-colors">
                        Elegant<span class="text-secondary">Kaya</span>
                    </span>
                <?php endif; ?>
            </a>
            
            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center">
                <a href="/" class="nav-link px-4 py-2 text-[13px] font-medium <?php echo $headerTextClass; ?> hover:text-secondary transition-colors">Home</a>
                <a href="/about" class="nav-link px-4 py-2 text-[13px] font-medium <?php echo $headerTextClass; ?> hover:text-secondary transition-colors">About</a>
                <a href="/villa" class="nav-link px-4 py-2 text-[13px] font-medium <?php echo $headerTextClass; ?> hover:text-secondary transition-colors">The Villa</a>
                <a href="/wine-tours" class="nav-link px-4 py-2 text-[13px] font-medium <?php echo $headerTextClass; ?> hover:text-secondary transition-colors">Wine Tours</a>
                <a href="/wine-dinners" class="nav-link px-4 py-2 text-[13px] font-medium <?php echo $headerTextClass; ?> hover:text-secondary transition-colors">Wine Dinners</a>
                <a href="/explore-diani" class="nav-link px-4 py-2 text-[13px] font-medium <?php echo $headerTextClass; ?> hover:text-secondary transition-colors">Explore</a>
                <a href="/contact" class="nav-link px-4 py-2 text-[13px] font-medium <?php echo $headerTextClass; ?> hover:text-secondary transition-colors">Contact</a>
            </nav>
            
            <!-- Right Side -->
            <div class="flex items-center gap-3">
                <!-- Phone -->
                <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $phone); ?>" class="hidden lg:flex items-center gap-2 header-phone <?php echo $headerTextClass; ?> hover:text-secondary transition-colors text-[13px] font-medium">
                    <i class="fas fa-phone text-secondary text-xs"></i>
                    <span><?php echo $phone; ?></span>
                </a>
                
                <!-- Book Button -->
                <a href="/villa#packages" class="hidden lg:block bg-secondary hover:bg-primary text-white px-5 py-2.5 text-[13px] font-semibold transition-all ml-4">
                    Book Now
                </a>
                
                <!-- Mobile Toggle -->
                <button id="menu-toggle" class="lg:hidden w-10 h-10 flex flex-col items-center justify-center gap-[5px] relative z-50" aria-label="Menu">
                    <span class="menu-line w-5 h-[2px] <?php echo $isHomePage ? 'bg-white' : 'bg-primary'; ?> transition-all origin-center"></span>
                    <span class="menu-line w-5 h-[2px] <?php echo $isHomePage ? 'bg-white' : 'bg-primary'; ?> transition-all"></span>
                    <span class="menu-line w-5 h-[2px] <?php echo $isHomePage ? 'bg-white' : 'bg-primary'; ?> transition-all origin-center"></span>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div id="mobile-menu" class="mobile-menu fixed inset-0 z-40 lg:hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeMenu()"></div>
    <div class="mobile-menu-panel absolute top-0 right-0 w-full max-w-sm h-full bg-primary overflow-y-auto">
        <div class="p-8 pt-24">
            <nav class="space-y-1">
                <a href="/" class="block py-3 text-lg text-white hover:text-secondary transition-colors border-b border-white/10">Home</a>
                <a href="/about" class="block py-3 text-lg text-white hover:text-secondary transition-colors border-b border-white/10">About</a>
                <a href="/villa" class="block py-3 text-lg text-white hover:text-secondary transition-colors border-b border-white/10">The Villa</a>
                <a href="/wine-tours" class="block py-3 text-lg text-white hover:text-secondary transition-colors border-b border-white/10">Wine Tours</a>
                <a href="/wine-dinners" class="block py-3 text-lg text-white hover:text-secondary transition-colors border-b border-white/10">Wine Dinners</a>
                <a href="/explore-diani" class="block py-3 text-lg text-white hover:text-secondary transition-colors border-b border-white/10">Explore Diani</a>
                <a href="/blog" class="block py-3 text-lg text-white hover:text-secondary transition-colors border-b border-white/10">Blog</a>
                <a href="/contact" class="block py-3 text-lg text-white hover:text-secondary transition-colors border-b border-white/10">Contact</a>
            </nav>
            
            <div class="mt-8">
                <a href="/villa#packages" class="block w-full bg-secondary text-white text-center py-3.5 font-semibold hover:bg-white hover:text-primary transition-all">
                    Book Your Stay
                </a>
            </div>
            
            <div class="mt-8 flex items-center justify-center gap-3">
                <a href="https://www.facebook.com/share/1BGryhYNRt/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-secondary transition-colors"><i class="fab fa-facebook-f text-sm"></i></a>
                <a href="https://www.instagram.com/elegantkaya_luxury?igsh=ZTh6bGs0ZmM3bXBw&utm_source=qr" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-secondary transition-colors"><i class="fab fa-instagram text-sm"></i></a>
                <a href="https://www.youtube.com/@Elegantkaya" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-secondary transition-colors"><i class="fab fa-youtube text-sm"></i></a>
                <a href="https://www.tiktok.com/@elegantkayadiani?_r=1&_t=ZS-93YaQBKMFs8" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-secondary transition-colors"><i class="fab fa-tiktok text-sm"></i></a>
            </div>
            
            <div class="mt-6 text-center text-white/50 text-sm">
                <p><?php echo $phone; ?></p>
                <p><?php echo get_setting('email', 'info@elegantkaya.com'); ?></p>
            </div>
        </div>
    </div>
</div>

<!-- WhatsApp -->
<a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', get_setting('whatsapp_number', '')); ?>" target="_blank" class="whatsapp-btn" aria-label="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<script>
(function() {
    const header = document.getElementById('site-header');
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuLines = document.querySelectorAll('.menu-line');
    const isHomePage = <?php echo $isHomePage ? 'true' : 'false'; ?>;
    let isOpen = false;
    
    function handleScroll() {
        const mainLogo = document.getElementById('header-logo-main');
        const stickyLogo = document.getElementById('header-logo-sticky');
        
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
            // Show sticky logo, hide main logo
            if (mainLogo && stickyLogo) {
                mainLogo.classList.remove('opacity-100');
                mainLogo.classList.add('opacity-0', 'absolute');
                stickyLogo.classList.remove('opacity-0', 'absolute');
                stickyLogo.classList.add('opacity-100');
            }
            if (!isOpen) {
                menuLines.forEach(line => {
                    line.classList.remove('bg-white');
                    line.classList.add('bg-primary');
                });
            }
        } else if (isHomePage) {
            header.classList.remove('scrolled');
            // Show main logo, hide sticky logo
            if (mainLogo && stickyLogo) {
                mainLogo.classList.remove('opacity-0', 'absolute');
                mainLogo.classList.add('opacity-100');
                stickyLogo.classList.remove('opacity-100');
                stickyLogo.classList.add('opacity-0', 'absolute');
            }
            if (!isOpen) {
                menuLines.forEach(line => {
                    line.classList.add('bg-white');
                    line.classList.remove('bg-primary');
                });
            }
        }
    }
    
    menuToggle.addEventListener('click', function() {
        isOpen = !isOpen;
        mobileMenu.classList.toggle('open');
        
        if (isOpen) {
            menuLines[0].style.transform = 'rotate(45deg) translate(3px, 3px)';
            menuLines[1].style.opacity = '0';
            menuLines[2].style.transform = 'rotate(-45deg) translate(3px, -3px)';
            menuLines.forEach(line => {
                line.classList.remove('bg-primary');
                line.classList.add('bg-white');
            });
            document.body.style.overflow = 'hidden';
        } else {
            menuLines[0].style.transform = '';
            menuLines[1].style.opacity = '1';
            menuLines[2].style.transform = '';
            handleScroll();
            document.body.style.overflow = '';
        }
    });
    
    window.closeMenu = function() {
        isOpen = false;
        mobileMenu.classList.remove('open');
        menuLines[0].style.transform = '';
        menuLines[1].style.opacity = '1';
        menuLines[2].style.transform = '';
        handleScroll();
        document.body.style.overflow = '';
    };
    
    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMenu);
    });
    
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
})();
</script>
