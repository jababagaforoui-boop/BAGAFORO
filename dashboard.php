<?php include "dashboard_backend.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bagaforo Admin Dashboard</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Dashboard CSS -->
<link rel="stylesheet" href="../assets/dashboard.css">
</head>
<body>

<!-- Animated gradient & particles -->
<div class="animated-bg"></div>
<canvas id="particles"></canvas>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="logo">Bagaforo</div>
    <nav>
        <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="users.php"><i class="fas fa-users"></i> Users</a>
        <a href="products.php"><i class="fas fa-box"></i> Products</a>
        <a href="#"><i class="fas fa-cog"></i> Settings</a>

        <div class="profile-sidebar">
            <img src="https://i.pravatar.cc/40" alt="Admin">
            <span>Admin</span>
            <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>
</aside>

<!-- Main Content -->
<main class="main-content">
    <!-- Welcome Section -->
    <section class="welcome">
       <h1>Welcome, <?= htmlspecialchars($admin_name) ?>!</h1>
<p>Manage users, products, and monitor system activity from this dashboard.</p>
    </section>

    <!-- Stats Cards -->
    <section class="stats-cards">
        <div class="card glass">
            <div class="icon"><i class="fas fa-users fa-bounce"></i></div>
            <h3>Total Users</h3>
            <p class="count" data-count="<?= $userCount; ?>">0</p>
        </div>
        <div class="card glass">
            <div class="icon"><i class="fas fa-box fa-spin"></i></div>
            <h3>Total Products</h3>
            <p class="count" data-count="<?= $productCount; ?>">0</p>
        </div>
    </section>

    <!-- Charts -->
    <section class="charts">
        <div class="chart-container glass">
            <div class="icon"><i class="fas fa-chart-line fa-beat-fade"></i></div>
            <h3>Users Over Time</h3>
            <canvas id="usersChart"></canvas>
        </div>
        <div class="chart-container glass">
            <div class="icon"><i class="fas fa-chart-pie fa-bounce"></i></div>
            <h3>Products Category Distribution</h3>
            <canvas id="productsChart"></canvas>
        </div>
    </section>
</main>

<script src="../assets/dashboard.js"></script>
</body>
</html>