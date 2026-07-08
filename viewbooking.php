<?php
// owner_view_bookings.php

session_start();

if (!isset($_SESSION['ownerid'])) {
    die("You must be logged in as an owner to view bookings.");
}

$OID = $_SESSION['ownerid'];

$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$allBookings = [];

// Tables to loop through
$areas = [
    "north" => ["bookings" => "bookings", "restrooms" => "northrestrooms"],
    "east"  => ["bookings" => "eastbookings", "restrooms" => "eastrestrooms"],
    "south" => ["bookings" => "southbookings", "restrooms" => "southrestrooms"],
    "west"  => ["bookings" => "westbookings", "restrooms" => "westrestrooms"]
];

// Collect all bookings related to this owner
foreach ($areas as $area => $tables) {
    $sql = "SELECT B.booking_id, B.name, B.location, B.needs, B.checkin, B.checkout, 
                   B.booking_ref, B.payment_status, R.Rname, '$area' AS direction
            FROM {$tables['bookings']} B
            JOIN {$tables['restrooms']} R ON B.RID = R.RID
            WHERE R.ownerid = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $OID);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $allBookings[] = $row;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Owner's Booking Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background: #ecf0f1;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: rgba(255,255,255,0.7);
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background-color: #2c3e50;
            color: #fff;
        }
        tr {
            background-color: rgba(225,255,255,0.7);
        }
        .back-btn {
            display: block;
            width: fit-content;
            margin: 20px auto;
            text-align: center;
        }
        .btn {
            background-color: #3498db;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        .status-pending {
            color: #e67e22;
            font-weight: bold;
        }
        .status-paid {
            color: #27ae60;
            font-weight: bold;
        }
        .status-paylater {
            color: #3498db;
            font-weight: bold;
        }
    </style>
</head>
<body style="background-image: url('resort4.jpg'); background-size: cover; background-repeat: no-repeat;">

<h2><center>All Bookings for Your Restrooms</center></h2>

<?php if (count($allBookings) > 0): ?>

<table>
    <thead>
        <tr>
            <th>Booking ID</th>
            <th>Reference</th>
            <th>Customer Name</th>
            <th>Location</th>
            <th>Special Needs</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Restroom Name</th>
            <th>Direction</th>
            <th>Payment Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($allBookings as $booking): ?>
            <tr>
                <td><?= htmlspecialchars($booking['booking_id']) ?></td>
                <td><?= htmlspecialchars($booking['booking_ref']) ?></td>
                <td><?= htmlspecialchars($booking['name']) ?></td>
                <td><?= htmlspecialchars($booking['location']) ?></td>
                <td><?= htmlspecialchars($booking['needs']) ?></td>
                <td><?= htmlspecialchars($booking['checkin']) ?></td>
                <td><?= htmlspecialchars($booking['checkout']) ?></td>
                <td><?= htmlspecialchars($booking['Rname']) ?></td>
                <td><?= ucfirst($booking['direction']) ?></td>
                <td class="<?= 
                    $booking['payment_status'] === 'pending' ? 'status-pending' : 
                    ($booking['payment_status'] === 'paid' ? 'status-paid' : 'status-paylater') 
                ?>">
                    <?= ucfirst(str_replace('_', ' ', $booking['payment_status'])) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p style="text-align:center;">No bookings found for your restrooms.</p>
<?php endif; ?>

<div class="back-btn">
    <a href="table.html" class="btn">Go Back</a>
</div>

</body>
</html>

<?php
$conn->close();
?>