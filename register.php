<?php
session_start();
include 'database_connection.php'; // تأكد من أن لديك ملف الاتصال بقاعدة البيانات

// التحقق مما إذا تم إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // التحقق من تطابق كلمة المرور وتأكيدها
    if ($password !== $confirm_password) {
        $error_message = "كلمتا المرور غير متطابقتين";
    } else {
        // تشفير كلمة المرور قبل التخزين
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // التحقق من عدم وجود اسم المستخدم أو البريد الإلكتروني في قاعدة البيانات
        $check_query = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
        $check_result = $conn->query($check_query);

        if ($check_result->num_rows > 0) {
            $error_message = "اسم المستخدم أو البريد الإلكتروني موجود بالفعل";
        } else {
            // إدخال المستخدم الجديد في قاعدة البيانات
            $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

            if ($conn->query($sql) === TRUE) {
                // إعادة التوجيه إلى صفحة تسجيل الدخول بعد النجاح
                $_SESSION['success_message'] = "تم إنشاء الحساب بنجاح. يمكنك الآن تسجيل الدخول";
                header("Location: login.php");
                exit();
            } else {
                $error_message = "حدث خطأ أثناء إنشاء الحساب. حاول مرة أخرى";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h4 class="text-center mb-4">إنشاء حساب جديد</h4>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            <form method="post" action="register.php">
                <div class="mb-3">
                    <label for="usernameInput" class="form-label">اسم المستخدم</label>
                    <input type="text" class="form-control" id="usernameInput" name="username" placeholder="أدخل اسم المستخدم" required>
                </div>
                <div class="mb-3">
                    <label for="emailInput" class="form-label">البريد الإلكتروني</label>
                    <input type="email" class="form-control" id="emailInput" name="email" placeholder="أدخل البريد الإلكتروني" required>
                </div>
                <div class="mb-3">
                    <label for="passwordInput" class="form-label">كلمة المرور</label>
                    <input type="password" class="form-control" id="passwordInput" name="password" placeholder="********" required>
                </div>
                <div class="mb-3">
                    <label for="confirmPasswordInput" class="form-label">تأكيد كلمة المرور</label>
                    <input type="password" class="form-control" id="confirmPasswordInput" name="confirm_password" placeholder="********" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">إنشاء الحساب</button>
            </form>
        </div>
    </div>
</div>
<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
