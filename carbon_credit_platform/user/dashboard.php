<?php
session_start();
include("../config/db.php");

$user=$_SESSION['user'];

$res=$conn->query("SELECT credits FROM carbon_credits WHERE user_id=$user");
$row=$res->fetch_assoc();
?>

<h2>User Dashboard</h2>

<p>Your Carbon Credits: <?php echo $row['credits']; ?></p>

<a href="marketplace.php">Marketplace</a><br><br>
<a href="sell.php">Sell Credits</a>