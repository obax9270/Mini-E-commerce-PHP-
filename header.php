<?php 

session_start();
include 'database_connection.php';




if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
    // استخدم $user كما تريد
} else {
    // يمكنك تعيين قيمة افتراضية أو التعامل مع عدم وجود الجلسة
    $user = null;
}



?>



<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
	<style>
		
.search-bar {
    position: relative; /* تأكد من أن search-bar يكون بوضعية relative */
}

.search-results {
    position: absolute;
    top: 100%; /* ضع النتائج أسفل مربع البحث مباشرة */
    left: 0;
    right: 0;
    background-color: #fff;
    
    border-top: none; /* إزالة الحدود العلوية لتبدو كأنها جزء من مربع البحث */
    max-height: 200px;
    overflow-y: auto;
    z-index: 1000;
}

.search-results div {
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #ddd;
}

.search-results div:hover {
    background-color: #f9f9f9;
}

	
	/* تنسيقات الشريط العلوي */
.header {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 10px 20px;
    background-color: #c90a29;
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

@media (min-width: 768px) {
    .header {
        flex-direction: row;
        justify-content: space-between;
    }

    .header .search-bar {
        flex: 1;
        margin: 0 30px;
    }
}
	
	</style>
</head>

<body>
	
	  <header class="header">
        <div class="logo">
            <a href="home_page.php">Vasa Home</a>
        </div>
        <!-- مربع البحث -->
     <div class="search-bar">
    <input type="text" id="searchInput" placeholder="ما الذي تبحث عنه؟" onkeyup="liveSearch()">
    <div id="searchResults" class="search-results"></div>
</div>

        <div class="navigation">
          
    
			<?php 
			if(empty($user))
			{
		
				
				
			}
			else
			{
					
				
			}
			
			
			
			?>
           
           
        </div>
    </header>
	
	<script>
	function liveSearch() {
    const query = document.getElementById("searchInput").value;

    if (query.length > 0) {
        fetch(`search_suggestions.php?query=${query}`)
            .then(response => response.json())
            .then(data => {
                const resultsContainer = document.getElementById("searchResults");
                resultsContainer.innerHTML = ""; // مسح النتائج السابقة

                data.forEach(item => {
                    const resultDiv = document.createElement("div");
                    resultDiv.textContent = item.product_name;
                    resultDiv.onclick = () => {
                        window.location.href = `product_details.php?product_id=${item.id}`;
                    };
                    resultsContainer.appendChild(resultDiv);
                });
            });
    } else {
        document.getElementById("searchResults").innerHTML = ""; // إخفاء النتائج إذا لم يكن هناك استعلام
    }
}

	
	</script>
</body>
</html>