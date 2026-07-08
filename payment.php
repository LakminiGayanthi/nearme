<?php
session_start();

// Save posted booking info temporarily
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION['booking'] = $_POST;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Page</title>
    <style>
        body {
            background-image: url('resort2.jpg');
            background-size: cover;
            font-family: Arial, sans-serif;
            color: white;
        }
        .payment-container {
            width: 400px;
            margin: 50px auto;
            padding: 25px;
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 10px;
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 10px auto;
            display: block;
            border: none;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.9);
        }
        input[type="submit"] {
            background-color: #27ae60;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #1e8449;
        }
    </style>
</head>
<body>

<div class="payment-container">
    <h2 style="text-align:center;">Payment Details</h2>
    <form method="POST" action="confirm_booking.php">
        <label>Cardholder Name:</label>
        <input type="text" name="card_name" required>

        <label>Card Number:</label>
        <input type="text" name="card_number" maxlength="16" required>

        <label>Expiry Date:</label>
        <input type="month" name="expiry" required>

        <label>CVV:</label>
        <input type="text" name="cvv" maxlength="4" required>

        <input type="submit" value="Pay & Confirm Booking">
    </form>
</div>

</body>
</html>
