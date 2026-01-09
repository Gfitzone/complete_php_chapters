<html>
<title>display cookies</title>
<body>
	<?php
	//check if the cookies are set
	if (isset($_COOKIE['username'])&& isset($_COOKIE['email'])){
		$username=htmlspecialchars($_COOKIE['username']);
		$email=htmlspecialchars($_COOKIE['email']);

		echo "username:".$username."<br>";
		echo "email:".$email."<br>";
	}
	else{
		echo "no cookies found";
	}
?>
</body>
</html>