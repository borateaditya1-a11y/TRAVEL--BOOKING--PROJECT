<?php
include "../backend/db.php";
mysqli_query($conn,"INSERT INTO packages(name,price,description)
VALUES('$_POST[name]','$_POST[price]','$_POST[description]')");
header("Location: admin_dashboard.php");
?>
