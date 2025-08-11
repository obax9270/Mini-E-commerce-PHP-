<?php 
require("header.php");
session_start();
include 'database_connection.php';
/*
ini_set('display_errors', 1);
error_reporting(E_ALL);
*/
// التحقق من تسجيل دخول المستخدم
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user"];


// التحقق من وجود shipping_area في الطلب
if (isset($_POST['shipping_area'])) {
    $shipping_area = $_POST['shipping_area'];
} else {
    $shipping_area = null; // أو قيمة افتراضية
}

// تحقق من وجود منتجات في السلة
$cart_check_query = "SELECT COUNT(*) AS product_count FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($cart_check_query);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row['product_count'] <= 0) {
    // إذا لم يكن هناك منتجات، أعِد التوجيه إلى صفحة السلة مع رسالة خطأ
    $_SESSION['error_message'] = "يجب أن يكون هناك منتج واحد على الأقل في السلة لإكمال الطلب.";
    header("Location: cart_error.php");
    exit();
}




if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['check'])) {
    
     $recaptcha_secret = "6LfV55kqAAAAAEa8DGWFChe_iQFxt3zHGVf8eqoW";
    $recaptcha_response = $_POST['g-recaptcha-response'];

    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$recaptcha_secret&response=$recaptcha_response");
    $response_data = json_decode($response);

    if (!$response_data->success) {
  
   echo ';
  <div class="alert alert-danger" role="alert">
يرجى التأكد من أنك لست روبوت.
</div>
       ';
     
    }
else {
    
    

    

   
    
    $phone = $_POST['phone'];
    $country = $_POST['country'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $village = $_POST['village'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postal_code = $_POST['postal_code'];
    $shipping_area = $_POST['shipping_area'];
    $payment_method = $_POST['payment_method'];
	
	
	
if (isset($_POST['selected_address']) && $_POST['selected_address'] !== 'new') {
	$contact_id = $_POST['selected_address'];



	
} else {
    // إذا اختار المستخدم إدخال عنوان جديد
    $stmt = $conn->prepare("INSERT INTO contacts (phone, country, first_name, last_name, village, address, city, postal_code, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $phone, $country, $first_name, $last_name, $village, $address, $city, $postal_code, $user_id);
    if ($stmt->execute()) {
        $contact_id = $stmt->insert_id;
    } else {
        echo "Error: " . $stmt->error;
        exit();
    }
    $stmt->close();
}


	
	
	/*
	    // إدخال معلومات الاتصال في جدول contacts
    $stmt = $conn->prepare("INSERT INTO contacts (phone, country, first_name, last_name, village, address, city, postal_code, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssi", $phone, $country, $first_name, $last_name, $village, $address, $city, $postal_code, $user_id);
    if ($stmt->execute()) {
        $contact_id = $stmt->insert_id; // الحصول على معرف الاتصال الذي تم إدخاله
    } else {
        echo "Error: " . $stmt->error;
        exit();
    }
    $stmt->close();
	
	
	*/
	
	
	
	
    
    // التحقق من الكميات في السلة مقابل المخزون المتاح
    $cart_items = $conn->query("SELECT * FROM cart WHERE user_id = '$user_id'");
    while ($item = $cart_items->fetch_assoc()) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];

        // جلب المخزون المتاح للمنتج
        $stock_check_query = "SELECT stock FROM products WHERE id = ?";
        $stmt = $conn->prepare($stock_check_query);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $stock_result = $stmt->get_result();
        $stock_row = $stock_result->fetch_assoc();
        $available_stock = $stock_row['stock'];

        // التحقق من توافر الكمية المطلوبة
        if ($quantity > $available_stock) {
            $_SESSION['error_message'] = "الكمية المطلوبة من المنتج {$item['product_name']} غير متوفرة. الكمية المتاحة: $available_stock.";
            header("Location: cart_error2.php");
            exit();
        }
    }


	
	
	
	
	

    // حساب تكلفة الشحن
    $base_shipping_cost = 0;
    $additional_shipping_cost = 0;
    $has_default_shipping = false;

    // تحديد تكلفة الشحن الأساسية بناءً على منطقة الشحن
    if ($shipping_area == "west bank") {
        $base_shipping_cost = 20;
    } elseif ($shipping_area == "jerusalem") {
        $base_shipping_cost = 30;
    } elseif ($shipping_area == "palestine occupied") {
        $base_shipping_cost = 70;
    }

    // جلب جميع المنتجات في السلة
    $cart_items = $conn->query("SELECT * FROM cart WHERE user_id = '$user_id'");

    while ($item = $cart_items->fetch_assoc()) {
        if ($item['over_price'] == 1) {
            $additional_shipping_cost += 40 * $item['quantity']; // حساب تكلفة الشحن الإضافي
        } elseif ($item['over_price'] == 0) {
            $has_default_shipping = true; // التحقق من وجود منتج بتكلفة شحن افتراضية
        }
    }

    // حساب إجمالي الشحن
    $total_shipping_cost = $additional_shipping_cost;

    // إذا كان هناك منتجات بـ `over_price = 0`، أضف تكلفة الشحن الافتراضية
    if ($has_default_shipping) {
        $total_shipping_cost += $base_shipping_cost;
    }

    // حساب المجموع الكلي للسلة
    $total_amount = 0;
    $cart_items->data_seek(0); // إعادة المؤشر لبداية النتائج
    while ($item = $cart_items->fetch_assoc()) {
        $price = $item['price'];
        $quantity = $item['quantity'];
        $total_amount += $price * $quantity;
    }
    $total_amount += $total_shipping_cost;

    // إدخال بيانات الطلب في جدول orders
    $stmt = $conn->prepare("INSERT INTO orders (contact_id, total_amount, shipping_area, shipping_cost, payment_method, status, created_at, user_id) VALUES (?, ?, ?, ?, ?, 'pending', NOW(), ?)");
    $stmt->bind_param("iisdss", $contact_id, $total_amount, $shipping_area, $total_shipping_cost, $payment_method, $user_id);
    if ($stmt->execute()) {
        $order_id = $stmt->insert_id; // الحصول على معرف الطلب
        $_SESSION['order_id'] = $order_id; // حفظ معرف الطلب في السيشن
    } else {
        echo "Error: " . $stmt->error;
        exit();
    }
    $stmt->close();

    // نقل بيانات السلة إلى جدول items_order وربطها بالطلب
    $cart_items->data_seek(0); // إعادة المؤشر لبداية النتائج
    while ($item = $cart_items->fetch_assoc()) {
        // إدخال البيانات في جدول items_order
        $stmt = $conn->prepare("INSERT INTO items_order (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt->execute();

        // إدخال نفس البيانات في جدول bills مع user_id
        $stmt = $conn->prepare("INSERT INTO bills (order_id, user_id, product_id, quantity, price, total_price) VALUES (?, ?, ?, ?, ?, ?)");
        $total_price = $item['quantity'] * $item['price']; // حساب المجموع الإجمالي
        $stmt->bind_param("isidid", $order_id, $user_id, $item['product_id'], $item['quantity'], $item['price'], $total_price);
        $stmt->execute();
    }
    $stmt->close();

    // خصم الكميات من المخزون في جدول المنتجات
    $cart_items->data_seek(0); // إعادة المؤشر إلى بداية نتائج السلة
    while ($item = $cart_items->fetch_assoc()) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];

        // تحديث الكمية في المخزون
        $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        $stmt->bind_param("iii", $quantity, $product_id, $quantity);
        $stmt->execute();

        // التحقق مما إذا كانت الكمية المطلوبة غير متوفرة
        if ($stmt->affected_rows == 0) {
            // إعادة التوجيه إلى صفحة الخطأ إذا لم تكن الكمية كافية
            $_SESSION['error_message'] = "الكمية المطلوبة من المنتج رقم $product_id غير متوفرة.";
            header("Location: cart_error.php");
            exit();
        }
    }

    // حذف السلة بعد إتمام الطلب
    $conn->query("DELETE FROM cart WHERE user_id = '$user_id'");

    // توجيه المستخدم إلى الصفحة المناسبة بناءً على طريقة الدفع
    if ($payment_method === 'visa') {
        header("Location: electronic_payment.php"); // صفحة الدفع الإلكتروني
    } else {
        header("Location: status.php"); // صفحة الحالة
    }
    exit();
}
}

?>





<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحة إتمام الطلب</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            direction: rtl;
            text-align: right;
        }
        .checkout-container {
            margin-top: 20px;
        }
        .total-summary {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .order-summary img {
            width: 50px;
        }
        .order-summary {
            margin-bottom: 20px;
        }
        .strikethrough {
            text-decoration: line-through;
            color: #888;
        }
		
		.total-summary {
    margin-bottom: 20px; /* إضافة مسافة أسفل ملخص الطلب */
}

.saved-addresses {
    border: 1px solid #ddd; /* حدود خفيفة */
    padding: 15px; /* مسافة داخلية */
    border-radius: 5px; /* زوايا مستديرة */
    background-color: #f9f9f9; /* لون خلفية لطيف */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* ظل خفيف */
}

		
		.address-scroll {
    max-height: 500px; /* تحديد أقصى ارتفاع مع إمكانية التمرير */
    overflow-y: auto; /* تمكين التمرير العمودي */
    border: 1px solid #ddd; /* إضافة حدود خفيفة */
    padding: 10px; /* إضافة مسافة داخلية */
    background-color: #f9f9f9; /* لون خلفية لطيف */
    border-radius: 5px; /* زوايا مستديرة */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* ظل خفيف لإبراز العنصر */
}

.form-check {
    margin-bottom: 10px; /* مسافة بين كل خيار */
    padding: 10px; /* مسافة داخلية */
    border: 1px solid #ccc; /* حدود خفيفة */
    border-radius: 5px; /* زوايا مستديرة */
    background-color: #fff; /* لون خلفية أبيض */
    transition: background-color 0.3s ease, box-shadow 0.3s ease; /* تأثير عند التفاعل */
}

.form-check:hover {
    background-color: #f0f0f0; /* تغيير لون الخلفية عند التمرير */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15); /* زيادة الظل عند التمرير */
}

.form-check-input {
    margin-top: 5px; /* مسافة بسيطة بين النص وزر التحديد */
    margin-left: 10px; /* مسافة على اليمين (للنصوص العربية) */
    transform: scale(1.2); /* تكبير زر التحديد قليلاً */
    cursor: pointer; /* تغيير مؤشر الفأرة عند التمرير */
}

.form-check-label {
    font-size: 14px; /* حجم النص */
    font-weight: 500; /* وزن النص */
    cursor: pointer; /* تغيير مؤشر الفأرة عند التمرير */
    color: #333; /* لون النص */
}

.form-check-label:hover {
    color: #007bff; /* تغيير لون النص عند التمرير */
}

    </style>
</head>
<body>
	<form action="check.php" method="post">
<div class="container checkout-container">
    <div class="row">
        <div class="col-md-6">
            <div class="total-summary">
                <h5 class="mb-4">ملخص الطلب</h5>

                <?php 
                $total = 0;
                $cart_query = "SELECT * FROM cart WHERE user_id='$user_id'";
                $cart_result = $conn->query($cart_query);

                $additional_shipping_cost = 0;
                $has_default_shipping = false;

                if ($cart_result->num_rows > 0) {
                    while ($cart_item = $cart_result->fetch_assoc()) {
                        $quantity = $cart_item["quantity"];
                        $price = $cart_item["price"];
                        $over_price = $cart_item["over_price"];
                        $offer = isset($cart_item["is_offer"]) ? $cart_item["is_offer"] : 0;

                        // حساب الشحن الإضافي
                        if ($over_price == 1) {
                            $additional_shipping_cost += 40 * $quantity;
                        } elseif ($over_price == 0) {
                            $has_default_shipping = true;
                        }

                        if ($offer) {
                            $offerPrice = $price - ($price * $offer / 100);
                            $item_total = $offerPrice * $quantity;
                            echo "<div class='order-summary mb-3'>
                                    <img src='{$cart_item["image"]}' alt='{$cart_item["product_name"]}'>
                                    <span>{$cart_item["product_name"]} (x$quantity)</span>
                                    <span class='strikethrough'>₪ {$price}</span> 
                                    <span>₪ {$offerPrice}</span>
                                    <span class='float-left'>المجموع: ₪ {$item_total}</span>
                                  </div>";
                        } else {
                            $item_total = $price * $quantity;
                            echo "<div class='order-summary mb-3'>
                                    <img src='{$cart_item["image"]}' alt='{$cart_item["product_name"]}'>
                                    <span>{$cart_item["product_name"]} (x$quantity)</span>
                                    <span>₪ {$price}</span>
                                    <span class='float-left'>المجموع: ₪ {$item_total}</span>
                                  </div>";
                        }
                        $total += $item_total;
                    }
                }

                // حساب تكلفة الشحن الأساسية
                $base_shipping_cost = 0;
                if ($shipping_area == "west bank") {
                    $base_shipping_cost = 20;
                } elseif ($shipping_area == "jerusalem") {
                    $base_shipping_cost = 30;
                } elseif ($shipping_area == "palestine occupied") {
                    $base_shipping_cost = 70;
                }

                // إجمالي تكلفة الشحن
                $total_shipping_cost = $additional_shipping_cost;
                if ($has_default_shipping) {
                    $total_shipping_cost += $base_shipping_cost;
                }
                ?>

                <hr>
                <div class="order-summary mb-3">
                    <span>المجموع الفرعي</span>
                    <span class="float-left">₪ <span id="subtotal"><?php echo $total; ?></span></span>
                </div>
                <div class="order-summary mb-3">
                    <span>الشحن</span>
                    <span class="float-left">₪ <span id="shipping-cost"><?php echo $total_shipping_cost; ?></span></span>
                </div>
                <hr>
                <div class="order-summary mb-3">
                    <strong>المجموع</strong>
                    <strong class="float-left">₪ <span id="total-cost"><?php echo $total + $total_shipping_cost; ?></span></strong>
                </div>
            </div>
			
			<!-- قسم العناوين المحفوظة -->
 <!-- قسم العناوين المحفوظة --> 
    <div class="saved-addresses">
        <h5 class="mb-4">العناوين المحفوظة</h5>
        <div class="address-scroll">
			
            <!-- خيار أضف عنوانًا جديدًا -->
            <div class="form-check">
            <input class="form-check-input" type="radio" name="selected_address" id="new_address" value="new" checked>
            <label class="form-check-label" for="new_address">أضف عنوانًا جديدًا</label>
        </div>

            <?php 
            $addresses_query = "SELECT * FROM contacts WHERE user_id = ?";
            $stmt = $conn->prepare($addresses_query);
            $stmt->bind_param("s", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($address = $result->fetch_assoc()) {
                    $address_id = $address['id'];
                    $full_address = "{$address['first_name']} {$address['last_name']} - {$address['address']}, {$address['city']} ({$address['phone']})";
                    echo "<div class='form-check'>
                        <input class='form-check-input' type='radio' name='selected_address' id='address_$address_id' value='$address_id'>
                        <label class='form-check-label' for='address_$address_id'>$full_address</label>
                    </div>";
                }
            } else {
                echo "<p>لا توجد عناوين محفوظة.</p>";
            }
            ?>
        </div>
    </div>
			
        </div>

		
		
		

        <div class="col-md-6" id="new-address-section" >
            <h5 class="mb-4">معلومات الاتصال</h5>
           
                <div class="form-group">
                    <label for="phone">رقم الهاتف</label>
                    <input type="number" class="form-control" id="phone" name="phone" placeholder="+972 05* *** ****" required>
                </div>
                <div class="form-group">
                    <label for="country">الدولة</label>
                    <select class="form-control" id="country" name="country" required>
                        <option value="">إختر الدولة</option>
                        <option value="Palestine">فلسطين</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="first_name">الاسم الأول (بالعربي)</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">الاسم الأخير (بالعربي)</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" required>
                </div>
                <div class="form-group">
                    <label for="village">القرية / المخيم / المنطقة</label>
                    <input type="text" class="form-control" id="village" name="village" required>
                </div>
                <div class="form-group">
                    <label for="address">العنوان بالتفصيل</label>
                    <input type="text" class="form-control" id="address" name="address" required>
                </div>
                <div class="form-group">
                    <label for="city">المدينة</label>
                    <input type="text" class="form-control" id="city" name="city" required>
                </div>
                <div class="form-group">
                    <label for="postal_code">الرمز البريدي (يمكنك تركه فارغ)</label>
                    <input type="text" class="form-control" id="postal_code" name="postal_code">
                </div>
                <h5 class="mb-4">الدفع</h5>
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash" checked>
                        <label class="form-check-label" for="cash">الدفع عند الاستلام (كاش)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="visa" value="visa">
                        <label class="form-check-label" for="visa">الدفع عبر فيزا</label>
                    </div>
                </div>
             
         
        </div>
		
		
		
		
		
    </div>
	   <div id="shipping-area-section">
                    <h5 class="mb-4">منطقة الشحن</h5>
                    <div class="form-check">
                        <input class="form-check-input shipping-option" type="radio" name="shipping_area" value="west bank" required>
                        <label class="form-check-label">كافة مناطق الضفة (₪ 20)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input shipping-option" type="radio" name="shipping_area" value="jerusalem">
                        <label class="form-check-label">القدس (₪ 30)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input shipping-option" type="radio" name="shipping_area" value="palestine occupied">
                        <label class="form-check-label">الداخل المحتل (₪ 70)</label>
                    </div>
                </div>
                <!-- reCAPTCHA -->
<div class="g-recaptcha" data-sitekey="6LfV55kqAAAAAETFm6VGEgoR243xJFaKcU8yj5xt" required></div>
<div id="response-message" style="margin-top: 10px; color: red;"></div>
	    <button type="submit" name="check" class="btn btn-primary btn-block mt-4">إكمال الطلب</button>

</div>
   </form>
   




<script>
document.querySelectorAll('.shipping-option').forEach(function (el) {
    el.addEventListener('change', function () {
        // تكلفة الشحن الافتراضية بناءً على المنطقة
        var baseShippingCost = 0;
        if (this.value === 'west bank') {
            baseShippingCost = 20;
        } else if (this.value === 'jerusalem') {
            baseShippingCost = 30;
        } else if (this.value === 'palestine occupied') {
            baseShippingCost = 70;
        }

        // الشحن الإضافي للمنتجات
        var additionalShippingCost = <?php echo $additional_shipping_cost; ?>;

        // التحقق من وجود منتجات بشحن افتراضي
        var hasDefaultShipping = <?php echo $has_default_shipping ? 'true' : 'false'; ?>;

        // إجمالي الشحن
        var totalShippingCost = additionalShippingCost;
        if (hasDefaultShipping) {
            totalShippingCost += baseShippingCost;
        }

        // تحديث واجهة المستخدم
        document.getElementById('shipping-cost').textContent = totalShippingCost.toFixed(2);
        var subtotal = parseFloat(document.getElementById('subtotal').textContent);
        document.getElementById('total-cost').textContent = (subtotal + totalShippingCost).toFixed(2);
    });
});

</script>
	
	
	<script>
		
	/*	
document.addEventListener("DOMContentLoaded", function () {
    const newAddressSection = document.getElementById('new-address-section');
    newAddressSection.style.display = 'block'; // عرض النموذج افتراضيًا

    document.querySelectorAll('input[name="selected_address"]').forEach(function (input) {
        input.addEventListener('change', function () {
            if (this.value === 'new') {
                newAddressSection.style.display = 'block'; // عرض النموذج
            } else {
                newAddressSection.style.display = 'none'; // إخفاء النموذج
            }
        });
    });
});
*/

		
		

document.addEventListener("DOMContentLoaded", function () {
    const newAddressSection = document.getElementById('new-address-section');
    const requiredFields = newAddressSection.querySelectorAll("[required]");

    // عند التحميل، إذا كان "أضف عنوانًا جديدًا" محدد، تفعيل الحقول
    document.querySelectorAll('input[name="selected_address"]').forEach(function (input) {
        input.addEventListener('change', function () {
            if (this.value === 'new') {
                // عرض النموذج وتفعيل required
                newAddressSection.style.display = 'block';
                requiredFields.forEach(field => field.setAttribute('required', 'true'));
            } else {
                // إخفاء النموذج وتعطيل required
                newAddressSection.style.display = 'none';
                requiredFields.forEach(field => field.removeAttribute('required'));
            }
        });
    });
});




</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // قائمة القرى والمدن المؤهلة لشحن مجاني
        const salfitAreas = [
            "سلفيت", "بديا", "سرطا", "قراوة بني حسان", "مسحا",
            "الزاوية", "دير بلوط", "رافات", "ديراستيا",
            "كفل حارس", "حارس"
        ];

        const cityInput = document.getElementById("city");
        const villageInput = document.getElementById("village");
        const shippingCostField = document.getElementById("shipping-cost");
        const totalCostField = document.getElementById("total-cost");
        const subtotalField = document.getElementById("subtotal");

        // وظيفة تحديث تكلفة الشحن
        function updateShippingCost() {
            const cityValue = cityInput.value.trim();
            const villageValue = villageInput.value.trim();
            let isFreeShipping = false;

            // التحقق إذا كانت المدينة أو القرية ضمن قائمة المناطق المؤهلة
            if (salfitAreas.includes(cityValue) || salfitAreas.includes(villageValue)) {
                isFreeShipping = true;
            }

            // تحديث تكلفة الشحن
            if (isFreeShipping) {
                shippingCostField.textContent = "0"; // التوصيل مجاني
                const subtotal = parseFloat(subtotalField.textContent);
                totalCostField.textContent = subtotal.toFixed(2); // تحديث المجموع الكلي
            } else {
                // إعادة حساب تكلفة الشحن الافتراضية بناءً على مناطق أخرى
                let baseShippingCost = 0;
                const selectedShippingArea = document.querySelector('input[name="shipping_area"]:checked');
                if (selectedShippingArea) {
                    if (selectedShippingArea.value === "west bank") {
                        baseShippingCost = 20;
                    } else if (selectedShippingArea.value === "jerusalem") {
                        baseShippingCost = 30;
                    } else if (selectedShippingArea.value === "palestine occupied") {
                        baseShippingCost = 70;
                    }
                }

                const additionalShippingCost = parseFloat(<?php echo $additional_shipping_cost; ?>);
                const hasDefaultShipping = <?php echo $has_default_shipping ? "true" : "false"; ?>;

                let totalShippingCost = additionalShippingCost;
                if (hasDefaultShipping) {
                    totalShippingCost += baseShippingCost;
                }

                shippingCostField.textContent = totalShippingCost.toFixed(2);
                const subtotal = parseFloat(subtotalField.textContent);
                totalCostField.textContent = (subtotal + totalShippingCost).toFixed(2);
            }
        }

        // إضافة مستمعي الأحداث للحقلين وقائمة الشحن
        cityInput.addEventListener("input", updateShippingCost);
        villageInput.addEventListener("input", updateShippingCost);
        document.querySelectorAll('input[name="shipping_area"]').forEach(function (radio) {
            radio.addEventListener("change", updateShippingCost);
        });
    });
    
    
    
    

document.addEventListener("DOMContentLoaded", function () {
    const phoneInput = document.getElementById("phone"); // تأكد أن للحقل id="phone"
    
    // إضافة رسالة توجيهية للتحقق
    let feedbackMessage = document.createElement("small");
    feedbackMessage.style.color = "red";
    feedbackMessage.style.display = "block";
    phoneInput.parentElement.appendChild(feedbackMessage);

    // تعبير نمطي يدعم الصيغ المطلوبة
    const phoneRegex = /^(\+972|\+970|00972|00970)\d{9}$/;

    // التحقق عند الكتابة
    phoneInput.addEventListener("input", function () {
        const phoneValue = phoneInput.value.trim();

        if (phoneRegex.test(phoneValue)) {
            feedbackMessage.textContent = ""; // إزالة الرسالة عند صحة الرقم
            phoneInput.style.borderColor = "green"; // تغيير لون الحقل للأخضر
        } else {
            feedbackMessage.textContent = "يرجى إدخال رقم هاتف صحيح بصيغة +972******** أو +970******** أو 00972******** أو 00970********.";
            phoneInput.style.borderColor = "red"; // تغيير لون الحقل للأحمر
        }
    });
});


</script>



<?php require("footer.php");?>
</body>
</html>
