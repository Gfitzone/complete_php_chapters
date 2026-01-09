<?php
session_start();
$_SESSION['username']="Greesma Thapa";
$_SESSION['email']="garimathaapaa37@gmail.com";
if (isset($_SESSION['username'])){
	echo "session set successfully";
}
else{
	echo "welcome guest";
}
?>