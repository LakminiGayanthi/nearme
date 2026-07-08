<?php
// northrestrooms.php

session_start();
if (!isset($_SESSION["ownerid"])) {
    die("Unauthorized: User not logged in.");
}

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection
$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle messages
$message = "";
$ownerid = $_SESSION["ownerid"]; 

// Handle Form Actions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"];
   

    if ($action == "add") {
        $Rname = $_POST["Rname"];
        $Rdescription = $_POST["Rdescription"];
        $Rimage = $_POST["Rimage"];
        $Price = $_POST["Price"];

        $sql = "INSERT INTO northrestrooms (Rname, Rdescription, Rimage, Price, ownerid) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssdi", $Rname, $Rdescription, $Rimage, $Price, $ownerid);
        $message = $stmt->execute() ? "<p class='success'>Added successfully!</p>" : "<p class='error'>Add error: {$stmt->error}</p>";
        $stmt->close();
    }

    if ($action == "update") {
        $id = $_POST["id"];
        $Rname = $_POST["Rname"];
        $Rdescription = $_POST["Rdescription"];
        $Rimage = $_POST["Rimage"];
        $Price = $_POST["Price"];

        $sql = "UPDATE northrestrooms SET Rname=?, Rdescription=?, Rimage=?, Price=? WHERE RID=? AND ownerid=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssiii", $Rname, $Rdescription, $Rimage, $Price, $id, $ownerid);
        $message = $stmt->execute() ? "<p class='success'>Updated successfully!</p>" : "<p class='error'>Update error: {$stmt->error}</p>";
        $stmt->close();
    }

    if ($action == "delete") {
        $id = $_POST["id"];

        $sql = "DELETE FROM northrestrooms WHERE RID=? AND ownerid=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id, $ownerid);
        $message = $stmt->execute() ? "<p class='success'>Deleted successfully!</p>" : "<p class='error'>Delete error: {$stmt->error}</p>";
        $stmt->close();
    }
}


$sql = "SELECT RID, Rname, Rdescription, Rimage, Price FROM northrestrooms WHERE ownerid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $ownerid);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>North Restrooms Manager</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f8f9fa;
      margin: 0;
      padding: 0;
    }
    h1 , h2 {

      text-align: center;
      margin: 20px 0;
    }
    .message {
      text-align: center;
      font-weight: bold;
    }
    .success { color: green; }
    .error { color: red; }

    .form-container {

      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
      padding: 20px;
    }

    form {
      background-color: rgba(255, 255, 255, 0.7) ;
      padding: 20px;
      width: 300px;
      border-radius: 8px;
      box-shadow: 0 1px px rgba(0,0,0,0.1);
    }

    form h3 {
      text-align: center;
      margin-top: 0;
    }

    input[type="text"],
    input[type="number"] {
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

    input[type="submit"].delete {
      background-color: red;
    }

    input[type="submit"]:hover {
      opacity: 0.9;
    }

    table {
      background-color: rgb(0, 0, 0, 0.7);
      width: 90%;
      margin: 30px auto;
      border-collapse: collapse;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 8px;
      text-align: center;
      color: white;
    }

    th {
      color: black;
      background-color: #e2e2e2;
    }

    img {
      max-height: 80px;
    }

    .back-btn {
      display: block;
      width: fit-content;
      margin: 20px auto;
      text-align: center;
    }

    .btn {
      background-color: #3498db;
      color: white;
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      text-decoration: none;
    }
  </style>
</head>
<body style="background-image: url('resort6.jpg'); background-size: cover; background-repeat: no-repeat;">

<h1>North Restrooms Manager</h1>
<?php echo "<div class='message'>$message</div>"; ?>

<div class="form-container">

  <!-- Add Form -->
  <form method="POST">
    <input type="hidden" name="action" value="add">
    <h3>Add Restroom</h3>
    <input type="text" name="Rname" placeholder="Name" required>
    <input type="text" name="Rdescription" placeholder="Description">
    <input type="text" name="Rimage" placeholder="Image Path">
    <input type="text" name="Price" placeholder="Price" required>

    <input type="submit" value="Add Restroom">
  </form>

  <!-- Update Form -->
  <form method="POST">
    <input type="hidden" name="action" value="update">
    <h3>Update Restroom</h3>
    <input type="number" name="id" placeholder="RID (ID)" required>
    <input type="text" name="Rname" placeholder="New Name" required>
    <input type="text" name="Rdescription" placeholder="New Description">
    <input type="text" name="Rimage" placeholder="New Image Path">
    <input type="text" name="Price" placeholder="Price" required>
    <input type="submit" value="Update Restroom">
  </form>

  <!-- Delete Form -->
  <form method="POST">
    <input type="hidden" name="action" value="delete">
    <h3>Delete Restroom</h3>
    <input type="number" name="id" placeholder="RID (ID)" required>
    <input type="submit" value="Delete Restroom" class="delete">
  </form>
   

</div>
<br>

<h2>Your North Restrooms</h2>
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Description</th>
      <th>Image</th>
       <th>Price Per Hour</th>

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
                    <td>". htmlspecialchars($row["Price"]) ."  </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No restrooms found.</td></tr>";
    }
    ?>
  </tbody> 
</table>
<div class="back-btn">
  <a href="table.html" class="btn">Go Back</a>
</div>

</body>
</html>

<?php 
$stmt->close(); 
$conn->close(); 
?>
