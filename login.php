<?php require("header.php");?>

<?php


session_start();
include 'database_connection.php'; // تأكد من أن لديك ملف الاتصال بقاعدة البيانات
if (!isset($_SESSION['user_id'])) {
    // إذا لم تكن هناك جلسة في PHP، تحقق من قاعدة البيانات
    $session_id = session_id();
    $query = "SELECT user_id FROM user_sessions WHERE session_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $session_data = $result->fetch_assoc();

    if ($session_data) {
        // استعادة معرف المستخدم إلى الجلسة
        $_SESSION['user_id'] = $session_data['user_id'];
        $_SESSION['session_id'] = $session_id;
    } else {
        // إذا لم يتم العثور على الجلسة في قاعدة البيانات، أعد توجيه المستخدم لتسجيل الدخول
       // header("Location: login.php");
       
    }
}

// التحقق مما إذا تم إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // استعلام التحقق من اسم المستخدم وكلمة المرور
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // استخراج البيانات من الجدول
        $row = $result->fetch_assoc();
        $dbPassword = $row["password"];

        // التحقق من مطابقة كلمة المرور
        if (password_verify($password, $dbPassword)) {
			
            $_SESSION["user"] = $row["id"];
            $_SESSION["username"] = $row["username"];
			echo $_SESSION["user"];
            header("Location: home_page.php");
            exit();
        } else {
            // رسالة الخطأ في حالة فشل التحقق من كلمة المرور
            $error_message = "اسم المستخدم أو كلمة المرور غير صحيحة";
        }
    } else {
        // رسالة الخطأ في حالة عدم العثور على المستخدم
        $error_message = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}


?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h4 class="text-center mb-4">تسجيل الدخول</h4>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            <form method="post" action="login.php">
                <div class="mb-3">
                    <label for="usernameInput" class="form-label">اسم المستخدم</label>
                    <input type="text" class="form-control" id="usernameInput" name="username" placeholder="أدخل اسم المستخدم" required>
                </div>
                <div class="mb-3">
                    <label for="passwordInput" class="form-label">كلمة المرور</label>
                    <input type="password" class="form-control" id="passwordInput" name="password" placeholder="********" required>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <a href="forgot_password.php" class="text-muted">نسيت كلمة المرور؟</a>
                    <a href="register.php" class="text-muted">إنشاء حساب جديد</a>
                </div>
                <input type="submit" class="btn btn-primary w-100" value="تسجيل الدخول">
            </form>
        </div>
    </div>
</div>
<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
	<?php require("footer.php");?>
</body>
</html>
