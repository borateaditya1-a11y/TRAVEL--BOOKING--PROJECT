<?php
session_start();
include "backend/db.php";

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}

$user = $_SESSION['user'];
$result = mysqli_query($conn,"SELECT * FROM booking WHERE user_name='$user'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Payments</title>

<style>
body{
margin:0;
font-family:Arial;
background:linear-gradient(135deg,#0f172a,#1e293b);
color:white;
padding:40px;
}

h1{text-align:center;margin-bottom:30px;}

.table{
background:rgba(255,255,255,0.08);
border-radius:15px;
padding:20px;
backdrop-filter:blur(10px);
}

.row{
display:grid;
grid-template-columns:2fr 1fr 1fr 1fr 1fr;
padding:12px;
border-bottom:1px solid rgba(255,255,255,0.1);
align-items:center;
}

.header{font-weight:bold;opacity:0.9;}

button{
padding:8px 15px;
border:none;
border-radius:8px;
background:#22c55e;
color:white;
cursor:pointer;
}

.done{color:#22c55e;font-weight:bold;}
.pending{color:#facc15;font-weight:bold;}
</style>
</head>

<body>

<h1>Your Payments</h1>

<div class="table">

<div class="row header">
<div>Trip</div>
<div>Total</div>
<div>Paid</div>
<div>Status</div>
<div>Action</div>
</div>

<?php

if(mysqli_num_rows($result)==0){
echo "<div style='padding:20px;text-align:center;'>No bookings yet</div>";
}

while($row=mysqli_fetch_assoc($result)){

$total = $row['total_amount'];
$paid = $row['paid_amount'];
$remain = $total - $paid;

$status = ($remain<=0) ? "FULL PAID" : "PENDING";
$class = ($remain<=0) ? "done" : "pending";

echo "<div class='row'>
<div>{$row['package']}</div>
<div>₹$total</div>
<div>₹$paid</div>
<div class='$class'>$status</div>
<div>";

if($remain>0){
echo "
<form action='backend/pay.php' method='POST'>
<input type='hidden' name='id' value='{$row['id']}'>
<input type='number' name='amount' placeholder='Amount' required>
<button>Pay</button>
</form>";
}else{
echo "✔";
}

echo "</div></div>";
}
?>

</div>

</body>
</html>