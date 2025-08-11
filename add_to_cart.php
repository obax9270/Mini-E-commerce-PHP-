<?php
session_start();
include 'database_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    // تحقق من تسجيل الدخول
    if (!isset($_SESSION['user'])) {
        echo "<script>alert('يرجى تسجيل الدخول أولاً'); window.location.href='login.php';</script>";
        exit;
    }

    $user_id = $_SESSION['user']; // معرف المستخدم من الجلسة
    $product_id = intval($_POST['product_id']); // معرف المنتج
    $product_name = $_POST['product_name']; // اسم المنتج
    $price = floatval($_POST['price']); // سعر المنتج
    $image = $_POST['image']; // صورة المنتج

    // جلب المخزون المتوفر للمنتج
    $stock_query = "SELECT stock FROM products WHERE id = ?";
    $stmt_stock = $conn->prepare($stock_query);
    $stmt_stock->bind_param("i", $product_id);
    $stmt_stock->execute();
    $result_stock = $stmt_stock->get_result();
    $stock_row = $result_stock->fetch_assoc();

    if (!$stock_row) {
        echo "<script>alert('المنتج غير موجود.'); window.history.back();</script>";
        exit;
    }

    $available_stock = intval($stock_row['stock']); // المخزون المتاح

    // تحقق إذا كان المنتج موجودًا بالفعل في السلة
    $query = "SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // إذا كان المنتج موجودًا بالفعل في السلة
        $cart_row = $result->fetch_assoc();
        $cart_quantity = intval($cart_row['quantity']); // الكمية الموجودة في السلة

        if ($cart_quantity + 1 > $available_stock) {
            // إذا تجاوزت الكمية المطلوبة المخزون
            echo "<script>alert('الكمية المطلوبة غير متوفرة. الكمية المتاحة: $available_stock'); window.history.back();</script>";
        } else {
            // زيادة الكمية في السلة
            $update_query = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?";
            $stmt_update = $conn->prepare($update_query);
            $stmt_update->bind_param("ii", $user_id, $product_id);
            $stmt_update->execute();
            echo "<script>alert('تمت إضافة المنتج إلى السلة'); window.history.back();</script>";
        }
    } else {
        // إذا كان المنتج غير موجود في السلة
        if ($available_stock < 1) {
            echo "<script>alert('المنتج غير متوفر في المخزون.'); window.history.back();</script>";
        } else {
            $insert_query = "INSERT INTO cart (user_id, product_id, product_name, price, image, quantity) VALUES (?, ?, ?, ?, ?, 1)";
            $stmt_insert = $conn->prepare($insert_query);
            $stmt_insert->bind_param("iisss", $user_id, $product_id, $product_name, $price, $image);
            $stmt_insert->execute();
            echo "<script>alert('تمت إضافة المنتج إلى السلة'); window.history.back();</script>";
        }
    }
}
?>
