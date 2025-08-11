<?php 
session_start();
$user = $_SESSION["user"];
include 'database_connection.php';
$date = $_REQUEST["date"];

$sql = "SELECT order_status FROM check_info where user_id='$user'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	$order_status =   $row["order_status"];
	  
	  if($order_status =="paid"){
		  
		  
		  $sql = "UPDATE check_info SET end='$date' WHERE user_id='$user' and order_status='$order_status'";

if ($conn->query($sql) === TRUE) {
  echo "Record updated successfully";
} else {
  echo "Error updating record: " . $conn->error;
}
		  
		  
		  

		  
		  
	  }
	  
  }
} else {

}



?>