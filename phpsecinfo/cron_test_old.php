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
	if (substr($r['code_courtier'],0,4)=='hsc_'){ 
		$r['code_courtier']=substr($r['code_courtier'],4);
	}
	echo $r['code_courtier'];
	if ($r['code_courtier']=='placedesleads'){
		//echo " ".$r["clause"];
		$is_filtre_proprietaire = strpos($r['clause'],"proprietaire");
		if ($is_filtre_proprietaire!==false){
			$r['code_courtier']='placedesleads_proprietaire';
		}
	}
	echo " ".$r['code_courtier']."<br>";
	$courtiers[$r['id_filtre']]=$r;
	$r['clause']=trim($r['clause']);
	$r['clause'].=" AND (`created_on` > '".$r['ctreated_on']."')";
	if (substr($r['clause'],0,3 )=='AND') $r['clause']=substr($r['clause'],3);
	$ifs.="IF((".$r['clause']."),'oui','non') AS code_courtier".$r['code_courtier']."zzzid_courtier".$r['id']."zzzid_filtre".$r['id_filtre'].", ";
}
$ifs=substr($ifs,0,-2);
$lifetime_lead_nb_days=$settings['lifetime_lead'];
$today=date('Y-m-d');
$date_sc_leads4sale_sup=date('Y-m-d H:i:s');
$date_sc_leads4sale_inf=date("Y-m-d H:i:s",time()-86400*($lifetime_lead_nb_days));
$sql="SELECT `ident` 
	FROM sc_leads_4sale 
	WHERE `created_on` BETWEEN '$date_sc_leads4sale_inf' AND '$date_sc_leads4sale_sup'";
try{
	$res= $db_geditech->query($sql);
}
catch(Exception $e){
	$db_geditech=null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$in_ident='';
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$in_ident.=$r['ident'].", ";
}
$in_ident=substr($in_ident,0,-2);
try{
	$db_rdc = new PDO("mysql:host=".$db_rdc_host.";dbname=".$db_rdc_name.";charset=utf8", $db_rdc_user, $db_rdc_pass);
	$db_rdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
}
catch(Exception $e){
	$db_geditech=null;
	$db_rdc=null;
	gestion_error("Échec connexion rdc :<br>".$e->getMessage(),$debug_mode);
}
$date_dossier_sup=date("ymd");
$date_dossier_inf=date("ymd",time()-86400*($lifetime_lead_nb_days-1));
//recuperation de tous les emails des leads ayant une date entre aujourd'hui et durée de vie d'un leads moins 1 jour
$sql="SELECT `ident`, `email` 
	FROM `dossier` 
	WHERE `date` BETWEEN '$date_dossier_inf' AND '$date_dossier_sup' 
		OR `ident` IN ($in_ident)";
//echo $sql."<br>";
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
	$email=trim(strtolower(remove_accents(encode_to_utf8($r['email']))));
	$email_corrige=email_correction($email,$web_mail_correction);
	//echo $email." ".$email_corrige."<br>";
	if (filter_var($email, FILTER_VALIDATE_EMAIL)){
		$emails_dossier[]=addslashes($email);
	}
	if (filter_var($email_corrige, FILTER_VALIDATE_EMAIL) && $email_corrige!=$email){
		$emails_dossier[]=addslashes($email_corrige);
	}
}
if (count($emails_dossier)==0){
	$message="il n'y a aucun lead entre $date_dossier_inf et $date_dossier_sup";
	gestion_error($message,$debug_mode);
}
$emails_dossier_unique=array_unique($emails_dossier);
$in_emails="'".implode("','",$emails_dossier_unique)."'";
//recuperation des données de tous les leads ayant un email plus les emails corrige en minuscule avec ou sans accents.
$sql="SELECT `ident`, `nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `anciennete_emprunteur`, `type_contrat_emprunteur`, 
		`nom_coemprunteur`, `prenom_coemprunteur`, `date_naissance_coemprunteur`, `profession_coemprunteur`, `anciennete_coemprunteur`, `type_contrat_coemprunteur`,`adresse`, 
		`code_postal`, `ville`, `portable`, `telephone`, `email`, `situation_famille`, `nombre_enfants`, `age_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`,
		`total_allocations_perçues`, `caf_parent`, `conge_dates`, `revenus_fonciers`, `pension_alimentaire_percue`, `APL`, `autres_revenus`, `nature_autres_revenus`,
		`logement`, `loyer`, `hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`, `total_solde_pret_immo_rachete`, `total_solde_pret_immo_non_rachete`, 
		`montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_solde_pret_conso_non_rachete`, `total_mensuel_pret`, `montant_decouvert`, `montant_autres_dettes`, 
		`Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `bien_immo`, `Indivision`, `autres_biens`, `projet`, `montant_investissement`, `apport`, `montant_apport`,
		`motif`, `reex`, `moyen_connu`, `autres`, `commentaire`, `date`, `num`, `statut`, `ip` 
	FROM `dossier` 
	WHERE `email` IN ($in_emails)
	ORDER BY `ident` DESC";
try{
	$sql=utf8_decode($sql);
	$res= $db_rdc->query($sql);
}
catch(Exception $e){
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$in_ident_dossier="";
$t=array();
$email_from_ident=array();
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	foreach($r as $key => $value){
		$key=strtolower(remove_accents(encode_to_utf8($key)));
		$r_encoded['email_brut']=$r['email'];
		if(is_null($value)){
			$value='';
		}
		if ($value!=''){
			$value=strtolower(remove_accents(encode_to_utf8($value)));
		}
		$r_encoded[$key]=$value;
	}
	$in_ident_dossier.="'".$r['ident']."',";
	$email_corrige=email_correction($r_encoded['email'],$web_mail_correction);
	$r_encoded['email']=$email_corrige;
	//if ($r_encoded['email_brut']!=$r_encoded['email']) echo $r_encoded['email_brut']." ".$r_encoded['email']."<br>";
	//$t[$email_corrige][$r['ident']]['data_rdc_brut']=$r_encoded_key;
	$t[$email_corrige][$r['ident']]['data_rdc_utf8']=$r_encoded;
	$t[$email_corrige][$r['ident']]['leads_processed']=array('result' => 'NON TRAITE','comments' => '');
	$t[$email_corrige][$r['ident']]['data_geditech']=array('present' => 'non'); 
	$email_from_ident[$r['ident']]=$email_corrige;
}
$in_ident_dossier=substr($in_ident_dossier,0,-1);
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
$date_min=$datetime_first_day_previous_month;
if ($date_min>$datetime_doublon_lead) $date_min=$datetime_doublon_lead;
$sql="SELECT `id`,`id_devis`,`code_courtier`,`email`,`status`,`info`,`transmis_le` 
	FROM `leads_courtiers`
	WHERE  `id_devis` IN ($in_ident_dossier)
		OR transmis_le >= '$date_min'
	ORDER BY transmis_le DESC";
echo $sql."<hr>";
try{
	$res= $db_rdc->query($sql);
}
catch(Exception $e){
	$db_rdc = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$email=strtolower(remove_accents(encode_to_utf8($r['email'])));
	$email_corrige=email_correction($email,$web_mail_correction);
	if($r['code_courtier']=='placedesleads_scv2') $r['code_courtier']='placedesleads';
	if ($r['code_courtier']=='placedesleads'){
		$logement=$t[$email_corrige][$r['id_devis']]['data_rdc_utf8']['logement'];
		//echo $logement." ";
		$proprietaire='ropri';
		$pos = strpos($logement,$proprietaire);
		if ($pos!==false){
			$r['code_courtier']='placedesleads_proprietaire';
		}
		//echo $r["code_courtier"]."<br>";
	}
	$t[$email_corrige][$r['id_devis']][$r['code_courtier']]['vente'][]=$r;
}
//fin d'utilisation des données de rdc on ferme la connexion.
$db_rc=null;
//-------------------------------------------------------------

$sql="SELECT `ident`, `result` , `comments`
		FROM `sc_leads_processed`
		WHERE `ident` IN ($in_ident_dossier)
		ORDER BY `id` DESC"; 
try{
	$res= $db_geditech->query($sql);
}
catch(Exception $e){
	$db_geditech = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$leads_processed=array();
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$leads_processed[$r['ident']]=$r;
	$email=$email_from_ident[$r['ident']];
	$t[$email][$r['ident']]['leads_processed']=array('result' => $r['result'],'comments' =>$r['comments']);
}

$sql="SELECT *, $ifs
	FROM `sc_leads_4sale`
	WHERE `ident` IN ($in_ident_dossier)
	ORDER BY id DESC";
//echo $sql."<hr>";
try{
	$res= $db_geditech->query($sql);
}
catch(Exception $e){
	$db_geditech = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$in_id_leads_4sale='';
$id_from_ident=array();
$ident_from_id=array();
$array_id_leads_4sale=array();
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$in_id_leads_4sale.=$r['id'].",";
	$array_id_leads_4sale[]=$r['id'];
	$id_from_ident[$r['ident']]=$r['id'];
	$ident_from_id[$r['id']]=$r['ident'];
	$email=$email_from_ident[$r['ident']];
	$r['to_sale']='oui';
	$r['present']='oui';
	$t[$r['email']][$r['ident']]['data_geditech']=$r;
	foreach($r as $code_courtier_id_courtier_id_filtre => $value_filtre){
		if (substr($code_courtier_id_courtier_id_filtre,0,13)=='code_courtier'){
			$tab_as=explode('zzz',$code_courtier_id_courtier_id_filtre);
			$code_courtiers=explode('code_courtier',$tab_as[0]);
			$code_courtier=$code_courtiers[1];
			$id_filtres=explode('id_filtre',$tab_as[2]);
			$id_filtre=$id_filtres[1];
			$t[$r['email']][$r['ident']][$code_courtier]['filtre'][$id_filtre]=$value_filtre;
		}
	}
}
$in_id_leads_4sale=substr($in_id_leads_4sale,0,-1);
$sql="SELECT `id_filter`, `id_leads_4sale`, `email`, `datetime_sale`, `datetime_export` as transmis_le, `comments` AS info
	FROM `sc_stats_sales` 
	WHERE `id_leads_4sale` IN ($in_id_leads_4sale)
		OR `datetime_export` >='$date_min'
	ORDER BY datetime_export DESC";
echo $sql."<hr>";
try{
	$res= $db_geditech->query($sql);
}
catch(Exception $e){
	$db_geditech = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$t_vente=array();
$t_send=array();
echo $datetime_first_day_previous_month." ".$datetime_last_day_previous_month."<br>";
echo $datetime_first_day_previous_week." ".$datetime_last_day_previous_week."<br>";
echo $datetime_doublon_lead."<br>";
echo $datetime_last_hour."<br>";
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$ident=$ident_from_id[$r['id_leads_4sale']];
	$code_courtier=$courtiers[$r['id_filter']]['code_courtier'];
	$code_courtier_vente=$code_courtier;
	if (substr($code_courtier_vente,0,13)=='placedesleads') $code_courtier_vente='placedesleads';
	if(!isset($t_vente[$code_courtier])){
		$t_vente[$code_courtier]['previous_month']=0;
		$t_vente[$code_courtier]['current_month']=0;
		$t_vente[$code_courtier]['previous_week']=0;
		$t_vente[$code_courtier]['current_week']=0;
	}
	if(!isset($t_vente[$code_courtier])){
		$t_send[$code_courtier]['last_hour']=0;
	}
	if (in_array($r['id_id_leads_4sale'],$array_id_leads_4sale)){
		$t[$r['email']][$ident][$code_courtier]['export_sc_stats_sales'][]=$r;
		if(!is_null($r['comments'])){
			$t[$r['email']][$ident][$code_courtier]['vente'][]=$r;
		}
	}
	//limite d'envoi par heure atteinte
	if ($r['transmis_le']>=$datetime_last_hour){
		$t_send[$code_courtier]['last_hour']++;
	}
}

foreach ($t as $email => $array_email){
	$t[$email]['vente']=0;
	foreach ($array_email as $ident => $array_ident){
		/*if($array_ident['data_geditech']['present']=='non'){
			print_r($array_ident['data_rdc_utf8']);
			echo "<hr>";
			print_r($array_ident['leads_processed']);
			echo "<hr><hr>";
		}*/
		//print_r($array_ident);
		foreach($array_ident as $code_courtier => $array_courtier){
			$lead_vendu=false;
			for ($i=0;$i<count($array_courtier['vente']) && $lead_vendu==false;$i++){//pour ne pas compter un lead vendu 2 fois au même courtier
				$r=$array_courtier['vente'][$i];
				$array_courtier_info=array('courtier'=>$code_courtier, 'info' => $r['info']);
				if(lead_vendu($array_courtier_info)==1){ 
					$lead_vendu=true;
					$t[$email]['vente']++;
					if ($r['transmis_le']>=$datetime_first_day_current_month){
						$t_vente[$code_courtier]['current_month']++;
					}
					if ($r['transmis_le']>=$datetime_first_day_previous_month && $r['transmis_le']<=$datetime_last_day_previous_month){
						$t_vente[$code_courtier]['previous_month']++;
					}
					if ($r['transmis_le']>=$datetime_first_day_current_week){
						$t_vente[$code_courtier]['current_week']++;
					}
					if ($r['transmis_le']>=$datetime_first_day_previous_week && $r['transmis_le']<=$datetime_last_day_previous_week){
						$t_vente[$code_courtier]['previous_month']++;
					}
				}
			}
		}
	}
}

echo "<pre>";
print_r($t_vente);
echo "</pre>";

echo "<pre>";
print_r($t_send);
echo "</pre>";

echo "<pre>";
foreach ($t as $email => $array_email){
	echo $email." vente : ".$t[$email]['vente']."<br>";
}
//print_r($t);
echo "</pre>";

$db_geditech=null;
?> 