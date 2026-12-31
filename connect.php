<?php
require 'config.php';
$servername = "localhost";
$username = "np03cs4s260071";
$password = "XforLUBZFBsHdL";
$dbname = "np03cs4s260071";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>
