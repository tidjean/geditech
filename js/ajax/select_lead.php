<?php
include ('../../inc/connexion.inc.php');
$return=array();
$return['error']=false;
$return['msg']="";
extract($_POST);
$sql="INSERT IGNORE INTO `sc_relance` (`ident`,`select_from`,`statut`,`email_envoye`) VALUE ('$ident','$page','1','0')";
//$sql="$ident";
try{
	$bdd->query($sql);
	$bdd=null;
	$return['msg']="Lead $ident ajoute";
	echo json_encode($return);
}
catch (Exception $e){
	$bdd = null;
	$return['error']=true;
	$return['msg']= "Erreur sql : ".$e->getMessage();
	echo json_encode($return);
}
?>