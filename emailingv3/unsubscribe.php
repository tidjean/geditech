<?php

/**
 * The contents of this file is used only in projects designed by WGR Studio.
 * Any changes in the lines above can cause errors in the functioning of the software.
 *
 * @project		Emailing v3
 * @copyright	WGR Studio & GEDITECH
 **/

/**
 * Put next 2 lines in the .htaccess file from www/root folder
 *
 * # Emailing v3
 * RewriteRule ^(stop\-([a-f0-9]{8})) emailingv3/unsubscribe.php?c_uuid=$2 [L,QSA]
 *
 **/


// check value of $_SERVER requires
(!isset($_SERVER['HTTP_HOST']) or empty($_SERVER['HTTP_HOST'])) and $_SERVER['HTTP_HOST'] = null;
is_null($_SERVER['HTTP_HOST']) and exit('Oups! The value of $_SERVER["HTTP_HOST"] is required and she can not be empty.');

// prevent hacking
(!isset($_GET['email']) or empty($_GET['email'])) and $_GET['email'] = null;
(is_null($_GET['email']) or !(bool)filter_var($_GET['email'], FILTER_VALIDATE_EMAIL)) and exit(header('Status : 404 Not Found').header('HTTP/1.1 404 Not Found'));

// set constants
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));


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


// redirect
header('Refresh:5;url=./');


/**
 * HOST
 **/
// fix $_SERVER['HTTP_HOST'] value
$_SERVER['HTTP_HOST'] = str_replace('www.', '', $_SERVER['HTTP_HOST']);

// get host settings
$q = mysql_query(sprintf("SELECT `uuid` FROM `hosts` WHERE `deactivated` = 'no' AND `connected` = 'yes' AND `name` = '%s' LIMIT 1;", $_SERVER['HTTP_HOST'])) or die(mysql_error($db));

// if no results
(bool)mysql_num_rows($q) or die("Cet hôte n'est pas impliqué dans des campagnes visant à envoyer des emails.<br />This website is not involved in campaigns to send emails.");

// fetch result
$t_h = mysql_fetch_assoc($q);

// optimize
mysql_free_result($q);
unset($q);


/**
 * CAMPAIGNS
 **/
// get campaign enabled for this host
$q = mysql_query(sprintf("SELECT * FROM `campaigns` WHERE `uuid_host` = '%s' AND `uuid` = '%s' LIMIT 1;", $t_h['uuid'], $_GET['c_uuid']), $db) or die(mysql_error($db));

// if no results
(bool)mysql_num_rows($q) or die("Nous ne trouvons pas de campagne qui envoi des mails depuis ce site.<br />We do not find campaign that sends emails from this website.");

// fetch result
$t_c = mysql_fetch_assoc($q);

// optimize
mysql_free_result($q);
unset($q);


// check if this campaign is realy set
$q = mysql_query(sprintf("SHOW COLUMNS FROM `users` LIKE '%s'", $t_c['uuid']), $db);

// if no results
(bool)mysql_num_rows($q) or die("Notre système ne vous a pas envoyé des mails.<br />Our system has not sent to you any emails.");

// optimize
mysql_free_result($q);
unset($q);


/**
 * users
 **/
// get user
//-------------------------------------------------------modification 2016-01-27--------------------------------------------------------------------------------------------
//modification de la requete de selection du id users en fonction du groupe d'envoi
//ancienne requete
//$q = mysql_query(sprintf("SELECT `id` FROM `users` WHERE `deleted` = 'no' AND `%s` != 'unsubscribed' AND `email` = '%s' LIMIT 1;", $t_c['uuid'], $_GET['email']));
//nouvelle requete
$sql_groups="SELECT groups FROM campaigns WHERE uuid='".$t_c['uuid']."'";
$res_groups=mysql_query($sql_groups);
$r_g = mysql_fetch_assoc($res_groups);
$sql=sprintf("SELECT  `users`.`id` 
			FROM  `users` 
			INNER JOIN  `campaigns` ON  `users`.`group` LIKE '%s%%'
			WHERE `email` =  '%s'
				AND  `users`.`deleted` =  'no'
			LIMIT 0,1;",
			$r_g['groups'],$_GET['email']);
//echo $sql."<br>";
$q=mysql_query($sql);
//---------------------------------------fin modification----------------------------------------------------------------
// if results
(bool)mysql_num_rows($q) or die("Votre adresse e-mail ne figure pas dans notre base de données et vous ne recevez pas nos newsletters.<br />Your email address is not listed in our database and you do not receive our emails.");

// fetch
$t_u = mysql_fetch_assoc($q);

// optimize
mysql_free_result($q);
unset($q);

// update row unsubscribed
//----------------------------------modification 2016-01-27-------------------------------------------------------------
//modification de la requette de suprresion du compte client en le mettant a deleted ='yes';
//ancienne requete
//mysql_query(sprintf("UPDATE `users` SET  `%s` = 'unsubscribed' WHERE `id` = '%d' LIMIT 1;", $t_c['uuid'], $t_u['id']), $db) or die(mysql_error($db));
//nouvelle requete
$sql_update=sprintf("UPDATE `users` SET `users`.`deleted` =  'yes', `%s` = 'unsubscribed' WHERE `email`= '%s' AND `group` LIKE '%s%%';", $t_c['uuid'],$_GET['email'],$r_g['groups']);
mysql_query($sql_update, $db) or die(mysql_error($db));
//---------------------------------------fin modification----------------------------------------------------------------
(bool)mysql_affected_rows($db) and print ("Maintenant, votre e-mail est désabonné de nos newsletters.<br />Now your email is unsubscribed from our newsletters.");

// clean user
unset($t_u);

// clean campaign
unset($t_c);

// clean host
unset($t_h);


// close db
mysql_close($db);


// ~EOF~
