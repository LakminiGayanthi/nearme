<?php
session_start(); // Start the session to get CID

$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb";
$port = 3307;

// Connect to the database
$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle review submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['CID'])) {
    $description = trim($_POST['description']);
    $CID = $_SESSION['CID'];

    $sql = "INSERT INTO review (description, CID) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $description, $CID);

    if ($stmt->execute()) {
        echo "<script>alert('Review Submitted Successfully.'); window.location.href='submitreview.php';</script>";

    } else {
        echo "<p class='error'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
} else {
    //echo "<p class='error'>Please log in to submit a review.</p>";
    header("Location: reviewsub.html");
}

$conn->close();
?>
