<?php

if(isset($_POST['update']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$gender=$_POST['gender'];
$city=$_POST['city'];

mysqli_query($conn,

"UPDATE users SET

name='$name',

email='$email',

phone='$phone',

gender='$gender',

city='$city'

WHERE id=$id"

);

header("Location: manage_users.php");

}

?>

<form method="POST">

<input type="text" name="name"
value="<?php echo $user['name']; ?>">

<input type="email" name="email"
value="<?php echo $user['email']; ?>">

<input type="text" name="phone"
value="<?php echo $user['phone']; ?>">

<input type="text" name="gender"
value="<?php echo $user['gender']; ?>">

<input type="text" name="city"
value="<?php echo $user['city']; ?>">

<input type="submit"
name="update"
value="Update">

</form>