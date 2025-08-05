<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "myprojectdb";

// connect
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// data
$name = $_POST['name'];
$email = $_POST['email'];

// insert query
$sql = "INSERT INTO information (name, email) VALUES ('$name', '$email')";

if ($conn->query($sql) === TRUE) {
  echo "✅ Data inserted successfully!";
} else {
  echo "❌ Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
