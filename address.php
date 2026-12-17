<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$user_id = $_SESSION['user_id'];

if(isset($_POST['save'])){
    $name    = mysqli_real_escape_string($conn,$_POST['full_name']);
    $phone   = mysqli_real_escape_string($conn,$_POST['phone']);
    $addr    = mysqli_real_escape_string($conn,$_POST['address_line']);
    $city    = mysqli_real_escape_string($conn,$_POST['city']);
    $state   = mysqli_real_escape_string($conn,$_POST['state']);
    $pincode = mysqli_real_escape_string($conn,$_POST['pincode']);
    mysqli_query($conn,"INSERT INTO addresses(user_id,full_name,phone,address_line,city,state,pincode) VALUES('$user_id','$name','$phone','$addr','$city','$state','$pincode')");
    $address_id = mysqli_insert_id($conn);
    header("Location: payment.php?address_id=".$address_id); exit();
}
$cart_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM cart WHERE user_id='$user_id'"))[0];
?>
<!DOCTYPE html>
<html>
<head>
<title>Delivery Address – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#E3F2FD;}
.navbar{background:#0288D1;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
.logo{color:white;font-size:20px;font-weight:bold;}
.nav-links a{color:white;text-decoration:none;margin-left:16px;font-weight:bold;font-size:14px;}
.cart-badge{background:white;color:#0288D1;padding:5px 12px;border-radius:16px;font-weight:bold;}
.container{max-width:480px;margin:36px auto;padding:0 16px;}
.card{background:white;border-radius:14px;padding:28px;box-shadow:0 3px 10px rgba(0,0,0,.08);}
h2{color:#0277BD;text-align:center;margin-bottom:22px;}
input,textarea{width:100%;padding:10px;margin:8px 0;border:1px solid #BBDEFB;border-radius:7px;background:#F1F8FF;font-size:14px;}
textarea{height:70px;resize:none;}
.btn{width:100%;padding:13px;background:#0288D1;border:none;color:white;border-radius:8px;cursor:pointer;font-size:15px;font-weight:bold;margin-top:10px;}
.btn:hover{background:#01579B;}
</style>
</head>
<body>
<div class="navbar">
    <div class="logo">🛒 FreshCart</div>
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
        <form method="POST">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <textarea name="address_line" placeholder="Full Address" required></textarea>
            <input type="text" name="city" placeholder="City" required>
            <input type="text" name="state" placeholder="State" required>
            <input type="text" name="pincode" placeholder="Pincode" required>
            <button class="btn" name="save">Continue to Payment →</button>
        </form>
    </div>
</div>
</body>
</html>
