<?php
include 'config.php';

$id = $_GET['id'];

$q = mysqli_query($conn,"
SELECT o.*, p.name
FROM orders o
JOIN products p ON o.product_id = p.id
WHERE o.id = $id
");

$data = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>
<head>
<title>Receipt</title>

<style>
@page{
size:58mm auto;
margin:0;
}

body{
width:58mm;
margin:0;
padding:5px;
font-family:monospace;
font-size:12px;
}

.center{
text-align:center;
}

hr{
border:none;
border-top:1px dashed #000;
margin:6px 0;
}

.row{
display:flex;
justify-content:space-between;
}

</style>

</head>

<body onload="window.print()">

<div class="center">
<b>BUYERS KING</b><br>
AI Restaurant
</div>

<hr>

<div class="row">
<span>Produk</span>
<span><?= $data['name'] ?></span>
</div>

<div class="row">
<span>Qty</span>
<span><?= $data['qty'] ?></span>
</div>

<div class="row">
<span>Total</span>
<span>Rp<?= number_format($data['total'],0,',','.') ?></span>
</div>

<hr>

<div class="row">
<span>Metode</span>
<span><?= $data['payment_method'] ?></span>
</div>

<div class="row">
<span>Status</span>
<span><?= $data['status'] ?></span>
</div>

<hr>

<div class="center">
<?= $data['created_at'] ?><br>
Terima kasih 🙏
</div>

</body>
</html>