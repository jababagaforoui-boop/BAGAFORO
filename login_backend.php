<?php
session_start();
include "../config/db.php";
include "../config/security.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email_input = sanitize($_POST['email']);
    $password_input = sanitize($_POST['password']);

    $encrypted_email = encryptData($email_input);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    if(!$stmt){
        die("Prepare failed: ".$conn->error);
    }
    $stmt->bind_param("s", $encrypted_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()){
        if(password_verify($password_input, $row['password'])){
            $_SESSION['user'] = $row['id'];
            header("Location: dashboard.php"); // Redirect to user dashboard
            exit();
        } else {
            $_SESSION['error'] = "Incorrect password.";
        }
    } else {
        $_SESSION['error'] = "User not found.";
    }

    header("Location: login.php");
    exit();
}