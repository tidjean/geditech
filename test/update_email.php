<?php
$return=array();
$return['error']=false;
$return['msg']="";

$db_host = 'sqlprive-rm319-001.privatesql';
$db_name = 'emailing';
$db_user = 'emailing';
$db_pass = 'taverthg7765';
try{
	$db = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (Exception $e){
	$return['error']=true;
	$return['msg']= utf8_decode("Echec connexion sql prive : ".$e->getMessage());
	echo json_encode($return);
}
extract($_POST);
$sql="UPDATE `users` SET `email`='$new_email_value' WHERE `email`='$email_to_update'";
$sql="";
try{
	$db->query($sql);
	$db=null;
	$return['msg']="Mise a jour de $email_to_update effectuee nouvelle valeur : $new_email_value";
	echo json_encode($return);
}
catch (Exception $e){
	$db = null;
	$return['error']=true;
	$return['msg']= utf8_decode("Erreur sql : ".$e->getMessage());
	echo json_encode($return);
}

?>