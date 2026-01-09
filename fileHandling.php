<?php
//easy way to read file 
echo readfile("Greesma.txt");
echo "<br> <br>";

$file=fopen("Greesma.txt", "r");
echo fread($file, filesize("Greesma.txt"));
fclose($file);
echo "<br> <br>";

//fgets() read single line
$filetxt=fopen("Greesma.txt","r");
echo fgets($filetxt);
fclose($filetxt);
echo "<br> <br>";

//read file character by character
$handle=fopen("Greesma.txt","r");
if ($handle){
	while (!feof($handle)){
		$char=fgetc($handle);
		echo $char."<br>";
	}
	fclose($handle);
}
else{
	echo "unable to open the file";
}
?>