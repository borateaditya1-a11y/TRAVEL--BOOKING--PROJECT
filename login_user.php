<?php
session_start();
include "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$email);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 1){

$user = $result->fetch_assoc();

/* verify hashed password */
if(password_verify($password,$user['password'])){

$_SESSION['user'] = $user['name'];

header("Location: ../dashboard.php");
exit();

}else{

echo "<script>
alert('Wrong password!');
window.location='../login.php';
</script>";

}

}else{

echo "<script>
alert('User not found!');
window.location='../login.php';
</script>";

}
?>