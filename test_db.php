<?php
include 'config.php';

$result = mysqli_query($conn, "SELECT * FROM products");

if($result){
    echo "Database CONNECTED ✅";
} else {
    echo "Database ERROR ❌";
}