<?php
require("header.php");
session_start();
include 'database_connection.php';

// التحقق من تسجيل دخول المستخدم
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

// الحصول على معرف الطلب من الجلسة
$order_id = isset($_SESSION['order_id']) ? $_SESSION['order_id'] : null;

// التحقق من أن معرف الطلب موجود
if (!$order_id) {
    echo "رقم الطلب غير متوفر.";
    exit();
}

// جلب بيانات الفاتورة
$bill_query = "SELECT product_id, price, quantity, total_price FROM bills WHERE order_id = ?";
$stmt_bill = $conn->prepare($bill_query);
$stmt_bill->bind_param("i", $order_id);
$stmt_bill->execute();
$bills_result = $stmt_bill->get_result();

// التحقق من وجود بيانات
if ($bills_result->num_rows === 0) {
    echo "لم يتم العثور على بيانات الفاتورة.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل الفاتورة</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            text-align: center;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        table th {
            background-color: #f4f4f4;
        }
        .thank-you {
            margin-top: 30px;
            font-size: 18px;
            font-weight: bold;
            color: #4CAF50;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>تفاصيل الفاتورة</h1>
    <p>رقم الطلب: <strong>#<?php echo htmlspecialchars($order_id); ?></strong></p>
    <table>
        <thead>
            <tr>
                <th>اسم المنتج</th>
                <th>السعر</th>
                <th>الكمية</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($bill = $bills_result->fetch_assoc()): ?>
                <?php
                // جلب اسم المنتج بناءً على product_id
                $product_query = "SELECT product_name FROM products WHERE id = ?";
                $stmt_product = $conn->prepare($product_query);
                $stmt_product->bind_param("i", $bill['product_id']);
                $stmt_product->execute();
                $product_result = $stmt_product->get_result();
                $product = $product_result->fetch_assoc();
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                    <td><?php echo htmlspecialchars($bill['price']); ?>₪</td>
                    <td><?php echo htmlspecialchars($bill['quantity']); ?></td>
                    <td><?php echo htmlspecialchars($bill['total_price']); ?>₪</td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <div class="thank-you">
        شكراً لك على التسوق معنا! نتمنى أن نراك قريباً.
    </div>
    <a href="home_page.php">العودة للصفحة الرئيسية</a>
</div>

<?php require("footer.php"); ?>
</body>
</html>
