<?php

header('Content-Type: application/json');

include "config.php";

/* AMBIL NOTIFIKASI TERBARU */

$result = mysqli_query($conn,"
SELECT * FROM notifications
WHERE is_read = 0
ORDER BY id DESC
LIMIT 1
");

$row = mysqli_fetch_assoc($result);

if($row){

/* TANDAI SUDAH DIBACA */

mysqli_query($conn,"
UPDATE notifications
SET is_read = 1
WHERE id=".$row['id']
);

echo json_encode([
"message"=>$row['message']
]);

}else{

echo json_encode([
"message"=>null
]);

}