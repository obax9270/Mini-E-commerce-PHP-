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

if (isset($_POST['add_to_cart'])) {
    if (empty($user)) { // تحقق من تسجيل الدخول
        echo "<script>alert('يرجى تسجيل الدخول لإضافة منتجات إلى السلة.'); window.location.href = 'login.php';</script>";
        exit(); // أوقف العملية إذا لم يكن المستخدم مسجلًا
    }

    $product_id = intval($_POST['product_ide']);
    $product_name = $_POST['product_name'];
    $price = floatval($_POST['price']);
    $image = $_POST['image'];
	 $over_price = $_POST['over_price'];

    // جلب كمية المخزون المتوفرة للمنتج
    $stock_query = "SELECT stock FROM products WHERE id = ?";
    $stmt = $conn->prepare($stock_query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stock_result = $stmt->get_result();
    $stock_row = $stock_result->fetch_assoc();

    if (!$stock_row) {
        echo "<script>alert('المنتج غير موجود.'); window.history.back();</script>";
        exit();
    }

    $available_stock = $stock_row['stock'];

    // التحقق مما إذا كان المنتج موجودًا في السلة
    $check_query = "SELECT quantity FROM cart WHERE product_id = ? AND user_id = ?";
    $stmt_check = $conn->prepare($check_query);
    $stmt_check->bind_param("ii", $product_id, $user);
    $stmt_check->execute();
    $check_result = $stmt_check->get_result();

    if ($check_result->num_rows > 0) {
        $cart_row = $check_result->fetch_assoc();
        $cart_quantity = $cart_row['quantity'];

        if ($cart_quantity + 1 > $available_stock) {
            echo "<script>alert('الكمية المطلوبة غير متوفرة. الكمية المتاحة: $available_stock'); window.history.back();</script>";
        } else {
            // تحديث الكمية في السلة
            $update_query = "UPDATE cart SET quantity = quantity + 1 WHERE product_id = ? AND user_id = ?";
            $stmt_update = $conn->prepare($update_query);
            $stmt_update->bind_param("ii", $product_id, $user);
            $stmt_update->execute();

            echo "<script>alert('$product_name تم وضعه في السلة'); window.history.back();</script>";
        }
    } else {
        if ($available_stock < 1) {
            echo "<script>alert('المنتج غير متوفر في المخزون.'); window.history.back();</script>";
        } else {
            // إضافة المنتج إلى السلة
            $insert_query = "INSERT INTO cart (user_id, product_id, product_name, price, quantity, image,over_price) VALUES (?, ?, ?, ?, 1, ?,?)";
            $stmt_insert = $conn->prepare($insert_query);
            $stmt_insert->bind_param("iisssi", $user, $product_id, $product_name, $price, $image,$over_price);
            $stmt_insert->execute();

            echo "<script>alert('$product_name تم وضعه في السلة'); window.history.back();</script>";
        }
    }
    exit();
}




$item_count = 0;

if ($user) {
    $query = "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $item_count = $row['total_items']; // إذا لم يكن هناك منتجات، سيكون 0
}



if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);

    // جلب بيانات المنتج
    $query = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        echo "المنتج غير موجود.";
        exit;
    }
} else {
    echo "لم يتم تحديد معرف المنتج.";
    exit;
}


$category = $product['category'];
$relatedProductsQuery = "SELECT * FROM products WHERE category = ? AND id != ? AND stock > 0";
$stmt = $conn->prepare($relatedProductsQuery);
$stmt->bind_param("si", $category, $product_id);
$stmt->execute();
$relatedProductsResult = $stmt->get_result();


?>

	
	
	
	
	
	
	
	
	<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <title>تفاصيل المنتج</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* إعدادات CSS */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f9f9f9;
        }
        .product-container {
            display: flex;
            align-items: flex-start;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            gap: 40px;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        .product-image {
            flex: 1;
            max-width: 50%;
            text-align: center;
        }
        .product-image img {
            width: 100%;
            max-width: 450px;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .product-info {
            flex: 1;
            max-width: 50%;
            text-align: right;
        }
        .product-name {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }
        .product-price {
            font-size: 26px;
            color: #e91e63;
            margin-bottom: 15px;
        }
        .product-description {
            font-size: 18px;
            line-height: 1.6;
            color: #555;
            margin-bottom: 20px;
        }
        .button-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .add-to-cart-btn, .view-cart-btn {
            background-color: #4CAF50;
            color: white;
            padding: 12px 30px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            text-align: center;
        }
        .add-to-cart-btn:hover {
            background-color: #45a049;
        }
        .view-cart-btn {
            background-color: #333;
        }
        .view-cart-btn:hover {
            background-color: #555;
        }
		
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
        /* الهيدر */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #c90a29;
            padding: 10px 20px;
        }
        .header .logo a {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            text-decoration: none;
        }
        .header .search-bar {
            flex: 1;
            display: flex;
            margin: 0 20px;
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
            background-color: #333;
            color: #fff;
            font-size: 16px;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
        }
        .header .navigation a {
            color: #333;
            text-decoration: none;
            font-weight: bold;
            margin-left: 10px;
        }
        /* الأزرار الجانبية */
        .sidebar {
            position: fixed;
            top: 20%;
            right: 0;
            display: flex;
            flex-direction: column;
            background-color: #4A5568;
            border-radius: 10px 0 0 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }
        .sidebar-item {
            padding: 20px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .sidebar-item i {
            font-size: 20px;
        }
        .sidebar-item:hover {
            background-color: #2D3748;
        }
        /* نافذة السلة */
        .cart-modal {
            display: none;
            position: fixed;
            z-index: 1001;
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
            max-width: 600px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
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
            color: #e53e3e;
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
            background-color: #45a049;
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
        .quantity-btn, .remove-btn {
            width: 25px;
            height: 25px;
            text-align: center;
            cursor: pointer;
            margin: 0 5px;
            background-color: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 18px;
            transition: background-color 0.3s ease, color 0.3s ease;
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
		
		.product-container {
    display: flex;
    align-items: flex-start;
    max-width: 1200px;
    margin: 20px auto;
    padding: 20px;
    gap: 40px;
    background-color: #ffffff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    flex-direction: row-reverse; /* يجعل الصورة على اليمين */
}

.product-image {
    flex: 1;
    max-width: 50%;
    text-align: center;
}

.product-image img {
    width: 100%;
    max-width: 450px;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.product-info {
    flex: 1;
    max-width: 50%;
    text-align: left;
}
        .product-name {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }
        .product-price {
            font-size: 26px;
            color: #e91e63;
            margin-bottom: 15px;
        }
        .product-description {
            font-size: 18px;
            line-height: 1.6;
            color: #555;
            margin-bottom: 20px;
        }
        .button-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
		#cart-items {
    max-height: 300px; /* تحديد أقصى ارتفاع لمنطقة العناصر */
    overflow-y: auto; /* إضافة شريط التمرير عند الحاجة */
    margin-bottom: 20px; /* مسافة بين العناصر وإجمالي السلة */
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

        .add-to-cart-btn, .view-cart-btn {
            background-color: #4CAF50;
            color: white;
            padding: 12px 30px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            text-align: center;
        }
        .add-to-cart-btn:hover {
            background-color: #45a049;
        }
        .view-cart-btn {
            background-color: #333;
        }
        .view-cart-btn:hover {
            background-color: #555;
        }
		
		.related-products {
    margin-top: 30px;
    text-align: center;
			
}

.related-products h2 {
    font-size: 24px;
    color: #333;
    margin-bottom: 15px;
}

.related-product-list {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    justify-content: center;
}

.related-product-item {
    width: 23%;
    background-color: #fff;
    padding: 15px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s;
}

.related-product-item:hover {
    transform: scale(1.05);
}

.related-product-item img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
}

.related-product-name {
    font-size: 18px;
    color: #333;
    margin-top: 10px;
    font-weight: bold;
}

.related-product-price {
    font-size: 16px;
    color: #e91e63;
    margin-top: 5px;
}

.old-price {
    text-decoration: line-through;
    color: #888;
    margin-right: 5px;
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
		
		@media (max-width: 480px) {
    .related-product-item {
        width: 100%; /* يجعل المنتج يعرض كاملاً على شاشات الجوال */
    }
}

        /* استجابة لشاشات الجوال */
        @media (max-width: 768px) {
			  .related-product-item {
        width: 45%; /* يجعل المنتج يستغل نصف العرض على الشاشات الصغيرة */
    }
            .product-container {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 15px;
            }
            .product-info {
                max-width: 100%;
                margin-top: 20px;
                text-align: center;
            }
            .product-image {
                max-width: 100%;
            }
			
				.email {
		
		margin-right: -50px;
		
		
	}
	
	.footer_logo {
		
		margin-right: -50px;
		
		
	}
        }

        /* استجابة لشاشات الجوال */
        @media (max-width: 768px) {
            .product-container {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 15px;
            }
            .product-info {
                max-width: 100%;
                margin-top: 20px;
            }
            .product-image {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
  
	
	
 <div class="product-container">
    <div class="product-image">
        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>">
    </div>
    <div class="product-info">
        <div class="product-name"><?= htmlspecialchars($product['product_name']) ?></div>
        <div class="product-price">
            <?php if (!empty($product['old_price'])): ?>
                <span class="old-price" style="text-decoration: line-through; color: #888;"><?= htmlspecialchars($product['old_price']) ?>₪</span>
            <?php endif; ?>
            <span class="current-price" style="font-weight: bold; color: #e91e63;"><?= htmlspecialchars($product['price']) ?>₪</span>
        </div>
        <div class="product-description"><?= nl2br(htmlspecialchars($product['description'])) ?></div>

        <div class="product-category">
            التصنيف: <?= htmlspecialchars($product['category']) ?>
        </div>
        

        <div class="button-container">
            <form method="POST" action="product_details.php">
                <input type="hidden" name="product_ide" value="<?= $product['id'] ?>">
                <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>">
                <input type="hidden" name="price" value="<?= htmlspecialchars($product['price']) ?>">
                <input type="hidden" name="image" value="<?= htmlspecialchars($product['image']) ?>">
				 <input type="hidden" name="over_price" value="<?= htmlspecialchars($product['over_price']) ?>">
                <button type="submit" name="add_to_cart" class="add-to-cart-btn" >إضافة إلى السلة</button>
            </form>
         
        </div>
    </div>
</div>

	
	
	
	
	
   <div class="sidebar">
        <div class="sidebar-item" onclick="openCart()">
            <i class="fas fa-shopping-cart"></i>
            <span class="badge"><?= $item_count ?></span>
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
	
	
<div class="related-products">
    <h2 style="text-align: center;">منتجات ذات صلة</h2>
    <div class="related-product-list">
        <?php while ($relatedProduct = $relatedProductsResult->fetch_assoc()): ?>
            <?php if ($relatedProduct['stock'] > 0): // عرض المنتجات المتوفرة فقط ?>
                <div class="related-product-item">
                    <a href="product_details.php?product_id=<?= $relatedProduct['id'] ?>">
                        <img src="<?= htmlspecialchars($relatedProduct['image']) ?>" alt="<?= htmlspecialchars($relatedProduct['product_name']) ?>" class="related-product-image">
                        <div class="related-product-name"><?= htmlspecialchars($relatedProduct['product_name']) ?></div>
                        <div class="related-product-price">
                            <?php if (!empty($relatedProduct['old_price'])): ?>
                                <span class="old-price"><?= htmlspecialchars($relatedProduct['old_price']) ?>₪</span>
                            <?php endif; ?>
                            <span class="current-price"><?= htmlspecialchars($relatedProduct['price']) ?>₪</span>
                        </div>
                    </a>
                </div>
            <?php endif; ?>
        <?php endwhile; ?>
    </div>
</div>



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
        function openCart() {
            
            document.getElementById("cart-modal").style.display = "flex";
            loadCartItems();
        }

        function closeCart() {
            document.getElementById("cart-modal").style.display = "none";
		window.location.href = "product_details.php?product_id=" + <?php echo $product_id;?>
        }

        function loadCartItems() {
            fetch('fetch_cart.php')
                .then(response => response.json())
                .then(data => {
                    const cartItemsContainer = document.getElementById("cart-items");
                    cartItemsContainer.innerHTML = "";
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
            loadCartItems(); // إعادة تحميل السلة بعد التحديث
        } else {
            alert("حدث خطأ أثناء تحديث الكمية: " + (data.error || "لم يتم تحديث الكمية"));
        }
    });
}

function removeItems(itemId) {
    let formData = new FormData();
    formData.append("id", itemId);

    fetch('remove_items.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadCartItems(); // إعادة تحميل السلة بعد الحذف
        } else {
            alert("حدث خطأ أثناء إزالة العنصر: " + (data.error || "لم يتم حذف العنصر"));
        }
    });
}
			
			
			function goToCheckout() {
    window.location.href = "check.php";
}


    </script>
	    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>


	

</html>
