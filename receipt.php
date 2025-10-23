<?php
// Show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get all passed data
$name = htmlspecialchars($_GET['name'] ?? '');
$email = htmlspecialchars($_GET['email'] ?? '');
$phone = htmlspecialchars($_GET['phone'] ?? '');
$address = htmlspecialchars($_GET['address'] ?? '');
$checkin = htmlspecialchars($_GET['checkin'] ?? '');
$checkout = htmlspecialchars($_GET['checkout'] ?? '');

// Get current date & time
date_default_timezone_set('Asia/Manila'); // set to your timezone
$reservation_time = date("F j, Y - g:i A"); // e.g. October 22, 2025 - 11:45 AM
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservation Receipt</title>

<style>
  body {
    font-family: 'Inknut Antiqua', serif;
    background-color: #f5f5f5;
    margin: 0;
    padding: 0;
  }
  .receipt-container {
    width: 80%;
    max-width: 800px;
    margin: 40px auto;
    background: white;
    border-radius: 12px;
    padding: 40px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }
  h1 {
    text-align: center;
    color: #004d40;
  }
  .details {
    margin-top: 30px;
    line-height: 1.8;
    font-size: 18px;
  }
  .details strong {
    color: #004d40;
  }

  /* ✅ Updated: Move timestamp to left side */
  .timestamp {
    text-align: left;
    font-size: 14px;
    color: #666;
    margin-top: -10px;
    margin-bottom: 10px;
  }

  .footer-text {
    text-align: center;
    margin-top: 40px;
    font-size: 16px;
    color: #004d40;
    font-style: italic;
  }

  .btn {
    display: inline-block;
    margin-top: 30px;
    background-color: #004d40;
    color: white;
    padding: 10px 25px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
  }
  .btn:hover {
    background-color: #00796b;
  }
</style>

</head>
<body>

  <div class="receipt-container">
    <h1>Reservation Receipt</h1>

    <p style="text-align:center;">Thank you for booking with us!</p>

    <div class="details">
      <p><strong>Full Name:</strong> <?= $name ?></p>
      <p><strong>Email:</strong> <?= $email ?></p>
      <p><strong>Phone:</strong> <?= $phone ?></p>
      <p><strong>Address:</strong> <?= $address ?></p>
      <p><strong>Check-in Date:</strong> <?= $checkin ?></p>
      <p><strong>Check-out Date:</strong> <?= $checkout ?></p>
      <p class="timestamp">Reservation Date: <?= $reservation_time ?></p>
    </div>

    <p class="footer-text">
      We look forward to welcoming you! Please bring a valid ID and your booking confirmation upon check-in.
    </p>

    <div style="text-align:center;">
      <a href="index.php" class="btn">Back to Home</a>
    </div>
  </div>

</body>
</html>
