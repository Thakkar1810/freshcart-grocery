<?php
session_start();
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit(); }
include 'db.php';

$total_products = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM products"))[0];
$total_orders   = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM orders"))[0];
$total_users    = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users"))[0];
$pending        = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM orders WHERE order_status='Pending'"))[0];
$revenue        = mysqli_fetch_row(mysqli_query($conn,"SELECT IFNULL(SUM(total_amount),0) FROM orders"))[0];
$pending_list   = mysqli_query($conn,"SELECT o.order_id, o.total_amount, o.order_date, u.name FROM orders o JOIN users u ON o.user_id=u.user_id WHERE o.order_status='Pending' ORDER BY o.order_date ASC LIMIT 8");
$recent         = mysqli_query($conn,"SELECT o.order_id, o.total_amount, o.order_status, o.order_date, u.name FROM orders o JOIN users u ON o.user_id=u.user_id ORDER BY o.order_date DESC LIMIT 8");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#E3F2FD;display:flex;}
.sidebar{width:210px;min-height:100vh;background:#01579B;position:fixed;top:0;left:0;}
.sidebar .brand{background:#013f6e;padding:18px 16px;color:white;font-size:17px;font-weight:bold;}
.sidebar nav a{display:block;color:#cce7f7;text-decoration:none;padding:13px 18px;font-size:14px;border-left:4px solid transparent;transition:.15s;}
.sidebar nav a:hover,.sidebar nav a.active{background:#0277BD;color:white;border-left-color:#81D4FA;}
.sidebar .logout{position:absolute;bottom:0;width:100%;}
.sidebar .logout a{display:block;background:#c0392b;color:white;text-align:center;padding:13px;text-decoration:none;font-size:14px;}
.sidebar .logout a:hover{background:#a93226;}
.main{margin-left:210px;padding:26px;flex:1;}
.page-title{font-size:21px;color:#01579B;font-weight:bold;margin-bottom:20px;}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px;margin-bottom:22px;}
.stat{background:white;border-radius:12px;padding:18px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.08);border-top:4px solid #0288D1;}
.stat .num{font-size:28px;font-weight:bold;color:#0288D1;}
.stat .lbl{font-size:12px;color:#888;margin-top:4px;}
.stat.green{border-top-color:#43A047;}.stat.green .num{color:#43A047;}
.stat.orange{border-top-color:#FB8C00;}.stat.orange .num{color:#FB8C00;}
.stat.red{border-top-color:#E53935;}.stat.red .num{color:#E53935;}
.stat.purple{border-top-color:#8E24AA;}.stat.purple .num{color:#8E24AA;}
.alert{background:#FFF8E1;border:1px solid #FFD54F;border-radius:8px;padding:12px 16px;margin-bottom:18px;color:#E65100;font-size:14px;}
.alert a{color:#0277BD;font-weight:bold;margin-left:8px;}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:18px;}
.card{background:white;border-radius:12px;padding:18px;box-shadow:0 2px 8px rgba(0,0,0,.08);}
.card-title{font-size:15px;font-weight:bold;color:#0277BD;margin-bottom:12px;}
table{width:100%;border-collapse:collapse;}
th{background:#0288D1;color:white;padding:9px 10px;text-align:left;font-size:12px;}
td{padding:9px 10px;border-bottom:1px solid #f0f0f0;font-size:13px;}
tr:hover{background:#F5F5F5;}
.badge{display:inline-block;padding:2px 8px;border-radius:10px;font-size:11px;font-weight:bold;}
.Pending{background:#FFF3E0;color:#E65100;}.Processing{background:#E3F2FD;color:#0277BD;}
.Shipped{background:#F3E5F5;color:#6A1B9A;}.Delivered{background:#E8F5E9;color:#2E7D32;}
.Cancelled{background:#FFEBEE;color:#C62828;}
a.act{color:#0288D1;font-size:12px;text-decoration:none;}
a.act:hover{text-decoration:underline;}
@media(max-width:800px){.grid2{grid-template-columns:1fr;}}
</style>
</head>
<body>
<div class="sidebar">
    <div class="brand">⚙️ Admin Panel</div>
    <nav>
        <a href="admin_dashboard.php" class="active">🏠 Dashboard</a>
        <a href="admin_orders.php?status=Pending">🔔 Pending Orders</a>
        <a href="admin_orders.php">📋 Manage Orders</a>
        <a href="admin_users.php">👥 View Users</a>
        <a href="admin_products.php">📦 Manage Products</a>
        <a href="admin_add_product.php">➕ Add Product</a>
    </nav>
    <div class="logout"><a href="admin_logout.php">🚪 Logout</a></div>
</div>
<div class="main">
    <div class="page-title">👋 Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?>!</div>
    <div class="stats">
        <div class="stat"><div class="num"><?= $total_products ?></div><div class="lbl">Products</div></div>
        <div class="stat green"><div class="num"><?= $total_users ?></div><div class="lbl">Users</div></div>
        <div class="stat orange"><div class="num"><?= $total_orders ?></div><div class="lbl">Total Orders</div></div>
        <div class="stat red"><div class="num"><?= $pending ?></div><div class="lbl">Pending</div></div>
        <div class="stat purple"><div class="num">₹<?= number_format($revenue) ?></div><div class="lbl">Revenue</div></div>
    </div>
    <?php if($pending>0): ?>
    <div class="alert">🔔 <strong><?= $pending ?> pending order<?= $pending>1?'s':'' ?></strong> need attention.
        <a href="admin_orders.php?status=Pending">View All →</a>
    </div>
    <?php endif; ?>
    <div class="grid2">
        <div class="card">
            <div class="card-title">🔔 Pending Orders</div>
            <table>
                <tr><th>#</th><th>Customer</th><th>Amount</th><th>Date</th><th></th></tr>
                <?php
                $has=false;
                while($o=mysqli_fetch_assoc($pending_list)): $has=true;
                ?>
                <tr>
                    <td>#<?= $o['order_id'] ?></td>
                    <td><?= htmlspecialchars($o['name']) ?></td>
                    <td>₹<?= $o['total_amount'] ?></td>
                    <td><?= date('d M',strtotime($o['order_date'])) ?></td>
                    <td><a href="admin_orders.php?update_id=<?= $o['order_id'] ?>" class="act">Update</a></td>
                </tr>
                <?php endwhile; ?>
                <?php if(!$has): ?><tr><td colspan="5" style="text-align:center;color:#888;padding:18px;">✅ No pending orders</td></tr><?php endif; ?>
            </table>
        </div>
        <div class="card">
            <div class="card-title">📋 Recent Orders</div>
            <table>
                <tr><th>#</th><th>Customer</th><th>Amount</th><th>Status</th></tr>
                <?php while($o=mysqli_fetch_assoc($recent)): ?>
                <tr>
                    <td>#<?= $o['order_id'] ?></td>
                    <td><?= htmlspecialchars($o['name']) ?></td>
                    <td>₹<?= $o['total_amount'] ?></td>
                    <td><span class="badge <?= $o['order_status'] ?>"><?= $o['order_status'] ?></span></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>
