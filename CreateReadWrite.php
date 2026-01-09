<?php
// $filename="sample.txt";
// //write to a file
// file_put_contents($filename, "hello world");

// //read
// if (file_exists ($filename)){
// 	$data=file_get_contents($filename);
// 	echo "content:".$data;
// }

$filename="sample.txt";
//write to a file
file_put_contents($filename, "hello world");

//read
if (file_exists ($filename)){
echo "file_get_contents($filename)";
}
?>