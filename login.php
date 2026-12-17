<?php
session_start();
$conn = mysqli_connect("localhost","root","","grocery_db");
$msg = "";

if(isset($_SESSION['user_id'])){ header("Location: home.php"); exit(); }

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $pass  = mysqli_real_escape_string($conn,$_POST['password']);
    $q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($q)==1){
        $row = mysqli_fetch_assoc($q);
        if($row['password']==$pass){
            $_SESSION['user_id']   = $row['user_id'];
            $_SESSION['user_name'] = $row['name'];
            header("Location: home.php"); exit();
        } else { $msg = "❌ Wrong password"; }
    } else { $msg = "❌ Email not found"; }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#E3F2FD;font-family:Arial,sans-serif;display:flex;justify-content:center;align-items:center;min-height:100vh;}
.wrap{text-align:center;}
.wrap h1{color:#0277BD;font-size:28px;margin-bottom:24px;}
.box{background:white;padding:32px;border-radius:16px;width:340px;box-shadow:0 5px 18px rgba(0,0,0,.1);}
label{display:block;color:#01579B;margin-bottom:5px;font-size:14px;text-align:left;}
input{width:100%;padding:10px;margin-bottom:14px;border:1px solid #BBDEFB;border-radius:7px;background:#F1F8FF;font-size:14px;}
.btn{width:100%;padding:12px;background:#0288D1;border:none;color:white;border-radius:8px;cursor:pointer;font-size:15px;}
.btn:hover{background:#01579B;}
.msg{color:red;margin-bottom:10px;font-size:14px;}
.link{margin-top:14px;font-size:13px;}
.link a{color:#0288D1;font-weight:bold;}
.admin-link{margin-top:10px;font-size:12px;color:#888;}
.admin-link a{color:#0288D1;}
</style>
</head>
<body>
<div class="wrap">
    <h1>🛒 FreshCart</h1>
    <div class="box">
        <h2 style="color:#0288D1;margin-bottom:20px;">User Login</h2>
        <?php if($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>
        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
            <button class="btn" name="login">Login</button>
        </form>
        <div class="link">Don't have an account? <a href="signup.php">Sign Up</a></div>
        <div class="link"><a href="index.php">← Back to Home</a></div>
        <div class="admin-link">Admin? <a href="admin_login.php">Admin Login</a></div>
    </div>
</div>
</body>
</html>
