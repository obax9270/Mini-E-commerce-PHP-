<?php
session_start();
include 'database_connection.php';

if (isset($_POST['id']) && isset($_POST['quantity'])) {
    $item_id = $_POST['id'];
    $new_quantity = $_POST['quantity'];

    // رسائل التصحيح
    error_log("Received ID: $item_id, Quantity: $new_quantity");

    // جلب المنتج المرتبط بالسلة
    $cart_query = "SELECT product_id FROM cart WHERE id = ?";
    $stmt = $conn->prepare($cart_query);
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $cart_result = $stmt->get_result();

    if ($cart_result->num_rows > 0) {
        $cart_row = $cart_result->fetch_assoc();
        $product_id = $cart_row['product_id'];

        // جلب الكمية المخزنة للمنتج
        $product_query = "SELECT stock FROM products WHERE id = ?";
        $stmt = $conn->prepare($product_query);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $product_result = $stmt->get_result();

        if ($product_result->num_rows > 0) {
            $product_row = $product_result->fetch_assoc();
            $available_stock = $product_row['stock'];

            // التحقق من الكمية المطلوبة
            if ($new_quantity > $available_stock) {
                echo json_encode([
                    'success' => false,
                    'error' => 'الكمية المطلوبة غير متوفرة',
                    'available_stock' => $available_stock
                ]);
            } else {
                // تحديث الكمية في السلة
                $update_query = "UPDATE cart SET quantity = ? WHERE id = ?";
                $update_stmt = $conn->prepare($update_query);
                $update_stmt->bind_param("ii", $new_quantity, $item_id);

                if ($update_stmt->execute()) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'فشل في تحديث قاعدة البيانات']);
                }
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'المنتج غير موجود']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'العنصر غير موجود في السلة']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'طلب غير صالح']);
}
?>
