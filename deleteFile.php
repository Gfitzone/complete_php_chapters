<?php 
if (unlink("here should be the name of the file")){
	echo "file deleted";
}
else{
	echo "file not found";
}

?>