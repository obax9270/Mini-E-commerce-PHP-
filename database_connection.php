<?php 

$servername = "localhost";
$username = "u845846487_vaza";
$password = "Amman9270.com";
$dbname = "u845846487_vaza";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>