<?php
session_start(); // Start session to get ownerid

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

// Check if owner is logged in
if (!isset($_SESSION['ownerid'])) {
    echo "You must be logged in to delete your owner account.";
    exit();
}

$ownerid = $_SESSION['ownerid'];

// Handle form submission (Delete Owner Account)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "DELETE FROM signup WHERE ownerid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $ownerid);

    if ($stmt->execute()) {
        
        session_destroy();

        //echo "<p class='success'>Your account has been deleted successfully.</p>";
        header("Location: index.html");
    } else {
        echo "<p class='error'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
    exit();
}

// Fetch owner username to show in confirmation
$sql = "SELECT username FROM signup WHERE ownerid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $ownerid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $currentUsername = $row['username'];
} else {
    echo "Owner not found.";
    exit();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Owner Account</title>
  <link rel="stylesheet" href="cus-signup.css"> <!-- Use existing CSS -->
</head>
<body style="background-image: url('resort4.jpg'); background-size: cover; background-repeat: no-repeat;">

<div class="signup-container">
  <h2>Delete Owner Account</h2>
  <p>Are you sure you want to delete your account, <strong><?php echo htmlspecialchars($currentUsername); ?></strong>?</p>
  <form method="POST" action="deleteowner.php" onsubmit="return confirm('Are you sure you want to delete your account?');">
  <input type="submit" value="Yes, Delete My Account" style="background-color: red; color: white;">
</form>

  <br>
  <a href="table.html" style="text-decoration: none;">Cancel and Go Back</a>
</div>

</body>
</html>
