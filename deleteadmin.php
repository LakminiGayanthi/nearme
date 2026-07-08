<?php
session_start(); // Start session to get CID

$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb";
$port = 3307;

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if customer is logged in
if (!isset($_SESSION['AID'])) {
    echo "You must be logged in to delete your account.";
    exit();
}

$AID = $_SESSION['AID'];

// Handle form submission (Delete Customer Account)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "DELETE FROM admins WHERE AID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $AID);

    if ($stmt->execute()) {
        // Clear session and redirect
        session_destroy();
        // echo "<p class='success'>Your account has been deleted successfully.</p>";
        header("Location: index.html"); 
    } else {
        echo "<p class='error'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
    exit();
}

// Fetch customer username to show in confirmation
$sql = "SELECT username FROM admins WHERE AID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $AID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $currentUsername = $row['username'];
} else {
    echo "Customer not found.";
    exit();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Admin Account</title>
  <link rel="stylesheet" href="cus-signup.css"> <!-- Reuse same CSS -->
</head>
<body style="background-image: url('resort3.jpg'); background-size: cover; background-repeat: no-repeat;">
<div class="signup-container">
  <h2>Delete Account</h2>
  <p>Are you sure you want to delete your account, <strong><?php echo htmlspecialchars($currentUsername); ?></strong>?</p>
  <form method="POST" action="deleteadmin.php" onsubmit="return confirm('Are you sure you want to delete your account?');">
  <input type="submit" value="Yes, Delete My Account" style="background-color: red; color: white;">
</form>
  <br>
  
</div>

</body>
</html>
