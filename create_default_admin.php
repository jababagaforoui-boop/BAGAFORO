<?php
include "config/db.php";
include "config/security.php";

// Default admin data
$name = encryptData("Administrator");
$email = encryptData("admin@bagaforo.com");
$password = password_hash("Admin123", PASSWORD_DEFAULT);

// Check if admin already exists
$stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND role='admin'");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    // Insert admin
    $stmt = $conn->prepare("INSERT INTO users (role,name,email,password) VALUES ('admin',?,?,?)");
    $stmt->bind_param("sss", $name, $email, $password);
    $stmt->execute();
    echo "Default Admin Created!";
} else {
    echo "Admin already exists!";
}
?>