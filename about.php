<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$cart_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM cart WHERE user_id='".$_SESSION['user_id']."'"))[0];
?>
<!DOCTYPE html>
<html>
<head>
<title>About Us – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#E3F2FD;}
.navbar{background:#0288D1;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
.logo{color:white;font-size:20px;font-weight:bold;}
.nav-links a{color:white;text-decoration:none;margin-left:16px;font-weight:bold;font-size:14px;}
.nav-links a:hover{text-decoration:underline;}
.cart-badge{background:white;color:#0288D1;padding:5px 12px;border-radius:16px;font-weight:bold;}
.hero{text-align:center;padding:36px 20px 24px;background:linear-gradient(180deg,#E3F2FD,#BBDEFB);}
.hero h1{color:#0277BD;font-size:30px;margin-bottom:6px;}
.hero p{color:#01579B;font-size:16px;}
.section{max-width:860px;margin:30px auto;padding:0 16px;}
.story{background:white;border-radius:14px;padding:26px;box-shadow:0 3px 10px rgba(0,0,0,.08);margin-bottom:24px;text-align:center;}
.story h2{color:#0288D1;margin-bottom:12px;}
.story p{color:#555;line-height:1.7;font-size:15px;}
.cards{display:flex;flex-wrap:wrap;gap:18px;justify-content:center;margin-bottom:24px;}
.card{background:white;border-radius:14px;padding:22px 18px;text-align:center;width:200px;box-shadow:0 3px 10px rgba(0,0,0,.08);}
.card .ic{font-size:36px;margin-bottom:10px;}
.card h3{color:#0288D1;margin-bottom:6px;font-size:15px;}
.card p{font-size:13px;color:#777;}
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
    <h1>About Our Grocery Store 🛒</h1>
    <p>Fresh • Reliable • Affordable</p>
</div>

<div class="section">
    <div class="story">
        <h2>Our Story</h2>
        <p>FreshCart was created to make daily grocery shopping easier and faster. We understand the importance of fresh food and quality products in every home. That's why we bring farm-fresh fruits, vegetables, dairy, and daily essentials directly to your doorstep.</p>
    </div>

    <div class="cards">
        <div class="card"><div class="ic">🥦</div><h3>Fresh Products</h3><p>Handpicked fresh groceries every day.</p></div>
        <div class="card"><div class="ic">🚚</div><h3>Fast Delivery</h3><p>Quick delivery right at your doorstep.</p></div>
        <div class="card"><div class="ic">💰</div><h3>Affordable Prices</h3><p>Best quality at budget-friendly rates.</p></div>
        <div class="card"><div class="ic">🛍️</div><h3>Wide Variety</h3><p>Fruits, Vegetables, Dairy, Snacks & Bakery.</p></div>
    </div>

    <div class="story">
        <h2>Our Mission</h2>
        <p>To simplify grocery shopping through technology and provide customers with the best shopping experience from the comfort of their homes.</p>
    </div>
</div>
</body>
</html>
