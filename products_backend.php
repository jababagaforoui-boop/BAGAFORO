<?php
// ---------------------
// PRODUCTS BACKEND
// ---------------------
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include "../config/db.php";
include "../config/security.php";

// ---------- CREATE PRODUCT ----------
if(isset($_POST['create'])){
    $name = encryptData(sanitize($_POST['name']));
    $desc = encryptData(sanitize($_POST['description']));
    $price = (float)$_POST['price'];

    $stmt = $conn->prepare("INSERT INTO products(name, description, price) VALUES(?, ?, ?)");
    $stmt->bind_param("ssd",$name,$desc,$price);
    $stmt->execute();
}

// ---------- DELETE PRODUCT ----------
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

// ---------- UPDATE PRODUCT ----------
if(isset($_POST['update'])){
    $id = (int)$_POST['id'];
    $name = encryptData(sanitize($_POST['name']));
    $desc = encryptData(sanitize($_POST['description']));
    $price = (float)$_POST['price'];

    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=? WHERE id=?");
    $stmt->bind_param("ssdi",$name,$desc,$price,$id);
    $stmt->execute();
}

// ---------- FETCH ALL PRODUCTS ----------
$result = $conn->query("SELECT * FROM products");
?>