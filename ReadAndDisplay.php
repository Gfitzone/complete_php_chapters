<?php
$file=fopen("output.csv","r");
echo "<table border='1'>";
while (($row=fgetcsv($file)) !== FALSE){
	echo "<tr>";
	foreach($row as $cell){
		echo "<td> $cell </td>";
	}
	echo "</tr>";
}
echo "</table>";
fclose ($file);
?>