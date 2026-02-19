<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
header("Location: ../login.php");
exit();
}

$package = $_POST['package'];
$user = $_SESSION['user'];

$sql = "INSERT INTO booking(user_name,package,booking_date)
VALUES('$user','$package',NOW())";

mysqli_query($conn,$sql);

echo "<script>
alert('Booking successful!');
window.location='../history.php';
</script>";
?>