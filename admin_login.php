<?php
session_start();
$conn = mysqli_connect("localhost","root","","grocery_db");
$msg = "";

if(isset($_SESSION['admin_id'])){ header("Location: admin_dashboard.php"); exit(); }

if(isset($_POST['login'])){
    $user = mysqli_real_escape_string($conn,$_POST['username']);
    $pass = mysqli_real_escape_string($conn,$_POST['password']);
    $q = mysqli_query($conn,"SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    if(mysqli_num_rows($q)==1){
        $row = mysqli_fetch_assoc($q);
        $_SESSION['admin_id']   = $row['admin_id'];
        $_SESSION['admin_name'] = $row['username'];
        header("Location: admin_dashboard.php"); exit();
    } else { $msg = "❌ Invalid username or password"; }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#E3F2FD;font-family:Arial,sans-serif;display:flex;justify-content:center;align-items:center;min-height:100vh;}
.box{background:white;padding:36px;border-radius:16px;width:320px;text-align:center;box-shadow:0 5px 18px rgba(0,0,0,.1);}
h2{color:#01579B;margin-bottom:20px;font-size:22px;}
input{width:100%;padding:10px;margin:8px 0;border:1px solid #BBDEFB;border-radius:7px;background:#F1F8FF;font-size:14px;}
.btn{width:100%;padding:12px;background:#01579B;border:none;color:white;border-radius:8px;cursor:pointer;font-size:15px;margin-top:10px;}
.btn:hover{background:#013f6e;}
.msg{color:red;margin-bottom:10px;font-size:13px;}
.back{margin-top:12px;font-size:13px;}<br>
.back a{color:#0288D1;}
</style>
</head>
<body>
<div class="box">
    <div style="font-size:30px;margin-bottom:10px;">⚙️</div>
    <h2>Admin Login</h2>
    <?php if($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn" name="login">Login</button>
    </form>
    <div class="back"><a href="login.php">← User Login</a></div>
</div>
</body>
</html>
