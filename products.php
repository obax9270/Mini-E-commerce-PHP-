<?php
session_start();
include 'database_connection.php';
include 'header.php'; // Include your header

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

// التحقق إذا كانت الصفحة تخص العروض أو جميع المنتجات
$is_offers_page = isset($_GET['offers']) && $_GET['offers'] == 'true';
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

if ($is_offers_page) {
    $page_title = "العروض";
    $product_query = "SELECT * FROM products WHERE is_offer = 1 AND stock > 0 AND old_price IS NOT NULL AND old_price > 0";
} elseif ($category_id > 0) {
    $category_query = "SELECT name FROM categories WHERE id = ?";
    $stmt_category = $conn->prepare($category_query);
    $stmt_category->bind_param("i", $category_id);
    $stmt_category->execute();
    $category_result = $stmt_category->get_result();
    $category = $category_result->fetch_assoc();

    if (!$category) {
        die("<p>القسم غير موجود.</p>");
    }

    $page_title = $category['name'];
    $product_query = "SELECT * FROM products WHERE category = ? AND stock > 0";
} else {
    $page_title = "كل المنتجات";
    $product_query = "SELECT * FROM products WHERE stock > 0";
}


$stmt = $conn->prepare($product_query);
if (isset($category['name'])) {
    $stmt->bind_param("s", $category['name']);
}
$stmt->execute();
$products = $stmt->get_result();


// حساب عدد العناصر في السلة
$item_count = 0;
if ($user) {
    $cart_query = "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = ?";
    $stmt_cart = $conn->prepare($cart_query);
    $stmt_cart->bind_param("i", $user);
    $stmt_cart->execute();
    $cart_result = $stmt_cart->get_result();
    $cart_row = $cart_result->fetch_assoc();
    $item_count = $cart_row['total_items']; // إذا لم يكن هناك منتجات، سيكون 0
}

// منطق إضافة المنتج إلى السلة مع التحقق من المخزون
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $product_name = $_POST['product_name'];
    $price = floatval($_POST['price']);
    $image = $_POST['image'];
	 $over_price = $_POST['over_price'];

    // جلب المخزون المتوفر للمنتج
    $stock_query = "SELECT stock FROM products WHERE id = ?";
    $stmt_stock = $conn->prepare($stock_query);
    $stmt_stock->bind_param("i", $product_id);
    $stmt_stock->execute();
    $stock_result = $stmt_stock->get_result();
    $stock_row = $stock_result->fetch_assoc();

    if ($stock_row) {
        $available_stock = intval($stock_row['stock']);

        // تحقق إذا كان المنتج موجودًا بالفعل في السلة
        $cart_query = "SELECT quantity FROM cart WHERE product_id = ? AND user_id = ?";
        $stmt_cart_check = $conn->prepare($cart_query);
        $stmt_cart_check->bind_param("ii", $product_id, $user);
        $stmt_cart_check->execute();
        $cart_result = $stmt_cart_check->get_result();

        if ($cart_result->num_rows > 0) {
            // إذا كان المنتج موجودًا في السلة
            $cart_row = $cart_result->fetch_assoc();
            $cart_quantity = intval($cart_row['quantity']);

            if ($cart_quantity + 1 > $available_stock) {
                echo "<script>alert('الكمية المطلوبة غير متوفرة. الكمية المتاحة: $available_stock');</script>";
            } else {
                $update_cart_query = "UPDATE cart SET quantity = quantity + 1 WHERE product_id = ? AND user_id = ?";
                $stmt_update_cart = $conn->prepare($update_cart_query);
                $stmt_update_cart->bind_param("ii", $product_id, $user);
                $stmt_update_cart->execute();
                echo "<script>alert('تم إضافة المنتج إلى السلة');</script>";
            }
        } else {
            // إذا لم يكن المنتج موجودًا في السلة
            if ($available_stock < 1) {
                echo "<script>alert('المنتج غير متوفر في المخزون.');</script>";
            } else {
                $add_to_cart_query = "INSERT INTO cart (user_id, product_id, product_name, price, quantity, image,over_price) VALUES (?, ?, ?, ?, 1, ?,?)";
                $stmt_add_to_cart = $conn->prepare($add_to_cart_query);
                $stmt_add_to_cart->bind_param("iisdsi", $user, $product_id, $product_name, $price, $image,$over_price);
                $stmt_add_to_cart->execute();
                echo "<script>alert('تم إضافة المنتج إلى السلة');</script>";
            }
        }
    } else {
        echo "<script>alert('المنتج غير موجود.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <title>منتجات - <?php echo htmlspecialchars($page_title); ?></title>
    <style>
		
		/* نافذة السلة */
.cart-modal {
    display: none; /* إخفاء السلة بشكل افتراضي */
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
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
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 28px;
    color: #aaa;
    cursor: pointer;
}

.close:hover {
    color: #e53e3e;
}

.cart-total {
    text-align: right;
    font-size: 18px;
    font-weight: bold;
    margin-top: 20px;
}

.checkout-button {
    background-color: #4CAF50;
    color: #fff;
    padding: 15px;
    font-size: 18px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    width: 100%;
    margin-top: 20px;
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
	
    .product-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        padding: 20px;
    }

    .product-item {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 15px;
        text-align: center;
        transition: transform 0.3s ease;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 250px;
        position: relative;
    }

    .product-item:hover {
        transform: scale(1.05);
    }

    .product-image {
        width: 100%;
        height: 150px;
        object-fit: contain;
        border-radius: 5px;
        margin-bottom: 10px;
    }

    .product-labels {
        display: flex;
        justify-content: space-around;
        margin-bottom: 10px;
    }

    .product-labels span {
        padding: 5px 10px;
        font-size: 12px;
        border-radius: 5px;
        color: white;
    }

    .label-new {
        background-color: green;
    }

    .label-offer {
        background-color: blue;
    }

    .label-monthly {
        background-color: yellow;
        color: black;
    }

    .label-low-stock {
        background-color: red;
    }

    .product-name {
        font-size: 16px;
        font-weight: bold;
        color: #333;
        margin: 10px 0;
    }

    .product-price {
        font-size: 18px;
        color: #e91e63;
        margin: 10px 0;
    }

    .old-price {
        text-decoration: line-through;
        color: #777;
        margin-right: 5px;
    }

    .add-to-cart {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .add-to-cart:hover {
        background-color: #45a049;
    }

    .rating {
        font-size: 14px;
        color: #FFD700;
        margin-bottom: 10px;
    }


		
		
		
		
		
		
		
        /* تنسيقات CSS */
        .product-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .product-item {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            transition: transform 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .product-item:hover {
            transform: scale(1.05);
        }
        .product-image {
            width: 100%;
            height: auto;
            max-height: 150px;
            object-fit: contain;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .product-name {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin: 10px 0;
        }
        .product-price {
            font-size: 18px;
            color: #e91e63;
            margin: 10px 0;
        }
        .old-price {
            text-decoration: line-through;
            color: #777;
            margin-right: 5px;
        }
        .add-to-cart {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .add-to-cart:hover {
            background-color: #45a049;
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

.badge {
    position: absolute;
    top: -5px;
    right: 5px;
    background-color: #e53e3e;
    color: #fff;
    font-size: 12px;
    padding: 3px 6px;
    border-radius: 50%;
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
<body style="direction: rtl;">

<div class="container">
    <h2 class="section-title"><?php echo htmlspecialchars($page_title); ?></h2>
    <?php if ($products && $products->num_rows > 0): ?>
        <div class="product-container">

            <?php while ($product = $products->fetch_assoc()): ?>
               <div class="product-item">
    <div class="product-labels">
    <?php if ($product['is_new']): ?>
        <span class="label-new">جديد</span>
    <?php endif; ?>
    <?php if ($product['old_price']): ?>
        <span class="label-offer">عرض</span>
    <?php endif; ?>
    <?php if ($product['popularity'] > 10): ?>
        <span class="label-monthly">الأشهر</span>
    <?php endif; ?>
    <?php if ($product['stock'] < 10): ?>
        <span class="label-low-stock">كمية قليلة</span>
    <?php endif; ?>
 
</div>

    <a href="product_details.php?product_id=<?php echo $product['id']; ?>">
        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>" class="product-image">
    </a>
    <p class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></p>
    <div class="product-price">
        <?php if (!empty($product['old_price'])): ?>
            <span class="old-price"><?php echo htmlspecialchars($product['old_price']); ?>₪</span>
        <?php endif; ?>
        <span><?php echo htmlspecialchars($product['price']); ?>₪</span>
    </div>
  <div class="rating">
    <?php
    $rating = intval($product['rating']); // الحصول على قيمة التقييم
    for ($i = 1; $i <= 5; $i++): ?>
        <?php if ($i <= $rating): ?>
            <span style="color: #FFD700;">★</span>
        <?php else: ?>
            <span style="color: #ddd;">★</span>
        <?php endif; ?>
    <?php endfor; ?>
    <span>(<?php echo htmlspecialchars($product['reviews']); ?>)</span>
</div>

    <form method="POST" action="add_to_cart.php">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <input type="hidden" name="product_name" value="<?php echo $product['product_name']; ?>">
        <input type="hidden" name="price" value="<?php echo $product['price']; ?>">
        <input type="hidden" name="image" value="<?php echo $product['image']; ?>">
		 <input type="hidden" name="over_price" value="<?php echo $product['over_price']; ?>">
        <button type="submit" name="add_to_cart" class="add-to-cart">إضافة إلى السلة</button>
    </form>
</div>

            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-center">لا توجد منتجات في هذه الفئة حالياً.</p>
    <?php endif; ?>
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


	<script>
	
function openCart() {
    document.getElementById("cart-modal").style.display = "flex";
    loadCartItems(); // تحميل محتويات السلة عند فتحها
}

function closeCart() {
    document.getElementById("cart-modal").style.display = "none";
	
	 window.location.href = "products.php";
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
	



<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>