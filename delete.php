<?php
include 'config.php';
if (isset($_GET['id'])){
$id=$_GET['id'];
//use prepared injection to prevent SQL injection
$stmt=$link->prepare("DELETE FROM stud where id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
}
header("location: read.php");
exit();
?>