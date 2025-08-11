<?php
session_start();
include 'database_connection.php';

if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    $user = $_SESSION["user"];

    $sql = "DELETE FROM cart_items WHERE product_id='$product_id' AND user_id='$user'";
    if ($conn->query($sql) === TRUE) {
        echo "Product deleted successfully";
    } else {
        echo "Error deleting product: " . $conn->error;
    }
    $conn->close();
}
?>
