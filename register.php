<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>
body{
margin:0;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
font-family:Arial;
overflow:hidden;
color:white;
}

/* sunrise gradient */
body::before{
content:"";
position:fixed;
width:100%;
height:100%;
background:linear-gradient(-45deg,#f59e0b,#fb7185,#38bdf8,#4ade80);
background-size:400% 400%;
animation:gradient 18s ease infinite;
z-index:-2;
}

@keyframes gradient{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

/* floating bubbles */
.bubble{
position:absolute;
width:10px;
height:10px;
background:rgba(255,255,255,0.5);
border-radius:50%;
animation:rise linear infinite;
}

@keyframes rise{
from{transform:translateY(100vh);}
to{transform:translateY(-10vh);}
}

/* glass card */
.card{
background:rgba(255,255,255,0.15);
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
background:#22c55e;
border:none;
border-radius:8px;
font-size:16px;
cursor:pointer;
}

button:hover{background:#16a34a;}
a{color:white;}
</style>
</head>

<body>

<div class="card">
<h2>Create Account</h2>

<form action="backend/register_user.php" method="POST">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button>Register</button>
</form>

<p>Already have account? <a href="login.php">Login</a></p>
</div>

<script>
for(let i=0;i<40;i++){
let b=document.createElement("div");
b.className="bubble";
b.style.left=Math.random()*100+"vw";
b.style.animationDuration=(6+Math.random()*10)+"s";
document.body.appendChild(b);
}
</script>

</body>
</html>