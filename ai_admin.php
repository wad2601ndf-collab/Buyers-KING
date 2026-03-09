<?php
session_start();
include 'config.php';

if ($_SESSION['role'] !== 'admin') {
    echo "Access denied";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background:#eef2ff;
}

.chat{
    display:flex;
    flex-direction:column;
    height:100%;
}

.messages{
    flex:1;
    padding:20px;
    overflow-y:auto;
}

.msg{
    padding:14px 18px;
    margin-bottom:14px;
    border-radius:16px;
    max-width:85%;
    line-height:1.5;
    font-size:14px;
}

.user{
    background:linear-gradient(135deg,#4f46e5,#6366f1);
    color:white;
    align-self:flex-end;
    border-bottom-right-radius:6px;
}

.bot{
    background:white;
    color:#333;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
    border-bottom-left-radius:6px;
}

.input-area{
    display:flex;
    padding:14px;
    background:white;
    border-top:1px solid #ddd;
}

input{
    flex:1;
    padding:10px 14px;
    border-radius:30px;
    border:1px solid #ddd;
}

button{
    margin-left:10px;
    padding:10px 18px;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,#4f46e5,#6366f1);
    color:white;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="chat">
    <div class="messages" id="chatBox">
        <div class="msg bot">
            🤖 Admin AI Ready.<br>
            Try: history, revenue, low stock
        </div>
    </div>

    <div class="input-area">
        <input id="msg" placeholder="Ask admin AI...">
        <button onclick="send()">Send</button>
    </div>
</div>

<script>

async function send(){

const input = document.getElementById("msg");
const text = input.value.trim();

if(!text) return;

addMsg(text,"user");
input.value="";

const res = await fetch("ai_admin_process.php",{
method:"POST",
headers:{'Content-Type':'application/x-www-form-urlencoded'},
body:"text="+encodeURIComponent(text)
});

const data = await res.json();

addMsg(data.message,"bot");

}
const chatBox = document.getElementById("chatBox");

function addMsg(text,type){
    const div = document.createElement("div");
    div.className = "msg "+type;
    div.innerHTML = text;
    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
}


setInterval(() => {
    fetch("check_notifications.php")
    .then(res => res.json())
    .then(data => {
        if(data.message){
            showToast("🚨 " + data.message);
        }
    });
}, 3000);
</script>

</body>
</html>