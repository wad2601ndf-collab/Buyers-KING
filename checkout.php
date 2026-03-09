<?php
session_start();
header('Content-Type: application/json');

if(empty($_SESSION['cart'])){
    echo json_encode([
        "status" => "error",
        "message" => "Keranjang kosong. Tidak bisa checkout."
    ]);
    exit;
}

$total = 0;

foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['qty'];
}

$_SESSION['cart'] = [];

echo json_encode([
    "status" => "success",
    "message" => "Total pembayaran: Rp " . number_format($total,0,",",".")
]);