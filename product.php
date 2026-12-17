<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$user_id = $_SESSION['user_id'];
$msg = "";

/* ADD TO CART */
if(isset($_POST['add'])){
    $pid = (int)$_POST['product_id'];
    $check = mysqli_query($conn,"SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$pid'");
    if(mysqli_num_rows($check)>0){
        mysqli_query($conn,"UPDATE cart SET quantity=quantity+1 WHERE user_id='$user_id' AND product_id='$pid'");
        $msg = "Quantity updated in cart!";
    } else {
        mysqli_query($conn,"INSERT INTO cart(user_id,product_id,quantity) VALUES('$user_id','$pid',1)");
        $msg = "Added to cart!";
    }
}

/* BUY NOW */
if(isset($_POST['buy'])){
    $pid = (int)$_POST['product_id'];
    $check = mysqli_query($conn,"SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$pid'");
    if(mysqli_num_rows($check)==0){
        mysqli_query($conn,"INSERT INTO cart(user_id,product_id,quantity) VALUES('$user_id','$pid',1)");
    }
    header("Location: cart.php"); exit();
}

/* CATEGORY FILTER */
$cat = isset($_GET['category']) ? $_GET['category'] : "All";
if($cat != "" && $cat != "All"){
    $cat_safe = mysqli_real_escape_string($conn,$cat);
    $result = mysqli_query($conn,"SELECT * FROM products WHERE category='$cat_safe' ORDER BY product_id");
} else {
    $result = mysqli_query($conn,"SELECT * FROM products ORDER BY product_id");
}

$cart_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM cart WHERE user_id='$user_id'"))[0];
?>
<!DOCTYPE html>
<html>
<head>
<title>Products – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#E3F2FD;}
.navbar{background:#0288D1;padding:14px 24px;display:flex;justify-content:space-between;align-items:center;}
.logo{color:white;font-size:20px;font-weight:bold;}
.nav-links a{color:white;text-decoration:none;margin-left:16px;font-weight:bold;font-size:14px;}
.nav-links a:hover{text-decoration:underline;}
.cart-badge{background:white;color:#0288D1;padding:5px 12px;border-radius:16px;font-weight:bold;}

.msg-bar{background:#E8F5E9;color:#2E7D32;text-align:center;padding:10px;font-size:14px;font-weight:bold;}

.page-title{text-align:center;font-size:28px;color:#0277BD;padding:20px;font-weight:bold;}

/* CATEGORIES */
.cats{text-align:center;margin:0 16px 20px;}
.cats a{display:inline-block;padding:8px 18px;margin:4px;border-radius:20px;border:1px solid #0288D1;background:white;color:#0288D1;text-decoration:none;font-size:13px;font-weight:bold;}
.cats a:hover, .cats a.active{background:#0288D1;color:white;}

/* PRODUCTS GRID */
.products{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:20px;padding:0 20px 30px;}
.card{background:white;padding:16px;border-radius:14px;text-align:center;box-shadow:0 3px 10px rgba(0,0,0,.09);}
.card img{width:130px;height:130px;object-fit:cover;border-radius:10px;margin-bottom:10px;}
.card h4{color:#0277BD;margin-bottom:4px;font-size:15px;}
.card .price{color:#43A047;font-weight:bold;font-size:16px;margin-bottom:10px;}
.card .cat-tag{font-size:11px;color:#888;margin-bottom:10px;}
.btn{padding:8px 14px;margin:3px;border:none;border-radius:7px;color:white;cursor:pointer;font-size:13px;font-weight:bold;}
.add{background:#0288D1;} .add:hover{background:#01579B;}
.buy{background:#43A047;} .buy:hover{background:#2E7D32;}
.no-prod{text-align:center;padding:40px;color:#888;font-size:16px;}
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

<?php if($msg): ?><div class="msg-bar">✅ <?= $msg ?></div><?php endif; ?>

<div class="page-title">🛍️ Online Grocery Store</div>

<!-- CATEGORY FILTERS -->
<div class="cats">
    <a href="product.php?category=All" class="<?= ($cat=='All'||$cat=='')?'active':'' ?>">🛍️ All</a>
    <a href="product.php?category=Fruits" class="<?= $cat=='Fruits'?'active':'' ?>">🍎 Fruits</a>
    <a href="product.php?category=Vegetables" class="<?= $cat=='Vegetables'?'active':'' ?>">🥕 Vegetables</a>
    <a href="product.php?category=Dairy" class="<?= $cat=='Dairy'?'active':'' ?>">🥛 Dairy</a>
    <a href="product.php?category=Snacks" class="<?= $cat=='Snacks'?'active':'' ?>">🍪 Snacks</a>
    <a href="product.php?category=Bakery" class="<?= $cat=='Bakery'?'active':'' ?>">🍞 Bakery</a>
</div>

<!-- PRODUCTS -->
<div class="products">
<?php
$count = 0;
while($row = mysqli_fetch_assoc($result)):
    $count++;
    $img = $row['image'];
?>
<div class="card">
    <img src="images/<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($row['name']) ?>" onerror="this.src='images/home.jpg'">
    <h4><?= htmlspecialchars($row['name']) ?></h4>
    <?php if($row['category']): ?><div class="cat-tag"><?= $row['category'] ?></div><?php endif; ?>
    <div class="price">₹ <?= $row['price'] ?></div>
    <form method="POST">
        <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
        <button class="btn add" name="add">Add to Cart</button>
        <button class="btn buy" name="buy">Buy Now</button>
    </form>
</div>
<?php endwhile; ?>
<?php if($count==0): ?>
    <div class="no-prod" style="grid-column:1/-1;">No products found in this category.</div>
<?php endif; ?>
</div>

</body>
</html>
