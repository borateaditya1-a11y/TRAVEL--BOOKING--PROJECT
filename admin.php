<?php
session_start();

// check admin login
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<style>
body{
margin:0;
font-family:Arial;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(120deg,#0f172a,#1e293b,#020617);
color:white;
overflow:hidden;
}

body::before{
content:"";
position:absolute;
width:500px;
height:500px;
background:radial-gradient(circle,#22c55e55,transparent);
animation:move 8s infinite alternate;
}

@keyframes move{
from{transform:translate(-200px,-200px);}
to{transform:translate(300px,200px);}
}

.box{
background:rgba(255,255,255,0.08);
backdrop-filter:blur(10px);
padding:40px;
border-radius:20px;
text-align:center;
width:380px;
box-shadow:0 0 40px rgba(0,0,0,0.5);
z-index:1;
}

h1{
margin-bottom:25px;
font-size:26px;
}

a{
display:block;
margin:12px 0;
padding:12px;
background:#22c55e;
color:white;
text-decoration:none;
border-radius:10px;
transition:0.3s;
}

a:hover{
background:#16a34a;
transform:scale(1.05);
}
</style>
</head>

<body>

<div class="box">

<h1>Admin Dashboard</h1>

<a href="booking.php">View Bookings</a>
<a href="history.php">Payment History</a>
<a href="dashboard.php">User Dashboard</a>
<a href="logout_admin.php">Logout</a>

</div>

</body>
</html>