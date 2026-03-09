<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

/* DASHBOARD DATA */

$totalProducts = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) total FROM products")
)['total'];

$totalOrders = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) total FROM orders")
)['total'];

$lowStock = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) total FROM products WHERE stock < 5")
)['total'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard | Buyers King</title>

<style>

body{
margin:0;
font-family:Arial;
background:#f5f7ff;
}

/* layout */

.wrapper{
display:flex;
justify-content:center;
gap:40px;
padding:40px;
}

/* dashboard */

.dashboard{
width:420px;
display:flex;
flex-direction:column;
gap:15px;
}

.box{
background:white;
padding:22px;
border-radius:14px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.box:hover{
transform:translateY(-3px);
}

/* button */

.orders-btn{
padding:12px;
border:none;
border-radius:10px;
background:#4f46e5;
color:white;
cursor:pointer;
}

/* toast */

.toast{
position:fixed;
top:30px;
right:30px;
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,.2);
display:none;
}

.toast.show{
display:block;
}

/* modal */

#ordersModal{
display:none;
position:fixed;
inset:0;
background:rgba(0,0,0,0.5);
justify-content:center;
align-items:center;
}

.modal-box{
background:white;
width:450px;
max-height:500px;
overflow:auto;
padding:20px;
border-radius:10px;
}

</style>
</head>

<body>

<div id="toast" class="toast"></div>

<div class="wrapper">

<div class="dashboard">

<h2>Buyers King Dashboard</h2>
<p>Welcome, <?= ucfirst($_SESSION['role']) ?></p>

<div class="box">
<p>Total Products</p>
<h3><?= $totalProducts ?></h3>
</div>

<div class="box">
<p>Total Orders</p>
<h3><?= $totalOrders ?></h3>
</div>

<button class="orders-btn" onclick="openOrders()">
📦 View Orders
</button>

<div class="box">
<p>Low Stock</p>
<h3 style="color:red"><?= $lowStock ?></h3>
</div>

<a href="products.php">Manage Products</a>
<a href="logout.php">Logout</a>

</div>

</div>

<!-- MODAL ORDERS -->

<div id="ordersModal">

<div class="modal-box">

<h3>Customer Orders</h3>

<div id="ordersContent"></div>

<br>

<button onclick="closeOrders()">Close</button>

</div>

</div>

<script>

/* ================= TOAST ================= */

function showToast(msg){

const toast=document.getElementById("toast");

toast.innerHTML=msg;

toast.classList.add("show");

setTimeout(()=>{
toast.classList.remove("show");
},3000);

}

/* ================= LOAD ORDERS ================= */

function openOrders(){

fetch("admin_orders.php")
.then(res=>res.text())
.then(data=>{

document.getElementById("ordersContent").innerHTML=data;

document.getElementById("ordersModal").style.display="flex";

});

}

function closeOrders(){

document.getElementById("ordersModal").style.display="none";

}

/* ================= NOTIFICATION CHECK ================= */

setInterval(()=>{

fetch("check_notifications.php")
.then(res=>res.json())
.then(data=>{

if(data.message){

showToast(data.message);

/* AMBIL ORDER TERBARU */

fetch("latest_order.php")
.then(res=>res.json())
.then(order=>{

if(order.wa){

setTimeout(()=>{
window.open(order.wa)
},1000)

}

})

}

})

},3000)

</script>

</body>
</html>