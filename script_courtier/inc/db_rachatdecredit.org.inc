<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// set
$db_host = 'mysql4.60gp';
$db_user = 'rachatde';
$db_pass = 'bgHtzes45';
$db_name = 'rachatde';

// mysql_connection
$db_rdc = mysqli_connect($db_host,$db_user,$db_pass,$db_name) or exit('SQL Server - ping timeout');

// clean up
unset($db_host, $db_user, $db_pass, $db_name);


// -EOF-
