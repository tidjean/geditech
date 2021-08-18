<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// set
switch (HTTP_HOST):

    case 'localhost':
        $db_host = 'localhost';
        $db_user = 'root';
        $db_pass = 'password';
        $db_name = 'geditech';
        break;

    case 'www.geditech.com':
        $db_host = 'sqlprive-rm319-001.privatesql';
        $db_user = 'geditech';
        $db_pass = 'Pthsknum24';
        //hftphert44
        //pherthft34
        $db_name = 'geditech';
        break;


    default:
        $db_host = '';
        $db_user = '';
        $db_pass = '';
        $db_name = '';
endswitch;

// only if definned
if (!empty($db_host) and !empty($db_user) and !empty($db_pass) and !empty($db_name)) {

    // mysql_connection
    $db = mysqli_connect($db_host,$db_user,$db_pass,$db_name) or exit('SQL Server - ping timeout');

    // utf-8
    mysqli_query($db,"SET SQL_MODE = 'REAL_AS_FLOAT,PIPES_AS_CONCAT,ANSI_QUOTES,IGNORE_SPACE';") or debug(mysqli_error($db));
    mysqli_query($db,"SET NAMES `utf8`;") or debug(mysqli_error($db));
    mysqli_query($db,"SET CHARACTER SET `utf8`;") or debug(mysql_error($db));
    mysqli_query($db,"SET COLLATION_CONNECTION = 'utf8_general_ci';") or debug(mysqli_error($db));
    mysqli_query($db,"SET COLLATION_SERVER = 'utf8_general_ci';") or debug(mysqli_error($db));
    mysqli_query($db,"SET CHARACTER_SET_SERVER = 'utf8';") or debug(mysqli_error($db));
    mysqli_query($db,"SET CHARACTER_SET_DATABASE = 'utf8';") or debug(mysqli_error($db));
}

// clean up
unset($db_host, $db_user, $db_pass, $db_name);
