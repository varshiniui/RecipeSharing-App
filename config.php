<?php
// Database connection settings
$servername = "localhost";  // default for XAMPP
$username = "root";         // default username
$password = "";             // default password (empty)
$dbname = "my_recipe_book"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
