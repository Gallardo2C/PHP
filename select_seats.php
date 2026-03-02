<?php
// Start session
session_start();

// Define base path for images (same as index.php)
$image_path = "assets/";

// Get parameters from URL (passed from movie_details.php)
$movie_id = isset($_GET['movie_id']) ? (int)$_GET['movie_id'] : 1;
$movie_title = isset($_GET['title']) ? $_GET['title'] : 'US';
$showtime = isset($_GET['showtime']) ? $_GET['showtime'] : '6:00 PM';
$tickets = isset($_GET['tickets']) ? (int)$_GET['tickets'] : 2;

// Movie data array (same as movie_details.php)
$movies = [
    1 => ['title' => 'US', 'year' => 2025],
    2 => ['title' => 'The Shining', 'year' => 2025],
    3 => ['title' => 'Beauty and the Beast', 'year' => 2025],
    4 => ['title' => 'Step Brothers', 'year' => 2025],
    5 => ['title' => 'AFTER', 'year' => 2025]
];

// Get current date
$current_date = date('F j, Y');

// Navigation items
$nav_items = ['MOVIES', 'SHOWTIMES', 'COMING SOON', 'CONTACT', 'SIGN IN'];

// Price per ticket
$ticket_price = 15.00;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinemax - Seat Selection</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            width: 1920px;
            margin: 0 auto;
            background: #0a0c0f;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .header {
            width: 100%;
            position: relative;
        }

        /* Top bar with logo and text */
        .top-bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 80px;
            z-index: 10;
            background: linear-gradient(180deg, rgba(0,0,0,0.8) 0%, transparent 100%);
        }

        .logo {
            height: 50px;
            width: auto;
        }

        .logo img {
            height: 100%;
            width: auto;
            display: block;
        }

        .top-text {
            display: flex;
            gap: 40px;
            color: white;
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 1px;
        }

        .top-text span {
            cursor: pointer;
            transition: color 0.3s ease;
            position: relative;
        }

        .top-text span:hover {
            color: #e50914;
        }

        .top-text span:after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #e50914;
            transition: width 0.3s ease;
        }

        .top-text span:hover:after {
            width: 100%;
        }

        .header img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            display: block;
        }

        /* Main Content */
        .content {
            flex: 1;
            padding: 40px 80px 60px;
            background: linear-gradient(180deg, #0a0c0f 0%, #14181c 100%);
        }

        /* Back Navigation */
        .back-nav {
            margin-bottom: 30px;
        }

        .back-nav a {
            color: #999;
            text-decoration: none;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s ease;
        }

        .back-nav a:hover {
            color: #e50914;
        }

        .back-nav a:before {
            content: '←';
            font-size: 20px;
            margin-right: 5px;
        }

        /* Movie Info Bar */
        .movie-info-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(90deg, #1a1e24, #0f1217);
            border-radius: 12px;
            padding: 20px 30px;
            margin-bottom: 40px;
            border-left: 4px solid #e50914;
        }

        .movie-title-section {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .movie-title {
            font-size: 28px;
            font-weight: 600;
            color: white;
        }

        .movie-details {
            display: flex;
            gap: 30px;
            color: #999;
            font-size: 16px;
        }

        .movie-details span {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .movie-details i {
            color: #e50914;
            font-style: normal;
            font-weight: 600;
        }

        .price-info {
            background: #e50914;
            color: white;
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 20px;
        }

        /* Cinema Header with Logo */
        .cinema-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .cinema-header h1 {
            font-size: 48px;
            font-weight: 700;
            color: #e50914;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        /* Seat Legend */
        .seat-legend {
            display: flex;
            gap: 60px;
            margin-bottom: 30px;
            justify-content: center;
            padding: 20px;
            background: rgba(26, 30, 36, 0.5);
            border-radius: 50px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 18px;
            color: #fff;
        }

        .legend-box {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            position: relative;
        }

        .legend-box.your-seat {
            background: #e50914;
            box-shadow: 0 0 15px rgba(229, 9, 20, 0.5);
        }

        .legend-box.available {
            background: #2a3138;
            border: 2px solid #3a434b;
        }

        .legend-box.taken {
            background: #4a4a4a;
            opacity: 0.8;
            position: relative;
            overflow: hidden;
        }

        .legend-box.taken:after {
            content: '✕';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 20px;
            color: #ff6b6b;
            font-weight: bold;
        }

        /* Screen */
        .screen-container {
            margin: 40px 0 50px;
            text-align: center;
        }

        .screen {
            width: 70%;
            height: 8px;
            background: linear-gradient(90deg, transparent, #e50914, #ff6b6b, #e50914, transparent);
            margin: 0 auto;
            border-radius: 4px 4px 0 0;
            box-shadow: 0 0 20px rgba(229, 9, 20, 0.5);
        }

        .screen-text {
            color: #e50914;
            font-size: 24px;
            font-weight: 600;
            margin-top: 15px;
            letter-spacing: 4px;
        }

        /* Ticket Limit Message */
        .ticket-limit {
            text-align: center;
            margin: 20px 0;
            color: #ffaa00;
            font-size: 18px;
            font-weight: 500;
            padding: 10px;
            background: rgba(255, 170, 0, 0.1);
            border-radius: 50px;
            border: 1px solid #ffaa00;
        }

        /* Seating Layout */
        .seating-container {
            display: flex;
            justify-content: center;
            margin-bottom: 50px;
        }

        .seating-grid {
            display: inline-block;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid #2a3138;
        }

        .seat-row {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .row-label {
            width: 40px;
            font-size: 24px;
            font-weight: 700;
            color: #e50914;
            text-align: center;
        }

        .seats {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .seat {
            width: 45px;
            height: 45px;
            background: #2a3138;
            border: 2px solid #3a434b;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .seat:hover:not(.taken):not(.empty) {
            background: #e50914;
            border-color: #ff6b6b;
            transform: scale(1.05);
            box-shadow: 0 0 15px rgba(229, 9, 20, 0.5);
        }

        .seat.selected {
            background: #e50914;
            border-color: #ff6b6b;
            box-shadow: 0 0 15px rgba(229, 9, 20, 0.5);
        }

        .seat.taken {
            background: #4a4a4a;
            border-color: #666;
            cursor: not-allowed;
            position: relative;
            opacity: 0.8;
        }

        .seat.taken:after {
            content: '✕';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 20px;
            color: #ff6b6b;
            font-weight: bold;
        }

        .seat.empty {
            background: transparent;
            border: 2px dashed #3a434b;
            cursor: default;
        }

        .seat.empty:hover {
            background: transparent;
            transform: none;
            box-shadow: none;
        }

        /* Confirm Button */
        .confirm-section {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .confirm-btn {
            background: #e50914;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 20px 100px;
            font-size: 28px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 2px;
            box-shadow: 0 5px 20px rgba(229, 9, 20, 0.4);
        }

        .confirm-btn:hover {
            background: #ff0f1a;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(229, 9, 20, 0.6);
        }

        .confirm-btn:active {
            transform: translateY(0);
        }

        .confirm-btn:disabled {
            background: #4a4a4a;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
            opacity: 0.5;
        }

        /* Selected Seats Info */
        .selected-info {
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
            color: #999;
        }

        .selected-info span {
            color: #e50914;
            font-weight: 600;
            font-size: 22px;
        }

        /* Footer */
        .footer {
            width: 100%;
            margin-top: auto;
            position: relative;
        }

        .footer img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .copyright {
            background: #000;
            color: #666;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            border-top: 1px solid #222;
        }
    </style>
</head>
<body>
    <!-- Header with Logo and Top Text -->
    <div class="header">
        <!-- Top bar with logo and text -->
        <div class="top-bar">
            <div class="logo">
                <img src="<?php echo $image_path; ?>logo.png" alt="Cinemax Logo" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'150\' height=\'50\' viewBox=\'0 0 150 50\'%3E%3Crect width=\'150\' height=\'50\' fill=\'%23e50914\'/%3E%3Ctext x=\'20\' y=\'35\' font-family=\'Arial\' font-size=\'24\' fill=\'white\' font-weight=\'bold\'%3ECINEMAX%3C/text%3E%3C/svg%3E'">
            </div>
            <div class="top-text">
                <?php foreach ($nav_items as $item): ?>
                <span><?php echo $item; ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Header Image -->
        <img src="<?php echo $image_path; ?>Chair Header.png" alt="Cinemax Header" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'1920\' height=\'300\' viewBox=\'0 0 1920 300\'%3E%3Crect width=\'1920\' height=\'300\' fill=\'%23222\'/%3E%3Ctext x=\'800\' y=\'160\' font-family=\'Arial\' font-size=\'40\' fill=\'%23555\'%3ECinema Header%3C/text%3E%3C/svg%3E'">
    </div>

    <!-- Main Content -->
    <div class="content">
        <!-- Back Navigation -->
        <div class="back-nav">
            <a href="movie_details.php?id=<?php echo $movie_id; ?>">← Back to Movie Details</a>
        </div>

        <!-- Movie Info Bar -->
        <div class="movie-info-bar">
            <div class="movie-title-section">
                <div class="movie-title"><?php echo strtoupper($movie_title); ?> (2025)</div>
                <div class="movie-details">
                    <span><i>📅</i> <?php echo $current_date; ?></span>
                    <span><i>⏰</i> <?php echo $showtime; ?></span>
                    <span><i>📍</i> Screen 1</span>
                    <span><i>🎟️</i> <?php echo $tickets; ?> ticket(s)</span>
                </div>
            </div>
            <div class="price-info">$<?php echo number_format($ticket_price, 2); ?> per ticket</div>
        </div>

        <!-- Cinema Header -->
        <div class="cinema-header">
            <h1>CINEMAX</h1>
        </div>

        <!-- Seat Legend -->
        <div class="seat-legend">
            <div class="legend-item">
                <div class="legend-box your-seat"></div>
                <span>Your Seat</span>
            </div>
            <div class="legend-item">
                <div class="legend-box available"></div>
                <span>Available</span>
            </div>
            <div class="legend-item">
                <div class="legend-box taken"></div>
                <span>Taken</span>
            </div>
        </div>

        <!-- Screen -->
        <div class="screen-container">
            <div class="screen"></div>
            <div class="screen-text">SCREEN</div>
        </div>

        <!-- Ticket Limit Message -->
        <div class="ticket-limit">
            ⚠️ Please select exactly <strong><?php echo $tickets; ?> seat(s)</strong> (<?php echo $tickets; ?> ticket(s) booked)
        </div>

        <!-- Seating Layout -->
        <div class="seating-container">
            <div class="seating-grid">
                <!-- Row 10 -->
                <div class="seat-row">
                    <div class="row-label">10</div>
                    <div class="seats">
                        <div class="seat available" onclick="toggleSeat(this)" data-row="10" data-seat="11">11</div>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="10" data-seat="12">12</div>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="10" data-seat="13">13</div>
                        <div class="seat taken" onclick="return false;" data-row="10" data-seat="14">14</div>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="10" data-seat="15">15</div>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="10" data-seat="16">16</div>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="10" data-seat="17">17</div>
                    </div>
                </div>

                <!-- Row B -->
                <div class="seat-row">
                    <div class="row-label">B</div>
                    <div class="seats">
                        <?php for($i = 2; $i <= 17; $i++): ?>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="B" data-seat="<?php echo $i; ?>"><?php echo $i; ?></div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Row C -->
                <div class="seat-row">
                    <div class="row-label">C</div>
                    <div class="seats">
                        <?php for($i = 1; $i <= 17; $i++): ?>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="C" data-seat="<?php echo $i; ?>"><?php echo $i; ?></div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Row D -->
                <div class="seat-row">
                    <div class="row-label">D</div>
                    <div class="seats">
                        <?php for($i = 2; $i <= 17; $i++): ?>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="D" data-seat="<?php echo $i; ?>"><?php echo $i; ?></div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Row E -->
                <div class="seat-row">
                    <div class="row-label">E</div>
                    <div class="seats">
                        <?php for($i = 2; $i <= 17; $i++): ?>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="E" data-seat="<?php echo $i; ?>"><?php echo $i; ?></div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Row F -->
                <div class="seat-row">
                    <div class="row-label">F</div>
                    <div class="seats">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                        <div class="seat empty" onclick="return false;"></div>
                        <?php endfor; ?>
                        <?php for($i = 6; $i <= 12; $i++): ?>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="F" data-seat="<?php echo $i; ?>"><?php echo $i; ?></div>
                        <?php endfor; ?>
                        <?php for($i = 13; $i <= 17; $i++): ?>
                        <div class="seat empty" onclick="return false;"></div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Row G -->
                <div class="seat-row">
                    <div class="row-label">G</div>
                    <div class="seats">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                        <div class="seat empty" onclick="return false;"></div>
                        <?php endfor; ?>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="G" data-seat="6">6</div>
                        <div class="seat empty" onclick="return false;"></div>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="G" data-seat="8">8</div>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="G" data-seat="9">9</div>
                        <div class="seat empty" onclick="return false;"></div>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="G" data-seat="11">11</div>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="G" data-seat="12">12</div>
                        <?php for($i = 13; $i <= 17; $i++): ?>
                        <div class="seat empty" onclick="return false;"></div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Row H -->
                <div class="seat-row">
                    <div class="row-label">H</div>
                    <div class="seats">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                        <div class="seat empty" onclick="return false;"></div>
                        <?php endfor; ?>
                        <?php for($i = 6; $i <= 12; $i++): ?>
                        <div class="seat available" onclick="toggleSeat(this)" data-row="H" data-seat="<?php echo $i; ?>"><?php echo $i; ?></div>
                        <?php endfor; ?>
                        <?php for($i = 13; $i <= 17; $i++): ?>
                        <div class="seat empty" onclick="return false;"></div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Confirm Button -->
        <div class="confirm-section">
            <button class="confirm-btn" id="confirmBtn" onclick="confirmSeats()" disabled>Confirm Seats</button>
        </div>

        <!-- Selected Seats Info -->
        <div class="selected-info" id="selectedInfo">
            Selected Seats: <span id="selectedCount">0</span> / <?php echo $tickets; ?>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <img src="<?php echo $image_path; ?>Footer.png" alt="Cinemax Footer" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'1920\' height=\'200\' viewBox=\'0 0 1920 200\'%3E%3Crect width=\'1920\' height=\'200\' fill=\'%23111\'/%3E%3Ctext x=\'800\' y=\'120\' fill=\'%23666\' font-size=\'30\'%3EFooter%3C/text%3E%3C/svg%3E'">
    </div>

    <!-- Copyright -->
    <div class="copyright">
        Cinemax 20255 All rights reserved
    </div>

    <script>
        // Get required tickets from PHP
        const requiredTickets = <?php echo $tickets; ?>;
        const ticketPrice = <?php echo $ticket_price; ?>;
        
        // Function to toggle seat selection
        function toggleSeat(seat) {
            // Don't toggle if seat is taken or empty
            if (seat.classList.contains('taken') || seat.classList.contains('empty')) {
                return;
            }

            // Get current selected count
            const selectedSeats = document.querySelectorAll('.seat.selected');

            // If trying to select more than required tickets, prevent it
            if (!seat.classList.contains('selected') && selectedSeats.length >= requiredTickets) {
                alert(`You can only select ${requiredTickets} seat(s) for your booking.`);
                return;
            }

            // Toggle selected class
            seat.classList.toggle('selected');

            // Update selected count and confirm button
            updateSelectedCount();
            updateConfirmButton();
        }

        // Function to update selected seats count
        function updateSelectedCount() {
            const selectedSeats = document.querySelectorAll('.seat.selected');
            const countSpan = document.getElementById('selectedCount');
            countSpan.textContent = selectedSeats.length;

            // Change color if correct number selected
            if (selectedSeats.length === requiredTickets) {
                countSpan.style.color = '#4CAF50';
            } else {
                countSpan.style.color = '#e50914';
            }
        }

        // Function to update confirm button state
        function updateConfirmButton() {
            const selectedSeats = document.querySelectorAll('.seat.selected');
            const confirmBtn = document.getElementById('confirmBtn');
            
            // Enable button only when exactly the required number of seats are selected
            confirmBtn.disabled = selectedSeats.length !== requiredTickets;
        }

        // Function to confirm seat selection
        function confirmSeats() {
            const selectedSeats = document.querySelectorAll('.seat.selected');

            if (selectedSeats.length === 0) {
                alert('Please select at least one seat!');
                return;
            }

            if (selectedSeats.length !== requiredTickets) {
                alert(`Please select exactly ${requiredTickets} seat(s). You have selected ${selectedSeats.length}.`);
                return;
            }

            // Get seat numbers
            const seatNumbers = [];
            selectedSeats.forEach(seat => {
                const row = seat.closest('.seat-row').querySelector('.row-label').textContent;
                const seatNum = seat.textContent;
                seatNumbers.push(`${row}${seatNum}`);
            });

            // Calculate total
            const totalAmount = selectedSeats.length * ticketPrice;

            alert(`✅ Seats confirmed!\n\nSeats: ${seatNumbers.join(', ')}\nTickets: ${selectedSeats.length}\nTotal: $${totalAmount.toFixed(2)}\n\nThank you for choosing Cinemax!`);

            // Here you would typically redirect to a payment page or confirmation page
            // window.location.href = "payment.php?movie_id=<?php echo $movie_id; ?>&seats=" + seatNumbers.join(',') + "&tickets=<?php echo $tickets; ?>&total=" + totalAmount;
        }

        // Initialize on load
        window.onload = function() {
            updateSelectedCount();
            updateConfirmButton();
        }
    </script>
</body>
</html>