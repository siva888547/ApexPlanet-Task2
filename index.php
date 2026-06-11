<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Blog</title>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<a href="create.php">Add Post</a>
|
<a href="logout.php">Logout</a>

<hr>

<?php

$sql="SELECT * FROM posts ORDER BY id DESC";
$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{
?>

<h3><?php echo $row['title']; ?></h3>

<p><?php echo $row['content']; ?></p>

<p><?php echo $row['created_at']; ?></p>

<a href="edit.php?id=<?php echo $row['id']; ?>">
Edit
</a>

|

<a href="delete.php?id=<?php echo $row['id']; ?>">
Delete
</a>

<hr>

<?php
}
?>

</body>
</html>