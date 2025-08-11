<?php 
session_start();
include("database_connection.php");

//$user1 = $_SESSION["user"];


// Check if user is logged in


$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 0;
//$user = isset($_GET['userID']) ? intval($_GET['userID']) : 0;
//$section = isset($_GET['section']) ? intval($_GET['section']) : 0;
$section = $_GET['section'];
$user = $_GET['userID'];
$date = $_GET['date'];
$time = $_GET['time'];








// Prepare and execute the query to fetch the product details
$stmt = $conn->prepare("SELECT * FROM product WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    $id = $row["id"];
    $name = $row["name"];
    $details = $row["details"];
    $price = $row["price"];
    $offer = $row["offer"];
    $image = $row["image"];
   // $section = $row["section"];
} else {
    echo "Product not found.";
    exit;
}




$sql = "SELECT product_id  FROM cart_items where product_id =".$id;
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	$sql = "UPDATE cart_items SET quantity=$quantity WHERE product_id =$id";

if ($conn->query($sql) === TRUE) {
  echo "تم وضع المنتج معدل في السلة حدث الصفحة";
} else {
  echo "Error updating record: " . $conn->error;
}
	  
  }
} else {
	
	
	$offerPrice = $price - ($price * $offer / 100);

// Prepare and execute the query to insert the cart item
$sql = "INSERT INTO cart_items (product_name, details, price, offer, image, quantity, section, user_id, product_id,price_after_offer,date,time)
VALUES ('$name', '$details', '$price', '$offer', '$image', $quantity, '$section', '$user', $id,'$offerPrice','$date','$time')";

if ($conn->query($sql) === TRUE) {
  echo "تم اضافة المنتج في السلة حدث الصفحة";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

	

}











// Calculate the offer price if applicable

$conn->close();
?>
