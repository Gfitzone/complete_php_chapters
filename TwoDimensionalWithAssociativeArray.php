<?php
$colleges=array(
"shreeyantra"=>array("college"=>"Damak Technical","program"=>"BIM,BSCCSIT","address"=>"Damak-9"),
"DMC"=>array("college"=>"Damak multiple","program"=>"BBA,BCA","address"=>"Damak-8")
);
echo $colleges["DMC"]["college"];
echo "<br>";
echo $colleges["shreeyantra"]["program"];
echo "<br>";

echo $colleges["shreeyantra"]["college"]." is situated in ".$colleges["shreeyantra"]["address"]." and offers programs like: ".$colleges["shreeyantra"]["program"]."<br><br>";


//another program
$grades=array(
"ram"=>array("c-program"=>"A","web-technology"=>"A-","java"=>"A"),
"sita"=>array("c-program"=>"B+","web-technology"=>"A","java"=>"A-")
);
//Accessing individual grades
echo $grades["sita"]["web-technology"]."<br>";

//Accessing overall grades...simple way
foreach ($grades as $grade) {
	echo $grade["c-program"].",".$grade["web-technology"].",".$grade["java"]."<br>";
}
echo "<br>";

//standard way
foreach ($grades as $student => $subjects) {
    echo "Grades for $student:"."<br>";
    foreach ($subjects as $subject => $grade) {
        echo "$subject: $grade"."<br>";
    }
    echo "<br><br>";
}
?>