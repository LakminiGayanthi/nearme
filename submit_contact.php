<?php
// submit_contact.php

// Database connection
$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb"; // Replace with your DB name
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$message = $_POST['message'];

// Prepare and insert
$sql = "INSERT INTO contact_messages (name, phone, subject, message) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $name, $phone, $subject, $message);

if ($stmt->execute()) {
    echo "<script>alert('Thank you! Your message has been received.'); window.location.href='index.html';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
