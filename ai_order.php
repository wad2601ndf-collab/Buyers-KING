<?php

header('Content-Type: application/json');

include 'config.php';
include 'grogai_request.php';

$text = $_POST['text'] ?? '';

$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';

$total_all = 0;
$payment_method = "pending";

if(trim($text) == ''){
    echo json_encode([
        'type'=>'chat',
        'message'=>'Silakan tulis pesan Anda.'
    ]);
    exit;
}

/* ================= AI PARSER ================= */

if(strtolower(trim($text)) == "menu"){
    $ai = ["intent"=>"menu"];
}else{
    $ai = askOpenAI($text);
}

if(!$ai){
    echo json_encode([
        'type'=>'chat',
        'message'=>'AI tidak merespon.'
    ]);
    exit;
}

/* ================= LOAD PRODUCTS ================= */

$products = mysqli_query($conn,"SELECT * FROM products");
$all_products = mysqli_fetch_all($products, MYSQLI_ASSOC);

/* ================= MENU ================= */

if(isset($ai['intent']) && $ai['intent']=="menu"){

    $menu = "<div class='menu-grid'>";

    foreach($all_products as $p){

        $id = (int)$p['id'];
        $namep = htmlspecialchars($p['name'],ENT_QUOTES);
        $price = (int)$p['price'];

        $image = !empty($p['image']) ? trim($p['image']) : 'assets/no-image.png';

        $menu .= "
        <div class='menu-card'>
            <img src='$image' class='menu-img'>
            <h4>$namep</h4>
            <p>Rp ".number_format($price,0,",",".")."</p>
            <small>Stok: {$p['stock']}</small>
            <button class='order-btn'
                data-id='$id'
                data-name='$namep'
                data-price='$price'
                data-image='$image'>
                Pesan
            </button>
        </div>";
    }

    $menu .= "</div>";

    echo json_encode([
        'type'=>'menu',
        'message'=>$menu
    ]);

    exit;
}

//* ================= ORDER ================= */

if(isset($ai['intent']) && $ai['intent']=="order"){

$items = $ai['items'] ?? [];

if(empty($items)){
echo json_encode([
'type'=>'chat',
'message'=>'Produk tidak dikenali.'
]);
exit;
}

$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';

$order_code = "BK".time(); // kode order unik

$total_all = 0;
$orderSummary = "";
$orderListWA = "";

foreach($items as $item){

$product_name = strtolower($item['product']);
$qty = (int)$item['qty'];

$product = mysqli_query($conn,"
SELECT * FROM products
WHERE name LIKE '%$product_name%'
LIMIT 1
");

if(mysqli_num_rows($product) == 0){
echo json_encode([
"type"=>"chat",
"message"=>"Produk tidak ditemukan."
]);
exit;
}

$row = mysqli_fetch_assoc($product);

/* cek stok */

if($row['stock'] < $qty){
echo json_encode([
"type"=>"chat",
"message"=>"⚠️ Stok ".$row['name']." tidak cukup."
]);
exit;
}

$total = $row['price'] * $qty;
$total_all += $total;

/* update stok */

mysqli_query($conn,"
UPDATE products
SET stock = stock - $qty
WHERE id=".$row['id']
);

/* simpan order */

mysqli_query($conn,"
INSERT INTO orders
(order_code,product_id,qty,total,
customer_name,customer_phone,customer_address,
payment_method,status)

VALUES(
'$order_code',
".$row['id'].",
$qty,
$total,
'$name',
'$phone',
'$address',
'pending',
'pending'
)
");

/* summary chat */

$orderSummary .= "
<img src='{$row['image']}' style='width:90px;border-radius:10px'><br>
{$row['name']} x $qty<br>
<b>Rp".number_format($total,0,',','.')."</b><br><br>
";

/* summary WA */

$orderListWA .=
"- ".$row['name']." x".$qty.
" = Rp".number_format($total,0,",",".")."\n";

}

/* format nomor */

$phone = preg_replace('/[^0-9]/','',$phone);

if(substr($phone,0,1) == "0"){
$phone = "62".substr($phone,1);
}

/* pesan whatsapp */

$message =
"🧾 ORDER BUYERS KING\n\n".
"Order ID: ".$order_code."\n\n".
"Nama: ".$name."\n".
"Alamat: ".$address."\n\n".
"Pesanan:\n".
$orderListWA."\n".
"Total: Rp".number_format($total_all,0,",",".")."\n";

$wa_text = urlencode($message);

$wa_link = "https://wa.me/".$phone."?text=".$wa_text;

/* notifikasi admin */

mysqli_query($conn,"
INSERT INTO notifications(message)
VALUES('🛒 Order baru masuk')
");

/* response */

echo json_encode([
"type"=>"order",
"message"=>"

✅ Order berhasil!

$orderSummary

<b>Total: Rp".number_format($total_all,0,",",".")."</b><br><br>

Pilih pembayaran:<br>

<button onclick=\"openQR()\">💳 QRIS</button>
<button onclick=\"cashPay()\">💵 Cash</button>

"
]);

exit;

}