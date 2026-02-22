<?php
require_once 'config.php';
require_once 'functions.php';

track_page_view('/explore-diani', 'Explore Diani - Elegant Kaya');

$page_meta = get_page_meta(
    'Explore Diani Beach - Elegant Kaya | Activities & Experiences',
    'Discover the best of Diani Beach, Kenya. Snorkeling, beach photoshoots, Kisite Marine Park, skydiving, local markets, and safari day trips.',
    'Diani Beach activities, things to do Diani, Kenya coast tourism, Kisite Marine Park, Diani snorkeling, safari day trips, Maasai market'
);
?>
<?php include 'includes/header.php'; ?>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  
  body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    line-height: 1.6;
    color: #1D1D1B;
  }
  
  .font-serif {
    font-family: Georgia, Cambria, "Times New Roman", Times, serif;
  }
  
  .elegant-explore-section {
    background: linear-gradient(to bottom, #F8F6F3, white);
    min-height: 100vh;
  }
  
  .elegant-hero-section {
    position: relative;
    height: 70vh;
    overflow: hidden;
  }
  
  .elegant-hero-bg {
    position: absolute;
    inset: 0;
    background-image: url('/IMG_4267.jpg');
    background-size: cover;
    background-position: center;
    transform: scale(1.05);
    transition: transform 3000ms;
  }
  
  .elegant-hero-bg:hover {
    transform: scale(1);
  }
  
  .elegant-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.4), rgba(0,51,62,0.9));
  }
  
  .elegant-hero-content {
    position: relative;
    z-index: 10;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .elegant-hero-text {
    text-align: center;
    color: white;
    padding: 0 1rem;
    max-width: 56rem;
  }
  
  .elegant-hero-badge {
    display: inline-block;
    padding: 0.5rem 1.5rem;
    background-color: rgba(201,168,106,0.2);
    backdrop-filter: blur(4px);
    border: 1px solid rgba(201,168,106,0.4);
    border-radius: 9999px;
    color: #C9A86A;
    font-size: 0.875rem;
    font-weight: 500;
    letter-spacing: 0.1em;
    margin-bottom: 1.5rem;
    animation: fade-in 1s ease-out;
  }
  
  .elegant-hero-title {
    font-size: 3rem;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    color: white;
  }
  
  .elegant-hero-subtitle {
    font-size: 1.25rem;
    color: rgba(255,255,255,0.9);
    font-weight: 300;
  }
  
  .elegant-hero-buttons {
    margin-top: 2.5rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    justify-content: center;
  }
  
  .elegant-btn {
    padding: 1rem 2rem;
    border-radius: 9999px;
    font-weight: 600;
    transition: all 300ms;
    text-decoration: none;
    display: inline-block;
    text-align: center;
  }
  
  .elegant-btn-primary {
    background-color: #C9A86A;
    color: white;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
  }
  
  .elegant-btn-primary:hover {
    background-color: #B8965A;
    transform: scale(1.05);
  }
  
  .elegant-btn-secondary {
    background-color: rgba(255,255,255,0.1);
    color: white;
    border: 1px solid rgba(255,255,255,0.3);
    backdrop-filter: blur(4px);
  }
  
  .elegant-btn-secondary:hover {
    background-color: rgba(255,255,255,0.2);
  }
  
  .elegant-scroll-indicator {
    position: absolute;
    bottom: 2rem;
    left: 50%;
    transform: translateX(-50%);
    animation: bounce 1s infinite;
  }
  
  .elegant-scroll-icon {
    width: 1.5rem;
    height: 1.5rem;
    color: rgba(255,255,255,0.7);
  }
  
  .elegant-container {
    max-width: 80rem;
    margin: 0 auto;
    padding: 0 1rem;
  }
  
  .elegant-section {
    padding: 5rem 0;
  }
  
  .elegant-section-header {
    text-align: center;
    margin-bottom: 4rem;
  }
  
  .elegant-section-divider {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
  }
  
  .elegant-divider-line {
    width: 3rem;
    height: 1px;
    background-color: #C9A86A;
  }
  
  .elegant-section-label {
    color: #C9A86A;
    font-size: 0.875rem;
    font-weight: 500;
    letter-spacing: 0.3em;
    text-transform: uppercase;
  }
  
  .elegant-section-title {
    font-size: 2.5rem;
    color: #00333E;
    margin-bottom: 2rem;
  }
  
  .elegant-section-desc {
    font-size: 1.25rem;
    color: rgba(29,29,27,0.7);
    max-width: 48rem;
    margin: 0 auto;
    line-height: 1.8;
  }
  
  .elegant-activities-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
  }
  
  .elegant-activity-card {
    position: relative;
    background: white;
    border-radius: 1.5rem;
    overflow: hidden;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    transition: all 500ms;
  }
  
  .elegant-activity-card:hover {
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
    transform: translateY(-5px);
  }
  
  .elegant-activity-image {
    width: 100%;
    height: 14rem;
    object-fit: cover;
    transition: transform 700ms;
  }
  
  .elegant-activity-card:hover .elegant-activity-image {
    transform: scale(1.1);
  }
  
  .elegant-activity-content {
    padding: 2rem;
    position: relative;
  }
  
  .elegant-activity-icon {
    width: 3.5rem;
    height: 3.5rem;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: -3.5rem;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, #C9A86A, #B8965A);
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    position: relative;
    z-index: 10;
    transition: transform 300ms;
  }
  
  .elegant-activity-card:hover .elegant-activity-icon {
    transform: scale(1.1);
  }
  
  .elegant-activity-icon i {
    color: white;
    font-size: 1.5rem;
  }
  
  .elegant-activity-title {
    font-size: 1.5rem;
    color: #00333E;
    margin-bottom: 1rem;
    font-weight: 600;
  }
  
  .elegant-activity-desc {
    color: rgba(29,29,27,0.7);
    line-height: 1.8;
  }
  
  .elegant-community-section {
    background: linear-gradient(to bottom, #F8F6F3, white);
  }
  
  .elegant-community-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 3rem;
    align-items: center;
  }
  
  .elegant-community-content {
    text-align: center;
  }
  
  .elegant-community-title {
    font-size: 2.5rem;
    color: #00333E;
    margin-bottom: 2rem;
  }
  
  .elegant-community-desc {
    font-size: 1.125rem;
    color: rgba(29,29,27,0.7);
    line-height: 1.8;
    margin-bottom: 3rem;
  }
  
  .elegant-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
  }
  
  .elegant-stat-card {
    background: white;
    border-radius: 1rem;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    transition: box-shadow 300ms;
  }
  
  .elegant-stat-card:hover {
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
  }
  
  .elegant-stat-icon {
    width: 3.5rem;
    height: 3.5rem;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    background-color: rgba(201,168,106,0.1);
  }
  
  .elegant-stat-icon i {
    color: #C9A86A;
    font-size: 1.5rem;
  }
  
  .elegant-stat-title {
    font-size: 1.125rem;
    color: #00333E;
    margin-bottom: 0.5rem;
    font-weight: 600;
  }
  
  .elegant-stat-desc {
    font-size: 0.875rem;
    color: rgba(29,29,27,0.6);
  }
  
  .elegant-community-image {
    position: relative;
    border-radius: 1.5rem;
    overflow: hidden;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
  }
  
  .elegant-community-image img {
    width: 100%;
    height: 500px;
    object-fit: cover;
    transition: transform 700ms;
  }
  
  .elegant-community-image:hover img {
    transform: scale(1.05);
  }
  
  .elegant-community-border {
    position: absolute;
    bottom: -1.5rem;
    right: -1.5rem;
    width: 100%;
    height: 100%;
    border: 2px solid rgba(201,168,106,0.3);
    border-radius: 1.5rem;
    z-index: -1;
  }
  
  .elegant-experiences-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
    max-width: 64rem;
    margin: 0 auto;
  }
  
  .elegant-experience-card {
    background: linear-gradient(to bottom, #F8F6F3, white);
    border-radius: 1.5rem;
    padding: 2.5rem;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    transition: all 500ms;
  }
  
  .elegant-experience-card:hover {
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
    transform: translateY(-5px);
  }
  
  .elegant-experience-header {
    display: flex;
    align-items: start;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
  }
  
  .elegant-experience-icon {
    width: 4rem;
    height: 4rem;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: linear-gradient(135deg, #C9A86A, #B8965A);
  }
  
  .elegant-experience-icon i {
    color: white;
    font-size: 1.75rem;
  }
  
  .elegant-experience-title {
    font-size: 1.75rem;
    color: #00333E;
    margin-bottom: 1rem;
    font-weight: 600;
  }
  
  .elegant-experience-desc {
    color: rgba(29,29,27,0.7);
    line-height: 1.8;
    margin-bottom: 1.5rem;
  }
  
  .elegant-experience-list {
    list-style: none;
  }
  
  .elegant-experience-list li {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: rgba(29,29,27,0.7);
    margin-bottom: 0.75rem;
  }
  
  .elegant-experience-list i {
    color: #C9A86A;
    font-size: 0.875rem;
  }
  
  .elegant-cta-section {
    padding: 5rem 0;
  }
  
  .elegant-cta-wrapper {
    position: relative;
    background: linear-gradient(135deg, #00333E, #00333E, #002529);
    border-radius: 1.5rem;
    overflow: hidden;
  }
  
  .elegant-cta-bg {
    position: absolute;
    inset: 0;
    background-image: url('/IMG_4267.jpg');
    background-size: cover;
    background-position: center;
    opacity: 0.2;
  }
  
  .elegant-cta-gradient {
    position: absolute;
    inset: 0;
    background: linear-gradient(to right, #00333E, rgba(0,51,62,0.95), rgba(0,51,62,0.8));
  }
  
  .elegant-cta-content {
    position: relative;
    padding: 3rem;
    text-align: center;
  }
  
  .elegant-cta-title {
    font-size: 2.5rem;
    color: white;
    margin-bottom: 1.5rem;
  }
  
  .elegant-cta-desc {
    font-size: 1.25rem;
    color: rgba(255,255,255,0.8);
    margin-bottom: 2.5rem;
    max-width: 32rem;
    margin-left: auto;
    margin-right: auto;
  }
  
  .elegant-cta-buttons {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    align-items: center;
    max-width: 32rem;
    margin: 0 auto;
  }
  
  @keyframes fade-in {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  
  @keyframes bounce {
    0%, 100% {
      transform: translateY(0) translateX(-50%);
    }
    50% {
      transform: translateY(-10px) translateX(-50%);
    }
  }
  
  @media (min-width: 768px) {
    .elegant-hero-title {
      font-size: 4.5rem;
    }
    
    .elegant-hero-subtitle {
      font-size: 1.5rem;
    }
    
    .elegant-hero-buttons {
      flex-direction: row;
    }
    
    .elegant-activities-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    
    .elegant-community-grid {
      grid-template-columns: repeat(2, 1fr);
      text-align: left;
    }
    
    .elegant-community-content {
      text-align: left;
    }
    
    .elegant-stats-grid {
      grid-template-columns: repeat(3, 1fr);
    }
    
    .elegant-experiences-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    
    .elegant-cta-content {
      padding: 5rem;
    }
    
    .elegant-cta-buttons {
      flex-direction: row;
    }
    
    .elegant-cta-buttons .elegant-btn {
      width: auto;
      white-space: nowrap;
    }
  }
  
  @media (min-width: 1024px) {
    .elegant-activities-grid {
      grid-template-columns: repeat(3, 1fr);
    }
    
    .elegant-section-title {
      font-size: 3rem;
    }
    
    .elegant-community-title {
      font-size: 3rem;
    }
  }
</style>

<section class="elegant-explore-section">
  <!-- Hero Section -->
  <div class="elegant-hero-section">
    <div class="elegant-hero-bg"></div>
    <div class="elegant-hero-overlay"></div>
    <div class="elegant-hero-content">
      <div class="elegant-hero-text">
        <span class="elegant-hero-badge">DISCOVER PARADISE</span>
        <h1 class="elegant-hero-title font-serif">Explore Diani</h1>
        <p class="elegant-hero-subtitle">Discover the magic of Kenya's coastal paradise. Pristine beaches, marine adventures, and cultural treasures await.</p>
        <div class="elegant-hero-buttons">
          <a href="/villa#packages" class="elegant-btn elegant-btn-primary">Book Your Stay</a>
          <a href="#activities" class="elegant-btn elegant-btn-secondary">Explore Activities</a>
        </div>
        </div>
    </div>
    <div class="elegant-scroll-indicator">
      <svg class="elegant-scroll-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
      </svg>
    </div>
  </div>

  <div class="elegant-container">
<!-- Things to Do -->
    <section id="activities" class="elegant-section">
      <div class="elegant-section-header">
        <div class="elegant-section-divider">
          <span class="elegant-divider-line"></span>
          <span class="elegant-section-label">Adventures Await</span>
          <span class="elegant-divider-line"></span>
        </div>
        <h2 class="elegant-section-title font-serif">Things to Do</h2>
        </div>
        
      <div class="elegant-activities-grid">
            <!-- Snorkeling -->
        <div class="elegant-activity-card">
          <img src="/Snorkeling kenya.jpg" alt="Snorkeling in Diani" class="elegant-activity-image">
          <div class="elegant-activity-content">
            <div class="elegant-activity-icon">
              <i class="fas fa-water"></i>
                    </div>
            <h3 class="elegant-activity-title font-serif">Snorkeling</h3>
            <p class="elegant-activity-desc">Explore the vibrant coral reefs and marine life in the crystal-clear waters of the Indian Ocean.</p>
                </div>
            </div>
            
            <!-- Beach Photoshoots -->
        <div class="elegant-activity-card">
          <img src="/Beach Phot Tour.jpg" alt="Beach Photoshoots" class="elegant-activity-image">
          <div class="elegant-activity-content">
            <div class="elegant-activity-icon">
              <i class="fas fa-camera"></i>
                    </div>
            <h3 class="elegant-activity-title font-serif">Beach Photoshoots</h3>
            <p class="elegant-activity-desc">Capture stunning memories with professional beach photoshoots against Diani's pristine white sands.</p>
                </div>
            </div>
            
            <!-- Kisite Marine Park -->
        <div class="elegant-activity-card">
          <img src="/Kisite-Mpunguti-Marine-Park-Reserve.jpg" alt="Kisite Marine Park" class="elegant-activity-image">
          <div class="elegant-activity-content">
            <div class="elegant-activity-icon">
              <i class="fas fa-fish"></i>
                    </div>
            <h3 class="elegant-activity-title font-serif">Kisite Marine Park</h3>
            <p class="elegant-activity-desc">Swim with dolphins, snorkel with tropical fish, and discover one of Kenya's most beautiful marine reserves.</p>
                </div>
            </div>
            
            <!-- Skydiving -->
        <div class="elegant-activity-card">
          <img src="/Sky Diving Kenya.jpg" alt="Skydiving Diani" class="elegant-activity-image">
          <div class="elegant-activity-content">
            <div class="elegant-activity-icon">
              <i class="fas fa-parachute-box"></i>
                    </div>
            <h3 class="elegant-activity-title font-serif">Skydiving</h3>
            <p class="elegant-activity-desc">Experience the ultimate adrenaline rush with a tandem skydive over Diani's breathtaking coastline.</p>
                </div>
            </div>
            
            <!-- Monkey Sanctuary -->
        <div class="elegant-activity-card">
          <img src="/monkey sanctuary diani beach.webp" alt="Colobus Monkey Trust" class="elegant-activity-image">
          <div class="elegant-activity-content">
            <div class="elegant-activity-icon">
              <i class="fas fa-paw"></i>
                    </div>
            <h3 class="elegant-activity-title font-serif">Monkey Sanctuary</h3>
            <p class="elegant-activity-desc">Visit the Colobus Monkey Trust and learn about conservation efforts while interacting with these playful primates.</p>
                </div>
            </div>
            
            <!-- Local Markets -->
        <div class="elegant-activity-card">
          <img src="/Kenya Local Market.jpg" alt="Local Markets Diani" class="elegant-activity-image">
          <div class="elegant-activity-content">
            <div class="elegant-activity-icon">
              <i class="fas fa-store"></i>
                    </div>
            <h3 class="elegant-activity-title font-serif">Local Markets</h3>
            <p class="elegant-activity-desc">Explore vibrant local markets, discover authentic crafts, and experience the rich culture of the Kenyan coast.</p>
                </div>
            </div>
            
            <!-- Maasai Market -->
        <div class="elegant-activity-card">
          <img src="/Explore-The-Beautiful-Maasai-Market-Nairobi-Which-Is-An-Authentic-African-Crafts-Of-Kenya.webp" alt="Maasai Market" class="elegant-activity-image">
          <div class="elegant-activity-content">
            <div class="elegant-activity-icon">
              <i class="fas fa-gem"></i>
                    </div>
            <h3 class="elegant-activity-title font-serif">Maasai Market</h3>
            <p class="elegant-activity-desc">Shop for authentic Maasai jewelry, textiles, and crafts while supporting local artisans and their traditions.</p>
                </div>
            </div>
            
            <!-- Safari Day Trips -->
        <div class="elegant-activity-card">
          <img src="/masai-mara-6-1.jpg" alt="Safari Day Trips" class="elegant-activity-image">
          <div class="elegant-activity-content">
            <div class="elegant-activity-icon">
              <i class="fas fa-binoculars"></i>
                    </div>
            <h3 class="elegant-activity-title font-serif">Safari Day Trips</h3>
            <p class="elegant-activity-desc">Embark on unforgettable day trips to nearby national parks and witness Kenya's incredible wildlife.</p>
                </div>
            </div>
            
            <!-- Restaurants & Nightlife -->
        <div class="elegant-activity-card">
          <img src="/Nairobi night life.jpg" alt="Diani Nightlife" class="elegant-activity-image">
          <div class="elegant-activity-content">
            <div class="elegant-activity-icon">
              <i class="fas fa-utensils"></i>
                    </div>
            <h3 class="elegant-activity-title font-serif">Restaurants & Nightlife</h3>
            <p class="elegant-activity-desc">Discover Diani's best restaurants, beach bars, and nightlife spots for the perfect evening out.</p>
            </div>
        </div>
    </div>
</section>

<!-- Community Impact -->
    <section class="elegant-section elegant-community-section">
      <div class="elegant-community-grid">
        <div class="elegant-community-content">
          <div class="elegant-section-divider">
            <span class="elegant-divider-line"></span>
            <span class="elegant-section-label">Community Impact</span>
            <span class="elegant-divider-line"></span>
          </div>
          <h2 class="elegant-community-title font-serif">Giving Back to the Community</h2>
                
          <p class="elegant-community-desc">
                    At Elegant Kaya, we believe in giving back to the community that welcomes us. 
                    We're committed to supporting local artisans, women cooperatives, and sustainable practices.
                </p>
                
          <div class="elegant-stats-grid">
            <div class="elegant-stat-card">
              <div class="elegant-stat-icon">
                <i class="fas fa-paint-brush"></i>
                        </div>
              <h4 class="elegant-stat-title">Local Artisans</h4>
              <p class="elegant-stat-desc">Supporting craftspeople</p>
                    </div>
                    
            <div class="elegant-stat-card">
              <div class="elegant-stat-icon">
                <i class="fas fa-female"></i>
                        </div>
              <h4 class="elegant-stat-title">Women Cooperatives</h4>
              <p class="elegant-stat-desc">Empowering women</p>
                    </div>
                    
            <div class="elegant-stat-card">
              <div class="elegant-stat-icon">
                <i class="fas fa-gift"></i>
                        </div>
              <h4 class="elegant-stat-title">Souvenirs & Crafts</h4>
              <p class="elegant-stat-desc">Authentic products</p>
                    </div>
                </div>
            </div>
            
        <div class="elegant-community-image">
          <img src="/Community & Cultural.webp" alt="Community Support">
          <div class="elegant-community-border"></div>
        </div>
    </div>
</section>

<!-- Activities We Support -->
    <section class="elegant-section">
      <div class="elegant-section-header">
        <div class="elegant-section-divider">
          <span class="elegant-divider-line"></span>
          <span class="elegant-section-label">Activities We Support</span>
          <span class="elegant-divider-line"></span>
        </div>
        <h2 class="elegant-section-title font-serif">Community Experiences</h2>
        </div>
        
      <div class="elegant-experiences-grid">
            <!-- Fishermen Community -->
        <div class="elegant-experience-card">
          <div class="elegant-experience-header">
            <div class="elegant-experience-icon">
              <i class="fas fa-anchor"></i>
                    </div>
                    <div>
              <h3 class="elegant-experience-title font-serif">Fishermen Community</h3>
              <p class="elegant-experience-desc">We partner with local fishermen to offer authentic fishing experiences and support sustainable fishing practices.</p>
              <ul class="elegant-experience-list">
                <li>
                  <i class="fas fa-check"></i>
                                Traditional fishing boat tours
                            </li>
                <li>
                  <i class="fas fa-check"></i>
                                Fresh seafood dining experiences
                            </li>
                <li>
                  <i class="fas fa-check"></i>
                                Conservation education programs
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Artisan Workshops -->
        <div class="elegant-experience-card">
          <div class="elegant-experience-header">
            <div class="elegant-experience-icon">
              <i class="fas fa-hands"></i>
                    </div>
                    <div>
              <h3 class="elegant-experience-title font-serif">Artisan Workshops</h3>
              <p class="elegant-experience-desc">Join workshops with local artisans to learn traditional crafts and create your own souvenirs.</p>
              <ul class="elegant-experience-list">
                <li>
                  <i class="fas fa-check"></i>
                                Beadwork and jewelry making
                            </li>
                <li>
                  <i class="fas fa-check"></i>
                                Basket weaving classes
                            </li>
                <li>
                  <i class="fas fa-check"></i>
                                Textile and fabric design
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </div>

<!-- CTA Section -->
  <div class="elegant-cta-section">
    <div class="elegant-container">
      <div class="elegant-cta-wrapper">
        <div class="elegant-cta-bg"></div>
        <div class="elegant-cta-gradient"></div>
        <div class="elegant-cta-content">
          <span class="elegant-hero-badge">START YOUR JOURNEY</span>
          <h2 class="elegant-cta-title font-serif">Ready to Explore Diani?</h2>
          <p class="elegant-cta-desc">Book your stay at Elegant Kaya and let us help you discover the best of Diani Beach</p>
          <div class="elegant-cta-buttons">
            <a href="/villa#packages" class="elegant-btn elegant-btn-primary">Book Your Stay</a>
            <a href="/contact" class="elegant-btn elegant-btn-secondary">Contact Us</a>
          </div>
        </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
