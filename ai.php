<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Mini Buyers King AI</title>
<style>
body{
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#f6f8fc,#eef1f6);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.chat{
    width:380px;
    height:650px;
    background:white;
    border-radius:25px;
    box-shadow:0 25px 50px rgba(0,0,0,.08);
    display:flex;
    flex-direction:column;
    overflow:hidden;
}

.header{
    background:linear-gradient(135deg,#e67e22,#f39c12);
    color:white;
    padding:18px;
    text-align:center;
    font-weight:600;
    font-size:16px;
    letter-spacing:.5px;
}

.messages{
    flex:1;
    padding:18px;
    overflow-y:auto;
    background:#fafafa;
    display:flex;
    flex-direction:column;
    gap:10px;
}

.msg{
    max-width:75%;
    padding:12px 16px;
    border-radius:18px;
    font-size:14px;
    line-height:1.4;
    animation:fadeUp .3s ease;
}

.user{
    background:linear-gradient(135deg,#e67e22,#f39c12);
    color:white;
    align-self:flex-end;
    border-bottom-right-radius:6px;
}

.bot{
    background:white;
    color:#333;
    align-self:flex-start;
    border-bottom-left-radius:6px;
    box-shadow:0 4px 10px rgba(0,0,0,.05);
}

.input-area{
    display:flex;
    padding:15px;
    background:white;
    border-top:1px solid #eee;
}

input{
    flex:1;
    padding:12px 15px;
    border-radius:30px;
    border:1px solid #ddd;
    outline:none;
    font-size:14px;
}

input:focus{
    border-color:#e67e22;
}

.product-img{
    width:130px;
    border-radius:20px;
    margin:10px 0;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
    transition:0.3s ease;
    animation:popIn 0.4s ease;
}

.product-img:hover{
    transform:scale(1.05);
}

@keyframes popIn{
    from{
        opacity:0;
        transform:scale(0.8);
    }
    to{
        opacity:1;
        transform:scale(1);
    }
}

button{
    margin-left:10px;
    padding:10px 18px;
    border:none;
    border-radius:25px;
    background:linear-gradient(135deg,#e67e22,#f39c12);
    color:white;
    font-weight:500;
    cursor:pointer;
    transition:0.2s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 12px rgba(230,126,34,.3);
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(10px)}
    to{opacity:1; transform:translateY(0)}
}
.qr-modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.6);
    display:none;
    justify-content:center;
    align-items:center;
    animation:fadeIn 0.3s ease;
}

.qr-box{
    background:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
    width:320px;
    box-shadow:0 20px 40px rgba(0,0,0,0.2);
    animation:scaleIn 0.3s ease;
}

.qr-box button{
    margin:5px;
    padding:8px 15px;
    border:none;
    border-radius:20px;
    background:#e67e22;
    color:white;
    cursor:pointer;
}

.close-btn{
    background:#ccc !important;
    color:black !important;
}

@keyframes fadeIn{
    from{opacity:0}
    to{opacity:1}
}

@keyframes scaleIn{
    from{transform:scale(0.8)}
    to{transform:scale(1)}
}

.toast-success{
    position:fixed;
    top:30px;
    left:50%;
    transform:translateX(-50%) scale(0.8);
    background:#27ae60;
    color:white;
    padding:14px 25px;
    border-radius:30px;
    font-weight:bold;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
    opacity:0;
    transition:all .3s ease;
    z-index:9999;
}
.order-card{
    animation:fadeUpCard 0.4s ease;
}

@keyframes fadeUpCard{
    from{
        opacity:0;
        transform:translateY(15px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.toast-success.show{
    opacity:1;
    transform:translateX(-50%) scale(1);
}

.menu-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:15px;
    padding:10px 5px;
}

.menu-card{
    background:#fff;
    border-radius:18px;
    padding:12px;
    text-align:center;
    box-shadow:0 8px 18px rgba(0,0,0,0.08);
    transition:all .2s ease;
}

.menu-card:hover{
    transform:translateY(-4px);
    box-shadow:0 12px 25px rgba(0,0,0,0.12);
}

.menu-img{
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:50%;
    margin-bottom:8px;
}

.menu-card h4{
    font-size:14px;
    margin:5px 0;
}

.menu-card p{
    font-weight:bold;
    color:#e67e22;
    margin:3px 0;
}

.menu-card small{
    display:block;
    font-size:12px;
    color:#777;
    margin-bottom:8px;
}

.menu-card button{
    width:100%;
    padding:6px;
    font-size:13px;
    border-radius:20px;
}

.messages{
    flex:1;
    padding:15px;
    overflow:auto;
    scrollbar-width:thin;
}

.product-modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.5);
    display:none;
    justify-content:center;
    align-items:center;
    animation:fadeIn .3s ease;
}

.product-box{
    background:white;
    width:320px;
    padding:25px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
    animation:scaleIn .3s ease;
}

.modal-img{
    width:150px;
    border-radius:20px;
    margin-bottom:10px;
}

.qty-box{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:15px;
    margin:15px 0;
}

.qty-box button{
    width:35px;
    height:35px;
    border-radius:50%;
    font-size:18px;
}

.add-btn{
    width:100%;
    margin-bottom:10px;
}

@keyframes fadeIn{
    from{opacity:0}
    to{opacity:1}
}

@keyframes scaleIn{
    from{transform:scale(0.8)}
    to{transform:scale(1)}
}

.menu-wrapper{
    width:100%;
    margin:10px 0;
}

.menu-wrapper .menu-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:15px;
}

.main-wrapper{
    display:flex;
    gap:20px;
    height:100vh;
    padding:20px;
    box-sizing:border-box;
}

/* CHAT */
.chat-panel{
    flex:1;
    background:white;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
    display:flex;
    flex-direction:column;
    overflow:hidden;
}

.chat-header{
    background:linear-gradient(135deg,#f59e0b,#f97316);
    color:white;
    padding:18px;
    font-weight:bold;
    text-align:center;
}

.chat-box{
    flex:1;
    padding:15px;
    overflow-y:auto;
}

.chat-input{
    display:flex;
    padding:15px;
    border-top:1px solid #eee;
}

.chat-input input{
    flex:1;
    padding:10px;
    border-radius:20px;
    border:1px solid #ddd;
}

.chat-input button{
    margin-left:10px;
    padding:10px 18px;
    border:none;
    border-radius:20px;
    background:#f97316;
    color:white;
    cursor:pointer;
}


.modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.4);
    backdrop-filter:blur(6px);
    display:flex;
    justify-content:center;
    align-items:center;
    opacity:0;
    pointer-events:none;
    transition:.3s;
    z-index:9999;
}

.modal.show{
    opacity:1;
    pointer-events:auto;
}

.modal-content{
    background:white;
    width:400px;
    max-height:500px;
    overflow-y:auto;
    border-radius:20px;
    padding:20px;
    box-shadow:0 30px 80px rgba(0,0,0,.25);
}

.history-btn{
    float:right;
    background:white;
    border:none;
    padding:6px 12px;
    border-radius:20px;
    cursor:pointer;
    font-size:12px;
    color:#f97316;
}


.print-btn{
display:inline-block;
margin-top:6px;
padding:4px 10px;
font-size:12px;
border-radius:20px;
background:linear-gradient(135deg,#f59e0b,#f97316);
color:white;
text-decoration:none;
}

.print-btn:hover{
opacity:0.9;
}

</style>
</head>
<body>

    <div id="toastSuccess" class="toast-success">
    ✅ Pembayaran berhasil
</div>

<div id="qrModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
    <div style="background:white; padding:25px; border-radius:15px; text-align:center; width:320px;">
        <h3>Scan QRIS</h3>

        <img src="assets/qris.jpg" width="200" style="margin:15px 0;">

        <br>
        <button onclick="confirmPay('QRIS')">Sudah Bayar</button>
        <button onclick="closeModal()" style="background:#ccc;color:black;">Batal</button>
    </div>
</div>

<div id="productModal" class="product-modal">
    <div class="product-box">
        <img id="modalImg" class="modal-img">
        <h3 id="modalName"></h3>
        <p id="modalPrice"></p>

        <div class="qty-box">
            <button onclick="changeQty(-1)">−</button>
            <span id="qty">1</span>
            <button onclick="changeQty(1)">+</button>
        </div>

        <button class="add-btn" onclick="confirmOrder()">Tambah ke Order</button>
        <button class="close-btn" onclick="closeProduct()">Tutup</button>
    </div>
</div>

<div class="chat">

    <div class="header">
        🤖 Mini Buyers King AI
        <button class="history-btn" onclick="openHistory()">📜 History</button>
    </div>

    <div class="messages" id="chatBox"></div>

    <div class="input-area">
        <input id="textInput" placeholder="Tulis pesan...">
        <button onclick="send()">Kirim</button>
    </div>

</div>

<!-- MODAL HISTORY -->
<div id="historyModal" class="modal">
    <div class="modal-content">

        <div style="display:flex;justify-content:space-between;align-items:center;">
            <h3 style="margin:0;">📜 Order History</h3>
            <span onclick="closeHistory()" 
                style="font-size:20px;cursor:pointer;font-weight:bold;">
                ❌
            </span>
        </div>

        <hr>

        <div id="historyContent"></div>

    </div>
</div>

</body>

<script>

/* ================= GLOBAL addMsg (DIPINDAH SAJA) ================= */

function addMsg(text,type){

    const chatBox = document.getElementById('chatBox');

    if(type === "menu"){
        const div=document.createElement('div');
        div.className='menu-wrapper';
        div.innerHTML=text;
        chatBox.appendChild(div);
        chatBox.scrollTop=chatBox.scrollHeight;
        return;
    }

    const div=document.createElement('div');
    div.className='msg '+type;
    div.innerHTML=text;
    chatBox.appendChild(div);
    chatBox.scrollTop=chatBox.scrollHeight;
}

document.addEventListener("DOMContentLoaded", function(){

const chatBox = document.getElementById('chatBox');
const input = document.getElementById('textInput');

/* ================= CHAT ================= */

window.send = async function(){

    const val = input.value.trim();
    if(!val) return;

    addMsg(val,'user');
    input.value='';

    try{

        const res = await fetch('ai_order.php',{
            method:'POST',
            headers:{
                'Content-Type':'application/x-www-form-urlencoded'
            },
            body:'text='+encodeURIComponent(val)
        });

        const text = await res.text();   // baca sebagai text dulu

        if(!text){
            addMsg("Server tidak memberikan respon.",'bot');
            return;
        }

        let data;

        try{
            data = JSON.parse(text);
        }catch(e){
            console.error("Response bukan JSON:", text);
            addMsg("Terjadi kesalahan server.",'bot');
            return;
        }

        if(data.type === "menu"){
            addMsg(data.message,"menu");
        }else{
            addMsg(data.message,"bot");
        }

    }catch(err){
        console.error(err);
        addMsg("Terjadi kesalahan server.",'bot');
    }
}

/* ================= PAYMENT ================= */

window.pay = function(method){
    if(method==='qris'){
        addMsg("Silakan scan QR berikut:<br><img src='assets/qris.jpg' width='200'>",'bot');
    }else{
        addMsg("Silakan bayar cash saat pengambilan.",'bot');
    }
}

window.openQR = function(){
    document.getElementById("qrModal").style.display = "flex";
}

window.closeQR = function(){
    document.getElementById("qrModal").style.display = "none";
}

window.confirmPay = function(method){
    closeQR();
    showToast("Pembayaran berhasil");

    setTimeout(()=>{
        addMsg("🙏 Terima kasih atas pesanannya. Silakan menunggu pesanan Anda sedang diproses.", "bot");
    },1500);
}

window.closeModal = function(){
    closeQR();
}

window.showToast = function(message){
    const toast = document.getElementById("toastSuccess");

    toast.innerText = "✅ " + message;
    toast.classList.add("show");

    setTimeout(()=>{
        toast.classList.remove("show");
    },2000);
}

window.cashPay = function(){
    addMsg("💵 Silakan bayar cash saat pengambilan.", "bot");
    showToast("Metode Cash dipilih");

    setTimeout(()=>{
        addMsg("🙏 Terima kasih atas pesanannya. Silakan menunggu pesanan Anda sedang diproses.", "bot");
    },1500);
}

/* ================= PRODUCT MODAL ================= */

let currentProduct = {};
let quantity = 1;

window.openProduct = function(id,name,price,image){
    currentProduct = {id,name,price};
    quantity = 1;

    document.getElementById("modalImg").src = image;
    document.getElementById("modalName").innerText = name;
    document.getElementById("modalPrice").innerText = "Rp " + Number(price).toLocaleString();
    document.getElementById("qty").innerText = quantity;

    document.getElementById("productModal").style.display = "flex";
}

window.closeProduct = function(){
    document.getElementById("productModal").style.display = "none";
}

window.changeQty = function(amount){
    quantity += amount;
    if(quantity < 1) quantity = 1;
    document.getElementById("qty").innerText = quantity;
}

window.confirmOrder = function(){
    closeProduct();
    input.value = quantity + " " + currentProduct.name;
    send();
}

/* ================= CLICK HANDLER ================= */

document.addEventListener("click", function(e){

    if(e.target.classList.contains("order-btn")){
        openProduct(
            e.target.dataset.id,
            e.target.dataset.name,
            e.target.dataset.price,
            e.target.dataset.image
        );
    }

    if(e.target.classList.contains("history-chat-btn")){
        openHistory();
    }

});

/* ================= HISTORY ================= */

window.openHistory = function(){
    fetch("history_api.php")
    .then(res => res.text())
    .then(data => {
        document.getElementById("historyContent").innerHTML = data;
        document.getElementById("historyModal").classList.add("show");
    });
}

window.closeHistory = function(){
    document.getElementById("historyModal").classList.remove("show");
}

document.getElementById("historyModal").addEventListener("click", function(e){
    if(e.target.id === "historyModal"){
        closeHistory();
    }
});


/* ================= VIEW CART (SATU SAJA) ================= */

window.viewCart = async function(){
    try{
        const res = await fetch('view_cart.php');
        const data = await res.text();
        addMsg(data,"bot");
    }catch(err){
        addMsg("Gagal membuka keranjang.","bot");
    }
}

/* ================= CHECKOUT (SATU SAJA) ================= */

window.checkoutCart = async function(){
    try{
        const res = await fetch('checkout.php');
        const data = await res.json();

        if(data.status === "error"){
            addMsg("❌ " + data.message, "bot");
            return;
        }

        addMsg("🛒 Checkout berhasil<br>" + data.message +
               "<br><br>Pilih metode pembayaran:<br>" +
               "<button onclick='openQR()'>💳 QRIS</button> " +
               "<button onclick='cashPay()'>💵 Cash</button>",
               "bot");

    }catch(err){
        addMsg("Gagal checkout.","bot");
    }
}

});
</script>
</body>
</html>