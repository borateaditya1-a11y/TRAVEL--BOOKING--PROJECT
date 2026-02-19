<?php
include "backend/db.php";

$inv = $_GET['inv'];

$data = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM payment WHERE invoice_no='$inv'")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Receipt</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<h2>Payment Receipt</h2>

<p><b>Invoice:</b> <?php echo $data['invoice_no']; ?></p>
<p><b>Amount:</b> ₹<?php echo $data['amount']; ?></p>
<p><b>Tax:</b> ₹<?php echo $data['tax']; ?></p>
<p><b>Total:</b> ₹<?php echo $data['total_amount']; ?></p>
<p><b>Method:</b> <?php echo $data['payment_method']; ?></p>
<p><b>Status:</b> <?php echo $data['status']; ?></p>

<button onclick="window.print()">Download Receipt</button>
</div>

</body>
</html>