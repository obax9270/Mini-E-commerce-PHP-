<?php
session_start();
$user = $_SESSION["user"];
include 'database_connection.php';
$icon = empty($_SESSION["user"]) ? "visible" : "hide";

$bill_id  = $_GET['id'];

$_SESSION["check"] = "0";

$q = 0;
$total2 = 0.0;
$sql = "SELECT * FROM cart_items WHERE user_id='".$user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $id = $row["id"];
        $name = $row["product_name"];
        $details = $row["details"];
        $price = $row["price"];
        $offer = $row["offer"];
        $image = $row["image"];
        $quantity = $row["quantity"];
        $price_after_offer = $row["price_after_offer"];
        $q++;
        if ($offer == "0") {
            $item_total2 = $quantity * $price;
            $total2 += $item_total2;
        } else {
            $item_total3 = $quantity * $price_after_offer;
            $total2 += $item_total3;
        }
    }
} else {
    echo "";
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flickity/2.2.2/flickity.min.css" integrity="sha384-6ybAvlQ4kwl2B3uW56i/M7FdXj7DyFbkA2+pSRolx/tl4y4hlg6EYlM2oAJ7C4Xf" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flickity/2.2.2/flickity.pkgd.min.js" integrity="sha384-Q6f0QZQLU+wFCSkI3HWeI3FmJ6IOJcKwbEIRl1I3/hILy1I0pm2BY5Ez/1m5BxD5" crossorigin="anonymous"></script>
    <title>Responsive Navbar with Header and Products Section</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .navbar-nav .nav-link {
            font-size: 0.9rem;
            font-weight: bold;
        }
        .navbar-text {
            display: flex;
            align-items: center;
        }
        .navbar-icon {
            font-size: 1.2rem;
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
        .header {
            position: relative;
            height: 60vh;
            color: white;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url("images/header.jpg") no-repeat center center/cover;
        }
        .header-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }
        .header-content {
            position: relative;
            z-index: 1;
        }
        .header h1 {
            font-size: 3rem;
            font-weight: bold;
        }
        .header h2 {
            font-size: 1.5rem;
        }
        .header p {
            font-size: 1rem;
            max-width: 600px;
            margin: 0 auto 20px;
        }
        .header .btn {
            font-size: 1.1rem;
            padding: 10px 20px;
        }
        .products-section {
            padding: 50px 0;
            text-align: center;
        }
        .products-section h2 {
            margin-bottom: 30px;
        }
        .card {
            margin-bottom: 30px;
        }
        .card .card-img-top {
            max-height: 250px;
            object-fit: cover;
        }
        .card .card-body {
            text-align: left;
        }
        .header2 {
            background: url("images/secondSlider.jpg") no-repeat center center/cover;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 40px 0;
        }
        .footer .newsletter {
            text-align: center;
            margin-bottom: 30px;
        }
        .footer .newsletter input[type="email"] {
            width: 300px;
            max-width: 100%;
            padding: 10px;
            margin-right: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }
        .footer .newsletter input[type="submit"] {
            padding: 10px 20px;
            border: none;
            background-color: black;
            color: white;
            border-radius: 4px;
        }
        .footer .footer-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .footer .footer-links ul {
            list-style: none;
            padding: 0;
        }
        .footer .footer-links ul li {
            margin-bottom: 10px;
        }
        .footer .footer-links ul li a {
            color: black;
            text-decoration: none;
        }
        .footer .footer-links ul li a:hover {
            text-decoration: underline;
        }
        .footer .footer-social {
            text-align: right;
        }
        .footer .footer-social a {
            margin-left: 10px;
            color: black;
            font-size: 1.2rem;
        }
        .footer .footer-social a:hover {
            color: #007bff;
        }
        .footer .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        .slider {
            display: flex;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scroll-behavior: smooth;
            gap: 20px;
        }
        .slider::-webkit-scrollbar {
            display: none;
        }
        .slide {
            flex: 0 0 auto;
            width: 300px;
            text-decoration: none;
            color: #000;
            text-align: center;
        }
        .slide:hover {
            color: #7E7C7C;
            text-decoration: none;
        }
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
        .sidebar {
            position: fixed;
            top: 0;
            right: -100%;
            width: 300px;
            height: 100%;
            background-color: #fff;
            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
            transition: right 0.3s ease;
            z-index: 1000;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sidebar.active {
            right: 0;
        }
        .close-btn {
            align-self: flex-end;
            font-size: 1.5rem;
            cursor: pointer;
        }
        .cart-items {
            flex-grow: 1;
            overflow-y: auto;
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .cart-item img {
            width: 50px;
            height: auto;
            margin-right: 10px;
        }
        .cart-item .item-info {
            display: flex;
            align-items: center;
        }
        .subtotal {
            margin: 20px 0;
            font-size: 1.2rem;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #333;
        }
        @media (max-width: 768px) {
            .navbar {
                justify-content: space-between;
            }
            .navbar-brand {
                order: 2;
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
            }
            .navbar-toggler {
                order: 3;
            }
            .navbar-text {
                order: 1;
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
            .navbar-text {
                flex-direction: row;
                justify-content: flex-start;
                align-items: center;
                width: 100%;
            }
            .dropdown-content {
                right: auto;
                left: 0;
                width: 300px;
                box-shadow: none;
                border: none;
            }
            .dropdown-content .card {
                margin: 0;
            }
        }
        @media (min-width: 769px) {
            .sidebar-menu {
                display: none !important;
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
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  $name = $row['name'];
	echo " 
	<li class='nav-item'><a class='nav-link' href='product.php?id=$name'>{$row['name']}</a></li>
              ";
  }
} else {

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
                    $sql = "SELECT * FROM bill_box WHERE user_id='".$user."'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "
                            <div class='card'>
                                <div class='card-body'>
                                    <h5 class='card-title'>Bill ID: " . $row["id"] . "</h5>
                                    <p class='card-text'>Total: ₪" . $row["total"] . "</p>
                                    <p class='card-text'>Date: " . $row["date"] . "</p>
                                    <a href='bills.php?id=".$row["id"]."' class='btn btn-primary'>View Details</a>
                                </div>
                            </div>";
                        }
                    } else {
                        echo "<p class='text-center'>No bills found</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</nav>
<script>
    function toggleDropdown() {
        var dropdown = document.getElementById('billDropdown');
        if (dropdown.style.display === 'block') {
            dropdown.style.display = 'none';
        } else {
            dropdown.style.display = 'block';
        }
    }
</script>

<!-- عرض الفاتورة الإلكترونية هنا -->
<div class="container table-container">

    <h2> رقم الفاتورة<?php echo $bill_id;?></h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>رقم المنتج</th>
                <th>الاسم</th>
                <th>التفاصيل</th>
                <th>السعر الأصلي</th>
                <th>العرض</th>
                <th>السعر بعد العرض</th>
                
                <th>الصورة</th>
                <th>الكمية</th>
                <th>القسم</th>
                <th>التاريخ</th>
                <th>الوقت</th>
				<th>مجموع المنتج</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $bill_sql = "SELECT * FROM bill WHERE user_id = '$user' and bill_id = $bill_id";
            $bill_result = $conn->query($bill_sql);
            $grand_total = 0;

            if ($bill_result->num_rows > 0) {
                while($row = $bill_result->fetch_assoc()) {
					$id = $row['bill_id'];
                    $total_price = $row['quantity'] * ($row['offer'] == 0 ? $row['price'] : $row['price_after_offer']);
                    $grand_total += $total_price;
                    echo "
                    <tr>
                        <td>{$row['product_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['details']}</td>
                        <td>₪{$row['price']}</td>
                        <td>{$row['offer']} %</td>
                        <td>{$row['price_after_offer']}</td>
                        
                        <td><img src='{$row['image']}' alt='Product Image' width='50'></td>
                        <td>{$row['quantity']}</td>
                        <td>{$row['section']}</td>
                        <td>{$row['date']}</td>
                        <td>{$row['time']}</td>
						<td>₪ {$total_price}</td>
                    </tr>";
                }
                echo "
                <tr>
                    <td colspan='6' class='text-right'><strong>المجموع النهائي:</strong></td>
                    <td colspan='6'><strong>₪ {$grand_total}</strong></td>
                </tr>";
            } else {
                echo "<tr><td colspan='12' class='text-center'>No bills found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- footer -->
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
<div class="sidebar" id="sidebar">
    <div class="close-btn" onclick="toggleSidebar()">&times;</div>
    <div class="cart-items" id="cart-items">
    <?php 
    $total = 0.0;
    $sql = "SELECT * FROM cart_items WHERE user_id='".$user."'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $id = $row["id"];
            $name = $row["product_name"];
            $details = $row["details"];
            $price = $row["price"];
            $offer = $row["offer"];
            $image = $row["image"];
            $quantity = $row["quantity"];
            $price_after_offer = $row["price_after_offer"];
            if($offer == "0"){
                $item_total = $quantity * $price;
                $total += $item_total;
                echo "
                <div class='item-info'>
                    <div class='remove-item d-flex justify-content-end' style='cursor: pointer;' onclick='removeItem(this)'>&times;</div>
                    <img src='$image' alt='$name' width=50px height=50px>
                    <div>
                        <p>$name</p>
                        <p>The quantity you buy: $quantity</p>
                        <p>1 x $price</p>
                        <p>Total= $item_total</p>
                        <hr>
                    </div>
                </div>";
            } else {
                $item_total2 = $quantity * $price_after_offer;
                $total += $item_total2;
                echo "
                <div class='item-info'>
                    <div class='remove-item d-flex justify-content-end' style='cursor: pointer;' onclick='removeItem(this)'>&times;</div>
                    <img src='$image' alt='$name' width=50px height=50px>
                    <div>
                        <p>$name</p>
                        <p>The quantity you buy: $quantity</p>
                        <p>1 x $price_after_offer</p>
                        <p>Total= $item_total2</p>
                        <hr>
                    </div>
                </div>";
            }
        }
    } else {
        echo "no items in the cart";
    }
    ?>
    </div>
    <div class="subtotal">Subtotal: ₪<span id="subtotal"><?php echo $total;?></span></div>
    <button class="btn" onClick="cart()">عرض السلة</button>
    <button class="btn" onClick="reset_cart('<?php echo $user;?>')">مسح السلة</button>
</div>
<div class="sidebar-menu" id="sidebarMenu">
    <div class="close-btn" onclick="toggleSidebarMenu()">&times;</div>
    <ul>
       			<li class='nav-item'><a class='nav-link' href='products.php?id=0'>كل المنتجات</a></li>
				<?php 
				
				
$sql = "SELECT name FROM section";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
   // echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
	  $name = $row['name'];
	echo " 
	<li class='nav-item'><a class='nav-link' href='product.php?id=$name'>{$row['name']}</a></li>
              ";
  }
} else {

}
				
				
				
				
				?>
				
				
    </ul>
</div>
<script>
    function cart() {
        window.location.href = "cart.php";
    }
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }
    function toggleSidebarMenu() {
        document.getElementById('sidebarMenu').classList.toggle('active');
    }
</script>
<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
<script>
    function enableSlider(slider) {
        let isDown = false;
        let startX;
        let scrollLeft;

        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.style.cursor = 'grabbing';
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.style.cursor = 'grab';
        });

        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.style.cursor = 'grab';
        });

        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 3; //scroll-fast
            slider.scrollLeft = scrollLeft - walk;
        });

        // Add touch events for mobile devices
        slider.addEventListener('touchstart', (e) => {
            isDown = true;
            startX = e.touches[0].pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('touchend', () => {
            isDown = false;
        });

        slider.addEventListener('touchmove', (e) => {
            if (!isDown) return;
            const x = e.touches[0].pageX - slider.offsetLeft;
            const walk = (x - startX) * 3; //scroll-fast
            slider.scrollLeft = scrollLeft - walk;
        });
    }

    const productSlider1 = document.getElementById('productSlider1');
    const productSlider2 = document.getElementById('productSlider2');

    enableSlider(productSlider1);
    enableSlider(productSlider2);
</script>
<?php $conn->close();?>
</body>
</html>
