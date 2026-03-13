<?php
// Admin Panel - Wanderlust Travel
session_start();

// Initialize sample data if not exists
if (!file_exists('data')) {
    mkdir('data');
}

// Sample bookings data
$bookings_file = 'data/bookings.json';
if (!file_exists($bookings_file)) {
    $default_bookings = [
        [
            'id' => 'BK001',
            'customer' => 'John Smith',
            'email' => 'john.smith@email.com',
            'phone' => '+91 98765 43210',
            'tour_id' => 1,
            'tour' => 'Paris City Experience',
            'destination' => 'Paris, France',
            'duration' => '5 days',
            'travelers' => '2 Adults',
            'date' => 'December 15, 2024',
            'amount' => 1299,
            'status' => 'Confirmed',
            'paymentMethod' => 'Credit Card',
            'bookingRef' => 'WL-2024-001'
        ],
        [
            'id' => 'BK002',
            'customer' => 'Sarah Johnson',
            'email' => 'sarah.j@email.com',
            'phone' => '+91 98765 12345',
            'tour_id' => 2,
            'tour' => 'Bali Beach Resort',
            'destination' => 'Bali, Indonesia',
            'duration' => '7 days',
            'travelers' => '2 Adults, 1 Child',
            'date' => 'December 18, 2024',
            'amount' => 899,
            'status' => 'Pending',
            'paymentMethod' => 'Debit Card',
            'bookingRef' => 'WL-2024-002'
        ],
        [
            'id' => 'BK003',
            'customer' => 'Mike Davis',
            'email' => 'mike.d@email.com',
            'phone' => '+91 98765 67890',
            'tour_id' => 3,
            'tour' => 'Swiss Alpine Adventure',
            'destination' => 'Switzerland',
            'duration' => '6 days',
            'travelers' => '2 Adults',
            'date' => 'December 20, 2024',
            'amount' => 1599,
            'status' => 'Confirmed',
            'paymentMethod' => 'UPI',
            'bookingRef' => 'WL-2024-003'
        ],
        [
            'id' => 'BK004',
            'customer' => 'Emily Brown',
            'email' => 'emily.b@email.com',
            'phone' => '+91 98765 11111',
            'tour_id' => 4,
            'tour' => 'Tokyo Cultural Tour',
            'destination' => 'Tokyo, Japan',
            'duration' => '5 days',
            'travelers' => '2 Adults',
            'date' => 'January 5, 2025',
            'amount' => 1199,
            'status' => 'Confirmed',
            'paymentMethod' => 'Credit Card',
            'bookingRef' => 'WL-2025-001'
        ],
        [
            'id' => 'BK005',
            'customer' => 'David Wilson',
            'email' => 'david.w@email.com',
            'phone' => '+91 98765 22222',
            'tour_id' => 6,
            'tour' => 'Dubai Luxury Escape',
            'destination' => 'Dubai, UAE',
            'duration' => '5 days',
            'travelers' => '2 Adults',
            'date' => 'January 10, 2025',
            'amount' => 1499,
            'status' => 'Cancelled',
            'paymentMethod' => 'Credit Card',
            'bookingRef' => 'WL-2025-002'
        ]
    ];
    file_put_contents($bookings_file, json_encode($default_bookings, JSON_PRETTY_PRINT));
}

$bookings = json_decode(file_get_contents($bookings_file), true);
$tours = json_decode(file_get_contents('data/tours.json'), true);

// Calculate stats
$totalBookings = count($bookings);
$totalRevenue = array_sum(array_column($bookings, 'amount'));
$confirmedBookings = count(array_filter($bookings, function($b) { return $b['status'] === 'Confirmed'; }));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Wanderlust Travel</title>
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
            --success: #22c55e;
            --danger: #ef4444;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background: linear-gradient(135deg, #f0f9ff 0%, #fef2f2 100%);
            line-height: 1.6;
            min-height: 100vh;
        }
        
        header {
            background: var(--dark);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        header h1 { font-size: 24px; display: flex; align-items: center; gap: 10px; }
        header a { color: white; text-decoration: none; padding: 8px 16px; background: var(--primary); border-radius: 8px; }
        
        .admin-container { max-width: 1400px; margin: 0 auto; padding: 30px; }
        .admin-header { margin-bottom: 30px; }
        .admin-header h2 { font-size: 32px; color: var(--dark); }
        .admin-header p { color: var(--text-light); }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .stat-card h3 { font-size: 14px; color: var(--text-light); margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card .number { font-size: 36px; font-weight: 800; color: var(--primary); }
        .stat-card .change { font-size: 14px; margin-top: 5px; color: var(--success); }
        
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }
        
        .tab {
            padding: 12px 24px;
            background: transparent;
            border: none;
            font-size: 15px;
            font-weight: 600;
            color: var(--text-light);
            cursor: pointer;
            border-radius: 8px 8px 0 0;
            transition: all 0.3s ease;
        }
        
        .tab.active { background: var(--primary); color: white; }
        .tab:hover:not(.active) { background: var(--light); color: var(--primary); }
        
        .table-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        
        table { width: 100%; border-collapse: collapse; }
        thead { background: var(--light); }
        th { padding: 16px 20px; text-align: left; font-weight: 600; font-size: 14px; text-transform: uppercase; }
        td { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; }
        tr:hover { background: #f8fafc; }
        
        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status.confirmed { background: #dcfce7; color: #166534; }
        .status.pending { background: #fef3c7; color: #92400e; }
        .status.cancelled { background: #fee2e2; color: #991b1b; }
        
        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            margin-right: 5px;
        }
        
        .action-btn.view { background: var(--light); color: var(--primary); }
        .action-btn.edit { background: #fef3c7; color: #92400e; }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
        }
        
        .btn { padding: 12px 24px; border-radius: 10px; border: none; font-weight: 600; cursor: pointer; font-size: 15px; }
        .btn-primary { background: var(--primary); color: white; }
        
        .tours-admin-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        
        .tour-admin-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        .tour-admin-card img { width: 100%; height: 150px; object-fit: cover; }
        .tour-admin-card .content { padding: 20px; }
        .tour-admin-card h3 { font-size: 18px; color: var(--primary); margin-bottom: 8px; }
        .tour-admin-card .price { font-size: 24px; font-weight: 700; }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active { display: flex; }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 20px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-header h3 { font-size: 24px; }
        .modal-close { background: none; border: none; font-size: 24px; cursor: pointer; color: var(--text-light); }
        
        .booking-details { display: grid; gap: 15px; }
        .booking-detail { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0; }
        .booking-detail label { font-weight: 600; color: var(--text-light); }
        .booking-detail span { font-weight: 600; }
        
        .tab-content { display: none; }
        .tab-content.active { display: block; }
    </style>
</head>
<body>
<header>
        <img src="Wanderlust_Logo_with_Globe_and_Paper_Airplane-removebg-preview.png" alt="Wanderlust Admin" style="height: 35px;">
        <div>
            <a href="index.php">← Back to Website</a>
        </div>
    </header>
    
    <div class="admin-container">
        <div class="admin-header">
            <h2>Dashboard</h2>
            <p>Manage your tours, bookings, and customers</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Tours</h3>
                <div class="number"><?= count($tours) ?></div>
                <div class="change">↑ Active tours</div>
            </div>
            <div class="stat-card">
                <h3>Total Bookings</h3>
                <div class="number"><?= $totalBookings ?></div>
                <div class="change"><?= $confirmedBookings ?> confirmed</div>
            </div>
            <div class="stat-card">
                <h3>Revenue</h3>
                <div class="number">₹<?= number_format($totalRevenue) ?></div>
                <div class="change">Total earnings</div>
            </div>
            <div class="stat-card">
                <h3>Customers</h3>
                <div class="number"><?= count(array_unique(array_column($bookings, 'email'))) ?></div>
                <div class="change">Unique customers</div>
            </div>
        </div>
        
        <div class="tabs">
            <button class="tab active" onclick="showTab('bookings')">Bookings</button>
            <button class="tab" onclick="showTab('tours')">Tours</button>
        </div>
        
        <div id="bookings-tab" class="tab-content active">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Customer</th>
                            <th>Tour</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td>#<?= $booking['id'] ?></td>
                            <td><?= htmlspecialchars($booking['customer']) ?></td>
                            <td><?= htmlspecialchars($booking['tour']) ?></td>
                            <td><?= htmlspecialchars($booking['date']) ?></td>
                            <td>₹<?= number_format($booking['amount']) ?></td>
                            <td><span class="status <?= strtolower($booking['status']) ?>"><?= $booking['status'] ?></span></td>
                            <td>
                                <button class="action-btn view" onclick="viewBooking('<?= $booking['id'] ?>')">View</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div id="tours-tab" class="tab-content">
            <div class="form-container">
                <h3 style="margin-bottom: 20px;">Add New Tour</h3>
                <form method="POST" action="admin.php?action=add_tour">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Tour Name</label>
                            <input type="text" name="tour_name" placeholder="Enter tour name" required>
                        </div>
                        <div class="form-group">
                            <label>Destination</label>
                            <input type="text" name="destination" placeholder="Enter destination" required>
                        </div>
                        <div class="form-group">
                            <label>Duration</label>
                            <input type="text" name="duration" placeholder="e.g., 5 days" required>
                        </div>
                        <div class="form-group">
                            <label>Price (₹)</label>
                            <input type="number" name="price" placeholder="Enter price" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" placeholder="Enter tour description" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Tour</button>
                </form>
            </div>
            
            <h3 style="margin-bottom: 20px;">Existing Tours</h3>
            <div class="tours-admin-grid">
                <?php foreach ($tours as $tour): ?>
                <div class="tour-admin-card">
                    <img src="<?= htmlspecialchars($tour['image']) ?>" alt="<?= htmlspecialchars($tour['name']) ?>">
                    <div class="content">
                        <h3><?= htmlspecialchars($tour['name']) ?></h3>
                        <p>📍 <?= htmlspecialchars($tour['destination']) ?> | ⏱️ <?= htmlspecialchars($tour['duration']) ?></p>
                        <div class="price">₹<?= number_format($tour['price']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <!-- Booking Details Modal -->
    <div class="modal" id="bookingModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Booking Details</h3>
                <button class="modal-close" onclick="closeModal()">×</button>
            </div>
            <div class="booking-details" id="bookingDetails"></div>
        </div>
    </div>
    
    <script>
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.getElementById(tabName + '-tab').classList.add('active');
            event.target.classList.add('active');
        }
        
        const bookings = <?= json_encode($bookings) ?>;
        
        function viewBooking(id) {
            const booking = bookings.find(b => b.id === id);
            if (!booking) return;
            
            document.getElementById('bookingDetails').innerHTML = `
                <div class="booking-detail"><label>Booking ID</label><span>#${booking.id}</span></div>
                <div class="booking-detail"><label>Reference No.</label><span>${booking.bookingRef}</span></div>
                <div class="booking-detail"><label>Customer Name</label><span>${booking.customer}</span></div>
                <div class="booking-detail"><label>Email</label><span>${booking.email}</span></div>
                <div class="booking-detail"><label>Phone</label><span>${booking.phone}</span></div>
                <div class="booking-detail"><label>Tour Name</label><span>${booking.tour}</span></div>
                <div class="booking-detail"><label>Destination</label><span>${booking.destination}</span></div>
                <div class="booking-detail"><label>Duration</label><span>${booking.duration}</span></div>
                <div class="booking-detail"><label>Travelers</label><span>${booking.travelers}</span></div>
                <div class="booking-detail"><label>Travel Date</label><span>${booking.date}</span></div>
                <div class="booking-detail"><label>Amount</label><span>₹${booking.amount}</span></div>
                <div class="booking-detail"><label>Payment Method</label><span>${booking.paymentMethod}</span></div>
                <div class="booking-detail"><label>Status</label><span class="status ${booking.status.toLowerCase()}">${booking.status}</span></div>
            `;
            document.getElementById('bookingModal').classList.add('active');
        }
        
        function closeModal() {
            document.getElementById('bookingModal').classList.remove('active');
        }
        
        document.getElementById('bookingModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</body>
</html>
