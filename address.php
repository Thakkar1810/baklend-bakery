<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$user_id = $_SESSION['user_id'];

$err = "";
if(isset($_POST['save'])){
    $name    = mysqli_real_escape_string($conn,$_POST['full_name']);
    $phone   = mysqli_real_escape_string($conn,trim($_POST['phone']));
    $addr    = mysqli_real_escape_string($conn,$_POST['address_line']);
    $city    = mysqli_real_escape_string($conn,$_POST['city']);
    $state   = mysqli_real_escape_string($conn,$_POST['state']);
    $pincode = mysqli_real_escape_string($conn,trim($_POST['pincode']));

    if(!preg_match('/^[6-9][0-9]{9}$/', $phone)){
        $err = "Please enter a valid 10-digit phone number";
    } else if(!preg_match('/^[0-9]{6}$/', $pincode)){
        $err = "Please enter a valid 6-digit pincode";
    } else {
        mysqli_query($conn,"INSERT INTO addresses(user_id,full_name,phone,address_line,city,state,pincode) VALUES('$user_id','$name','$phone','$addr','$city','$state','$pincode')");
        $address_id = mysqli_insert_id($conn);
        header("Location: payment.php?address_id=".$address_id); exit();
    }
}
$cart_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM cart WHERE user_id='$user_id'"))[0];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Delivery Address – Baklend Bakery</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#FBF3E7;}
.navbar{background:#2B160A;padding:14px 28px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 10px rgba(0,0,0,.25);}
.logo{color:white;font-size:20px;font-weight:bold;}
.nav-links a{color:white;text-decoration:none;margin-left:16px;font-weight:bold;font-size:14px;}
.cart-badge{background:#E8A33D;color:#2B160A;padding:5px 12px;border-radius:16px;font-weight:bold;}
.container{max-width:480px;margin:36px auto;padding:0 16px;}
.card{background:white;border-radius:14px;padding:28px;box-shadow:0 3px 10px rgba(0,0,0,.08);}
h2{color:#6F4436;text-align:center;margin-bottom:22px;}
input,textarea{width:100%;padding:10px;margin:8px 0;border:1px solid #E8D5B7;border-radius:7px;background:#FDF6EC;font-size:14px;}
textarea{height:70px;resize:none;}
.btn{width:100%;padding:13px;background:#8B5E34;border:none;color:white;border-radius:8px;cursor:pointer;font-size:15px;font-weight:bold;margin-top:10px;}
.btn:hover{background:#4A2E1C;}
</style>
</head>
<body>
<div class="navbar">
    <div class="logo">🍞 Baklend Bakery</div>
    <div class="nav-links">
        <a href="home.php">Home</a>
        <a href="product.php">Products</a>
        <a href="cart.php" class="cart-badge">🛒 Cart (<?= $cart_count ?>)</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<div class="container">
    <div class="card">
        <h2>📍 Delivery Address</h2>
        <?php if($err): ?><div style="color:red;text-align:center;margin-bottom:10px;font-size:14px;">❌ <?= $err ?></div><?php endif; ?>
        <form method="POST">
            <input type="text" name="full_name" placeholder="Full Name" pattern="[A-Za-z ]{2,}" title="Name should only contain letters" required>
            <input type="tel" name="phone" placeholder="Phone Number (10 digits)" pattern="[6-9][0-9]{9}" maxlength="10" title="Enter a valid 10-digit phone number" required>
            <textarea name="address_line" placeholder="Full Address" required></textarea>
            <input type="text" name="city" placeholder="City" pattern="[A-Za-z ]{2,}" title="City should only contain letters" required>
            <input type="text" name="state" placeholder="State" pattern="[A-Za-z ]{2,}" title="State should only contain letters" required>
            <input type="text" name="pincode" placeholder="Pincode (6 digits)" pattern="[0-9]{6}" maxlength="6" title="Enter a valid 6-digit pincode" required>
            <button class="btn" name="save">Continue to Payment →</button>
        </form>
    </div>
</div>
</body>
</html>
