<?php
$handle=fopen("school.txt","w");//overwrites if exists
fwrite($handle, "This is the first line written by Greesma Thapa");
fclose($handle);

//in append mode content is not erased , it is added on the end of the line
$handle=fopen("school.txt","a");
fwrite($handle,"I am at the state of serenity at this point of time and today is 6th of october,2025 in the morning 8:53 AM");
fclose($handle);

$handle=fopen("school.txt","w");
fwrite($handle,"Hello world");
fclose($handle);

if (file_exists("school.txt")){
	echo "file exists";
}
else{
	echo "file not found";
}
?>