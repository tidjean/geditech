<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

include_once('../../inc/db_sqlprive.inc'); //Appel du fichier de connexion disponnible dans le dossier inc.
/*
// set
$db_host = 'sqlprive-rm319-001.privatesql';
$db_user = 'geditech';
$db_pass = 'Pthsknum24';
$db_name = 'geditech';

// only if definned
if (!empty($db_host) and !empty($db_user) and !empty($db_pass) and !empty($db_name)) {

// mysql_connection
$db_sp = mysql_connect($db_host, $db_user, $db_pass) or debug(mysql_error($db_sp));
(mysql_ping($db_sp) and mysql_select_db($db_name, $db_sp)) or exit('SQL Server - ping timeout');

// utf-8
mysql_query("SET SQL_MODE = 'REAL_AS_FLOAT,PIPES_AS_CONCAT,ANSI_QUOTES,IGNORE_SPACE';", $db_sp) or debug(mysql_error($db_sp));
mysql_query("SET NAMES `utf8`;", $db_sp) or debug(mysql_error($db_sp));
mysql_query("SET CHARACTER SET `utf8`;", $db_sp) or debug(mysql_error($db_sp));
mysql_query("SET COLLATION_CONNECTION = 'utf8_general_ci';", $db_sp) or debug(mysql_error($db_sp));
mysql_query("SET COLLATION_SERVER = 'utf8_general_ci';", $db_sp) or debug(mysql_error($db_sp));
mysql_query("SET CHARACTER_SET_SERVER = 'utf8';", $db_sp) or debug(mysql_error($db_sp));
mysql_query("SET CHARACTER_SET_DATABASE = 'utf8';", $db_sp) or debug(mysql_error($db_sp));
}

// clean up
unset($db_host, $db_user, $db_pass, $db_name);
*/
