<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body{
margin:0;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
font-family:Arial;
overflow:hidden;
background:#020617;
color:white;
}

/* night gradient */
body::before{
content:"";
position:fixed;
width:100%;
height:100%;
background:linear-gradient(-45deg,#020617,#0f172a,#1e293b,#312e81);
background-size:400% 400%;
animation:gradient 18s ease infinite;
z-index:-2;
}

@keyframes gradient{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

/* stars */
.star{
position:absolute;
width:4px;
height:4px;
background:white;
border-radius:50%;
opacity:0.6;
animation:twinkle 3s infinite alternate;
}

@keyframes twinkle{
from{opacity:0.2;}
to{opacity:1;}
}

/* glass card */
.card{
background:rgba(255,255,255,0.12);
backdrop-filter:blur(14px);
padding:40px;
border-radius:18px;
width:350px;
text-align:center;
box-shadow:0 10px 40px rgba(0,0,0,0.5);
animation:float 4s ease-in-out infinite;
}

@keyframes float{
0%{transform:translateY(0);}
50%{transform:translateY(-10px);}
100%{transform:translateY(0);}
}

input{
width:100%;
padding:10px;
margin:8px 0;
border:none;
border-radius:8px;
}

button{
width:100%;
padding:10px;
background:#38bdf8;
border:none;
border-radius:8px;
font-size:16px;
cursor:pointer;
}

button:hover{background:#0ea5e9;}
a{color:#93c5fd;}
</style>
</head>

<body>

<div class="card">
<h2>User Login</h2>

<form action="backend/login_user.php" method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button>Login</button>
</form>

<p>New user? <a href="register.php">Register</a></p>
</div>

<script>
for(let i=0;i<60;i++){
let s=document.createElement("div");
s.className="star";
s.style.left=Math.random()*100+"vw";
s.style.top=Math.random()*100+"vh";
document.body.appendChild(s);
}
</script>

</body>
</html>