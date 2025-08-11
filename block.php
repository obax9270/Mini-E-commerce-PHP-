<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الحظر - Vasa Home</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }

        .ban-container {
            text-align: center;
            max-width: 500px;
            padding: 30px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .ban-container img {
            max-width: 100px;
            margin-bottom: 20px;
        }

        .ban-container h1 {
            font-size: 24px;
            color: #e63946;
            margin-bottom: 15px;
        }

        .ban-container p {
            font-size: 16px;
            color: #555;
            margin-bottom: 20px;
        }

        .ban-container a {
            display: inline-block;
            padding: 10px 20px;
            color: #fff;
            background-color: #007bff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .ban-container a:hover {
            background-color: #0056b3;
        }

        .ban-container .contact {
            margin-top: 15px;
            font-size: 14px;
            color: #777;
        }

        .ban-container .contact a {
            color: #e63946;
            text-decoration: none;
        }

        .ban-container .contact a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="ban-container">
        <img src="dashboard/images/ban_icon.png" alt="ممنوع" />
        <h1>لقد تم حظرك</h1>
        <p>عذرًا، لا يمكنك الوصول إلى هذا الموقع حاليًا. إذا كنت تعتقد أن هذا خطأ، يرجى التواصل مع الإدارة.</p>
        <a href="mailto:support@vasahome.com">اتصل بالإدارة</a>
        <div class="contact">
            أو تواصل معنا عبر الهاتف: <a href="tel:+123456789">+123456789</a>
        </div>
    </div>
</body>
</html>
