<?php
include 'database_connection.php';

$q = $_GET["q"];
$sql = "SELECT id, name, image FROM product WHERE name LIKE ?";
$stmt = $conn->prepare($sql);
$searchTerm = "%" . $q . "%";
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

$suggestions = "";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $suggestions .= "
        <div class='suggestion-item' onclick='redirectToProduct(" . $row["id"] . ")'>
            <img src='" . $row["image"] . "' alt='" . $row["name"] . "' />
            <p>" . $row["name"] . "</p>
        </div>";
    }
} else {
    $suggestions = "<p>No suggestions</p>";
}

echo $suggestions;
?>
