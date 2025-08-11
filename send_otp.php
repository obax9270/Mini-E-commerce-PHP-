<?php
session_start();
include 'database_connection.php';

$data = json_decode(file_get_contents('php://input'), true);
$phone = $data['phone'];

$stmt = $conn->prepare("SELECT * FROM customer WHERE phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Phone number exists
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['phone'] = $phone;
    
    // Here you should implement sending the OTP to the phone number
    // For example, using an SMS API like Twilio or Nexmo
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'رقم الهاتف غير صحيح']);
}
?>
