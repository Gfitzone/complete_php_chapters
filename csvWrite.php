<?php
$handle=fopen("output.csv","w"); //if this file doesnot exists, it will automatically create output.csv file
fputcsv($handle, ["id","name","class"]);
fputcsv($handle, [1,"Greesma","Bachelor-4th-semester"]);
fputcsv($handle, [2,"Aapsara","Bachelor-4th-semester"]);
fclose($handle);
echo "Data exported to output.csv";
?>