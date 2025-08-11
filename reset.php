<?php 
session_start();
include 'database_connection.php';
$user = $_GET['user'];



$sql = "DELETE FROM cart_items WHERE  user_id= '$user'";

if ($conn->query($sql) === TRUE) {
  echo "Record deleted successfully";
} else {
  echo "Error deleting record: " . $conn->error;
}

$conn->close();



?>