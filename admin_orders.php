<?php
session_start();
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit(); }
include 'db.php';
$msg = "";

if(isset($_POST['update_status'])){
    $oid    = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn,$_POST['status']);
    mysqli_query($conn,"UPDATE orders SET order_status='$status' WHERE order_id='$oid'");
    $msg = "Order #$oid updated to $status!";
}

$filter = $_GET['status'] ?? "";
$where  = $filter ? "WHERE o.order_status='".mysqli_real_escape_string($conn,$filter)."'" : "";
$orders = mysqli_query($conn,"SELECT o.*, u.name as uname, a.city FROM orders o JOIN users u ON o.user_id=u.user_id LEFT JOIN addresses a ON o.address_id=a.address_id $where ORDER BY o.order_date DESC");

$update_order = null;
if(isset($_GET['update_id'])){
    $uid2 = (int)$_GET['update_id'];
    $update_order = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM orders WHERE order_id='$uid2'"));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Orders – Admin</title>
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
.msg-ok{background:#E8F5E9;color:#2E7D32;padding:10px;border-radius:6px;margin-bottom:14px;font-size:14px;}
.filter-bar{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;}
.filter-bar a{padding:7px 16px;border:1px solid #0288D1;border-radius:20px;text-decoration:none;color:#0288D1;font-size:13px;}
.filter-bar a:hover,.filter-bar a.active{background:#0288D1;color:white;}
.card{background:white;border-radius:12px;padding:18px;box-shadow:0 2px 8px rgba(0,0,0,.08);}
table{width:100%;border-collapse:collapse;}
th{background:#0288D1;color:white;padding:10px 12px;text-align:left;font-size:13px;}
td{padding:10px 12px;border-bottom:1px solid #f0f0f0;font-size:13px;vertical-align:middle;}
tr:hover{background:#F5F5F5;}
.badge{display:inline-block;padding:3px 9px;border-radius:10px;font-size:11px;font-weight:bold;}
.Pending{background:#FFF3E0;color:#E65100;}.Processing{background:#E3F2FD;color:#0277BD;}
.Shipped{background:#F3E5F5;color:#6A1B9A;}.Delivered{background:#E8F5E9;color:#2E7D32;}
.Cancelled{background:#FFEBEE;color:#C62828;}
a.act{color:#0288D1;font-size:12px;text-decoration:none;}a.act:hover{text-decoration:underline;}
.overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:99;}
.popup{background:white;padding:28px;border-radius:14px;width:340px;box-shadow:0 8px 25px rgba(0,0,0,.2);}
.popup h3{color:#0277BD;margin-bottom:16px;}
.popup select{width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;font-size:14px;margin-bottom:16px;}
.popup-btns{display:flex;gap:10px;}
.popup-btns button{flex:1;padding:10px;border:none;border-radius:6px;cursor:pointer;color:white;font-size:14px;background:#0288D1;}
.cancel-btn{flex:1;padding:10px;background:#888;color:white;text-decoration:none;border-radius:6px;text-align:center;font-size:14px;}
</style>
</head>
<body>
<div class="sidebar">
    <div class="brand">⚙️ Admin Panel</div>
    <nav>
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="admin_orders.php?status=Pending" class="<?= $filter=='Pending'?'active':'' ?>">🔔 Pending Orders</a>
        <a href="admin_orders.php" class="<?= (!$filter)?'active':'' ?>">📋 Manage Orders</a>
        <a href="admin_users.php">👥 View Users</a>
        <a href="admin_products.php">📦 Manage Products</a>
        <a href="admin_add_product.php">➕ Add Product</a>
    </nav>
    <div class="logout"><a href="admin_logout.php">🚪 Logout</a></div>
</div>

<?php if($update_order): ?>
<div class="overlay">
    <div class="popup">
        <h3>Update Order #<?= $update_order['order_id'] ?></h3>
        <form method="POST">
            <input type="hidden" name="order_id" value="<?= $update_order['order_id'] ?>">
            <label style="font-size:13px;color:#555;">Select Status:</label><br><br>
            <select name="status">
                <?php foreach(['Pending','Processing','Shipped','Delivered','Cancelled'] as $s): ?>
                <option value="<?= $s ?>" <?= $update_order['order_status']==$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
            <div class="popup-btns">
                <button type="submit" name="update_status">Update</button>
                <a href="admin_orders.php" class="cancel-btn">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="main">
    <div class="page-title">📋 Manage Orders</div>
    <?php if($msg): ?><div class="msg-ok"><?= $msg ?></div><?php endif; ?>
    <div class="filter-bar">
        <a href="admin_orders.php" class="<?= (!$filter)?'active':'' ?>">All</a>
        <a href="admin_orders.php?status=Pending"    class="<?= $filter=='Pending'?'active':'' ?>">Pending</a>
        <a href="admin_orders.php?status=Processing" class="<?= $filter=='Processing'?'active':'' ?>">Processing</a>
        <a href="admin_orders.php?status=Shipped"    class="<?= $filter=='Shipped'?'active':'' ?>">Shipped</a>
        <a href="admin_orders.php?status=Delivered"  class="<?= $filter=='Delivered'?'active':'' ?>">Delivered</a>
        <a href="admin_orders.php?status=Cancelled"  class="<?= $filter=='Cancelled'?'active':'' ?>">Cancelled</a>
    </div>
    <div class="card">
        <table>
            <tr><th>Order #</th><th>Customer</th><th>City</th><th>Amount</th><th>Status</th><th>Date</th><th>Actions</th></tr>
            <?php while($o=mysqli_fetch_assoc($orders)): ?>
            <tr>
                <td>#<?= $o['order_id'] ?></td>
                <td><?= htmlspecialchars($o['uname']) ?></td>
                <td><?= htmlspecialchars($o['city']??'—') ?></td>
                <td>₹<?= $o['total_amount'] ?></td>
                <td><span class="badge <?= $o['order_status'] ?>"><?= $o['order_status'] ?></span></td>
                <td><?= date('d M Y',strtotime($o['order_date'])) ?></td>
                <td>
                    <a href="admin_orders.php?update_id=<?= $o['order_id'] ?>" class="act">Update</a> |
                    <a href="invoice.php?order_id=<?= $o['order_id'] ?>" class="act">Invoice</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
