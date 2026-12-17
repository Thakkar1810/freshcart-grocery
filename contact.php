<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$cart_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM cart WHERE user_id='".$_SESSION['user_id']."'"))[0];
$sent = "";
if(isset($_POST['submit'])){ $sent = "✅ Thank you! Your feedback has been received."; }
?>
<!DOCTYPE html>
<html>
<head>
<title>Contact – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#E3F2FD;}
.navbar{background:#0288D1;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
.logo{color:white;font-size:20px;font-weight:bold;}
.nav-links a{color:white;text-decoration:none;margin-left:16px;font-weight:bold;font-size:14px;}
.nav-links a:hover{text-decoration:underline;}
.cart-badge{background:white;color:#0288D1;padding:5px 12px;border-radius:16px;font-weight:bold;}
.hero{text-align:center;padding:30px 20px 18px;background:linear-gradient(180deg,#E3F2FD,#BBDEFB);}
.hero h1{color:#0277BD;font-size:28px;}
.container{max-width:900px;margin:28px auto;padding:0 16px;}
.info-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px;}
.info-box{background:white;border-radius:12px;padding:20px;box-shadow:0 2px 8px rgba(0,0,0,.08);}
.info-box .ic{font-size:28px;margin-bottom:8px;}
.info-box h3{color:#0288D1;margin-bottom:6px;font-size:14px;}
.info-box p{font-size:13px;color:#555;line-height:1.6;}
.form-card{background:white;border-radius:14px;padding:28px;box-shadow:0 2px 8px rgba(0,0,0,.08);}
.form-card h2{color:#0277BD;margin-bottom:18px;text-align:center;}
input,textarea,select{width:100%;padding:10px;margin-bottom:14px;border:1px solid #BBDEFB;border-radius:8px;background:#F1F8FF;font-size:14px;}
textarea{height:90px;resize:none;}
.btn{width:100%;padding:12px;background:#0288D1;border:none;color:white;border-radius:8px;cursor:pointer;font-size:15px;font-weight:bold;}
.btn:hover{background:#01579B;}
.success{background:#E8F5E9;color:#2E7D32;padding:12px;border-radius:8px;text-align:center;margin-bottom:14px;font-size:14px;}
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

<div class="hero"><h1>📞 Contact Our Store</h1></div>

<div class="container">
    <div class="info-grid">
        <div class="info-box"><div class="ic">📍</div><h3>Store Address</h3><p>FreshCart Store,<br>Near Market Road,<br>Anand, Gujarat</p></div>
        <div class="info-box"><div class="ic">📞</div><h3>Phone</h3><p>+91 9876543210</p></div>
        <div class="info-box"><div class="ic">📧</div><h3>Email</h3><p>freshcart@gmail.com</p></div>
        <div class="info-box"><div class="ic">🕐</div><h3>Working Hours</h3><p>Mon – Sun<br>8:00 AM – 9:00 PM</p></div>
    </div>

    <div class="form-card">
        <h2>💬 Customer Feedback</h2>
        <?php if($sent): ?><div class="success"><?= $sent ?></div><?php endif; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <select name="rating" required>
                <option value="">Select Rating</option>
                <option>⭐⭐⭐⭐⭐ Excellent</option>
                <option>⭐⭐⭐⭐ Very Good</option>
                <option>⭐⭐⭐ Good</option>
                <option>⭐⭐ Average</option>
                <option>⭐ Poor</option>
            </select>
            <textarea name="message" placeholder="Write your feedback..." required></textarea>
            <button class="btn" name="submit">Submit Feedback</button>
        </form>
    </div>
</div>
</body>
</html>
