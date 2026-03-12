<?php

session_start();
include("../config/db.php");

if(isset($_POST['login']))
{

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email='$email'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==1)
{

$row=mysqli_fetch_assoc($result);

if($password==$row['password'])
{

$_SESSION['user']=$row['user_id'];

header("Location: ../user/dashboard.php");

}
else
{
echo "Incorrect password";
}

}
else
{
echo "User not found";
}

}

?>

<html>

<head>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<h2>User Login</h2>

<form method="POST">

Email<br>
<input type="email" name="email" required><br><br>

Password<br>
<input type="password" name="password" required><br><br>

<button name="login">Login</button>

</form>

</body>

</html>