<?php
session_start();
include "../config/db.php";
include "../config/security.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email_input = sanitize($_POST['email']);
    $password_input = sanitize($_POST['password']);

    // FETCH ALL USERS and compare decrypted email
    $stmt = $conn->prepare("SELECT * FROM users ORDER BY id DESC");
    $stmt->execute();
    $result = $stmt->get_result();

    $admin_found = false;

    while($row = $result->fetch_assoc()) {
        if (decryptData($row['email']) === $email_input) {
            $admin_found = true;

            if (password_verify($password_input, $row['password'])) {
                $_SESSION['admin'] = $row['id'];
                header("Location: dashboard.php");
                exit();
            } else {
                $_SESSION['error'] = "Incorrect password.";
                break;
            }
        }
    }

    if (!$admin_found) {
        $_SESSION['error'] = "Admin not found.";
    }

    header("Location: login.php");
    exit();
}