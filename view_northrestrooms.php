<?php
// view_northrestrooms.php

$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb";
$port = 3307;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all restrooms
$sql = "SELECT * FROM northrestrooms";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>North Restrooms List</title>
    <style>
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        .update-btn {
            background-color: #3498db;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
        }
        .update-btn:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">North Restrooms List</h2>

<table>
    <tr>
        <th>RestroomID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Image</th>
        <th>Owner ID</th>
        <th>Action</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['RID']}</td>
                    <td>{$row['Rname']}</td>
                    <td>{$row['Rdescription']}</td>
                    <td><img src='{$row['Rimage']}' alt='Image' width='100'></td>
                    <td>{$row['ownerid']}</td>
                    <td><a href='update_northrestroom.php?id={$row['RID']}' class='update-btn'>Update</a></td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No records found</td></tr>";
    }
    ?>

</table>

</body>
</html>

<?php
$conn->close();
?>
