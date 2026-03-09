<?php
include 'config.php';
$data = mysqli_query($conn,"
SELECT o.*, p.name 
FROM orders o 
JOIN products p ON o.product_id = p.id
ORDER BY o.id DESC
");
?>

<h2>Incoming Orders</h2>
<table border="1" cellpadding="10">
<tr>
<th>Product</th>
<th>Qty</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($r=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $r['name'] ?></td>
<td><?= $r['qty'] ?></td>
<td>Rp <?= number_format($r['total']) ?></td>
<td><?= strtoupper($r['payment_method']) ?></td>
<td><?= $r['status'] ?></td>
<td>
<a href="update_order.php?id=<?= $r['id'] ?>&status=accepted">Accept</a>
<a href="update_order.php?id=<?= $r['id'] ?>&status=rejected">Reject</a>
</td>
</tr>
<?php } ?>
</table>