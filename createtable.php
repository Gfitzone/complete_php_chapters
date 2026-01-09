<?php require "config.php";
$sql="CREATE TABLE stud(
    id INT AUTO_INCREMENT PRIMARY key,
    name varchar(300) not null,
    email varchar(200),
    address varchar(50))";
	
	if($link->query($sql)===TRUE){
		echo "table created";
	}
	else{
		echo "error".$link->error;
	}
	$link->close();
?>