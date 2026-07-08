<?php
session_start(); // Start the session to get logged-in user info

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

// Check if user is logged in
if (!isset($_SESSION['CID'])) {
    echo "You must be logged in to update your profile.";
    exit();
}

$CID = $_SESSION['CID'];

// Handle form submission (updating user details)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    // Update customer details
    $sql = "UPDATE customersignup SET username = ?, email = ?, address = ? WHERE CID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $username, $email, $address, $CID);

    if ($stmt->execute()) {
        echo "<p class='success'>Update successful!</p>";
    } else {
        echo "<p class='error'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

// Fetch current details
$sql = "SELECT username, email, address FROM customersignup WHERE CID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $CID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $currentUsername = $row['username'];
    $currentEmail = $row['email'];
    $currentAddress = $row['address'];
} else {
    echo "User not found.";
    exit();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Customer Details - NearMe</title>
  <link rel="stylesheet" href="cus-signup.css"> <!-- reuse same css -->
</head>
<body style="background-image: url('hotelroom.jpg'); background-size: cover; background-repeat: no-repeat;">

<div class="signup-container">
  <h2>Update Your Profile</h2>
  <form method="POST" action="customerupdate.php">
    <label>Username:</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($currentUsername); ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($currentEmail); ?>" required>

    <label>Address:</label>
    <input type="text" name="address" value="<?php echo htmlspecialchars($currentAddress); ?>">

    <input type="submit" value="Update">
  </form>
  <br>
  <a href="custable.html" style="text-decoration: none;">Cancel and Go Back</a>
</div>

</body>
</html>
