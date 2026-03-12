<?php
include("../config/db.php");
$res=$conn->query("SELECT * FROM marketplace WHERE status='available'");

echo "<h2>Marketplace</h2>";

while($row=$res->fetch_assoc()){

echo "Credits: ".$row['credits']."<br>";
echo "Price: ".$row['price']."<br>";

echo "<a href='buy.php?id=".$row['id']."'>Buy</a>";

echo "<hr>";
}
?>