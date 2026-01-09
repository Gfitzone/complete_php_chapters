<?php
//handle login logic
//starts session after successful login 
session_start();

$_SESSION['user_id']=$user_id; //set session variables
header("location: timeout.php");//redirect to a secure page
exit();
?>
<form method='POST'>
Name:<input type="text" name="username" required><br>
Password:<input type="password" name="password"><br>
<input type="submit" name="save" value="save">
</form>
