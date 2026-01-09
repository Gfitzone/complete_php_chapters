<?php
class Animal{
	public function makeSound(){
		echo "some generic sound <br>";
	}
}
class Dog extends Animal{
	public function makeSound(){
		echo "Bark ! <br>";
	}
}
class Cat extends Animal{
	public function makeSound(){
		echo "meow ! <br>";
	}
}
//using polymorphism
$animals=[new Animal(), new Dog(),new Cat()];
foreach ($animals as $animal){
	$animal->makeSound(); //each objects responds differently
} 
?>