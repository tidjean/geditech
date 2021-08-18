<?php
include ('../../inc/connexion.inc.php');
$return=array();
$return['error']=false;
$return['msg']="";
extract($_POST);
$array_field_ident=explode('_',$field_ident);
$field=$array_field_ident[0];
$ident=$array_field_ident[1];
$query="UPDATE sc_relance SET  $field = :datetime WHERE ident = :ident";
$sql= $bdd->prepare($query);
$array=array('ident' => $ident, 'datetime' => $datetime);
try{
	$sql->execute($array);
	$bdd=null;
	$return['msg']="$field => $datetime ident => $ident";
	echo json_encode($return);
}
catch (Exception $e){
	$bdd = null;
	$return['error']=true;
	$return['msg']= "Erreur sql : ".$e->getMessage();
	echo json_encode($return);
}
?>