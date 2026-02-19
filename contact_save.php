<?php
include "db.php";
mysqli_query($conn,"INSERT INTO contacts(name,email,message)
VALUES('$_POST[name]','$_POST[email]','$_POST[message]')");
header("Location: ../dashboard.php");
?>
