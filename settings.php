<?php include "settings_backend.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Settings</title>
<link rel="stylesheet" href="../assets/settings.css">
</head>
<body>

<!-- Animated Gradient Background -->
<div class="animated-bg"></div>

<!-- Floating Particles -->
<canvas id="particles"></canvas>

<!-- Sidebar -->
<aside class="sidebar glass">
    <h2>Admin Panel</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="products.php">Products</a>
        <a href="settings.php" class="active">Settings</a>
        <a href="logout.php">Logout</a>
    </nav>
</aside>

<!-- Main Content -->
<div class="main-content">
    <section class="hero glass">
        <h1 class="hero-title">Settings</h1>
        <p class="hero-subtitle">Update your profile, change password, and manage your account settings.</p>
    </section>

    <div class="settings-container glass">
        <!-- Display messages -->
        <?php if(isset($error)) echo "<p style='color:#ff4d4d;font-weight:bold'>$error</p>"; ?>
        <?php if(isset($success)) echo "<p style='color:#00ffcc;font-weight:bold'>$success</p>"; ?>

        <!-- Update Profile Form -->
        <form method="POST" class="form-settings">
            <h3>Update Profile</h3>
            <input type="text" name="name" placeholder="Name" value="<?= htmlspecialchars($admin['name']) ?>" required>
            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($admin['email']) ?>" required>
            <button name="update">Update Profile</button>
        </form>

        <!-- Change Password Form -->
        <form method="POST" class="form-settings">
            <h3>Change Password</h3>
            <input type="password" name="current_password" placeholder="Current Password" required>
            <input type="password" name="new_password" placeholder="New Password (8+ chars)" required>
            <button name="change_password">Change Password</button>
        </form>
    </div>
</div>

<!-- JS -->
<script src="../assets/dashboard.js"></script>
</body>
</html>