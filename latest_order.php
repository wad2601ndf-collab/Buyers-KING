<?php

include "config.php";

$q = mysqli_query($conn,"
SELECT 
orders.order_code,
orders.customer_name,
orders.customer_phone,
orders.customer_address,
SUM(orders.total) as grand_total,
GROUP_CONCAT(CONCAT(products.name,' x',orders.qty) SEPARATOR '\n') as items

FROM orders
JOIN products ON products.id = orders.product_id
GROUP BY orders.order_code
ORDER BY MAX(orders.id) DESC
LIMIT 1
");

$row = mysqli_fetch_assoc($q);

/* FORMAT NOMOR WA */

$phone = preg_replace('/[^0-9]/','',$row['customer_phone']);

if(substr($phone,0,1) == "0"){
$phone = "62".substr($phone,1);
}

/* STRUK */

$text = urlencode(
"🧾 ORDER BUYERS KING\n\n".
"Order ID: ".$row['order_code']."\n\n".
"Nama: ".$row['customer_name']."\n".
"Pesanan:\n".$row['items']."\n\n".
"Total: Rp".number_format($row['grand_total'],0,",",".")."\n".
"Alamat: ".$row['customer_address']
);

$link = "https://wa.me/".$phone."?text=".$text;

echo json_encode([
"wa"=>$link
]);