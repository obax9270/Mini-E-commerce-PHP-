<!doctype html>
<html lang="ar">
<head>
    <meta charset="utf-8">
    <title>Footer with Payment Icons</title>
    <style>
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
        .payment-icons {
            margin-top: 10px;
            font-size: 24px;
        }
        .payment-icons i {
            margin-right: 10px;
        }
        @media (max-width: 768px) {
            .email {
                margin-right: -50px;
            }
            .footer_logo {
                margin-right: -50px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<footer class="footer">
    <div class="footer-section">
        <h4>معلومات</h4>
        <ul>
      
            <li><a href="page2.php#about-us">من نحن</a></li>
          
         
           
   
        
        </ul>
    </div>

    <div class="footer-section">
        <h4>روابط</h4>
        <ul>
            <li><a href="page.php?page=payment_inquiries">استفسارات الدفع</a></li>
         

            <li><a href="page.php?page=our_mission">نحن وهدفنا</a></li>
         
        </ul>
    </div>

    <div class="footer-section social">
        <h4>شبكاتنا الاجتماعية</h4>
        <div class="social-icons">
            <a href="https://www.facebook.com/profile.php?id=100094008233896&mibextid=ZbWKwL"><i class="fab fa-facebook"></i></a>
            <a href="https://www.tiktok.com/@vaza2023home?_t=8s66xS3hoTY&_r=1"><i class="fab fa-tiktok"></i></a>
            <a href="https://www.instagram.com/vaza_home_bidya?igsh=MXczcTl6NndpczQ2ag=="><i class="fab fa-instagram"></i></a>
     
        </div>
        <p class="email">info@vasahome.com</p>
       <a href="https://wa.me/+972595861465" target="_blank">راسلني على الواتس اب</a>
           <p class="email">بديا- مفترق قراوة بني حسان - بجانب مطعم ابو صلاح</p>

        <div class="payment-icons">
            <i class="fab fa-cc-visa"></i>
            <i class="fab fa-cc-mastercard"></i>
        </div>
    </div>
</footer>

<div class="footer-bottom">
    <p>© <span id="year"></span> جميع الحقوق محفوظة لفازا هوم</p>
</div>

<script>
    // تحديث السنة الحالية
    document.getElementById("year").textContent = new Date().getFullYear();
</script>

</body>
</html>
