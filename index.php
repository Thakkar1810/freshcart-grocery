<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>FreshCart – Online Grocery Store</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#E3F2FD;}

/* NAV */
.navbar{background:#0288D1;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
.logo{color:white;font-size:22px;font-weight:bold;text-decoration:none;}
.nav-links a{color:white;text-decoration:none;margin-left:18px;font-weight:bold;font-size:14px;}
.nav-links a:hover{text-decoration:underline;}
.nav-links .btn-login{background:white;color:#0288D1;padding:7px 16px;border-radius:20px;}

/* HERO */
.hero{text-align:center;padding:50px 20px 30px;background:linear-gradient(180deg,#E3F2FD 0%,#BBDEFB 100%);}
.hero h1{color:#0277BD;font-size:38px;margin-bottom:8px;}
.hero p{color:#01579B;font-size:17px;margin-bottom:24px;}
.hero-btns a{display:inline-block;margin:6px 8px;padding:12px 28px;border-radius:25px;font-weight:bold;font-size:15px;text-decoration:none;}
.btn-shop{background:#0288D1;color:white;}
.btn-shop:hover{background:#01579B;}
.btn-signup{background:white;color:#0288D1;border:2px solid #0288D1;}
.btn-signup:hover{background:#E3F2FD;}
.hero-img{margin:24px auto 0;max-width:820px;width:90%;}
.hero-img img{width:100%;border-radius:16px;max-height:340px;object-fit:cover;}

/* CATEGORIES */
.section{max-width:1100px;margin:36px auto;padding:0 16px;}
.sec-title{font-size:22px;color:#0277BD;font-weight:bold;margin-bottom:20px;text-align:center;}
.cats{display:flex;flex-wrap:wrap;gap:14px;justify-content:center;}
.cat{background:white;border-radius:14px;padding:20px 16px;text-align:center;width:130px;box-shadow:0 2px 8px rgba(0,0,0,.09);text-decoration:none;color:#333;transition:.2s;}
.cat:hover{transform:translateY(-3px);box-shadow:0 5px 16px rgba(2,136,209,.2);}
.cat .ic{font-size:36px;margin-bottom:8px;}
.cat .nm{font-size:13px;font-weight:bold;color:#555;}

/* FEATURES */
.feats{display:flex;flex-wrap:wrap;gap:16px;justify-content:center;padding:10px 16px 40px;}
.feat{background:white;border-radius:12px;padding:22px 18px;text-align:center;width:210px;box-shadow:0 2px 8px rgba(0,0,0,.07);}
.feat .ic{font-size:32px;margin-bottom:8px;}
.feat h3{font-size:15px;color:#0288D1;margin-bottom:6px;}
.feat p{font-size:13px;color:#777;}

/* FOOTER BAR */
.foot{background:#01579B;color:white;text-align:center;padding:14px;font-size:13px;}
</style>
</head>
<body>

<div class="navbar">
    <a class="logo" href="index.php">🛒 FreshCart</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="home.php">My Account</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn-login">Login</a>
            <a href="signup.php">Sign Up</a>
        <?php endif; ?>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>🛒 Welcome to FreshCart</h1>
    <p>Fresh groceries delivered right to your doorstep</p>
    <div class="hero-btns">
        <a href="<?= isset($_SESSION['user_id']) ? 'product.php' : 'login.php' ?>" class="btn-shop">Shop Now</a>
        <?php if(!isset($_SESSION['user_id'])): ?>
        <a href="signup.php" class="btn-signup">Create Account</a>
        <?php endif; ?>
    </div>
    <div class="hero-img"><img src="images/home.jpg" alt="Grocery Store"></div>
</div>

<!-- CATEGORIES -->
<div class="section">
    <div class="sec-title">🥦 Shop by Category</div>
    <div class="cats">
        <a href="product.php?category=All" class="cat"><div class="ic">🛍️</div><div class="nm">All Items</div></a>
        <a href="product.php?category=Fruits" class="cat"><div class="ic">🍎</div><div class="nm">Fruits</div></a>
        <a href="product.php?category=Vegetables" class="cat"><div class="ic">🥕</div><div class="nm">Vegetables</div></a>
        <a href="product.php?category=Dairy" class="cat"><div class="ic">🥛</div><div class="nm">Dairy</div></a>
        <a href="product.php?category=Snacks" class="cat"><div class="ic">🍪</div><div class="nm">Snacks</div></a>
        <a href="product.php?category=Bakery" class="cat"><div class="ic">🍞</div><div class="nm">Bakery</div></a>
    </div>
</div>

<!-- FEATURES -->
<div class="feats">
    <div class="feat"><div class="ic">🚚</div><h3>Fast Delivery</h3><p>Same-day delivery on orders above ₹200</p></div>
    <div class="feat"><div class="ic">✅</div><h3>Fresh Quality</h3><p>100% fresh products sourced daily</p></div>
    <div class="feat"><div class="ic">💰</div><h3>Best Prices</h3><p>Lowest prices guaranteed every day</p></div>
    <div class="feat"><div class="ic">🔒</div><h3>Secure Payment</h3><p>Safe & easy checkout process</p></div>
</div>

<div class="foot">© 2026 FreshCart – Vidhi's Online Grocery Store | Made with ❤️</div>

</body>
</html>
