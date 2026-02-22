<?php
require_once 'config.php';
require_once 'functions.php';

// Get tour slug from URL
$slug = $_GET['slug'] ?? '';

// Tour data (would come from database in production)
$tours = [
    'kenya' => [
        'name' => 'Kenya Wine Regions Discovery',
        'location' => 'Naivasha & Rift Valley, Kenya',
        'duration' => '4 Days / 3 Nights',
        'group_size' => '6-10 People',
        'languages' => 'English, Swahili',
        'tour_type' => 'Wine & Safari',
        'difficulty' => 'Easy',
        'status' => 'Available Now',
        'dates' => 'April 10-13, 2025',
        'price' => 'KES 85,000',
        'price_usd' => '$650',
        'child_price' => 'KES 55,000 ($420)',
        'deposit' => '$250',
        'image' => '/IMG_4284.jpg',
        'overview' => 'Discover Kenya\'s emerging wine scene on this unique 4-day journey through the stunning Rift Valley and Lake Naivasha region. Experience the surprising world of East African viticulture, where high-altitude vineyards produce exceptional wines against a backdrop of breathtaking landscapes and incredible wildlife.',
        'highlights' => [
            'Rift Valley Wine Estate visit',
            'Lake Naivasha boat safari',
            'Hell\'s Gate National Park tour',
            'Wine & Nyama Choma pairing experience',
            'Crescent Island walking safari',
            'Local community visit'
        ],
        'itinerary' => [
            ['day' => 1, 'title' => 'Nairobi to Lake Naivasha', 'description' => 'Depart Nairobi for Lake Naivasha (2 hours). Stop at the Great Rift Valley viewpoint for photos. Check into lakeside lodge. Afternoon boat safari on Lake Naivasha to see hippos, fish eagles, and waterbuck. Welcome wine tasting dinner.', 'activities' => 'Scenic Drive, Boat Safari, Wine Dinner'],
            ['day' => 2, 'title' => 'Rift Valley Wine Estate', 'description' => 'Full day at Kenya\'s premier wine estate. Vineyard tour learning about high-altitude viticulture. Wine tasting of Sauvignon Blanc, Colombard, and red blends. Gourmet lunch paired with wines. Visit flower farms that have transitioned to grape growing.', 'activities' => 'Vineyard Tour, Wine Tasting, Gourmet Lunch'],
            ['day' => 3, 'title' => 'Hell\'s Gate & Crescent Island', 'description' => 'Morning cycling or walking safari through Hell\'s Gate National Park among zebras and giraffes. Afternoon visit to Crescent Island for walking safari with wildlife. Evening wine & Nyama Choma pairing dinner under the stars.', 'activities' => 'Hell\'s Gate, Walking Safari, Nyama Choma'],
            ['day' => 4, 'title' => 'Community Visit & Return', 'description' => 'Visit local women\'s cooperative and artisan market. Final wine tasting and brunch. Scenic return drive to Nairobi with optional stop at Mai Mahiu viewpoint.', 'activities' => 'Community Visit, Wine Brunch, Return']
        ],
        'included' => [
            'Accommodation' => ['3 nights lakeside lodge', 'All breakfasts included'],
            'Meals & Wine' => ['All wine tastings', '2 gourmet lunches', '2 wine pairing dinners'],
            'Transport & Activities' => ['4x4 safari vehicle', 'Boat safari', 'All park fees'],
            'Extras' => ['Expert wine guide', 'Bottled water']
        ],
        'excluded' => ['International flights', 'Travel insurance', 'Personal expenses', 'Tips & gratuities', 'Wine purchases']
    ],
    'south-africa' => [
        'name' => 'Stellenbosch & Franschhoek Wine Tour',
        'location' => 'Cape Winelands, South Africa',
        'duration' => '8 Days / 7 Nights',
        'group_size' => '8-12 People',
        'languages' => 'English',
        'tour_type' => 'Wine Tour',
        'difficulty' => 'Easy',
        'status' => 'Available Now',
        'dates' => 'March 15-22, 2025',
        'price' => '$2,500',
        'price_usd' => '$2,500',
        'child_price' => '$1,875',
        'deposit' => '$750',
        'image' => '/south-africa-wine-tour.jpg',
        'overview' => 'Experience the breathtaking Cape Winelands on this curated 8-day wine journey through South Africa\'s most prestigious wine regions. From the historic streets of Stellenbosch to the French-inspired beauty of Franschhoek, discover world-class wines, meet passionate winemakers, and savor gourmet cuisine paired with award-winning vintages.',
        'highlights' => [
            'Visit 10+ premium wine estates',
            'Private winemaker sessions',
            'Luxury 4-star accommodations',
            'Gourmet food & wine pairings',
            'Cape Town city exploration',
            'Table Mountain excursion'
        ],
        'itinerary' => [
            ['day' => 1, 'title' => 'Arrival in Cape Town', 'description' => 'Welcome to South Africa! Upon arrival at Cape Town International Airport, greeted by team. Transfer to luxury hotel. Evening welcome dinner with wine introduction.', 'activities' => 'Airport Transfer, Welcome Dinner, Wine Introduction'],
            ['day' => 2, 'title' => 'Stellenbosch Wine Route', 'description' => 'Begin wine journey in historic Stellenbosch. Visit three renowned estates including Kanonkop and Rust en Vrede. Learn about Pinotage. Gourmet lunch at a vineyard restaurant.', 'activities' => '3 Wine Estates, Vineyard Lunch, Pinotage Tasting'],
            ['day' => 3, 'title' => 'Franschhoek Valley', 'description' => 'Explore the "French Corner" of South Africa. Visit Huguenot Memorial. Tour prestigious estates like La Motte and Haute Cabrière. Enjoy the famous Franschhoek Wine Tram experience.', 'activities' => 'Wine Tram, 4 Estates, French Cuisine'],
            ['day' => 4, 'title' => 'Paarl & Wellington', 'description' => 'Discover hidden gems in Paarl and Wellington wine regions. Private cellar tours. Blending workshop.', 'activities' => 'Cellar Tours, Blending Workshop'],
            ['day' => 5, 'title' => 'Constantia Valley', 'description' => 'Visit Africa\'s oldest wine region. Explore historic Groot Constantia. Wine & chocolate pairing.', 'activities' => 'Groot Constantia, Chocolate Pairing'],
            ['day' => 6, 'title' => 'Cape Town Exploration', 'description' => 'Table Mountain cable car. V&A Waterfront. Free time for shopping. Sunset dinner cruise.', 'activities' => 'Table Mountain, V&A Waterfront, Dinner Cruise'],
            ['day' => 7, 'title' => 'Cape Peninsula', 'description' => 'Scenic drive to Cape Point. Visit Boulder\'s Beach penguins. Chapman\'s Peak Drive. Farewell dinner.', 'activities' => 'Cape Point, Penguins, Farewell Dinner'],
            ['day' => 8, 'title' => 'Departure', 'description' => 'Leisurely breakfast. Airport transfer. End of tour.', 'activities' => 'Breakfast, Airport Transfer']
        ],
        'included' => [
            'Accommodation' => ['7 nights 4-star hotels', 'Boutique wine lodges', 'Daily breakfast included'],
            'Meals' => ['7 breakfasts', '5 gourmet lunches', '4 dinners with wine pairing'],
            'Transportation' => ['Airport transfers', 'Luxury minivan throughout', 'Wine Tram tickets'],
            'Wine & Activities' => ['All wine tastings (10+ estates)', 'Expert guide', 'Group activities', 'Entrance fees']
        ],
        'excluded' => ['International flights', 'Travel insurance', 'Personal expenses', 'Optional activities', 'Tips & gratuities', 'Wine purchases']
    ]
];

// Get tour or redirect
if (!isset($tours[$slug])) {
    header('Location: /wine-tours');
    exit;
}

$tour = $tours[$slug];

track_page_view('/wine-tour/' . $slug, $tour['name'] . ' - Elegant Kaya');

$page_meta = get_page_meta(
    $tour['name'] . ' | Wine Tours - Elegant Kaya',
    $tour['overview'],
    'wine tour ' . $tour['location'] . ', ' . $tour['name']
);
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="relative h-[60vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="<?php echo $tour['image']; ?>" alt="<?php echo e($tour['name']); ?>" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/40 to-black/70"></div>
    </div>
    
    <div class="relative z-10 text-center text-white px-4 max-w-4xl mx-auto" data-aos="fade-up">
        <span class="bg-secondary text-white px-4 py-2 rounded-full text-sm font-semibold mb-4 inline-block">
            <?php echo $tour['duration']; ?>
        </span>
        <h1 class="text-4xl md:text-6xl font-serif font-bold mb-4"><?php echo e($tour['name']); ?></h1>
        <p class="text-xl md:text-2xl mb-6 text-pearl/90">
            <i class="fas fa-map-marker-alt mr-2"></i> <?php echo e($tour['location']); ?>
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <span class="bg-white/20 backdrop-blur px-4 py-2 rounded-lg">
                <i class="fas fa-users mr-2"></i> <?php echo $tour['group_size']; ?>
            </span>
            <span class="bg-white/20 backdrop-blur px-4 py-2 rounded-lg">
                <i class="fas fa-calendar mr-2"></i> <?php echo $tour['dates']; ?>
            </span>
        </div>
    </div>
</section>

<!-- Quick Info Bar -->
<section class="bg-primary text-white py-6">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-center gap-8 text-center">
            <div>
                <p class="text-secondary font-semibold">Duration</p>
                <p class="font-bold"><?php echo $tour['duration']; ?></p>
            </div>
            <div>
                <p class="text-secondary font-semibold">Group Size</p>
                <p class="font-bold"><?php echo $tour['group_size']; ?></p>
            </div>
            <div>
                <p class="text-secondary font-semibold">Languages</p>
                <p class="font-bold"><?php echo $tour['languages']; ?></p>
            </div>
            <div>
                <p class="text-secondary font-semibold">Tour Type</p>
                <p class="font-bold"><?php echo $tour['tour_type']; ?></p>
            </div>
            <div>
                <p class="text-secondary font-semibold">Difficulty</p>
                <p class="font-bold"><?php echo $tour['difficulty']; ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Left Content -->
            <div class="lg:col-span-2">
                <!-- Overview -->
                <div class="mb-12" data-aos="fade-up">
                    <h2 class="section-title">Tour Overview</h2>
                    <p class="text-lg text-gray-700 leading-relaxed"><?php echo e($tour['overview']); ?></p>
                </div>
                
                <!-- Highlights -->
                <div class="mb-12" data-aos="fade-up">
                    <h2 class="section-title">Tour Highlights</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach ($tour['highlights'] as $highlight): ?>
                        <div class="flex items-start bg-pearl rounded-lg p-4">
                            <i class="fas fa-check-circle text-secondary mt-1 mr-3"></i>
                            <span class="text-gray-700"><?php echo e($highlight); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Itinerary -->
                <div class="mb-12" data-aos="fade-up">
                    <h2 class="section-title">Day-by-Day Itinerary</h2>
                    <div class="space-y-6">
                        <?php foreach ($tour['itinerary'] as $day): ?>
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                            <div class="bg-primary text-white px-6 py-4 flex items-center justify-between">
                                <h3 class="text-xl font-serif font-bold">Day <?php echo $day['day']; ?>: <?php echo e($day['title']); ?></h3>
                            </div>
                            <div class="p-6">
                                <p class="text-gray-700 mb-4"><?php echo e($day['description']); ?></p>
                                <p class="text-sm text-secondary font-semibold">
                                    <i class="fas fa-hiking mr-2"></i> Activities: <?php echo e($day['activities']); ?>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- What's Included -->
                <div class="mb-12" data-aos="fade-up">
                    <h2 class="section-title">What's Included</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php foreach ($tour['included'] as $category => $items): ?>
                        <div class="bg-green-50 rounded-xl p-6">
                            <h3 class="font-bold text-green-800 mb-3">
                                <i class="fas fa-check-circle mr-2"></i> <?php echo $category; ?>
                            </h3>
                            <ul class="space-y-2">
                                <?php foreach ($items as $item): ?>
                                <li class="text-gray-700 flex items-start">
                                    <span class="text-green-600 mr-2">•</span> <?php echo e($item); ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- What's Not Included -->
                <div data-aos="fade-up">
                    <h2 class="section-title">What's Not Included</h2>
                    <div class="bg-red-50 rounded-xl p-6">
                        <ul class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <?php foreach ($tour['excluded'] as $item): ?>
                            <li class="text-gray-700 flex items-start">
                                <i class="fas fa-times text-red-500 mr-2 mt-1"></i> <?php echo e($item); ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar - Booking Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-2xl p-8 sticky top-24" data-aos="fade-left">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-primary mb-2">Book This Tour</h3>
                        <p class="text-gray-600">Contact us for pricing and availability</p>
                    </div>
                    
                    <div class="border-t border-gray-200 py-6 space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Duration:</span>
                            <span class="font-bold"><?php echo $tour['duration']; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Group Size:</span>
                            <span class="font-bold"><?php echo $tour['group_size']; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Next Date:</span>
                            <span class="font-bold"><?php echo $tour['dates']; ?></span>
                        </div>
                    </div>
                    
                    <a href="/contact?inquiry=wine-tour&tour=<?php echo $slug; ?>" class="block w-full btn-primary text-center text-lg py-4 mb-4">
                        <i class="fas fa-calendar-check mr-2"></i> Book Now
                    </a>
                    
                    <a href="/contact?inquiry=wine-tour&tour=<?php echo $slug; ?>" class="block w-full btn-secondary text-center">
                        <i class="fas fa-question-circle mr-2"></i> Ask a Question
                    </a>
                    
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <p class="text-sm text-gray-500 text-center">
                            <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                            Secure booking • Flexible cancellation
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-primary text-white">
    <div class="container mx-auto px-4 text-center" data-aos="zoom-in">
        <h2 class="text-4xl font-serif font-bold mb-6">Ready for an Unforgettable Wine Journey?</h2>
        <p class="text-xl text-pearl/90 mb-8 max-w-2xl mx-auto">
            Join us on this incredible adventure through <?php echo e($tour['location']); ?>
        </p>
        <a href="/contact?inquiry=wine-tour&tour=<?php echo $slug; ?>" class="bg-white text-primary hover:bg-secondary hover:text-white px-8 py-4 rounded font-semibold transition text-lg">
            <i class="fas fa-envelope mr-2"></i> Inquire Now
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

