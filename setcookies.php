<?php
if($_SERVER['REQUEST_METHOD']=="POST"){
	$username=htmlspecialchars($_POST['username']);
	$email=htmlspecialchars($_POST['email']);

	setcookie("username",$username,time()+(86400*30),"/");

	setcookie("email",$email,time()+(86400*30),"/");

	header("location: displaycookies.php");
	exit();
}
?>