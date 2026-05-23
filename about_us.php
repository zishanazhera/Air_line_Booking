<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>About Us - Flight Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet" />

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f1f7fb;
            color: #333;
        }
        .about-header {
            background: url('../assets/images/flight-bg.jpg') no-repeat center center/cover;
            height: 300px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 700;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.7);
        }
        .about-content {
            padding: 40px 20px;
        }
        .highlight {
            color: #007bff;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="about-header">
    About Us
</div>

<!-- About Content -->
<section class="about-content container">
    <h2 class="mb-4">Welcome to <span class="highlight">Your Trusted Flight Booking Platform</span></h2>
    <p>
        At <strong>Flight Booking</strong>, we strive to provide travelers with a seamless and reliable flight booking experience. 
        Whether you are planning a business trip or a vacation getaway, our platform connects you with hundreds of airlines and 
        thousands of flight options worldwide, ensuring you find the best prices and convenient schedules.
    </p>
    <p>
        Our mission is to simplify travel planning through a user-friendly interface, secure transactions, and excellent customer support. 
        We are committed to transparency, competitive pricing, and continuous improvement based on traveler feedback.
    </p>
    <p>
        Join millions of satisfied customers who have trusted us for their flight bookings. Travel smart, book with confidence!
    </p>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center p-3 mt-5">
    &copy; <?php include 'sub-views/footer.php'; ?> Flight Booking. All rights reserved.
</footer>

<!-- Bootstrap JS (with dependencies) -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
