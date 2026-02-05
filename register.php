<?php
// 1. Unganisha na Database
include 'db.php'; 

$message = "";

if (isset($_POST['register'])) {
    // Chukua data kutoka kwenye form na uzisafishe
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    // 2. Ficha password kwa usalama (Hashing)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 3. Kagua kama email tayari ipo kwenye database
    $check_email = $conn->query("SELECT * FROM users WHERE email = '$email'");
    
    if ($check_email->num_rows > 0) {
        $message = "<p style='color: #ff4d4d;'>❌ Email hii tayari imeshasajiliwa!</p>";
    } else {
        // 4. Ingiza user mpya kwenye table ya users
        // Kumbuka: Role inakuwa 'customer' kwa default
        $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', 'customer')";
        
        if ($conn->query($sql)) {
            // Ikishafanikiwa, inampeleka user kwenye login.php
            echo "<script>alert('✅ Usajili Umefanikiwa! Karibu uingie.'); window.location='login.php';</script>";
        } else {
            $message = "<p style='color: #ff4d4d;'>Hitilafu: " . $conn->error . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B_CASH | Jisajili</title>
    <style>
        body { background: #121212; color: white; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .reg-container { background: #1e1e1e; padding: 40px; border-radius: 15px; width: 380px; box-shadow: 0 15px 35px rgba(0,0,0,0.7); text-align: center; border: 1px solid #333; }
        h2 { color: #00d2ff; margin-bottom: 25px; font-weight: 600; }
        input { width: 100%; padding: 12px; margin: 12px 0; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 8px; box-sizing: border-box; outline: none; transition: 0.3s; }
        input:focus { border-color: #00d2ff; }
        .btn { background: #00d2ff; color: #121212; border: none; padding: 14px; width: 100%; font-weight: bold; cursor: pointer; border-radius: 8px; margin-top: 15px; font-size: 16px; transition: 0.3s; }
        .btn:hover { background: #0099ff; transform: translateY(-2px); }
        .footer-links { margin-top: 25px; font-size: 14px; color: #bbb; }
        .footer-links a { color: #00d2ff; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="reg-container">
        <h2>Tengeneza Akaunti</h2>
        <?php echo $message; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Jina Kamili" required>
            <input type="email" name="email" placeholder="Barua Pepe (Email)" required>
            <input type="password" name="password" placeholder="Nenosiri (Password)" required>
            <button type="submit" name="register" class="btn">JISAJILI SASA</button>
        </form>
        <div class="footer-links">
            <p>Tayari una akaunti? <a href="login.php">Ingia Hapa</a></p>
        </div>
    </div>
</body>
</html>