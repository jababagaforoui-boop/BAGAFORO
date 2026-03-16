<?php
session_start();
if(!isset($_SESSION['admin'])) exit;

include "../config/db.php";
include "../config/security.php";

// Fetch admin info
$stmt = $conn->prepare("SELECT * FROM users WHERE id=? AND role='admin'");
$stmt->bind_param("i", $_SESSION['admin']);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// -------------------
// UPDATE ADMIN INFO
// -------------------
if(isset($_POST['update'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    
    $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $email, $_SESSION['admin']);
    $stmt->execute();
    $success = "Profile updated successfully!";
}

// -------------------
// CHANGE PASSWORD
// -------------------
if(isset($_POST['change_password'])){
    $current = sanitize($_POST['current_password']);
    $new = sanitize($_POST['new_password']);
    
    if(password_verify($current, $admin['password'])){
        if(strlen($new) < 8) $error = "Password must be 8+ characters";
        else{
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param("si", $hash, $_SESSION['admin']);
            $stmt->execute();
            $success = "Password updated successfully!";
        }
    } else $error = "Current password incorrect";
}
?>