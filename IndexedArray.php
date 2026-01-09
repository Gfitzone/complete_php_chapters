<?php
$season=array("summer","winter","spring","autumn");
echo "season are:$season[0],$season[1],$season[2] and $season[3]";
echo "<br>";


//printing in unordered list
$sports=["cricket","football","volleyball","hockey"];
echo "<ul>";
foreach($sports as $sport){
	echo "<li> $sport </li>";
}
echo "</ul>";
?>