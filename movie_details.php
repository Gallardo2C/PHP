<?php
// Start session
session_start();

// Define base path for images (same as index.php)
$image_path = "assets/";

// Get movie ID from URL
$movie_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Movie data array (same as index.php)
$movies = [
    1 => [
        'title' => 'US',
        'director' => 'JORDAN PEELE',
        'description' => 'WRITER/DIRECTOR OF GET OUT',
        'rating' => '7.1',
        'duration' => '2h 16m',
        'year' => 2025,
        'image' => 'cover1.jpg'
    ],
    2 => [
        'title' => 'The Shining',
        'director' => 'STANLEY KUBRICK',
        'description' => 'A FAMILY HEADS TO AN ISOLATED HOTEL FOR THE WINTER WHERE AN EVIL SUPERNATURAL PRESENCE INFLUENCES THE FATHER INTO VIOLENCE.',
        'rating' => '8.4',
        'duration' => '2h 26m',
        'year' => 2025,
        'image' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=400&h=600&fit=crop'
    ],
    3 => [
        'title' => 'Beauty and the Beast',
        'director' => 'BILL CONDON',
        'description' => 'A PRINCE CURSED TO SPEND HIS DAYS AS A BEAST AND BELLE, A YOUNG WOMAN WHO TAKES HIS PLACE AS HIS CAPTIVE.',
        'rating' => '7.7',
        'duration' => '2h 9m',
        'year' => 2025,
        'image' => 'https://images.unsplash.com/photo-1489599809516-9827b6d1cf13?w=400&h=600&fit=crop'
    ],
    4 => [
        'title' => 'Step Brothers',
        'director' => 'ADAM MCKAY',
        'description' => 'TWO LAZY, OBSESSIVE COMPETITORS BECOME STEPBROTHERS AND CONTINUE THEIR RIVALRY.',
        'rating' => '6.9',
        'duration' => '1h 38m',
        'year' => 2025,
        'image' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?w=400&h=600&fit=crop'
    ],
    5 => [
        'title' => 'AFTER',
        'director' => 'JENNY GAGE',
        'description' => 'A YOUNG WOMEN FALLS FOR A MYSTERIOUS MAN WITH A DARK SECRET.',
        'rating' => '7.0',
        'duration' => '1h 45m',
        'year' => 2025,
        'image' => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?w=400&h=600&fit=crop'
    ]
];

// Get current movie data
$current_movie = isset($movies[$movie_id]) ? $movies[$movie_id] : $movies[1];

// Showtimes available
$showtimes = ['1:00 PM', '3:30 PM', '6:00 PM', '9:00 PM'];

// Ticket quantities
$ticket_options = [1, 2, 3, 4, 5, 6, 7, 8];

// Navigation items
$nav_items = ['MOVIES', 'SHOWTIMES', 'COMING SOON', 'CONTACT', 'SIGN IN'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinemax - <?php echo $current_movie['title']; ?> Details</title>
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
            height: 400px;
            object-fit: cover;
            display: block;
        }

        /* Back Navigation */
        .back-nav {
            padding: 20px 80px 0;
            margin-bottom: 20px;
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

        /* Main Content */
        .content {
            flex: 1;
            padding: 40px 80px 60px;
            background: linear-gradient(180deg, #0a0c0f 0%, #14181c 100%);
        }

        /* Movie Details Layout */
        .movie-details-container {
            display: flex;
            gap: 60px;
            margin-bottom: 60px;
        }

        /* Movie Poster */
        .movie-poster {
            flex: 0 0 400px;
        }

        .movie-poster img {
            width: 100%;
            height: 600px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid #2a3138;
        }

        /* Movie Info */
        .movie-info {
            flex: 1;
            padding-top: 20px;
        }

        .movie-title {
            font-size: 64px;
            font-weight: 700;
            color: white;
            margin-bottom: 10px;
            line-height: 1.1;
        }

        .movie-year {
            font-size: 24px;
            color: #999;
            margin-bottom: 30px;
        }

        .director-section {
            margin-bottom: 40px;
        }

        .director-name {
            font-size: 42px;
            font-weight: 700;
            color: #e50914;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .director-label {
            font-size: 18px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .movie-description {
            font-size: 24px;
            color: #ccc;
            margin-bottom: 40px;
            line-height: 1.5;
            max-width: 800px;
            font-style: italic;
            border-left: 4px solid #e50914;
            padding-left: 30px;
        }

        /* Movie Meta */
        .movie-meta {
            display: flex;
            gap: 40px;
            margin-bottom: 40px;
        }

        .meta-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .meta-label {
            font-size: 16px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .meta-value {
            font-size: 28px;
            font-weight: 600;
            color: white;
        }

        .meta-value.rating {
            color: #ffd700;
        }

        /* Booking Section */
        .booking-section {
            background: linear-gradient(145deg, #1e2429, #14181c);
            border-radius: 24px;
            padding: 50px;
            border: 1px solid #2a3138;
            position: relative;
            overflow: hidden;
        }

        .booking-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #e50914, #ff4d4d);
        }

        .booking-title {
            font-size: 36px;
            font-weight: 700;
            color: white;
            margin-bottom: 40px;
            text-align: center;
        }

        .booking-options {
            display: flex;
            gap: 40px;
            justify-content: center;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .option-group {
            flex: 1;
            min-width: 250px;
        }

        .option-label {
            font-size: 18px;
            color: #999;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .showtime-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .showtime-btn {
            background: #2a3138;
            border: 2px solid #3a434b;
            color: white;
            padding: 15px 30px;
            font-size: 20px;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 120px;
        }

        .showtime-btn:hover {
            background: #e50914;
            border-color: #e50914;
            transform: translateY(-2px);
        }

        .showtime-btn.selected {
            background: #e50914;
            border-color: #e50914;
            box-shadow: 0 5px 15px rgba(229, 9, 20, 0.4);
        }

        .ticket-select {
            width: 100%;
            padding: 15px 25px;
            font-size: 20px;
            background: #2a3138;
            border: 2px solid #3a434b;
            color: white;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white'%3e%3cpath d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 20px center;
            background-size: 24px;
        }

        .ticket-select:hover {
            border-color: #e50914;
        }

        .ticket-select:focus {
            outline: none;
            border-color: #e50914;
        }

        .book-btn {
            background: #e50914;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 15px 50px;
            font-size: 24px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 2px;
            min-width: 250px;
            box-shadow: 0 5px 20px rgba(229, 9, 20, 0.4);
        }

        .book-btn:hover {
            background: #ff0f1a;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(229, 9, 20, 0.6);
        }

        .book-btn:active {
            transform: translateY(0);
        }

        .book-btn:disabled {
            background: #4a4a4a;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Stats Cards (Tickets Sold & Earnings) */
        .stats-container {
            display: flex;
            gap: 30px;
            margin-top: 40px;
            justify-content: center;
        }

        .stat-card {
            background: linear-gradient(145deg, #1e2429, #14181c);
            border-radius: 16px;
            padding: 30px 50px;
            text-align: center;
            border: 1px solid #2a3138;
            flex: 1;
            max-width: 300px;
        }

        .stat-label {
            font-size: 18px;
            color: #999;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-value {
            font-size: 42px;
            font-weight: 700;
            color: #e50914;
        }

        .stat-value.earnings {
            color: #4CAF50;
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

        /* Divider */
        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #e50914, transparent);
            margin: 40px 0;
            opacity: 0.3;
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
        <img src="<?php echo $image_path; ?>Chair Header.png" alt="Cinemax Header" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'1920\' height=\'400\' viewBox=\'0 0 1920 400\'%3E%3Crect width=\'1920\' height=\'400\' fill=\'%23222\'/%3E%3Ctext x=\'800\' y=\'200\' font-family=\'Arial\' font-size=\'40\' fill=\'%23555\'%3EMovie Details%3C/text%3E%3C/svg%3E'">
    </div>

    <!-- Back Navigation -->
    <div class="back-nav">
        <a href="index.php">← Back to Movies</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <!-- Movie Details Container -->
        <div class="movie-details-container">
            <!-- Movie Poster -->
            <div class="movie-poster">
                <img src="<?php echo $current_movie['image']; ?>" alt="<?php echo $current_movie['title']; ?>">
            </div>

            <!-- Movie Info -->
            <div class="movie-info">
                <h1 class="movie-title"><?php echo strtoupper($current_movie['title']); ?></h1>
                <div class="movie-year">(<?php echo $current_movie['year']; ?>)</div>

                <!-- Director Section (highlighted like in design) -->
                <div class="director-section">
                    <div class="director-name"><?php echo $current_movie['director']; ?></div>
                    <div class="director-label">WRITER/DIRECTOR</div>
                </div>

                <!-- Movie Description (using the design text) -->
                <div class="movie-description">
                    "<?php echo $current_movie['description']; ?>"
                </div>

                <!-- Movie Meta Information -->
                <div class="movie-meta">
                    <div class="meta-item">
                        <span class="meta-label">RATING</span>
                        <span class="meta-value rating">★★★★★ <?php echo $current_movie['rating']; ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">DURATION</span>
                        <span class="meta-value"><?php echo $current_movie['duration']; ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Title (from design) -->
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="font-size: 48px; color: #e50914; font-weight: 700;">CINEMAX</h2>
            <h3 style="font-size: 32px; color: white; margin-top: 10px;">Dashboard</h3>
        </div>

        <!-- Stats Cards (Tickets Sold & Earnings) -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-label">Tickets Sold</div>
                <div class="stat-value">1,247</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Earnings</div>
                <div class="stat-value earnings">$18,705</div>
            </div>
        </div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Booking Section -->
        <div class="booking-section">
            <div class="booking-title">Book Tickets</div>
            
            <form id="bookingForm" action="select_seats.php" method="GET">
                <input type="hidden" name="movie_id" value="<?php echo $movie_id; ?>">
                <input type="hidden" name="title" value="<?php echo $current_movie['title']; ?>">
                
                <div class="booking-options">
                    <!-- Showtime Selection -->
                    <div class="option-group">
                        <div class="option-label">Select Showtime</div>
                        <div class="showtime-buttons">
                            <?php foreach ($showtimes as $time): ?>
                            <button type="button" class="showtime-btn" onclick="selectShowtime(this, '<?php echo $time; ?>')"><?php echo $time; ?></button>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" name="showtime" id="selectedShowtime" value="">
                    </div>

                    <!-- Number of Tickets Selection -->
                    <div class="option-group">
                        <div class="option-label">Select Number of Tickets</div>
                        <select name="tickets" id="ticketCount" class="ticket-select" onchange="updateBookButton()">
                            <?php foreach ($ticket_options as $num): ?>
                            <option value="<?php echo $num; ?>"><?php echo $num; ?> <?php echo $num > 1 ? 'Tickets' : 'Ticket'; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Book Button -->
                    <div class="option-group">
                        <button type="submit" class="book-btn" id="bookBtn" disabled>Book Tickets</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Note: Clicking Book Tickets will go to select_seats.php with the selected options -->
        <p style="text-align: center; color: #666; margin-top: 20px; font-size: 14px;">
            Select a showtime and number of tickets to proceed
        </p>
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
        let selectedShowtime = '';

        function selectShowtime(button, time) {
            // Remove selected class from all showtime buttons
            document.querySelectorAll('.showtime-btn').forEach(btn => {
                btn.classList.remove('selected');
            });
            
            // Add selected class to clicked button
            button.classList.add('selected');
            
            // Set hidden input value
            selectedShowtime = time;
            document.getElementById('selectedShowtime').value = time;
            
            // Update book button state
            updateBookButton();
        }

        function updateBookButton() {
            const bookBtn = document.getElementById('bookBtn');
            const tickets = document.getElementById('ticketCount').value;
            
            // Enable button only if showtime is selected
            if (selectedShowtime && tickets) {
                bookBtn.disabled = false;
            } else {
                bookBtn.disabled = true;
            }
        }

        // Form validation before submit
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            if (!selectedShowtime) {
                e.preventDefault();
                alert('Please select a showtime!');
                return;
            }
            
            const tickets = document.getElementById('ticketCount').value;
            if (!tickets) {
                e.preventDefault();
                alert('Please select number of tickets!');
                return;
            }
            
            // Form will submit to select_seats.php with parameters
            // URL will be: select_seats.php?movie_id=X&title=Y&showtime=Z&tickets=N
        });
    </script>
</body>
</html>