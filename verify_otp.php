<?php
session_start();

$data = json_decode(file_get_contents('php://input'), true);
$otp = $data['otp'];

if ($_SESSION['otp'] == $otp) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'OTP غير صحيح']);
}
?>
