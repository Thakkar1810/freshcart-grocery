<?php
$conn = mysqli_connect("localhost","root","","grocery_db");
$msg = ""; $msg_type = "error";

if(isset($_POST['signup'])){
    $name  = mysqli_real_escape_string($conn,$_POST['fullname']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $pass  = $_POST['password'];
    $cpass = $_POST['cpassword'];
    if($pass != $cpass){ $msg = "Passwords do not match"; }
    else {
        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
        if(mysqli_num_rows($check)>0){ $msg = "Email already registered"; }
        else {
            mysqli_query($conn,"INSERT INTO users(name,email,password) VALUES('$name','$email','$pass')");
            $msg = "✅ Registered successfully! You can login now.";
            $msg_type = "ok";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Sign Up – FreshCart</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#E3F2FD;font-family:Arial,sans-serif;display:flex;justify-content:center;align-items:center;min-height:100vh;}
.wrap{text-align:center;}
.wrap h1{color:#0277BD;font-size:28px;margin-bottom:24px;}
.box{background:white;padding:32px;border-radius:16px;width:380px;box-shadow:0 5px 18px rgba(0,0,0,.1);}
input{width:100%;padding:10px;margin:8px 0;border:1px solid #BBDEFB;border-radius:7px;background:#F1F8FF;font-size:14px;}
.btn{width:100%;padding:12px;background:#0288D1;border:none;color:white;border-radius:8px;cursor:pointer;font-size:15px;margin-top:10px;}
.btn:hover{background:#01579B;}
.msg{padding:8px;border-radius:6px;margin-bottom:10px;font-size:14px;}
.error{color:red;} .ok{color:green;}
.link{margin-top:14px;font-size:13px;}
.link a{color:#0288D1;font-weight:bold;}
</style>
</head>
<body>
<div class="wrap">
    <h1>🛒 FreshCart</h1>
    <div class="box">
        <h2 style="color:#0288D1;margin-bottom:18px;">Create Account</h2>
        <?php if($msg): ?><div class="msg <?= $msg_type ?>"><?= $msg ?></div><?php endif; ?>
        <form method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="cpassword" placeholder="Confirm Password" required>
            <button class="btn" name="signup">Sign Up</button>
        </form>
        <div class="link">Already have an account? <a href="login.php">Login</a></div>
        <div class="link"><a href="index.php">← Back to Home</a></div>
    </div>
</div>
</body>
</html>
