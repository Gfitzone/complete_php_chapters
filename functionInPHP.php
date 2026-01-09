<?php
class student{
	var $id;
	var $name;
	var $faculty;
	var $program;
	var $semester;
	function getData($key){
		return $this->$key;
	}

	function setData($key,$value){
		$this->$key=$value;
		return $this;
	}
	function print(){
		echo "<hr>";
		echo "student id:".$this->getData("id");
		echo "<br> student name:".$this->getData("name");
		echo "<br> faculty:".$this->getData("faculty");
		echo "<br> program:".$this->getData("program");
		echo"<br> faculty:".$this->getData("faculty");
		echo"<br>semester:".$this->getData("semester");
	}
}

$std1=new student();//object creation
$std2=new student();
 //student 1 info
$std1->setData("id",1);
$std1->setData("name","Greesma");
$std1->setData("faculty","management");
$std1->setData("program","BIM");
$std1->setData("semester",4);
$std1->print();

//student 2 info
$std2->setData("id",2);
$std2->setData("name","Asmita");
$std2->setData("faculty","science");
$std2->setData("program","BSCCSIT");
$std2->setData("semester",4);
$std2->print();
?>