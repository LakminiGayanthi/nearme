<?php
session_start();

if (!isset($_SESSION['CID']) || !isset($_SESSION['booking_data'])) {
    die("Unauthorized access.");
}

$CID = $_SESSION['CID'];
$data = $_SESSION['booking_data'];
$RID = intval($data['restroom_id']);

$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check for conflicting bookings
$sql = "SELECT * FROM bookings WHERE RID = ? AND ((checkin BETWEEN ? AND ?) OR (checkout BETWEEN ? AND ?))";
$stmt = $conn->prepare($sql);
$stmt->bind_param("issss", $RID, $data['checkin'], $data['checkout'], $data['checkin'], $data['checkout']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Sorry, no slots available during the selected time.');
    window.location.href='north.php';</script>";
} else {
    // Insert the booking
    $sql = "INSERT INTO bookings (CID, RID, name, location, needs, checkin, checkout) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisssss", $CID, $RID, $data['name'], $data['location'], $data['needs'], $data['checkin'], $data['checkout']);

    if ($stmt->execute()) {
        echo "<script>alert('Booking successful!'); window.location.href='cusnorth.php';</script>";
    } else {
        echo "<p style='color: red; text-align:center;'>Error: " . $stmt->error . "</p>";
    }
}

$stmt->close();
$conn->close();
unset($_SESSION['booking_data']); // Clear temp data
?>
