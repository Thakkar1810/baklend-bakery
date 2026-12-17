<?php
$conn = mysqli_connect("localhost","root","","baklend_db");
mysqli_set_charset($conn, "utf8mb4");
$msg = ""; $msg_type = "error";

if(isset($_POST['signup'])){
    $name  = mysqli_real_escape_string($conn,$_POST['fullname']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $pass  = $_POST['password'];
    $cpass = $_POST['cpassword'];
    if(!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{6,}$/', $pass)){
        $msg = "Password must be at least 6 characters and include both letters and numbers";
    }
    else if($pass != $cpass){ $msg = "Passwords do not match"; }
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
<meta charset="UTF-8">
<title>Sign Up – Baklend Bakery</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#FBF3E7;font-family:Arial,sans-serif;display:flex;justify-content:center;align-items:center;min-height:100vh;}
.wrap{text-align:center;}
.wrap h1{color:#6F4436;font-size:28px;margin-bottom:24px;}
.box{background:white;padding:32px;border-radius:16px;width:380px;box-shadow:0 5px 18px rgba(0,0,0,.1);}
input{width:100%;padding:10px;margin:8px 0;border:1px solid #E8D5B7;border-radius:7px;background:#FDF6EC;font-size:14px;}
.btn{width:100%;padding:12px;background:#8B5E34;border:none;color:white;border-radius:8px;cursor:pointer;font-size:15px;margin-top:10px;}
.btn:hover{background:#4A2E1C;}
.msg{padding:8px;border-radius:6px;margin-bottom:10px;font-size:14px;}
.error{color:red;} .ok{color:green;}
.link{margin-top:14px;font-size:13px;}
.link a{color:#8B5E34;font-weight:bold;}
</style>
</head>
<body>
<div class="wrap">
    <h1>🍞 Baklend Bakery</h1>
    <div class="box">
        <h2 style="color:#8B5E34;margin-bottom:18px;">Create Account</h2>
        <?php if($msg): ?><div class="msg <?= $msg_type ?>"><?= $msg ?></div><?php endif; ?>
        <form method="POST" id="signupForm">
            <input type="text" name="fullname" placeholder="Full Name" pattern="[A-Za-z ]{2,}" title="Name should only contain letters" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" id="pw" placeholder="Password (min 6 chars, letters + numbers)"
                   pattern="(?=.*[A-Za-z])(?=.*\d).{6,}"
                   title="At least 6 characters, with both letters and numbers" required>
            <input type="password" name="cpassword" id="cpw" placeholder="Confirm Password" required>
            <div id="pwMatchMsg" style="font-size:12px;text-align:left;margin:-4px 0 6px;"></div>
            <button class="btn" name="signup">Sign Up</button>
        </form>
        <script>
        const pw = document.getElementById('pw');
        const cpw = document.getElementById('cpw');
        const pwMsg = document.getElementById('pwMatchMsg');
        function checkMatch(){
            if(cpw.value === ''){ pwMsg.textContent=''; return; }
            if(pw.value === cpw.value){ pwMsg.textContent='✅ Passwords match'; pwMsg.style.color='green'; }
            else { pwMsg.textContent='❌ Passwords do not match'; pwMsg.style.color='red'; }
        }
        pw.addEventListener('input', checkMatch);
        cpw.addEventListener('input', checkMatch);
        document.getElementById('signupForm').addEventListener('submit', function(e){
            if(pw.value !== cpw.value){
                e.preventDefault();
                pwMsg.textContent='❌ Passwords do not match';
                pwMsg.style.color='red';
            }
        });
        </script>
        <div class="link">Already have an account? <a href="login.php">Login</a></div>
        <div class="link"><a href="index.php">← Back to Home</a></div>
    </div>
</div>
</body>
</html>
