<?php
session_start(); // Start session to get admin ID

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

// Check if admin is logged in
if (!isset($_SESSION['AID'])) {
    echo "You must be logged in as admin to update your profile.";
    exit();
}

$AID = $_SESSION['AID'];

// Handle form submission (Update admin details)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    $sql = "UPDATE admins SET username=?, email=?, address=? WHERE AID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $username, $email, $address, $AID);

    if ($stmt->execute()) {
        echo "<script>alert('Details Updated Successfuly.');</script>";
    } else {
        echo "<p class='error'>Error updating admin details: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

// Fetch current admin data
$sql = "SELECT username, email, address FROM admins WHERE AID=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $AID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $admin = $result->fetch_assoc();
} else {
    echo "Admin not found.";
    exit();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Admin Profile</title>
  <link rel="stylesheet" href="cus-signup.css"> <!-- Reusing the customer signup CSS -->
</head>
<body style="background-image: url('resort3.jpg'); background-size: cover; background-repeat: no-repeat;">

<div class="signup-container">
  <h2>Update Admin Profile</h2>
  <form method="POST" action="updateadmin.php">
    <label>Username:</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($admin['username']); ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required>

    <label>Address:</label>
    <input type="text" name="address" value="<?php echo htmlspecialchars($admin['address']); ?>">

    <input type="submit" value="Update Admin">
    


  </form>
</div>
<p style="margin-top: 15px;"><center><b>Finish Updating? <a href="dashboard.html" style="color: blue; text-decoration: underline;">Go back</a></b></center></p>

</body>
</html>
