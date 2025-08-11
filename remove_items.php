<?php
session_start();
include 'database_connection.php';

if (isset($_POST['id'])) {
    $item_id = $_POST['id'];

    // طباعة للتحقق من استقبال id
    error_log("Received delete request for item ID: " . $item_id);

    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
    $stmt->bind_param("i", $item_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database delete failed']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>
