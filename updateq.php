<?php 
session_start();
$user = $_SESSION["user"];
include 'database_connection.php';
$q = $_GET['q'];
$product_id = $_GET['product_id'];
$symbol = $_GET['symbol'];



$sql = "UPDATE cart_items SET quantity=$q WHERE user_id='$user' and product_id='$product_id'";

if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully";
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>
