<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions.php';
check_admin_auth();

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Dashboard'; ?> - Admin | Elegant Kaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1a1a2e',
                        secondary: '#c9a227',
                        accent: '#16213e',
                        dark: '#0f0f1a',
                        cream: '#faf9f7'
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        
        /* Sidebar */
        .sidebar { background: linear-gradient(180deg, #1a1a2e 0%, #0f0f1a 100%); }
        
        .nav-item {
            display: flex;
            align-items: center;
            padding: 10px 16px;
            margin: 2px 8px;
            border-radius: 8px;
            color: rgba(255,255,255,0.6);
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .nav-item:hover {
            background: rgba(201, 162, 39, 0.1);
            color: #c9a227;
        }
        
        .nav-item.active {
            background: rgba(201, 162, 39, 0.15);
            color: #c9a227;
        }
        
        .nav-item i {
            width: 20px;
            font-size: 14px;
            margin-right: 12px;
            text-align: center;
        }
        
        .nav-section {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            padding: 20px 24px 8px;
        }
        
        /* Scrollbar */
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(201, 162, 39, 0.3); border-radius: 4px; }
        
        /* Card hover */
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        
        /* Mobile sidebar */
        @media (max-width: 1024px) {
            .sidebar-panel {
                transform: translateX(-100%);
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .sidebar-panel.active { transform: translateX(0); }
            .main-area { margin-left: 0 !important; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Mobile Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>
    
    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar-panel sidebar fixed top-0 left-0 h-full w-64 z-50 flex flex-col">
        <!-- Logo -->
        <div class="flex items-center justify-between px-5 py-4 border-b border-white/10">
            <a href="/admin/" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-secondary rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-sm">EK</span>
                </div>
                <span class="text-white font-semibold">Elegant Kaya</span>
            </a>
            <button onclick="toggleSidebar()" class="lg:hidden text-white/60 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto sidebar-scroll py-4">
            <a href="/admin/" class="nav-item <?php echo $current_page === 'index' ? 'active' : ''; ?>">
                <i class="fas fa-grid-2"></i>
                <span>Dashboard</span>
            </a>
            
            <div class="nav-section">Bookings</div>
            <a href="/admin/bookings" class="nav-item <?php echo $current_page === 'bookings' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-check"></i>
                <span>All Bookings</span>
            </a>
            <a href="/admin/payments" class="nav-item <?php echo $current_page === 'payments' ? 'active' : ''; ?>">
                <i class="fas fa-credit-card"></i>
                <span>Payments</span>
            </a>
            
            <div class="nav-section">Content</div>
            <a href="/admin/villas" class="nav-item <?php echo $current_page === 'villas' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>
                <span>Villa Packages</span>
            </a>
            <a href="/admin/wine-tours" class="nav-item <?php echo $current_page === 'wine-tours' ? 'active' : ''; ?>">
                <i class="fas fa-wine-glass"></i>
                <span>Wine Tours</span>
            </a>
            <a href="/admin/dinners" class="nav-item <?php echo $current_page === 'dinners' ? 'active' : ''; ?>">
                <i class="fas fa-utensils"></i>
                <span>Wine Dinners</span>
            </a>
            <a href="/admin/blogs" class="nav-item <?php echo $current_page === 'blogs' ? 'active' : ''; ?>">
                <i class="fas fa-newspaper"></i>
                <span>Blog Posts</span>
            </a>
            <a href="/admin/testimonials" class="nav-item <?php echo $current_page === 'testimonials' ? 'active' : ''; ?>">
                <i class="fas fa-quote-left"></i>
                <span>Testimonials</span>
            </a>
            <a href="/admin/gallery" class="nav-item <?php echo $current_page === 'gallery' ? 'active' : ''; ?>">
                <i class="fas fa-images"></i>
                <span>Gallery</span>
            </a>
            
            <div class="nav-section">Marketing</div>
            <a href="/admin/leads" class="nav-item <?php echo $current_page === 'leads' ? 'active' : ''; ?>">
                <i class="fas fa-user-plus"></i>
                <span>Leads</span>
            </a>
            <a href="/admin/subscribers" class="nav-item <?php echo $current_page === 'subscribers' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i>
                <span>Newsletter</span>
            </a>
            
            <div class="nav-section">Analytics</div>
            <a href="/admin/reports" class="nav-item <?php echo $current_page === 'reports' ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i>
                <span>Reports</span>
            </a>
            <a href="/admin/analytics" class="nav-item <?php echo $current_page === 'analytics' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i>
                <span>Analytics</span>
            </a>
            
            <div class="nav-section">Settings</div>
            <a href="/admin/settings" class="nav-item <?php echo $current_page === 'settings' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i>
                <span>General</span>
            </a>
            <a href="/admin/payment-settings" class="nav-item <?php echo $current_page === 'payment-settings' ? 'active' : ''; ?>">
                <i class="fas fa-wallet"></i>
                <span>Payments</span>
            </a>
            <a href="/admin/seo" class="nav-item <?php echo $current_page === 'seo' ? 'active' : ''; ?>">
                <i class="fas fa-search"></i>
                <span>SEO</span>
            </a>
            <a href="/admin/users" class="nav-item <?php echo $current_page === 'users' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
        </nav>
        
        <!-- User -->
        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-secondary/20 rounded-full flex items-center justify-center text-secondary font-semibold text-sm">
                    <?php echo strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)); ?>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-medium truncate"><?php echo e($_SESSION['admin_name'] ?? 'Admin'); ?></p>
                    <p class="text-white/40 text-xs"><?php echo ucfirst($_SESSION['admin_role'] ?? 'admin'); ?></p>
                </div>
                <a href="/admin/logout" class="text-white/40 hover:text-red-400 transition p-2" title="Logout">
                    <i class="fas fa-sign-out-alt text-sm"></i>
                </a>
            </div>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="main-area lg:ml-64 min-h-screen">
        <!-- Top Header -->
        <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
            <div class="flex items-center justify-between px-4 lg:px-6 h-16">
                <!-- Left: Menu & Title -->
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="lg:hidden w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 rounded-lg">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="text-lg font-semibold text-gray-900"><?php echo $page_title ?? 'Dashboard'; ?></h1>
                    </div>
                </div>
                
                <!-- Right: Actions -->
                <div class="flex items-center gap-2">
                    <!-- View Site -->
                    <a href="/" target="_blank" class="hidden sm:flex items-center gap-2 px-3 py-2 text-gray-600 hover:text-primary hover:bg-gray-100 rounded-lg transition text-sm">
                        <i class="fas fa-external-link-alt text-xs"></i>
                        <span>View Site</span>
                    </a>
                    
                    <!-- Notifications -->
                    <button class="relative w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <i class="fas fa-bell"></i>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                    
                    <!-- User Dropdown -->
                    <div class="flex items-center gap-3 pl-3 border-l border-gray-200 ml-2">
                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-medium text-gray-900"><?php echo e($_SESSION['admin_name'] ?? 'Admin'); ?></p>
                        </div>
                        <div class="w-9 h-9 bg-primary text-white rounded-full flex items-center justify-center font-semibold text-sm">
                            <?php echo strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)); ?>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Page Content -->
        <div class="p-4 lg:p-6">

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('mobile-overlay').classList.toggle('hidden');
}
</script>
