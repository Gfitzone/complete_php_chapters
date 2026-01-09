<html>
<body>
	<form action="setcookies.php" method="POST">
		<label for="username">username:</label>
		<input type="text" id="username" name="username"><br><br>

		<label for="email">email:</label>
		<input type="email" id="email" name="email"><br><br>
		<input type="submit" value="set cookies">
	</form>
	<form action="deletecookies.php" method="POST">
		<input type="submit" value="delete cookies">
	</form>
</body>
</html>