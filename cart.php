<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$user_id = $_SESSION['user_id'];

if(isset($_GET['plus'])){
    $cid = (int)$_GET['plus'];
    mysqli_query($conn,"UPDATE cart SET quantity=quantity+1 WHERE cart_id='$cid' AND user_id='$user_id'");
    header("Location: cart.php"); exit();
}
if(isset($_GET['minus'])){
    $cid = (int)$_GET['minus'];
    mysqli_query($conn,"UPDATE cart SET quantity=quantity-1 WHERE cart_id='$cid' AND user_id='$user_id' AND quantity>1");
    header("Location: cart.php"); exit();
}
if(isset($_GET['remove'])){
    $cid = (int)$_GET['remove'];
    mysqli_query($conn,"DELETE FROM cart WHERE cart_id='$cid' AND user_id='$user_id'");
    header("Location: cart.php"); exit();
}

$cart_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM cart WHERE user_id='$user_id'"))[0];
?>
<!DOCTYPE html>
<html>
<head>
<title>My Cart – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#E3F2FD;}
.navbar{background:#0288D1;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
.logo{color:white;font-size:20px;font-weight:bold;}
.nav-links a{color:white;text-decoration:none;margin-left:16px;font-weight:bold;font-size:14px;}
.nav-links a:hover{text-decoration:underline;}
.cart-badge{background:white;color:#0288D1;padding:5px 12px;border-radius:16px;font-weight:bold;}

.container{max-width:860px;margin:30px auto;padding:0 16px;}
.card{background:white;border-radius:14px;padding:24px;box-shadow:0 3px 10px rgba(0,0,0,.08);}
h2{color:#0277BD;margin-bottom:20px;font-size:22px;}

.item{display:flex;align-items:center;gap:18px;padding:14px 0;border-bottom:1px solid #eee;}
.item img{width:75px;height:75px;object-fit:cover;border-radius:10px;}
.item-info{flex:1;}
.item-info h4{color:#0277BD;margin-bottom:4px;font-size:15px;}
.item-info .price{color:#555;font-size:13px;}
.qty{display:flex;align-items:center;gap:10px;margin-top:8px;}
.qty a{padding:4px 10px;background:#0288D1;color:white;text-decoration:none;border-radius:5px;font-size:14px;}
.qty a:hover{background:#01579B;}
.qty span{font-size:15px;font-weight:bold;min-width:20px;text-align:center;}
.item-total{font-weight:bold;color:#0277BD;font-size:15px;min-width:70px;text-align:right;}
.remove{color:#E53935;text-decoration:none;font-size:20px;margin-left:10px;}
.remove:hover{color:#b71c1c;}

.total-bar{text-align:right;font-size:19px;font-weight:bold;color:#0277BD;margin-top:20px;padding:14px 0 0;border-top:2px solid #E3F2FD;}
.checkout-btn{display:block;width:100%;padding:13px;background:#0288D1;color:white;border:none;border-radius:10px;cursor:pointer;font-size:16px;font-weight:bold;margin-top:16px;text-align:center;text-decoration:none;}
.checkout-btn:hover{background:#01579B;}
.empty{text-align:center;padding:40px;color:#888;}
.empty a{color:#0288D1;font-weight:bold;}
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

<div class="container">
    <div class="card">
        <h2>🛒 My Cart</h2>
        <?php
        $total = 0;
        $result = mysqli_query($conn,"SELECT cart.cart_id, cart.quantity, products.name, products.price, products.image FROM cart JOIN products ON cart.product_id=products.product_id WHERE cart.user_id='$user_id'");
        $rows = [];
        while($row = mysqli_fetch_assoc($result)) $rows[] = $row;

        if(count($rows)==0):
        ?>
        <div class="empty">
            <p style="font-size:18px;margin-bottom:12px;">Your cart is empty 🛒</p>
            <a href="product.php">Browse Products</a>
        </div>
        <?php else: ?>
        <?php foreach($rows as $row):
            $item_total = $row['price'] * $row['quantity'];
            $total += $item_total;
        ?>
        <div class="item">
            <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="" onerror="this.src='images/home.jpg'">
            <div class="item-info">
                <h4><?= htmlspecialchars($row['name']) ?></h4>
                <div class="price">₹ <?= $row['price'] ?> each</div>
                <div class="qty">
                    <a href="cart.php?minus=<?= $row['cart_id'] ?>">−</a>
                    <span><?= $row['quantity'] ?></span>
                    <a href="cart.php?plus=<?= $row['cart_id'] ?>">+</a>
                </div>
            </div>
            <div class="item-total">₹ <?= $item_total ?></div>
            <a class="remove" href="cart.php?remove=<?= $row['cart_id'] ?>" title="Remove">❌</a>
        </div>
        <?php endforeach; ?>

        <div class="total-bar">Total: ₹ <?= $total ?></div>
        <a class="checkout-btn" href="address.php">Proceed to Checkout →</a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
