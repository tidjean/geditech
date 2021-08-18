<?php
$full_path =dirname(__FILE__)."/*.csv_old*";
$files=glob($full_path);
foreach($files as $file){
	unlink($file);
	//echo $file."<br>";
}
?>
