<?php
// Tour Detail Page - Wanderlust Travel
session_start();

// Load tours data
$tours = json_decode(file_get_contents('data/tours.json'), true);

// Get tour ID from URL
$tour_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Find the selected tour
$tour = null;
foreach ($tours as $t) {
    if ($t['id'] === $tour_id) {
        $tour = $t;
        break;
    }
}

// If no tour found, redirect to home
if (!$tour) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tour['name']) ?> - Wanderlust Travel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        :root {
            --primary: #04bfae;
            --secondary: #ffa501;
            --dark: #0f172a;
            --light: #f0f9ff;
            --text: #1e293b;
            --text-light: #64748b;
            --gradient-1: linear-gradient(135deg, #04bfae 0%, #0891b2 100%);
            --gradient-2: linear-gradient(135deg, #ffa501 0%, #f97316 100%);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background: linear-gradient(135deg, #f0f9ff 0%, #fef2f2 100%);
            line-height: 1.6;
        }
        
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        
        header h1 {
            font-size: 24px;
            font-weight: 800;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        header a {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
        }
        
        .detail-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .tour-hero {
            position: relative;
            height: 400px;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .tour-hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .tour-hero-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            padding: 40px;
            color: white;
        }
        
        .tour-hero-overlay h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .tour-badges {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .badge-rating {
            background: rgba(255,255,255,0.9);
            color: var(--text);
        }
        
        .badge-popular {
            background: var(--gradient-2);
            color: white;
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        
        @media (max-width: 768px) {
            .content-grid { grid-template-columns: 1fr; }
        }
        
        .main-content {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }
        
        .section-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--dark);
        }
        
        .tour-description {
            color: var(--text-light);
            line-height: 1.8;
            margin-bottom: 30px;
        }
        
        .highlights {
            margin-bottom: 30px;
        }
        
        .highlights ul {
            list-style: none;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .highlights li {
            padding: 12px 15px;
            background: var(--light);
            border-radius: 10px;
            font-size: 14px;
        }
        
        .highlights li::before {
            content: "✓ ";
            color: var(--primary);
            font-weight: 700;
        }
        
        .itinerary {
            margin-bottom: 30px;
        }
        
        .itinerary-day {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 15px;
            overflow: hidden;
        }
        
        .itinerary-header {
            background: var(--light);
            padding: 15px 20px;
            font-weight: 600;
            cursor: pointer;
        }
        
        .itinerary-content {
            padding: 20px;
            color: var(--text-light);
            font-size: 14px;
        }
        
        .sidebar {
            position: sticky;
            top: 100px;
        }
        
        .booking-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            position: sticky;
            top: 100px;
        }
        
        .price-section {
            margin-bottom: 25px;
        }
        
        .price-label {
            color: var(--text-light);
            font-size: 14px;
        }
        
        .price {
            font-size: 36px;
            font-weight: 800;
            color: var(--primary);
        }
        
        .price span {
            font-size: 16px;
            font-weight: 500;
            color: var(--text-light);
        }
        
        .tour-info {
            margin-bottom: 25px;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: var(--text-light);
        }
        
        .info-value {
            font-weight: 600;
        }
        
        .btn-book {
            width: 100%;
            padding: 18px;
            background: var(--gradient-1);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
        }
        
        .btn-book:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(4, 191, 174, 0.3);
        }
        
        .btn-save {
            width: 100%;
            padding: 14px;
            background: var(--light);
            color: var(--primary);
            border: 2px solid var(--primary);
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 12px;
            transition: all 0.3s ease;
        }
        
        .btn-save:hover {
            background: var(--primary);
            color: white;
        }
        
        .included-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }
        
        .included-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .included-list {
            list-style: none;
            font-size: 14px;
            color: var(--text-light);
        }
        
        .included-list li {
            padding: 8px 0;
        }
        
        .included-list li::before {
            content: "✓ ";
            color: var(--primary);
        }
    </style>
</head>
<body>
    <header>
        <h1>✈️ Wanderlust</h1>
        <a href="index.php">← Back to Tours</a>
    </header>
    
    <div class="detail-container">
        <div class="tour-hero">
            <img src="<?= htmlspecialchars($tour['image']) ?>" alt="<?= htmlspecialchars($tour['name']) ?>">
            <div class="tour-hero-overlay">
                <h1><?= htmlspecialchars($tour['name']) ?></h1>
                <p>📍 <?= htmlspecialchars($tour['destination']) ?></p>
                <div class="tour-badges">
                    <span class="badge badge-rating">★ <?= $tour['rating'] ?> (<?= $tour['reviews'] ?> reviews)</span>
                    <span class="badge badge-popular">Popular</span>
                </div>
            </div>
        </div>
        
        <div class="content-grid">
            <div class="main-content">
                <h2 class="section-title">About This Tour</h2>
                <p class="tour-description"><?= htmlspecialchars($tour['description']) ?></p>
                
                <h2 class="section-title">Tour Highlights</h2>
                <div class="highlights">
                    <ul>
                        <li>Professional multilingual guide</li>
                        <li>Comfortable transportation</li>
                        <li>4-star accommodation</li>
                        <li>All entrance fees included</li>
                        <li>Daily breakfast & dinner</li>
                        <li>Airport transfers</li>
                        <li>24/7 customer support</li>
                        <li>Free cancellation (7 days before)</li>
                    </ul>
                </div>
                
                <h2 class="section-title">Sample Itinerary</h2>
                <div class="itinerary">
                    <div class="itinerary-day">
                        <div class="itinerary-header">Day 1: Arrival & Welcome</div>
                        <div class="itinerary-content">
                            Arrive at your destination and check into your hotel. Evening welcome dinner with traditional cuisine and cultural show.
                        </div>
                    </div>
                    <div class="itinerary-day">
                        <div class="itinerary-header">Day 2: City Tour</div>
                        <div class="itinerary-content">
                            Full day guided tour of major attractions. Visit famous landmarks and learn about local history and culture.
                        </div>
                    </div>
                    <div class="itinerary-day">
                        <div class="itinerary-header">Day 3: Adventure Activities</div>
                        <div class="itinerary-content">
                            Enjoy exciting adventure activities and explore natural wonders. Evening free for leisure and shopping.
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="sidebar">
                <div class="booking-card">
                    <div class="price-section">
                        <div class="price-label">Starting from</div>
                        <div class="price">₹<?= number_format($tour['price']) ?> <span>/person</span></div>
                    </div>
                    
                    <div class="tour-info">
                        <div class="info-item">
                            <span class="info-label">Duration</span>
                            <span class="info-value"><?= htmlspecialchars($tour['duration']) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Group Size</span>
                            <span class="info-value">Max 12 people</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Language</span>
                            <span class="info-value">English, Hindi</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Availability</span>
                            <span class="info-value" style="color: var(--primary);">Available</span>
                        </div>
                    </div>
                    
                    <a href="booking.php?tour_id=<?= $tour['id'] ?>" class="btn-book">Book Now</a>
                    <button class="btn-save">♡ Save for Later</button>
                    
                    <div class="included-section">
                        <div class="included-title">What's Included:</div>
                        <ul class="included-list">
                            <li>Accommodation</li>
                            <li>Meals (Breakfast & Dinner)</li>
                            <li>Guided Tours</li>
                            <li>Airport Transfers</li>
                            <li>All Taxes & Fees</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
