<?php
abstract class Greetings{
	abstract public function greet();
	}

class EnglishGreetings extends Greetings{
	public function greet(){
		echo "Hello ! <br>";
	}
}
	class NepaliGreetings extends Greetings{
		public function greet(){
			echo "Namaste !";
		}
	}
$eng=new EnglishGreetings();
$eng->greet();
$nep=new NepaliGreetings();
$nep->greet();
?>