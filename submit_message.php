<?php
$servername = "localhost";
$username = "dseuser";
$password = "2001";
$dbname = "nearmedb";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $telephone = trim($_POST["telephone"]);
    $description = trim($_POST["description"]);
    $questions = trim($_POST["questions"]);

    $sql = "INSERT INTO contact_messages (name, telephone, description, questions)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $telephone, $description, $questions);

    if ($stmt->execute()) {
        echo "<p style='color:green; text-align:center;'>Thank you! Your message has been received.</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

$conn->close();
?>
