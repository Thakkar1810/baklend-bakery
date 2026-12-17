<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$uid = $_SESSION['user_id'];
$cart_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM cart WHERE user_id='$uid'"))[0];
$uname = $_SESSION['user_name'];
$showcase = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id ASC LIMIT 6");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Home – Baklend Bakery</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#FBF3E7;}
.navbar{background:#2B160A;padding:14px 28px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 10px rgba(0,0,0,.25);}
.logo{color:white;font-size:20px;font-weight:bold;}
.nav-links a{color:white;text-decoration:none;margin-left:16px;font-weight:bold;font-size:14px;}
.nav-links a:hover{text-decoration:underline;}
.cart-badge{background:#E8A33D;color:#2B160A;padding:5px 12px;border-radius:16px;font-weight:bold;}
.hero{text-align:center;padding:44px 20px 30px;background:linear-gradient(120deg,#241207 0%,#3a2010 100%);}
.hero h1{color:#FBF3E7;font-size:32px;}
.hero h1 span{color:#E8A33D;}
.hero p{color:#D8C6B0;font-size:15px;margin:8px 0 20px;}
.hero-img img{width:90%;max-width:750px;border-radius:16px;margin-top:10px;box-shadow:0 12px 30px rgba(0,0,0,.35);border:3px solid rgba(255,255,255,.08);}
.welcome-bar{background:#F5E6CC;border-top:1px solid #D9BE93;border-bottom:1px solid #D9BE93;padding:10px 24px;font-size:14px;color:#4A2E1C;display:flex;justify-content:space-between;}
.section{max-width:900px;margin:30px auto;padding:0 16px;}
.sec-title{font-size:20px;color:#6F4436;font-weight:bold;margin-bottom:18px;}
.boxes{display:flex;flex-wrap:wrap;gap:18px;justify-content:center;}
.box{background:white;flex:1;min-width:180px;max-width:240px;border-radius:14px;padding:24px 16px;text-align:center;box-shadow:0 3px 10px rgba(0,0,0,.09);}
.box .ic{font-size:38px;margin-bottom:10px;}
.box h3{color:#8B5E34;margin-bottom:8px;font-size:16px;}
.box p{font-size:13px;color:#777;margin-bottom:14px;}
.box a{display:inline-block;padding:9px 18px;background:#8B5E34;color:white;text-decoration:none;border-radius:8px;font-size:13px;font-weight:bold;}
.box a:hover{background:#4A2E1C;}
.cats{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-bottom:30px;}
.cat{background:white;border-radius:12px;padding:12px 20px;text-decoration:none;color:#8B5E34;font-weight:bold;font-size:13px;box-shadow:0 2px 6px rgba(0,0,0,.07);}
.cat:hover{background:#8B5E34;color:white;}

/* BAKERY PHOTO SHOWCASE - polaroid corkboard style */
.showcase-wrap{background:#F5E6CC;padding:34px 16px 40px;}
.showcase-title{text-align:center;font-size:22px;color:#6F4436;font-weight:bold;margin-bottom:6px;}
.showcase-sub{text-align:center;font-size:13px;color:#8B5E34;margin-bottom:26px;}
.gallery{display:flex;flex-wrap:wrap;gap:30px;justify-content:center;max-width:1000px;margin:0 auto;padding:10px 0;}
.polaroid{background:white;padding:10px 10px 30px;width:170px;text-align:center;box-shadow:0 6px 14px rgba(74,46,28,.2);position:relative;transition:.25s ease;cursor:default;}
.polaroid img{width:100%;height:140px;object-fit:cover;display:block;}
.polaroid .pname{margin-top:10px;font-family:Georgia,'Times New Roman',serif;font-size:13px;color:#4A2E1C;font-weight:bold;}
.polaroid .pprice{position:absolute;top:-10px;right:-10px;background:#8B5E34;color:white;font-size:11px;padding:5px 9px;border-radius:50%;font-weight:bold;box-shadow:0 3px 8px rgba(0,0,0,.25);}
.polaroid .pcat{font-size:10px;color:#B08968;letter-spacing:.5px;text-transform:uppercase;margin-top:2px;}
.polaroid:nth-child(6n+1){transform:rotate(-6deg);}
.polaroid:nth-child(6n+2){transform:rotate(4deg);}
.polaroid:nth-child(6n+3){transform:rotate(-3deg);}
.polaroid:nth-child(6n+4){transform:rotate(5deg);}
.polaroid:nth-child(6n+5){transform:rotate(-4deg);}
.polaroid:nth-child(6n+6){transform:rotate(3deg);}
.polaroid:hover{transform:rotate(0deg) translateY(-8px) scale(1.06);z-index:5;box-shadow:0 16px 30px rgba(74,46,28,.3);}
.showcase-more{text-align:center;margin-top:26px;}
.showcase-more a{display:inline-block;padding:11px 26px;background:#8B5E34;color:white;text-decoration:none;border-radius:24px;font-size:13px;font-weight:bold;}
.showcase-more a:hover{background:#4A2E1C;}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">🍞 Baklend Bakery</div>
    <div class="nav-links">
        <a href="home.php">Home</a>
        <a href="product.php">Products</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <a href="cart.php" class="cart-badge">🛒 Cart (<?= $cart_count ?>)</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="hero">
    <h1>👋 Hello, <span><?= htmlspecialchars($uname) ?></span>!</h1>
    <p>Welcome to Baklend Bakery – Freshly baked delights delivered to your doorstep</p>
    <div class="hero-img"><img src="images/home.jpg" alt="Baklend Bakery"></div>
</div>

<div class="welcome-bar">
    <span>Logged in as <strong><?= htmlspecialchars($uname) ?></strong></span>
    <a href="logout.php" style="color:#E53935;text-decoration:none;font-size:13px;">Logout →</a>
</div>

<!-- BAKERY PHOTO SHOWCASE -->
<div class="showcase-wrap">
    <div class="showcase-title">🧁 Fresh From Our Ovens</div>
    <div class="showcase-sub">A little taste of what's baking today</div>
    <div class="gallery">
    <?php while($p = mysqli_fetch_assoc($showcase)): ?>
        <div class="polaroid">
            <div class="pprice">₹<?= (int)$p['price'] ?></div>
            <img src="images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='images/home.jpg'">
            <div class="pname"><?= htmlspecialchars($p['name']) ?></div>
            <?php if($p['category']): ?><div class="pcat"><?= htmlspecialchars($p['category']) ?></div><?php endif; ?>
        </div>
    <?php endwhile; ?>
    </div>
    <div class="showcase-more"><a href="product.php">See Full Menu →</a></div>
</div>

<!-- CATEGORIES -->
<div class="section">
    <div class="sec-title">🧁 Shop by Category</div>
    <div class="cats">
        <a href="product.php?category=All" class="cat">🧁 All</a>
        <a href="product.php?category=Breads" class="cat">🍞 Breads</a>
        <a href="product.php?category=Cakes" class="cat">🎂 Cakes</a>
        <a href="product.php?category=Cookies" class="cat">🍪 Cookies</a>
        <a href="product.php?category=Pastries" class="cat">🥐 Pastries</a>
    </div>

    <div class="sec-title">What would you like to do?</div>
    <div class="boxes">
        <div class="box">
            <div class="ic">🧁</div>
            <h3>Browse Products</h3>
            <p>Explore our fresh baked goods</p>
            <a href="product.php">Shop Now</a>
        </div>
        <div class="box">
            <div class="ic">🛒</div>
            <h3>My Cart</h3>
            <p><?= $cart_count ?> item<?= $cart_count!=1?'s':'' ?> in your cart</p>
            <a href="cart.php">View Cart</a>
        </div>
        <div class="box">
            <div class="ic">ℹ️</div>
            <h3>About Us</h3>
            <p>Learn about Baklend Bakery</p>
            <a href="about.php">About</a>
        </div>
        <div class="box">
            <div class="ic">📞</div>
            <h3>Contact Us</h3>
            <p>Need help? Reach us</p>
            <a href="contact.php">Contact</a>
        </div>
    </div>
</div>

</body>
</html>
