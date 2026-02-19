<?php
include "db.php";

$bookings = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM booking"))[0];
$payments = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM payment"))[0];
$users = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users"))[0];

echo json_encode([
"bookings"=>$bookings,
"payments"=>$payments,
"users"=>$users
]);
?>