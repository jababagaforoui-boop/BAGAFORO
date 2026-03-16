<?php session_start(); ?>
<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Registration</title>
<link rel="stylesheet" href="../assets/register.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="background">
<span></span><span></span><span></span><span></span><span></span>
</div>

<div class="container">

<div class="glass-card">

<h2>Create Account</h2>

<?php
if(isset($_SESSION['error'])){
    echo "<p class='error'>".$_SESSION['error']."</p>";
    unset($_SESSION['error']);
}
?>

<form action="register_backend.php" method="POST">

<div class="input-group">
<input type="text" name="name" required>
<label>Name</label>
</div>

<div class="input-group">
<input type="email" name="email" required>
<label>Email</label>
</div>

<div class="input-group">
<input type="password" name="password" required>
<label>Password</label>
</div>

<button type="submit">Register</button>

</form>

<div class="register-link">
<p style="margin-bottom:10px;">Already have an account?</p>
<a href="login.php">
<button type="button">Login</button>
</a>
</div>

</div>
</div>

</body>
</html>