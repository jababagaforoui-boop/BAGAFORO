<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include "../config/db.php";
include "../config/security.php"; // Needed for decryptData()

// Get admin ID from session
$admin_id = $_SESSION['admin'];

// Fetch admin info
$stmt = $conn->prepare("SELECT name FROM users WHERE id=?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();

if($result && $row = $result->fetch_assoc()){
    $admin_name = decryptData($row['name']);
} else {
    $admin_name = "Admin"; // fallback
}

// Fetch statistics safely
$userCount = 0;
$productCount = 0;
$orderCount = 0;

// Users count
$result = $conn->query("SELECT COUNT(*) AS total FROM users");
if($result){
    $row = $result->fetch_assoc();
    $userCount = $row['total'];
}

// Products count
$result = $conn->query("SELECT COUNT(*) AS total FROM products");
if($result){
    $row = $result->fetch_assoc();
    $productCount = $row['total'];
}

// Orders count (optional)
$result = $conn->query("SELECT COUNT(*) AS total FROM orders");
if($result){
    $row = $result->fetch_assoc();
    $orderCount = $row['total'];
}
?>