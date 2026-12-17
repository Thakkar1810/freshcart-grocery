<?php
session_start();
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit(); }
include 'db.php';
$msg = "";

if(isset($_POST['save'])){
    $name  = mysqli_real_escape_string($conn,$_POST['name']);
    $desc  = mysqli_real_escape_string($conn,$_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $cat   = mysqli_real_escape_string($conn,$_POST['category']);
    $img   = "";

    if($_FILES['image']['name']!=""){
        $img = basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'],"images/".$img);
    }

    mysqli_query($conn,"INSERT INTO products(name,description,price,stock,category,image) VALUES('$name','$desc','$price','$stock','$cat','$img')");
    $msg = "✅ Product added successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Product – Admin</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#E3F2FD;display:flex;}
.sidebar{width:210px;min-height:100vh;background:#01579B;position:fixed;top:0;left:0;}
.sidebar .brand{background:#013f6e;padding:18px 16px;color:white;font-size:17px;font-weight:bold;}
.sidebar nav a{display:block;color:#cce7f7;text-decoration:none;padding:13px 18px;font-size:14px;border-left:4px solid transparent;transition:.15s;}
.sidebar nav a:hover,.sidebar nav a.active{background:#0277BD;color:white;border-left-color:#81D4FA;}
.sidebar .logout{position:absolute;bottom:0;width:100%;}
.sidebar .logout a{display:block;background:#c0392b;color:white;text-align:center;padding:13px;text-decoration:none;font-size:14px;}
.main{margin-left:210px;padding:26px;flex:1;}
.page-title{font-size:21px;color:#01579B;font-weight:bold;margin-bottom:18px;}
.card{background:white;border-radius:12px;padding:24px;max-width:520px;box-shadow:0 2px 8px rgba(0,0,0,.08);}
label{display:block;font-size:13px;color:#555;margin-bottom:5px;}
input,select,textarea{width:100%;padding:10px;margin-bottom:14px;border:1px solid #BBDEFB;border-radius:7px;background:#F1F8FF;font-size:14px;}
textarea{height:70px;resize:none;}
.btn{padding:11px 24px;background:#43A047;border:none;color:white;border-radius:8px;cursor:pointer;font-size:14px;font-weight:bold;}
.btn:hover{background:#2E7D32;}
.msg-ok{background:#E8F5E9;color:#2E7D32;padding:10px;border-radius:6px;margin-bottom:14px;font-size:14px;}
</style>
</head>
<body>
<div class="sidebar">
    <div class="brand">⚙️ Admin Panel</div>
    <nav>
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="admin_orders.php?status=Pending">🔔 Pending Orders</a>
        <a href="admin_orders.php">📋 Manage Orders</a>
        <a href="admin_users.php">👥 View Users</a>
        <a href="admin_products.php">📦 Manage Products</a>
        <a href="admin_add_product.php" class="active">➕ Add Product</a>
    </nav>
    <div class="logout"><a href="admin_logout.php">🚪 Logout</a></div>
</div>
<div class="main">
    <div class="page-title">➕ Add New Product</div>
    <?php if($msg): ?><div class="msg-ok"><?= $msg ?></div><?php endif; ?>
    <div class="card">
        <form method="POST" enctype="multipart/form-data">
            <label>Product Name</label>
            <input type="text" name="name" placeholder="e.g. Apple" required>
            <label>Description</label>
            <textarea name="description" placeholder="Short description"></textarea>
            <label>Price (₹)</label>
            <input type="number" name="price" placeholder="e.g. 50" min="0" step="0.01" required>
            <label>Stock</label>
            <input type="number" name="stock" placeholder="e.g. 100" min="0" required>
            <label>Category</label>
            <select name="category">
                <option value="">-- Select Category --</option>
                <option value="Fruits">Fruits</option>
                <option value="Vegetables">Vegetables</option>
                <option value="Dairy">Dairy</option>
                <option value="Snacks">Snacks</option>
                <option value="Bakery">Bakery</option>
            </select>
            <label>Product Image</label>
            <input type="file" name="image" accept="image/*">
            <button class="btn" name="save">Add Product</button>
        </form>
    </div>
</div>
</body>
</html>
