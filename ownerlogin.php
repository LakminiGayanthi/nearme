<?php
// cuslogin.php

session_start(); // Start the session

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

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password_input = trim($_POST['password']);

    $sql = "SELECT  ownerid, password, username FROM signup WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);

    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($ownerid, $hashed_password, $username);
        $stmt->fetch();
        
        if (password_verify($password_input, $hashed_password)) {
            // Password matches
            $_SESSION['ownerid'] = $ownerid;
            $_SESSION['username'] = $username;
            header("Location: table.html"); // Redirect after successful login
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with that email.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Owner Login - NearMe</title>
  <link rel="stylesheet" href="login.css">
</head>
<body style="background-image: url('own2.jpg'); background-size: cover; background-repeat: no-repeat;">
<div class="login-container">
  <h2>Owners Login</h2>

  <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

  <form method="POST" action="ownerlogin.php">
    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <input type="submit" value="Login">
    <br><br>
<p><center>Don't have an account? <a href="signup.php"  style="color: blue; text-decoration: underline;">Sign up here</a></center></p>

  </form>
</div>

</body>
</html>

<?php
$conn->close();
?>
