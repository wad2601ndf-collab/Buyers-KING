<?php
session_start();
include 'config.php';

// proteksi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// ambil data produk
$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$p = mysqli_fetch_assoc($q);

// update produk
if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    mysqli_query($conn,
        "UPDATE products 
         SET name='$name', price='$price', stock='$stock'
         WHERE id=$id"
    );

    header("Location: products.php");
    exit;
}
?>

<h2>Edit Product</h2>

<form method="POST">
    <input type="text" name="name" value="<?= $p['name']; ?>" required>
    <input type="number" name="price" value="<?= $p['price']; ?>" required>
    <input type="number" name="stock" value="<?= $p['stock']; ?>" required>
    <button type="submit" name="update">Update</button>
</form>

<br>
<a href="products.php">Back</a>
