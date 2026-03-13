<?php
// Travel & Tour Booking System - Premium Edition
session_start();

if (!file_exists('data')) {
    mkdir('data');
}

$tours_file = 'data/tours.json';
if (!file_exists($tours_file)) {
    $default_tours = [
        [
            'id' => 1,
            'name' => 'Paris City Experience',
            'destination' => 'Paris, France',
            'duration' => '5 days',
            'price' => 1299,
            'image' => 'https://images.unsplash.com/photo-1499856871957-5b06b934db16?w=600&h=400&fit=crop',
            'description' => 'Experience the magic of Paris with guided tours of Eiffel Tower, Louvre Museum, and Seine River cruise.',
            'rating' => 4.8,
            'reviews' => 127
        ],
        [
            'id' => 2,
            'name' => 'Bali Beach Resort',
            'destination' => 'Bali, Indonesia',
            'duration' => '7 days',
            'price' => 899,
            'image' => 'https://images.unsplash.com/photo-1433086720902-d80dbb4fc842?w=600&h=400&fit=crop',
            'description' => 'Relax on pristine beaches, explore ancient temples, and enjoy water sports in tropical paradise.',
            'rating' => 4.9,
            'reviews' => 245
        ],
        [
            'id' => 3,
            'name' => 'Swiss Alpine Adventure',
            'destination' => 'Switzerland',
            'duration' => '6 days',
            'price' => 1599,
            'image' => 'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?w=600&h=400&fit=crop',
            'description' => 'Mountain hiking, scenic trains, and charming villages in the heart of the Alps.',
            'rating' => 4.7,
            'reviews' => 189
        ],
        [
            'id' => 4,
            'name' => 'Tokyo Cultural Tour',
            'destination' => 'Tokyo, Japan',
            'duration' => '5 days',
            'price' => 1199,
            'image' => 'https://images.unsplash.com/photo-1540959375944-7049f642e9a1?w=600&h=400&fit=crop',
            'description' => 'Explore temples, gardens, modern technology, and traditional Japanese culture.',
            'rating' => 4.8,
            'reviews' => 198
        ],
        [
            'id' => 5,
            'name' => 'New York City Grand Tour',
            'destination' => 'New York, USA',
            'duration' => '4 days',
            'price' => 799,
            'image' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=600&h=400&fit=crop',
            'description' => 'Must-see attractions including Times Square, Central Park, Statue of Liberty and Broadway shows.',
            'rating' => 4.6,
            'reviews' => 312
        ],
        [
            'id' => 6,
            'name' => 'Dubai Luxury Escape',
            'destination' => 'Dubai, UAE',
            'duration' => '5 days',
            'price' => 1499,
            'image' => 'https://images.unsplash.com/photo-1512453694467-b4b0103cb5df?w=600&h=400&fit=crop',
            'description' => 'Luxury shopping, desert safari, modern skyscrapers, and pristine beaches.',
            'rating' => 4.9,
            'reviews' => 156
        ]
    ];
    file_put_contents($tours_file, json_encode($default_tours, JSON_PRETTY_PRINT));
}

$tours = json_decode(file_get_contents($tours_file), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel & Tour Booking - Your Adventure Awaits</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        :root {
            --primary: #04bfae;
            --secondary: #ffa501;
            --dark: #0f172a;
            --light: #f0f9ff;
            --text: #1e293b;
            --text-light: #64748b;
            --gradient-1: linear-gradient(135deg, #04bfae 0%, #0891b2 100%);
            --gradient-2: linear-gradient(135deg, #ffa501 0%, #f97316 100%);
            --shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 25px 80px rgba(0, 0, 0, 0.12);
        }
        
        html { 
            scroll-behavior: smooth; 
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background: linear-gradient(135deg, #f0f9ff 0%, #fef2f2 100%);
            line-height: 1.6;
        }
        
        /* ===== HEADER ===== */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
            padding: 1.2rem 2rem;
        }
        
        nav h1 {
            font-size: 28px;
            font-weight: 800;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 40px;
        }
        
        nav a {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s ease;
            position: relative;
        }
        
        nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }
        
        nav a:hover {
            color: var(--primary);
        }
        
        nav a:hover::after {
            width: 100%;
        }
        
        nav a.admin-btn {
            background: var(--gradient-2);
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        nav a.admin-btn::after {
            display: none;
        }
        
        nav a.admin-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255, 165, 1, 0.3);
        }
        
        /* ===== HERO ===== */
        .hero {
            background: linear-gradient(135deg, rgba(4, 191, 174, 0.1) 0%, rgba(255, 165, 1, 0.1) 100%),
                        url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1600&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.5);
            z-index: 1;
        }
        
        .hero-content {
            max-width: 700px;
            z-index: 2;
            animation: fadeInUp 1s ease-out;
        }
        
        .hero h2 {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 18px;
            margin-bottom: 40px;
            opacity: 0.95;
            font-weight: 300;
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }
        
        .btn {
            padding: 14px 32px;
            border-radius: 50px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 15px;
        }
        
        .btn-primary {
            background: var(--gradient-1);
            color: white;
            box-shadow: 0 10px 30px rgba(4, 191, 174, 0.2);
        }
        
        .btn-primary:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 40px rgba(4, 191, 174, 0.4);
        }
        
        .btn-secondary {
            background: white;
            color: var(--primary);
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
        }
        
        .btn-secondary:hover {
            transform: translateY(-4px);
            background: var(--light);
        }
        
        /* ===== SECTION ===== */
        .section {
            max-width: 1400px;
            margin: 0 auto;
            padding: 80px 40px;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-size: 44px;
            font-weight: 800;
            margin-bottom: 15px;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .section-title p {
            font-size: 18px;
            color: var(--text-light);
            max-width: 500px;
            margin: 0 auto;
        }
        
        /* ===== SEARCH ===== */
        .search-section {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 60px;
            animation: fadeInUp 0.8s ease-out 0.2s backwards;
        }
        
        .search-section h3 {
            font-size: 22px;
            margin-bottom: 25px;
            color: var(--text);
        }
        
        .search-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .search-grid input,
        .search-grid select {
            padding: 14px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }
        
        .search-grid input:focus,
        .search-grid select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(4, 191, 174, 0.1);
        }
        
        .search-grid .btn {
            width: 100%;
            background: var(--gradient-2);
            color: white;
        }
        
        /* ===== TOURS GRID ===== */
        .tours-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
            gap: 30px;
        }
        
        .tour-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeInUp 0.6s ease-out backwards;
            cursor: pointer;
        }
        
        .tour-card:nth-child(1) { animation-delay: 0.1s; }
        .tour-card:nth-child(2) { animation-delay: 0.2s; }
        .tour-card:nth-child(3) { animation-delay: 0.3s; }
        .tour-card:nth-child(4) { animation-delay: 0.4s; }
        .tour-card:nth-child(5) { animation-delay: 0.5s; }
        .tour-card:nth-child(6) { animation-delay: 0.6s; }
        
        .tour-card:hover {
            transform: translateY(-12px);
            box-shadow: var(--shadow-lg);
        }
        
        .tour-image-wrapper {
            position: relative;
            height: 240px;
            overflow: hidden;
        }
        
        .tour-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        
        .tour-card:hover .tour-image {
            transform: scale(1.08);
        }
        
        .tour-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--gradient-2);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .tour-rating {
            position: absolute;
            bottom: 15px;
            left: 15px;
            background: rgba(255, 255, 255, 0.95);
            padding: 8px 12px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }
        
        .star {
            color: #fbbf24;
        }
        
        .tour-content {
            padding: 28px;
        }
        
        .tour-content h3 {
            color: var(--primary);
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .tour-destination {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .tour-description {
            color: var(--text-light);
            font-size: 14px;
            line-height: 1.6;
            margin: 15px 0;
            min-height: 56px;
        }
        
        .tour-meta {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            margin: 15px 0;
            font-size: 14px;
            color: var(--text-light);
        }
        
        .tour-price {
            font-size: 28px;
            color: var(--primary);
            font-weight: 800;
            margin: 15px 0;
        }
        
        .price-currency {
            font-size: 18px;
            font-weight: 600;
        }
        
        .tour-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 20px;
        }
        
        .tour-actions .btn {
            padding: 12px;
            font-size: 14px;
            text-align: center;
        }
        
        .btn-outline {
            background: var(--light);
            color: var(--primary);
            border: 2px solid var(--primary);
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }
        
        /* ===== FEATURES ===== */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }
        
        .feature-card {
            text-align: center;
            animation: fadeInUp 0.8s ease-out backwards;
        }
        
        .feature-card:nth-child(1) { animation-delay: 0.2s; }
        .feature-card:nth-child(2) { animation-delay: 0.3s; }
        .feature-card:nth-child(3) { animation-delay: 0.4s; }
        
        .feature-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .feature-card h3 {
            font-size: 20px;
            margin-bottom: 15px;
            color: var(--text);
        }
        
        .feature-card p {
            color: var(--text-light);
            font-size: 15px;
            line-height: 1.6;
        }
        
        /* ===== TESTIMONIALS ===== */
        .testimonials-section {
            background: linear-gradient(135deg, rgba(4, 191, 174, 0.05) 0%, rgba(255, 165, 1, 0.05) 100%);
        }
        
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 60px;
        }
        
        .testimonial {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            animation: fadeInUp 0.8s ease-out backwards;
        }
        
        .testimonial:nth-child(1) { animation-delay: 0.2s; }
        .testimonial:nth-child(2) { animation-delay: 0.3s; }
        .testimonial:nth-child(3) { animation-delay: 0.4s; }
        
        .testimonial-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .testimonial-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient-1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 20px;
        }
        
        .testimonial-name {
            font-weight: 700;
            color: var(--text);
        }
        
        .testimonial-role {
            font-size: 13px;
            color: var(--text-light);
        }
        
        .testimonial-stars {
            color: #fbbf24;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .testimonial-text {
            color: var(--text-light);
            line-height: 1.8;
            font-style: italic;
        }
        
        /* ===== FOOTER ===== */
        footer {
            background: var(--dark);
            color: white;
            padding: 60px 40px 30px;
            margin-top: 80px;
        }
        
        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-section h4 {
            font-size: 18px;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .footer-section ul {
            list-style: none;
        }
        
        .footer-section ul li {
            margin-bottom: 12px;
        }
        
        .footer-section a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-section a:hover {
            color: var(--primary);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 30px;
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }
        
        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            nav ul {
                gap: 20px;
            }
            
            nav h1 {
                font-size: 22px;
            }
            
            .hero h2 {
                font-size: 36px;
            }
            
            .section {
                padding: 50px 20px;
            }
            
            .section-title h2 {
                font-size: 32px;
            }
            
            .tours-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-buttons {
                flex-direction: column;
            }
            
            .search-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigator -->
    <header>
<nav>
            <h1>✈️ Wanderlust</h1>
            <ul>
                <li><a href="#tours">Explore</a></li>
                <li><a href="#why">Why Us</a></li>
                <li><a href="#testimonials">Reviews</a></li>
                <li><a href="admin.php" class="admin-btn">Admin</a></li>
            </ul>
        </nav>
    </header>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h2>Discover Your Next Adventure</h2>
            <p>Explore the world's most beautiful destinations with expertly curated tours and unforgettable experiences</p>
            <div class="cta-buttons">
                <a href="#tours" class="btn btn-primary">Browse Tours</a>
                <a href="#tours" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
    </section>
    
    <!-- Tours Section -->
    <section class="section" id="tours">
        <div class="section-title">
            <h2>Featured Destinations</h2>
            <p>Hand-picked experiences from around the world</p>
        </div>
        
        <div class="search-section">
            <h3>✨ Find Your Perfect Tour</h3>
            <div class="search-grid">
                <input type="text" placeholder="Search destination...">
                <input type="number" placeholder="Max budget ($)">
                <select>
                    <option>Duration</option>
                    <option>3-5 days</option>
                    <option>5-7 days</option>
                    <option>7+ days</option>
                </select>
                <button class="btn btn-primary">Search</button>
            </div>
        </div>
        
        <div class="tours-grid">
            <?php foreach ($tours as $tour): ?>
            <div class="tour-card">
                <div class="tour-image-wrapper">
                    <img src="<?= htmlspecialchars($tour['image']) ?>" alt="<?= htmlspecialchars($tour['name']) ?>" class="tour-image">
                    <div class="tour-badge">Popular</div>
                    <div class="tour-rating">
                        <span class="star">★</span> <?= $tour['rating'] ?> (<?= $tour['reviews'] ?>)
                    </div>
                </div>
                <div class="tour-content">
                    <h3><?= htmlspecialchars($tour['name']) ?></h3>
                    <p class="tour-destination">📍 <?= htmlspecialchars($tour['destination']) ?></p>
                    
                    <div class="tour-meta">
                        <span>⏱️ <?= htmlspecialchars($tour['duration']) ?></span>
                    </div>
                    
                    <p class="tour-description"><?= htmlspecialchars($tour['description']) ?></p>
                    
                    <div class="tour-price">
                        <span class="price-currency">₹</span><?= number_format($tour['price']) ?>
                    </div>
                    
                    <div class="tour-actions">
                        <a href="booking.php?tour_id=<?= $tour['id'] ?>" class="btn btn-primary" style="grid-column: 1 / -1;">Book Now</a>
                        <a href="tour-detail.php?id=<?= $tour['id'] ?>" class="btn btn-outline">Details</a>
                        <a href="#" class="btn btn-outline">✓ Save</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    
    <!-- Why Choose Us -->
    <section class="section" id="why" style="background: linear-gradient(135deg, rgba(4, 191, 174, 0.05) 0%, rgba(255, 165, 1, 0.05) 100%);">
        <div class="section-title">
            <h2>Why Choose Wanderlust?</h2>
            <p>Experience travel like never before</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🌍</div>
                <h3>Global Coverage</h3>
                <p>Explore 150+ destinations across 6 continents with handpicked local experts</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💎</div>
                <h3>Premium Quality</h3>
                <p>5-star accommodations and experiences at competitive prices</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎯</div>
                <h3>Expert Guides</h3>
                <p>Professional, multilingual guides who bring destinations to life</p>
            </div>
        </div>
    </section>
    
    <!-- Testimonials -->
    <section class="section testimonials-section" id="testimonials">
        <div class="section-title">
            <h2>What Travelers Say</h2>
            <p>Real experiences from real travelers</p>
        </div>
        
        <div class="testimonials-grid">
            <div class="testimonial">
                <div class="testimonial-header">
                    <div class="testimonial-avatar">SA</div>
                    <div>
                        <div class="testimonial-name">Sarah Anderson</div>
                        <div class="testimonial-role">Paris Tour Attendee</div>
                    </div>
                </div>
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"The Paris experience was absolutely magical! The attention to detail and personalized service made our honeymoon unforgettable. Highly recommend!"</p>
            </div>
            
            <div class="testimonial">
                <div class="testimonial-header">
                    <div class="testimonial-avatar">MJ</div>
                    <div>
                        <div class="testimonial-name">Michael Johnson</div>
                        <div class="testimonial-role">Bali Tour Attendee</div>
                    </div>
                </div>
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"Best vacation ever! The Bali package was perfect, from the luxury resorts to the cultural experiences. Value for money was incredible!"</p>
            </div>
            
            <div class="testimonial">
                <div class="testimonial-header">
                    <div class="testimonial-avatar">EW</div>
                    <div>
                        <div class="testimonial-name">Emma Wilson</div>
                        <div class="testimonial-role">Swiss Alps Adventurer</div>
                    </div>
                </div>
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"The Swiss Alps adventure exceeded all expectations. Professional guides, stunning views, and seamless organization. Will definitely book again!"</p>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h4>About Wanderlust</h4>
                <p style="color: rgba(255, 255, 255, 0.7); line-height: 1.8;">We're committed to creating unforgettable travel experiences that inspire and transform.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#tours">Explore Tours</a></li>
                    <li><a href="#why">Why Choose Us</a></li>
                    <li><a href="#testimonials">Reviews</a></li>
                    <li><a href="admin.php">Admin Panel</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact Info</h4>
                <ul>
                    <li>📧 info@wanderlust.com</li>
                    <li>📞 +91 8208610866</li>
                    <li>🌐 www.wanderlust.com</li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Newsletter</h4>
                <p style="color: rgba(255, 255, 255, 0.7); margin-bottom: 15px;">Get exclusive deals and travel tips</p>
                <input type="email" placeholder="Your email" style="width: 100%; padding: 10px; border: none; border-radius: 8px; margin-bottom: 10px;">
                <button class="btn btn-primary" style="width: 100%;">Subscribe</button>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2026 Wanderlust Travel. All rights reserved. | <a href="#" style="color: rgba(255, 255, 255, 0.7);">Privacy Policy</a> | <a href="#" style="color: rgba(255, 255, 255, 0.7);">Terms of Service</a></p>
        </div>
    </footer>
</body>
</html>