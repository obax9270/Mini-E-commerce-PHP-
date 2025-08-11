<?php 
session_start();
include 'database_connection.php';
$user = $_SESSION["user"];
$icon = empty($_SESSION["user"]) ? "visible" : "hide";
$q = 0;
$total2 = 0.0;
$sql = "SELECT * FROM cart_items WHERE user_id='$user'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $q++;
        $price = $row["offer"] == "0" ? $row["price"] : $row["price_after_offer"];
        $item_total = $row["quantity"] * $price;
        $total2 += $item_total;
    }
}

if (isset($_POST['proceed'])) {
    $sql = "SELECT * FROM cart_items WHERE user_id='$user'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        header("Location: check.php");
        exit;
    } else {
        echo "<div class='alert alert-danger' role='alert'> لا يوجد بيانات في السلة</div>";
    }
}

$message = "";
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flickity/2.2.2/flickity.min.css" integrity="sha384-6ybAvlQ4kwl2B3uW56i/M7FdXj7DyFbkA2+pSRolx/tl4y4hlg6EYlM2oAJ7C4Xf" crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flickity/2.2.2/flickity.pkgd.min.js" integrity="sha384-Q6f0QZQLU+wFCSkI3HWeI3FmJ6IOJcKwbEIRl1C3/hILy1I0pm2BY5Ez/1m5BxD5" crossorigin="anonymous"></script>
    <title>Responsive Navbar with Header and Products Section</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .footer {
            display: flex;
            justify-content: space-around;
            padding: 20px;
            background-color: #333;
            color: aliceblue;
        }
        .footer-column {
            width: 30%;
        }
        .footer-column h3 {
            border-bottom: 2px solid #fff;
            padding-bottom: 10px;
            margin-bottom: 15px;
            text-align: right;
        }
        .footer-column ul {
            list-style-type: none;
            padding: 0;
            text-align: right;
        }
        .footer-column ul li {
            margin-bottom: 10px;
        }
        .footer-column ul li a {
            color: #fff;
            text-decoration: none;
        }
        .footer-column ul li a:hover {
            text-decoration: underline;
        }
        .footer-column .subscribe input[type="email"] {
            padding: 10px;
            width: calc(100% - 22px);
            margin-bottom: 10px;
            border: none;
            border-radius: 5px;
        }
        .footer-column .subscribe button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #000;
            color: #fff;
            cursor: pointer;
        }
        .footer-column .subscribe button:hover {
            background-color: #555;
        }
        .footer .contact-info p,
        .footer .contact-info a {
            margin-bottom: 10px;
            text-decoration: none;
            color: #FFFFFF;
        }
        .footer .contact-info a:hover {
            color: #9E9B9B;
        }
        .footer .social-icons {
            display: flex;
            gap: 10px;
        }
        .footer .social-icons img {
            width: 30px;
            height: 30px;
        }
        .sidebar-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 250px;
            height: 100%;
            background-color: #fff;
            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
            transition: right 0.3s ease;
            z-index: 1000;
            padding: 20px;
            display: none;
        }
        .sidebar-menu.active {
            display: block;
            right: 0;
        }
        .sidebar-menu .close-btn {
            font-size: 1.5rem;
            cursor: pointer;
            text-align: left;
        }
        .sidebar-menu ul {
            list-style: none;
            padding: 0;
        }
        .sidebar-menu ul li {
            margin-bottom: 10px;
        }
        .sidebar-menu ul li a {
            color: #000;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 4px;
        }
        .sidebar-menu ul li a:hover {
            background-color: #f8f9fa;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: white;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            width: 300px;
            border: 1px solid #ddd;
            max-height: 400px;
            overflow-y: auto;
            transition: max-height 0.3s ease-in-out;
        }
        .dropdown-content.show {
            display: block;
        }
        .dropdown-content .card {
            margin: 10px;
        }
        .dropdown-content::-webkit-scrollbar {
            width: 8px;
        }
        .dropdown-content::-webkit-scrollbar-thumb {
            background-color: #888;
            border-radius: 10px;
        }
        .dropdown-content::-webkit-scrollbar-thumb:hover {
            background-color: #555;
        }
        @media (max-width: 768px) {
            .sidebar-menu {
                display: block;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="home_page.php"><img src="images/logo/logo.png" width="100px" height="100px"></a>
        <button class="navbar-toggler" type="button" onclick="toggleSidebarMenu()" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
                <li class='nav-item'><a class='nav-link' href='products.php?id=0'>كل المنتجات</a></li>
                <?php 
                $sql = "SELECT name FROM section";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $name = $row['name'];
                        echo "<li class='nav-item'><a class='nav-link' href='product.php?id=$name'>{$row['name']}</a></li>";
                    }
                }
                ?>
            </ul>
        </div>
        <div class="navbar-text d-flex align-items-center">
            <a href="login.php" style="display: <?php if($icon == "visible"){echo "inline";}else{echo "none";}?>;"> <span class="navbar-icon"><i class="bi bi-person"></i></span></a>
            <span class="navbar-icon" style="display: <?php if($icon == "visible"){echo "none";}else{echo "inline";}?>;"> مرحبا بك</span>
            <span class="navbar-text mx-2" id="cart-total">₪<?php echo $total2;?></span>
            <span class="navbar-icon" onclick="toggleSidebar()"><i class="bi bi-cart"></i><sup id="cart-count"><?php echo $q;?></sup></span>
            <div class="dropdown">
                <span class="navbar-icon" onclick="toggleDropdown()"><i class="fa fa-money" aria-hidden="true"></i></span>
                <div class="dropdown-content" id="billDropdown">
                    <?php
                    $sql = "SELECT * FROM bill_box WHERE user_id = '$user'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "
                            <div class='card'>
                                <div class='card-body'>
                                    <h5 class='card-title'>رقم الفاتورة: " . $row["id"] . "</h5>
                                    <p class='card-text'>المجموع: ₪" . $row["total"] . "</p>
                                    <p class='card-text'>التاريخ: " . $row["date"] . "</p>
                                    <a href='bills.php?id=".$row["id"]."' class='btn btn-primary'>عرض التفاصيل</a>
                                </div>
                            </div>";
                        }
                    } else {
                        echo "<p class='text-center'>لم يتم العثور على فواتير</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</nav>
<div class="sidebar-menu" id="sidebarMenu">
    <div class="close-btn" onclick="toggleSidebarMenu()">&times;</div>
    <ul>
        <li class='nav-item'><a class='nav-link' href='products.php?id=0'>كل المنتجات</a></li>
        <?php 
        $sql = "SELECT name FROM section";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $name = $row['name'];
                echo "<li class='nav-item'><a class='nav-link' href='product.php?id=$name'>{$row['name']}</a></li>";
            }
        }
        ?>
    </ul>
</div>
<br><br>
<form action="cart.php" method="post">
    <div class="cart-container">
        <h2>السلة</h2>
        <div class="alert alert-success" style="display: <?php if($message == ""){echo 'none';}else{echo 'inline';}?>" role="alert"><?php echo $message;?></div>
        <table class="table cart-table">
            <thead>
                <tr>
                    <th scope="col">المنتج</th>
                    <th scope="col">السعر</th>
                    <th scope="col">الكمية</th>
                    <th scope="col">الإجمالي</th>
                    <th scope="col">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                $sql = "SELECT * FROM cart_items WHERE user_id='$user'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $price = $row["offer"] == "0" ? $row["price"] : $row["price_after_offer"];
                        $subtotal = $row["quantity"] * $price;
                        $total += $subtotal;
                        echo "
                        <tr>
                            <td>
                                <img src='{$row["image"]}' alt='صورة المنتج' width='100px'>
                                {$row["product_name"]}
                            </td>
                            <td>{$price}</td>
                            <td>
                                <div class='container'>
                                    <div class='input-group'>
                                        <div class='input-group-prepend'>
                                            <button class='btn btn-outline-secondary decrease' onclick='updateQuantity(0, \"{$row["product_id"]}\")' type='button'>-</button>
                                        </div>
                                        <input type='text' class='form-control text-center quantity' id='quantity_{$row["product_id"]}' readonly value='{$row["quantity"]}'>
                                        <div class='input-group-append'>
                                            <button class='btn btn-outline-secondary increase' onclick='updateQuantity(1, \"{$row["product_id"]}\")' type='button'>+</button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td id='subtotal_{$row["product_id"]}'>$subtotal ₪</td>
                            <td>
                                <button class='btn btn-danger' onclick='deleteProduct(\"{$row["product_id"]}\")'>حذف</button>
                            </td>
                        </tr>
                        ";
                    }
                } else {
                    $message = "لا توجد بيانات في السلة";
                }
                ?>
            </tbody>
        </table>
        <br>
        <div class="row">
            <div class="col-md-6 text-right">
                <h4>إجمالي السلة</h4>
                <p>الإجمالي: <span id="cart-total"><?php echo $total;?></span></p>
                <button class="btn btn-dark" type="submit" name="proceed">المتابعة إلى الدفع</button>
            </div>
        </div>
    </div>
</form>
<br><br>

<script>
function updateQuantity(symbol, productId) {
    var quantityInput = document.getElementById('quantity_' + productId);
    var quantity = parseInt(quantityInput.value);
    
    if (symbol == 0 && quantity > 1) {
        quantity -= 1;
    } else if (symbol == 1) {
        quantity += 1;
    }

    // Ensure the quantity does not go below 1
    if (quantity < 1) {
        quantity = 1;
    }
    
    quantityInput.value = quantity;
    
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            window.location.href = "cart.php";
        }
    };
    xmlhttp.open("GET", `updateq.php?q=${quantity}&product_id=${productId}&symbol=${symbol}`, true);
    xmlhttp.send();
}

function deleteProduct(productId) {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            window.location.href = "cart.php";
        }
    };
    xmlhttp.open("GET", `delete_product.php?product_id=${productId}`, true);
    xmlhttp.send();
}

function toggleSidebarMenu() {
    document.getElementById('sidebarMenu').classList.toggle('active');
}
function toggleDropdown() {
    var dropdown = document.getElementById('billDropdown');
    if (dropdown.style.display === 'block') {
        dropdown.style.display = 'none';
    } else {
        dropdown.style.display = 'block';
    }
}
</script>

<div class="footer" dir="rtl">
    <div class="footer-column">
        <h3>من نحن؟</h3>
        <p>اللدي تسعين بدأت رحلتها في منتصف عام 2020 لتتطور من مشروع بيع قطع يد ثانية بين السيدات، إلى أشهر متجر حقائب فاخرة في فلسطين وتكتسب ثقة وحب سيدات المجتمع الفلسطيني.</p>
        <p>اللدي تسعين ليست مجرد متجر هي قصة ملهمة لكل شخص عصامي مؤمن بذاته وقدراته.</p>
        <div class="contact-info" style="width: 200px;">
            <p><a href="mailto:support@lady90s.com">support@juva.com</a></p>
            <p><a href="tel:+972595760866">00970595496850</a></p>
        </div>
        <div class="social-icons" style="width: 200px;">
            <h5 style="width: 200px;">تابعونا على </h5>
            <a href="https://wa.me/+972595760866"><img src="images/whatapp-logo.png" alt="WhatsApp"></a>
            <a href="https://www.tiktok.com/@juva0075?_t=8mQVZTcopW5&_r=1" target="_blank"><img src="images/tiktok-logo.png" alt="TikTok"></a>
            <a href="https://www.instagram.com/juva.store__?igsh=ZXdleHVrNnJqemt6&utm_source=qr" target="_blank"><img src="images/inestagram-logo.png" alt="Instagram"></a>
        </div>
    </div>
    <div class="footer-column">
        <h3>سياساتنا</h3>
        <ul>
            <li><a href="#">سياسة إلغاء الطلب</a></li>
            <li><a href="#">سياسة الإرجاع</a></li>
            <li><a href="#">سياسة الشحن</a></li>
            <li><a href="#">تواصل معنا</a></li>
        </ul>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css">

<?php $conn->close();?>
</body>
</html>
