<?php
// ---------------------
// USERS BACKEND
// ---------------------

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check admin login
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// Include DB and security files only once
include_once "../config/db.php";
include_once "../config/security.php";

// ---------- CREATE USER ----------
if(isset($_POST['create'])){
    $name  = encryptData(sanitize($_POST['name']));
    $email = encryptData(sanitize($_POST['email']));
    $pass  = sanitize($_POST['password']);

    if(!preg_match('/^[a-zA-Z0-9]{8,}$/', $pass)){
        $_SESSION['error'] = "Password must be 8+ alphanumeric characters";
        header("Location: users.php");
        exit();
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt_check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    if($result_check->num_rows > 0){
        $_SESSION['error'] = "Email already exists";
        header("Location: users.php");
        exit();
    }

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
    if(!$stmt){
        die("Prepare failed: ".$conn->error);
    }
    $stmt->bind_param("sss", $name, $email, $hash);
    $stmt->execute();
    $_SESSION['success'] = "User created successfully";
    header("Location: users.php");
    exit();
}

// ---------- DELETE USER ----------
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $_SESSION['success'] = "User deleted successfully";
    header("Location: users.php");
    exit();
}

// ---------- UPDATE USER ----------
if(isset($_POST['update'])){
    $id    = (int)$_POST['id'];
    $name  = encryptData(sanitize($_POST['name']));
    $email = encryptData(sanitize($_POST['email']));

    $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi",$name,$email,$id);
    $stmt->execute();
    $_SESSION['success'] = "User updated successfully";
    header("Location: users.php");
    exit();
}

// ---------- FETCH USERS ----------
$users = [];
$result = $conn->query("SELECT * FROM users ORDER BY id DESC"); // fetch all users
while($row = $result->fetch_assoc()){
    $users[] = $row; // include every user now
}
?>