<?php
include "db.php";

$id = $_POST['id'];
$amount = $_POST['amount'];

mysqli_query($conn,"
UPDATE booking
SET paid_amount = paid_amount + $amount
WHERE id = $id
");

header("Location: ../payment.php");
?>