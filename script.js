function validate(){
let email=document.getElementById("email").value;
let pass=document.getElementById("pass").value;

if(pass.length<5){
alert("Password too short");
return false;
}
if(!email.includes("@")){
alert("Invalid email");
return false;
}
return true;
}
