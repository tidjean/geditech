#!/usr/local/bin/php.ORIG.5_2
<?php

/**
 * @software Script Courtier
 * @version v2
 * @date 2013-02-01
 * @description distribution leads RAC
 * @developpeur 
 * @proprietaire SARL GEDITECH
 **/


// start php
ob_start();

// check value of $_SERVER requires
(!isset($_SERVER['HTTP_HOST']) or empty($_SERVER['HTTP_HOST'])) and $_SERVER['HTTP_HOST'] = null;
$_SERVER['HOME'] = (!isset($_SERVER['HOME']) or empty($_SERVER['HOME']))?null:basename($_SERVER['HOME']);
is_null($_SERVER['HTTP_HOST']) and is_null($_SERVER['HOME']) and exit('#'.__line__.' Oups! The value of $_SERVER["HTTP_HOST"] or $_SERVER["HOME"] is required and she can not be empty.');


// Constants start time and memory usage
define('FILE_START_TIME', microtime(true));
define('FILE_START_MEMORY', memory_get_usage());


// set constants
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
define('DS', DIRECTORY_SEPARATOR);
define('CMS_ROOT', '.'.DS);

// Set the full path to the docroot
define('PATH_ROOT', (defined('__DIR__')?__dir__:dirname(realpath(__file__))).DS);

// If the front controller is a symlink, change to the real path root
is_link(PATH_ROOT) and chdir(dirname(realpath(__file__)));


// incluse basic inc
require_once ('../inc/initializing.inc');
require_once ('../inc/functions.inc');


// HTML URI constants
define('HTTP_HOST', 'www.geditech.com');
define('HTTP_PROTOCOL', 'http://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');


// Check if this request is released by ADMIN
//define('IS_MANUAL', (isset($_GET['run_mode']) and $_GET['run_mode'] == 'manual'));
define('IS_MANUAL');

// only if Internet
if (!defined('WGRSTUDIO') or !WGRSTUDIO) {
    // Check if this request is released by OVH CRON
    define('IS_CRON', (isset($_SERVER['CRON_ID']) and !empty($_SERVER['CRON_ID'])));

    // check again
    IS_CRON or IS_MANUAL or exit('#'.__line__.' Cron not allowed on this hostname.');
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


// check again
(defined('WGRSTUDIO') and is_bool(WGRSTUDIO)) or define('WGRSTUDIO', false);


// connect to db
# geditech
include_once ('./inc/db_sqlprive.inc');
(isset($db) and mysql_ping($db)) or exit('No connection to SQL Prive');
# rachatdecredit.org
include_once ('./inc/db_rachatdecredit.org.inc');
(isset($db_rdc) and mysql_ping($db_rdc)) or exit('No connection to SQL RDC');


// classes
# mailer
require_once ('../inc/lib.mailer.inc');


// log
$_log = array();
$_log[] = "lancement fichier ".INDEX."";


// predefine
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
#$__['Y-m-d -1d'] = date('Y-m-d', strtotime('yesterday'));
#debug($__);
//**************************************************************************************************************************************
//-----------------------------------------------2015-03-05-----------------------------------------------------
//update max_sales (table sc_leads_4sale) pour gérer le cas de leads envoyés au client mais non vendus.
if (!file_exists('./include_cron_update_max_sales.php')) echo 'le fichier include_cron_update_max_sales.php n existe pas<hr>';
else include_once('./include_cron_update_max_sales.php');
//-----------------------------------------------fin modification-----------------------------------------------
//**************************************************************************************************************************************
// ini
$t_i = array();
# sql
$q = "SELECT `key`, IF(`key` = 'strftime_day', DATE_FORMAT(CURDATE(), '%a'), `value`) as `value` FROM `sc_settings` ORDER BY `key`";
#debug($q, true);
# run
$q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);
# if results
if ((bool)mysql_num_rows($q)) {
    // process
    while ($t = mysql_fetch_assoc($q)) {
        $t_i[$t['key']] = $t['value'];
    }
    unset($t);

    // log
    $_log[] = "#".__line__." récupération des paramètres du logiciel";
}
# optimize
is_resource($q) and mysql_free_result($q);
unset($q);

// fix $t_i
# run_loop
(isset($t_i['run_loop']) and is_numeric($t_i['run_loop']) and $t_i['run_loop'] > 30) or $t_i['run_loop'] = null;
# leads_sales_limit
(empty($t_i['leads_sales_limit']) or !is_numeric($t_i['leads_sales_limit'])) and $t_i['leads_sales_limit'] = 1;
# prevent hacking
unset($t_i['admin_username'], $t_i['admin_password']);
#debug($t_i, true);


// run only once
if (array_key_exists('run_on_host', $t_i)) {
    if (empty($t_i['run_on_host']) or empty($t_i['datetime_last_cron']) or !is_numeric($t_i['datetime_last_cron']) or $__['YmdHis'] > ($t_i['datetime_last_cron'] + 60)) {
        // set run_on_host
        mysql_query(sprintf("UPDATE `sc_settings` SET `value` = '%s' WHERE `key` = 'run_on_host' LIMIT 1", HTTP_HOST), $db) or debug('#'.__line__.' '.mysql_error($db), true);
        // set datetime_last_cron
        #mysql_query("UPDATE `sc_settings` SET `value` = DATE_FORMAT(NOW(), '%Y%m%d%H%i%s') WHERE `key` = 'datetime_last_cron' LIMIT 1", $db) or debug('#'.__line__.' '.mysql_error($db), true);
    }
    else {
        debug('#'.__line__.' Traitement en cours lancé depuis '.$t_i['run_on_host'].' à '.$t_i['datetime_last_cron'].'. Patientez un instant ou <a href="'.INDEX.'">actualisez</a>.');
        header('Refresh:30;url='.INDEX, true, 404);
        return;
    }
}

// alert bug
if ($t_i['send_mail_alert_cron'] == 'yes') {
    # if counter_alert_cron more that 1
    if (!empty($t_i['counter_alert_cron']) and $t_i['counter_alert_cron'] < '3') {

        // sent mail alert
        file_exists('./inc/send_mail_alert.inc') and include_once ('./inc/send_mail_alert.inc');

        // increment counter_alert_cron
        mysql_query("UPDATE `sc_settings` SET `value` = (`value` + 1) WHERE `key` = 'counter_alert_cron' LIMIT 1", $db) or debug('#'.__line__.' '.mysql_error($db), true);
    }
}
else {
    // set send_mail_alert_cron
    mysql_query("UPDATE `sc_settings` SET `value` = 'yes' WHERE `key` = 'send_mail_alert_cron' LIMIT 1", $db) or debug('#'.__line__.' '.mysql_error($db), true);
}


// if cron run rarely
if ($__['YmdHis'] > ($t_i['datetime_last_cron'] + (60 * 30))) {

    // sent mail alert
    file_exists('./inc/send_mail_alert.inc') and include_once ('./inc/send_mail_alert.inc');
}


// flush
flush();


/**
 * première grande boucle
 **/

// leads standard query
$ql_ = "
    SELECT
            `ident` as `#`,

            `nom_emprunteur` as `e_nom`,
            `prenom_emprunteur` as `e_prenom`,
            IF(`date_naissance_emprunteur` != '0000-00-00', DATE_FORMAT(`date_naissance_emprunteur`, '%Y-%m-%d'), NULL) as `e_dob`,
            `profession_emprunteur` as `e_profession`,
            `anciennete_emprunteur` as `e_anciennete`,
            `type_contrat_emprunteur` as `e_contrat`,
            `Revenus_nets_imposables` as `e_revenus`,

            `nom_coemprunteur` as `c_nom`,
            `prenom_coemprunteur` as `c_prenom`,
            IF(`date_naissance_coemprunteur` != '0000-00-00', DATE_FORMAT(`date_naissance_coemprunteur`, '%Y-%m-%d'), NULL) as `c_dob`,
            `profession_coemprunteur` as `c_profession`,
            `anciennete_coemprunteur` as `c_anciennete`,
            `type_contrat_coemprunteur` as `c_contrat`,
            `Revenus_nets_imposables2` as `c_revenus`,

            `adresse` as `adresse`,
            `code_postal` as `cp`,
            `ville` as `ville`,
            `portable` as `tel_gsm`,
            `telephone` as `tel_fix`,
            `email` as `email`,

            `situation_famille` as `etat_civil`,
            `nombre_enfants` as `nb_enf`,
            `age_enfants` as `age_enf`,

            `revenus_fonciers` as `rev_fonciers`,
            `caf_parent` as `rev_caf`,
            `APL` as `rev_apl`,
            `pension_alimentaire_percue` as `rev_pens_alim`,
            `autres_revenus` as `rev_autre`,
            `nature_autres_revenus` as `rev_autre_nature`,

            `Logement` as `logement`,
            `bien_immo` as `valeur_immo`,
            `loyer` as `loyer`,

            `pension_alimentaire_versee` as `dep_pens_alim`,

            `total_solde_pret_immo_rachete` as `immo_crd`,
            `montant_mensualite_pret_immo` as `immo_mens`,
            `total_solde_pret_conso_racheter` as `conso_crd`,
            `total_mensuel_pret` as `conso_mens`,

            `montant_decouvert` as `dettes_banque`,
            `montant_autres_dettes` as `dettes_autres`,
            `Nature_dettes` as `dettes_nature`,

            `montant_investissement` as `tresorerie`,
            `rachat_credit` as `rac_effectue`,
            `moyen_connu` as `ficp`,
            `autres` as `ib`,
            TRIM(CONCAT(`motif`, ' ', `commentaire`)) as `commentaires`,

            DATE_FORMAT(`date`, '%Y-%m-%d') as `date`,
            `ip` as `ip`,
            `num` as `site_provenance`

      FROM `dossier`

     WHERE `ident` > '%__ident__%'
       AND CASE
                WHEN (DATE_FORMAT('%__Y-m-d%', '%a') IN ('Mon', 'Lun')) THEN `date` >= DATE_FORMAT(DATE_SUB('%__Y-m-d%', INTERVAL 3 DAY), '%y%m%d')
                ELSE `date` > DATE_FORMAT(DATE_SUB('%__Y-m-d%', INTERVAL 1 DAY), '%y%m%d')
            END
       AND `traitement` NOT LIKE '%|mail_rac_marc%'

  ORDER BY `ident`

     LIMIT 1
    ";
#debug($ql_, true);


// predefine
# set default value of first ident
$_ident = 1;
# limit import procedure to prevent timeout
$_i = 100;


// check last ident processed
$qlp = "SELECT MAX(`ident`) as `ident` FROM `sc_leads_processed` /*WHERE `result` = 'accepted'*/";
# run query
$qlp = mysql_query($qlp, $db) or debug('#'.__line__.' '.mysql_error($db), true);
# if results
if ((bool)mysql_num_rows($qlp)) {
    $qlp = mysql_fetch_assoc($qlp);
    $_ident = $qlp['ident'];

    // log
    $_log[] = "#".__line__." récupération dernier `dossier`.`ident` traité";
}
# optimize
is_resource($qlp) and mysql_free_result($qlp);
unset($qlp);


// while
while ( // process
    $ql = mysql_query(strtr($ql_, array('%__ident__%' => $_ident, '%__Y-m-d%' => $__['Y-m-d'])), $db_rdc) // run query
    and (bool)mysql_num_rows($ql) // if results
    and $l = mysql_fetch_assoc($ql) // fetch array
    ) {

    // first set this ident
    $_ident = $l['#'];


    // check if this ident is not already processed
    $qlp = sprintf("SELECT `id` FROM `sc_leads_processed` WHERE `ident` = '%d' LIMIT 1", $l['#']);
    #debug($qlp, true);
    # run query
    $qlp = mysql_query($qlp, $db) or debug('#'.__line__.' '.mysql_error($db), true);
    # if results
    if (!(bool)mysql_num_rows($qlp)) {
        mysql_query(sprintf("INSERT HIGH_PRIORITY INTO `sc_leads_processed` (`ident`, `site_provenance`,`processed_on`, `result`) VALUES ('%d', '%s', '%s', 'accepted')", $l['#'], $l['site_provenance'], $__['Y-m-d H:i:s']), $db) or debug('#'.__line__.' '.mysql_error($db), true);
        $_id_processed = mysql_insert_id($db);
    }
    else {
        #debug(mysql_fetch_assoc($qlp));
        continue;
    }
    # optimize
    is_resource($qlp) and mysql_free_result($qlp);
    unset($qlp);

    #debug($l);

    // humanize
    # double stripcslashes
    $l = array_map('stripcslashes', array_map('stripcslashes', $l));
    # double stripslashes
    $l = array_map('stripslashes', array_map('stripslashes', $l));
    # utf8_encode
    $l = array_map('fix_utf8_encode', $l);
    # lower
    $l = array_map('_strtolower', $l);


    // fix email
    $l['email'] = preg_replace('~([\ ]{1,})~is', '', $l['email']);


    // webmail_corrections
    if (false !== strpos($l['email'], '@')) {
        # query string
        $qwc = sprintf("SELECT `from`, `to` FROM `sc_webmail_corrections` WHERE `from` = '%s' AND `deactivated` != 'yes' LIMIT 1", substr($l['email'], 1 + strpos($l['email'], '@')));
        # run query
        $qwc = mysql_query($qwc, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)mysql_num_rows($qwc)) {
            # fetch
            $r = mysql_fetch_assoc($qwc);
            # replace
            $l['email'] = str_replace('@'.$r['from'], '@'.$r['to'], $l['email']);
            # clean up
            unset($r);
        }
        # optimize
        is_resource($qwc) and mysql_free_result($qwc);
        unset($qwc);
    }


    // if fake
    if (!(bool)filter_var($l['email'], FILTER_VALIDATE_EMAIL)) {
        if (isset($_id_processed)) {
            mysql_query(sprintf("UPDATE `sc_leads_processed` SET `result` = 'fake', `processed_on` = '%s', `comments` = 'email' WHERE `id` = '%d' LIMIT 1", $__['Y-m-d H:i:s'], $_id_processed), $db) or debug('#'.__line__.' '.mysql_error($db), true);
            unset($_id_processed);
        }
        #debug($l);

        // skip this ident
        continue;
    }


    // check doubloon by email
    if ($t_i['doublon_time_lead'] > 0) {
        # query string
        $qcde = sprintf("SELECT `id` FROM `sc_leads_4sale` WHERE DATE(`created_on`) > DATE_SUB('%s', INTERVAL %d MONTH) AND `email` = '%s' AND `exclusif` != 'yes' LIMIT 1", $__['Y-m-d'], $t_i['doublon_time_lead'], $l['email']);
        #debug($qcde);
        # run query
        $qcde = mysql_query($qcde, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)mysql_num_rows($qcde)) {
            if (isset($_id_processed)) {
                mysql_query(sprintf("UPDATE `sc_leads_processed` SET `result` = 'doubloon', `processed_on` = '%s', `comments` = 'email' WHERE `id` = '%d' LIMIT 1", $__['Y-m-d H:i:s'], $_id_processed), $db) or debug('#'.__line__.' '.mysql_error($db), true);
                unset($_id_processed);
            }
            # optimize
            is_resource($qcde) and mysql_free_result($qcde);
            unset($qcde);

            // next lead
            continue;
        }
        # optimize
        is_resource($qcde) and mysql_free_result($qcde);
        unset($qcde);
    }


    // fix
    // tel_gsm & tel_fix
	//indicatif france +33
    $l['tel_gsm'] = preg_replace('/\D+/', '', $l['tel_gsm']);//on supprime tous les carcteres qui ne sont pas des chiffres (espace, +)
    $l['tel_gsm'] = substr($l['tel_gsm'], -10);//on recupere les 10 derniers caracteres du numero de telphone
    $l['tel_fix'] = preg_replace('/\D+/', '', $l['tel_fix']);//on supprime tous les carcteres qui ne sont pas des chiffres (espace, +)
    $l['tel_fix'] = substr($l['tel_fix'], -10);//on recupere les 10 derniers caracteres du numero de telphone
    if (strlen($l['tel_gsm'])==10 && substr($l['tel_gsm'],0,1)=='3'){//si le telephone contient 10 chiffres et qu'il commence par 3 on remplace le premier chiffre par 0
		$l['tel_gsm'] = '0'.substr($l['tel_gsm'], 1,9);
	}
	if (strlen($l['tel_fix'])==10 && substr($l['tel_fix'], 0, 1)=='3'){//si le telephone contient 10 chiffres et qu'il commence par 3 on remplace le premier chiffre par 0
		$l['tel_fix'] = '0'.substr($l['tel_fix'], 1,9);
	}
	$l['tel_gsm_'] = $l['tel_gsm'];
    $l['tel_fix_'] = $l['tel_fix'];
    $l['tel_gsm'] = '';
	//si un numero commence par 06 ou 07 suivi de 8 chiffres c'est un gsm
    if ((bool)preg_match('/^(0[67]\d{8})$/', $l['tel_gsm_'])) {
        $l['tel_gsm'] = $l['tel_gsm_'];
    }
    elseif ((bool)preg_match('/^(0[67]\d{8})$/', $l['tel_fix_'])) {
        $l['tel_gsm'] = $l['tel_fix_'];
    }
    $l['tel_fix'] = '';
	//si un numero commence par 01 ou 02 ou 03 ou 04 ou 05 ou 08 ou 09 suivi de 8 chiffres c'est un numero fixe
    if ((bool)preg_match('/^(0[1-589]\d{8})$/', $l['tel_fix_'])) {
        $l['tel_fix'] = $l['tel_fix_'];
    }
    elseif ((bool)preg_match('/^(0[1-589]\d{8})$/', $l['tel_gsm_'])) {
        $l['tel_fix'] = $l['tel_gsm_'];
    }
    unset($l['tel_gsm_'], $l['tel_fix_']);

    // fake phone numbers
    $l['tel_fix'] = preg_replace('~^(0[1-589]23456789|(0[1-589]){5}|([01]|[02]|[03]|[04]|[05]|[08]|[09]){5}|0[1-589](0{8}|1{8}|2{8}|3{8}|4{8}|5{8}|6{8}|7{8}|8{8}|9{8}))$~', '', $l['tel_fix']);
    $l['tel_gsm'] = preg_replace('~^(0[67]12345678|(0[67]){5}|([06]|[07]){5}|0[67]{9}|0[67](0{8}|1{8}|2{8}|3{8}|4{8}|5{8}|6{8}|7{8}|8{8}|9{8}))$~', '', $l['tel_gsm']);


    // check for unsaleable leads
    # phone
    if (empty($l['tel_fix']) and empty($l['tel_gsm'])) {
        if (isset($_id_processed)) {
            mysql_query(sprintf("UPDATE `sc_leads_processed` SET `result` = 'empty', `processed_on` = '%s', `comments` = 'telephone' WHERE `id` = '%d' LIMIT 1", $__['Y-m-d H:i:s'], $_id_processed), $db) or debug('#'.__line__.' '.mysql_error($db), true);
            unset($_id_processed);
        }
        #debug($l);

        // skip this ident
        continue;
    }
    # CRD
    if (empty($l['immo_crd']) and empty($l['conso_crd'])) {
        if (isset($_id_processed)) {
            mysql_query(sprintf("UPDATE `sc_leads_processed` SET `result` = 'ignore', `processed_on` = '%s', `comments` = 'crd' WHERE `id` = '%d' LIMIT 1", $__['Y-m-d H:i:s'], $_id_processed), $db) or debug('#'.__line__.' '.mysql_error($db), true);
            unset($_id_processed);
        }
        #debug($l);

        // skip this ident
        # ce genre de leads peut être vendu
        ###_continue;
    }


    // check doubloon by telephone
    if ($t_i['doublon_time_lead'] > 0) {
        # query string
        $qcdt = sprintf("
        SELECT `id`
          FROM `sc_leads_4sale`
         WHERE DATE(`created_on`) > DATE_SUB('%1\$s', INTERVAL %1\$d MONTH)
           AND (
                    (`tel_fix` IS NOT NULL AND `tel_fix` = '%2\$s' AND LENGTH(`tel_fix`) = 10)
                 OR (`tel_gsm` IS NOT NULL AND `tel_gsm` = '%3\$s' AND LENGTH(`tel_gsm`) = 10)
                )
           AND `exclusif` != 'yes'
         LIMIT 1
            ", //
            $__['Y-m-d'], //
            $l['tel_fix'], //
            $l['tel_gsm'], //
            $t_i['doublon_time_lead'] //
            );
        #debug($qcdt);
        # run query
        $qcdt = mysql_query($qcdt, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)mysql_num_rows($qcdt)) {
            if (isset($_id_processed)) {
                mysql_query(sprintf("UPDATE `sc_leads_processed` SET `result` = 'doubloon', `processed_on` = '%s', `comments` = 'telephone' WHERE `id` = '%d' LIMIT 1", $__['Y-m-d H:i:s'], $_id_processed), $db) or debug('#'.__line__.' '.mysql_error($db), true);
                unset($_id_processed);
            }
            # optimize
            is_resource($qcdt) and mysql_free_result($qcdt);
            unset($qcdt);

            #debug($l);

            // skip this ident
            continue;
        }
        # optimize
        is_resource($qcdt) and mysql_free_result($qcdt);
        unset($qcdt);
    }


    # fix
    $l['e_nom'] = str_replace(' '.$l['e_prenom'], '', $l['e_nom']);
    $l['e_nom'] = remove_accents($l['e_nom']);
    $l['e_prenom'] = remove_accents($l['e_prenom']);

    $l['c_nom'] = str_replace(' '.$l['c_prenom'], '', $l['c_nom']);
    $l['c_nom'] = remove_accents($l['c_nom']);
    $l['c_prenom'] = remove_accents($l['c_prenom']);

    empty($l['adresse']) or $l['adresse'] = preg_replace("~([\ ]{1,})~is", ' ', preg_replace("~(\n|\r|\t|\s|[\;\ \-]{1,})~is", ' ', $l['adresse']));
	
    //empty($l['tresorerie']) or ($l['tresorerie'] = str_ireplace('o', '0', $l['tresorerie']) and $l['tresorerie'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['tresorerie']), 0, '', ''));
	$l['tresorerie']=convert_rdc_data_to_int($l['tresorerie']);
    //empty($l['immo_crd']) or ($l['immo_crd'] = str_ireplace('o', '0', $l['immo_crd']) and $l['immo_crd'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['immo_crd']), 0, '', ''));
    $l['immo_crd']=convert_rdc_data_to_int($l['immo_crd']);
	//empty($l['immo_mens']) or ($l['immo_mens'] = str_ireplace('o', '0', $l['immo_mens']) and $l['immo_mens'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['immo_mens']), 0, '', ''));
    $l['immo_mens']=convert_rdc_data_to_int($l['immo_mens']);
	$l['immo_mens'] == '' and $l['immo_crd'] != '' and $l['immo_mens'] = '111';
    //empty($l['conso_crd']) or ($l['conso_crd'] = str_ireplace('o', '0', $l['conso_crd']) and $l['conso_crd'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['conso_crd']), 0, '', ''));
    $l['conso_crd']=convert_rdc_data_to_int($l['conso_crd']);
	//empty($l['conso_mens']) or ($l['conso_mens'] = str_ireplace('o', '0', $l['conso_mens']) and $l['conso_mens'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['conso_mens']), 0, '', ''));
    $l['conso_mens']=convert_rdc_data_to_int($l['conso_mens']);
	$l['conso_mens'] == '' and $l['conso_crd'] != '' and $l['conso_mens'] = '111';
    //empty($l['valeur_immo']) or ($l['valeur_immo'] = str_ireplace('o', '0', $l['valeur_immo']) and $l['valeur_immo'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['valeur_immo']), 0, '', ''));
    $l['valeur_immo']=convert_rdc_data_to_int($l['valeur_immo']);
	//empty($l['loyer']) or ($l['loyer'] = str_ireplace('o', '0', $l['loyer']) and $l['loyer'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['loyer']), 0, '', ''));
	$l['loyer']=convert_rdc_data_to_int($l['loyer']);
    //empty($l['rev_caf']) or ($l['rev_caf'] = str_ireplace('o', '0', $l['rev_caf']) and $l['rev_caf'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['rev_caf']), 0, '', ''));
	$l['rev_caf']=convert_rdc_data_to_int($l['rev_caf']);
    //empty($l['rev_fonciers']) or ($l['rev_fonciers'] = str_ireplace('o', '0', $l['rev_fonciers']) and $l['rev_fonciers'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['rev_fonciers']), 0, '', ''));
	$l['rev_fonciers']=convert_rdc_data_to_int($l['rev_fonciers']);
    //empty($l['rev_apl']) or ($l['rev_apl'] = str_ireplace('o', '0', $l['rev_apl']) and $l['rev_apl'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['rev_apl']), 0, '', ''));
	$l['rev_apl']=convert_rdc_data_to_int($l['rev_apl']);
    //empty($l['rev_pens_alim']) or ($l['rev_pens_alim'] = str_ireplace('o', '0', $l['rev_pens_alim']) and $l['rev_pens_alim'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['rev_pens_alim']), 0, '', ''));
	$l['rev_pens_alim']=convert_rdc_data_to_int($l['rev_pens_alim']);
    //empty($l['rev_autre']) or ($l['rev_autre'] = str_ireplace('o', '0', $l['rev_autre']) and $l['rev_autre'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['rev_autre']), 0, '', ''));
	$l['rev_autre']=convert_rdc_data_to_int($l['rev_autre']);
    $l['nb_enf'] = preg_replace('/\D+/', '', $l['nb_enf']);
    !in_array($l['nb_enf'], range(0, 9)) and $l['nb_enf'] = 0;
    //empty($l['dep_pens_alim']) or ($l['dep_pens_alim'] = str_ireplace('o', '0', $l['dep_pens_alim']) and $l['dep_pens_alim'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['dep_pens_alim']), 0, '', ''));
	$l['dep_pens_alim']=convert_rdc_data_to_int($l['dep_pens_alim']);
    //empty($l['dettes_banque']) or ($l['dettes_banque'] = str_ireplace('o', '0', $l['dettes_banque']) and $l['dettes_banque'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['dettes_banque']), 0, '', ''));
	$l['dettes_banque']=convert_rdc_data_to_int($l['dettes_banque']);
    //empty($l['dettes_nature']) or $l['dettes_nature'] = preg_replace("~([\ ]{1,})~is", ' ', preg_replace("~(\n|\r|\t|\s|[\;\ \-]{1,})~is", ' ', $l['dettes_nature']));
	$l['dettes_nature']=convert_rdc_data_to_int($l['dettes_nature']);
    $l['cp'] = preg_replace('/\D+/', '', $l['cp']);
    !empty($l['cp']) and (string )$l['cp'] != '99' and strlen($l['cp']) < 5 and $l['cp'] = str_pad($l['cp'], 5, '0', STR_PAD_LEFT);
	
    //empty($l['e_revenus']) or ($l['e_revenus'] = str_ireplace('o', '0', $l['e_revenus']) and $l['e_revenus'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['e_revenus']), 0, '', ''));
	$l['e_revenus']=convert_rdc_data_to_int($l['e_revenus']);
    //empty($l['c_revenus']) or ($l['c_revenus'] = str_ireplace('o', '0', $l['c_revenus']) and $l['c_revenus'] = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $l['c_revenus']), 0, '', ''));
	$l['c_revenus']=convert_rdc_data_to_int($l['c_revenus']);
    
	$l['commentaires'] = preg_replace("~([\ ]{1,})~is", ' ', preg_replace("~(\n|\r|\t|\s|[\;\ ]{1,})~is", ' ', $l['commentaires']));
    strlen($l['commentaires']) < 4 and $l['commentaires'] = '';

    (in_array($l['ficp'], array('oui', '1')) and $l['ficp'] = 'yes') or (in_array($l['ficp'], array('non', '0')) and $l['ficp'] = 'no');

    (in_array($l['ib'], array('oui', '1')) and $l['ib'] = 'yes') or (in_array($l['ib'], array('non', '0')) and $l['ib'] = 'no');

    if (false !== strpos($l['site_provenance'], '.')) {
        $t = array();
        // pregmatch
        preg_match('~^((?P<scheme>[^:/?#]+):(//))?((\\3|//)?(?:(?P<user>[^:]+):(?P<pass>[^@]+)@)?(?P<host>[^/?:#]*))(:(?P<port>\\d+))?(?P<path>[^?#]*)(\\?(?P<query>[^#]*))?(#(?P<fragment>.*))?~u', $l['site_provenance'], $t);
        // get
        empty($t['host']) or $l['site_provenance'] = $t['host'];
        unset($t);
    }

    (empty($l['e_dob']) and !empty($l['c_dob'])) and $l['e_dob'] = $l['c_dob'];
    //TODO: must be changed the regexp pattern if current year >= 2020
    (empty($l['e_dob']) or !(bool)preg_match('~^(19[3-9])\d{1}[\-](0?[1-9]|1[0-2])[\-](0?[1-9]|[12][0-9]|3[01])$~', $l['e_dob'])) and $l['e_dob'] = '1970-01-01';
    empty($l['c_dob']) or (bool)preg_match('~^(19[3-9])\d{1}[\-](0?[1-9]|1[0-2])[\-](0?[1-9]|[12][0-9]|3[01])$~', $l['c_dob']) or $l['c_dob'] = '1980-01-01';


    # clear
    foreach ($l as $a => $b) {
        $l[$a] = (in_array((string )$b, array('0', '0 0'))?'':(string )$b);
    }
    unset($a, $b);


    // predefined
    $l['max_sales'] = ($t_i['leads_sales_limit'] == 'auto')?'5':$t_i['leads_sales_limit'];
    $t_i['force_sales_limit'] == 'yes' and $l['max_sales'] += 2;
    $l['total_points'] = '0';
    $l['site_provenance'] = '_'.$l['site_provenance'];


    // (optimized) check standard filters
    $qfs = "SELECT `field`, `operator`, `value`, `do`, `comments`, NULL as `error` FROM `sc_filtres_standard` WHERE `do` = 'ignore' AND (`value` IS NOT NULL OR `value` != '') AND `deactivated` != 'yes'";
    # run query
    $qfs = mysql_query($qfs, $db) or debug('#'.__line__.' '.mysql_error($db), true);

    # if results
    if ((bool)mysql_num_rows($qfs)) {
        // log filtre standard
        $fs_error = false;
        $fs_comments = '';
        // process
        while ($r = mysql_fetch_assoc($qfs)) {
            if ($r['operator'] == '>' and $l[$r['field']] > $r['value']) {
                $r['error'] = true;
            }
            elseif ($r['operator'] == '=' and (string )$l[$r['field']] == (string )$r['value']) {
                $r['error'] = true;
            }
            elseif ($r['operator'] == '<' and $l[$r['field']] < $r['value']) {
                $r['error'] = true;
            }
            elseif ($r['operator'] == '!=' and (string )$l[$r['field']] != (string )$r['value']) {
                $r['error'] = true;
            }
            elseif ($r['operator'] == 'REGEXP' and (bool)preg_match('~'.$r['value'].'~i', (string )$l[$r['field']])) {
                $r['error'] = true;
            }
            elseif ($r['operator'] == 'NOT REGEXP' and !(bool)preg_match('~'.$r['value'].'~i', (string )$l[$r['field']])) {
                $r['error'] = true;
            }
            elseif ($r['operator'] == 'LIKE' and stripos((string )$l[$r['field']], (string )$r['value']) !== false) {
                $r['error'] = true;
            }
            elseif ($r['operator'] == 'NOT LIKE' and stripos((string )$l[$r['field']], (string )$r['value']) === false) {
                $r['error'] = true;
            }

            # if error
            if (!is_null($r['error'])) {
                $fs_error = true;
                $fs_comments .= $r['comments'].PHP_EOL;
            }
        }
        unset($r);

        // if error finded
        if ((bool)$fs_error) {
            if (isset($_id_processed)) {
                # fix
                $fs_comments = rtrim($fs_comments, PHP_EOL);
                $fs_comments = addslashes($fs_comments);

                mysql_query(sprintf("UPDATE `sc_leads_processed` SET `result` = 'ignore', `processed_on` = '%s', `comments` = '%s' WHERE `id` = '%d' LIMIT 1", $__['Y-m-d H:i:s'], $fs_comments, $_id_processed), $db) or debug('#'.__line__.' '.mysql_error($db), true);
                unset($_id_processed);
            }

            // clean up
            unset($fs_error, $fs_comments);

            #debug($l);

            // skip this ident
            continue;
        }

        // clean up
        unset($fs_error, $fs_comments);
    }
    # optimize
    is_resource($qfs) and mysql_free_result($qfs);
    unset($qfs);


    // if leads_sales_limit == auto
    if ($t_i['leads_sales_limit'] == 'auto') {
        # query string
        $qlsl = sprintf("SELECT `limit_sales` FROM `sc_leads_sales_limit` WHERE `deactivated` != 'yes' AND (`points_max` >= '%1\$d' AND `points_min` <= '%1\$d') ORDER BY `points_max` DESC LIMIT 1", $l['total_points']);
        #debug($qlsl);
        # run query
        $qlsl = mysql_query($qlsl, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)mysql_num_rows($qlsl)) {
            # fetch
            $r = mysql_fetch_assoc($qlsl);
            # set
            if ($l['max_sales'] <= $r['limit_sales']) {
                $l['max_sales'] = $r['limit_sales'];
                // if force_sales_limit
                $t_i['force_sales_limit'] == 'yes' and $l['max_sales'] += 2;
            }
            # clean
            unset($r);
        }
        # optimize
        is_resource($qlsl) and mysql_free_result($qlsl);
        unset($qlsl);
    }


    // check affilies type == courtier to decrease value of max_sales for this lead
    # query string
    $qa = sprintf("SELECT `id` FROM `sc_affilies` WHERE `type` = 'courtier' AND (`hostname` = '%1\$s' OR `old_id` = '%1\$d') LIMIT 1", substr($l['site_provenance'], 1));
    # run query
    $qa = mysql_query($qa, $db) or debug('#'.__line__.' '.mysql_error($db), true);
    # if results
    (bool)mysql_num_rows($qa) and --$l['max_sales'];
    # optimize
    is_resource($qa) and mysql_free_result($qa);
    unset($qa);


    // check affilies and set new value for site_provenance key
    $qa = sprintf("SELECT `id` FROM `sc_affilies` WHERE (`hostname` = '%1\$s' OR `old_id` = '%1\$d' OR `reference` = '%1\$d') LIMIT 1", substr($l['site_provenance'], 1));
    #debug($qa);
    # run query
    $qa = mysql_query($qa, $db) or debug('#'.__line__.' '.mysql_error($db), true);
    # if results
    if ((bool)mysql_num_rows($qa)) {
        $t = mysql_fetch_assoc($qa);
        $l['site_provenance'] = $t['id'];
        unset($t);
    }
    # optimize
    is_resource($qa) and mysql_free_result($qa);
    unset($qa);


    // debug
    #debug($l);


    // insert lead into `sc_leads_4sale`
    $t = array();
    $t['ident'] = $l['#'];
    # emprunteur
    $t['e_nom'] = $l['e_nom'];
    $t['e_prenom'] = $l['e_prenom'];
    $t['e_dob'] = $l['e_dob'];
    $t['e_profession'] = $l['e_profession'];
    $t['e_anciennete'] = $l['e_anciennete'];
    $t['e_contrat'] = $l['e_contrat'];
    $t['e_revenus'] = $l['e_revenus'];
    # co-emprunteur
    $t['c_nom'] = $l['c_nom'];
    $t['c_prenom'] = $l['c_prenom'];
    $t['c_dob'] = $l['c_dob'];
    $t['c_profession'] = $l['c_profession'];
    $t['c_anciennete'] = $l['c_anciennete'];
    $t['c_contrat'] = $l['c_contrat'];
    $t['c_revenus'] = $l['c_revenus'];
    # coordonnées
    $t['adresse'] = $l['adresse'];
    $t['cp'] = $l['cp'];
    $t['ville'] = $l['ville'];
    $t['tel_gsm'] = $l['tel_gsm'];
    $t['tel_fix'] = $l['tel_fix'];
    $t['email'] = $l['email'];
    # foyer
    $t['etat_civil'] = $l['etat_civil'];
    $t['nb_enf'] = $l['nb_enf'];
    $t['age_enf'] = $l['age_enf'];
    # autres revenus
    $t['rev_fonciers'] = $l['rev_fonciers'];
    $t['rev_caf'] = $l['rev_caf'];
    $t['rev_apl'] = $l['rev_apl'];
    $t['rev_pens_alim'] = $l['rev_pens_alim'];
    $t['rev_autre'] = $l['rev_autre'];
    $t['rev_autre_nature'] = $l['rev_autre_nature'];
    # habitation
    $t['logement'] = $l['logement'];
    $t['valeur_immo'] = $l['valeur_immo'];
    $t['loyer'] = $l['loyer'];
    # depenses
    $t['dep_pens_alim'] = $l['dep_pens_alim'];
    # credits
    $t['immo_crd'] = $l['immo_crd'];
    $t['immo_mens'] = $l['immo_mens'];
    $t['conso_crd'] = $l['conso_crd'];
    $t['conso_mens'] = $l['conso_mens'];
    # dettes
    $t['dettes_banque'] = $l['dettes_banque'];
    $t['dettes_autres'] = $l['dettes_autres'];
    $t['dettes_nature'] = $l['dettes_nature'];
    # autres
    $t['tresorerie'] = $l['tresorerie'];
    $t['rac_effectue'] = $l['rac_effectue'];
    $t['ficp'] = $l['ficp'];
    $t['ib'] = $l['ib'];
    $t['commentaires'] = $l['commentaires'];
    # tech 1
    $t['date'] = $l['date'];
    $t['ip'] = $l['ip'];
    $t['site_provenance'] = $l['site_provenance'];
    # tech 2
    $t['created_on'] = $l['date'].' '.$__['H:i:s']; #'NOW';
    $t['max_sales'] = $l['max_sales'];
    $t['total_points'] = $l['total_points'];

    #$t[''] = $l[''];

    # optimize fields
    foreach ($t as $a => $b) {
        # run again stripslashes and stripcslashes
        $b = stripslashes($b);
        $b = stripcslashes($b);
        # unset
        unset($t[$a]);
        # if not empty set again
        empty($b) or $t[$a] = $b;
    }
    unset($a, $b);

    # query string
    $qt = queryInsertRow('sc_leads_4sale', $t);
    unset($t);
    #debug($qt, true);

    # run query
    $qt = mysql_query($qt, $db) or debug('#'.__line__.' '.mysql_error($db), true);

    # optimize
    is_resource($qt) and mysql_free_result($qt);
    unset($qt);

    // clean up
    unset($l);


    // decrease limit and break if <= zero
    if (--$_i <= 0) {
        break;
    }
}
# clean up
unset($_ident, $_i);
# optimize
is_resource($ql) and mysql_free_result($ql);
unset($ql);


// flush
flush();


/**
 * deuxième grande boucle
 **/

// filters of courtiers
$qf = sprintf("
    SELECT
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
#debug($qf, true);
# run query
$qf = mysql_query($qf, $db) or debug('#'.__line__.' '.mysql_error($db), true);
# if results
if ((bool)($_if = mysql_num_rows($qf))) {

    // log
    $_log[] = "#".__line__." recuperation filtres";

    // global while
    # limit courtiers
    $t_c_limits_reached = array();


    // process filters
    while ($f = mysql_fetch_assoc($qf)) {
        #$f['id'] == '19' and
        #debug($f);

        // limit courtiers

        # seteaza doar daca nu a mai fost setat (in cazul mai multor filtre pentru acelasi courtier)
        isset($t_c_limits_reached[$f['c_id']]) or $t_c_limits_reached[$f['c_id']] = false;

        # if the current courtier should wait until the limit of another courtier is reached
        if (!is_null($f['c_limit_reached_courtier'])) {

            # value of `order` field can cause problems
            //BUG: totul depinde de ordinea courtierilor
            if (!isset($t_c_limits_reached[$f['c_limit_reached_courtier']]) or !(bool)$t_c_limits_reached[$f['c_limit_reached_courtier']]) {
                // go to next filter
                continue;
            }
        }


        // predefined
        $f['total_sales'] = '0';
        $f['total_sales_auto'] = '0';
        $f['sale_from_datetime'] = $__['Y-m-d'].' 00:00:00';
        $f['t_deduplication'] = file_exists('./inc/deduplication_'.$f['c_uuid'].'.inc')?'yes':'no';
        substr($f['c_type'], -4) == 'demo' and $f['t_deduplication'] = 'no';


        // schedule
        $qs = sprintf("
        SELECT `limit`, `sale_manually`, NULL as `sell_leads_yesterday`

          FROM `sc_schedule`

         WHERE `id_filter` = '%1\$d'
           AND `limit` >= '%2\$d'
           AND `limit` < '%3\$d'
           AND CASE
                    WHEN (`day` IS NOT NULL) THEN CONCAT(`year`, '-', `month`, '-', `day`) = '%4\$s'
                    WHEN (`month` IS NOT NULL) THEN CONCAT(`year`, `month`) = '%5\$d'
                    WHEN (`year` IS NOT NULL) THEN `year` = '%6\$d'
                END
           AND `deactivated` = 'no'

         LIMIT 1
            ", // string
            $f['id'], //
            $f['daily_quota_min'], //
            $f['daily_quota_max'], //
            $__['Y-m-d'], // CURDATE()
            $__['Ym'], // DATE_FORMAT(NOW(), '%%Y%%m')
            $__['Y'] // YEAR(CURDATE())
            );
        #debug($qs, true);

        # run query
        $qs = mysql_query($qs, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        # if results
        $s = (bool)mysql_num_rows($qs)?mysql_fetch_assoc($qs):null;

        # optimize
        is_resource($qs) and mysql_free_result($qs);
        unset($qs);

        // if schedule
        if (!is_null($s)) {
            #debug($s);

            # halt this filter if limit === 0 or if today sale_manually == yes
            if ((int)$s['limit'] === 0 or $s['sale_manually'] == 'yes') {

                // limit of sales for current c_id in mode auto is reached
                $t_c_limits_reached[$f['c_id']] = true;

                // go to next filter
                continue;
            }

            # set new limit
            $f['daily_quota_max'] = (int)$s['limit'];

            # sell ​​the leads received the day before
            if (!is_null($s['sell_leads_yesterday'])) {
                # only if today is not monday
                if ($f['monday_leads_weekend'] != 'deactivated' and in_array($t_i['strftime_day'], array('Mon', 'Lun'))) {
                    $f['sale_from_datetime'] = date('Y-m-d H\:\0\0\:\0\0', strtotime($f['sale_from_datetime'].' -'.(24 - $s['sell_leads_yesterday']).' hour'));
                }
            }

        }
        unset($s);


        // stats_sales
        $qss = sprintf("
        SELECT
               SUM(IF(`sale_mode` = 'auto', 1, 0)) as `total_sales_auto`,
               COUNT(`id`) as `total_sales`

          FROM `sc_stats_sales`

         WHERE `id_filter` = '%1\$d'
           AND DATE(`datetime_sale`) = '%2\$s'
           AND `dispute` = 'no'

         LIMIT 1
            ", // string
            $f['id'], //
            $__['Y-m-d'] // CURDATE()
            );
        #debug($qss);
        # run query
        $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)mysql_num_rows($qss)) {
            # fetch
            $s = mysql_fetch_assoc($qss);
            # set
            $f['total_sales'] = $s['total_sales'];
            $f['total_sales_auto'] = $s['total_sales_auto'];
            # clean
            unset($s);
        }
        # optimize
        is_resource($qss) and mysql_free_result($qss);
        unset($qss);


        // if ratio_auto2manual < 100
        if ((int)$f['ratio_auto2manual'] < 100) {
            // calculate ratio pourcent of current sales and limits
            if (ceil(($f['total_sales_auto'] / $f['daily_quota_max']) * 100) > $f['ratio_auto2manual']) {

                // limit of sales for current c_id in mode auto is reached
                $t_c_limits_reached[$f['c_id']] = true;

                // go to next filter
                continue;
            }
        }


        // re-calculate daily_quota_max after schedule
        $f['daily_quota_max'] -= $f['total_sales'];


        // if daily_quota_max reached
        if ($f['daily_quota_max'] <= 0) {

            // limit of sales for current c_id in mode auto is reached
            $t_c_limits_reached[$f['c_id']] = true;

            // go to next filter
            continue;
        }


        // if hourly quota
        if ((bool)$f['hourly_quota']) {
            # query string
            $qss = sprintf("SELECT `id` FROM `sc_stats_sales` WHERE `id_filter` = '%d' AND `sale_mode` = 'auto' AND `dispute` != 'yes' AND `datetime_sale` >= '%s'", $f['id'], date('Y-m-d H:i:s', strtotime($__['Y-m-d H:i:s'].' -1 hour')));
            #debug($qss);
            # run query
            $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);
            # if results
            if (($f['hourly_quota'] - mysql_num_rows($qss)) <= 0) {

                # optimize
                is_resource($qss) and mysql_free_result($qss);
                unset($qss);

                // go to next filter
                continue;
            }
            # optimize
            is_resource($qss) and mysql_free_result($qss);
            unset($qss);
        }


        // if weekly quota
        if ((bool)$f['weekly_quota']) {
            # query string
            $qss = sprintf("SELECT `id` FROM `sc_stats_sales` WHERE `id_filter` = '%d' AND `sale_mode` = 'auto' AND `dispute` != 'yes' AND LEFT(`datetime_sale`, 10) >= '%s'", $f['id'], $__['Y-m-d -7d']);
            #debug($qss);
            # run query
            $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);
            # if results
            if (($f['weekly_quota'] - mysql_num_rows($qss)) <= 0) {

                # optimize
                is_resource($qss) and mysql_free_result($qss);
                unset($qss);

                // go to next filter
                continue;
            }
            # optimize
            is_resource($qss) and mysql_free_result($qss);
            unset($qss);
        }


        // if monthly quota
        if ((bool)$f['monthly_quota']) {
            # query string
            $qss = sprintf("SELECT `id` FROM `sc_stats_sales` WHERE `id_filter` = '%d' AND `sale_mode` = 'auto' AND `dispute` != 'yes' AND LEFT(`datetime_sale`, 7) = '%s'", $f['id'], $__['Y-m']);
            #debug($qss);
            # run query
            $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);
            # if results
            if (($f['monthly_quota'] - mysql_num_rows($qss)) <= 0) {

                # optimize
                is_resource($qss) and mysql_free_result($qss);
                unset($qss);

                // go to next filter
                continue;
            }
            # optimize
            is_resource($qss) and mysql_free_result($qss);
            unset($qss);
        }


        // if interval_sale
        if ((bool)$f['interval_sale']) {
            # query string
            $qss = sprintf("SELECT `id`, `datetime_sale` FROM `sc_stats_sales` WHERE `id_filter` = '%d' AND `sale_mode` = 'auto' AND `dispute` != 'yes' AND `datetime_sale` >= '%s' ORDER BY `datetime_sale` DESC LIMIT 1", $f['id'], date('Y-m-d H:i:s', strtotime($__['Y-m-d H:i:s'].' -'.$f['interval_sale'].' minute')));
            #debug($qss);
            # run query
            $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);
            # if results
            if ((bool)mysql_num_rows($qss)) {

                # optimize
                is_resource($qss) and mysql_free_result($qss);
                unset($qss);

                // go to next filter
                continue;
            }
            # optimize
            is_resource($qss) and mysql_free_result($qss);
            unset($qss);

            // to work interval_sale must unset limit_sales_cron - interval_sale or limit_sales_cron but not both
            unset($f['limit_sales_cron']);
        }


        // fix
        # invisible chars
        $f['clause'] = preg_replace("~([\ ]{1,})~is", ' ', preg_replace("~(\n|\r|\t|[\ ]{1,})~is", ' ', $f['clause']));
        # trim
        $f['clause'] = trim($f['clause']);
        # fix AND on begin string clause
        $f['clause'] == 'TRUE' or substr(_strtolower($f['clause']), 0, 3) != 'and' or $f['clause'] = substr($f['clause'], 3);

        # daily_quota_weekend
        if ($f['monday_leads_weekend'] != 'deactivated' and in_array($t_i['strftime_day'], array('Mon', 'Lun'))) {
            //!!! respect order
            # 1
            $f_array_mlw = explode('+', $f['monday_leads_weekend']);
            # 2
            $f['sale_from_datetime'] = date('Y-m-d H:i:s', strtotime($f['sale_from_datetime'].' -'.count($f_array_mlw).' day'));

            # next line is optimized so do not use this -> $f['monday_leads_weekend'] != 'deactivated' and is_null($f['daily_quota_weekend']) and $f['daily_quota_weekend'] = ceil($f['daily_quota_max'] / (1 + count(explode('+', $f['monday_leads_weekend']))));
            is_null($f['daily_quota_weekend']) and $f['daily_quota_weekend'] = ceil($f['daily_quota_max'] / (1 + count($f_array_mlw)));

            # skip_first_weekend
            if ($f['skip_first_weekend'] == 'yes') {
                //TODO: vezi aici poate ca e ceva in neregula cu sale_from_datetime
                if (date('Y-m-d', strtotime($f['start_date'].' next Monday')) > substr($f['sale_from_datetime'], 0, 10)) {
                    $f['sale_from_datetime'] = $f['start_date'].substr($f['sale_from_datetime'], -9);
                }
            }
            // prevent crash SQL
            mysql_query("SET SQL_BIG_SELECTS=1", $db) or debug('#'.__line__.' '.mysql_error($db), true);

            // get stats of sales from weekend
            $qsw = sprintf("
    SELECT DATE(`l4s`.`created_on`) as `date`, DATE_FORMAT(`l4s`.`created_on`, '%%a') as `day`, COUNT(`ss`.`id`) as `sales`

      FROM `sc_leads_4sale` `l4s`
 LEFT JOIN `sc_stats_sales` `ss` ON `ss`.`id_filter` = '%1\$d' AND `ss`.`id_leads_4sale` = `l4s`.`id` AND DATE(`ss`.`datetime_sale`) = '%2\$s' AND `ss`.`dispute` != 'yes'

     WHERE DATE(`l4s`.`created_on`) IN ('%3\$s', '%4\$s')

  GROUP BY DATE(`l4s`.`created_on`)
                ", //
                $f['id'], //
                $__['Y-m-d'], //
                $__['Y-m-d last Saturday'], //
                $__['Y-m-d last Sunday'] //
                );
            #debug($qsw);
            # run query
            $qsw = mysql_query($qsw, $db) or debug('#'.__line__.' '.mysql_error($db), true);
            # if results
            if (mysql_num_rows($qsw)) {
                # process
                while ($t = mysql_fetch_assoc($qsw)) {
                    if (strpos($f['monday_leads_weekend'], $t['day']) !== false) {
                        $f['sales_limit_'.$t['day']] = $f['daily_quota_weekend'] - $t['sales'];
                        $f['sales_limit_'.$t['date']] = $f['daily_quota_weekend'] - $t['sales'];
                    }
                }
                unset($t);
            }
            # optimize
            is_resource($qsw) and mysql_free_result($qsw);
            unset($qsw);


            # clean up
            unset($f_array_mlw);
        }
        elseif ($f['monday_leads_weekend'] == 'deactivated') {
            # sale_from_datetime // only if not first day/date
            (int)$f['c_sale_leads_yesterday'] > 0 and $f['sale_from_datetime'] = date('Y-m-d H\:\0\0\:\0\0', strtotime($f['sale_from_datetime'].' -'.(24 - $f['c_sale_leads_yesterday']).' hour'));
        }

        # if interval_older
        empty($f['interval_older']) or !is_numeric($f['interval_older']) or $f['clause'] .= sprintf(" AND `created_on` <= '%s'", date('Y-m-d H:i:s', strtotime($__['Y-m-d H:i:s'].' -'.$f['interval_older'].' minute'))); // DATE_FORMAT(DATE_SUB(NOW(), INTERVAL %d MINUTE), '%%Y-%%m-%%d %%H:%%i:%%s')


        //BUG: sa ai grija ca REGEXP-ul din SQL QUERY foloseste backslash si apostroafe
        # strip (c)slashes
        $f = array_map('stripcslashes', $f);
        $f = array_map('stripslashes', $f);


        #WGRSTUDIO and $f['c_id'] == '14' and
        #debug($f);


        /**
         * troisième grande boucle
         **/
        // if current courtier have a demo account
        if (substr($f['c_type'], -4) == 'demo') {
            // get leads for sale with out "(`max_sales` - `total_sales`) > '0'"
            $ql = sprintf("
             SELECT `id`, `email`, `tel_gsm`, `tel_fix`, `max_sales`, `total_sales`, `created_on`, DATE_FORMAT(`created_on`, '%%a') as `created_day`
               FROM `sc_leads_4sale`
              WHERE `created_on` >= '%1\$s'
                AND `exclusif` != 'yes'
                AND %2\$s
           ORDER BY DATE(`created_on`) ASC
                ", //
                $f['sale_from_datetime'], //
                $f['clause'] //
                );
        }
        else {
            // get leads for sale
            # "`e_nom`, `e_prenom`, `e_dob`" need for some deduplicate systems
            $ql = sprintf("
             SELECT `id`, `ident`, `e_nom`, `e_prenom`, `e_dob`, `email`, `tel_gsm`, `tel_fix`, `max_sales`, `total_sales`, `created_on`, DATE_FORMAT(`created_on`, '%%a') as `created_day`
               FROM `sc_leads_4sale`
              WHERE (`max_sales` - `total_sales`) > '0'
                AND `exclusif` != 'yes'
                AND `created_on` >= '%1\$s'
                AND %2\$s
           ORDER BY DATE(`created_on`) ASC, `max_sales` ASC, `total_sales` DESC
                ", //
                $f['sale_from_datetime'], //
                $f['clause'] //
                );

            // change order of leads if current filter is exclusif
            substr($f['type'], -8) == 'exclusif' and $ql = str_replace('`total_sales` DESC', '`total_sales` ASC', $ql);
        }

        #WGRSTUDIO and $f['c_id'] == '1' and
        #debug($ql);
        # run query
        $ql = mysql_query($ql, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)($_il = mysql_num_rows($ql))) {


            # i
            $_i = ($_il <= 50 and $_if <= 20)?$_il:ceil($_il / $_if);
            #debug($_i);

            # process
            while ($l = mysql_fetch_assoc($ql)) {
                #debug($l);


                // if current filter is exclusif
                if (substr($f['type'], -8) == 'exclusif' and (bool)$l['total_sales']) {
                    // halt
                    continue;
                }


                // if current courtier have not a demo account
                if (substr($f['c_type'], -4) != 'demo') {
                    // verifie si ce lead a atteint le nombre des ventes leads_sales_limit sur les `lifetime_lead` dernièrs jours
                    $qss = sprintf("
                    SELECT `id`

                      FROM `sc_stats_sales`

                     WHERE `id_leads_4sale` = '%1\$d'
                       AND `total_sales` > '0'
                       AND `dispute` != 'yes'
                       AND DATE(`datetime_sale`) >= DATE_SUB('%2\$s', INTERVAL %3\$d DAY)
                        ", //
                        $l['id'], //
                        $__['Y-m-d'], // CURDATE()
                        $t_i['lifetime_lead'] //
                        );
                    #debug($qss, true);
                    # run query
                    $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                    # if results
                    if (mysql_num_rows($qss) >= $l['max_sales']) {

                        // update total_sales for current lead
                        # nu vad de ce ai nevoie de urmatorul update pt ca total sales este deja corect
                        #_mysql_query(sprintf("UPDATE `sc_leads_4sale` SET `total_sales` = '%d' WHERE `id` = '%d' LIMIT 1", mysql_num_rows($qss), $l['id']), $db) or debug('#'.__line__.' '.mysql_error($db), true);

                        # optimize
                        is_resource($qss) and mysql_free_result($qss);
                        unset($qss);

                        // halt
                        continue;
                    }
                    # optimize
                    is_resource($qss) and mysql_free_result($qss);
                    unset($qss);
                }


                // check if current lead are already sale to current courtier on last `c_interval_doubloons` months
                if ((bool)$f['c_interval_doubloons']) {
                    # query
                    $qss = sprintf("
                    SELECT `id`

                      FROM `sc_stats_sales`

                     WHERE `id_courtier` = '%5\$d'
                       AND DATE(`datetime_sale`) >= DATE_SUB('%7\$s', INTERVAL %6\$d MONTH)
                       AND (
                                `id_leads_4sale` = '%1\$d'
                                OR `email` = '%2\$s'
                                OR (`tel_fix` IS NOT NULL AND `tel_fix` = '%3\$s' AND LENGTH(`tel_fix`) = 10)
                                OR (`tel_gsm` IS NOT NULL AND `tel_gsm` = '%4\$s' AND LENGTH(`tel_gsm`) = 10)
                            )

                     LIMIT 1
                        ", //
                        $l['id'], //
                        $l['email'], //
                        $l['tel_fix'], //
                        $l['tel_gsm'], //
                        $f['c_id'], //
                        $f['c_interval_doubloons'], //
                        $__['Y-m-d'] // CURDATE()
                        );
                    #debug($qss, true);
                    # run query
                    $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                    # if results
                    if ((bool)mysql_num_rows($qss)) {
                        #WGRSTUDIO and $f['c_id'] == '5' and
                        #debug(mysql_fetch_assoc($qss));

                        # optimize
                        is_resource($qss) and mysql_free_result($qss);
                        unset($qss);

                        // halt
                        continue;
                    }
                    # optimize
                    is_resource($qss) and mysql_free_result($qss);
                    unset($qss);
                }


                // check if already salled by old script_courtier or other app
                $qo = mysql_query(sprintf("SELECT `id` FROM `leads_courtiers` WHERE `code_courtier` REGEXP '(%s)' AND `id_devis` = '%d' AND `email` = '%s' AND `status` = 'ok' LIMIT 1", str_replace('hsc_', '', $f['c_old_code']), $l['ident'], $l['email']), $db_rdc);
                if ((bool)mysql_num_rows($qo)) {
                    # optimize
                    is_resource($qso) and mysql_free_result($qo);
                    unset($qo);

                    // halt
                    continue;
                }
                // optimise
                is_resource($qo) and mysql_free_result($qo);
                unset($qo);


                // check duplication lead for current courtier
                $_d = false;
                #IMPORTANT# must use "include" not "include_once"
                $f['t_deduplication'] == 'yes' and include ('./inc/deduplication_'.$f['c_uuid'].'.inc');
                // halt
                if ((bool)$_d) {
                    unset($_d);

                    // halt this $l
                    continue;
                }
                unset($_d);


                // get again all fields for current lead
                $l = mysql_query(sprintf("SELECT * FROM `sc_leads_4sale` WHERE `id` = '%d' LIMIT 1", $l['id']), $db);
                $l = mysql_fetch_assoc($l);

                #debug($l);


                // check filtres_criteres


                // insert new row in sc_stats_sales
                $t = array();
                # fields
                $t['id_courtier'] = $f['c_id'];
                $t['id_filter'] = $f['id'];
                $t['id_leads_4sale'] = $l['id'];
                $t['email'] = $l['email'];
                $l['tel_fix'] != '' and $t['tel_fix'] = $l['tel_fix'];
                $l['tel_gsm'] != '' and $t['tel_gsm'] = $l['tel_gsm'];
                $t['prix'] = $f['prix'];
                $t['datetime_sale'] = 'NOW';
                $t['sale_mode'] = 'auto';
                //TODO: contabilizeaza doar daca NU este un courtier demo
                $t['total_sales'] = (int)(substr($f['c_type'], -4) != 'demo');
                # query string
                $qss = queryInsertRow('sc_stats_sales', $t);
                #debug($qss);
                # run query
                mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                # clean up
                unset($t);
                unset($qss);


                // allow advertise courtier by new leads arrived
                $_t_counter_mail_cron_alert = true;


                // if current courtier have not a demo account
                if (substr($f['c_type'], -4) != 'demo') {
                    // update total_sales for current lead
                    mysql_query(sprintf("UPDATE `sc_leads_4sale` SET `total_sales` = (`total_sales` + 1) WHERE `id` = '%d' LIMIT 1", $l['id']), $db) or debug('#'.__line__.' '.mysql_error($db), true);

                    // if current filter is exclusif
                    if (substr($f['type'], -8) == 'exclusif') {
                        // update value of field `exclusif` for current lead
                        mysql_query(sprintf("UPDATE `sc_leads_4sale` SET `exclusif` = 'yes' WHERE `id` = '%d' LIMIT 1", $l['id']), $db) or debug('#'.__line__.' '.mysql_error($db), true);
                    }
                }


                // flush
                flush();


                // decrease daily_quota_max for current filter
                if (--$f['daily_quota_max'] <= 0) {

                    // limit of sales for current c_id in mode auto is reached
                    $t_c_limits_reached[$f['c_id']] = true;

                    # break ql
                    break;
                }


                // decrease hourly_quota for current filter
                if ((bool)$f['hourly_quota'] and --$f['hourly_quota'] <= 0) {
                    # break ql
                    break;
                }


                // decrease weekly_quota for current filter
                if ((bool)$f['weekly_quota'] and --$f['weekly_quota'] <= 0) {
                    # break ql
                    break;
                }


                // decrease monthly_quota for current filter
                if ((bool)$f['monthly_quota'] and --$f['monthly_quota'] <= 0) {
                    # break ql
                    break;
                }


                // if interval_sales and limit_sales_cron
                if (isset($f['limit_sales_cron']) and --$f['limit_sales_cron'] <= 0) {
                    # break ql
                    break;
                }


                // decrease limit and break if <= zero
                if (--$_i <= 0) {
                    # break ql
                    break;
                }
            }
            // clean up
            unset($l, $_i);
        }
        // clean up
        unset($_il);

        # optimize
        is_resource($ql) and mysql_free_result($ql);
        unset($ql);


        // send notify if new sales
        //TODO: vezi ca daca un courtier are mai multe filtre trimiti tot de atatea ori si mail - optimizeaza aici
        if (isset($_t_counter_mail_cron_alert) and $f['notify_mail'] != 'no') {
            /*
            // unless 30 minutes from last activity
            if ($f['c_last_mail_cron_alert'] <= $__['Y-m-d H:i:s -30min'] // last mail
            and $f['c_last_export'] <= $__['Y-m-d H:i:s -30min'] // export
            and $f['c_logged_on'] <= $__['Y-m-d H:i:s -30min'] // login
            ) {

            // prepare mails (admin and/or courtier)
            if ($f['c_counter_mail_cron_alert'] < 7) {
            */
            // set mail body
            $_mail_body = "Bonjour,\n\nVous avez reçu un nouveau lead sur la plateforme Géditech. \nPour le consulter veuillez vous rendre sur votre compte sur http://www.geditech.com/script_courtier/\n\nCordialement";
            $_mail_body = nl2br($_mail_body);

            // courtier or both
            if (in_array($f['notify_mail'], array('courtier', 'both'))) {
                $mail_p = new Mailer();
                $mail_p->IsHTML(true);
                $mail_p->SetFrom($t_i['mail_noreply'], $t_i['fullname_noreply']); // sender
                $mail_p->AddTo($f['c_email'], $f['c_fullname']); // recipient
                WGRSTUDIO and $mail_p->AddBCC($t_i['mail_developpeur'], $t_i['fullname_developpeur']); // developer
                $mail_p->setSubject('#'.__line__.' Vous avez un nouveau lead sur Géditech'); // subject
                $mail_p->MsgHTML($_mail_body); // body content
                if ($mail_p->Send()) {
                    // log CRON
                    $_log[] = " - courtier averti par mail";

                    // update counter_mail_cron_alert
                    mysql_query(sprintf("UPDATE `sc_courtiers` SET `counter_mail_cron_alert` = (`counter_mail_cron_alert` + 1), `last_mail_cron_alert` = '%s' WHERE `id` = '%d' LIMIT 1", $__['Y-m-d H:i:s'], $f['c_id']), $db) or debug('#'.__line__.' '.mysql_error($db), true);
                }
                unset($mail_p);
            }

            // admin or both
            if (in_array($f['notify_mail'], array('admin', 'both'))) {
                $mail_p = new Mailer();
                $mail_p->IsHTML(true);
                $mail_p->SetFrom($t_i['mail_noreply'], $t_i['fullname_noreply']); // sender
                $mail_p->AddTo($t_i['mail_admin'], $t_i['fullname_admin']); // recipient
                WGRSTUDIO and $mail_p->AddBCC($t_i['mail_developpeur'], $t_i['fullname_developpeur']); // developer
                $mail_p->setSubject('#'.__line__.' Nouveau lead pour '.$f['c_fullname'].' sur Géditech'); // subject
                $mail_p->MsgHTML($_mail_body); // body content
                if ($mail_p->Send()) {
                    // log CRON
                    $_log[] = " - admin averti par mail";
                }
                unset($mail_p);
            }
            /*
            }
            }
            */
        }
        unset($_t_counter_mail_cron_alert);


        // clean up
        unset($f);


        // flush
        flush();
    }

    // clean up
    unset($t_c_limits_reached);

}
else {
    debug('Pas de filtres/courtiers actifs.<br />');
}
// clean up
unset($_if);

# optimize
isset($qf) and is_resource($qf) and mysql_free_result($qf);
unset($qf);


// flush
flush();


// set null for run_on_host
if (array_key_exists('run_on_host', $t_i)) {
    # run_on_host
    mysql_query("UPDATE `sc_settings` SET `value` = NULL WHERE `key` = 'run_on_host' LIMIT 1", $db) or debug('#'.__line__.' '.mysql_error($db), true);
    # datetime_last_cron
    mysql_query("UPDATE `sc_settings` SET `value` = DATE_FORMAT(NOW(), '%Y%m%d%H%i%s') WHERE `key` = 'datetime_last_cron' LIMIT 1", $db) or debug('#'.__line__.' '.mysql_error($db), true);
}


// optimize
mysql_query("OPTIMIZE TABLE `sc_settings`", $db) or debug('#'.__line__.' '.mysql_error($db), true);


// loop distribution
if (!is_null($t_i['run_loop'])) {
    if (!defined('IS_MANUAL') or !IS_MANUAL) {
        print sprintf('Actualisation automatique dans %d secondes.<br />', $t_i['run_loop']);
        header('Refresh:'.$t_i['run_loop'].';url='.INDEX);
    }
}


// set send_mail_alert_cron
mysql_query("UPDATE `sc_settings` SET `value` = 'no' WHERE `key` = 'send_mail_alert_cron' LIMIT 1", $db) or debug('#'.__line__.' '.mysql_error($db), true);


// close db
# rachatdecredit.org
mysql_close($db_rdc);
unset($db_rdc);
# geditech
mysql_close($db);
unset($db);


// clean up
unset($t_i);


// clean up
unset($__);


// log
#debug($_log);
unset($_log);


// flush
flush();


// infos output
print //
    //sprintf('Fichier  <a href="%1$s">%1$s</a> exécuté le %2$s<br />', INDEX, fix_strftime(date('Y-m-d H:i:s'), '%d %B %Y à', true)). //
	sprintf('Fichier  %1$s exécuté le %2$s<br />', INDEX, fix_strftime(date('Y-m-d H:i:s'), '%d %B %Y à', true)).
    sprintf('Execution time : %1$s sec.<br />', number_format((microtime(true) - FILE_START_TIME), 4)). //
    sprintf('Memory usage : start %1$s; end %2$s; real %3$s<br />', convert_size(FILE_START_MEMORY), convert_size(memory_get_usage()), convert_size(memory_get_usage(true))). //
    '';


// end php
ob_end_flush();


// -EOF-
