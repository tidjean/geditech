<?php

// WGRSTUDIO



// session
#isset($_SESSION) or
@session_start();
// set
if (isset($_GET['nume'])) {
    $_SESSION['nabi'] = (bool)abs(intval($_GET['nume']))?(int)$_GET['nume']:'mob-rac-geditech';


    // stats clics affilies
    include_once('../wgrstudio/functions.inc');
    include_once ('../inc/db_sqlprive.inc');
    if (isset($db_sp)) {
        $t = array();
        $t['affilie'] = $_SESSION['nabi'];
        $t['ip'] = env('REMOTE_ADDR');
        $t['site_target'] = env("HTTP_HOST");
        $t['site_referer'] = (!is_null(env("HTTP_REFERER"))?env("HTTP_REFERER"):'acces direct');
        $t['visit_on'] = 'NOW';
        #$t['posted_on'] = '';
        $q = queryInsertRow('stats_clics_affilies', $t);
        mysql_query($q, $db_sp) or debug(mysql_error($db_sp), true);
        $_SESSION['stats_clics_affilies'] = mysql_insert_id($db_sp);
        unset($t, $q);

        mysql_close($db_sp);
        unset($db_sp);
    }

    #WGRSTUDIO and
    exit(header('Location:'.$_SERVER['SCRIPT_NAME'], true, 301));
}
// fix
isset($_SESSION['nabi']) and !is_numeric($_SESSION['nabi']) and $_SESSION['nabi'] = 'mob-rac-geditech'; #'1rachatdecredits.com';


// debug
if (WGRSTUDIO) {
    #print_r($_SERVER);
    #var_dump($_SESSION['nabi']);
}

/*

// session affiliation
include_once('inc/session_affiliation.inc');

*/


