<?php
// ===================== BACKEND =====================
session_start();

// Check if admin is logged in
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Include database connection
include "../config/db.php";

// -------------------
// FETCH REPORT DATA
// -------------------
// Replace 'activity_log' with your actual table name
$sql = "SELECT id, user_name, action, created_at FROM activity_log ORDER BY created_at DESC";
$result = $conn->query($sql);

// Check for SQL errors
if(!$result) {
    $error = "Error fetching reports: " . $conn->error;
}
?>

<!-- ===================== FRONTEND ===================== -->
<link rel="stylesheet" href="../assets/style.css">

<div class="container centered-container">
    <h2>Admin Reports</h2>

    <!-- Display error if SQL failed -->
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <?php if(isset($result) && $result && $result->num_rows > 0): ?>
        <table class="report-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Name</th>
                    <th>Action</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['user_name']) ?></td>
                        <td><?= htmlspecialchars($row['action']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No reports found.</p>
    <?php endif; ?>

    <a href="dashboard_admin.php"><button>Back to Dashboard</button></a>
</div>

<style>
.centered-container {
    max-width: 700px;
    margin: 40px auto;
    text-align: center;
}

.centered-container h2 {
    margin-bottom: 20px;
}

.centered-container button {
    background: #2c3e50;
    color: white;
    padding: 12px 20px;
    margin: 10px 0;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.centered-container button:hover {
    background: #34495e;
}

.report-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.report-table th, .report-table td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
}

.report-table th {
    background: #2c3e50;
    color: white;
}

.report-table tr:nth-child(even) {
    background: #f2f2f2;
}
</style>