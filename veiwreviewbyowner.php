<?php
session_start(); 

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

// Fetch reviews
$sql = "SELECT r.RID, r.description, c.username 
        FROM review r 
        JOIN customersignup c ON r.CID = c.CID 
        ORDER BY r.RID DESC"; 

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Reviews</title>
  <link rel="stylesheet" href="reviewstyle.css">
</head>
<body style="background-image: url('resort4.jpg'); background-size: cover; background-repeat: no-repeat;">

<div class="review-list-container">
  <h2>Customer Reviews</h2>

  <?php if ($result->num_rows > 0): ?>
    <div class="reviews">
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="review-card">
          <h3>Review #<?php echo $row['RID']; ?></h3>
          <p class="description"><?php echo htmlspecialchars($row['description']); ?></p>
          <p class="username">- <?php echo htmlspecialchars($row['username']); ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p>No reviews found.</p>
  <?php endif; ?>

</div>
<p style="margin-top: 15px;"><center><b>Finish visiting? <a href="table.html" style="color: blue; text-decoration: underline;">Go back</a></b></center></p>


</body>
</html>

<?php
$conn->close();
?>
