<?php
include 'config.php';

$result = mysqli_query($conn,"
    SELECT o.*, p.name, p.image
    FROM orders o
    JOIN products p ON o.product_id = p.id
    ORDER BY o.created_at DESC
    LIMIT 10
");

while($row = mysqli_fetch_assoc($result)){

echo "

<div style='margin-bottom:15px;padding-bottom:10px;border-bottom:1px solid #eee'>

<img src='{$row['image']}' width='60' style='border-radius:10px'><br>

<b>{$row['name']}</b> x {$row['qty']}<br>

Rp".number_format($row['total'],0,',','.')."<br>

<small style='color:#888'>{$row['created_at']}</small><br>

<a class='print-btn' href='print_receipt.php?id={$row['id']}' target='_blank'>
🖨 Print
</a>

</div>
";

}
?>