<?php session_start();
if(!isset($_SESSION['admin'])) die("Denied"); ?>

<h2>Admin</h2>
<a href="add_package.php">Add Package</a>
