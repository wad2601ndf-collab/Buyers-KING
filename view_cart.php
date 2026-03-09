<?php
session_start();

if(empty($_SESSION['cart'])){
    echo "Keranjang kosong.";
    exit;
}

$total = 0;
$output = "<b>🛒 Isi Keranjang:</b><br><br>";

foreach($_SESSION['cart'] as $item){

    $subtotal = $item['price'] * $item['qty'];
    $total += $subtotal;

    $output .= "
    {$item['name']} x {$item['qty']}<br>
    Rp ".number_format($subtotal,0,",",".")."<br><br>
    ";
}

$output .= "<b>Total: Rp ".number_format($total,0,",",".")."</b>";

echo $output;