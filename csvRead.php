<?php
$handle=fopen("info.csv","r");
if ($handle !== FALSE){
	while (($data=fgetcsv($handle,1000,",")) !== FALSE){
		echo "ID:$data[0], Name:$data[1], Class:$data[2] <br>";
	}
		fclose($handle);
	
}
else{
	echo "unable to open the file";
}
?>