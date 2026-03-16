<?php include "users_backend.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Management</title>

<!-- Google Fonts + FontAwesome -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Users Page CSS -->
<link rel="stylesheet" href="../assets/users.css">
</head>
<body>

<!-- Animated Background -->
<div class="animated-bg"></div>
<canvas id="particles"></canvas>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="logo">Bagaforo</div>
    <nav>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="users.php" class="active"><i class="fas fa-users"></i> Users</a>
        <a href="products.php"><i class="fas fa-box"></i> Products</a>
        <a href="#"><i class="fas fa-cog"></i> Settings</a>

        <div class="profile-sidebar">
            <img src="https://i.pravatar.cc/40" alt="Admin">
            <span>Admin</span>
            <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>
</aside>

<!-- Main Content -->
<div class="container">
    <h2>User Management</h2>

    <!-- Display error/success -->
    <?php if(isset($_SESSION['error'])): ?>
        <p class="error-msg"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>
    <?php if(isset($_SESSION['success'])): ?>
        <p class="success-msg"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
    <?php endif; ?>

    <!-- Create User Form -->
    <form method="POST" class="form-inline">
        <input name="name" required placeholder="Name">
        <input name="email" type="email" required placeholder="Email">
        <input name="password" type="password" required placeholder="Password">
        <button name="create"><i class="fas fa-user-plus"></i> Add User</button>
    </form>

    <!-- Users Table -->
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($users)): ?>
            <?php foreach($users as $row): ?>
                <tr>
                    <td><?= decryptData($row['name']) ?></td>
                    <td><?= decryptData($row['email']) ?></td>
                    <td>
                        <button class="btn-update" onclick="openModal(<?= $row['id'] ?>,'<?= decryptData($row['name']) ?>','<?= decryptData($row['email']) ?>')">
                            <i class="fas fa-edit"></i> Update
                        </button>
                        <a href="?delete=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this user?');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3" style="text-align:center;">No users found</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div id="updateModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <h3>Update User</h3>
    <form method="POST">
        <input type="hidden" id="modal-id" name="id">
        <input type="text" id="modal-name" name="name" required placeholder="Name">
        <input type="email" id="modal-email" name="email" required placeholder="Email">
        <button type="submit" name="update"><i class="fas fa-save"></i> Save Changes</button>
    </form>
  </div>
</div>

<!-- JS -->
<script src="../assets/particles.js"></script>
<script>
function openModal(id,name,email){
    document.getElementById('updateModal').style.display='block';
    document.getElementById('modal-id').value=id;
    document.getElementById('modal-name').value=name;
    document.getElementById('modal-email').value=email;
}
function closeModal(){
    document.getElementById('updateModal').style.display='none';
}
window.onclick = function(event){
    if(event.target == document.getElementById('updateModal')){
        closeModal();
    }
}
</script>
</body>
</html>