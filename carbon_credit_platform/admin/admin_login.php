<?php
session_start();
include("../config/db.php");

if(isset($_POST['login']))
{
$username=$_POST['username'];
$password=$_POST['password'];

$sql="SELECT * FROM admin WHERE username='$username' AND password='$password'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==1)
{
$_SESSION['admin']="loggedin";

header("Location: admin_dashboard.php");
exit();
}
else
{
echo "Invalid login";
}
}
?>

<html>

<head>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>Admin Login</h2>

<form method="POST">

Username<br>
<input type="text" name="username"><br><br>

Password<br>
<input type="password" name="password"><br><br>

<button name="login">Login</button>

</form>

</body>

</html>