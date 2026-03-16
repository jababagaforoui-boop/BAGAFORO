<?php
session_start();
include "../config/db.php";
include "../config/security.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = encryptData(sanitize($_POST['name']));
    $email = encryptData(sanitize($_POST['email'])); // email encrypted
    $pass  = sanitize($_POST['password']);

    // Validate password: 8+ alphanumeric
    if (!validPassword($pass)) {
        $_SESSION['error'] = "Password must be 8+ alphanumeric characters.";
        header("Location: register.php");
        exit();
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0){
        $_SESSION['error'] = "Email already exists.";
        header("Location: register.php");
        exit();
    }

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
    if(!$stmt){
        die("Prepare failed: ".$conn->error);
    }
    $stmt->bind_param("sss", $name, $email, $hash);
    $stmt->execute();

    $_SESSION['success'] = "Account created. Please login.";
    header("Location: login.php");
    exit();
}