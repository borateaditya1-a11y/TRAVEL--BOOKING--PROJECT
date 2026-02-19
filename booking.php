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
<title>Book Trip</title>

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

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:25px;
}

.card{
background:rgba(255,255,255,0.08);
border-radius:18px;
overflow:hidden;
backdrop-filter:blur(10px);
box-shadow:0 10px 40px rgba(0,0,0,0.5);
transition:0.4s;
}

.card:hover{ transform:scale(1.05); }

.card img{
width:100%;
height:180px;
object-fit:cover;
}

.content{ padding:20px; }

h2{ margin:0 0 10px; }

p{ opacity:0.8; margin-bottom:10px; }

label{
font-size:12px;
opacity:0.8;
}

input{
width:100%;
padding:8px;
margin-bottom:8px;
border-radius:8px;
border:none;
}

button{
width:100%;
padding:12px;
background:#22c55e;
border:none;
border-radius:10px;
color:white;
font-size:16px;
cursor:pointer;
transition:0.3s;
}

button:hover{ background:#16a34a; }
</style>
</head>

<body>

<h1>Explore Incredible India</h1>

<div class="grid">

<?php
$places = ["Goa","Kashmir","Manali","Kerala","Rajasthan","Shimla","Andaman","Ladakh"];

foreach($places as $p){
$img = strtolower($p);

echo "
<div class='card'>
<img src='images/$img.jpg'>
<div class='content'>
<h2>$p</h2>
<p>Select journey date & time</p>

<form action='backend/book.php' method='POST'>
<input type='hidden' name='package' value='$p'>

<label>Date:</label>
<input type='date' name='date' required>

<label>Time:</label>
<input type='time' name='time' required>

<button>Book Now</button>
</form>

</div>
</div>
";
}
?>

</div>

</body>
</html>