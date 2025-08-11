<?php
session_start();
include 'database_connection.php';

$message = "";

// تحقق من وجود الرمز (token) في الرابط
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // تحقق من صحة الرمز وتاريخ انتهاء الصلاحية
    $sql = "SELECT email FROM password_resets WHERE token = ? AND expire_at > NOW()";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $email = $row['email'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // تحقق من أن كلمة المرور الجديدة قد تم إدخالها
            if (!empty($_POST['password']) && !empty($_POST['confirm_password'])) {
                $password = $_POST['password'];
                $confirm_password = $_POST['confirm_password'];

                if ($password === $confirm_password) {
                    // تشفير كلمة المرور الجديدة
                    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                    // تحديث كلمة المرور في جدول المستخدمين
                    $sql = "UPDATE users SET password = ? WHERE email = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ss", $hashed_password, $email);
                    $stmt->execute();

                    // حذف الرمز من جدول password_resets
                    $sql = "DELETE FROM password_resets WHERE email = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $email);
                    $stmt->execute();

                    $message = "تم تغير كلمة السر";
                } else {
                    $message = "كلمة السر غير متطابقة";
                }
            } else {
                $message = "الرجاء ملئ الخانات";
            }
        }
    } else {
        $message = "انتهت صلاحية التوكن يرجى اعادة المحاولة";
    }
} else {
    $message = "لا يوجد توكين موجود";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
	<style>
	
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

.container {
    background-color: #ffffff;
    width: 400px;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
}

h2 {
    margin-bottom: 20px;
    color: #333;
    font-size: 24px;
}

form label {
    font-size: 14px;
    color: #555;
    margin-bottom: 10px;
    display: block;
    text-align: left;
}

form input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
    box-sizing: border-box;
}

form button {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

form button:hover {
    background-color: #0056b3;
}

.alert {
    background-color: #f8d7da;
    color: #BFAD2F;
    padding: 10px;
    border: 1px solid #f5c2c7;
    border-radius: 5px;
    margin-bottom: 20px;
}

	
	</style>
</head>
<body>
    <div class="container">
        <h2>Reset Password</h2>
        <?php if (!empty($message)): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if (isset($email) && empty($message)): ?>
            <form action="reset_password.php?token=<?php echo $token; ?>" method="POST">
                <label for="password">New Password:</label>
                <input type="password" id="password" name="password" required>

                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>

                <button type="submit">Reset Password</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
