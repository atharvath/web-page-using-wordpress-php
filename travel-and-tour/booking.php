<?php
// Booking Page - Wanderlust Travel
session_start();

// Load tours data
$tours = json_decode(file_get_contents('data/tours.json'), true);

// Get tour ID from URL
$tour_id = isset($_GET['tour_id']) ? intval($_GET['tour_id']) : 0;

// Find the selected tour
$selected_tour = null;
foreach ($tours as $tour) {
    if ($tour['id'] === $tour_id) {
        $selected_tour = $tour;
        break;
    }
}

// If no tour selected, redirect to home
if (!$selected_tour) {
    header('Location: index.php');
    exit;
}

// Handle booking form submission
$booking_success = false;
$booking_ref = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $travelers = $_POST['travelers'] ?? '2 Adults';
    $travel_date = $_POST['travel_date'] ?? '';
    $payment_method = $_POST['payment_method'] ?? 'Credit Card';
    
    // Load existing bookings
    $bookings_file = 'data/bookings.json';
    $bookings = file_exists($bookings_file) ? json_decode(file_get_contents($bookings_file), true) : [];
    
    // Generate booking reference
    $booking_id = 'BK' . str_pad(count($bookings) + 1, 3, '0', STR_PAD_LEFT);
    $booking_ref = 'WL-' . date('Y') . '-' . str_pad(count($bookings) + 1, 3, '0', STR_PAD_LEFT);
    
    // Create new booking
    $new_booking = [
        'id' => $booking_id,
        'customer' => $name,
        'email' => $email,
        'phone' => $phone,
        'tour_id' => $selected_tour['id'],
        'tour' => $selected_tour['name'],
        'destination' => $selected_tour['destination'],
        'duration' => $selected_tour['duration'],
        'travelers' => $travelers,
        'date' => $travel_date,
        'amount' => $selected_tour['price'],
        'status' => 'Confirmed',
        'paymentMethod' => $payment_method,
        'bookingRef' => $booking_ref
    ];
    
    // Save booking
    $bookings[] = $new_booking;
    file_put_contents($bookings_file, json_encode($bookings, JSON_PRETTY_PRINT));
    
    $booking_success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Tour - Wanderlust Travel</title>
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
            min-height: 100vh;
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
        
        .booking-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        
        @media (max-width: 768px) {
            .booking-container { grid-template-columns: 1fr; }
        }
        
        .tour-summary {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            height: fit-content;
        }
        
        .tour-summary h2 {
            font-size: 24px;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .tour-summary img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        
        .tour-detail-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .tour-detail-item:last-child {
            border-bottom: none;
        }
        
        .tour-detail-item .label {
            color: var(--text-light);
        }
        
        .tour-detail-item .value {
            font-weight: 600;
        }
        
        .total-price {
            background: var(--light);
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
        }
        
        .total-price .price {
            font-size: 32px;
            font-weight: 800;
            color: var(--primary);
        }
        
        .booking-form {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        }
        
        .booking-form h2 {
            font-size: 24px;
            margin-bottom: 25px;
            color: var(--dark);
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(4, 191, 174, 0.1);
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
        }
        
        .btn-book:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(4, 191, 174, 0.3);
        }
        
        .success-message {
            text-align: center;
            padding: 40px;
        }
        
        .success-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        
        .success-message h3 {
            font-size: 28px;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .success-message p {
            color: var(--text-light);
            margin-bottom: 10px;
        }
        
        .booking-ref {
            background: var(--light);
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
        }
        
        .booking-ref .ref-number {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
<header>
        <img src="Wanderlust_Logo_with_Globe_and_Paper_Airplane-removebg-preview.png" alt="Wanderlust" style="height: 40px;">
        <a href="index.php">← Back to Tours</a>
    </header>
    
    <?php if ($booking_success): ?>
    <div class="booking-container">
        <div class="booking-form">
            <div class="success-message">
                <div class="success-icon">✅</div>
                <h3>Booking Confirmed!</h3>
                <p>Thank you for booking with Wanderlust Travel.</p>
                <p>Your booking details have been sent to your email.</p>
                
                <div class="booking-ref">
                    <p>Your Booking Reference:</p>
                    <div class="ref-number"><?= $booking_ref ?></div>
                </div>
                
                <p><strong>Tour:</strong> <?= htmlspecialchars($selected_tour['name']) ?></p>
                <p><strong>Date:</strong> <?= htmlspecialchars($_POST['travel_date']) ?></p>
                <p><strong>Travelers:</strong> <?= htmlspecialchars($_POST['travelers']) ?></p>
                
                <a href="index.php" class="back-link">Browse More Tours →</a>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="booking-container">
        <div class="tour-summary">
            <h2>Tour Summary</h2>
            <img src="<?= htmlspecialchars($selected_tour['image']) ?>" alt="<?= htmlspecialchars($selected_tour['name']) ?>">
            
            <h3><?= htmlspecialchars($selected_tour['name']) ?></h3>
            <p style="color: var(--text-light); margin-bottom: 20px;"><?= htmlspecialchars($selected_tour['description']) ?></p>
            
            <div class="tour-detail-item">
                <span class="label">📍 Destination</span>
                <span class="value"><?= htmlspecialchars($selected_tour['destination']) ?></span>
            </div>
            <div class="tour-detail-item">
                <span class="label">⏱️ Duration</span>
                <span class="value"><?= htmlspecialchars($selected_tour['duration']) ?></span>
            </div>
            <div class="tour-detail-item">
                <span class="label">⭐ Rating</span>
                <span class="value"><?= $selected_tour['rating'] ?> (<?= $selected_tour['reviews'] ?> reviews)</span>
            </div>
            
            <div class="total-price">
                <div class="tour-detail-item">
                    <span class="label">Total Price</span>
                    <span class="price">₹<?= number_format($selected_tour['price']) ?></span>
                </div>
            </div>
        </div>
        
        <div class="booking-form">
            <h2>Book Your Tour</h2>
            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="phone" placeholder="Enter your phone number" required>
                    </div>
                    <div class="form-group">
                        <label>Number of Travelers *</label>
                        <select name="travelers" required>
                            <option value="">Select travelers</option>
                            <option value="1 Adult">1 Adult</option>
                            <option value="2 Adults" selected>2 Adults</option>
                            <option value="2 Adults, 1 Child">2 Adults, 1 Child</option>
                            <option value="2 Adults, 2 Children">2 Adults, 2 Children</option>
                            <option value="3 Adults">3 Adults</option>
                            <option value="4 Adults">4 Adults</option>
                            <option value="Family (2 Adults, 3+ Children)">Family (2 Adults, 3+ Children)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Travel Date *</label>
                        <input type="date" name="travel_date" required>
                    </div>
                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select name="payment_method" required>
                            <option value="Credit Card">Credit Card</option>
                            <option value="Debit Card">Debit Card</option>
                            <option value="UPI">UPI</option>
                            <option value="Net Banking">Net Banking</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn-book">Confirm Booking</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>
