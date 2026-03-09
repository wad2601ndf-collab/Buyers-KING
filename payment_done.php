<?php

include "config.php";

/* AMBIL ORDER TERAKHIR */

$order = mysqli_query($conn,"
SELECT orders.*,products.name
FROM orders
JOIN products ON products.id = orders.product_id
ORDER BY orders.id DESC
LIMIT 1
");

$row = mysqli_fetch_assoc($order);

/* BUAT NOTIFIKASI */

$message = "🛒 Order baru: ".$row['name']." x".$row['qty'];

mysqli_query($conn,"
INSERT INTO notifications(message,is_read)
VALUES('$message',0)
");

echo json_encode([
"status"=>"ok"
]);