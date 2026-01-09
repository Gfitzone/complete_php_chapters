<?php
session_start();
//timeout duration
$timeout_duration=30;
//checking if the session is expired
if (isset($_SESSION['LAST_ACTIVITY'])){
	$elapsed_time=time()-$_SESSION['LAST_ACTIVITY'];
	if($elapsed_time>$timeout_duration){
		session_unset();
		session_destroy();
		header("location: sessionlogin.php");
		exit();
	}
}
//update last activity time
$_SESSION['LAST_ACTIVITY']=time();
?>