<?php include 'config.php';?>
<h2> ADD Student </h2>
<form method="POST">
	Name:<input type="text" name="name" required><br>
	Email:<input type="email" name="email"><br>
	address:<input type="text" name="address"><br>
	<input type="submit" name="save" value="save"></form>
	<?php
	if(isset($_POST['save'])){
		$name=$_POST['name'];
		$email=$_POST['email'];
        $address=$_POST['address'];
		$sql="insert into stud (name,email,address)
		values ('$name','$email' ,'$address')";

		if($link->query($sql)){
			echo "stds added";
		}
		else{
			echo "error".$link->error;
		}
	}
?>
<a href="show.php">back to list</a>