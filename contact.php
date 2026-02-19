<!DOCTYPE html>
<html>
<head>
<title>Contact Us</title>
<link rel="stylesheet" href="css/style.css">

<style>
.contact-box{
background:white;
width:450px;
margin:60px auto;
padding:25px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

.contact-box h2{
text-align:center;
margin-bottom:10px;
}

.contact-info{
text-align:center;
margin-bottom:15px;
color:#333;
}

textarea{
width:100%;
height:120px;
padding:8px;
}

button{
width:100%;
padding:10px;
background:#007bff;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#0056b3;
}
</style>
</head>

<body>

<div class="contact-box">

<h2>Contact Us</h2>

<div class="contact-info">
📧 Email: support@tmscompany.com <br>
📞 Phone: +91 98765 43210
</div>

<p style="text-align:center;">
Tell us about your issue and our team will respond quickly.
We are here to help you 24/7.
</p>

<form onsubmit="sendMsg()">

<label>Your Name</label>
<input type="text" required>

<label>Your Email</label>
<input type="email" required>

<label>Describe your issue</label>
<textarea required></textarea>

<button>Send Message</button>

</form>

</div>

<script>
function sendMsg(){
alert("Message sent! Our support team will contact you.");
}
</script>

</body>
</html>