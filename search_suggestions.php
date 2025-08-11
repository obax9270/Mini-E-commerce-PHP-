<?php
include 'database_connection.php';

$query = $_GET['query'];

// تأكد من أن البحث ليس فارغًا
if (!empty($query)) {
    $sql = "SELECT id, product_name FROM products WHERE product_name LIKE ? LIMIT 10";
    $stmt = $conn->prepare($sql);
    $searchTerm = "%" . $query . "%";
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    $suggestions = [];
    while ($row = $result->fetch_assoc()) {
        $suggestions[] = $row;
    }

    // إرجاع النتائج كـ JSON
    echo json_encode($suggestions);
}
?>
