<?php
include 'db.php';
session_start();

// Mchakato wa kuhifadhi oda kwenda kwa Admin
if (isset($_POST['place_order'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $items = $_POST['items_list'];
    $total = $_POST['total_amount'];

    $sql = "INSERT INTO orders (customer_name, customer_phone, product_names, total_price) 
            VALUES ('$name', '$phone', '$items', '$total')";

    if ($conn->query($sql)) {
        unset($_SESSION['cart']); // Futa kikapu baada ya kuagiza
        echo "<script>alert('Oda yako imetumwa kwa Admin! Tutakupigia hivi punde.'); window.location='shop.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>B_CASH | Kikapu Changu</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #0f0f0f; color: white; padding: 20px; }
        .cart-container { max-width: 800px; margin: 0 auto; background: #1a1a1a; padding: 30px; border-radius: 15px; border: 1px solid #333; }
        h2 { color: #00d2ff; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .item { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #222; }
        .price { color: #00d2ff; font-weight: bold; }
        .order-form { margin-top: 30px; background: #222; padding: 20px; border-radius: 10px; }
        .order-form input { width: 100%; padding: 12px; margin: 10px 0; background: #333; border: 1px solid #444; color: white; border-radius: 5px; }
        .btn-confirm { width: 100%; padding: 15px; background: #00d2ff; color: black; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 16px; margin-top: 10px; }
        .btn-confirm:hover { background: #fff; }
        .empty-msg { text-align: center; padding: 50px; }
    </style>
</head>
<body>

<div class="cart-container">
    <h2>🛒 Kikapu Chako</h2>

    <?php
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        echo "<div class='empty-msg'><p>Kikapu chako kiko tupu.</p><br><a href='shop.php' style='color:#00d2ff;'>Rudi Shop</a></div>";
    } else {
        $total_sum = 0;
        $all_items_names = "";
        
        foreach ($_SESSION['cart'] as $p_id) {
            $res = $conn->query("SELECT * FROM products WHERE product_id = '$p_id'");
            if ($row = $res->fetch_assoc()) {
                echo "<div class='item'>
                        <span>{$row['product_name']}</span>
                        <span class='price'>Tsh ".number_format($row['price'])."/-</span>
                      </div>";
                $total_sum += $row['price'];
                $all_items_names .= $row['product_name'] . ", ";
            }
        }
        ?>

        <div style="margin-top: 20px; font-size: 20px; font-weight: bold; text-align: right;">
            Jumla: <span style="color: #00d2ff;">Tsh <?php echo number_format($total_sum); ?>/-</span>
        </div>

        <div class="order-form">
            <h3>Kamilisha Oda Yako</h3>
            <p style="font-size: 12px; color: #888;">Jaza taarifa zako ili Admin akupigie kukuletea mzigo.</p>
            
            <form method="POST">
                <input type="hidden" name="items_list" value="<?php echo $all_items_names; ?>">
                <input type="hidden" name="total_amount" value="<?php echo $total_sum; ?>">
                
                <input type="text" name="name" placeholder="Jina Lako Kamili" required>
                <input type="text" name="phone" placeholder="Namba ya Simu (M-Pesa/Airtel Money)" required>
                
                <button type="submit" name="place_order" class="btn-confirm">TUMA ODA KWA ADMIN NOW</button>
            </form>
        </div>
    <?php } ?>
</div>

</body>
</html>