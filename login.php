<?php
session_start();
include 'config.php';

$error = '';

if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u'");
    $d = mysqli_fetch_assoc($q);

    if ($d && password_verify($p, $d['password'])) {
        $_SESSION['id'] = $d['id'];
        $_SESSION['role'] = $d['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Buyers King</title>

<style>
/* RESET */
*{
    box-sizing:border-box;
}

/* CENTER FIX */
html, body{
    width:100%;
    height:100%;
    margin:0;
}

/* FULL CENTER */
body{
    display:flex;
    align-items:center;
    justify-content:center;
    background: linear-gradient(135deg,#eef2ff,#f5f7ff);
    font-family: Arial, sans-serif;
}

/* LOGIN CARD */
.login-card{
    width:360px;
    padding:32px;
    background:white;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
    text-align:center;
    animation:fadeUp .6s ease;
}

/* ANIMATION */
@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* HEADER */
.login-title{
    font-size:22px;
    font-weight:bold;
    color:#4f46e5;
    margin-bottom:6px;
}

.login-sub{
    font-size:13px;
    color:#6b7280;
    margin-bottom:24px;
}

/* ERROR */
.error{
    background:#fee2e2;
    color:#991b1b;
    padding:10px;
    border-radius:10px;
    margin-bottom:14px;
    font-size:13px;
}

/* INPUT */
input{
    width:100%;
    padding:12px 14px;
    margin-bottom:14px;
    border-radius:12px;
    border:1px solid #d1d5db;
    font-size:14px;
    outline:none;
}

input:focus{
    border-color:#6366f1;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:#6366f1;
    color:white;
    font-weight:bold;
    font-size:14px;
    cursor:pointer;
}

button:hover{
    opacity:.9;
}

/* FOOTER */
.footer{
    margin-top:18px;
    font-size:12px;
    color:#9ca3af;
}
</style>
</head>

<body>

<div class="login-card">
    <div class="login-title">🤖 Buyers King</div>
    <div class="login-sub">Login to your dashboard</div>

    <?php if($error){ ?>
        <div class="error"><?= $error ?></div>
    <?php } ?>

    <form method="POST">
        <input name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <div class="footer">
        Buyers are King • AI Powered
    </div>
</div>

</body>
</html>
