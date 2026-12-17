<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include 'db.php';
$order_id = (int)($_GET['order_id'] ?? 0);

$order = mysqli_fetch_assoc(mysqli_query($conn,"SELECT o.*, a.full_name, a.phone, a.address_line, a.city, a.state, a.pincode FROM orders o LEFT JOIN addresses a ON o.address_id=a.address_id WHERE o.order_id='$order_id'"));
if(!$order){ echo "Order not found."; exit(); }
?>
<!DOCTYPE html>
<html>
<head>
<title>Invoice #<?= $order_id ?> – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#E3F2FD;font-family:Arial,sans-serif;padding:30px;}
.invoice{max-width:780px;margin:auto;background:white;padding:32px;border-radius:14px;box-shadow:0 3px 12px rgba(0,0,0,.1);}
.header{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #0288D1;padding-bottom:16px;margin-bottom:20px;}
.brand{font-size:22px;font-weight:bold;color:#0288D1;}
.brand small{display:block;font-size:12px;color:#888;font-weight:normal;}
.inv-details{text-align:right;font-size:13px;color:#555;}
.section-title{font-size:14px;font-weight:bold;color:#0277BD;margin:18px 0 8px;}
.addr-box{background:#F1F8FF;border-radius:8px;padding:12px;font-size:14px;color:#333;line-height:1.7;}
table{width:100%;border-collapse:collapse;margin-top:8px;}
th{background:#0288D1;color:white;padding:10px 12px;font-size:13px;text-align:left;}
td{padding:10px 12px;border-bottom:1px solid #eee;font-size:13px;}
tr:hover{background:#F5F5F5;}
.total-row{background:#E3F2FD !important;font-weight:bold;font-size:15px;}
.status{display:inline-block;padding:3px 10px;border-radius:10px;font-size:12px;font-weight:bold;background:#FFF3E0;color:#E65100;}
.print-btn{display:inline-block;margin-top:22px;padding:11px 28px;background:#0288D1;color:white;border:none;border-radius:8px;cursor:pointer;font-size:14px;font-weight:bold;}
.home-btn{display:inline-block;margin-top:22px;margin-left:10px;padding:11px 28px;background:#E3F2FD;color:#0288D1;border:none;border-radius:8px;cursor:pointer;font-size:14px;font-weight:bold;text-decoration:none;}
@media print{ .print-btn,.home-btn{display:none;} body{background:white;} }
</style>
</head>
<body>
<div class="invoice">
    <div class="header">
        <div>
            <div class="brand">🛒 FreshCart<small>Online Grocery Store</small></div>
        </div>
        <div class="inv-details">
            <strong>Invoice #<?= $order['order_id'] ?></strong><br>
            Date: <?= date('d M Y, h:i A', strtotime($order['order_date'])) ?><br>
            Status: <span class="status"><?= $order['order_status'] ?></span>
        </div>
    </div>

    <div class="section-title">📍 Delivery Address</div>
    <div class="addr-box">
        <strong><?= htmlspecialchars($order['full_name'] ?? 'N/A') ?></strong><br>
        <?= htmlspecialchars($order['phone'] ?? '') ?><br>
        <?= htmlspecialchars($order['address_line'] ?? '') ?>, <?= htmlspecialchars($order['city'] ?? '') ?>, <?= htmlspecialchars($order['state'] ?? '') ?> – <?= htmlspecialchars($order['pincode'] ?? '') ?>
    </div>

    <div class="section-title">🛍️ Order Items</div>
    <table>
        <tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th></tr>
        <?php
        $items = mysqli_query($conn,"SELECT oi.quantity, oi.price, oi.total, p.name FROM order_items oi JOIN products p ON oi.product_id=p.product_id WHERE oi.order_id='$order_id'");
        while($row = mysqli_fetch_assoc($items)):
        ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td>₹ <?= $row['price'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td>₹ <?= $row['total'] ?></td>
        </tr>
        <?php endwhile; ?>
        <tr class="total-row">
            <td colspan="3" style="text-align:right;">Grand Total:</td>
            <td>₹ <?= $order['total_amount'] ?></td>
        </tr>
    </table>

    <p style="margin-top:18px;font-size:13px;color:#888;text-align:center;">Thank you for shopping with FreshCart! 🙏</p>
    <button class="print-btn" onclick="window.print()">🖨️ Print / Download</button>
    <a href="home.php" class="home-btn">← Back to Home</a>
</div>
</body>
</html>
