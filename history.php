<?php
session_start();
include "backend/db.php";

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}

$user = $_SESSION['user'];
$result = mysqli_query($conn,"SELECT * FROM booking WHERE user_name='$user' ORDER BY booking_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking History</title>

<style>
body{
margin:0;
font-family:Arial;
background:linear-gradient(135deg,#0f172a,#1e293b);
color:white;
padding:40px;
}

h1{
text-align:center;
margin-bottom:30px;
font-size:32px;
}

/* grid layout */
.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:25px;
}

/* card */
.card{
background:rgba(255,255,255,0.08);
border-radius:18px;
overflow:hidden;
backdrop-filter:blur(10px);
box-shadow:0 10px 40px rgba(0,0,0,0.5);
padding:20px;
transition:0.3s;
}

.card:hover{
transform:scale(1.05);
}

.location{
font-size:24px;
font-weight:bold;
margin-bottom:10px;
}

.date{
opacity:0.8;
margin-bottom:15px;
}

img{
width:100%;
height:160px;
object-fit:cover;
border-radius:12px;
margin-bottom:10px;
}

.empty{
text-align:center;
opacity:0.7;
font-size:18px;
}

a{
display:block;
text-align:center;
margin-top:30px;
color:#38bdf8;
text-decoration:none;
font-size:18px;
}
</style>
</head>

<body>

<h1>Your Booking History</h1>

<div class="grid">

<?php
if(mysqli_num_rows($result)==0){
echo "<div class='empty'>No bookings yet 😌</div>";
}

while($row = mysqli_fetch_assoc($result)){

$pkg = strtolower($row['package']);
$img = "images/".$pkg.".jpg";

echo "
<div class='card'>
<img src='$img'>
<div class='location'>{$row['package']}</div>
<div class='date'>Booked on: {$row['booking_date']}</div>
</div>
";
}
?>

</div>

<a href='dashboard.php'>⬅ Back to Dashboard</a>

</body>
</html>