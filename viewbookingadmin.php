<?php
// all_bookings.php — View all bookings, no session filtering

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

// Area mapping for bookings and restrooms
$areas = [
    "north" => ["bookings" => "bookings", "restrooms" => "northrestrooms"],
    "east"  => ["bookings" => "eastbookings", "restrooms" => "eastrestrooms"],
    "south" => ["bookings" => "southbookings", "restrooms" => "southrestrooms"],
    "west"  => ["bookings" => "westbookings", "restrooms" => "westrestrooms"]
];

// Fetch all bookings across areas
foreach ($areas as $area => $tables) {
    $sql = "SELECT B.booking_id, B.booking_ref, B.payment_status, B.name, B.location, 
                   B.needs, B.checkin, B.checkout, R.Rname, R.ownerid, R.price, '$area' AS direction
            FROM {$tables['bookings']} B
            JOIN {$tables['restrooms']} R ON B.RID = R.RID";

    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        $allBookings[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Restroom Bookings</title>
    <style>
        body {
            font-family: Arial;
            background: #ecf0f1;
            padding: 20px;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: rgba(255,255,255,0.5);
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #2c3e50;
            color: white;
        }

        tr {
            background-color: rgba(255, 255, 255, 0.5);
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
<body style="background-image: url('resort3.jpg'); background-size: cover; background-repeat: no-repeat;">

<h2><center><b>All Restroom Bookings</b></center></h2>

<?php if (count($allBookings) > 0): ?>
<table>
    <thead>
        <tr>
            <th>Booking ID</th>
            <th>Reference</th>
            <th>Payment Status</th>
            <th>Customer Name</th>
            <th>Location</th>
            <th>Special Needs</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Restroom Name</th>
            <th>Owner ID</th>
            <th>Price</th>
            <th>Direction</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($allBookings as $booking): ?>
            <tr>
                <td><?= htmlspecialchars($booking['booking_id']) ?></td>
                <td><?= htmlspecialchars($booking['booking_ref']) ?></td>
                <td class="<?= 
                    $booking['payment_status'] === 'pending' ? 'status-pending' : 
                    ($booking['payment_status'] === 'paid' ? 'status-paid' : 'status-paylater') 
                ?>">
                    <?= ucfirst(str_replace('_', ' ', $booking['payment_status'])) ?>
                </td>
                <td><?= htmlspecialchars($booking['name']) ?></td>
                <td><?= htmlspecialchars($booking['location']) ?></td>
                <td><?= htmlspecialchars($booking['needs']) ?></td>
                <td><?= htmlspecialchars($booking['checkin']) ?></td>
                <td><?= htmlspecialchars($booking['checkout']) ?></td>
                <td><?= htmlspecialchars($booking['Rname']) ?></td>
                <td><?= htmlspecialchars($booking['ownerid']) ?></td>
                <td><?= htmlspecialchars($booking['price']) ?> USD</td>
                <td><?= ucfirst($booking['direction']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p style="text-align:center;">No bookings found in the system.</p>
<?php endif; ?>



</body>
</html>

<?php
$conn->close();
?>