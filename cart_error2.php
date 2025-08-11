<?php
session_start();
if (!isset($_SESSION['error_message'])) {
    header("Location: cart.php");
    exit();
}
$error_message = $_SESSION['error_message'];
unset($_SESSION['error_message']);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خطأ في الطلب</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <div class="alert alert-danger" role="alert">
        <?php echo htmlspecialchars($error_message); ?>
    </div>
    <a href="home_page.php" class="btn btn-primary">العودة إلى السلة</a>
</div>
</body>
</html>
