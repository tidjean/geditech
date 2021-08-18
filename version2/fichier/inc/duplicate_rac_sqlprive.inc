<?php

// return if variable $t_duplicate_data is not set or is empty
if (!isset($t_duplicate_data) or empty($t_duplicate_data)) {
    return;
}

/**
 * SQL schema
 **/
/*
DROP TABLE IF EXISTS `backup_leads`;
CREATE TABLE IF NOT EXISTS `backup_leads` (
`id` smallint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
`host` varchar(70) NOT NULL COMMENT 'hostname',
`lead` text DEFAULT NULL COMMENT 'serialized fields',
`_created_on` datetime NOT NULL COMMENT 'created at',
`_updated_on` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE CURRENT_TIMESTAMP COMMENT 'date and time of the latest changes',
PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci ROW_FORMAT=DYNAMIC COMMENT='backup leads';

*/

// settings
$db_host = 'sqlprive-rm319-001.privatesql';
$db_user = 'all_db_rac';
$db_pass = 'pistache44';
//$db_pass = 'Azerty33150';
$db_name = 'all_db_rac';

// only if definned
if (!empty($db_host) and !empty($db_user) and !empty($db_pass) and !empty($db_name)) {

    // mysql_connection
    $db_sqlprive = mysql_connect($db_host, $db_user, $db_pass) or debug(mysql_error($db_sqlprive), true);
    (mysql_ping($db_sqlprive) and mysql_select_db($db_name, $db_sqlprive)) or debug('SQL Server - ping timeout', true);

    // utf-8
    mysql_query("SET SQL_MODE = 'REAL_AS_FLOAT,PIPES_AS_CONCAT,ANSI_QUOTES,IGNORE_SPACE';", $db_sqlprive) or debug(mysql_error($db_sqlprive));
    mysql_query("SET NAMES `utf8`;", $db_sqlprive) or debug(mysql_error($db_sqlprive));
    mysql_query("SET CHARACTER SET `utf8`;", $db_sqlprive) or debug(mysql_error($db_sqlprive));
    mysql_query("SET COLLATION_CONNECTION = 'utf8_general_ci';", $db_sqlprive) or debug(mysql_error($db_sqlprive));
    mysql_query("SET COLLATION_SERVER = 'utf8_general_ci';", $db_sqlprive) or debug(mysql_error($db_sqlprive));
    mysql_query("SET CHARACTER_SET_SERVER = 'utf8';", $db_sqlprive) or debug(mysql_error($db_sqlprive));
    mysql_query("SET CHARACTER_SET_DATABASE = 'utf8';", $db_sqlprive) or debug(mysql_error($db_sqlprive));
}

// clean up
unset($db_host, $db_user, $db_pass, $db_name);


// if db connected
if (isset($db_sqlprive)) {

    // serialize
    is_array($t_duplicate_data) and $t_duplicate_data = serialize($t_duplicate_data);

    // set
    $__t = array();
    $__t['host'] = @$_SERVER['HTTP_HOST'];
    $__t['lead'] = addslashes((string )$t_duplicate_data);
    $__t['_created_on'] = date('Y-m-d H:i:s');
    #$__t['_updated_on'] = '0000-00-00 00:00:00';

    // run query
    mysql_query(sprintf("INSERT INTO `backup_leads` (`%s`) VALUES ('%s'); ", implode('`, `', array_keys($__t)), implode("', '", array_values($__t))), $db_sqlprive) or debug(mysql_error($db_sqlprive), true);
    unset($__t);


    // close connection
    mysql_ping($db_sqlprive) and mysql_close($db_sqlprive);


    // clean up
    unset($t_duplicate_data);
    unset($db_sqlprive);
}


// debug function
if (!function_exists('debug')) {
    function debug($string = '', $exit = false) {
        if (defined('WGRSTUDIO') and WGRSTUDIO) {
            if (is_string($string))
                echo $string;
            elseif (is_array($string))
                print '<pre>'.print_r($string, true).'</pre>';
            else
                var_dump($string);
            $exit and exit(0);
        }
    }
}


// ~EOF~
