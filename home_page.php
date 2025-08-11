<?php require("header.php");?>

<?php
session_start();
include 'database_connection.php';

// إذا لم يكن هناك مفتاح مستخدم مخزن في الجلسة
if (!isset($_SESSION['user'])) {
    // إنشاء مفتاح عشوائي مؤقت
    $temp_user_key = uniqid('user_', true);

    // حفظه في الجلسة
    $_SESSION['user'] = $temp_user_key;

    // تخزينه في قاعدة البيانات
    $query = "INSERT INTO users (username, created_at, status) VALUES (?, NOW(), 1)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $temp_user_key);
    $stmt->execute();
}



/*

// جلب تاريخ البداية للفترة التجريبية
$query = "SELECT trial_start_date, status2 FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();

if ($user_data) {
    $trial_start_date = $user_data['trial_start_date'];
    $status2 = $user_data['status2'];

    // إذا لم يكن للمستخدم تاريخ بداية للفترة التجريبية، يتم تعيينها الآن
    if (is_null($trial_start_date)) {
        $current_date = date('Y-m-d H:i:s');
        $update_query = "UPDATE users SET trial_start_date = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("si", $current_date, $user);
        $update_stmt->execute();
    } else {
        // التحقق مما إذا انتهت الفترة التجريبية
        $trial_end_date = date('Y-m-d H:i:s', strtotime($trial_start_date . ' +7 days'));
        $current_date = date('Y-m-d H:i:s');

        if ($current_date > $trial_end_date && $status2 == 0) { // إذا انتهت الفترة التجريبية والمستخدم غير مفعل
            header("Location: trial_expired.php"); // إعادة توجيه المستخدم
            exit();
        }
    }
} else {
   
}
*/
/*
$session_id = session_id();

// التحقق مما إذا كانت الجلسة موجودة في قاعدة البيانات
$query = "SELECT * FROM user_sessions WHERE user_id = ? AND session_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("is", $user, $session_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $insert_query = "INSERT INTO user_sessions (user_id, session_id, last_access) VALUES (?, ?, NOW())";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("is", $user, $session_id);
    $insert_stmt->execute();
} else {
    $update_query = "UPDATE user_sessions SET last_access = NOW() WHERE user_id = ? AND session_id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("is", $user, $session_id);
    $update_stmt->execute();
}

*/

// التحقق من حالة المستخدم
$query = "SELECT status FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($row['status'] == 0) {
        header("Location: block.php");
        exit();
    }
}

if (isset($_POST['add_to_cart'])) {
	if (!$user) {
    header("Location: login.php");
    exit();
}
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
 $over_price = $_POST['over_price'];
    // جلب المخزون المتاح للمنتج
    $stock_query = "SELECT stock FROM products WHERE id = ?";
    $stmt = $conn->prepare($stock_query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stock_row = $result->fetch_assoc();
    $available_stock = $stock_row['stock'];

    // التحقق مما إذا كان المنتج موجودًا بالفعل في السلة
    $check_query = "SELECT quantity FROM cart WHERE product_id = ? AND user_id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("ii", $product_id, $user);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $cart_row = $check_result->fetch_assoc();
        $cart_quantity = $cart_row['quantity'];

        // التحقق من أن الكمية الجديدة لا تتجاوز المخزون
        if ($cart_quantity + 1 > $available_stock) {
            $confirmation_message = "الكمية المطلوبة غير متوفرة. الكمية المتاحة: $available_stock";
        } else {
            $update_query = "UPDATE cart SET quantity = quantity + 1 WHERE product_id = ? AND user_id = ?";
            $update_stmt = $conn->prepare($update_query);
            $update_stmt->bind_param("ii", $product_id, $user);
            $update_stmt->execute();
            $confirmation_message = "$product_name تم وضعه في السلة";
        }
    } else {
        if ($available_stock < 1) {
            $confirmation_message = "المنتج غير متوفر.";
        } else {
			
            $insert_query = "INSERT INTO cart (user_id, product_id, product_name, price, quantity, image,over_price) VALUES (?, ?, ?, ?, 1, ?,?)";
            $insert_stmt = $conn->prepare($insert_query);
            $insert_stmt->bind_param("iisssi", $user, $product_id, $product_name, $price, $image,$over_price);
            $insert_stmt->execute();
            $confirmation_message = "$product_name تم وضعه في السلة";
        }
    }
}


// حساب عدد المنتجات في السلة
$item_count = 0;
$query = "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$item_count = $row['total_items']; // إذا لم يكن هناك منتجات، سيكون 0




?>



<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KQD7QNHH');</script>
<!-- End Google Tag Manager -->
  <title>Vaza Home | فازا هوم - أفضل المنتجات المنزلية بجودة عالية</title>
    <meta name="description" content="مرحبًا بكم في فازا هوم (Vaza Home, Vasa Home)، وجهتكم الأولى للحصول على منتجات منزلية عالية الجودة بأسعار تنافسية. اكتشف أفضل العروض والتشكيلات الآن!">
  <meta name="keywords" content="Vaza Home, Vasa Home, فازا هوم, منتجات منزلية, تسوق منزلي">
 
   <!-- إضافة البيانات المنظمة -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "فازا هوم",
      "url": "https://vazaps.com",
      "description": "فازا هوم هو موقع متخصص في المنتجات المنزلية."
    }
    </script>

	    <link rel="icon" href="images/logo/logo.jpeg" type="image/x-icon">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="styles.css">
	<style>
	
	/* تنسيقات عامة */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
    direction: rtl;
}

body {
    overflow-x: hidden;
}

/* الشريط العلوي */
.header {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 10px 20px;
    background-color: #c90a29;
}
		/* الشريط الجانبي */
.sidebar {
    position: fixed;
    top: 50%;
    right: 0;
    transform: translateY(-50%);
    display: flex;
    flex-direction: column;
    background-color: #4A5568;
    border-radius: 10px 0 0 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    z-index: 1000;
}

.sidebar-item {
    position: relative;
    padding: 20px;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.sidebar-item:last-child {
    border-bottom: none;
}

.sidebar-item:hover {
    background-color: #2D3748;
}

.sidebar-item i {
    font-size: 20px;
}

/* الشارة الحمراء */
.badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background-color: #e53e3e;
    color: #fff;
    font-size: 12px;
    padding: 3px 6px;
    border-radius: 50%;
}


@media (min-width: 768px) {
    .header {
        flex-direction: row;
        justify-content: space-between;
    }
}

.header .logo a {
    font-size: 24px;
    font-weight: bold;
    color: #333;
    text-decoration: none;
}

.header .search-bar {
    width: 100%;
    display: flex;
    margin: 10px 0;
}

@media (min-width: 768px) {
    .header .search-bar {
        flex: 1;
        margin: 0 30px;
    }
}

.header .search-bar input[type="text"] {
    width: 100%;
    padding: 8px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px 0 0 5px;
}

.header .search-bar button {
    padding: 8px 15px;
    border: none;
    background-color: #333;
    color: #fff;
    font-size: 16px;
    border-radius: 0 5px 5px 0;
    cursor: pointer;
}

.header .navigation {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
}

.header .navigation a {
    color: #333;
    text-decoration: none;
    font-weight: bold;
}

/* شريط التنقل للأقسام */
.category-nav {
    background-color: #f5f5f5;
    padding: 10px 0;
    border-bottom: 1px solid #ddd;
}

.category-nav ul {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    list-style-type: none;
    gap: 15px;
    padding: 0;
}

.category-nav ul li {
    display: inline;
}

.category-nav ul li a {
    color: #333;
    text-decoration: none;
    font-size: 16px;
    padding: 5px 10px;
}

.category-nav ul li a:hover {
    background-color: #ddd;
    border-radius: 5px;
}

/* الشبكة الخاصة بعرض التصنيفات */
.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
    padding: 20px;
    background-color: #f9f9f9;
}

.category-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 20px;
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 10px;
    transition: transform 0.3s ease, background-color 0.3s ease;
    cursor: pointer; /* يظهر مؤشر اليد عند تمرير الماوس */
}


.category-item:hover {
    transform: scale(1.05);
    background-color: #f0f0f0;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
}

.category-item img {
    width: 80px;
    height: 80px;
    margin-bottom: 10px;
    transition: transform 0.3s ease;
}

.category-item:hover img {
    transform: scale(1.1);
}

.category-item p {
    font-weight: bold;
    font-size: 14px;
    color: #333;
}
/* شريط التمرير */
.slider {
    position: relative;
    width: 100%;
    max-width: 1000px;
    margin: auto;
    overflow: hidden;
}

.slides {
    display: flex;
    transition: transform 0.5s ease-in-out;
}

.slide {
    min-width: 100%;
    box-sizing: border-box;
}

.slide img {
    width: 100%;
    height: auto;
}

/* تنسيقات نقاط التنقل */
.navigation-dots {
    text-align: center;
    position: absolute;
    bottom: 10px;
    width: 100%;
}

.dot {
    height: 12px;
    width: 12px;
    margin: 0 5px;
    background-color: #bbb;
    border-radius: 50%;
    display: inline-block;
    cursor: pointer;
}

.dot.active {
    background-color: #ff0000; /* اللون الأحمر للنقطة النشطة */
}
		
		
		.slider {
    position: relative;
    width: 100%; /* اجعل العرض 100% ليغطي العرض الكامل */
    max-width: 100%; /* تأكد من عدم وجود حد أقصى للعرض */
    overflow: hidden;
}

.slides2 {
    display: flex;
    transition: transform 0.5s ease-in-out;
    width: 100%;
}

.slide2 {
    min-width: 100%; /* تأكد من أن كل شريحة تغطي العرض بالكامل */
    box-sizing: border-box;
}

.slide2 img {
    width: 100%; /* اجعل الصور تغطي العرض بالكامل */
    height: auto; /* للحفاظ على نسبة العرض إلى الارتفاع للصورة */
}

		
/* قسم المنتجات */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); /* تعديل حجم العناصر هنا */
    gap: 20px;
    padding: 20px;
}
		/* تنسيق النقاط */
.dot2 {
    height: 12px;
    width: 12px;
    margin: 0 5px;
    background-color: #bbb;
    border-radius: 50%;
    display: inline-block;
    cursor: pointer;
}
		/* تنسيق حاوية النقاط لتكون في المنتصف */
.navigation-dots2 {
    display: flex;
    justify-content: center; /* يجعل النقاط في المنتصف */
    align-items: center;
    margin-top: 10px;
}


/* تنسيق النقطة النشطة */
.dot2.active {
    background-color: red; /* اللون الأحمر للنقطة النشطة */
}



.product-item {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
}
		
		.product-item img {
    width: 100%;
    height: auto;
    max-height: 150px; /* تحديد أقصى ارتفاع للصورة */
    object-fit: contain; /* ضبط الصورة لتتناسب مع الحاوية */
}

.badges {
    display: flex;
    gap: 5px;
    justify-content: flex-start;
    margin-bottom: 10px;
}

.badge {
    padding: 3px 8px;
    font-size: 10px;
    border-radius: 3px;
    color: #fff;
    font-weight: bold;
}

.badge.new {
    background-color: #4CAF50; /* لون الشارة "جديد" */
}

.badge.offer {
    background-color: #2196F3; /* لون الشارة "عرض" */
}

.badge.popular {
    background-color: #FFEB3B; /* لون الشارة "الأشهر" */
    color: #333;
}

.badge.limited {
    background-color: #F44336; /* لون الشارة "كمية قليلة" */
}


.product-item:hover {
    transform: scale(1.05);
}

.product-item .badge {
    position: absolute;
    top: 10px;
    left: 10px;
    padding: 5px 10px;
    color: #fff;
    font-size: 12px;
    border-radius: 3px;
    margin-bottom: 5px;
}

.badge.new {
    background-color: #4CAF50; /* لون الشارة "جديد" */
}

.badge.offer {
    background-color: #2196F3; /* لون الشارة "عرض" */
}

.badge.popular {
    background-color: #FFEB3B; /* لون الشارة "الأشهر" */
    color: #333; /* لون النص */
}

.badge.limited {
    background-color: #F44336; /* لون الشارة "كمية قليلة" */
}

.product-image {
    width: 100%;
    height: auto;
    border-radius: 5px;
    margin-bottom: 10px;
}

.product-rating {
    margin: 10px 0;
    font-size: 14px;
    color: #FFD700;
}

.star {
    font-size: 16px;
    color: #FFD700;
}

.product-name {
    font-size: 16px;
    font-weight: bold;
    color: #333;
    margin: 10px 0;
}

.product-price {
    font-size: 18px;
    font-weight: bold;
    color: #e91e63;
    margin: 10px 0;
}
		/* تنسيق المراجعات بجانب التقييم */
.reviews {
    font-size: 12px;
    color: #777;
    margin-left: 5px;
}

.old-price {
    font-size: 14px;
    text-decoration: line-through;
    color: #777;
    margin-right: 5px;
}

.add-to-cart {
    background-color: #333;
    color: #fff;
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    margin-top: auto; /* يدفع الزر إلى أسفل البطاقة */
    width: 90%; /* اجعل عرض الزر 90% من عرض البطاقة */
    align-self: center; /* محاذاة الزر في المنتصف */
    transition: background-color 0.3s ease;
}

.add-to-cart:hover {
    background-color: #555;
}

/* تنسيق المراجعات بجانب التقييم */
.reviews {
    font-size: 12px;
    color: #777;
    margin-left: 5px;
}

.section-title {
    font-size: 20px;
    font-weight: bold;
    color: #333;
    text-align: right; /* لمحاذاة النص إلى اليمين */
    position: relative;
    padding-bottom: 5px;
	margin-right: 25px;
}

.section-title::after {
    content: '';
    position: absolute;
    right: 0; /* لجعل الخط يبدأ من اليمين */
    bottom: 0;
    width: 30px; /* طول الخط */
    height: 2px; /* سماكة الخط */
    background-color: #e91e63; /* لون الخط */
}
.product-item .badge {
    position: relative;
    display: inline-block;
    padding: 5px 10px;
    color: #fff;
    font-size: 12px;
    border-radius: 3px;
    margin-bottom: 5px;
}

.badge.new {
	margin-bottom: 20px;
    background-color: #4CAF50; /* لون الشارة "جديد" */
}

.badge.offer {
	margin-bottom: 20px;
    background-color: #2196F3; /* لون الشارة "عرض" */
}

.badge.popular {
	margin-bottom: 20px;
    background-color: #FFEB3B; /* لون الشارة "الأشهر" */
    color: #333; /* لون النص */
}

.badge.limited {
	margin-bottom: 20px;
    background-color: #F44336; /* لون الشارة "كمية قليلة" */
}
		
		
		.cart-message {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 10px 20px;
    background-color: #4CAF50;
    color: #fff;
    font-size: 16px;
    border-radius: 5px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0.3s ease;
    z-index: 1000;
}

.cart-message.show {
    opacity: 1;
    visibility: visible;
}

.user-icon {
    position: relative;
    font-size: 20px;
}

.user-icon::after {
    content: "";
    position: absolute;
    top: 10px; /* موقع الشحطة بالنسبة للأيقونة */
    left: -2px; /* التعديل حسب مكان الشحطة */
    width: 30px; /* طول الشحطة */
    height: 2px; /* سماكة الشحطة */
    background-color: #e53e3e; /* لون الشحطة */
    transform: rotate(-45deg); /* زاوية الشحطة */
}
.cart-modal {
    display: none; /* إخفاء السلة بشكل افتراضي */
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    overflow: auto;
    justify-content: center;
    align-items: center;
}


.cart-content {
    background-color: #fff;
    padding: 30px;
    border-radius: 15px;
    width: 90%;
    max-width: 600px; /* عرض السلة */
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3); /* إضافة ظل جميل */
    position: relative;
}

.close {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    position: absolute;
    top: 15px;
    right: 20px;
    transition: color 0.3s ease;
}
.close:hover {
    color: #e53e3e; /* تغيير لون زر الإغلاق عند التمرير */
}


.cart-total {
    text-align: right;
    font-size: 18px;
    font-weight: bold;
    color: #333;
    margin-top: 20px;
}
.checkout-button {
    background-color: #4CAF50;
    color: white;
    padding: 15px;
    font-size: 18px;
    border: none;
    cursor: pointer;
    border-radius: 10px;
    width: 100%;
    margin-top: 20px;
    transition: background-color 0.3s ease;
}
		
		.checkout-button:hover {
    background-color: #45a049; /* لون جديد عند التمرير */
}

.cart-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #ddd;
}

.cart-item img {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
}

.cart-item-name {
    flex: 1;
    padding: 0 15px;
    font-size: 16px;
    color: #333;
}

.cart-item-controls {
    display: flex;
    align-items: center;
}

		.quantity-btn:hover, .remove-btn:hover {
    background-color: #e53e3e;
    color: #fff;
}

.quantity-value {
    font-size: 16px;
    font-weight: bold;
    padding: 0 10px;
    color: #333;
}

		
		.cart-item-price {
    font-size: 16px;
    color: #333;
}

.quantity-btn {
    width: 25px;
    height: 25px;
    text-align: center;
    cursor: pointer;
    margin: 0 5px;
}
		
		
		/* إعدادات التنقل الأساسية */
.category-nav {
    position: relative;
}

/* إعدادات زر القائمة */
.category-nav .menu-icon {
    display: none; /* إخفاء الأيقونة في الشاشة الكبيرة */
    font-size: 20px; /* حجم الخط */
    cursor: pointer;
    position: fixed; /* جعله ثابتًا في أعلى الصفحة */
    right: 20px; /* ضبط الموقع على الجهة اليمنى */
    top: 5px; /* تحريك الزر للأعلى */
    color: #fff; /* لون النص */
    background-color: #000; /* لون الخلفية */
    padding: 8px; /* حجم الحافة */
    border-radius: 5px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.3); /* ظل لإبراز الزر */
    transition: background-color 0.3s ease;
    z-index: 1001; /* تأكد من بقاء الزر فوق باقي العناصر */
}

		
/* خلفية التداخل */
.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); /* لون شفاف للتداخل */
    display: none; /* إخفاء التداخل */
    z-index: 1000;
}

.overlay.active {
    display: block; /* إظهار التداخل عند تفعيل القائمة */
}


.category-nav .menu-icon:hover {
    background-color: #333; /* تغيير اللون عند التمرير */
}
		
		
		.footer {
    background-color: #f9f9f9;
    display: flex;
    justify-content: space-around;
    padding: 20px;
    border-top: 1px solid #ddd;
}

.footer-section {
    width: 25%;
}

.footer-section h4 {
    font-size: 18px;
    color: #333;
    margin-bottom: 15px;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 10px;
}

.footer-section ul li a {
    color: #333;
    text-decoration: none;
    font-size: 14px;
}

.footer-section ul li a:hover {
    color: #ff6600;
}

.social-icons a {
    font-size: 24px;
    margin-right: 10px;
    color: #333;
    text-decoration: none;
}

.social-icons a:hover {
    color: #ff6600;
}

.footer-bottom {
    text-align: center;
    padding: 15px;
    background-color: #333;
    color: #fff;
    font-size: 14px;
}

.footer-bottom p {
    margin: 0;
}


/* شاشة الجوال */
@media (max-width: 768px) {
    .category-nav .menu-icon {
        display: block; /* عرض الأيقونة في شاشة الجوال */
    }
}


.category-nav .navbar-list {
    display: flex;
    list-style: none;
    flex-direction: row; /* عرض القائمة أفقياً على الشاشات الكبيرة */
    padding: 0;
    margin: 0;
}
		
		

.category-nav .navbar-list li {
    margin: 0 10px;
}

.category-nav .navbar-list a {
    text-decoration: none;
    color: #000;
}
		
		.category-nav .navbar-list.active {
    right: 0; /* إظهار القائمة عند تنشيطها */
}

/* شاشة الجوال */
@media (max-width: 768px) {
    .category-nav .menu-icon {
        display: block; /* عرض الأيقونة في شاشة الجوال */
    }

     .category-nav .navbar-list {
        position: fixed;
        top: 0;
        right: -250px; /* إخفاء القائمة خارج الشاشة */
        width: 250px;
        height: 100%;
        background-color: #fff;
        flex-direction: column;
        align-items: flex-start;
        padding-top: 20px;
        box-shadow: -5px 0 5px rgba(0, 0, 0, 0.5);
        transition: right 0.3s ease;
        z-index: 1001;
    }

    .category-nav .navbar-list li {
        margin: 15px;
    }

    .category-nav .navbar-list.active {
        right: 0; /* إظهار القائمة عند تنشيطها */
    }
}
		
		
	#cart-items {
    max-height: 300px; /* تحديد أقصى ارتفاع لمنطقة العناصر */
    overflow-y: auto; /* إضافة شريط التمرير عند الحاجة */
    margin-bottom: 20px; /* مسافة بين العناصر وإجمالي السلة */
}
		
		
		
		.sidebar-logo {
    display: none;
}
		
		
		.product-item a {
			
			
			text-decoration: none;
		}

.add-to-cart {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.add-to-cart:hover {
    background-color: #45a049;
}


/* إظهار الشعار فقط على شاشات الهواتف */
@media (max-width: 768px) {
	.email {
		
		margin-right: -50px;
		
		
	}
	
	.footer_logo {
		
		margin-right: -50px;
		
		
	}
    .sidebar-logo {
        display: block;
        width: 100%;
        text-align: center;
        padding: 20px 0;
        border-bottom: 1px solid #ddd; /* خط سفلي للفصل بين الشعار والقائمة */
    }

    .sidebar-logo .logo {
        max-width: 150px; /* حجم الشعار */
        height: auto;
    }
	
	
	 .cart-item {
        flex-direction: column; /* جعل العناصر عمودية */
        align-items: flex-start;
    }

    .cart-item-controls {
        width: 100%;
        justify-content: space-between;
        margin-top: 10px; /* مسافة بين التحكم والسعر */
    }

    .cart-item-price {
        margin-top: 10px;
        font-size: 14px; /* تصغير الخط قليلاً للشاشة الصغيرة */
        color: #333;
        text-align: left; /* لمحاذاة السعر إلى اليسار */
    }
}

/* استجابة لشاشات الجوال */
@media (max-width: 480px) {
	
	
    .header {
        padding: 5px 10px;
    }

    .header .logo a {
        font-size: 20px;
    }

    .header .search-bar input[type="text"] {
        font-size: 14px;
        padding: 6px;
    }

    .header .search-bar button {
        padding: 6px 10px;
        font-size: 14px;
    }

    .category-nav ul li a {
        font-size: 14px;
        padding: 5px 8px;
    }

    .category-item p {
        font-size: 12px;
    }
}

.cart-item-controls {
    display: flex;
    align-items: center;
    gap: 5px;
}

.quantity-btn, .remove-btn {
    width: 30px;
    height: 30px;
    background-color: #f0f0f0;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 18px;
    cursor: pointer;
    transition: background-color 0.3s ease, color 0.3s ease;
}

.quantity-btn:hover, .remove-btn:hover {
    background-color: #e53e3e;
    color: #fff;
}

.quantity-value {
    font-size: 18px;
    font-weight: bold;
    padding: 0 10px;
}
.out-of-stock {
    color: red;
    font-size: 14px;
    font-weight: bold;
}
.slider {
    position: relative;
    width: 100%; /* عرض السلايدر يغطي الشاشة */
    max-width: 1000px; /* أقصى عرض للسلايدر */
    height: 200px; /* ارتفاع ثابت للسلايدر */
    overflow: hidden;
    margin: auto;
}

.slides img {
    width: 100%;
    height: 200px; /* جعل الصورة تملأ ارتفاع السلايدر */
    object-fit: cover; /* التحكم بطريقة عرض الصورة */
    object-position: center; /* تمركز الصورة */
}



.bottom-navbar {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background-color: #c90a29;
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 10px 0;
    box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.2);
    z-index: 1000;
}

.navbar-item {
    text-align: center;
    color: #fff;
    font-size: 14px;
}

.navbar-item a {
    text-decoration: none;
    color: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.navbar-item i {
    font-size: 20px;
    margin-bottom: 5px;
}



.badge2 {
  
   
    left: 700px;
    background-color: #ff5722;
    color: #fff;
    font-size: 12px;
    padding: 3px 6px;
    border-radius: 50%;
    z-index: 10;
    font-weight: bold;
    min-width: 20px;
    text-align: center;
}

	
	</style>
	
	
</head>
<body>
    <!-- الشريط العلوي -->
  

    <!-- العروض الرئيسية -->
<!-- شريط التنقل -->
	
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KQD7QNHH"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

	
<!-- Overlay 

<div class="overlay" onclick="toggleMenu()"></div>


<nav class="category-nav">
    <span class="menu-icon" onclick="toggleMenu()">☰</span> 
    <ul class="navbar-list">
      
       
        <?php
      //  $navbar_query = "SELECT * FROM navbar";
       // $navbar_result = $conn->query($navbar_query);

     //   while ($row = $navbar_result->fetch_assoc()) {
      //      echo "<li><a href='{$row['link']}'>{$row['name']}</a></li>";
      //  }
        ?>
    </ul>
</nav>
-->



	
	
	
<!-- شريط تمرير الصور -->
<div class="slider">
    <div class="slides">
        <?php
        // جلب الشرائح من قاعدة البيانات
        $slider_query = "SELECT * FROM header_slider limit 3";
        $slider_result = $conn->query($slider_query);

        if ($slider_result->num_rows > 0) {
            $index = 0;
            while ($row = $slider_result->fetch_assoc()) {
                echo "<div class='slide'>";
                echo "<img src='{$row['image_path']}' alt='{$row['alt_text']}'>";
                echo "</div>";
                $index++;
            }
        } else {
            echo "<p>لا توجد شرائح لعرضها</p>";
        }
        ?>
    </div>
    <!-- نقاط التنقل -->
    <div class="navigation-dots">
        <?php
        for ($i = 0; $i < $slider_result->num_rows; $i++) {
            echo "<span class='dot' onclick='currentSlide($i)'></span>";
        }
        ?>
    </div>
</div>

	
<script>
// كود JavaScript لتغيير الشريحة كل 5 ثواني وتحديث النقاط
let currentIndex = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
const totalSlides = slides.length;

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.style.display = i === index ? 'block' : 'none';
    });
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
    });
}

function nextSlide() {
    currentIndex = (currentIndex + 1) % totalSlides;
    showSlide(currentIndex);
}

function currentSlide(index) {
    currentIndex = index;
    showSlide(currentIndex);
}

setInterval(nextSlide, 5000); // تغيير الشريحة كل 5 ثواني
showSlide(currentIndex); // عرض الشريحة الأولى
</script>
	
	
	

<section class="category-grid">
    <?php
    // جلب التصنيفات من قاعدة البيانات
    $categories_query = "SELECT * FROM categories";
    $categories_result = $conn->query($categories_query);

    // عرض كل تصنيف على حدة
    while ($row = $categories_result->fetch_assoc()) {
        echo "<div class='category-item'>";
        echo "<a href='products.php?category_id={$row['id']}'>"; // رابط التصنيف باستخدام معرف الفئة
        echo "<img src='{$row['image']}' alt='{$row['name']}'>"; // صورة التصنيف
        echo "<p>{$row['name']}</p>"; // اسم التصنيف
        echo "</a>";
        echo "</div>";
    }

    // إضافة عنصر خاص بالعروض
    echo "<div class='category-item'>";
    echo "<a href='products.php?offers=true'>"; // رابط لعرض المنتجات التي عليها عروض
    echo "<img src='images/sections/1.png' alt='العروض'>"; // صورة خاصة بالعروض (يمكنك تخصيصها)
    echo "<p>العروض</p>"; // نص "العروض" يظهر أسفل الصورة
    echo "</a>";
    echo "</div>";
	
	    // إضافة عنصر خاص بالعروض
    echo "<div class='category-item'>";
    echo "<a href='products.php?category_id=00'>"; // رابط لعرض المنتجات التي عليها عروض
    echo "<img src='images/sections/1.png' alt='جميع المنتجات'>"; // صورة خاصة بالعروض (يمكنك تخصيصها)
    echo "<p>جميع المنتجات</p>"; // نص "العروض" يظهر أسفل الصورة
    echo "</a>";
    echo "</div>";
	
    ?>
</section>

	
	
	<?php
// دالة لعرض المنتجات بناءً على الفئة
function display_products_by_category($conn, $category_id) {
    // جلب اسم الفئة
    $category_name_query = "SELECT name FROM categories WHERE id = $category_id";
    $category_name_result = $conn->query($category_name_query);
    $category_name = "";

    if ($category_name_result->num_rows > 0) {
        $category_row = $category_name_result->fetch_assoc();
        $category_name = $category_row['name'];
    }

    echo "<div class='section-title'>$category_name</div>";

    // جلب المنتجات من الفئة المحددة
    $product_query = "SELECT * FROM products WHERE category = '$category_name' AND stock > 0 LIMIT 6";

    $product_result = $conn->query($product_query);

    echo "<section class='product-grid'>";

    if ($product_result->num_rows > 0) {
        while ($row = $product_result->fetch_assoc()) {
            echo "<div class='product-item'>";
echo "<a href='product_details.php?product_id={$row['id']}'>";
            // الشارات
            echo "<div class='badges'>";
            if ($row['is_new']) echo "<span class='badge new'>جديد</span>";
            if ($row['old_price']) echo "<span class='badge offer'>عرض</span>";
            if ($row['popularity']>10) echo "<span class='badge popular'>الأشهر</span>";
            if ($row['stock']<10) echo "<span class='badge limited'>كمية قليلة</span>";
            echo "</div>";

            // صورة المنتج
            echo "<img src='{$row['image']}' alt='{$row['product_name']}' class='product-image'>";

            // التقييم وعدد المراجعات
            echo "<div class='product-rating'>";
            for ($i = 0; $i < 5; $i++) {
                echo $i < $row['rating'] ? "<span class='star filled'>★</span>" : "<span class='star'>☆</span>";
            }
            echo "<span class='reviews'> ({$row['reviews']})</span></div>";

            // اسم المنتج
            echo "<p class='product-name'>{$row['product_name']}</p>";

            // السعر والسعر القديم
            echo "<div class='product-price'>";
            if ($row['old_price']) echo "<span class='old-price'>{$row['old_price']}₪</span>";
            echo "<span class='current-price'>{$row['price']}₪</span></div>";

            echo "<form method='POST' action='home_page.php'>
                    <input type='hidden' name='product_id' value='{$row['id']}'>
                    <input type='hidden' name='product_name' value='{$row['product_name']}'>
                    <input type='hidden' name='price' value='{$row['price']}'>
					<input type='hidden' name='image' value='{$row['image']}'>
					<input type='hidden' name='over_price' value='{$row['over_price']}'>";

            // زر الإضافة إلى السلة
           if ($row['stock'] > 0) {
    echo "<button type='submit' name='add_to_cart' class='add-to-cart' onclick='addToCart(\"{$row['product_name']}\")'>إضافة إلى السلة</button>";
} else {
    echo "<span class='out-of-stock'>غير متوفر</span>";
}


            echo "<div id='cart-message' class='cart-message'>
                    <span id='cart-message-text'></span>
                  </div>";
    echo "</a>";
            echo "</form>";    
            echo "</div>";
        }
    } else {
        echo "<p>لا توجد منتجات لعرضها</p>";
    }

    echo "</section>";
}
?>

<!-- استدعاء دالة عرض المنتجات لقسمين مختلفين -->
<?php
display_products_by_category($conn, 2); // عرض منتجات القسم الذي يحمل المعرف 2
display_products_by_category($conn, 4); // عرض منتجات القسم الذي يحمل المعرف 4
?>

<div class="slider" style="height: 400px; width:100%">
    <div class="slides2"style="height: 400px; width:100%" >
        <?php
        // جلب آخر 3 شرائح فقط من قاعدة البيانات
        $slider_query = "SELECT * FROM header_slider ORDER BY id DESC LIMIT 3";
        $slider_result = $conn->query($slider_query);

        if ($slider_result->num_rows > 0) {
            $slides = [];
            while ($row = $slider_result->fetch_assoc()) {
                $slides[] = $row; // تخزين الشرائح في مصفوفة مؤقتة
            }

            // عرض الشرائح بترتيب عكسي لعرض الأحدث أولاً
            foreach (array_reverse($slides) as $slide) {
                echo "<div class='slide2'>";
                echo "<img src='{$slide['image_path']}' alt='{$slide['alt_text']}'>";
                echo "</div>";
            }
        } else {
            echo "<p>لا توجد شرائح لعرضها</p>";
        }
        ?>
    </div>
    <!-- نقاط التنقل -->
    <div class="navigation-dots2">
        <?php
        for ($i = 0; $i < min($slider_result->num_rows, 3); $i++) {
            echo "<span class='dot2' onclick='currentSlide2($i)'></span>";
        }
        ?>
    </div>
</div>
	
	
	<div class="sidebar">
     <div class="sidebar-item" onclick="openCart()">
        <i class="fas fa-shopping-cart"></i>
     <span class="badge"><?= $item_count ?></span>
    </div>

   
   <div class="sidebar-item">
	   <?php 
	   
	   if(empty($user))
			{
				echo"<a href='login.php'> <i class='fas fa-user'></i></a>";
				
				
			}
			else
			{
					echo"<a href='index.php'><i class='fas fa-user user-icon'></i></a>";
				
			}
	   
	   ?>
    
</div>

</div>

	<div id="cart-modal" class="cart-modal">
    <div class="cart-content">
        <span class="close" onclick="closeCart()">&times;</span>
        <h2>سلة المشتريات</h2>
        <div id="cart-items"></div>
        <div class="cart-total">
            <p>المجموع: <span id="total-price">0</span>₪</p>
        </div>
        <button class="checkout-button" onclick="goToCheckout()">إتمام الشراء</button>
    </div>
</div>

<?php
 // عرض منتجات القسم الذي يحمل المعرف 2
display_products_by_category($conn, 3);
	display_products_by_category($conn, 5);// عرض منتجات القسم الذي يحمل المعرف 4
?>


<!-- الشريط السفلي -->
<div class="bottom-navbar">
    <div class="navbar-item">
        <a href="home_page.php">
            <i class="fas fa-home"></i>
            <span>الرئيسية</span>
        </a>
    </div>
   <div class="navbar-item" onclick="openCart()">
        <i class="fas fa-shopping-cart"></i>
         <span class="badge2"><?= $item_count ?></span> 
        <span>سلة المشتريات</span>

    </div>
    <div class="navbar-item">
        <a href="invoices.php">
            <i class="fas fa-file-invoice"></i>
            <span>الفواتير</span>
        </a>
    </div>

</div>

	
	<?php require("footer.php");?>

<script>
	// تعيين السنة الحالية في العنصر الذي يحمل المعرف "year"
document.getElementById("year").textContent = new Date().getFullYear();

	
// متغيرات شريط التمرير الجديد
let currentIndex2 = 0;
const slides2 = document.querySelectorAll('.slide2');
const dots2 = document.querySelectorAll('.dot2');
const totalSlides2 = slides2.length;

function showSlide2(index) {
    slides2.forEach((slide, i) => {
        slide.style.display = i === index ? 'block' : 'none';
    });
    dots2.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
    });
}

function nextSlide2() {
    currentIndex2 = (currentIndex2 + 1) % totalSlides2;
    showSlide2(currentIndex2);
}

function currentSlide2(index) {
    currentIndex2 = index;
    showSlide2(currentIndex2);
}

// تغيير الشريحة كل 5 ثوانٍ
setInterval(nextSlide2, 5000); 
showSlide2(currentIndex2); // عرض الشريحة الأولى عند التحميل
</script>

	

<script>
        // تعريف الرسالة من PHP
        const confirmationMessage = "<?php echo $confirmation_message; ?>";

        if (confirmationMessage) {
            document.getElementById('cart-message-text').textContent = confirmationMessage;
            const cartMessage = document.getElementById('cart-message');
            cartMessage.classList.add('show');

            // إخفاء الرسالة بعد 5 ثوانٍ
            setTimeout(() => {
                cartMessage.classList.remove('show');
            }, 5000);
        }
    </script>

	<script>
	
function openCart() {
    document.getElementById("cart-modal").style.display = "flex";
    loadCartItems(); // تحميل محتويات السلة عند فتحها
}

function closeCart() {
    document.getElementById("cart-modal").style.display = "none";
	
	 window.location.href = "home_page.php";
}

	
	</script>
<script>
	
	function loadCartItems() {
    fetch('fetch_cart.php')
        .then(response => response.json())
        .then(data => {
            const cartItemsContainer = document.getElementById("cart-items");
            cartItemsContainer.innerHTML = ""; // تفريغ المحتوى الحالي
            data.cart_items.forEach(item => {
                const cartItem = document.createElement("div");
                cartItem.classList.add("cart-item");
                cartItem.innerHTML = `
                    <img src="${item.image}" alt="${item.product_name}">
                    <div class="cart-item-name">${item.product_name}</div>
                 <div class="cart-item-controls">
    <button class="quantity-btn" onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
    <span class="quantity-value">${item.quantity}</span>
    <button class="quantity-btn" onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
    <button class="remove-btn" onclick="removeItems(${item.id})">🗑️</button>
</div>

                    <div class="cart-item-price">${item.price}₪</div>
                `;
                cartItemsContainer.appendChild(cartItem);
            });
            document.getElementById("total-price").textContent = data.total_price;
        });
}





	
	
	</script>
	
	
	
	<script>
	
function updateQuantity(itemId, newQuantity) {
    if (newQuantity < 1) return; // منع الكمية من أن تصبح أقل من 1

    let formData = new FormData();
    formData.append("id", itemId);
    formData.append("quantity", newQuantity);

    fetch('update_quantity.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadCartItems(); // تحديث السلة إذا كان التحديث ناجحًا
        } else if (!data.stock_available) {
            alert("الكمية المطلوبة غير متوفرة. الكمية المتاحة: " + data.available_stock);
        } else {
            alert("حدث خطأ أثناء تحديث الكمية.");
        }
    });
}




function removeItems(itemId) {
    let formData = new FormData();
    formData.append("id", itemId);

    console.log("Attempting to delete item with ID:", itemId); // طباعة للتحقق

    fetch('remove_items.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log("Response from remove_item.php:", data); // طباعة للتحقق من الاستجابة
        if (data.success) {
            loadCartItems(); // إعادة تحميل السلة بعد الحذف
        } else {
            alert("حدث خطأ أثناء إزالة العنصر: " + (data.error || "لم يتم حذف العنصر"));
        }
    });
}


function toggleMenu() {
    document.querySelector('.navbar-list').classList.toggle('active');
    document.querySelector('.overlay').classList.toggle('active');
}

function goToCheckout() {
    window.location.href = "check.php";
}


	</script>
	




</body>
</html>
