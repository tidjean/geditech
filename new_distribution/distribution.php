<?php
ob_start();
function gestion_error($message,$debug_mode){
	if ($debug_mode==true){
		die($message);
	}
	else{
		$message=preg_replace("~\R~u", " ", $message);
		$message= str_replace("\t"," ", $message);
		$message= str_replace("<br>"," ", $message);
		$message= str_replace(" "," ", $message);
		$message=trim($message);
		error_log($message);
	}
}
function value_vente($code_courtier,$info){
	return 1;
}
function envoi_lead($id_courtier,$id_filtre,$id_lead,$data){
	$l=$data;
	$data_string="";
	foreach ($l as $key => $value){
		$data_string.=$key." : ".$value."<br>";
	}
	$string="id_courtier : ".$id_courtier."<br>if_filtre : ".$id_filtre."<br>id_lead : ".$id_lead."<br>data :<br>".$data_string."<hr>";
	return $string;
}
//include ('function.php');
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
$db_pass = 'Pthsknum24';
*/
$now_less_one_hour= date('Y-m-d H:i:s', time() - 3600);
$today=date('Y-m-d');
$tomonth=date('Y-m');
/*
try{
// Connexion à la base de données
$db = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
// Configuration du pilote : nous voulons des exceptions
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
}
catch(Exception $e){
gestion_error("Échec connexion sql prive :<br>".$e->getMessage(),$debug_mode);
}
*/
include_once('../inc/db_sqlprive.inc');
$db = $db_sp;

//select nombre max de lead vendu
$sql="SELECT `value`
FROM `sc_settings`
WHERE `key` = 'leads_sales_limit'";
try{
	$res= $db->query($sql);
}
catch(Exception $e){
	$db = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
while($r=$res->fetch(PDO::FETCH_ASSOC)){
	$nb_max_vente=$r['value'];
}
$res->closeCursor();
if ($debug_mode==true){
	echo $nb_max_vente."<br>";
}
$sql="SELECT `sc_courtiers`.`id`, `sc_courtiers`.`uuid`, `sc_courtiers`.`code_courtier`,`sc_courtiers`.`interval_doubloons`, `sc_courtiers`.`order`, `sc_filtres`.`id` AS 'id_filtre', `sc_filtres`.`clause`, `sc_filtres`.`type`
FROM `sc_courtiers`
INNER JOIN `sc_filtres` ON `sc_filtres`.`id_courtier`= `sc_courtiers`.`id`
WHERE `sc_courtiers`.`deactivated`='no' AND `sc_courtiers`.`deleted`='no'
ORDER BY `sc_filtres`.`type` ASC,  `sc_courtiers`.`order` ASC, `sc_filtres`.`order` ASC";
try{
	$res= $db->query($sql);
}
catch(Exception $e){
	$db = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$max_interval_doubloons=0;
$courtier=array();
$filtre=array();
$ifs="";
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	if ($r['interval_doubloons']>$max_interval_doubloons) $max_interval_doubloons=$r['interval_doubloons'];
	if (substr($r['code_courtier'],0,4)=='hsc_') $r['code_courtier']=substr($r['code_courtier'],4);
	$id_courtier_geditech[$r['id']]=$r['code_courtier'];
	if (substr($r['clause'],0,3)=='AND') $r['clause']=substr($r['clause'],3);
	$courtier[$r['id']]=$r;
	$filtre[$r['id_filtre']]=$r;
	//$courtier[$r['code_courtier']]=$r;
	$ifs.="IF(".$r['clause'].",1,0) AS '".$r['id_filtre']."',";
}
if ($debug_mode==true){
	echo "<hr>";
	print_r($courtier);
	echo "<hr>";
}
//recupération des leads
$where_clause = " `created_on` >= now() - INTERVAL 1 DAY";
$day=strtolower(date('D'));
if ($day=='mon'){
	$saturday=date('Y-m-d', strtotime('-2 days'));
	$where_clause=" `created_on` >= '".$saturday." 00:00:00'";
}
$sql="SELECT $ifs `id`,`email`,`e_nom`
FROM sc_leads_4sale
WHERE ".$where_clause;
echo $sql."<br>";

try{
	$res= $db->query($sql);
}
catch(Exception $e){
	$db = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$tab_envoi=array();
$data_lead=array();
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	foreach ($filtre as $key => $courtier_array_value){
		//pour gérer les doublons email non encore envoye et/ou le cas d'un lead qui satisfasse plusieurs filtres du même courtier
		if ($r[$key]==1 && !isset($tab_envoi[$courtier_array_value['id']][$r['email']])){
			$tab_envoi[$courtier_array_value['id']][$r['email']]=array('id_filtre'=> $key,'id_lead'=>$r['id']);
		}
	}
	foreach ($r as $key => $value){
		if (!is_int($key)){
			//echo $key." ";
			$data_lead[$r['id']][$key]=$value;
		}
	}
	//echo "<br><hr><hr><hr><hr>";
}
echo "<hr>";
print_r($tab_envoi);
echo "<hr>";
$new_version_active=true;
//select donnes courtier

if ($new_version_active==true){
	//select de tous les leads envoye au cours des 12 denieres mois geditech
	$sql="SELECT `id_courtier`, `total_sales`, id_leads_4sale ,`datetime_export`, `email`
	FROM `sc_stats_sales`
	WHERE SUBSTR(`datetime_export`,1,10) >= DATE_SUB(CURDATE(), INTERVAL ".$max_interval_doubloons." MONTH )
	AND `datetime_export` < '$now_less_one_hour'
	ORDER BY `datetime_export` DESC";
}
else{
	//select de tous les leads envoyes au cours des 25 denieres heures rdc
}

try{
	$res= $db->query($sql);
}
catch(Exception $e){
	$db = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$vente_courtier=array();
$email_accepte=array();
$nb_vente_ident=array();
$nb_vente_id_leads_4sale=array();
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	if ($new_version_active==true){
		if ($r['total_sales']==1){
			if (!isset($nb_vente_id_leads_4sale[$r['id_leads_4sale']])) $nb_vente_id_leads_4sale[$r['id_leads_4sale']]=0;;
			$nb_vente_id_leads_4sale[$r['id_leads_4sale']]++;
		}
	}
	else{
		$r['id_courtier']=$id_courtier_geditech[$r['code_courtier']];
		if (!isset($nb_vente_ident[$r['ident']])) $nb_vente_ident[$r['id_leads_4sale']]=0;
		$value_vente=value_vente($r['code_courtier'],$r['info']);
		if (!isset($nb_vente_ident[$r['ident']])) $nb_vente_ident[$r['ident']]=0;
		$nb_vente_ident[$r['ident']]+=$value_vente;
	}
	if (!isset($vente_courtier[$r['id_courtier']])){
		$vente_courtier[$r['id_courtier']]['hour']=0;
		$vente_courtier[$r['id_courtier']]['today']=0;
		$vente_courtier[$r['id_courtier']]['month']=0;
	}
	//comptage des leads vendus au cours de la dernière heure
	if ($r['datetime_export']>$now_less_one_hour && $r['total_sales']==1){
		$vente_courtier[$r['id_courtier']]['hour']++;
	}
	//comptage des leads vendus aujourd'hui
	if (substr($r['datetime_export'],0,10)==$today && $r['total_sales']==1){
		$vente_courtier[$r['id_courtier']]['today']++;
	}
	//compatge des leads vendus mois
	if (substr($r['datetime_export'],0,7)==$tomonth && $r['total_sales']==1){
		$vente_courtier[$r['id_courtier']]['month']++;
	}
	$d1 = new DateTime(substr($r['datetime_export'],0,10));
	$d2 = new DateTime($today);
	$interval = $d2->diff($d1);
	$diff_month=$interval->format('%m');
	//echo $r['email']." ".substr($r['datetime_export'],0,10)." ".$diff_month." ".$courtier[$r['id_courtier']]['interval_doubloons']."<br>";
	if((int)$diff_month<(int)$courtier[$r['id_courtier']]['interval_doubloons']){
		//si un envoi a ete accepte par le courtier pour cet email durant intervalle doublon on supprime l'envoi
		unset($tab_envoi[$r['id_courtier']][$r['email']]);
	}
	//else echo $r['id_courtier']." ".$r['email']." ".substr($r['datetime_export'],0,10)."<br>";
}
$res->closeCursor();
$tab_envoi_id_lead=array();
foreach ($tab_envoi as $key => $array){
	foreach ($array as $key2=> $array2){
		$tab_envoi_id_lead[]=array('id_lead'=>$array2['id_lead'],'id_courtier'=>$key,'id_filtre'=>$array2['id_filtre']);
	}
}
echo "<hr>";
print_r($tab_envoi_id_lead);
echo "<hr>";
$ordre_id_lead=array();
$ordre_filtre_type=array();
$ordre_courtier_order=array();
//trie $tab_envoi id_lead par id_lead et ordre de priorite courtier
foreach ($tab_envoi_id_lead as $key => $row){
	echo $key." ".$row['id_lead']." ".$row['id_courtier']." ".$row['id_filtre']." ".$filtre[$row['id_filtre']]['type']." ".$courtier[$row['id_courtier']]['order']."<br>";
	$ordre_id_lead[$key]=$row['id_lead'];
	if ($row['id_courtier']=='9'){
		$courtier[$row['id_courtier']]['type']='1-exclusif';
		//echo $row['clause'];
	}
	$ordre_filtre_type[$key]=$filtre[$row['id_filtre']]['type'];
	$ordre_courtier_order[$key]=$courtier[$row['id_courtier']]['order'];
}
echo "<hr>";
print_r($ordre_filtre_type);
echo "<hr>";
array_multisort($ordre_id_lead, SORT_ASC, $ordre_filtre_type, SORT_ASC, $ordre_courtier_order, SORT_ASC, $tab_envoi_id_lead);
$tab_envoi_id_lead_order=array();
foreach ($tab_envoi_id_lead as $key => $array){
	$tab_envoi_id_lead_order[$array['id_lead']][]=array('id_courtier'=>$array['id_courtier'],'id_filtre'=>$array['id_filtre']);
}
//envoi des leads
//echo $sql."<br>";
if ($debug_mode==true){
	echo "<hr>";
	print_r($vente_courtier);
	echo "<hr>";
	print_r($tab_envoi_id_lead_order);
	echo "<hr>";
}
//enleve doublon non encore envoye
$array_email_envoi=array();
foreach ($tab_envoi_id_lead_order as $id_lead => $array_courtier){
	//echo "id_lead : ".$id_lead."<br>";
	foreach ($array_courtier as $key => $courtier_id_filtre){
		$id_courtier=$courtier_id_filtre['id_courtier'];
		$id_filtre=$courtier_id_filtre['id_filtre'];
	}
	$res_envoi_lead=envoi_lead($id_courtier,$id_filtre,$id_lead,$data_lead[$id_lead]);
	echo $res_envoi_lead;
}
$db = null;
ob_clean();
ob_end_flush();
?>
