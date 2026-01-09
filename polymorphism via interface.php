<?php
interface Shape{
	public function draw();
}
class Circle implements Shape{
	public function draw(){
		echo "Drawing circle ! <br>";
	}
}
class Square implements Shape{
	public function draw(){
		echo "Drawing square !";
	}
}
$shapes= [new Circle(),new Square()];
foreach ($shapes as $shape){
	$shape->draw();
}
?>