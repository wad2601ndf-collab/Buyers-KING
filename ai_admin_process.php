<?php
session_start();

header('Content-Type: application/json');

include 'config.php';

$text = strtolower(trim($_POST['text'] ?? ''));

/* ================= HISTORY ================= */

if($text == "history"){

$result = mysqli_query($conn,"
SELECT o.*, p.name
FROM orders o
JOIN products p ON o.product_id = p.id
ORDER BY o.id DESC
LIMIT 10
");

$html = "";

while($row = mysqli_fetch_assoc($result)){

$html .= "
<b>{$row['name']}</b> x {$row['qty']}<br>
Rp".number_format($row['total'],0,',','.')."<br><br>
";

}

echo json_encode([
"type"=>"chat",
"message"=>"📜 Order History<br><br>".$html
]);

exit;
}

/* ================= REVENUE ================= */

if($text == "revenue"){

$data = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT SUM(total) total FROM orders")
);

$total = $data['total'] ?? 0;

echo json_encode([
"type"=>"chat",
"message"=>"💰 Total Revenue<br><br>Rp".number_format($total,0,',','.')
]);

exit;
}

/* ================= LOW STOCK ================= */

if($text == "low stock"){

$q = mysqli_query($conn,"
SELECT name,stock
FROM products
WHERE stock < 5
ORDER BY stock ASC
");

$html = "";

while($r = mysqli_fetch_assoc($q)){
$html .= "⚠️ {$r['name']} - {$r['stock']} tersisa<br>";
}

echo json_encode([
"type"=>"chat",
"message"=>"⚠️ Low Stock Products<br><br>".$html
]);

exit;
}

/* ================= DEFAULT ================= */

echo json_encode([
"type"=>"chat",
"message"=>"Coba ketik:<br>history<br>revenue<br>low stock"
]);