<?php
session_start();
include 'db.php';

if(isset($_POST['add']))
{
$title=$_POST['title'];
$content=$_POST['content'];

$sql="INSERT INTO posts(title,content)
VALUES('$title','$content')";

mysqli_query($conn,$sql);

header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Post</title>
</head>
<body>

<h2>Add Post</h2>

<form method="POST">

<input type="text"
name="title"
placeholder="Title"
required>

<br><br>

<textarea
name="content"
placeholder="Content"
required></textarea>

<br><br>

<button type="submit"
name="add">Add Post</button>

</form>

</body>
</html>