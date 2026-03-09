<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'buyer') {
    header("Location: login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM products WHERE stock > 0");
?>

<h2>Shop (Buyers Are King 👑)</h2>

<table border="1" cellpadding="5">
<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Buy</th>
</tr>

<?php while($p = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $p['name'] ?></td>
    <td><?= $p['price'] ?></td>
    <td><?= $p['stock'] ?></td>
    <td>
        <form method="POST" action="order.php">
            <input type="hidden" name="pid" value="<?= $p['id'] ?>">
            <input type="number" name="qty" min="1" max="<?= $p['stock'] ?>" required>
            <button>Buy</button>
        </form>
    </td>
</tr>
<?php } ?>
</table>

<br>
<a href="orders_buyer.php">My Orders</a> |
<a href="logout.php">Logout</a>
