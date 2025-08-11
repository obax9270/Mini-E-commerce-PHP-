<?php
session_start();
include 'database_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = $_POST['new_password'];
    $phone = $_SESSION['phone'];

    $stmt = $conn->prepare("UPDATE customer SET password = ? WHERE phone = ?");
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt->bind_param("ss", $hashed_password, $phone);

    if ($stmt->execute()) {
        echo "تم تحديث كلمة المرور بنجاح";
    } else {
        echo "حدث خطأ أثناء تحديث كلمة المرور";
    }

    $stmt->close();
    $conn->close();
}
?>
