<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Baklend Bakery – Fresh Bakes, Better Days</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#FBF3E7;}

/* NAV */
.navbar{background:#2B160A;padding:14px 28px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 10px rgba(0,0,0,.25);}
.logo{color:white;font-size:22px;font-weight:bold;text-decoration:none;display:flex;align-items:center;gap:8px;}
.nav-links{display:flex;align-items:center;}
.nav-links a{color:#EADFCF;text-decoration:none;margin-left:20px;font-weight:600;font-size:14px;}
.nav-links a:hover{color:#E8A33D;}
.nav-links .btn-login{background:#E8A33D;color:#2B160A;padding:8px 20px;border-radius:22px;margin-left:22px;font-weight:bold;}
.nav-links .btn-login:hover{background:#f3b563;color:#2B160A;}

/* HERO */
.hero{position:relative;background:linear-gradient(120deg,#241207 0%,#3a2010 100%);padding:60px 6% 70px;display:flex;align-items:center;gap:40px;overflow:hidden;flex-wrap:wrap;}
.hero-text{flex:1;min-width:280px;position:relative;z-index:2;}
.hero-kicker{color:#E8A33D;font-size:13px;letter-spacing:3px;font-weight:bold;text-transform:uppercase;margin-bottom:14px;}
.hero-text h1{font-family:Georgia,'Times New Roman',serif;font-size:52px;line-height:1.15;color:#FBF3E7;margin-bottom:16px;}
.hero-text h1 em{color:#E8A33D;font-style:italic;}
.hero-text p{color:#D8C6B0;font-size:16px;max-width:440px;margin-bottom:28px;line-height:1.6;}
.hero-btns a{display:inline-block;margin:6px 10px 6px 0;padding:14px 30px;border-radius:26px;font-weight:bold;font-size:15px;text-decoration:none;}
.btn-shop{background:#E8A33D;color:#2B160A;}
.btn-shop:hover{background:#f3b563;}
.btn-signup{background:transparent;color:#FBF3E7;border:2px solid #6b4a30;}
.btn-signup:hover{background:rgba(255,255,255,.08);}

.hero-collage{flex:1;min-width:280px;display:grid;grid-template-columns:1fr 1fr;gap:16px;position:relative;z-index:2;}
.hero-collage img{width:100%;height:150px;object-fit:cover;border-radius:16px;box-shadow:0 12px 26px rgba(0,0,0,.4);border:3px solid rgba(255,255,255,.08);}
.hero-collage .tall{grid-row:span 2;height:316px;}

/* CATEGORIES */
.section{max-width:1100px;margin:50px auto;padding:0 16px;}
.sec-title{font-size:22px;color:#6F4436;font-weight:bold;margin-bottom:20px;text-align:center;}
.cats{display:flex;flex-wrap:wrap;gap:14px;justify-content:center;}
.cat{background:white;border-radius:14px;padding:20px 16px;text-align:center;width:130px;box-shadow:0 2px 8px rgba(0,0,0,.09);text-decoration:none;color:#333;transition:.2s;}
.cat:hover{transform:translateY(-3px);box-shadow:0 5px 16px rgba(139,94,52,.25);}
.cat .ic{font-size:36px;margin-bottom:8px;}
.cat .nm{font-size:13px;font-weight:bold;color:#555;}

/* FEATURES */
.feat-wrap{background:#FFF8ED;padding:50px 6% 60px;text-align:center;}
.feat-kicker{color:#B08150;font-size:12px;letter-spacing:3px;font-weight:bold;text-transform:uppercase;margin-bottom:8px;}
.feat-heading{font-size:26px;color:#3B2415;font-weight:bold;margin-bottom:36px;}
.feats{display:flex;flex-wrap:wrap;gap:20px;justify-content:center;}
.feat{background:white;border-radius:14px;padding:28px 20px;text-align:center;width:200px;box-shadow:0 4px 14px rgba(74,46,28,.08);transition:.2s;}
.feat:hover{transform:translateY(-5px);box-shadow:0 10px 22px rgba(74,46,28,.15);}
.feat .ic-wrap{width:56px;height:56px;border-radius:50%;background:#F6E2C9;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:26px;}
.feat h3{font-size:15px;color:#3B2415;margin-bottom:6px;}
.feat p{font-size:12.5px;color:#8a7563;line-height:1.5;}

/* TRUST BAR */
.trust-bar{background:#2B160A;color:#EADFCF;padding:26px 6%;display:flex;flex-wrap:wrap;gap:20px;justify-content:space-around;}
.trust-item{display:flex;align-items:center;gap:12px;min-width:200px;}
.trust-item .ic{font-size:26px;color:#E8A33D;}
.trust-item h4{font-size:14px;color:white;margin-bottom:2px;}
.trust-item p{font-size:12px;color:#B9A78E;}

/* FOOTER BAR */
.foot{background:#1c0f06;color:#B9A78E;text-align:center;padding:16px;font-size:13px;}
</style>
</head>
<body>

<div class="navbar">
    <a class="logo" href="index.php">🍞 Baklend Bakery</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="home.php">My Account</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="signup.php">Sign Up</a>
            <a href="login.php" class="btn-login">Login</a>
        <?php endif; ?>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <div class="hero-text">
        <div class="hero-kicker">Baklend Bakery</div>
        <h1>Fresh Bakes,<br><em>Better Days</em></h1>
        <p>Handcrafted breads, cakes, cookies and pastries — baked fresh every morning and delivered right to your doorstep.</p>
        <div class="hero-btns">
            <a href="<?= isset($_SESSION['user_id']) ? 'product.php' : 'login.php' ?>" class="btn-shop">🧁 Explore Menu</a>
            <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="signup.php" class="btn-signup">Create Account</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero-collage">
        <img class="tall" src="images/bread.jpg" alt="Fresh Bread">
        <img src="images/cake.jpg" alt="Cake">
        <img src="images/bun.jpg" alt="Buns">
    </div>
</div>

<!-- CATEGORIES -->
<div class="section">
    <div class="sec-title">🧁 Shop by Category</div>
    <div class="cats">
        <a href="product.php?category=All" class="cat"><div class="ic">🧁</div><div class="nm">All Items</div></a>
        <a href="product.php?category=Breads" class="cat"><div class="ic">🍞</div><div class="nm">Breads</div></a>
        <a href="product.php?category=Cakes" class="cat"><div class="ic">🎂</div><div class="nm">Cakes</div></a>
        <a href="product.php?category=Cookies" class="cat"><div class="ic">🍪</div><div class="nm">Cookies</div></a>
        <a href="product.php?category=Pastries" class="cat"><div class="ic">🥐</div><div class="nm">Pastries</div></a>
    </div>
</div>

<!-- FEATURES -->
<div class="feat-wrap">
    <div class="feat-kicker">Why Choose Us</div>
    <div class="feat-heading">Everything You Love, Freshly Baked</div>
    <div class="feats">
        <div class="feat"><div class="ic-wrap">🚚</div><h3>Fast Delivery</h3><p>Same-day delivery on orders above ₹200</p></div>
        <div class="feat"><div class="ic-wrap">✅</div><h3>Fresh Quality</h3><p>100% fresh, oven-baked products daily</p></div>
        <div class="feat"><div class="ic-wrap">💰</div><h3>Best Prices</h3><p>Great taste at honest, everyday prices</p></div>
        <div class="feat"><div class="ic-wrap">🔒</div><h3>Secure Payment</h3><p>Safe & easy checkout, every time</p></div>
        <div class="feat"><div class="ic-wrap">🧁</div><h3>Easy Ordering</h3><p>Simple, friendly interface for everyone</p></div>
    </div>
</div>

<!-- TRUST BAR -->
<div class="trust-bar">
    <div class="trust-item"><div class="ic">🌿</div><div><h4>Fresh Ingredients</h4><p>We use the best & freshest ingredients in every bake.</p></div></div>
    <div class="trust-item"><div class="ic">🛡️</div><div><h4>Hygienic Preparation</h4><p>Hygiene and quality are our top priorities.</p></div></div>
    <div class="trust-item"><div class="ic">🚚</div><div><h4>On Time Delivery</h4><p>We ensure your orders reach you on time.</p></div></div>
    <div class="trust-item"><div class="ic">😊</div><div><h4>Customer Satisfaction</h4><p>Your happiness is our success.</p></div></div>
</div>

<div class="foot">© 2026 Baklend Bakery | Made with ❤️</div>

</body>
</html>
