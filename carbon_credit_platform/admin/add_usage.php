<?php
include("../config/db.php");

if(isset($_POST['submit'])){

$user=$_POST['user'];
$month=$_POST['month'];
$units=$_POST['units'];

$emission=$units*0.82;

$limit=150;

$credits=$limit-$emission;

$conn->query("INSERT INTO electricity_usage(user_id,month,units,emission)
VALUES($user,'$month',$units,$emission)");

$conn->query("UPDATE carbon_credits
SET credits=credits+$credits
WHERE user_id=$user");

echo "Data Added";
}
?>

<h3>Add Electricity Usage</h3>

<form method="POST">

User ID <input name="user"><br><br>
Month <input name="month"><br><br>
Units <input name="units"><br><br>

<button name="submit">Submit</button>

</form>