<?php
// Connect to the database
$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all messages
$sql = "SELECT * FROM contact_messages ORDER BY submitted_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Contact Messages</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 20px;
    }
    h2 {
      text-align: center;
      color: #333;
    }
    table {
      width: 90%;
      margin: 20px auto;
      border-collapse: collapse;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      background-color: rgba(255, 255, 255, 0.4);
    }
    th, td {
      padding: 12px 15px;
      border: 1px solid #ccc;
      text-align: left;
    }
    th {
      background-color: #2c3e50;
      color: white;
    }
    tr{
      background-color: rgba(255, 255, 255, 0.4);
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #3498db;
      text-decoration: none;
    }
    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body style="background-image: url('resort3.jpg'); background-size: cover; background-repeat: no-repeat;">

<h2>Contact Messages</h2>

<?php
if ($result && $result->num_rows > 0) {
    echo "<table>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Phone</th>
              <th>Subject</th>
              <th>Message</th>
              <th>Submitted At</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['id']) . "</td>
                <td>" . htmlspecialchars($row['name']) . "</td>
                <td>" . htmlspecialchars($row['phone']) . "</td>
                <td>" . htmlspecialchars($row['subject']) . "</td>
                <td>" . nl2br(htmlspecialchars($row['message'])) . "</td>
                <td>" . $row['submitted_at'] . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='text-align:center;'>No messages found.</p>";
}

$conn->close();
?>

</body>
</html>
