<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: cuslogin.php"); // Redirect to login page if not logged in
    exit();
}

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

// Get current user's ID
$user_id = $_SESSION['user_id'];

// Fetch the current user's details
$sql = "SELECT username, email, address FROM customersignup WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "<p class='error'>User not found.</p>";
    exit();
}

$stmt->close();

// Handle form submission for updating the customer
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = !empty($_POST['password']) ? password_hash(trim($_POST['password']), PASSWORD_BCRYPT) : null; // Only update password if it's provided
    $address = trim($_POST['address']);

    if ($password) {
        // Update username, email, password, and address
        $sql = "UPDATE customersignup SET username = ?, email = ?, password = ?, address = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $username, $email, $password, $address, $user_id);
    } else {
        // Update username, email, and address only (if password is not provided)
        $sql = "UPDATE customersignup SET username = ?, email = ?, address = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $username, $email, $address, $user_id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Details Updated Successfuly.');</script>";
    } else {
        echo "<p class='error'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Update - NearMe</title>
  <link rel="stylesheet" href="cus-signup.css">
</head>
<body>

<div class="update-container">
  <h2>Update Your Information</h2>
  <form method="POST" action="custupdate.php">
    <label>Username:</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

    <label>Password:</label>
    <input type="password" name="password" placeholder="Leave empty to keep current password">

    <label>Address:</label>
    <input type="text" name="address" value="<?php echo htmlspecialchars($user['address']); ?>">

    <input type="submit" value="Update Information">

  </form>
</div>
<p style="margin-top: 15px;"><center><b>Finish Updating? <a href="custable.html" style="color: blue; text-decoration: underline;">Go back</a></b></center></p>

</body>
</html>
