<?php
// ==========================================
// MOCK DATA (PHP Arrays)
// ==========================================

$metrics = [
    'earnings' => ['label' => 'Total Earnings', 'value' => '€14,850', 'change' => '+12.5%', 'trend' => 'up', 'icon' => '💰'],
    'active'   => ['label' => 'Active Rentals', 'value' => '32', 'change' => '+4.3%', 'trend' => 'up', 'icon' => '🚗'],
    'avail'    => ['label' => 'Available Fleet', 'value' => '18', 'change' => '-2.1%', 'trend' => 'down', 'icon' => '⚡'],
    'pending'  => ['label' => 'Pending Reviews', 'value' => '5', 'change' => '0%', 'trend' => 'neutral', 'icon' => '⭐']
];

$cars = [
    [
        'id' => 1,
        'model' => 'Porsche 911 Carrera S',
        'type' => 'Sport',
        'price' => 250,
        'fuel' => 'Petrol',
        'transmission' => 'Automatic',
        'image' => 'https://images.unsplash.com/photo-1614162692292-7ac56d7f7f1e?auto=format&fit=crop&w=600&q=80'
    ],
    [
        'id' => 2,
        'model' => 'Audi RS e-tron GT',
        'type' => 'Electric',
        'price' => 280,
        'fuel' => 'Electric',
        'transmission' => 'Automatic',
        'image' => 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=600&q=80'
    ],
    [
        'id' => 3,
        'model' => 'Range Rover Sport',
        'type' => 'SUV',
        'price' => 190,
        'fuel' => 'Diesel',
        'transmission' => 'Automatic',
        'image' => 'https://images.unsplash.com/photo-1606016159991-dfe4f2746ad5?auto=format&fit=crop&w=600&q=80'
    ],
    [
        'id' => 4,
        'model' => 'BMW M4 Competition',
        'type' => 'Coupe',
        'price' => 220,
        'fuel' => 'Petrol',
        'transmission' => 'Automatic',
        'image' => 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?auto=format&fit=crop&w=600&q=80'
    ]
];

$bookings = [
    ['id' => 'BK-9482', 'customer' => 'Alexandre Dubois', 'car' => 'Porsche 911', 'date' => '08 Jun - 12 Jun', 'total' => '€1,000', 'status' => 'Active'],
    ['id' => 'BK-8311', 'customer' => 'Sarah Alami', 'car' => 'Audi RS e-tron', 'date' => '10 Jun - 15 Jun', 'total' => '€1,400', 'status' => 'Pending'],
    ['id' => 'BK-7649', 'customer' => 'Lucas Martin', 'car' => 'Range Rover', 'date' => '01 Jun - 05 Jun', 'total' => '€760', 'status' => 'Completed'],
    ['id' => 'BK-6210', 'customer' => 'Elena Rostova', 'car' => 'BMW M4', 'date' => '28 May - 30 May', 'total' => '€440', 'status' => 'Completed']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Car Rental Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================
           1. DESIGN SYSTEM & RESET
           ========================================== */
        :root {
            --bg-main: #0b0c10;
            --bg-sidebar: #12131c;
            --bg-card: #1c1d26;
            --bg-input: #252733;
            
            --text-primary: #f5f5f7;
            --text-muted: #8a8d98;
            
            --accent: #d4af37; /* Premium Gold Accent */
            --accent-glow: rgba(212, 175, 55, 0.15);
            
            --status-active: #22c55e;
            --status-active-bg: rgba(34, 197, 94, 0.12);
            --status-pending: #eab308;
            --status-pending-bg: rgba(234, 179, 8, 0.12);
            --status-completed: #3b82f6;
            --status-completed-bg: rgba(59, 130, 246, 0.12);

            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --transition: all 0.30s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-main);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--bg-input);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }

        /* ==========================================
           2. SIDEBAR NAVIGATION
           ========================================== */
        aside {
            width: 260px;
            background-color: var(--bg-sidebar);
            border-right: 1px solid rgba(255, 255, 255, 0.03);
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem;
            position: fixed;
            height: 100vh;
            z-index: 10;
        }

        .brand {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .brand span {
            color: var(--accent);
        }

        .nav-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .nav-item a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.85rem 1rem;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            border-radius: var(--radius-md);
            transition: var(--transition);
        }

        .nav-item.active a, .nav-item a:hover {
            color: var(--text-primary);
            background-color: rgba(255, 255, 255, 0.03);
        }

        .nav-item.active a {
            border-left: 3px solid var(--accent);
            border-radius: 0 var(--radius-md) var(--radius-md) 0;
            background: linear-gradient(90deg, var(--accent-glow) 0%, transparent 100%);
        }

        /* ==========================================
           3. MAIN LAYOUT & TOP BAR
           ========================================== */
        main {
            margin-left: 260px;
            flex: 1;
            padding: 2rem 3rem;
            max-width: 1400px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
        }

        .search-wrapper {
            position: relative;
            width: 320px;
        }

        .search-wrapper input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.8rem;
            background-color: var(--bg-card);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: var(--radius-md);
            color: var(--text-primary);
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .search-wrapper input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .search-wrapper ::placeholder {
            color: var(--text-muted);
        }

        .search-wrapper svg {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            fill: var(--text-muted);
            width: 16px;
            height: 16px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .notification-btn {
            background: var(--bg-card);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 0.75rem;
            border-radius: var(--radius-md);
            cursor: pointer;
            position: relative;
        }

        .notification-btn::after {
            content: '';
            position: absolute;
            top: 8px;
            right: 8px;
            width: 6px;
            height: 6px;
            background: var(--accent);
            border-radius: 50%;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: var(--radius-lg);
            transition: var(--transition);
        }

        .user-profile:hover {
            background-color: rgba(255, 255, 255, 0.03);
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent);
        }

        .user-info p {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .user-info span {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* ==========================================
           4. METRICS SECTION
           ========================================== */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .metric-card {
            background: var(--bg-card);
            border: 1px solid rgba(255, 255, 255, 0.03);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
        }

        .metric-card:hover {
            transform: translateY(-4px);
            border-color: rgba(214, 175, 55, 0.3);
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.6);
        }

        .metric-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .metric-value {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .metric-trend {
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .metric-trend.up { color: var(--status-active); }
        .metric-trend.down { color: #ef4444; }
        .metric-trend.neutral { color: var(--text-muted); }

        .metric-icon {
            font-size: 1.5rem;
            background: rgba(255, 255, 255, 0.03);
            padding: 0.6rem;
            border-radius: var(--radius-md);
        }

        /* ==========================================
           5. CARS FLEET GRID
           ========================================== */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-header h2 {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .cars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .car-card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.03);
            transition: var(--transition);
        }

        .car-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px -10px rgba(0,0,0,0.7);
        }

        .car-image-wrapper {
            position: relative;
            height: 180px;
            overflow: hidden;
        }

        .car-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .car-card:hover .car-image-wrapper img {
            transform: scale(1.06);
        }

        .car-tag {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: rgba(11, 12, 16, 0.7);
            backdrop-filter: blur(8px);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .car-content {
            padding: 1.25rem;
        }

        .car-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .car-specs {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .spec-item {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .car-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.04);
        }

        .car-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .car-price span {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 400;
        }

        .btn-book {
            background-color: transparent;
            border: 1px solid var(--accent);
            color: var(--accent);
            padding: 0.6rem 1.2rem;
            border-radius: var(--radius-md);
            font-weight: 500;
            font-size: 0.85rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-book:hover {
            background-color: var(--accent);
            color: var(--bg-main);
            box-shadow: 0 0 15px var(--accent-glow);
        }

        /* ==========================================
           6. MODERN RECENT BOOKINGS TABLE
           ========================================== */
        .table-wrapper {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            border: 1px solid rgba(255, 255, 255, 0.03);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }

        th {
            background-color: rgba(255, 255, 255, 0.01);
            padding: 1.25rem 1.5rem;
            color: var(--text-muted);
            font-weight: 500;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        }

        td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.02);
            color: var(--text-primary);
        }

        tr:last-child td {
            border-bottom: none;
        }

        .customer-cell {
            font-weight: 500;
        }

        .badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            transition: var(--transition);
        }

        .badge.active { background-color: var(--status-active-bg); color: var(--status-active); }
        .badge.pending { background-color: var(--status-pending-bg); color: var(--status-pending); }
        .badge.completed { background-color: var(--status-completed-bg); color: var(--status-completed); }

        .badge:hover {
            transform: scale(1.05);
            filter: brightness(1.2);
        }

        /* ==========================================
           7. ANIMATED MODAL DIALOG
           ========================================== */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(11, 12, 16, 0.8);
            backdrop-filter: blur(6px);
            z-index: 100;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.4s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-container {
            background: var(--bg-card);
            border: 1px solid rgba(255, 255, 255, 0.05);
            width: 450px;
            padding: 2.5rem;
            border-radius: var(--radius-lg);
            transform: translateY(30px);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .modal-overlay.active .modal-container {
            transform: translateY(0);
        }

        .modal-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            display: inline-block;
            animation: pulse 2s infinite;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .modal-body {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 2rem;
        }

        .btn-close {
            background: var(--accent);
            color: var(--bg-main);
            border: none;
            width: 100%;
            padding: 0.85rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-close:hover {
            box-shadow: 0 0 20px rgba(214, 175, 55, 0.4);
            transform: translateY(-2px);
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>

    <aside>
        <div class="brand">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="var(--accent)" xmlns="http://www.w3.org/2000/svg"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5H6.5c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 6h11l1.4 4H5.1l1.4-4zM5 13h14v3H5v-3zm2 2.5c.83 0 1.5-.67 1.5-1.5S7.83 12.5 7 12.5 5.5 13.17 5.5 14s.67 1.5 1.5 1.5zm10 0c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5-1.5.67-1.5 1.5.67 1.5 1.5 1.5z"/></svg>
            Veloce<span>.</span>
        </div>
        <ul class="nav-list">
            <li class="nav-item active"><a href="#">📊 Dashboard</a></li>
            <li class="nav-item"><a href="#">🏎️ Cars Fleet</a></li>
            <li class="nav-item"><a href="#">📅 Rentals</a></li>
            <li class="nav-item"><a href="#">👥 Customers</a></li>
            <li class="nav-item"><a href="#">📈 Analytics</a></li>
            <li class="nav-item"><a href="#">⚙️ Settings</a></li>
        </ul>
    </aside>

    <main>
        <header>
            <div class="search-wrapper">
                <svg viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                <input type="text" id="dashboardSearch" placeholder="Search fleet or bookings...">
            </div>
            <div class="header-actions">
                <button class="notification-btn" aria-label="Notifications">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="var(--text-muted)"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/></svg>
                </button>
                <div class="user-profile">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80" alt="User Avatar">
                    <div class="user-info">
                        <p>Elena G.</p>
                        <span>Fleet Manager</span>
                    </div>
                </div>
            </div>
        </header>

        <section class="metrics-grid">
            <?php foreach($metrics as $key => $data): ?>
                <div class="metric-card">
                    <div>
                        <p class="metric-label"><?= $data['label'] ?></p>
                        <p class="metric-value"><?= $data['value'] ?></p>
                        <span class="metric-trend <?= $data['trend'] ?>">
                            <?= $data['change'] !== '0%' ? ($data['trend'] === 'up' ? '↑' : '↓') : '' ?> <?= $data['change'] ?>
                        </span>
                    </div>
                    <div class="metric-icon"><?= $data['icon'] ?></div>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="section-header">
            <h2>Available Fleet</h2>
        </section>
        <section class="cars-grid" id="carsFleetGrid">
            <?php foreach($cars as $car): ?>
                <div class="car-card" data-search-target="<?= strtolower($car['model'] . ' ' . $car['type']) ?>">
                    <div class="car-image-wrapper">
                        <img src="<?= $car['image'] ?>" alt="<?= $car['model'] ?>">
                        <span class="car-tag"><?= $car['type'] ?></span>
                    </div>
                    <div class="car-content">
                        <h3 class="car-title"><?= $car['model'] ?></h3>
                        <div class="car-specs">
                            <div class="spec-item">⛽ <?= $car['fuel'] ?></div>
                            <div class="spec-item">⚙️ <?= $car['transmission'] ?></div>
                        </div>
                        <div class="car-footer">
                            <p class="car-price">€<?= $car['price'] ?><span>/day</span></p>
                            <button class="btn-book" onclick="openBookingModal('<?= addslashes($car['model']) ?>')">Book Now</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="section-header">
            <h2>Recent Bookings</h2>
        </section>
        <section class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer</th>
                        <th>Car</th>
                        <th>Rental Period</th>
                        <th>Total Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="bookingsTableBody">
                    <?php foreach($bookings as $booking): ?>
                        <tr data-search-target="<?= strtolower($booking['customer'] . ' ' . $booking['car'] . ' ' . $booking['id']) ?>">
                            <td style="font-family: monospace; color: var(--text-muted);"><?= $booking['id'] ?></td>
                            <td class="customer-cell"><?= $booking['customer'] ?></td>
                            <td><?= $booking['car'] ?></td>
                            <td><?= $booking['date'] ?></td>
                            <td style="font-weight: 600; color: var(--accent);"><?= $booking['total'] ?></td>
                            <td>
                                <span class="badge <?= strtolower($booking['status']) ?>" onclick="toggleBadgeStatus(this)">
                                    <?= $booking['status'] ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>

    <div class="modal-overlay" id="bookingModal">
        <div class="modal-container">
            <span class="modal-icon">✨</span>
            <h3 class="modal-title" id="modalTitle">Reservation Placed</h3>
            <p class="modal-body" id="modalBody">Your instant booking request has been successfully processed.</p>
            <button class="btn-close" onclick="closeModal()">Acknowledge</button>
        </div>
    </div>

    <script>
        // --- REAL-TIME UNIFIED SEARCH FILTER ---
        document.getElementById('dashboardSearch').addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase().trim();
            
            // Filter Fleet Cards
            document.querySelectorAll('#carsFleetGrid .car-card').forEach(card => {
                const targetText = card.getAttribute('data-search-target');
                card.style.display = targetText.includes(query) ? 'block' : 'none';
            });

            // Filter Table Rows
            document.querySelectorAll('#bookingsTableBody tr').forEach(row => {
                const targetText = row.getAttribute('data-search-target');
                row.style.display = targetText.includes(query) ? '' : 'none';
            });
        });

        // --- INTERACTIVE MODAL ACTIONS ---
        function openBookingModal(carModel) {
            const modal = document.getElementById('bookingModal');
            document.getElementById('modalTitle').innerText = 'Reservation Successful';
            document.getElementById('modalBody').innerText = `Excellent choice! The ${carModel} has been provisioned and added to your temporary queue.`;
            modal.classList.add('active');
        }

        function closeModal() {
            document.getElementById('bookingModal').classList.remove('active');
        }

        // Close Modal when clicking outside the container box
        document.getElementById('bookingModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        // --- CYCLIC STATUS BADGE TOGGLE ---
        function toggleBadgeStatus(badgeElement) {
            const states = ['active', 'pending', 'completed'];
            let currentStatus = '';
            
            // Detect current state class structure
            states.forEach(state => {
                if(badgeElement.classList.contains(state)) currentStatus = state;
            });

            // Cycle through statuses array index sequential progression
            const nextIndex = (states.indexOf(currentStatus) + 1) % states.length;
            const nextStatus = states[nextIndex];

            // Update DOM configuration safely
            badgeElement.className = `badge ${nextStatus}`;
            badgeElement.innerText = nextStatus.charAt(0).toUpperCase() + nextStatus.slice(1);
        }
    </script>
</body>
</html>
