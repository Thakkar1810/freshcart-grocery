<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$uid = $_SESSION['user_id'];
$cart_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM cart WHERE user_id='$uid'"))[0];
$uname = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Home – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#E3F2FD;}
.navbar{background:#0288D1;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
.logo{color:white;font-size:20px;font-weight:bold;}
.nav-links a{color:white;text-decoration:none;margin-left:16px;font-weight:bold;font-size:14px;}
.nav-links a:hover{text-decoration:underline;}
.cart-badge{background:white;color:#0288D1;padding:5px 12px;border-radius:16px;font-weight:bold;}
.hero{text-align:center;padding:40px 20px 24px;background:linear-gradient(180deg,#E3F2FD,#BBDEFB);}
.hero h1{color:#0277BD;font-size:34px;}
.hero p{color:#01579B;font-size:16px;margin:8px 0 20px;}
.hero-img img{width:90%;max-width:800px;border-radius:16px;margin-top:16px;}
.welcome-bar{background:#E1F5FE;border-top:1px solid #B3E5FC;border-bottom:1px solid #B3E5FC;padding:10px 24px;font-size:14px;color:#01579B;display:flex;justify-content:space-between;}
.section{max-width:900px;margin:30px auto;padding:0 16px;}
.sec-title{font-size:20px;color:#0277BD;font-weight:bold;margin-bottom:18px;}
.boxes{display:flex;flex-wrap:wrap;gap:18px;justify-content:center;}
.box{background:white;flex:1;min-width:180px;max-width:240px;border-radius:14px;padding:24px 16px;text-align:center;box-shadow:0 3px 10px rgba(0,0,0,.09);}
.box .ic{font-size:38px;margin-bottom:10px;}
.box h3{color:#0288D1;margin-bottom:8px;font-size:16px;}
.box p{font-size:13px;color:#777;margin-bottom:14px;}
.box a{display:inline-block;padding:9px 18px;background:#0288D1;color:white;text-decoration:none;border-radius:8px;font-size:13px;font-weight:bold;}
.box a:hover{background:#01579B;}
.cats{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-bottom:30px;}
.cat{background:white;border-radius:12px;padding:12px 20px;text-decoration:none;color:#0288D1;font-weight:bold;font-size:13px;box-shadow:0 2px 6px rgba(0,0,0,.07);}
.cat:hover{background:#0288D1;color:white;}
</style>
</head>
<body>

<div class="navbar">
    <div class="logo">🛒 FreshCart</div>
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
    <h1>👋 Hello, <?= htmlspecialchars($uname) ?>!</h1>
    <p>Welcome to FreshCart – Fresh groceries delivered to your doorstep</p>
    <div class="hero-img"><img src="images/home.jpg" alt="Grocery Store"></div>
</div>

<div class="welcome-bar">
    <span>Logged in as <strong><?= htmlspecialchars($uname) ?></strong></span>
    <a href="logout.php" style="color:#E53935;text-decoration:none;font-size:13px;">Logout →</a>
</div>

<!-- CATEGORIES -->
<div class="section">
    <div class="sec-title">🥦 Shop by Category</div>
    <div class="cats">
        <a href="product.php?category=All" class="cat">🛍️ All</a>
        <a href="product.php?category=Fruits" class="cat">🍎 Fruits</a>
        <a href="product.php?category=Vegetables" class="cat">🥕 Vegetables</a>
        <a href="product.php?category=Dairy" class="cat">🥛 Dairy</a>
        <a href="product.php?category=Snacks" class="cat">🍪 Snacks</a>
        <a href="product.php?category=Bakery" class="cat">🍞 Bakery</a>
    </div>

    <div class="sec-title">What would you like to do?</div>
    <div class="boxes">
        <div class="box">
            <div class="ic">🛍️</div>
            <h3>Browse Products</h3>
            <p>Explore fresh grocery items</p>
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
            <p>Learn about FreshCart</p>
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
