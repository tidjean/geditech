<?php
session_start();
/**
* @software Script Courtier
* @version v2
* @date 2013-04-01
* @description distribution leads RAC
* @proprietaire SARL GEDITECH
**/

// start php
ob_start();
//session_start();
// check value of $_SERVER requires
(!isset($_SERVER['HTTP_HOST']) or empty($_SERVER['HTTP_HOST'])) and $_SERVER['HTTP_HOST'] = null;
is_null($_SERVER['HTTP_HOST']) and exit('#'.__line__.' Oups! The value of $_SERVER["HTTP_HOST"] is required and she can not be empty.');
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
include_once('../inc/db_sqlprive.inc');
// HTML URI constants
define('HTTP_HOST', 'www.geditech.com');
define('HTTP_PROTOCOL', 'http://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');
// only if Internet
if (defined('WGRSTUDIO') and WGRSTUDIO) {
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
// Classes
# request
include_once ('../inc/lib.requests.inc');
$request = new Requests();
// connect to db
//include_once ('../inc/db_rachatde.inc');
//$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
//mysql_select_db('rachatde', $db_rc) or die(mysql_error($db_rc));

//____________________________________________________________________________
// modification acces aux leads de l'utilisateur connect�
# session
include_once ('../inc/lib.sessions.inc');
// start session
//$session = new Sessions;
//$session->start(); //----- a desactiver au besoin
//var_dump($session->start());
/*
print_r($_SESSION);
echo "<hr>";
echo $request->get('token');
echo "<br>";
echo $_SESSION['courtier']['uuid'];
*/
//print_r($_POST);
//print_r($request->post());
//__________________________________________________________________________________________________
//connexion avec username et password pour r�cup�ration des donn�es par les clients via curl

if (!isset($_SESSION['courtier']) && !isset($_SESSION['admin'])){//si on arrive sur la page sans s'etre logu� sur l'interface
	if (isset($db_sp)) {
		$_username = $request->post('username');
		$_password = $_POST['password'];
		//$_password = $request->post('password');
		#!(bool)preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string )$_username) and $_username = null;
		#!(bool)preg_match('/^[a-f0-9]{8}$/', (string )$_password) and $_password = null;
		if (!is_null($_username) and !is_null($_password)) {
			// fix
			$_password = strrev($_password);
			$q = $db_sp->query(sprintf("SELECT * FROM `sc_courtiers` WHERE `username` = '%s' AND `password` = '%s' AND `deactivated` != 'yes' AND `deleted` = 'no' LIMIT 1;", $_username, $_password));
			//$q=sprintf("SELECT * FROM `sc_courtiers` WHERE `username` = '%s' AND `password` = '%s' AND `deactivated` != 'yes' AND `deleted` = 'no' LIMIT 1;", $_username, $_password);
			//echo $q."<br>";
			//$q = mysql_query($q, $db) or die(mysql_error($db));
			if ((bool)$q->rowCount()) {
				// set session
				$_SESSION['courtier'] = $q = $q->fetch();//fetch assoc
			}
		}
	}
}
/*
echo "session : <br>";
print_r($_SESSION);
*/
//__________________________________________________________________________________________________

if (!isset($_SESSION['courtier'])){
	if (!is_null($_username)) print 'erreur login';
	else{
		die;
		die('<META HTTP-equiv="refresh" content=0;URL=index.php>');
	}
	exit;
}
if ( $request->get('token')!=$_SESSION['courtier']['uuid']){
	if (!is_null($_username)) print 'erreur token url';
	else{
		die('<META HTTP-equiv="refresh" content=0;URL=index.php>');
	}
	exit;
}

$filename="export-".$request->get('token');
//_______________________________________________________________________________________
// predefine
$__ = array();
$__['YmdHis'] = date('YmdHis');
$__['Y-m-d H:i:s'] = date('Y-m-d H:i:s');
$__['Y-m-d'] = date('Y-m-d');
$__['Y-m'] = date('Y-m');
$__['H:i:s'] = date('H:i:s');
$__['Ym'] = date('Ym');
$__['Y'] = date('Y');
$__['Y-m-d H:i:s -2min'] = date('Y-m-d H:i:s', strtotime('-2 minute'));
#debug($__);
// title fields (for xml format)
$_title_fields = array();
$_title_fields['id'] = "identifiant lead";
$_title_fields['e_nom'] = "emprunteur : nom";
$_title_fields['e_prenom'] = "emprunteur : prenom";
$_title_fields['e_dob'] = "emprunteur : date de naissance";
$_title_fields['e_profession'] = "emprunteur : profession";
$_title_fields['e_anciennete'] = "emprunteur : anciennete";
$_title_fields['e_contrat'] = "emprunteur : contrat";
$_title_fields['e_revenus'] = "emprunteur : revenus";
$_title_fields['c_nom'] = "co-emprunteur : nom";
$_title_fields['c_prenom'] = "co-emprunteur : prenom";
$_title_fields['c_dob'] = "co-emprunteur : date de naissance";
$_title_fields['c_profession'] = "co-emprunteur : profession";
$_title_fields['c_anciennete'] = "co-emprunteur : anciennete";
$_title_fields['c_contrat'] = "co-emprunteur : contrat";
$_title_fields['c_revenus'] = "co-emprunteur : revenus";
$_title_fields['adresse'] = "adresse";
$_title_fields['cp'] = "code postal";
$_title_fields['ville'] = "ville";
$_title_fields['tel_gsm'] = "téléphone mobile";
$_title_fields['tel_fix'] = "téléphone fixe";
$_title_fields['email'] = "adresse email";
$_title_fields['etat_civil'] = "etat civil";
$_title_fields['nb_enf'] = "nombre enfants";
$_title_fields['age_enf'] = "age des enfants";
$_title_fields['rev_fonciers'] = "revenus fonciers";
$_title_fields['rev_caf'] = "aides caf";
$_title_fields['rev_apl'] = "aides apl";
$_title_fields['rev_pens_alim'] = "pension alimentaire perçue";
$_title_fields['rev_autre'] = "autres revenus";
$_title_fields['rev_autre_nature'] = "nature des autres revenus";
$_title_fields['logement'] = "ocupation logement";
$_title_fields['valeur_immo'] = "valeur immobiliaire";
$_title_fields['loyer'] = "montant loyer";
$_title_fields['dep_pens_alim'] = "pension alimentaire versée";
$_title_fields['immo_crd'] = "crd crédits immobiliers";
$_title_fields['immo_mens'] = "mensualité crédits immobiliers";
$_title_fields['conso_crd'] = "crd crédits consommation";
$_title_fields['conso_mens'] = "mensualité crédits consommation";
$_title_fields['dettes_banque'] = "découvert banque";
$_title_fields['dettes_autres'] = "autres dettes";
$_title_fields['dettes_nature'] = "nature des autres dettes";
$_title_fields['tresorerie'] = "tresorerie souhaitée";
$_title_fields['rac_effectue'] = "rac déjà effectue";
$_title_fields['ficp'] = "ficp";
$_title_fields['ib'] = "interdit carte bleue";
$_title_fields['commentaires'] = "commentaires";
$_title_fields['ip'] = "ip visiteur";
$_title_fields['site_provenance'] = "provenance lead";
$_title_fields['date'] = "dossier.ymd";
$_title_fields['created_on'] = "date du lead";

// Check valid requests
# token
(bool)preg_match('~^[a-f0-9]{8}$~', $request->get('token')) or exit(header('Status : 404 Not Found').header('HTTP/1.1 404 Not Found'));
# date
is_null($request->get('date')) or ((bool)preg_match('~(20)\d{2}[\-](0?[1-9]|1[0-2])([\-](0?[1-9]|[12][0-9]|3[01]))?~', $request->get('date')) and ($request->get('date') <= $__['Y-m'] or $request->get('date') <= $__['Y-m-d'])) or exit(header('Status : 401 Unauthorized').header('HTTP/1.1 401 Unauthorized'));
# format
is_null($request->get('format')) or in_array($request->get('format'), explode('|', 'csv|json|xml')) or exit(header('Status : 401 Unauthorized').header('HTTP/1.1 401 Unauthorized'));
#debug($request->get(''), true);
// log
$_log = array();
$_log[] = "lancement fichier ".INDEX."";
// ini
$t_i = array();
# sql
$q = "SELECT `key`, IF(`key` = 'strftime_day', DATE_FORMAT(CURDATE(), '%a'), `value`) as `value` FROM `sc_settings` ORDER BY `key`";
#debug($q, true);
# run
$q = $db_sp->query($q);
# if results
if ((bool)$q->rowCount()) {
	// process
	while ($t = $q->fetch()) {
		$t_i[$t['key']] = $t['value'];
	}
	unset($t);
	// log
	$_log[] = "#".__line__." récupération des paramètres du logiciel";
}
# optimize
//isset($q) and is_resource($q) and mysql_free_result($q);
unset($q);
// fix $t_i
# prevent hacking
unset($t_i['admin_username'], $t_i['admin_password']);
#debug($t_i, true);
// get courtier
# query string
$qc = sprintf("SELECT * FROM `sc_courtiers` WHERE `uuid` = '%s' AND `deactivated` != 'yes' AND `deleted` != 'yes' LIMIT 1", $request->get('token'));
#debug($qc, true);
# run
$qc = $db_sp->query($qc);
# if results
if ((bool)$qc->rowCount()) {
	# fetch
	$c = $qc->fetch();
	#debug($c);
	// fix
	empty($c['export_fields']) and $c['export_fields'] = 'id';
	$c['export_fields'] = explode('|', $c['export_fields']);
	// unauthorized if export method is not url or to fast export process
	if (!isset($_GET['bypass_tw']) && ($c['export_method'] == 'deactivated' or (!empty($c['last_export']) and $c['last_export'] > $__['Y-m-d H:i:s -2min'] and !WGRSTUDIO))) {
		//print 'error 401';
		print 'error 401 execution trop rapprochee vous devez attendre au moins 2 min entre chaques exécution';
		header('Status : 401 Unauthorized').header('HTTP/1.1 401 Unauthorized');
	}
	// else
	else {
		// boucle des leads
		$qsl = sprintf("SELECT
			`ss`.`id`,
			`l4s`.`e_nom`,
			`l4s`.`e_prenom`,
			`l4s`.`e_dob`,
			`l4s`.`e_profession`,
			`l4s`.`e_anciennete`,
			`l4s`.`e_contrat`,
			`l4s`.`e_revenus`,
			`l4s`.`c_nom`,
			`l4s`.`c_prenom`,
			`l4s`.`c_dob`,
			`l4s`.`c_profession`,
			`l4s`.`c_anciennete`,
			`l4s`.`c_contrat`,
			`l4s`.`c_revenus`,
			`l4s`.`adresse`,
			`l4s`.`cp`,
			`l4s`.`ville`,
			`l4s`.`tel_gsm`,
			`l4s`.`tel_fix`,
			`l4s`.`email`,
			`l4s`.`etat_civil`,
			`l4s`.`nb_enf`,
			`l4s`.`age_enf`,
			`l4s`.`rev_fonciers`,
			`l4s`.`rev_caf`,
			`l4s`.`rev_apl`,
			`l4s`.`rev_pens_alim`,
			`l4s`.`rev_autre`,
			`l4s`.`rev_autre_nature`,
			`l4s`.`logement`,
			`l4s`.`valeur_immo`,
			`l4s`.`loyer`,
			`l4s`.`dep_pens_alim`,
			`l4s`.`immo_crd`,
			`l4s`.`immo_mens`,
			`l4s`.`conso_crd`,
			`l4s`.`conso_mens`,
			`l4s`.`dettes_banque`,
			`l4s`.`dettes_autres`,
			`l4s`.`dettes_nature`,
			`l4s`.`tresorerie`,
			`l4s`.`rac_effectue`,
			`l4s`.`ficp`,
			`l4s`.`ib`,
			`l4s`.`commentaires`,
			`l4s`.`ip`,
			`l4s`.`site_provenance`,
			`l4s`.`date`,
			/*`l4s`.`created_on`,*/
			`ss`.`datetime_sale` as `created_on`,
			`ss`.`exported`,
			`l4s`.`ident`
			FROM `sc_leads_4sale` `l4s`
			RIGHT JOIN `sc_stats_sales` `ss` ON `ss`.`id_leads_4sale` = `l4s`.`id`
			WHERE `ss`.`id_courtier` = '%d'
			", //
			$c['id'] //
		);
		//-----------------------------------------------modification 2015-11-20---------------------------------------------------------------------
		// pour impact1 et impact-loc on recup�re tous leads qui n'ont pas encore �t� export� via url (champ exported)
		//et qui ne sont pas des doublons (champ comments)
		if ($_SESSION['courtier']['uuid']=='05e6d748' || $_SESSION['courtier']['uuid']=='3371d9c6'){
			$qsl.=" AND `ss`.`exported` != 'url' AND (`ss`.`comments` IS NULL OR `ss`.`comments`='ok') AND DATE(`ss`.`datetime_sale`) BETWEEN (CURDATE() - INTERVAL 3 DAY) AND CURDATE()";
		}
		//----------------------------------------------------fin modification-------------------------------------------------------------------------
		else{
			// if date required append clause
			if (!is_null($request->get('date'))) {
				$qsl .= sprintf(" AND DATE(`ss`.`datetime_sale`) LIKE '%s%%' /*AND `ss`.`exported` != 'no'*/ ", $request->get('date'));
			}
			// else
			else {
				$qsl .= (" /*AND DATE(`ss`.`datetime_sale`) = CURDATE()*/ AND `ss`.`exported` = 'no' ");
			}
		}
		// append order and limit
		$qsl .= (" ORDER BY DATE_FORMAT(`ss`.`datetime_sale`, '%Y%m%d%H%i%s') ASC, `ss`.`id` ASC
		LIMIT 0, 5000");
		//echo $qsl."<hr>";
		#debug($qsl, true);
		# run
		$qsl = $db_sp->query($qsl);
		# if results
		if ((bool)$qsl->rowCount()) {
			// get cols name (mysql_data_seek - reset pointer cursor - e din cauza coloanelor atunci cand formatul este csv)
			//$cols = mysql_fetch_assoc($qsl) and mysql_data_seek($qsl, 0);
			$cols = $qsl->fetch() and $qsl->fetch(PDO::FETCH_ORI_ABS, 0); //A VERIFIER !!!!!!!! !!!!!!!!!!!!!!!!!!!!! "$cols = $qsl->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_ABS, 0);"

			# fix
			$cols = array_keys($cols);
			unset($cols['exported']);
			unset($cols['ident']);
			#debug($cols, true);
			# sanitize
			if ($c['export_fields'][0] != '*') {
				foreach ($cols as $a => $b) {
					if ($b != 'id' and !in_array($b, $c['export_fields'])) {
						unset($cols[$a]);
					}
				}
				unset($a, $b);
			}
			#debug($cols, true);
			// process
			$nb_result=0;
			while ($l = $qsl->fetch()) {
				// export_fields
				//traitement diff�rencier impact finance
				$doublon=false;
				//---------------------------------------modification 2015-11-20----------------------------------------------------
				//ajout du test pour impact-loc uuid = 3371d9c6
				if ($_SESSION['courtier']['uuid']=='05e6d748' || $_SESSION['courtier']['uuid']=='3371d9c6'){
					//----------------------------------------fin modification-------------------------------------------------------
					//test doublon impact finance
					$t_post=array('email'=>$l['email']);
					$ch = curl_init();
					curl_setopt($ch, CURLOPT_URL, "http://www.impact-finances.fr/detect_rdcorg1.php");
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
					curl_setopt($ch, CURLOPT_POST, true);
					curl_setopt($ch, CURLOPT_POSTFIELDS, $t_post);
					$data = curl_exec($ch);
					curl_close($ch);
					unset($ch);
					$t_info='ok';
					if (substr(strtolower($data),0,7)=='doublon'){
						unset($l);
						$t_info='doublon';
					}
					else $nb_result++;
					//insert dans leads_courtiers de rdc pour stat_distribution
					// link with v1
					//echo $l['exported']."<br>";
					if ($l['exported']=='no'){
						//si exported =no alors le script de telechargement est lanc� avant que webservice n'est mis � jour la table leads_courtiers sur rdc
						//on doit donc proc�der � l'insertion
						if (isset($db_rc)) {
							$t_insert_rdc = array();
							$t_insert_rdc['code_courtier'] = 'impact1';
							$t_insert_rdc['id_devis'] = $l['ident'];
							$t_insert_rdc['email'] = $l['email'];
							$t_insert_rdc['transmis_le'] = 'NOW';
							$t_insert_rdc['status'] = 'ok';
							$t_insert_rdc['info'] = $t_info;
							$t_insert_rdc['query'] = serialize($l);
							$t_insert_rdc = queryInsertRow('leads_courtiers', $t_insert_rdc);
							//echo $t_insert_rdc."<hr>";
							#debug($t, true);
							$db_rc->query($t_insert_rdc);
							unset($t_insert_rdc);
						}
					}
				}
				unset($l['exported']);
				unset($l['ident']);

				if ($nb_result==1){
					switch ($request->get('format')):
						# json
						case 'json':
						// header
						header('Content-Type: application/json');
						header('Pragma: no-cache');
						#WGRSTUDIO or
						header('Content-Disposition: attachment; filename='.$filename.'.json');
						break;
						# xml
						case 'xml':
						// header
						header('Content-type: text/xml');
						header('Pragma: no-cache');
						#WGRSTUDIO or
						header('Content-Disposition: attachment; filename='.$filename.'.xml');
						print '<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL;
						print '<?xml-stylesheet type="text/css" href="assets/export_xml.css"?>'.PHP_EOL;
						print '<leads>'.PHP_EOL;
						break;
						# csv
						case 'csv':
						// header
						header('Content-Type: application/csv');
						header('Pragma: no-cache');
						#WGRSTUDIO or
						header('Content-Disposition: attachment; filename='.$filename.'.csv');
						// 1st line
						//print implode(';', $cols);
						print '"'.(implode('";"', $cols)).'"'.PHP_EOL;
						break;
						default:
						// header
						header('Content-Type: application/csv');
						header('Pragma: no-cache');
						#WGRSTUDIO or
						header('Content-Disposition: attachment; filename='.$filename.'.csv');
						// 1st line
						print implode(';', $cols);
					endswitch;
				}

				if (isset($l)){
					foreach ($l as $a => $b) {
						if ($a != 'id' and !in_array($a, $cols)) {
							unset($l[$a]);
						}
					}
					unset($a, $b);
					// format
					switch ($request->get('format')):
						# json
						case 'json':
						print json_encode($l).PHP_EOL;
						break;
						# xml
						case 'xml':
						print "\t".'<lead>'.PHP_EOL;
						foreach ($l as $a => $b) {
							#empty($b) or
							print "\t\t".sprintf('<%1$s title="%3$s">%2$s</%1$s>'.PHP_EOL, $a, htmlspecialchars($b), $_title_fields[$a]);
						}
						unset($a, $b);
						print "\t".'</lead>'.PHP_EOL;
						break;
						# csv
						case 'csv':
						print '"'.(implode('";"', $l)).'"'.PHP_EOL;
						break;
						default:
						//print PHP_EOL.implode(';', $l);
						print '"'.(implode('";"', $l)).'"'.PHP_EOL;
					endswitch;
					// update datetime_export
					#WGRSTUDIO or
					//-----------------------------------modification 2015-11-20------------------------------------------
					//ajout impact-loc uuid = 3371d9c6
					if ($_SESSION['courtier']['uuid']=='05e6d748' || $_SESSION['courtier']['uuid']=='3371d9c6'){
						//-----------------------------------fin modification-------------------------------------------------
						//on met a exported url tous les leads m�me ceux qui sont � webservice et on met dans le champ comments la valeur retourner par le d�doublonnage $t_info
						$db_sp->query(sprintf("UPDATE `sc_stats_sales` SET `datetime_export` = '%s', `exported` = 'url', `comments` ='%s' WHERE `id` = '%d' AND `exported` != 'url' LIMIT 1", $__['Y-m-d H:i:s'], $t_info ,$l['id']));
					}
					else {
						$db_sp->query(sprintf("UPDATE `sc_stats_sales` SET `datetime_export` = '%s', `exported` = 'url' WHERE `id` = '%d' AND `exported` = 'no' LIMIT 1", $__['Y-m-d H:i:s'], $l['id']));
					}

					// flush
					flush();
					// clean up
					unset($l);
				}
			}
			if ($nb_result>0){
				// fix format
				$request->get('format') == 'xml' and print '</leads>';
			}
			else {
				print 'empty';
			}
			// clean up
			unset($cols);
		}
		else {
			print 'empty';
		}
		# optimize
		//is_resource($qsl) and mysql_free_result($qsl);
		unset($qsl);
		// update last export
		WGRSTUDIO or $db_sp->query(sprintf("UPDATE `sc_courtiers` SET `last_export` = '%s' WHERE `id` = '%d' LIMIT 1", $__['Y-m-d H:i:s'], $c['id']));
	}
	// clean up
	unset($c);
}
else {
	print 'error 403';
	header('Status : 403 Forbidden').header('HTTP/1.1 403 Forbidden');
}



# optimize
//isset($qc) and is_resource($qc) and mysql_free_result($qc);
unset($qc);
// close db
//isset($db) and mysql_ping($db) and mysql_close($db);
unset($db_sp);
//isset($db_rc) and mysql_ping($db_rc) and mysql_close($db_rc);
unset($db_rc);
// clean up
unset($t_i);
// log
#debug($_log);
unset($_log);
// clean up
unset($__, $_title_fields);
if (false and WGRSTUDIO) {
	// infos output
	print //
	sprintf('<br />Fichier %s exécuté le %s', INDEX, fix_strftime(date('Y-m-d H:i:s'), '%d %B %Y à', true)). //
	sprintf('<br />Execution time : %s sec.', number_format((microtime(true) - FILE_START_TIME), 4)). //
	sprintf('<br />Memory usage : start %s; end %s; real %s', convert_size(FILE_START_MEMORY), convert_size(memory_get_usage()), convert_size(memory_get_usage(true))) //
	;
}
// end php
ob_end_flush();
// -EOF-
