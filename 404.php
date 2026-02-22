<?php
require_once 'config.php';
require_once 'functions.php';

http_response_code(404);

$page_meta = get_page_meta(
    'Page Not Found - Elegant Kaya',
    'The page you are looking for could not be found.',
    ''
);
?>
<?php include 'includes/header.php'; ?>

<section class="min-h-[60vh] flex items-center justify-center py-20">
    <div class="container mx-auto px-4 text-center">
        <div class="max-w-lg mx-auto">
            <div class="text-secondary text-9xl font-bold mb-6">404</div>
            <h1 class="text-4xl font-serif font-bold text-primary mb-4">Page Not Found</h1>
            <p class="text-xl text-gray-600 mb-8">
                The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/" class="btn-primary">
                    <i class="fas fa-home mr-2"></i> Go Home
                </a>
                <a href="/contact" class="btn-secondary">
                    <i class="fas fa-envelope mr-2"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

