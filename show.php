<?php include 'config.php' ?>
<h2> student list </h2>
<a href="insert.php">+ADD New </a>
<table border="1" cellpadding="5">
	<tr>
		<th>ID</th>
		<th>name</th>
		<th>email</th>
		<th>address</th>
		<th>action</th>
	</tr>
	<?php
	$result=$link->query("select * from stud");
	while ($row=$result->fetch_assoc()) {
		echo "<tr>
<td>{$row['id']} </td>
<td>{$row['name']} </td>
<td>{$row['email']}</td>
<td>{$row['address']}</td>
<td>
<a href='update.php?id={$row['id']}'>update</a> |
<a href='delete.php?id={$row['id']}'>Truncate</a>
</td>
</tr>";
}
?>
</table>