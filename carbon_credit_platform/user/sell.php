<?php
session_start();
include("../config/db.php");

$user=$_SESSION['user'];

if(isset($_POST['sell'])){

$credits=$_POST['credits'];
$price=$_POST['price'];

$conn->query("INSERT INTO marketplace(seller_id,credits,price)
VALUES($user,$credits,$price)");

echo "Credits listed";
}
?>

<h3>Sell Carbon Credits</h3>

<form method="POST">

Credits <input name="credits"><br><br>
Price per credit <input name="price"><br><br>

<button name="sell">Sell</button>

</form>