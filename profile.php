<?php include "profile_backend.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Profile - Bagaforo</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Custom CSS -->
<link rel="stylesheet" href="../assets/profile.css">
</head>
<body>

<div class="animated-bg"></div>
<canvas id="particles"></canvas>

<!-- ================= SIDEBAR ================= -->
<aside class="sidebar">
    <div class="logo">Bagaforo</div>
    <nav>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="products.php"><i class="fas fa-box"></i> Products</a>
        <a href="profile.php" class="active"><i class="fas fa-user"></i> Profile</a>

        <div class="profile-sidebar">
            <img src="https://i.pravatar.cc/80" alt="User Avatar" class="avatar-animated">
            <span><?= htmlspecialchars($name_val) ?></span>
            <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>
</aside>

<!-- ================= MAIN CONTENT ================= -->
<main class="main-content">
    <header class="hero">
        <h1 class="hero-title">My Profile</h1>
        <p class="hero-subtitle">Manage your account and personal information securely</p>
    </header>

    <!-- About Section -->
    <section class="about-page glass">
        <h2>About This Page</h2>
        <ul class="about-list">
            <li><i class="fas fa-user-circle animated-icon"></i> View your personal information</li>
            <li><i class="fas fa-edit animated-icon"></i> Update name, email, or password</li>
            <li><i class="fas fa-lock animated-icon"></i> Keep your account secure</li>
            <li><i class="fas fa-info-circle animated-icon"></i> Stay informed about your activity</li>
        </ul>
    </section>

    <!-- Profile Update Card -->
    <div class="profile-container glass">
        <?php if(isset($_SESSION['success'])): ?>
            <p class="success-msg"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <p class="error-msg"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
        <?php endif; ?>

        <form method="POST" class="form-inline">
            <input name="name" required placeholder="Name" value="<?= htmlspecialchars($name_val) ?>">
            <input name="email" type="email" required placeholder="Email" value="<?= htmlspecialchars($email_val) ?>">
            <input name="password" type="password" placeholder="New Password (leave blank to keep)">
            <button name="update"><i class="fas fa-save"></i> Update Profile</button>
        </form>
    </div>
</main>

<script src="../assets/particles.js"></script>
</body>
</html>