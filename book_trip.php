<?php
session_start();
include "db.php";

$user_id = $_SESSION['uid'];
$package = $_POST['package'];
$date = $_POST['date'];

$sql = "INSERT INTO booking (user_id, package, travel_date, status)
VALUES ('$user_id','$package','$date','Pending')";

mysqli_query($conn,$sql);

$_SESSION['booking_id'] = mysqli_insert_id($conn);

header("Location: ../payment.php");
exit;
?>