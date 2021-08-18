<?php
error_reporting(0);
$in_dev=false;
$uuid_campaign=$_GET['uuid_campaign'];
$uuid_user=$_GET['uuid_user'];
$redirect=urldecode($_GET['redirect']);
echo $redirect."<br>";
$db_host = 'sqlprive-rm319-001.privatesql';
$db_name = 'emailing';
$db_user = 'emailing';
$db_pass = 'taverthg7765';
try{
	$db = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(Exception $e){
	if($in_dev){
		die("Échec connexion sql prive :<br>".$e->getMessage());
	}
	else{
		header("Location: $redirect");
		exit;
	}
}
/*
$sql="SELECT `id`, `uuid`, `body` FROM `campaigns` WHERE `uuid`='".$uuid_campaign."'";
$sql="";
echo $sql."<br>";
try{
	$res=$db->query($sql);
}
catch(Exception $e){
	$db = null;
	if ($in_dev){
		$db = null;
		die("Erreur sql :<br>$sql<br>".$e->getMessage());
	}
	else{
		header("Location: $redirect");
		exit;
	}
}
*/
$date=date("Y-m-d H:i:s");
$file_name='./click/'.$uuid_campaign.".txt";
$res=file_put_contents($file_name,$uuid_user.";".$date.PHP_EOL,FILE_APPEND);
header("location: $redirect");
exit;
?>