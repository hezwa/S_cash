<?php
include 'db.php';
session_start();

// Kumtambua mgeni au mteja aliyerudi
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Mgeni";
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B_CASH | Karibu Nyumbani</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #0f0f0f; color: white; line-height: 1.6; }
        
        /* Navigation Safi */
        nav { background: #1a1a1a; padding: 15px 8%; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid #333; }
        .logo { font-size: 26px; font-weight: 800; color: #00d2ff; letter-spacing: 2px; }
        .nav-links a { color: #ddd; text-decoration: none; margin-left: 25px; font-size: 15px; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: #00d2ff; }

        /* Welcome/Hero Section */
        .welcome-section { 
            height: 90vh; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            text-align: center; 
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1616348436168-de43ad0db179?q=80&w=1562&auto=format&fit=crop'); 
            background-size: cover; 
            background-position: center;
            padding: 0 20px;
        }
        .welcome-section h1 { font-size: 55px; color: #fff; margin-bottom: 15px; }
        .welcome-section h1 span { color: #00d2ff; }
        .welcome-section p { font-size: 20px; color: #ccc; max-width: 700px; margin-bottom: 35px; }
        
        /* Kitufe cha kuelekea Shop */
        .cta-button { 
            background: #00d2ff; 
            color: #000; 
            padding: 18px 45px; 
            text-decoration: none; 
            font-weight: 700; 
            border-radius: 50px; 
            font-size: 18px; 
            transition: 0.4s; 
            box-shadow: 0 5px 20px rgba(0, 210, 255, 0.4);
        }
        .cta-button:hover { 
            background: #fff; 
            transform: translateY(-5px); 
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
        }

        /* Neno la Ukarimu Chini */
        .motto { padding: 60px 10%; text-align: center; background: #151515; }
        .motto h2 { font-size: 32px; margin-bottom: 20px; color: #00d2ff; }
        .motto p { font-style: italic; color: #999; font-size: 18px; }
    </style>
</head>
<body>

    <nav>
        <div class="logo">B_CASH</div>
        <div class="nav-links">
            <a href="index.php">Nyumbani</a>
            <a href="shop.php">Dukani (Shop)</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="logout.php" style="color: #ff4d4d;">Ondoka</a>
            <?php else: ?>
                <a href="login.php">Ingia</a>
                <a href="register.php">Jisajili</a>
            <?php endif; ?>
        </div>
    </nav>

    <section class="welcome-section">
        <h1>Karibu <span>B_CASH</span>, <?php echo $username; ?>!</h1>
        <p>Tunafurahi kukuona leo. Umefika sehemu sahihi ambapo teknolojia na uaminifu vinakutana. Je, uko tayari kupata simu ya ndoto yako?</p>
        <a href="shop.php" class="cta-button">ANZA KUSHOP SASA</a>
    </section>

    <section class="motto">
        <h2>"Ubora Unaongea, Bei Inatabasamu"</h2>
        <p>B_CASH: Sisi hatuuzi simu tu, tunatengeneza daraja kati yako na ulimwengu wa kidijitali kwa huduma bora na za uhakika.</p>
    </section>

</body>
</html>