<?php
session_start();
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit(); }
include 'db.php';
$msg = "";
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM products WHERE product_id='$id'");
    $msg = "Product deleted.";
}
$products = mysqli_query($conn,"SELECT * FROM products ORDER BY product_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Products – Admin</title>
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
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;}
.page-title{font-size:21px;color:#01579B;font-weight:bold;}
.btn-add{padding:10px 18px;background:#43A047;color:white;text-decoration:none;border-radius:8px;font-size:13px;font-weight:bold;}
.btn-add:hover{background:#2E7D32;}
.msg-ok{background:#E8F5E9;color:#2E7D32;padding:10px;border-radius:6px;margin-bottom:14px;font-size:14px;}
.card{background:white;border-radius:12px;padding:18px;box-shadow:0 2px 8px rgba(0,0,0,.08);}
table{width:100%;border-collapse:collapse;}
th{background:#0288D1;color:white;padding:10px 12px;text-align:left;font-size:13px;}
td{padding:10px 12px;border-bottom:1px solid #f0f0f0;font-size:13px;vertical-align:middle;}
tr:hover{background:#F5F5F5;}
img.thumb{width:46px;height:46px;object-fit:cover;border-radius:6px;}
.btn-edit{padding:5px 11px;background:#0288D1;color:white;text-decoration:none;border-radius:5px;font-size:12px;}
.btn-del{padding:5px 11px;background:#E53935;color:white;text-decoration:none;border-radius:5px;font-size:12px;}
.low{color:#E53935;font-weight:bold;}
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
        <a href="admin_products.php" class="active">📦 Manage Products</a>
        <a href="admin_add_product.php">➕ Add Product</a>
    </nav>
    <div class="logout"><a href="admin_logout.php">🚪 Logout</a></div>
</div>
<div class="main">
    <div class="top-bar">
        <div class="page-title">📦 Manage Products</div>
        <a href="admin_add_product.php" class="btn-add">+ Add Product</a>
    </div>
    <?php if($msg): ?><div class="msg-ok"><?= $msg ?></div><?php endif; ?>
    <div class="card">
        <table>
            <tr><th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
            <?php while($p=mysqli_fetch_assoc($products)): ?>
            <tr>
                <td><?= $p['product_id'] ?></td>
                <td><img class="thumb" src="images/<?= $p['image'] ?>" onerror="this.style.display='none'" alt=""></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= $p['category']?:'—' ?></td>
                <td>₹<?= $p['price'] ?></td>
                <td class="<?= $p['stock']<5?'low':'' ?>"><?= $p['stock'] ?></td>
                <td>
                    <a href="admin_edit_product.php?id=<?= $p['product_id'] ?>" class="btn-edit">Edit</a>
                    &nbsp;
                    <a href="admin_products.php?delete=<?= $p['product_id'] ?>" class="btn-del" onclick="return confirm('Delete this product?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
