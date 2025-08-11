<?php require("header.php");?>


<!DOCTYPE html>

<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خطأ - لا يوجد منتجات في السلة</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            direction: rtl;
            text-align: center;
            background-color: #f9f9f9;
            font-family: Arial, sans-serif;
        }
        .error-container {
            margin-top: 50px;
            padding: 20px;
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: 50px auto;
        }
        .error-message {
            font-size: 24px;
            color: #e74c3c;
            margin-bottom: 20px;
        }
        .return-button {
            background-color: #007bff;
            color: #ffffff;
            padding: 10px 20px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .return-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="error-container">
    <h1 class="error-message">لا يوجد منتجات في السلة</h1>
    <p>يجب إضافة منتج واحد على الأقل إلى السلة قبل إكمال الطلب.</p>
    <a href="home_page.php" class="return-button">العودة إلى التسوق</a>
</div>
<?php require("footer.php");?>
</body>
</html>
