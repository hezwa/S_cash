<?php
include 'db.php';
session_start();

// Tumeondoa kwanza ule ulinzi uliokuwa unakuzungusha ili uone kazi ilivyo!

// 1. Kushughulikia Upakiaji wa Bidhaa (Inaenda kwenye table ya products)
if (isset($_POST['add_product'])) {
    $product_name = $_POST['product_name'];
    $brand_id = $_POST['brand_id'];
    $price = $_POST['price'];
    
    // Kushughulikia Picha
    $image = $_FILES['image']['name'];
    $target = "assets/images/" . basename($image);

    $sql = "INSERT INTO products (brand_id, product_name, price, image) 
            VALUES ('$brand_id', '$product_name', '$price', '$image')";
    
    if ($conn->query($sql)) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $msg = "✅ Hongera! Bidhaa imepakiwa na picha imehifadhiwa.";
        } else {
            $msg = "⚠️ Bidhaa imehifadhiwa lakini picha imekataa kupanda. Hakikisha folder la assets/images lipo.";
        }
    } else {
        $msg = "❌ Kosa la Database: " . $conn->error;
    }
}

// 2. Vuta Oda zote (Inaunganisha users, products na orders)
$orders_sql = "SELECT o.order_id, u.username, p.product_name, p.price, o.order_date, o.status 
               FROM orders o 
               JOIN users u ON o.user_id = u.user_id 
               JOIN products p ON o.product_id = p.product_id 
               ORDER BY o.order_date DESC";
$orders_result = $conn->query($orders_sql);

// 3. Vuta Brands kwa ajili ya Dropdown (Zile 5 ulizozitengeneza)
$brands_result = $conn->query("SELECT * FROM brands");
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>B_CASH | Admin Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #0f0f0f; color: #eee; display: flex; }
        
        .sidebar { width: 260px; background: #1a1a1a; height: 100vh; padding: 30px; border-right: 1px solid #333; position: fixed; }
        .sidebar h2 { color: #00d2ff; margin-bottom: 40px; }
        
        .main { margin-left: 260px; padding: 40px; width: 100%; }
        .card { background: #1a1a1a; padding: 25px; border-radius: 12px; border: 1px solid #333; margin-bottom: 30px; }
        
        input, select { width: 100%; padding: 12px; margin: 10px 0; background: #222; border: 1px solid #444; color: white; border-radius: 8px; }
        .btn { background: #00d2ff; color: #000; border: none; padding: 12px 25px; border-radius: 8px; font-weight: bold; cursor: pointer; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid #333; }
        th { color: #00d2ff; font-size: 13px; text-transform: uppercase; }
        .status { color: #00d2ff; background: rgba(0, 210, 255, 0.1); padding: 4px 10px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>B_CASH</h2>
        <p style="color: #666; font-size: 12px;">ADMIN PANEL</p>
        <hr style="border: 1px solid #333; margin: 20px 0;">
        <p>Dashboard</p>
        <p style="margin-top: 20px; color: #ff4d4d; cursor: pointer;">Ondoka (Logout)</p>
    </div>

    <div class="main">
        <div class="card">
            <h3>Pakia Simu Mpya Dukan</h3>
            <?php if(isset($msg)) echo "<p style='color: #00d2ff; padding: 10px 0;'>$msg</p>"; ?>
            
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="text" name="product_name" placeholder="Jina la Simu (mfano: iPhone 15 Pro)" required>
                
                <select name="brand_id" required>
                    <option value="">Chagua Brand</option>
                    <?php while($brand = $brands_result->fetch_assoc()): ?>
                        <option value="<?php echo $brand['brand_id']; ?>"><?php echo $brand['brand_name']; ?></option>
                    <?php endwhile; ?>
                </select>
                
                <input type="number" name="price" placeholder="Bei (Tsh)" required>
                <input type="file" name="image" required>
                
                <button type="submit" name="add_product" class="btn">Hifadhi Bidhaa</button>
            </form>
        </div>

        <div class="card">
            <h3>Oda za Wateja (Zinatoka Table ya Orders)</h3>
            <table>
                <thead>
                    <tr>
                        <th>Mteja</th>
                        <th>Bidhaa</th>
                        <th>Bei</th>
                        <th>Tarehe</th>
                        <th>Hali</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($orders_result && $orders_result->num_rows > 0): ?>
                        <?php while($order = $orders_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $order['username']; ?></td>
                                <td><?php echo $order['product_name']; ?></td>
                                <td>Tsh <?php echo number_format($order['price']); ?></td>
                                <td><?php echo date('d M', strtotime($order['order_date'])); ?></td>
                                <td><span class="status"><?php echo $order['status']; ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align: center; color: #666;">Bado hakuna mteja aliyeweka oda.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>