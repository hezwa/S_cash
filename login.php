<?php
// 1. Unganisha na Database na kuanzisha Session
include 'db.php'; 
session_start(); 

$message = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 2. Tafuta user kwenye database
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // 3. Hakiki password (verify hash)
        if (password_verify($password, $user['password'])) {
            // Hifadhi data za user ili azitumie akiwa ndani
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Kama ni Admin mpeleke Dashboard, kama ni Customer mpeleke Home
            if ($user['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $message = "<p style='color: #ff4d4d;'>❌ Nenosiri siyo sahihi!</p>";
        }
    } else {
        $message = "<p style='color: #ff4d4d;'>❌ Akaunti hii haipo. Jisajili kwanza!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B_CASH | Ingia</title>
    <style>
        body { background: #121212; color: white; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: #1e1e1e; padding: 40px; border-radius: 15px; width: 350px; box-shadow: 0 15px 35px rgba(0,0,0,0.7); text-align: center; border: 1px solid #333; }
        h2 { color: #00d2ff; margin-bottom: 25px; font-weight: 600; }
        input { width: 100%; padding: 12px; margin: 12px 0; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 8px; box-sizing: border-box; outline: none; transition: 0.3s; }
        input:focus { border-color: #00d2ff; box-shadow: 0 0 8px rgba(0, 210, 255, 0.3); }
        .btn { background: #00d2ff; color: #121212; border: none; padding: 14px; width: 100%; font-weight: bold; cursor: pointer; border-radius: 8px; margin-top: 15px; font-size: 16px; transition: 0.3s; }
        .btn:hover { background: #0099ff; transform: translateY(-2px); }
        .footer-links { margin-top: 25px; font-size: 14px; color: #bbb; }
        .footer-links a { color: #00d2ff; text-decoration: none; font-weight: bold; }
        .footer-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Ingia B_CASH</h2>
        <?php echo $message; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Barua Pepe (Email)" required>
            <input type="password" name="password" placeholder="Nenosiri (Password)" required>
            <button type="submit" name="login" class="btn">INGIA SASA</button>
        </form>
        <div class="footer-links">
            <p>Huna akaunti? <a href="register.php">Jisajili Hapa</a></p>
        </div>
    </div>
</body>
</html>