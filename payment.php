<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$user_id    = $_SESSION['user_id'];
$address_id = (int)($_GET['address_id'] ?? 0);
$order_id   = "";

/* CALCULATE TOTAL */
$total = 0;
$cart_items = mysqli_query($conn,"SELECT cart.product_id, cart.quantity, products.price FROM cart JOIN products ON cart.product_id=products.product_id WHERE cart.user_id='$user_id'");
$cart_arr = [];
while($row = mysqli_fetch_assoc($cart_items)){
    $total += $row['price'] * $row['quantity'];
    $cart_arr[] = $row;
}

/* PLACE ORDER */
if(isset($_POST['place_order'])){
    if($address_id == 0){ $err = "Address missing!"; }
    else {
        mysqli_query($conn,"INSERT INTO orders(user_id,address_id,total_amount,order_status) VALUES('$user_id','$address_id','$total','Pending')");
        $order_id = mysqli_insert_id($conn);
        foreach($cart_arr as $item){
            $pid   = $item['product_id'];
            $qty   = $item['quantity'];
            $price = $item['price'];
            $itot  = $price * $qty;
            mysqli_query($conn,"INSERT INTO order_items(order_id,product_id,price,quantity,total) VALUES('$order_id','$pid','$price','$qty','$itot')");
        }
        /* CLEAR CART */
        mysqli_query($conn,"DELETE FROM cart WHERE user_id='$user_id'");
        header("Location: invoice.php?order_id=".$order_id); exit();
    }
}
$cart_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM cart WHERE user_id='$user_id'"))[0];
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#E3F2FD;}
.navbar{background:#0288D1;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
.logo{color:white;font-size:20px;font-weight:bold;}
.nav-links a{color:white;text-decoration:none;margin-left:16px;font-weight:bold;font-size:14px;}
.cart-badge{background:white;color:#0288D1;padding:5px 12px;border-radius:16px;font-weight:bold;}
.container{max-width:480px;margin:36px auto;padding:0 16px;}
.card{background:white;border-radius:14px;padding:28px;box-shadow:0 3px 10px rgba(0,0,0,.08);}
h2{color:#0277BD;text-align:center;margin-bottom:20px;}
.total-box{background:#E3F2FD;border-radius:10px;padding:14px;text-align:center;font-size:20px;font-weight:bold;color:#0277BD;margin-bottom:22px;}
.opt{display:flex;align-items:center;gap:10px;padding:12px;margin:8px 0;border:1px solid #BBDEFB;border-radius:10px;cursor:pointer;background:#F1F8FF;}
.opt:hover{border-color:#0288D1;background:#E3F2FD;}
.opt input{width:auto;margin:0;}
.btn{width:100%;padding:13px;background:#43A047;border:none;color:white;border-radius:8px;cursor:pointer;font-size:15px;font-weight:bold;margin-top:16px;}
.btn:hover{background:#2E7D32;}
.err{color:red;text-align:center;margin-bottom:10px;}
</style>
</head>
<body>
<div class="navbar">
    <div class="logo">🛒 FreshCart</div>
    <div class="nav-links">
        <a href="home.php">Home</a>
        <a href="cart.php" class="cart-badge">🛒 Cart (<?= $cart_count ?>)</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<div class="container">
    <div class="card">
        <h2>💳 Select Payment Method</h2>
        <?php if(isset($err)): ?><div class="err"><?= $err ?></div><?php endif; ?>
        <div class="total-box">Total: ₹ <?= $total ?></div>
        <form method="POST">
            <label class="opt"><input type="radio" name="payment" value="cod" required> 💵 Cash on Delivery</label>
            <label class="opt"><input type="radio" name="payment" value="gpay"> 📱 Google Pay</label>
            <label class="opt"><input type="radio" name="payment" value="paytm"> 📲 Paytm</label>
            <label class="opt"><input type="radio" name="payment" value="card"> 💳 Debit / Credit Card</label>
            <button class="btn" name="place_order">✅ Place Order</button>
        </form>
    </div>
</div>
</body>
</html>
