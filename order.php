<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'buyer') {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['id'];
$pid = $_POST['pid'];
$qty = $_POST['qty'];

$p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$pid"));

$total = $p['price'] * $qty;

mysqli_query($conn,
    "INSERT INTO orders (user_id, product_id, quantity, total_price)
     VALUES ($uid,$pid,$qty,$total)"
);

mysqli_query($conn,
    "UPDATE products SET stock = stock - $qty WHERE id=$pid"
);

header("Location: orders_buyer.php");
