<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* Basic Reset */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

/* Animated Gradient Background */
.animated-bg{
    position:fixed;top:0;left:0;width:100%;height:100%;z-index:0;
    background:linear-gradient(-45deg,#667eea,#764ba2,#f7797d,#ffcc70);
    background-size:400% 400%;
    animation:gradientBG 15s ease infinite;
}
@keyframes gradientBG{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* Glass Card */
.container{
    position:relative; z-index:1;
    display:flex; justify-content:center; align-items:center; height:100vh;
}
.glass-card{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:40px; border-radius:20px;
    width: 100%; max-width:400px;
    text-align:center; color:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}
.glass-card h2{
    margin-bottom:20px; font-size:28px; color:#00ffcc;
}
.input-group{position:relative;margin-bottom:25px;}
.input-group input{
    width:100%; padding:12px 15px; border-radius:12px; border:none;
    background:rgba(255,255,255,0.2); color:white;
}
.input-group input::placeholder{color:#ccc;}
button{
    width:100%; padding:12px; border:none; border-radius:12px;
    background:#00ffcc; color:black; font-weight:bold; cursor:pointer;
    transition:0.3s;
}
button:hover{background:#00e6b8;}

/* Error Message */
.error{color:#ff4d4d;font-weight:bold;margin-bottom:15px;}

/* Responsive */
@media(max-width:480px){.glass-card{padding:30px 20px;}}
</style>
</head>
<body>

<div class="animated-bg"></div>

<div class="container">
    <div class="glass-card">
        <h2>Admin Login</h2>

        <?php
        if(isset($_SESSION['error'])){
            echo "<p class='error'>".$_SESSION['error']."</p>";
            unset($_SESSION['error']);
        }
        ?>

        <form action="login_process.php" method="POST">
            <div class="input-group">
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit">Access System</button>
        </form>
    </div>
</div>

</body>
</html>