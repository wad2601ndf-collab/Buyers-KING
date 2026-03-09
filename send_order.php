<?php

include "config.php";

$order = mysqli_query($conn,"
SELECT orders.*,products.name,products.image
FROM orders
JOIN products ON orders.product_id = products.id
ORDER BY orders.id DESC
LIMIT 1
");

$row = mysqli_fetch_assoc($order);

$admin_wa = "628123456789";

$message = "🧾 ORDER BARU BUYERS KING\n\n";
$message .= "Produk: ".$row['name']."\n";
$message .= "Qty: ".$row['qty']."\n";
$message .= "Total: Rp".number_format($row['total'],0,",",".")."\n";
$message .= "Payment: ".$row['payment_method'];

$wa_text = urlencode($message);

$wa_link = "https://wa.me/".$admin_wa."?text=".$wa_text;

echo json_encode([
"wa_link"=>$wa_link
]);