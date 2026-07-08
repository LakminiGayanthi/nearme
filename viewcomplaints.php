<?php
session_start(); 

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

// Fetch complaints
$sql = "SELECT comp.CCID, comp.description, c.username 
        FROM complaint comp 
        JOIN customersignup c ON comp.CID = c.CID 
        ORDER BY comp.CCID DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Customer Complaints</title>
  <link rel="stylesheet" href="complnt.css">
</head>
<body style="background-image: url('resort3.jpg'); background-size: cover; background-repeat: no-repeat;">

<div class="complaint-list-container">
  <h2>Customer Complaints</h2>

  <?php if ($result->num_rows > 0): ?>
    <div class="complaints">
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="complaint-card">
          <h3>Complaint #<?php echo $row['CCID']; ?></h3>
          <p class="description"><?php echo htmlspecialchars($row['description']); ?></p>
          <p class="username">- <?php echo htmlspecialchars($row['username']); ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p>No complaints found.</p>
  <?php endif; ?>

</div>

</body>
</html>

<?php
$conn->close();
?>
