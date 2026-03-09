<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "buyers_king";

$conn = mysqli_connect($host, $user, $pass, $db);

// Gunakan API Key yang terlihat aktif di dashboard Anda
$groqKey = "api"; 

date_default_timezone_set("Asia/Jakarta");
?>