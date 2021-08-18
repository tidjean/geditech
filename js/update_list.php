<?php
include ('../../inc/connexion.inc.php');
$return=array();
$return['error']=false;
$return['msg']="";
extract($_POST);
$query="UPDATE sc_relance SET $field = :value WHERE ident = :ident";
$sql= $bdd->prepare($query);
$array=array('ident' => $ident, 'value' => $value);
try{
	$sql->execute($array);
	$bdd=null;
	$return['msg']="Mise à jour de $field effectuée";
	echo json_encode($return);
}
catch (Exception $e){
	$bdd = null;
	$return['error']=true;
	$return['msg']= "Erreur sql : ".$e->getMessage();
	echo json_encode($return);
}
?>