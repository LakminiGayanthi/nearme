<?php
// adminlogin.php

session_start();

$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password_input = trim($_POST['password']);

    $sql = "SELECT AID, username, password FROM admins WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);

    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($AID, $username, $hashed_password);
        $stmt->fetch();

        if (password_verify($password_input, $hashed_password)) {
            $_SESSION['AID'] = $AID;
            $_SESSION['username'] = $username;
            header("Location: dashboard.html"); // Redirect after login
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Admin not found.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login - RestEase</title>
  <link rel="stylesheet" href="login.css">
</head>
<body style="background-image: url('admin1.jpg'); background-size: cover; background-repeat: no-repeat;">
<div class="login-container">
  <h2>Admin Login</h2>

  <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

  <form method="POST" action="adminlogin.php">
    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <input type="submit" value="Login">
    <br><br>
<p><center>Don't have an account? <a href="addsignup.php"  style="color: blue; text-decoration: underline;">Sign up here</a></center></p>
  </form>
</div>

</body>
</html>
