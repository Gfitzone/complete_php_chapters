<?php
// class Person{
// public $name;
// 	public function greet(){
// 	echo "Hello, my name is $this->name <br>";
// 	}
// }
// class Teacher extends Person{
// 	public $subject;
// 	public function displaySubject(){
// 		echo "I teach $this->subject <br>";
// 	}
// }
// $teacher=new Teacher();
// $teacher->name="Ram";
// $teacher->subject="math";
// $teacher->greet();
// $teacher->displaySubject();

class Person{
	public $name;
	public function greet(){
		echo "Hello my name is $this->name <br>";
	}
}
class Teacher extends Person{
	public $subject;
	public function displaySubject(){
		echo "I teach $this->subject <br>";
	}
}
$teacher=new Teacher();
$teacher->name="Greesma";
$teacher->subject="Web Technology II";
$teacher->greet();
$teacher->displaySubject();
?>