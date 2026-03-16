<?php
session_start();
include "../config/db.php";
include "../config/security.php";

// SESSION CHECK
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = is_array($_SESSION['user']) ? $_SESSION['user']['id'] : $_SESSION['user'];

// HANDLE PROFILE UPDATE
if(isset($_POST['update'])){
    $name = encryptData(sanitize($_POST['name']));
    $email = encryptData(sanitize($_POST['email']));
    $password = $_POST['password'];

    if(!empty($password)){
        if(!preg_match('/^[a-zA-Z0-9]{8,}$/',$password)){
            $_SESSION['error'] = "Password must be at least 8 alphanumeric characters";
            header("Location: profile.php");
            exit();
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $hash, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $email, $user_id);
    }

    $stmt->execute();

    $_SESSION['success'] = "Profile updated successfully!";
    header("Location: profile.php");
    exit();
}

// GET USER INFO
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$name_val = $user ? decryptData($user['name']) : '';
$email_val = $user ? decryptData($user['email']) : '';
?>