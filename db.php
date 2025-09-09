<?php
// Change 'hospital_demo' to 'crud_demo' if you want to use your existing DB.
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "hospital_demo";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
  die("DB connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
