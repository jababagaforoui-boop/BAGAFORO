<?php include "products_backend.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product Management</title>

<!-- Google Fonts + FontAwesome -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Products CSS -->
<link rel="stylesheet" href="../assets/products.css">
</head>
<body>

<!-- Animated Background & Particles -->
<div class="animated-bg"></div>
<canvas id="particles"></canvas>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="logo">Bagaforo</div>
    <nav>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="users.php"><i class="fas fa-users"></i> Users</a>
        <a href="products.php" class="active"><i class="fas fa-box"></i> Products</a>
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
    <h2>Product Management</h2>

    <!-- Create Product Form -->
    <form method="POST" class="form-inline">
        <input name="name" required placeholder="Product Name">
        <input name="description" required placeholder="Description">
        <input name="price" required type="number" step="0.01" placeholder="Price">
        <button name="create">Add Product</button>
    </form>

    <!-- Products Table -->
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= decryptData($row['name']) ?></td>
                <td><?= decryptData($row['description']) ?></td>
                <td><?= $row['price'] ?></td>
                <td>
                    <button class="btn-update" onclick="openModal(<?= $row['id'] ?>,'<?= decryptData($row['name']) ?>','<?= decryptData($row['description']) ?>',<?= $row['price'] ?>)">
                        <i class="fas fa-edit"></i> Update
                    </button>
                    <a href="?delete=<?= $row['id'] ?>" class="btn-delete"><i class="fas fa-trash"></i> Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div id="updateModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <h3>Update Product</h3>
    <form method="POST">
        <input type="hidden" id="modal-id" name="id">
        <input type="text" id="modal-name" name="name" required placeholder="Product Name">
        <input type="text" id="modal-description" name="description" required placeholder="Description">
        <input type="number" step="0.01" id="modal-price" name="price" required placeholder="Price">
        <button type="submit" name="update">Save Changes</button>
    </form>
  </div>
</div>

<!-- JS -->
<script src="../assets/particles.js"></script>
<script>
function openModal(id,name,desc,price){
    document.getElementById('updateModal').style.display='block';
    document.getElementById('modal-id').value=id;
    document.getElementById('modal-name').value=name;
    document.getElementById('modal-description').value=desc;
    document.getElementById('modal-price').value=price;
}
function closeModal(){document.getElementById('updateModal').style.display='none';}
window.onclick = function(event){
    if(event.target == document.getElementById('updateModal')) closeModal();
}
</script>
</body>
</html>