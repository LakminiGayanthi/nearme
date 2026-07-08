<?php
// north.php

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Connect to the database
$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

// 2. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. Fetch data from northrestrooms table
$sql = "SELECT RID, Rname, Rdescription, Rimage, Price FROM northrestrooms";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>North Restrooms</title>
  <link rel="stylesheet" href="north-style.css">
  <style>
    table { border-collapse: collapse; width: 80%; margin: auto; background-color: rgba(0, 0, 0, 0.5);}
    th, td { border: 1px solid #ddd; padding: 8px; text-align: center; color:white; }
    th { background-color: #2c3e50; }
    img { max-height: 80px; }
    .btn {
      background-color: #3498db;
      color: white;
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      text-decoration: none;
    }
    .btn:hover {
      background-color: #2980b9;
    }

    .back-btn {
      display: block;
      width: fit-content;
      margin: 20px auto;
      text-align: center;
    }
  </style>
</head>
<body style="background-image: url('resort2.jpg'); background-size: cover; background-repeat: no-repeat;">

<h1 style="text-align:center;"> North Restrooms </h1>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Description</th>
      <th>Image</th>
      <th>Price Per Hour</th>
      <th>Action</th> <!-- New column for booking -->
    </tr>
  </thead>
  <tbody>
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row["RID"]) . "</td>
                    <td>" . htmlspecialchars($row["Rname"]) . "</td>
                    <td>" . htmlspecialchars($row["Rdescription"]) . "</td>
                    <td><img src='" . htmlspecialchars($row["Rimage"]) . "' alt='Restroom Image'></td>
                    <td>" . htmlspecialchars($row["Price"]) . "</td>
                    <td><a href='bookig.php?rid=" . urlencode($row["RID"]) . "' class='btn'>Book Now</a></td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No restrooms found.</td></tr>";
    }
    ?>

  </tbody>
</table>
<div class="back-btn">
  <a href="custable.html" class="btn">Go Back</a>
</div>

</body>
</html>

<?php
$conn->close();
?>
