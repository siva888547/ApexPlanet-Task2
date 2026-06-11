<?php
session_start();
include 'db.php';

if(isset($_POST['login']))
{
$username=$_POST['username'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE username='$username'";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
$user=mysqli_fetch_assoc($result);

if(password_verify($password,$user['password']))
{
$_SESSION['user']=$username;
header("Location:index.php");
}
else
{
echo "Wrong Password";
}
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<br><br>

<input type="password" name="password" placeholder="Password" required>

<br><br>

<button type="submit" name="login">
Login
</button>

</form>

<a href="register.php">Register</a>

</body>
</html>