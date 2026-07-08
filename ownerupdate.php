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
    echo "You must be logged in as an owner to update your profile.";
    exit();
}

$ownerid = $_SESSION['ownerid'];

// Handle form submission (Update Owner Details)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    $sql = "UPDATE signup SET username = ?, email = ?, address = ? WHERE ownerid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $username, $email, $address, $ownerid);

    if ($stmt->execute()) {
        echo "<script>alert('Details Updated Successfuly.');</script>";
    } else {
        echo "<p class='error'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

// Fetch current owner details
$sql = "SELECT username, email, address FROM signup WHERE ownerid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $ownerid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $currentUsername = $row['username'];
    $currentEmail = $row['email'];
    $currentAddress = $row['address'];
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
  <title>Update Owner Details - NearMe</title>
  <link rel="stylesheet" href="cus-signup.css"> <!-- Reuse same CSS -->
</head>
<body style="background-image: url('resort4.jpg'); background-size: cover; background-repeat: no-repeat;">

<div class="signup-container">
  <h2>Update Owner Profile</h2>
  <form method="POST" action="ownerupdate.php">
    <label>Username:</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($currentUsername); ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($currentEmail); ?>" required>

    <label>Address:</label>
    <input type="text" name="address" value="<?php echo htmlspecialchars($currentAddress); ?>">

    <input type="submit" value="Update Owner">
  </form>

  <br><br>
<p><center>Finish Updating? <a href="table.html"  style="color: blue; text-decoration: underline;">Click here</a></center></p>

</div>

</body>
</html>
