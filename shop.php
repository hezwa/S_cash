<?php
include 'db.php';
session_start();

// 1. Vuta bidhaa kutoka Database (Badala ya Array ya kudumu)
$sql = "SELECT p.*, b.brand_name FROM products p JOIN brands b ON p.brand_id = b.brand_id ORDER BY p.product_id DESC";
$result = $conn->query($sql);

// Tunatengeneza array ya bidhaa kutoka DB
$phones = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $phones[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B_CASH | Shop Page</title>
    <style>
        /* Tumegeuza rangi kuwa DARK MODE kama ulivyotaka */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: #0f0f0f; color: #ffffff; }
        
        /* Header */
        .shop-header {
            background: #1a1a1a; padding: 20px; border-bottom: 1px solid #333;
            display: flex; justify-content: space-between; align-items: center;
        }
        .shop-title { font-size: 24px; color: #00d2ff; font-weight: bold; }
        
        .search-box input {
            padding: 8px 15px; border: 1px solid #333; background: #222;
            color: white; border-radius: 4px 0 0 4px; width: 250px;
        }
        .search-box button {
            background: #00d2ff; color: black; border: none;
            padding: 8px 15px; border-radius: 0 4px 4px 0; cursor: pointer; font-weight: bold;
        }

        /* Filters Bar */
        .filters-bar {
            background: #1a1a1a; padding: 15px 20px; margin: 20px;
            border-radius: 8px; display: flex; gap: 20px; flex-wrap: wrap; border: 1px solid #333;
        }
        .brand-btn {
            padding: 6px 15px; border: 1px solid #333; background: #222;
            color: #aaa; border-radius: 20px; cursor: pointer; transition: 0.3s;
        }
        .brand-btn:hover, .brand-btn.active { background: #00d2ff; color: black; border-color: #00d2ff; }

        /* Products Grid */
        .products-container { max-width: 1400px; margin: 0 auto; padding: 20px; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 25px; }

        .product-card {
            background: #1a1a1a; border-radius: 15px; overflow: hidden;
            border: 1px solid #333; transition: 0.3s;
        }
        .product-card:hover { transform: translateY(-5px); border-color: #00d2ff; }

        .product-image { height: 230px; background: #252525; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .product-image img { max-width: 90%; max-height: 90%; object-fit: contain; }

        .product-info { padding: 20px; }
        .product-brand { color: #00d2ff; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .product-name { font-size: 17px; font-weight: 600; margin: 8px 0; color: #fff; height: 45px; overflow: hidden; }
        
        .price-current { font-size: 19px; font-weight: 800; color: #fff; }
        
        .add-to-cart {
            width: 100%; padding: 12px; background: #333; color: white;
            border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px;
        }
        .add-to-cart:hover { background: #444; }
        
        .buy-now {
            display: block; width: 100%; padding: 12px; background: #00d2ff;
            color: black; text-align: center; text-decoration: none;
            border-radius: 8px; font-weight: bold; margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="shop-header">
        <h1 class="shop-title">📱 B_CASH SHOP</h1>
        <div class="shop-controls">
            <div class="search-box">
                <input type="text" placeholder="Tafuta simu..." id="searchInput">
                <button onclick="searchProducts()">Tafuta</button>
            </div>
        </div>
    </div>
    
    <div class="filters-bar">
        <div class="filter-group">
            <strong>Brand:</strong>
            <button class="brand-btn active" onclick="filterByBrand('all')">Zote</button>
            <button class="brand-btn" onclick="filterByBrand('apple')">Apple</button>
            <button class="brand-btn" onclick="filterByBrand('samsung')">Samsung</button>
            <button class="brand-btn" onclick="filterByBrand('tecno')">Tecno</button>
        </div>
        <a href="cart.php" style="color: #00d2ff; text-decoration: none; font-weight: bold; margin-left: auto;">🛒 Kikapu (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a>
    </div>

    <div class="products-container">
        <div class="products-grid" id="productsGrid">
            <?php foreach($phones as $phone): ?>
            <div class="product-card" data-brand="<?php echo strtolower($phone['brand_name']); ?>">
                <div class="product-image">
                    <img src="assets/images/<?php echo $row['image'] ?? 'iphone15.jpg'; ?>" alt="Simu">
                </div>
                
                <div class="product-info">
                    <div class="product-brand"><?php echo $phone['brand_name']; ?></div>
                    <h3 class="product-name"><?php echo $phone['product_name']; ?></h3>
                    
                    <div class="product-price">
                        <span class="price-current">Tsh <?php echo number_format($phone['price']); ?>/-</span>
                    </div>
                    
                    <button class="add-to-cart" onclick="addToCart(<?php echo $phone['product_id']; ?>)">Add to Cart</button>
                    <a href="order.php?id=<?php echo $phone['product_id']; ?>" class="buy-now">Buy Now</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        // JS yako ile ile ya Search na Filter nimeiacha ifanye kazi
        function filterByBrand(brand) {
            document.querySelectorAll('.brand-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            const products = document.querySelectorAll('.product-card');
            products.forEach(product => {
                if(brand === 'all' || product.dataset.brand === brand) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        }

        function searchProducts() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const products = document.querySelectorAll('.product-card');
            products.forEach(product => {
                const name = product.querySelector('.product-name').textContent.toLowerCase();
                if(name.includes(searchTerm)) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>