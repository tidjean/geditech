<?php
header( 'Content-type: text/html; charset=utf-8' );
$sapi_type = php_sapi_name();
if (substr($sapi_type, 0, 3) !== 'cli') {
	if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
		header('WWW-Authenticate: Basic realm="Restricted area"');
		header('HTTP/1.0 401 Unauthorized');
		print 'Unauthorized area';
		exit(0);
	}
}
$db_geditech_host = 'sqlprive-rm319-001.privatesql';
$db_geditech_name = 'geditech';
$db_geditech_user = 'geditech';
$db_geditech_pass = 'pherthft34';

$db_rdc_host = 'mysql4.60gp';
$db_rdc_name = 'rachatde';
$db_rdc_user = 'rachatde';
$db_rdc_pass = 'bgHtzes45';
$debug_mode=true;

function lead_vendu($array){
	if (strtolower($array['courtier'])=='babbad' && strtolower($array['info'])=='ok') return 1;
	if (strtolower($array['courtier'])=='bcfinance' && strtolower($array['info'])=='ok') return 1;
	if (strtolower($array['courtier'])=='bdc_conso' && substr(strtolower($array['info']),0,18)=='new file insertion') return 1;
	if (strtolower($array['courtier'])=='boursedescredits' && substr(strtolower($array['info']),0,18)=='new file insertion') return 1;
	if (strtolower($array['courtier'])=='central_finance' && strtolower($array['info'])=='ok') return 1;
	if (strtolower($array['courtier'])=='credit_immo' && strtolower($array['info'])=='ok') return 1;
	if (strtolower($array['courtier'])=='devisprox' && strtolower($array['info'])=='ok') return 1;
	if (strtolower($array['courtier'])=='hsc_bcfinance' && strtolower($array['info'])=='ok') return 1;
	if (strtolower($array['courtier'])=='neodevis_conso' && strtolower($array['info'])=='le lead a ete transfere avec succes') return 1;
	if (strtolower($array['courtier'])=='neodevis_immo' && strtolower($array['info'])=='le lead a ete transfere avec succes') return 1;
	if (strtolower($array['courtier'])=='panoranet' && strtolower($array['info'])=='ok') return 1;
	if (strtolower($array['courtier'])=='placedesleads' && strtolower($array['info'])=='1') return 1;
	if (strtolower($array['courtier'])=='placedesleads_scv2' && strtolower($array['info'])=='1') return 1;
	if (strtolower($array['courtier'])=='platinium' && strtolower($array['info'])=='ok') return 1;
	if (strtolower($array['courtier'])=='prefeo' && strtolower($array['info'])=='ok') return 1;
	if (strtolower($array['courtier'])=='rouaix' && strtolower($array['info'])=='succes : ok') return 1;
	if (strtolower($array['courtier'])=='solutioncredit' && strtolower($array['info'])=='ok') return 1;
	if (strtolower($array['courtier'])=='impact1' && strtolower($array['info'])=='ok') return 1;
	if (strtolower($array['courtier'])=='impact2' && strtolower($array['info'])=='ok') return 1;
	return 0;
}

function email_correction($email,$web_mail_correction){
	$array_email=explode('@',$email);
	if (isset($array_email[1])){
		if (isset($web_mail_correction[$array_email[1]])){
			$array_email[1]=$web_mail_correction[$array_email[1]];
		}
		$email=$array_email[0]."@".$array_email[1];
	}
	else $email='';
	return $email;
}
function encode_to_utf8($string) {
	if (mb_detect_encoding($string, 'UTF-8', true) === false) { 
		$string =utf8_encode($string); 
	}
	return $string;
}

function remove_accents($texte) {
		$texte = str_replace(
			array(
				'à', 'â', 'ä', 'á', 'ã', 'å',
				'î', 'ï', 'ì', 'í', 
				'ô', 'ö', 'ò', 'ó', 'õ', 'ø', 
				'ù', 'û', 'ü', 'ú', 
				'é', 'è', 'ê', 'ë', 
				'ç', 'ÿ', 'ñ',
				'À', 'Â', 'Ä', 'Á', 'Ã', 'Å',
				'Î', 'Ï', 'Ì', 'Í', 
				'Ô', 'Ö', 'Ò', 'Ó', 'Õ', 'Ø', 
				'Ù', 'Û', 'Ü', 'Ú', 
				'É', 'È', 'Ê', 'Ë', 
				'Ç', 'Ÿ', 'Ñ', 
			),
			array(
				'a', 'a', 'a', 'a', 'a', 'a', 
				'i', 'i', 'i', 'i', 
				'o', 'o', 'o', 'o', 'o', 'o', 
				'u', 'u', 'u', 'u', 
				'e', 'e', 'e', 'e', 
				'c', 'y', 'n', 
				'A', 'A', 'A', 'A', 'A', 'A', 
				'I', 'I', 'I', 'I', 
				'O', 'O', 'O', 'O', 'O', 'O', 
				'U', 'U', 'U', 'U', 
				'E', 'E', 'E', 'E', 
				'C', 'Y', 'N', 
			),$texte);
		return $texte;
	}

function gestion_error($message,$debug_mode){
	$message_echo=$message;
	if ($debug_mode==false){
		$date=date('Y-m-d');
		$message=preg_replace("~\R~u"," ", $message);
		$message=str_replace("\t"," ", $message);
		$message=str_replace("<br>","\n", $message);
		$message=str_replace("<br />","\n", $message);
		$message=str_replace("  "," ", $message);
		$message=trim($message);
		$file="./log/".$date.".txt";
		file_put_contents($file,$message, FILE_APPEND);
	}
	else{
		die("<div style='text-align:left'><pre>".$message_echo."</pre></div>");
	}
	exit(0);
}
function encode_array_key_value_utf8($array){
	return $array;
}
function data_to_sc_leads_4sale($array){
	return $array;
}
//read db.ini

try{
	// Connexion à la base de données
	$db_geditech = new PDO("mysql:host=".$db_geditech_host.";dbname=".$db_geditech_name.";charset=utf8", $db_geditech_user, $db_geditech_pass);
	// Configuration du pilote : nous voulons des exceptions
	$db_geditech->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
}
catch(Exception $e){
	gestion_error("Échec connexion sql prive :<br>".$e->getMessage(),$debug_mode);
}
$sql="SELECT `key`, `value` FROM `sc_settings`";
try{
	$res= $db_geditech->query($sql);
}
catch(Exception $e){
	$db_geditech = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$settings[$r['key']]=$r['value'];
}
$last_cron_execution_date_time=DateTime::createFromFormat('YmdHis',$settings['datetime_last_cron']);
$last_cron_execution_date_time_unix_timestamp= strtotime($last_cron_execution_date_time->format('Y-m-d H:i:s'));
$now_unix_timestamp=strtotime("now");
$seconds_diff = $now_unix_timestamp - $last_cron_execution_date_time_unix_timestamp;
if ($seconds_diff<$settings['run_loop']){//interuption;
	$bd_geditech=null;
	$message="Nous sommes le ".date('Y-m-d H:i:s')."<br>";
	$message.="Derniere execution cron le : ".$last_cron_execution_date_time->format('Y-m-d H:i:s')."<br>";
	$message.="Programme interrompu le delai entre les deux dernières exécution ".$seconds_diff."s est inférieur a : ".$settings['run_loop']."s";
	//gestion_error($message,$debug_mode);
}
$sql="SELECT `from`, `to` FROM `sc_webmail_corrections` WHERE `deactivated` != 'yes'";
try{
	$res= $db_geditech->query($sql);
}
catch(Exception $e){
	$db_geditech=null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$web_mail_correction=array();
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$web_mail_correction[$r['from']]=$r['to'];
}

$sql="SELECT `sc_courtiers`.`id`, `sc_courtiers`.`uuid`, `sc_courtiers`.`code_courtier`,`sc_courtiers`.`interval_doubloons`, `sc_courtiers`.`order`, 
		`sc_filtres`.`id` AS 'id_filtre', `sc_filtres`.`clause`, `sc_filtres`.`type`, `sc_filtres`.`interval_older`, `sc_filtres`.`created_on`, 
		IF(`sc_courtiers`.`deactivated`='no' AND `sc_courtiers`.`deleted`='no' AND `sc_filtres`.`status`='enabled' AND `sc_filtres`.`deleted`='no'
		AND `sc_courtiers`.`type` !='3-demo','oui','non') AS filtre_actif
	FROM `sc_courtiers` 
	INNER JOIN `sc_filtres` ON `sc_filtres`.`id_courtier`= `sc_courtiers`.`id`
	WHERE `sc_filtres`.`id` NOT IN (33)
	ORDER BY `sc_courtiers`.`order` ASC, `sc_filtres`.`order` ASC";
	//filtre 33 est bugué il faut le corriger avant la mise en production
try{
	$res= $db_geditech->query($sql);
}
catch(Exception $e){
	$db_geditech=null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$ifs="";
$courtiers=array();
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	if (substr($r['code_courtier'],0,4)=='hsc_') $r['code_courtier']=substr($r['code_courtier'],4);
	$courtiers[$r['id_filtre']]=$r;
	$code_courtier_from_id_courtier[$r['id']]=$r['code_courtier'];
	$r['clause']=trim($r['clause']);
	$r['clause'].=" AND (`created_on` > '".$r['ctreated_on']."')";
	if (substr($r['clause'],0,3 )=='AND') $r['clause']=substr($r['clause'],3);
	if ($r['filtre_actif']=='oui')
		$ifs.="IF((".$r['clause']."),'oui','non') AS code_courtier".$r['code_courtier']."zzzid_courtier".$r['id']."zzzid_filtre".$r['id_filtre'].", ";
}
$ifs=substr($ifs,0,-2);
$lifetime_lead_nb_days=$settings['lifetime_lead'];

$datetime_leads_inf_geditech=date("Y-m-d",time()-86400*($lifetime_lead_nb_days));
$datetime_leads_sup_geditech=date('Y-m-d H:i:s');

$date_leads_inf_rachatde=date("ymd",time()-86400*($lifetime_lead_nb_days-1));
$date_leads_sup_rachatde=date("ymd");

$settings['doublon_time_lead']=1;
$date_doublon_lead=date('Y-m-d', strtotime(date('Y-m-d')." -".$settings['doublon_time_lead']." month"));
$datetime_doublon_lead=$date_doublon_lead." 00:00:00";

$date_first_day_current_month=date('Y-m')."-01";
$datetime_first_day_current_month=$date_first_day_current_month." 00:00:00";

$date_first_day_previous_month=date('Y-m', strtotime(date('Y-m-d')." -1 month"))."-01";
$date_last_day_previous_month=date('Y-m-t', strtotime($date_first_day_previous_month));

$datetime_first_day_previous_month=$date_first_day_previous_month." 00:00:00";
$datetime_last_day_previous_month=$date_last_day_previous_month." 23:59:59";

$date_monday_current_week=date('Y-m-d', strtotime('last Monday'));
$datetime_first_day_current_week=$date_monday_current_week." 00:00:00";

$date_first_day_previous_week=date('Y-m-d', strtotime($datetime_first_day_current_week. ' -7 day'));
$date_last_day_previous_week=date('Y-m-d', strtotime($datetime_first_day_current_week. ' -1 day'));

$datetime_first_day_previous_week=$date_first_day_previous_week." 00:00:00";
$datetime_last_day_previous_week=$date_last_day_previous_week." 23:59:59";

$datetime_last_hour=date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s')." -1 hour"));

$datetime_min_lead=$datetime_doublon_lead;
if ($datetime_min_lead>$datetime_first_day_previous_month){
	$datetime_min_lead=$datetime_first_day_previous_month;
}

$today=date('Y-m-d');
try{
	$db_rdc = new PDO("mysql:host=".$db_rdc_host.";dbname=".$db_rdc_name.";charset=utf8", $db_rdc_user, $db_rdc_pass);
	$db_rdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
}
catch(Exception $e){
	$db_geditech=null;
	$db_rdc=null;
	gestion_error("Échec connexion rdc :<br>".$e->getMessage(),$debug_mode);
}

//recuperation de tous les emails des leads ayant une date entre aujourd'hui et durée de vie d'un leads moins 1 jour
$sql="SELECT *
	FROM `dossier` 
	WHERE `date` BETWEEN '$date_leads_inf_rachatde' AND '$date_leads_sup_rachatde'";
echo $sql."<br>";
try{
	$sql=utf8_decode($sql);
	$res= $db_rdc->query($sql);
}
catch(Exception $e){
	$db_geditech=null;
	$db_rdc=null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$emails_dossier=array();
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$t_insert_dump_dossier[]=encode_array_key_value_utf8($r);
	$t_insert_sc_leads_4sale[]=data_to_sc_leads_4sale($r);
}
//insert data into sc_leads_4sale

//________________________________________________________________________________

//select lead à vendre depuis sc_leads_4sale
$sql="SELECT id,email,ident, $ifs
	FROM sc_leads_4sale
	WHERE created_on BETWEEN '$datetime_leads_inf_geditech' AND '$datetime_leads_sup_geditech'
	ORDER BY id DESC
	LIMIT 0,2";
//echo $sql."<br>";
try{
	$res= $db_geditech->query($sql);
}
catch(Exception $e){
	$db_geditech=null;
	$db_rdc=null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	foreach($r as $code_courtier_id_courtier_id_filtre => $value_filtre){
		if (substr($code_courtier_id_courtier_id_filtre,0,13)=='code_courtier'){
			$tab_as=explode('zzz',$code_courtier_id_courtier_id_filtre);
			$code_courtiers=explode('code_courtier',$tab_as[0]);
			$code_courtier=$code_courtiers[1];
			echo $code_courtier."<hr>";
			$id_filtres=explode('id_filtre',$tab_as[2]);
			$id_filtre=$id_filtres[1];
			if ($value_filtre=='oui')
				$t_filtre[$r['ident']][]=array('ident'=>$r['ident'],'email'=>$r['email'],'code_courtier'=>$code_courtier,'id_filtre'=>$id_filtre,'filtre_value'=>$value_filtre);
		}
	}
	$data_leads[$r['ident']]=$r;
}
echo "<pre>";
var_dump($t_filtre);
echo "</pre>";
//_________________________________________________________________________________
//select envoi depuis sc_stats_sale
$sql="SELECT * 
	FROM `sc_stats_sales`
	WHERE `datetime_export` >='$datetime_min_lead'";
echo $sql."<br>";
try{
	$res= $db_geditech->query($sql);
}
catch(Exception $e){
	$db_geditech=null;
	$db_rdc=null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$t_send[$r['email']][]=$r;
	$code_courtier=$code_courtier_from_id_courtier[$r['id_courtier']];
	if(!isset($t_send_last_hour[$code_courtier])) $t_send_last_hour[$code_courtier]=0;
	if ($r['datetime_export']>=$datetime_last_hour)
		$t_send_last_hour[$code_courtier]++;
}
//_________________________________________________________________________________
//select envoi leads_courtiers
$sql="SELECT id_devis as ident,code_courtier, info, transmis_le
	FROM `leads_courtiers` 
	WHERE `transmis_le` >= '$datetime_min_lead' ";
echo $sql."<br>";
try{
	$sql=utf8_decode($sql);
	$res= $db_rdc->query($sql);
}
catch(Exception $e){
	$db_geditech=null;
	$db_rdc=null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$emails_dossier=array();
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$email_corrige=email_correction(strtolower(remove_accents(encode_to_utf8($r['email']))),$web_mail_correction);
	$t_send[$email_corrige][]=$r;
	$code_courtier=$r['code_courtier'];
	if(!isset($t_send_last_hour[$code_courtier])) $t_send_last_hour[$code_courtier]=0;
	if ($r['transmis_le']>=$datetime_last_hour)
		$t_send_last_hour[$code_courtier]++;
	if (lead_vendu(array('courtier'=>$code_courtier,'info'=>$r['info']))){
		if ($r['transmis_le']>$r['datetime_doublon_lead'])
			$t_vendu[$email_corrige][]=$r;
		//nombre de vente moi precedent
		if ($r['transmis_le']>=$datetime_first_day_previous_month && $r['transmis_le']<=$datetime_last_day_previous_month){
			if (!isset($t_vendu_courtier[$code_courtier]['previous_month'])) $t_vendu_courtier[$code_courtier]['previous_month']=0;
			$t_vendu_courtier[$code_courtier]['previous_month']++;
		}
		//nombre de vente moi courrant
		if ($r['transmis_le']>=$datetime_first_day_current_month ){
			if (!isset($t_vendu_courtier[$code_courtier]['current_month'])) $t_vendu_courtier[$code_courtier]['current_month']=0;
			$t_vendu_courtier[$code_courtier]['current_month']++;
		}
		//nombre de vente semaine precedente
		if ($r['transmis_le']>=$datetime_first_day_previous_week && $r['transmis_le']<=$datetime_last_day_previous_week){
			if (!isset($t_vendu_courtier[$code_courtier]['previous_week'])) $t_vendu_courtier[$code_courtier]['previous_week']=0;
			$t_vendu_courtier[$code_courtier]['previous_week']++;
		}
		//nombre de vente semaine courrante
		if ($r['transmis_le']>=$datetime_first_day_current_week){
			if (!isset($t_vendu_courtier[$code_courtier]['current_week'])) $t_vendu_courtier[$code_courtier]['current_week']=0;
			$t_vendu_courtier[$code_courtier]['current_week']++;
		}
		//nombre de vente aujourd'hui
		if ($r['transmis_le']>=$today){
			if (!isset($t_vendu_courtier[$code_courtier]['today'])) $t_vendu_courtier[$code_courtier]['today']=0;
			$t_vendu_courtier[$code_courtier]['today']++;
		}
	}
}
//______________________________________________________________________________________________________


//fin connexion
$db_rdc=null;
$db_geditech=null;
?>