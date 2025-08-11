<?php
require("header.php");
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

// إعداد البيانات لجلب معلومات الطلب من قاعدة البيانات إذا لزم الأمر
// ثم يمكنك عرض المعلومات أو استخدامها مع بوابة الدفع الإلكتروني
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>الدفع الإلكتروني</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            text-align: center;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .container h1 {
            color: #333;
        }
        .container p {
            font-size: 18px;
            color: #333;
        }
        .payment-form {
            margin-top: 20px;
        }
        .payment-form input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .submit-button {
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            width: 100%;
        }
        .submit-button:hover {
            background-color: #45a049;
        }
        .secure-message {
            margin-top: 20px;
            font-size: 14px;
            color: #555;
        }
        .secure-message i {
            color: #4CAF50;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>إتمام الدفع الإلكتروني</h1>
    <p>يرجى إدخال تفاصيل الدفع الخاصة بك لإكمال الطلب.</p>
    <form action="process_payment.php" method="POST" class="payment-form">
        <input type="text" name="card_number" placeholder="رقم البطاقة" required>
        <input type="text" name="expiry_date" placeholder="تاريخ الانتهاء (MM/YY)" required>
        <input type="text" name="cvv" placeholder="رمز CVV" required>
        <input type="hidden" name="order_id" value="<?php echo $_SESSION['order_id']; ?>">
        <button type="submit" class="submit-button">دفع الآن</button>
    </form>
    <p class="secure-message"><i class="fas fa-lock"></i> الدفع آمن ومشفر باستخدام أعلى معايير الأمان.</p>
</div>
<?php require("footer.php");?>
</body>
</html>
