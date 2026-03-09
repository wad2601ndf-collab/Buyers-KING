<?php

include "config.php";

$result = mysqli_query($conn,"
SELECT 
orders.order_code,
orders.customer_name,
SUM(orders.total) as grand_total,
GROUP_CONCAT(CONCAT(products.name,' x',orders.qty) SEPARATOR '<br>') as items
FROM orders
JOIN products ON products.id = orders.product_id
GROUP BY orders.order_code
ORDER BY MAX(orders.id) DESC
");

while($row = mysqli_fetch_assoc($result)){

echo "

<div style='border-bottom:1px solid #eee;padding:10px'>

<b>Order ID:</b> ".$row['order_code']."<br>
<b>Customer:</b> ".$row['customer_name']."<br><br>

".$row['items']."<br><br>

<b>Total:</b> Rp".number_format($row['grand_total'],0,",",".")."

</div>

";

}

?>