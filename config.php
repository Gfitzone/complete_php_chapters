<?php 
$host="localhost";
$dbuser="root";
$pwd="";
$dbname="home";
$link=mysqli_connect($host,$dbuser,$pwd,$dbname);
//check connection
if(!$link){
	die("error".mysqli_connect_error());
}
else{
	echo "db connection successfully";
}
?>