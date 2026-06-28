<?php
include 'db.php';

$result=mysqli_query($conn,"SELECT * FROM users");
?>

<!DOCTYPE html>
<html>

<head>
<title>Manage Users</title>

<style>

table{

width:100%;
border-collapse:collapse;

}

th,td{

border:1px solid black;
padding:10px;

}

</style>

</head>

<body>

<h2>User List</h2>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Gender</th>
<th>City</th>
<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['gender']; ?></td>

<td><?php echo $row['city']; ?></td>

<td>

<a href="edit_user.php?id=<?php echo $row['id'];?>">Edit</a>

|

<a href="delete_user.php?id=<?php echo $row['id'];?>">Delete</a>

</td>

</tr>

<?php
}
?>

</table>

</body>

</html>