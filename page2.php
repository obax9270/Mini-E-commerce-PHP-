<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معلومات الموقع</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* تنسيقات عامة */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            color: #333;
        }

        .header {
            background-color: #B7A615;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 16px;
        }

        /* تنسيقات قسم المحتوى */
        .content-section {
            display: flex;
            margin: 20px;
        }

        /* الشريط الجانبي */
        .sidebar {
            width: 200px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: #4CAF50;
            font-size: 16px;
        }

        .sidebar ul li a:hover {
            color: #333;
        }

        /* المحتوى الرئيسي */
        .main-content {
            flex: 1;
            margin-left: 20px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .info-section h2 {
            color: #4CAF50;
            font-size: 22px;
            margin-bottom: 10px;
        }

        .info-section p {
            font-size: 16px;
            line-height: 1.6;
        }
    </style>
    <script>
        // دالة لتحديد المحتوى حسب الرابط
        function loadContent(contentId) {
            const titles = {
         
                "about": "من نحن"
               
            };

            const contents = {
              
                "about": "شركه متخصصه في بيع الادوات المنزليه والتحف والهدايا والورد الصناعي...من المستورد للمستهلك مباشره"

            };

            // تحديث العنوان والمحتوى
            document.getElementById("page-title").textContent = titles[contentId];
            document.getElementById("page-content").textContent = contents[contentId];
        }
    </script>
</head>
<body>
    <!-- الشريط العلوي للموقع -->
    <header class="header">
        <h1 id="page-title">من نحن</h1>
        <p id="page-subtitle">اكتشف المزيد حول سياستنا وخدماتنا وأحدث العروض</p>
    </header>

    <!-- قائمة الروابط -->
    <section class="content-section">
        <aside class="sidebar">
            <ul>

                <li><a href="javascript:void(0);" onclick="loadContent('about')">من نحن</a></li>
             
            </ul>
        </aside>

        <!-- المحتوى الرئيسي -->
        <main class="main-content">
            <section class="info-section">
       
                <p id="page-content">شركه متخصصه في بيع الادوات المنزليه والتحف والهدايا والورد الصناعي...من المستورد للمستهلك مباشره</p>
            </section>
        </main>
    </section>
</body>
</html>
