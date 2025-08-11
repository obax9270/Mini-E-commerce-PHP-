<?php
session_start();
include 'database_connection.php';

$user_id = $_SESSION['user'];
$sql = "SELECT * FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total_price = 0;

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
}

$response = [
    'cart_items' => $cart_items,
    'total_price' => $total_price,
];

echo json_encode($response);
?>
