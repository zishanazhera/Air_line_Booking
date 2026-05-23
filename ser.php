1100]<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Flight Booking</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Assistant:wght@200&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Assistant', sans-serif;
        }
        .service-section {
            padding: 60px 0;
            background-color: #f8f9fa;
        }
        .service-box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            transition: 0.3s ease;
        }
        .service-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        h2.section-title {
            font-weight: 700;
        }
    </style>
</head>
<body>

<?php include 'sub-views/header.php'; ?>

<div class="container service-section">
    <h2 class="text-center section-title mb-5">Our Services</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="service-box text-center">
                <h4>Flight Booking</h4>
                <p>Book domestic and international flights with ease using our simple and secure booking system.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="service-box text-center">
                <h4>Airline Management</h4>
                <p>For admins: Add, update, and manage airline details directly from your dashboard.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="service-box text-center">
                <h4>Flight Schedules</h4>
                <p>View real-time flight schedules and availability to plan your trips efficiently.</p>
            </div>
        </div>
    </div>
</div>
<div class="">
    <div class="">
        <img >
    </div>
</div>

<?php include 'sub-views/footer.php'; ?>

</body>
</html>
