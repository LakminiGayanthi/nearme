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
$sql = "SELECT RID, Rname, Rdescription, Rimage FROM northrestrooms";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>North Restrooms</title>
  <link rel="stylesheet" href="north-style.css">
  <style>
    table { border-collapse: collapse; width: 80%; margin: auto; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
    th { background-color: #f2f2f2; }
    img { max-height: 80px; }
  </style>
</head>
<body>

<h1 style="text-align:center;">North Restrooms</h1>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Description</th>
      <th>Image</th>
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
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No restrooms found.</td></tr>";
    }
    ?>
  </tbody>
</table>

</body>
</html>

<?php
$conn->close();
?>
