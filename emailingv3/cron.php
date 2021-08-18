#!/usr/local/bin/php.ORIG.5_4
<?php
// check value of $_SERVER requires
(!isset($_SERVER['HTTP_HOST']) or empty($_SERVER['HTTP_HOST'])) and $_SERVER['HTTP_HOST'] = null;
$_SERVER['HOME'] = (!isset($_SERVER['HOME']) or empty($_SERVER['HOME']))?null:basename($_SERVER['HOME']);
is_null($_SERVER['HTTP_HOST']) and is_null($_SERVER['HOME']) and exit('Oups! The value of $_SERVER["HTTP_HOST"] or $_SERVER["HOME"] is required and she can not be empty.');
// set constants
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
// incluse basic inc
$base = dirname(dirname(__FILE__));
file_exists($base.'/emailingv3/inc/functions.inc') and require_once ($base.'/emailingv3/inc/functions.inc');
file_exists($base.'/emailingv3/inc/initializing.inc') and require_once ($base.'/emailingv3/inc/initializing.inc');
// only if Internet
if (!defined('WGRSTUDIO') or !WGRSTUDIO) {
	// Check if this request is released by OVH CRON
	//define(IS_CRON, (isset($_SERVER['CRON_ID']) and !empty($_SERVER['CRON_ID'])));
	define ("IS_CRON", TRUE);
	// check again
	IS_CRON or exit('Cron not allowed on this server.');
}
else {
	error_reporting(E_ALL | E_STRICT);
	ini_set('display_errors', true);
	ini_set('html_errors', true);
	ini_set('display_startup_errors', true);
	ini_set('log_errors', true);
	ini_set('error_prepend_string', '<font color="red">');
	ini_set('error_append_string', '</font>');
	ini_set('ignore_repeated_errors', false);
}
// Class mailer
!file_exists($base.'/emailingv3/inc/lib.mailer.inc') and die('Cant find Mailer Class');
require_once ($base.'/emailingv3/inc/lib.mailer.inc');
require_once ($base.'/emailingv3/inc/create_emailing_mirror_file.php');
// base settings
$db_ini = array( //
	'host' => "sqlprive-rm319-001.privatesql", //
	'user' => "emailing", //
	'pass' => "taverthg7765", //
	'name' => "emailing", //
	);
// overwrite values of $db_ini for localhost
$_SERVER['HTTP_HOST'] == 'localhost' and file_exists('config_db.inc') and require_once ('config_db.inc');
// connect to db sqlprive
$db = mysql_connect($db_ini['host'], $db_ini['user'], $db_ini['pass']) or die(mysql_error($db));
mysql_select_db($db_ini['name'], $db) or die(mysql_error($db));
// prevent hacking
unset($db_ini);
// check connexion
mysql_ping($db) or die('Could not connect to SQL db');
// utf8
mysql_query("SET NAMES `utf8`;", $db);
mysql_query("SET CHARACTER SET `utf8`;", $db);
//--------
// host
//--------
// fix $_SERVER['HTTP_HOST'] value
!is_null($_SERVER['HTTP_HOST']) and $_SERVER['HTTP_HOST'] = str_replace('www.', '', $_SERVER['HTTP_HOST']);
// get host settings
//echo "http_host : ".$_SERVER['HTTP_HOST']." home : ".$_SERVER['HOME']."<br>";
$q = mysql_query(sprintf("SELECT * FROM `hosts` WHERE `deactivated` = 'no' AND (`name` = '%s' OR `home` = '%s') LIMIT 1;", $_SERVER['HTTP_HOST'], $_SERVER['HOME'])) or die(mysql_error($db));
// if no results
(bool)mysql_num_rows($q) or die('No CRON enabled for this host name. Please, check your settings.');
// fetch result
$t_h = mysql_fetch_assoc($q);
// optimize
mysql_free_result($q);
unset($q);
// check if this CRON runs too fast
if (!empty($t_h['delay']) and (int)$t_h['delay'] and !empty($t_h['last_cron'])) {
	// fix
	$t_h['delay'] < 59 and $t_h['delay'] = 59;
	// compare
	if (date('YmdHi') < date('YmdHi', strtotime('+'.(int)$t_h['delay'].' minute', strtotime($t_h['last_cron'])))) {
		(defined('WGRSTUDIO') and WGRSTUDIO) or die('The cron runs too fast. The server is tired and must rest for a few minutes. Thank you to try again later.');
	}
}
// confirm connection from CRON to HOST
(defined('WGRSTUDIO') and WGRSTUDIO) or mysql_query(sprintf("UPDATE `hosts` SET `connected` = 'yes', `last_cron` = NOW() WHERE `id` = '%d' LIMIT 1;", $t_h['id']), $db) or die(mysql_error($db));
//--------
// log
//--------
// start
$_log_cron = array();
$_log_cron[] = 'Log CRON '.date('Y-m-d H:i:s').' '.$t_h['name'].'';
$_log_cron[] = "";
//--------
// stats
//--------
// get stats
$q = mysql_query(sprintf("SELECT SUM(`sended`) AS `sended` FROM `stats` WHERE `uuid_host` = '%s' AND DATE(`created_on`) = DATE(NOW()) GROUP BY `uuid_host` LIMIT 1;", $t_h['uuid'])) or die(mysql_error($db));
// fetch result
$t_s = mysql_fetch_assoc($q);
// optimize
mysql_free_result($q);
unset($q);
// fix
empty($t_s['sended']) and $t_s['sended'] = 0;
// limit day reached
if ($t_s['sended'] >= $t_h['sends_day']) { // The daily limit on the number of sending emails from this domain is reached
	// log CRON
	$_log_cron[] = "La limite quotidienne du nombre d'envoi de courriels à partir de ce nom de domaine est atteinte";
}
else {
	//--------
	// campaigns
	//--------
	// get campaign enabled for this host
	$q_lc = mysql_query(sprintf("SELECT * FROM `campaigns` WHERE `deactivated` = 'no' AND `uuid_host` = '%s' AND `status` IN ('waiting', 'started') ORDER BY `valid_from`, `created_on`;", $t_h['uuid']), $db) or die(mysql_error($db));
	// if no results
	if (!(bool)mysql_num_rows($q_lc)) { // No campaigns finded for this HOST
		// log CRON
		$_log_cron[] = "Aucune campagne trouvée pour ce nom de domaine";
	}
	else {
		// control limit of sends to each webmail
		$t_wm = array();
		$t_wl = ceil($t_h['sends_cron'] / 18);
		// process campaigns
		while ($t_c = mysql_fetch_assoc($q_lc)) {
			// log CRON
			#$_log_cron[] = ""; # new line
			$_log_cron[] = 'Campagne "'.$t_c['name'].'" :';
			// check compatible group
			if (empty($t_c['groups']) or (strlen($t_c['groups']) < 3 and $t_c['groups'] != '*')) {
				// log CRON
				$_log_cron[] = " - une problème à été rencontré avec cette campagne : aucun groupe d'inscrits séléctionné";
				// update status = suspended, deactivated = yes
				mysql_query(sprintf("UPDATE `campaigns` SET `status` = 'suspended', `deactivated` = 'yes' WHERE `uuid` = '%s' LIMIT 1;", $t_c['uuid']), $db) or die(mysql_error($db));
				// go to next row
				continue;
			}
			create_emailing_mirror_file($t_c['body'],$t_c['uuid'],$base);
			// prevent fake
			if (strlen($t_c['body']) < 50 // The message content appears to be too short
				or strlen($t_c['subject']) < 10 // Subject of the message seems to be too short
				or (!empty($t_c['valid_from']) and $t_c['valid_from'] != '0000-00-00' and str_replace('-', '', $t_c['valid_from']) > date('Ymd')) // This is not the day scheduled to start this campaign
				or (!empty($t_c['valid_until']) and $t_c['valid_until'] != '0000-00-00' and str_replace('-', '', $t_c['valid_until']) < date('Ymd')) // Today this campaign is no longer valid
				) {
				// log CRON
				$_log_cron[] = " - une problème à été rencontré avec cette campagne : soit message et/ou sujet trop court, soit elle n'est pas dans la période de validité";
				// go to next row
				continue;
			}
			// if limit of sends by campaign reached
			if (is_numeric($t_c['limit_sends']) and (bool)$t_c['limit_sends']) {
				// get stats
				$q = mysql_query(sprintf("SELECT SUM(`sended`) AS `sended` FROM `stats` WHERE `uuid_campaign` = '%s' GROUP BY `uuid_campaign` LIMIT 1;", $t_c['uuid'])) or die(mysql_error($db));
				// fetch result
				$q = mysql_fetch_assoc($q);
				// fix
				empty($q['sended']) and $q['sended'] = 0;
				// if limit reached
				if ($q['sended'] >= $t_c['limit_sends']) {
					// log CRON
					$_log_cron[] = " - envois stoppés car la limite d'envois pour cette campagne est atteinte";
					// update status = completed, deactivated = yes
					mysql_query(sprintf("UPDATE `campaigns` SET `status` = 'completed', `deactivated` = 'yes' WHERE `uuid` = '%s' LIMIT 1;", $t_c['uuid']), $db) or die(mysql_error($db));
					// log CRON
					$_log_cron[] = " - changement de statut pour cette campagne";
					// log CRON
					$_log_cron[] = "~";
					// go to next row
					continue;
				}
				// decrease limit
				$t_c['limit_sends'] -= $q['sended'];
				// optimize
				unset($q);
			}
			// limit days
			if (is_numeric($t_c['limit_days']) and (bool)$t_c['limit_days'] and !is_null($t_c['started_on'])) {
				// get date
				$q = mysql_query(sprintf("SELECT DATE_ADD(DATE('%s'), INTERVAL %d DAY) <= DATE(NOW()) AS `stop`;", $t_c['started_on'], $t_c['limit_days']), $db) or die(mysql_error($db));
				$q = mysql_fetch_assoc($q);
				if ((bool)$q['stop']) {
					// log CRON
					$_log_cron[] = " - la durée de vie pour cette campagne est atteinte";
					// update status = completed, deactivated = yes
					mysql_query(sprintf("UPDATE `campaigns` SET `status` = 'completed', `deactivated` = 'yes' WHERE `uuid` = '%s' LIMIT 1;", $t_c['uuid']), $db) or die(mysql_error($db));
					// log CRON
					$_log_cron[] = " - changement de statut pour cette campagne";
					// log CRON
					$_log_cron[] = "~";
					// go to next row
					continue;
				}
				unset($q);
			}
			// fix mails of campaign
			# from
			empty($t_c['from']) and $t_c['from'] = 'newsletter@*';
			strpos($t_c['from'], '@*') !== false and $t_c['from'] = str_replace('@*', '@'.$t_h['name'], $t_c['from']);
			# confirm_reading_to
			!empty($t_c['confirm_reading_to']) and strpos($t_c['confirm_reading_to'], '@*') !== false and $t_c['confirm_reading_to'] = str_replace('@*', '@'.$t_h['name'], $t_c['confirm_reading_to']);
			# reply_to
			!empty($t_c['reply_to']) and strpos($t_c['reply_to'], '@*') !== false and $t_c['reply_to'] = str_replace('@*', '@'.$t_h['name'], $t_c['reply_to']);
			# body
			#email-miror
			$t_c['body'] .= "\n".sprintf('<br /><font size="2">Si vous n\'arrivez pas à lire ce message, <a href="http://%1$s/emailing-mirror-%2$s.html?email={{email}}" target="_blank" rel="nofollow" title="Version HTML" >cliquez ici</a>, ou copiez-collez dans votre navigateur l\'url suivante : <br />http://%1$s/emailing-mirror-%s2$.html?email={{email}}<br /><br /></font>', $t_h['name'], $t_c['uuid']);
			# CNIL
			$t_c['body'] .= "\n".sprintf('<br /><font size="2">Conformément à l\'article 34 de la loi n°78-17 du 6 janvier 1978 relative à l\'informatique, aux fichiers et aux libertés, vous disposez d\'un droit d\'accès et de modification aux informations vous concernant. Si vous ne souhaitez plus recevoir de messages <a href=\"http://%s/stop-%s?email={{email}}\" target="_blank"><strong>cliquez ici</strong></a></font>', $t_h['name'], $t_c['uuid']);
			//--------
			// validate campaign
			//--------
			// check if this campaign is realy set
			$q = mysql_query(sprintf("SHOW COLUMNS FROM `users` LIKE '%s'", $t_c['uuid']), $db);
			// if no results
			if (!(bool)mysql_num_rows($q)) {
				mysql_query(sprintf("ALTER TABLE `users` ADD `%s` VARCHAR(19) NULL DEFAULT NULL COMMENT 'campaign : %s' AFTER `default`;", $t_c['uuid'], $t_c['name']), $db) or die(mysql_error($db));
				// log CRON
				$_log_cron[] = " - campagne installée dans la table users";
			}
			// optimize
			mysql_free_result($q);
			unset($q);
			//--------
			// stats
			//--------
			// start
			$stats = array(
				'fake' => 0, //
				'failed' => 0, //
				'sended' => 0, //
				'log_sends' => array(), //
				);
			//--------
			// users
			//--------
			// get users
			$where_clause_users="";
			if (!is_null($t_c['where_clause_users']) && trim($t_c['where_clause_users']!='')){
				$where_clause_users=strtolower(trim($t_c['where_clause_users']));
				if (strlen($where_clause_users)>=3 && substr($where_clause_users,0,3)=='and'){
					substr($where_clause_users,3);
				}
				$where_clause_users="(".$where_clause_users.") AND ";
			}
			if ($t_c['groups'] == '*') {
				$sql_select_users=sprintf("SELECT `id`, `firstname`, `middlename`, `surname`, `email` FROM `users` WHERE ".$where_clause_users." `deletloed` = 'no' AND `%s` IS NULL AND DATE_ADD(NOW(), INTERVAL 1 DAY) > `updated_on` ORDER BY `saved_on` DESC;", $t_c['uuid']);
			}
			else {
				$sql_select_users=sprintf("SELECT `id`, `firstname`, `middlename`, `surname`, `email` FROM `users` WHERE ".$where_clause_users." `deleted` = 'no' AND `%s` IS NULL AND DATE_ADD(NOW(), INTERVAL 1 DAY) > `updated_on` AND `group` REGEXP '(%s)' ORDER BY `saved_on` DESC;", $t_c['uuid'], $t_c['groups']);
			}
			//echo $sql_select_users.PHP_EOL;
			$q = mysql_query($sql_select_users, $db) or die($sql_select_users." ".mysql_error($db));
			
			#old# $q = mysql_query(sprintf("SELECT `id`, `group`, `firstname`, `middlename`, `surname`, `email` FROM `users` WHERE `deleted` = 'no' AND `%s` IS NULL AND DATE_ADD(NOW(), INTERVAL 60 MINUTE) > `updated_on` ORDER BY `saved_on` DESC;", $t_c['uuid']), $db);
			// if results
			if ((bool)($total_u = mysql_num_rows($q))) {
				// update status started
				mysql_query(sprintf("UPDATE `campaigns` SET `status` = 'started' WHERE `uuid` = '%s' LIMIT 1;", $t_c['uuid']), $db) or die(mysql_error($db));
				// while results
				while ($t_u = mysql_fetch_assoc($q)) {
					// only if is a valid email
					if ((bool)filter_var($t_u['email'], FILTER_VALIDATE_EMAIL)) {
						//--------
						// control limit of sends to each webmail
						//--------
						list($e_a, $e_h) = explode('@', $t_u['email'], 2);
						//echo $e_a." ".$e_h."<br>";
						// fix
						!isset($t_wm[$e_h]) and $t_wm[$e_h] = 0;
						// if limit by webmail reached
						if ($t_wm[$e_h] > $t_wl and $total_u-- > $t_h['sends_cron'] + $stats['sended']) {
							continue;
						}
						// stats
						!isset($stats['log_sends'][$e_h]) and $stats['log_sends'][$e_h] = 0;
						// set
						# fullname
						$t_u['fullname'] = $t_u['firstname'].' '.$t_u['middlename'].' '.$t_u['surname'];
						$t_u['fullname'] = ucwords($t_u['fullname']);
						$t_u['fullname'] = trim($t_u['fullname']);
						strlen($t_u['fullname']) < 4 and $t_u['fullname'] = null;
						// replace balises
						//echo "<hr>";
						//print_r($t_u);
						//echo "<hr>";
						$mail_body = $t_c['body'];
						foreach ($t_u as $k => $v) {
							$mail_body = str_replace('{{'.$k.'}}', $v, $mail_body);
						}
						unset($k, $v);
						//--------
						// mail
						//--------
						
						$mail_p = new Mailer();
						$mail_p->IsHTML(true);
						// basic
						$mail_p->SetFrom($t_c['from'], $t_c['from_name']); // sender
						$mail_p->AddTo($t_u['email'], $t_u['fullname']); // recipient
						$mail_p->setSubject($t_c['subject']); // subject
						$mail_p->MsgHTML($mail_body); // body content
						unset($mail_body);
						// optional
						!empty($t_c['reply_to']) and $mail_p->AddReplyTo($t_c['reply_to']); // reply_to
						!empty($t_c['confirm_reading_to']) and $mail_p->ConfirmReadingTo = $t_c['confirm_reading_to']; // confirm_reading_to
						!empty($t_c['alt']) and $mail_p->AltBody = $t_c['alt']; // alt
						// send
						if ($mail_p->Send()) {
							++$stats['sended'];
							// update row when sended
							mysql_query(sprintf("UPDATE `users` SET `%s` = '%s' WHERE `id` = '%d' LIMIT 1;", $t_c['uuid'], date('Y-m-d H:i:s'), $t_u['id']), $db) or die(mysql_error($db));
							// increase count of sends for this webmail
							++$t_wm[$e_h];
							++$stats['log_sends'][$e_h];
						}
						else {
							++$stats['failed'];
							// decrease count of sends for this webmail
							$t_wm[$e_h] > 0 and --$t_wm[$e_h];
							--$stats['log_sends'][$e_h];
						}
						unset($mail_p);
						// clean up
						unset($e_a, $e_h);
						
					}
					else {
						++$stats['fake'];
						// update row when fake
						mysql_query(sprintf("UPDATE `users` SET `deleted` = 'yes' WHERE `id` = '%d' LIMIT 1;", $t_u['id']), $db) or die(mysql_error($db));
					}
					// if limits sent reached
					if ($stats['sended'] >= $t_h['sends_cron'] // send by CRON
						or ($t_s['sended'] + $stats['sended']) >= $t_h['sends_day'] // sends today
						or (!empty($t_c['limit_sends']) and (int)$t_c['limit_sends'] > 0 and $stats['sended'] >= (int)$t_c['limit_sends']) // limit of sends by campaign
						) {
						// log CRON
						$_log_cron[] = " - envois stoppés car l'une des limites est atteinte : soit celle du CRON, soit celle de la journée, soit celle de la campagne";
						// break while users
						break;
					}
				}
				unset($t_u);
				// log CRON
				$_log_cron[] = sprintf(' - sended %d, failed %d, fake %d', $stats['sended'], $stats['failed'], $stats['fake']);
				// assign started_on on campaign
				if (is_null($t_c['started_on']) and (bool)$stats['sended']) {
					// update status started
					mysql_query(sprintf("UPDATE `campaigns` SET `started_on` = DATE(NOW()) WHERE `uuid` = '%s' LIMIT 1;", $t_c['uuid']), $db) or die(mysql_error($db));
				}
				// check if status campaign must be changed
				if ((!empty($t_c['valid_until']) and $t_c['valid_until'] != '0000-00-00' and str_replace('-', '', $t_c['valid_until']) < date('Ymd')) // this campaign is valid until
					or (!empty($t_c['limit_sends']) and (int)$t_c['limit_sends'] > 0 and $stats['sended'] >= (int)$t_c['limit_sends']) // limit of sends by campaign
					) {
					// send mail
					$_mail_campaign_completed = true;
				}
			}
			// else
			else {
				// check if status campaign must be changed
				if ((!empty($t_c['valid_until']) and $t_c['valid_until'] != '0000-00-00' and str_replace('-', '', $t_c['valid_until']) < date('Ymd')) // this campaign is valid until
					) {
					// send mail
					$_mail_campaign_completed = true;
				}
			}
			// optimize
			mysql_free_result($q);
			unset($q, $total_u);
			// if campaign completed
			if (isset($_mail_campaign_completed) and (bool)$_mail_campaign_completed) {
				// update status = completed, deactivated = yes
				mysql_query(sprintf("UPDATE `campaigns` SET `status` = 'completed', `deactivated` = 'yes' WHERE `uuid` = '%s' LIMIT 1;", $t_c['uuid']), $db) or die(mysql_error($db));
				// log CRON
				$_log_cron[] = " - changement de statut pour cette campagne";
				// if mail when campaign is completed
				if ($t_h['mail_when_completed'] == 'yes' and !empty($t_h['email_admin'])) {
					$mail_p = new Mailer();
					$mail_p->IsHTML(true);
					$mail_p->SetFrom('noreply@'.$t_h['name']); // sender
					$mail_p->AddTo($t_h['email_admin']); // recipient
					$mail_p->setSubject('Statut campagne "'.$t_c['name'].'" mise à jour'); // subject
					$mail_p->MsgHTML('#'.__line__.' Campagne terminée le '.date('Y-m-d H:i:s')); // body content
					$mail_p->Send();
					unset($mail_p);
				}
			}
			unset($_mail_campaign_completed);
			// if no email sent
			if (!(bool)($stats['fake'] + $stats['failed'] + $stats['sended'])) {
				// log CRON
				$_log_cron[] = " - aucun e-mail envoyé pour cette campagne pendant ce CRON";
			}
			// else
			else {
				//--------
				// stats
				//--------
				// save stats
				mysql_query(sprintf("INSERT INTO `stats` (`uuid_host`, `uuid_campaign`, `created_on`, `fake`, `failed`, `sended`, `log_sends`) VALUES ('%s', '%s', NOW(), '%d', '%d', '%d', '%s');", $t_h['uuid'], //
					$t_c['uuid'], //
					$stats['fake'], //
					$stats['failed'], //
					$stats['sended'], //
					serialize($stats['log_sends']) //
					), $db) or die(mysql_error($db));
				// add sended to stats total sended
				$t_s['sended'] += $stats['sended'];
				// limit day for this host is reached
				if ($t_s['sended'] >= $t_h['sends_day']) { // The number of emails sent today from the domain is reached
					// log CRON
					$_log_cron[] = " - le nombre de mails envoyés aujourd'hui depuis ce nom de domaine est atteint";
					// break while campaigns
					break;
				}
			}
			// log CRON
			$_log_cron[] = "~";
			// clean
			unset($stats);
		}
		unset($t_c);
		if ((bool)count($t_wm)) {
			// log CRON
			$_log_cron[] = "Classement de nombre d'envois, par nom de domaine, pendant ce CRON, toute campagne confondue :";
			// resume
			foreach ($t_wm as $a => $b) {
				$_log_cron[] = sprintf(" - %d envois vers %s ", $b, $a);
			}
			unset($a, $b);
			$_log_cron[] = "~";
		}
		// clean
		unset($t_wm, $t_wl);
		// free result
		mysql_free_result($q_lc);
		unset($q_lc);
	}
}
unset($t_s);
//--------
// run once special crons before close DB
//--------
if (file_exists('inc/cron_run_once.inc')) {
	// log CRON
	$_log_cron[] = "";
	$_log_cron[] = "Divers taches ont été lancés pendant ce CRON";
	require_once ('inc/cron_run_once.inc');
}
// close db
mysql_close($db);
//--------
// log
//--------
// fix
$_log_cron = implode("\n", $_log_cron);
$_log_cron = nl2br($_log_cron);
# if developer
(defined('WGRSTUDIO') and WGRSTUDIO) and print $_log_cron;
# if run normal

if ((!defined('WGRSTUDIO') or !WGRSTUDIO) and $t_h['log_cron'] == 'yes' and !empty($t_h['email_admin'])) {
	// mail
	$mail_p = new Mailer();
	$mail_p->IsHTML(true);
	$mail_p->SetFrom('noreply@'.$t_h['name']); // sender
	$mail_p->AddTo($t_h['email_admin']); // recipient
	#$mail_p->AddBCC('webmaster@wgrstudio.com'); // developer
	$mail_p->setSubject(sprintf('Log CRON %s %s', $t_h['name'], date('Y-m-d H:i:s'))); // subject
	$mail_p->MsgHTML($_log_cron); // body content
	$mail_p->Send();
	unset($mail_p);
}

unset($_log_cron);
// clean up
unset($t_h);
// ~EOF~
