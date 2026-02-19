<?php session_start(); ?>
<form method="POST">
<input name="u">
<input type="password" name="p">
<button>Login</button>
</form>

<?php
if($_POST && $_POST['u']=="admin" && $_POST['p']=="1234"){
$_SESSION['admin']=1;
header("Location: admin_dashboard.php");
}
?>
