<?php
include "../config/db.php";
include "../config/security.php";

// Admin credentials
$admin_name  = encryptData("Admin"); // Display name
$admin_email = encryptData("Bagaforo@gmail.com"); // Email (encrypted)
$admin_pass  = "A1234567890"; // Plain password
$hash_pass   = password_hash($admin_pass, PASSWORD_DEFAULT); // Hash password

// Insert admin into users table
$stmt = $conn->prepare("INSERT INTO users(name,email,password,created_at) VALUES(?,?,?,NOW())");
$stmt->bind_param("sss", $admin_name, $admin_email, $hash_pass);
if($stmt->execute()){
    echo "Admin account created successfully!";
} else {
    echo "Error: ".$stmt->error;
}