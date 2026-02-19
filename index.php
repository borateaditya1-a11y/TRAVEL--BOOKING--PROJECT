<!DOCTYPE html>
<html>
<head>
<title>Travel Management System</title>

<style>
body{
margin:0;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
font-family:Arial;
overflow:hidden;
background:#0f172a;
transition:background 0.5s;
color:white;
}

/* animated gradient sky */
body::before{
content:"";
position:fixed;
width:100%;
height:100%;
background:linear-gradient(-45deg,#0ea5e9,#6366f1,#14b8a6,#9333ea);
background-size:400% 400%;
animation:gradient 15s ease infinite;
z-index:-3;
}

@keyframes gradient{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

/* wave background */
.wave{
position:absolute;
bottom:0;
width:200%;
height:200px;
background:rgba(255,255,255,0.1);
border-radius:50%;
animation:waveMove 12s linear infinite;
z-index:-2;
}

.wave:nth-child(2){
animation-duration:18s;
opacity:0.6;
}

@keyframes waveMove{
from{transform:translateX(0);}
to{transform:translateX(-50%);}
}

/* floating particles */
.particle{
position:absolute;
width:6px;
height:6px;
background:white;
border-radius:50%;
opacity:0.5;
animation:floatUp linear infinite;
}

@keyframes floatUp{
from{transform:translateY(100vh);}
to{transform:translateY(-10vh);}
}

/* glass card */
.card{
background:rgba(255,255,255,0.12);
backdrop-filter:blur(14px);
padding:40px;
border-radius:18px;
width:420px;
text-align:center;
box-shadow:0 10px 40px rgba(0,0,0,0.4);
animation:floatCard 4s ease-in-out infinite;
}

@keyframes floatCard{
0%{transform:translateY(0);}
50%{transform:translateY(-12px);}
100%{transform:translateY(0);}
}

h1{
margin-bottom:25px;
font-size:28px;
}

a{
display:block;
margin:10px 0;
padding:12px;
background:rgba(255,255,255,0.2);
color:white;
text-decoration:none;
border-radius:8px;
font-size:18px;
transition:0.3s;
}

a:hover{
background:rgba(255,255,255,0.4);
transform:scale(1.07);
}

/* theme button */
.theme-btn{
position:fixed;
top:15px;
right:15px;
background:white;
color:black;
padding:8px 12px;
border-radius:8px;
cursor:pointer;
font-size:14px;
}
.light{
background:#f3f4f6 !important;
color:black;
}
</style>
</head>

<body>

<div class="wave"></div>
<div class="wave"></div>

<div class="card">
<h1>Dream Tours</h1>
<a href="register.php">Register</a>
<a href="login.php">Login</a>
<a href="admin.php">Admin</a>
</div>

<div class="theme-btn" onclick="toggleTheme()">Theme</div>

<script>
/* particles */
for(let i=0;i<40;i++){
let p=document.createElement("div");
p.className="particle";
p.style.left=Math.random()*100+"vw";
p.style.animationDuration=(5+Math.random()*10)+"s";
p.style.opacity=Math.random();
document.body.appendChild(p);
}

/* theme switch */
function toggleTheme(){
document.body.classList.toggle("light");
}
</script>

</body>
</html>