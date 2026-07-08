<?php
// cussignup.php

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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);
    $address = trim($_POST['address']);

    $sql = "INSERT INTO customersignup (username, email, password, address)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $email, $password, $address);

    if ($stmt->execute()) {
    header("Location: cuslogin.php");
    exit(); // Make sure to stop script execution after redirect
} else {
    echo "<p class='error'>Error: " . $stmt->error . "</p>";
}

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Signup - NearMe</title>
  <link rel="stylesheet" href="cus-signup.css">
</head>
<body style="background-image: url('cus1.jpg'); background-size: cover; background-repeat: no-repeat;">

<div class="signup-container">
  <h2>Customer Signup</h2>
  <form method="POST" action="cussignup.php">
    <label>Username:</label>
    <input type="text" name="username" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <label>Address:</label>
    <input type="text" name="address">

    <input type="submit" value="Sign Up">
    <br><br>
<p><center>Allready have an account? <a href="cuslogin.php"  style="color: blue; text-decoration: underline;">Go Back</a></center></p>
  </form>
</div>

</body>
</html>

<?php
$conn->close();
?>
