<?php
$db_geditech_host = 'sqlprive-rm319-001.privatesql';
$db_geditech_name = 'geditech';
$db_geditech_user = 'geditech';
$db_geditech_pass = 'pherthft34';
$__ = array();
$__['Y-m-d H:i:s'] = date('Y-m-d H:i:s');
$__['YmdHis'] = date('YmdHis');
$__['Y-m-d H:i:s -30min'] = date('Y-m-d H:i:s', strtotime('-30 minute'));
$__['Y-m-d H:i:s -1h'] = date('Y-m-d H:i:s', strtotime('-1 hour'));
$__['Y-m-d'] = date('Y-m-d');
$__['Y-m-d -7d'] = date('Y-m-d H:i:s', strtotime('-7 day'));
$__['H:i:s'] = date('H:i:s');
$__['Ym'] = date('Ym');
$__['Y-m'] = date('Y-m');
$__['Y'] = date('Y');
$__['Y-m-d last Saturday'] = date('Y-m-d', strtotime('last Saturday', strtotime(date('Y-m-d'))));
$__['Y-m-d last Sunday'] = date('Y-m-d', strtotime('last Sunday', strtotime(date('Y-m-d'))));
$__['Y-m-d next Saturday'] = date('Y-m-d', strtotime('next Saturday', strtotime(date('Y-m-d'))));
$__['Y-m-d next Sunday'] = date('Y-m-d', strtotime('next Sunday', strtotime(date('Y-m-d'))));
$t_i = array();

try{
	// Connexion à la base de données
	$db_geditech = new PDO("mysql:host=".$db_geditech_host.";dbname=".$db_geditech_name.";charset=utf8", $db_geditech_user, $db_geditech_pass);
	// Configuration du pilote : nous voulons des exceptions
	$db_geditech->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
}
catch(Exception $e){
	gestion_error("Échec connexion sql prive :<br>".$e->getMessage(),$debug_mode);
}

$sql = "SELECT `key`, IF(`key` = 'strftime_day', DATE_FORMAT(CURDATE(), '%a'), `value`) as `value` FROM `sc_settings` ORDER BY `key`";
try{
	$res= $db_geditech->query($sql);
}
catch(Exception $e){
	$db_geditech = null;
	echo "Érreur sql :<br>$sql<br>".$e->getMessage();
}
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	 $t_i[$r['key']] = $r['value'];
}
$sql=sprintf("SELECT
		`c`.`id` as `c_id`,
		`c`.`uuid` as `c_uuid`,
		`c`.`type` as `c_type`,
		`c`.`fullname` as `c_fullname`,
		`c`.`email` as `c_email`,
		`c`.`last_export` as `c_last_export`,
		`c`.`logged_on` as `c_logged_on`,
		`c`.`limit_reached_courtier` as `c_limit_reached_courtier`,
		`c`.`interval_doubloons` as `c_interval_doubloons`,
		`c`.`sale_leads_yesterday` as `c_sale_leads_yesterday`,
		`c`.`last_mail_cron_alert` as `c_last_mail_cron_alert`,
		`c`.`counter_mail_cron_alert` as `c_counter_mail_cron_alert`,
		`c`.`code_courtier` as `c_old_code`,
		`f`.`id`,
		`f`.`type`,
		`f`.`name`,
		`f`.`start_date`,
		`f`.`skip_first_weekend`,
		`f`.`clause`,
		`f`.`daily_quota_min`,
		`f`.`daily_quota_max`,
		`f`.`weekly_quota`,
		`f`.`monthly_quota`,
		`f`.`ratio_auto2manual`,
		`f`.`hourly_quota`,
		`f`.`monday_leads_weekend`,
		`f`.`daily_quota_weekend`,
		`f`.`interval_older`,
		`f`.`interval_sale`,
		`f`.`limit_sales_cron`,
		`f`.`prix`,
		`f`.`notify_mail`
	FROM `sc_filtres` `f`
		RIGHT JOIN `sc_courtiers` `c` ON `c`.`id` = `f`.`id_courtier` AND `c`.`deactivated` = 'no' AND `c`.`deleted` = 'no'
	WHERE `c`.`type` != '?'
		AND `f`.`type` != '?'
		AND `f`.`ratio_auto2manual` > '0'
		AND `f`.`daily_quota_max` > '0'
		AND `f`.`status` = 'enabled'
		AND `f`.`deleted` = 'no'
		AND `f`.`start_date` <= '%1\$s'
		AND (`f`.`end_date` IS NULL OR `f`.`end_date` >= '%1\$s')
		AND `f`.`validity_daily` REGEXP '%3\$s'
		AND CASE
				WHEN (`f`.`start_time` IS NULL) THEN TRUE
				WHEN (`f`.`start_time` IS NOT NULL) THEN `f`.`start_time` <= '%2\$s'
				WHEN (`f`.`end_time` IS NOT NULL AND `f`.`end_time` != '00:00:00') THEN `f`.`end_time` >= '%2\$s'
				ELSE FALSE
			END
  ORDER BY `c`.`order` ASC, `c`.`type` ASC, `f`.`order` ASC, `f`.`type` ASC, `f`.`prix` DESC, `f`.`daily_quota_min` DESC
    ", //
    $__['Y-m-d'], // CURDATE()
    $__['H:i:s'], // TIME(NOW())
    $t_i['strftime_day'] // DATE_FORMAT(CURDATE(), '%a')
    );
echo $sql."<br>";
try{
	$res= $db_geditech->query($sql);
}
catch(Exception $e){
	$db_geditech = null;
	echo "Érreur sql :<br>$sql<br>".$e->getMessage();
}
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	print_r($r);
	echo "<hr>";
}
$db_geditech=null;
?>