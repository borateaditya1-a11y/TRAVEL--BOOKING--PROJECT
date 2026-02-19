<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

/* LIVE BACKGROUND */
body{
    height:100vh;
    overflow:hidden;
    background: linear-gradient(-45deg,#0f2027,#203a43,#2c5364,#1a1a2e);
    background-size:400% 400%;
    animation: gradientFlow 20s ease infinite;
}

@keyframes gradientFlow{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* Floating particles */
body::before{
    content:"";
    position:absolute;
    width:200%;
    height:200%;
    background:url('https://www.transparenttextures.com/patterns/stardust.png');
    animation: floatParticles 60s linear infinite;
    opacity:0.25;
}

@keyframes floatParticles{
    from{transform:translate(0,0);}
    to{transform:translate(-500px,-500px);}
}

/* CENTER CONTAINER */
.dashboard{
    position:relative;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    width:90%;
    max-width:900px;
    padding:40px;
    border-radius:20px;
    backdrop-filter: blur(15px);
    background: rgba(255,255,255,0.08);
    box-shadow:0 0 40px rgba(0,0,0,0.5);
    text-align:center;
    color:white;
    animation: fadeIn 2s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translate(-50%,-60%);}
    to{opacity:1; transform:translate(-50%,-50%);}
}

h1{
    font-size:38px;
    margin-bottom:10px;
    letter-spacing:1px;
}

.welcome{
    font-size:18px;
    opacity:0.8;
    margin-bottom:30px;
}

/* BUTTON GRID */
.grid{
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
}

.card{
    padding:25px;
    border-radius:15px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(8px);
    transition:0.4s;
    cursor:pointer;
}

.card:hover{
    transform:scale(1.05);
    background: rgba(255,255,255,0.2);
}

a{
    text-decoration:none;
    color:white;
    font-size:18px;
    font-weight:bold;
}

.logout{
    margin-top:30px;
    display:inline-block;
    padding:12px 30px;
    border-radius:30px;
    background:rgba(255,0,0,0.6);
    transition:0.3s;
}

.logout:hover{
    background:red;
}
</style>

</head>

<body>

<div class="dashboard">

<h1>Travel Dashboard</h1>
<div class="welcome">Welcome, <?php echo $_SESSION['user']; ?></div>

<div class="grid">

<div class="card"><a href="booking.php">Book Trip</a></div>
<div class="card"><a href="history.php">Booking History</a></div>
<div class="card"><a href="payment.php">Payments</a></div>
<div class="card"><a href="contact.php">Contact Us</a></div>

</div>

<a class="logout" href="backend/logout.php">Logout</a>

</div>

</body>
</html>