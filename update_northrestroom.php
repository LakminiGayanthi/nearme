<?php
// update_northrestroom.php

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

// Check if 'id' is provided
if (isset($_GET['RID'])) {
    $RID = $_GET['RID'];

    // Fetch the restroom details
    $sql = "SELECT * FROM northrestrooms WHERE RID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $RID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "No record found!";
        exit;
    }
} else {
    echo "Invalid ID!";
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Rname = $_POST["Rname"];
    $Rdescription = $_POST["Rdescription"];
    $Rimage = $_POST["Rimage"];
    $ownerid = $_POST["ownerid"];

    // Update the restroom details
    $sql = "UPDATE northrestrooms SET Rname = ?, Rdescription = ?, Rimage = ?, ownerid = ? WHERE RID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssii", $Rname, $Rdescription, $Rimage, $ownerid, $RID);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Restroom updated successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update North Restroom</title>
    <style>
        form {
            width: 300px;
            margin: 30px auto;
            padding: 20px;
            background-color: #f1f1f1;
            border-radius: 8px;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin: 10px 0;
        }
        input[type="submit"] {
            background-color: #3498db;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Update North Restroom</h2>

<form method="POST">
    <label>Restroom Name:</label>
    <input type="text" name="Rname" value="<?php echo htmlspecialchars($row['Rname']); ?>" required>

    <label>Description:</label>
    <input type="text" name="Rdescription" value="<?php echo htmlspecialchars($row['Rdescription']); ?>">

    <label>Image Path:</label>
    <input type="text" name="Rimage" value="<?php echo htmlspecialchars($row['Rimage']); ?>">

    <label>Owner ID:</label>
    <input type="number" name="ownerid" value="<?php echo htmlspecialchars($row['ownerid']); ?>" required>

    <input type="submit" value="Update Restroom">
</form>

</body>
</html>

<?php
$conn->close();

 
