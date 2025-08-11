<?php
session_start();
include 'database_connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // تأكد من أنك قمت بتثبيت PHPMailer عبر Composer

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    // تحقق من وجود البريد الإلكتروني
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $message = "فشل في إعداد الاستعلام: " . $conn->error;
    } else {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $token = bin2hex(random_bytes(50));
// إنشاء كائن DateTime
$current_time = new DateTime();

// إنشاء فترة زمنية لإضافة ساعتين
$interval = new DateInterval('PT2H'); // PT2H تعني ساعتين

// إضافة الفترة الزمنية إلى الوقت الحالي
$current_time->add($interval);
			
			$expire = $current_time->format('Y-m-d H:i:s');
           // $expire = date("Y-m-d H:i:s", strtotime('+1 hour'));

            // حفظ الرمز في قاعدة البيانات
            $sql = "INSERT INTO password_resets (email, token, expire_at) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $message = "فشل في إعداد الاستعلام: " . $conn->error;
            } else {
                $stmt->bind_param("sss", $email, $token, $expire);
                $stmt->execute();

                // إعداد PHPMailer
                $mail = new PHPMailer(true);

                try {
                    // إعدادات الخادم
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com'; // خادم SMTP الخاص بـ Gmail
                    $mail->SMTPAuth = true;
                    $mail->Username = 'obax.ps@gmail.com'; // بريدك الإلكتروني
                    $mail->Password = 'eaue oghj iroi ohtc'; // كلمة مرور التطبيق (App Password)
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    // إعدادات البريد
                    $mail->setFrom('obax.ps@gmail.com', 'Vasa Home');
                    $mail->addAddress($email); // البريد المستلم

                    $reset_link = "http://192.168.88.5:81/juva/reset_password.php?token=$token";

                    $mail->isHTML(true);
                    $mail->Subject = 'Password Reset Request';
                    $mail->Body = "انقر على الرابط أدناه لإعادة تعيين كلمة المرور الخاصة بك:<br><a href='$reset_link'>$reset_link</a>";

                    $mail->send();
                    $message = "لقد تم إرسال رابط إعادة التعيين إلى بريدك الإلكتروني.";
                } catch (Exception $e) {
                    $message = "لم يتم إرسال الرسالة. خطأ في البريد: {$mail->ErrorInfo}";
                }
            }
        } else {
            $message = "لم يتم العثور على البريد الإلكتروني.";
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>هل نسيت كلمة السر</title>
    <link rel="stylesheet" href="style.css">
	<style>
	
	/* تنسيق للجسم */
body {
    font-family: Arial, sans-serif;
    background-color: #f0f4f8;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* الحاوية الرئيسية */
.container {
    background-color: #ffffff;
    width: 400px;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
}

/* العنوان */
.container h2 {
    margin-bottom: 20px;
    color: #333;
    font-size: 24px;
}

/* رسائل التنبيه */
.alert {
    background-color: #f8d7da;
    color: #CB880D;
    padding: 10px;
    border: 1px solid #f5c2c7;
    border-radius: 5px;
    margin-bottom: 20px;
}

/* الحقول */
.container form label {
    font-size: 14px;
    color: #555;
    margin-bottom: 10px;
    display: block;
    text-align: left;
}

.container form input[type="email"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
    box-sizing: border-box;
}

/* الزر */
.container form button {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

.container form button:hover {
    background-color: #0056b3;
}

	
	</style>
</head>
<body>
    <div class="container">
        <h2>هل نسيت كلمة السر</h2>
        <?php if (!empty($message)): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>
        <form action="send_reset_email.php" method="POST">
            <label for="email">أدخل بريدك الإلكتروني:</label>
            <input type="email" id="email" name="email" placeholder="example@domain.com" required>
            <button type="submit">إرسال رابط إعادة الضبط</button>
        </form>
    </div>
</body>
</html>
