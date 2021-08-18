<?php
header( 'Content-type: text/html; charset=utf-8' );
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
	header('WWW-Authenticate: Basic realm="Restricted area"');
	header('HTTP/1.0 401 Unauthorized');
	print 'Unauthorized area';
	exit(0);
}
ob_start();

$debug_mode=true;
$today=date('Y-m-d');
if ($debug_mode==false){
	$error_log_file=$today."_bug_rapport.txt";
	ini_set("log_errors", 1);
	ini_set("error_log",$error_log_file);
}
//read config.ini

//read db.ini
/*
$db_host = 'sqlprive-rm319-001.privatesql';
$db_name = 'geditech';
$db_user = 'geditech';
$db_pass = 'pherthft34';
*/
$now_less_one_hour= date('Y-m-d H:i:s', time() - 3600);
$today=date('Y-m-d');
$tomonth=date('Y-m');
/*
try{
// Connexion � la base de donn�es
$db = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
// Configuration du pilote : nous voulons des exceptions
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
}
catch(Exception $e){
gestion_error("�chec connexion sql prive :<br>".$e->getMessage(),$debug_mode);
}
*/
include_once('../inc/db_sqlprive.inc');
$db = $db_rc;

$sql = "SELECT `sc_courtiers`.`id`, `sc_courtiers`.`uuid`, `sc_courtiers`.`code_courtier`,`sc_courtiers`.`interval_doubloons`, `sc_courtiers`.`order`, `sc_filtres`.`id` AS 'id_filtre', `sc_filtres`.`clause`, `sc_filtres`.`type`
FROM `sc_courtiers`
INNER JOIN `sc_filtres` ON `sc_filtres`.`id_courtier`= `sc_courtiers`.`id`
WHERE `sc_courtiers`.`deactivated`='no' AND `sc_courtiers`.`deleted`='no' AND `sc_filtres`.`status`='enabled' AND `sc_filtres`.`deleted`='no'
ORDER BY `sc_filtres`.`type` ASC,  `sc_courtiers`.`order` ASC, `sc_filtres`.`order` ASC";

try{
	$res= $db->query($sql);
}
catch(Exception $e){
	$db = null;
	gestion_error("Erreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}

$max_interval_doubloons=0;
$courtier=array();
$filtre=array();
$ifs="";
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	if (substr($r['code_courtier'],0,4)=='hsc_') $r['code_courtier']=substr($r['code_courtier'],4);
	$id_courtier_geditech[$r['id']]=$r['code_courtier'];
	if (substr($r['clause'],0,4 )=='AND ') $r['clause']=substr($r['clause'],4);
	$courtier[$r['id']]=$r;
	$filtre[$r['id_filtre']]=$r;
	//echo $r['clause']."<br>";
	$as='clause_courtier|_|'.$r['code_courtier']."|_|".$as;
	$ifs.=$r['clause']." AS '".$r['code_courtier'].":".$r['id_filtre']."', ";
}
//echo "<hr>";
//echo $ifs."<hr>";
/*
if ($debug_mode==true){
//echo "<hr>";
//print_r($courtier);
//echo "<hr>";
}
*/
$ifs=substr($ifs,0,-2);//space and comma
$sql="SELECT id,ident,exclusif,$ifs
FROM `sc_leads_4sale`
WHERE ";
if (!isset($_GET['email']))$sql.="`created_on`>= CURDATE() - INTERVAL 1 HOUR";
else $sql.="`email`='".$_GET['email']."'";
//echo $sql."<hr>";

try{
	$res= $db->query($sql);
}
catch(Exception $e){
	$db = null;
	gestion_error("Erreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$tab_envoi=array();
$data_lead=array();

while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	print_r($r);
	echo "<hr>";
}

$db=null;
ob_end_flush();
?>
