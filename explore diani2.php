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
<br><br><br>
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
  
  .elegant-villa-section {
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
  
  .elegant-section-intro {
    padding: 6rem 0;
    text-align: center;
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
  
  .elegant-stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
    margin-top: 4rem;
  }
  
  .elegant-stat-card {
    background: white;
    border-radius: 1rem;
    padding: 1.5rem;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    transition: box-shadow 300ms;
  }
  
  .elegant-stat-card:hover {
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
  }
  
  .elegant-stat-number {
    font-size: 2.25rem;
    color: #C9A86A;
    margin-bottom: 0.5rem;
  }
  
  .elegant-stat-label {
    color: rgba(29,29,27,0.7);
    font-size: 0.875rem;
  }
  
  .elegant-amenities-section {
    padding: 5rem 0;
  }
  
  .elegant-amenities-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
  }
  
  .elegant-amenity-card {
    position: relative;
    background: white;
    border-radius: 1.5rem;
    padding: 2rem;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    transition: all 500ms;
    overflow: hidden;
  }
  
  .elegant-amenity-card:hover {
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
  }
  
  .elegant-amenity-bg {
    position: absolute;
    top: 0;
    right: 0;
    width: 8rem;
    height: 8rem;
    border-radius: 0 0 0 100%;
  }
  
  .elegant-amenity-icon {
    width: 4rem;
    height: 4rem;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    transition: transform 300ms;
  }
  
  .elegant-amenity-card:hover .elegant-amenity-icon {
    transform: scale(1.1);
  }
  
  .elegant-amenity-title {
    font-size: 1.5rem;
    color: #00333E;
    margin-bottom: 1rem;
  }
  
  .elegant-amenity-desc {
    color: rgba(29,29,27,0.7);
    line-height: 1.8;
  }
  
  .elegant-gallery-section {
    padding: 5rem 0;
  }
  
  .elegant-gallery-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
  }
  
  .elegant-gallery-item {
    position: relative;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    cursor: pointer;
  }
  
  .elegant-gallery-item.elegant-large {
    grid-column: span 2;
    grid-row: span 2;
  }
  
  .elegant-gallery-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 700ms;
  }
  
  .elegant-gallery-item:not(.elegant-large) .elegant-gallery-img {
    height: 12rem;
  }
  
  .elegant-gallery-item:hover .elegant-gallery-img {
    transform: scale(1.1);
  }
  
  .elegant-gallery-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
    opacity: 0;
    transition: opacity 300ms;
  }
  
  .elegant-gallery-item:hover .elegant-gallery-overlay {
    opacity: 1;
  }
  
  .elegant-gallery-label {
    position: absolute;
    bottom: 1.5rem;
    left: 1.5rem;
    color: white;
    opacity: 0;
    transition: opacity 300ms;
    font-size: 1.125rem;
  }
  
  .elegant-gallery-item:hover .elegant-gallery-label {
    opacity: 1;
  }
  
  .elegant-rates-section {
    padding: 5rem 0;
  }
  
  .elegant-rates-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
    margin-bottom: 4rem;
  }
  
  .elegant-rate-card {
    position: relative;
    background: white;
    border-radius: 1.5rem;
    overflow: hidden;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
    transition: all 500ms;
  }
  
  .elegant-rate-card:hover {
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
  }
  
  .elegant-rate-card.elegant-featured {
    background: linear-gradient(135deg, #00333E, #002529);
    transform: scale(1);
    z-index: 10;
  }
  
  .elegant-rate-stripe {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
  }
  
  .elegant-rate-content {
    padding: 2.5rem;
  }
  
  .elegant-popular-badge {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    padding: 0.25rem 1rem;
    background-color: #C9A86A;
    color: white;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
  }
  
  .elegant-rate-header {
    text-align: center;
    margin-bottom: 2rem;
  }
  
  .elegant-rate-season {
    display: inline-block;
    padding: 0.25rem 1rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 1rem;
  }
  
  .elegant-rate-price {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 0.25rem;
  }
  
  .elegant-rate-amount {
    font-size: 3rem;
  }
  
  .elegant-rate-period {
    color: rgba(29,29,27,0.6);
  }
  
  .elegant-rate-dates {
    color: rgba(29,29,27,0.6);
    margin-top: 0.5rem;
  }
  
  .elegant-rate-features {
    list-style: none;
    margin-bottom: 2.5rem;
  }
  
  .elegant-rate-feature {
    display: flex;
    align-items: center;
    color: rgba(29,29,27,0.8);
    margin-bottom: 1rem;
  }
  
  .elegant-feature-icon {
    width: 1.25rem;
    height: 1.25rem;
    color: #C9A86A;
    margin-right: 0.75rem;
    flex-shrink: 0;
  }
  
  .elegant-rate-button {
    display: block;
    width: 100%;
    padding: 1rem;
    text-align: center;
    border-radius: 0.75rem;
    font-weight: 600;
    transition: all 300ms;
    text-decoration: none;
  }
  
  .elegant-policies-card {
    background: white;
    border-radius: 1.5rem;
    padding: 2.5rem;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
  }
  
  .elegant-policies-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2.5rem;
  }
  
  .elegant-policy-item {
    text-align: center;
  }
  
  .elegant-policy-icon {
    width: 3.5rem;
    height: 3.5rem;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
  }
  
  .elegant-policy-title {
    font-size: 1.25rem;
    color: #00333E;
    margin-bottom: 0.75rem;
  }
  
  .elegant-policy-list {
    list-style: none;
  }
  
  .elegant-policy-list li {
    color: rgba(29,29,27,0.7);
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
  }
  
  .elegant-services-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
  }
  
  .elegant-service-card {
    background: white;
    border-radius: 1rem;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    transition: all 300ms;
  }
  
  .elegant-service-card:hover {
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
  }
  
  .elegant-service-icon-wrapper {
    width: 4rem;
    height: 4rem;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.25rem;
    transition: transform 300ms;
  }
  
  .elegant-service-card:hover .elegant-service-icon-wrapper {
    transform: scale(1.1);
  }
  
  .elegant-service-title {
    color: #00333E;
    font-size: 1.125rem;
    margin-bottom: 0.5rem;
  }
  
  .elegant-service-desc {
    font-size: 0.875rem;
    color: rgba(29,29,27,0.6);
  }
  
  .elegant-addons-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }
  
  .elegant-addon-card {
    position: relative;
    border-radius: 1.5rem;
    padding: 2rem;
    overflow: hidden;
    transition: all 500ms;
  }
  
  .elegant-addon-card:hover {
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
  }
  
  .elegant-addon-bg {
    position: absolute;
    top: 0;
    right: 0;
    width: 10rem;
    height: 10rem;
    border-radius: 50%;
    transform: translate(50%, -50%);
  }
  
  .elegant-addon-content {
    position: relative;
    display: flex;
    align-items: start;
    gap: 1.5rem;
  }
  
  .elegant-addon-icon {
    width: 4rem;
    height: 4rem;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  
  .elegant-addon-info {
    flex: 1;
  }
  
  .elegant-addon-title {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
  }
  
  .elegant-addon-desc {
    margin-bottom: 1rem;
  }
  
  .elegant-addon-price {
    font-size: 1.875rem;
  }
  
  .elegant-addon-period {
    font-size: 1.125rem;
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
    background-image: url('/IMG_4261.jpg');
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
  
  .elegant-lightbox {
    position: fixed;
    inset: 0;
    background-color: rgba(0,0,0,0.95);
    z-index: 50;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    backdrop-filter: blur(4px);
  }
  
  .elegant-lightbox-content {
    position: relative;
    max-width: 80rem;
    width: 100%;
  }
  
  .elegant-lightbox-img {
    width: 100%;
    height: auto;
    max-height: 85vh;
    object-fit: contain;
    border-radius: 0.5rem;
  }
  
  .elegant-lightbox-close {
    position: absolute;
    top: -3rem;
    right: 0;
    color: rgba(255,255,255,0.8);
    font-size: 1.125rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: none;
    border: none;
    cursor: pointer;
    transition: color 300ms;
  }
  
  .elegant-lightbox-close:hover {
    color: white;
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
    
    .elegant-stats-grid {
      grid-template-columns: repeat(4, 1fr);
    }
    
    .elegant-amenities-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    
    .elegant-gallery-grid {
      grid-template-columns: repeat(3, 1fr);
    }
    
    .elegant-gallery-item:not(.elegant-large) .elegant-gallery-img {
      height: 14rem;
    }
    
    .elegant-rates-grid {
      grid-template-columns: repeat(3, 1fr);
    }
    
    .elegant-policies-grid {
      grid-template-columns: repeat(3, 1fr);
    }
    
    .elegant-policy-item {
      text-align: left;
    }
    
    .elegant-policy-icon {
      margin: 0 0 1rem 0;
    }
    
    .elegant-services-grid {
      grid-template-columns: repeat(4, 1fr);
    }
    
    .elegant-addons-grid {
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
    .elegant-amenities-grid {
      grid-template-columns: repeat(3, 1fr);
    }
    
    .elegant-rate-card.elegant-featured {
      transform: scale(1.05);
    }
  }
</style>

<section id="elegantVillaSection" class="elegant-villa-section">
  <!-- Hero Section -->
  <div id="elegantHeroSection" class="elegant-hero-section">
    <div class="elegant-hero-bg"></div>
    <div class="elegant-hero-overlay"></div>
    <div class="elegant-hero-content">
      <div class="elegant-hero-text">
        <span class="elegant-hero-badge">LUXURY COASTAL RETREAT</span>
        <h1 class="elegant-hero-title font-serif">Elegant Kaya Villa</h1>
        <p class="elegant-hero-subtitle">Where Coastal Elegance Meets Timeless Luxury</p>
        <div class="elegant-hero-buttons">
          <a href="/checkout" class="elegant-btn elegant-btn-primary">Reserve Your Stay</a>
          <a href="#elegantGallery" class="elegant-btn elegant-btn-secondary">View Gallery</a>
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
    <!-- Villa Introduction -->
    <div class="elegant-section-intro">
      <div class="elegant-section-divider">
        <span class="elegant-divider-line"></span>
        <span class="elegant-section-label">Your Private Paradise</span>
        <span class="elegant-divider-line"></span>
      </div>
      <h2 class="elegant-section-title font-serif">An Unforgettable Escape</h2>
      <p class="elegant-section-desc">
        Elegant Kaya is a meticulously designed sanctuary that seamlessly blends modern luxury with coastal charm. 
        Every space has been thoughtfully curated to provide comfort, elegance, and an authentic Diani experience.
      </p>
      
      <!-- Quick Stats -->
      <div class="elegant-stats-grid">
        <div class="elegant-stat-card">
          <p class="elegant-stat-number font-serif">4</p>
          <p class="elegant-stat-label">Luxury Bedrooms</p>
        </div>
        <div class="elegant-stat-card">
          <p class="elegant-stat-number font-serif">8</p>
          <p class="elegant-stat-label">Guests Maximum</p>
        </div>
        <div class="elegant-stat-card">
          <p class="elegant-stat-number font-serif">∞</p>
          <p class="elegant-stat-label">Ocean Views</p>
        </div>
        <div class="elegant-stat-card">
          <p class="elegant-stat-number font-serif">5★</p>
          <p class="elegant-stat-label">Guest Rating</p>
        </div>
      </div>
    </div>
    
    <!-- Amenities Section -->
    <div class="elegant-amenities-section">
      <div style="text-align: center; margin-bottom: 4rem;">
        <span class="elegant-section-label">Villa Features</span>
        <h2 class="elegant-section-title font-serif" style="margin-top: 1rem;">Rooms & Amenities</h2>
      </div>
      
      <div class="elegant-amenities-grid">
        <!-- Amenity Card 1 -->
        <div class="elegant-amenity-card">
          <div class="elegant-amenity-bg" style="background: linear-gradient(to bottom left, rgba(201,168,106,0.1), transparent);"></div>
          <div style="position: relative;">
            <div class="elegant-amenity-icon" style="background: linear-gradient(135deg, #C9A86A, #B8965A);">
              <svg style="width: 2rem; height: 2rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
              </svg>
            </div>
            <h3 class="elegant-amenity-title font-serif">Luxury Bedrooms</h3>
            <p class="elegant-amenity-desc">Four spacious bedrooms with en-suite bathrooms, premium Egyptian cotton linens, and breathtaking ocean or garden views.</p>
          </div>
        </div>
        
        <!-- Amenity Card 2 -->
        <div class="elegant-amenity-card">
          <div class="elegant-amenity-bg" style="background: linear-gradient(to bottom left, rgba(58,110,106,0.1), transparent);"></div>
          <div style="position: relative;">
            <div class="elegant-amenity-icon" style="background: linear-gradient(135deg, #3A6E6A, #2D5856);">
              <svg style="width: 2rem; height: 2rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
              </svg>
            </div>
            <h3 class="elegant-amenity-title font-serif">Infinity Pool</h3>
            <p class="elegant-amenity-desc">Stunning infinity pool with panoramic Indian Ocean views, perfect for sunrise yoga sessions or sunset cocktails.</p>
          </div>
        </div>
        
        <!-- Amenity Card 3 -->
        <div class="elegant-amenity-card">
          <div class="elegant-amenity-bg" style="background: linear-gradient(to bottom left, rgba(0,51,62,0.1), transparent);"></div>
          <div style="position: relative;">
            <div class="elegant-amenity-icon" style="background: linear-gradient(135deg, #00333E, #002529);">
              <svg style="width: 2rem; height: 2rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 20 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
              </svg>
            </div>
            <h3 class="elegant-amenity-title font-serif">Gourmet Kitchen</h3>
            <p class="elegant-amenity-desc">Fully equipped modern kitchen with premium appliances, perfect for cooking or hosting private chef experiences.</p>
          </div>
        </div>
        
        <!-- Amenity Card 4 -->
        <div class="elegant-amenity-card">
          <div class="elegant-amenity-bg" style="background: linear-gradient(to bottom left, rgba(215,203,178,0.2), transparent);"></div>
          <div style="position: relative;">
            <div class="elegant-amenity-icon" style="background: linear-gradient(135deg, #D7CBB2, #C4B89F);">
              <svg style="width: 2rem; height: 2rem; color: #00333E;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h3 class="elegant-amenity-title font-serif">Beach Proximity</h3>
            <p class="elegant-amenity-desc">Just 6-8 minutes walk to Diani's pristine white sand beaches, one of the most beautiful coastlines in the world.</p>
          </div>
        </div>
        
        <!-- Amenity Card 5 -->
        <div class="elegant-amenity-card">
          <div class="elegant-amenity-bg" style="background: linear-gradient(to bottom left, rgba(201,168,106,0.1), transparent);"></div>
          <div style="position: relative;">
            <div class="elegant-amenity-icon" style="background: linear-gradient(135deg, #C9A86A, #B8965A);">
              <svg style="width: 2rem; height: 2rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
              </svg>
            </div>
            <h3 class="elegant-amenity-title font-serif">Tropical Gardens</h3>
            <p class="elegant-amenity-desc">Lush tropical gardens with indigenous plants, perfect for morning coffee or intimate wine dinners under the stars.</p>
          </div>
        </div>
        
        <!-- Amenity Card 6 -->
        <div class="elegant-amenity-card">
          <div class="elegant-amenity-bg" style="background: linear-gradient(to bottom left, rgba(58,110,106,0.1), transparent);"></div>
          <div style="position: relative;">
            <div class="elegant-amenity-icon" style="background: linear-gradient(135deg, #3A6E6A, #2D5856);">
              <svg style="width: 2rem; height: 2rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
              </svg>
            </div>
            <h3 class="elegant-amenity-title font-serif">Security & Privacy</h3>
            <p class="elegant-amenity-desc">24/7 professional security, gated compound, and complete privacy for your exclusive use and peace of mind.</p>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Gallery Section -->
    <div id="elegantGallery" class="elegant-gallery-section">
      <div style="text-align: center; margin-bottom: 4rem;">
        <span class="elegant-section-label">Visual Tour</span>
        <h2 class="elegant-section-title font-serif" style="margin-top: 1rem;">Gallery</h2>
      </div>
      
      <div class="elegant-gallery-grid">
        <div class="elegant-gallery-item elegant-large">
          <img src="/IMG_4267.jpg" alt="Villa Pool" class="elegant-gallery-img">
          <div class="elegant-gallery-overlay"></div>
          <div class="elegant-gallery-label font-serif">Villa Overview</div>
        </div>
        <div class="elegant-gallery-item">
          <img src="/IMG_4381.jpg" alt="Villa Bedroom" class="elegant-gallery-img">
          <div class="elegant-gallery-overlay"></div>
        </div>
        <div class="elegant-gallery-item">
          <img src="/IMG_4204.jpg" alt="Villa Garden" class="elegant-gallery-img">
          <div class="elegant-gallery-overlay"></div>
        </div>
        <div class="elegant-gallery-item">
          <img src="https://elegantkaya.com/IMG_4081.jpg" alt="Villa Kitchen" class="elegant-gallery-img">
          <div class="elegant-gallery-overlay"></div>
        </div>
        <div class="elegant-gallery-item">
          <img src="https://elegantkaya.com/IMG_4306.jpg" alt="Villa Beach View" class="elegant-gallery-img">
          <div class="elegant-gallery-overlay"></div>
        </div>
        <div class="elegant-gallery-item">
          <img src="/IMG_4023.jpg" alt="Beach Access" class="elegant-gallery-img">
          <div class="elegant-gallery-overlay"></div>
        </div>
      </div>
    </div>
    
    <!-- Rates & Packages -->
    <div class="elegant-rates-section">
      <div style="text-align: center; margin-bottom: 4rem;">
        <span class="elegant-section-label">Investment in Memories</span>
        <h2 class="elegant-section-title font-serif" style="margin-top: 1rem;">Rates & Packages</h2>
      </div>
      
      <div class="elegant-rates-grid">
        <!-- Low Season -->
        <div class="elegant-rate-card">
          <div class="elegant-rate-stripe" style="background: linear-gradient(to right, #D7CBB2, #C4B89F);"></div>
          <div class="elegant-rate-content">
            <div class="elegant-rate-header">
              <span class="elegant-rate-season" style="background-color: rgba(215,203,178,0.2); color: #00333E;">Low Season</span>
              <div class="elegant-rate-price">
                <span class="elegant-rate-amount font-serif" style="color: #00333E;">$350</span>
                <span class="elegant-rate-period">/night</span>
              </div>
              <p class="elegant-rate-dates">April - June, November</p>
            </div>
            <ul class="elegant-rate-features">
              <li class="elegant-rate-feature">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Up to 8 guests
              </li>
              <li class="elegant-rate-feature">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Full villa access
              </li>
              <li class="elegant-rate-feature">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Daily housekeeping
              </li>
              <li class="elegant-rate-feature">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                6-8 min walk to beach
              </li>
            </ul>
            <a href="/checkout?package=low-season" class="elegant-rate-button" style="background-color: rgba(0,51,62,0.1); color: #00333E;">Book Now</a>
          </div>
        </div>
        
        <!-- High Season (Popular) -->
        <div class="elegant-rate-card elegant-featured">
          <div class="elegant-rate-stripe" style="background: linear-gradient(to right, #C9A86A, #B8965A);"></div>
          <div class="elegant-popular-badge">Most Popular</div>
          <div class="elegant-rate-content" style="padding-top: 3.5rem;">
            <div class="elegant-rate-header">
              <span class="elegant-rate-season" style="background-color: rgba(255,255,255,0.1); color: white;">High Season</span>
              <div class="elegant-rate-price">
                <span class="elegant-rate-amount font-serif" style="color: white;">$550</span>
                <span class="elegant-rate-period" style="color: rgba(255,255,255,0.6);">/night</span>
              </div>
              <p class="elegant-rate-dates" style="color: rgba(255,255,255,0.6);">July - October, Dec - March</p>
            </div>
            <ul class="elegant-rate-features">
              <li class="elegant-rate-feature" style="color: rgba(255,255,255,0.9);">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Up to 8 guests
              </li>
              <li class="elegant-rate-feature" style="color: rgba(255,255,255,0.9);">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Full villa access
              </li>
              <li class="elegant-rate-feature" style="color: rgba(255,255,255,0.9);">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Daily housekeeping
              </li>
              <li class="elegant-rate-feature" style="color: rgba(255,255,255,0.9);">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                6-8 min walk to beach
              </li>
              <li class="elegant-rate-feature" style="color: rgba(255,255,255,0.9);">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Concierge service
              </li>
            </ul>
            <a href="/checkout?package=high-season" class="elegant-rate-button" style="background-color: #C9A86A; color: white;">Book Now</a>
          </div>
        </div>
        
        <!-- Peak Season -->
        <div class="elegant-rate-card">
          <div class="elegant-rate-stripe" style="background: linear-gradient(to right, #5C2C35, #4A232B);"></div>
          <div class="elegant-rate-content">
            <div class="elegant-rate-header">
              <span class="elegant-rate-season" style="background-color: rgba(92,44,53,0.1); color: #5C2C35;">Peak Season</span>
              <div class="elegant-rate-price">
                <span class="elegant-rate-amount font-serif" style="color: #00333E;">$750</span>
                <span class="elegant-rate-period">/night</span>
              </div>
              <p class="elegant-rate-dates">Dec 20 - Jan 5</p>
            </div>
            <ul class="elegant-rate-features">
              <li class="elegant-rate-feature">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Up to 8 guests
              </li>
              <li class="elegant-rate-feature">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Premium housekeeping
              </li>
              <li class="elegant-rate-feature">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Premium wine selection
              </li>
              <li class="elegant-rate-feature">
                <svg class="elegant-feature-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                24/7 concierge service
              </li>
            </ul>
            <a href="/checkout?package=peak-season" class="elegant-rate-button" style="background-color: rgba(0,51,62,0.1); color: #00333E;">Book Now</a>
          </div>
        </div>
      </div>
      
      <!-- Policies Card -->
      <div class="elegant-policies-card">
        <div class="elegant-policies-grid">
          <div class="elegant-policy-item">
            <div class="elegant-policy-icon" style="background-color: rgba(201,168,106,0.1);">
              <svg style="width: 1.75rem; height: 1.75rem; color: #C9A86A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
            </div>
            <h4 class="elegant-policy-title font-serif">Guest Capacity</h4>
            <ul class="elegant-policy-list">
              <li>• Maximum 8 guests (4 bedrooms)</li>
              <li>• Additional: $50/night per person</li>
              <li>• Children under 5 stay free</li>
            </ul>
          </div>
          <div class="elegant-policy-item">
            <div class="elegant-policy-icon" style="background-color: rgba(58,110,106,0.1);">
              <svg style="width: 1.75rem; height: 1.75rem; color: #3A6E6A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h4 class="elegant-policy-title font-serif">Check-in / Check-out</h4>
            <ul class="elegant-policy-list">
              <li>• Check-in: 3:00 PM</li>
              <li>• Check-out: 11:00 AM</li>
              <li>• Flexible timing on request</li>
            </ul>
          </div>
          <div class="elegant-policy-item">
            <div class="elegant-policy-icon" style="background-color: rgba(0,51,62,0.1);">
              <svg style="width: 1.75rem; height: 1.75rem; color: #00333E;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
              </svg>
            </div>
            <h4 class="elegant-policy-title font-serif">Payment</h4>
            <ul class="elegant-policy-list">
              <li>• 30% deposit to confirm</li>
              <li>• Balance due on arrival</li>
              <li>• Card, M-Pesa, or bank transfer</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Included Services -->
    <div class="elegant-amenities-section">
      <div style="text-align: center; margin-bottom: 4rem;">
        <span class="elegant-section-label">What's Included</span>
        <h2 class="elegant-section-title font-serif" style="margin-top: 1rem;">Complimentary Services</h2>
      </div>
      
      <div class="elegant-services-grid">
        <div class="elegant-service-card">
          <div class="elegant-service-icon-wrapper" style="background: linear-gradient(135deg, rgba(201,168,106,0.2), rgba(201,168,106,0.05));">
            <svg style="width: 2rem; height: 2rem; color: #C9A86A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
          </div>
          <h4 class="elegant-service-title font-serif">Daily Housekeeping</h4>
          <p class="elegant-service-desc">Professional service</p>
        </div>
        
        <div class="elegant-service-card">
          <div class="elegant-service-icon-wrapper" style="background: linear-gradient(135deg, rgba(58,110,106,0.2), rgba(58,110,106,0.05));">
            <svg style="width: 2rem; height: 2rem; color: #3A6E6A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.14 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path>
            </svg>
          </div>
          <h4 class="elegant-service-title font-serif">High-Speed WiFi</h4>
          <p class="elegant-service-desc">Stay connected</p>
        </div>
        
        <div class="elegant-service-card">
          <div class="elegant-service-icon-wrapper" style="background: linear-gradient(135deg, rgba(0,51,62,0.2), rgba(0,51,62,0.05));">
            <svg style="width: 2rem; height: 2rem; color: #00333E;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
          </div>
          <h4 class="elegant-service-title font-serif">24/7 Security</h4>
          <p class="elegant-service-desc">Complete safety</p>
        </div>
        
        <div class="elegant-service-card">
          <div class="elegant-service-icon-wrapper" style="background: linear-gradient(135deg, rgba(92,44,53,0.2), rgba(92,44,53,0.05));">
            <svg style="width: 2rem; height: 2rem; color: #5C2C35;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
</svg>
</div>
<h4 class="elegant-service-title font-serif">Beach Towels</h4>
<p class="elegant-service-desc">Ready for the ocean</p>
</div>
</div>
</div>
<!-- Add-ons -->
<div class="elegant-amenities-section">
  <div style="text-align: center; margin-bottom: 4rem;">
    <span class="elegant-section-label">Enhance Your Stay</span>
    <h2 class="elegant-section-title font-serif" style="margin-top: 1rem;">Add-On Experiences</h2>
  </div>
  
  <div class="elegant-addons-grid">
    <div class="elegant-addon-card" style="background: linear-gradient(135deg, #00333E, #002529);">
      <div class="elegant-addon-bg" style="background-color: rgba(201,168,106,0.1);"></div>
      <div class="elegant-addon-content">
        <div class="elegant-addon-icon" style="background-color: #C9A86A;">
          <svg style="width: 2rem; height: 2rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
          </svg>
        </div>
        <div class="elegant-addon-info">
          <h3 class="elegant-addon-title font-serif" style="color: white;">Private Chef Service</h3>
          <p class="elegant-addon-desc" style="color: rgba(255,255,255,0.7);">Experience gourmet dining with our talented private chef. Custom menus tailored to your preferences.</p>
          <p class="elegant-addon-price font-serif" style="color: #C9A86A;">$150<span class="elegant-addon-period" style="color: rgba(255,255,255,0.6);">/day</span></p>
        </div>
      </div>
    </div>
    
    <div class="elegant-addon-card" style="background: linear-gradient(135deg, #5C2C35, #4A232B);">
      <div class="elegant-addon-bg" style="background-color: rgba(201,168,106,0.1);"></div>
      <div class="elegant-addon-content">
        <div class="elegant-addon-icon" style="background-color: #C9A86A;">
          <svg style="width: 2rem; height: 2rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
          </svg>
        </div>
        <div class="elegant-addon-info">
          <h3 class="elegant-addon-title font-serif" style="color: white;">Wine Tasting Dinner</h3>
          <p class="elegant-addon-desc" style="color: rgba(255,255,255,0.7);">Intimate candlelit wine pairing dinner at the villa with curated wines and gourmet cuisine.</p>
          <p class="elegant-addon-price font-serif" style="color: #C9A86A;">$120<span class="elegant-addon-period" style="color: rgba(255,255,255,0.6);">/person</span></p>
        </div>
      </div>
    </div>
    
    <div class="elegant-addon-card" style="background: linear-gradient(135deg, #3A6E6A, #2D5856);">
      <div class="elegant-addon-bg" style="background-color: rgba(201,168,106,0.1);"></div>
      <div class="elegant-addon-content">
        <div class="elegant-addon-icon" style="background-color: #C9A86A;">
          <svg style="width: 2rem; height: 2rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"></path>
          </svg>
        </div>
        <div class="elegant-addon-info">
          <h3 class="elegant-addon-title font-serif" style="color: white;">Excursions & Activities</h3>
          <p class="elegant-addon-desc" style="color: rgba(255,255,255,0.7);">Safari trips, snorkeling adventures, skydiving, and more curated experiences.</p>
          <p class="elegant-addon-price font-serif" style="color: #C9A86A;">From $80</p>
        </div>
      </div>
    </div>
    
    <div class="elegant-addon-card" style="background: linear-gradient(135deg, #C9A86A, #B8965A);">
      <div class="elegant-addon-bg" style="background-color: rgba(255,255,255,0.1);"></div>
      <div class="elegant-addon-content">
        <div class="elegant-addon-icon" style="background-color: white;">
          <svg style="width: 2rem; height: 2rem; color: #C9A86A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
          </svg>
        </div>
        <div class="elegant-addon-info">
          <h3 class="elegant-addon-title font-serif" style="color: white;">Special Celebrations</h3>
          <p class="elegant-addon-desc" style="color: rgba(255,255,255,0.8);">Romantic setups, anniversary surprises, birthday decorations, and special occasions.</p>
          <p class="elegant-addon-price font-serif" style="color: white;">From $200</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- CTA Section -->
<div class="elegant-cta-section">
  <div class="elegant-cta-wrapper">
    <div class="elegant-cta-bg"></div>
    <div class="elegant-cta-gradient"></div>
    <div class="elegant-cta-content">
      <span class="elegant-hero-badge">START YOUR JOURNEY</span>
      <h2 class="elegant-cta-title font-serif">Ready to Experience Elegant Kaya?</h2>
      <p class="elegant-cta-desc">Book your stay and create unforgettable memories in Diani's most elegant coastal retreat</p>
      <div class="elegant-cta-buttons">
        <a href="book-stay.html" class="elegant-btn elegant-btn-primary" style="width: 100%;">Reserve Your Stay</a>
        <a href="/contact" class="elegant-btn elegant-btn-secondary" style="width: 100%;">Ask a Question</a>
      </div>
    </div>
  </div>
</div>
  </div>
</section>
<script>
// Gallery lightbox functionality
document.addEventListener('DOMContentLoaded', function() {
  const elegantGalleryImages = document.querySelectorAll('#elegantGallery img');
  
  elegantGalleryImages.forEach(img => {
    img.addEventListener('click', function() {
      const lightbox = document.createElement('div');
      lightbox.className = 'elegant-lightbox';
      lightbox.innerHTML = `
        <div class="elegant-lightbox-content">
          <img src="${this.src}" alt="${this.alt}" class="elegant-lightbox-img">
          <button class="elegant-lightbox-close">
            Close
            <svg style="width: 1.5rem; height: 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      `;
      
      document.body.appendChild(lightbox);
      document.body.style.overflow = 'hidden';
      
      lightbox.querySelector('button').addEventListener('click', closeLightbox);
      lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
      });
      
      function closeLightbox() {
        document.body.removeChild(lightbox);
        document.body.style.overflow = '';
      }
      
      document.addEventListener('keydown', function escHandler(e) {
        if (e.key === 'Escape') {
          closeLightbox();
          document.removeEventListener('keydown', escHandler);
        }
      });
    });
  });
});
</script>
<?php include 'includes/footer.php'; ?>