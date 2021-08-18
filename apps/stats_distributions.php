<?php
//set_time_limit(1000);
// Security !in_array($_SERVER['REMOTE_ADDR'], array('82.245.98.245')) and $_SERVER['HTTP_HOST'] != 'localhost' and
$sapi_type = php_sapi_name();
if (substr($sapi_type, 0, 3) !== 'cli') {
	if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'Maxime4422')) {
		header('WWW-Authenticate: Basic realm="Restricted area"');
		header('HTTP/1.0 401 Unauthorized');
		print 'Unauthorized area';
		exit;
	}
}
ob_start();
function f_getData_with_connexion($url,$login,$password){
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_USERPWD, $login.":".$password);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
	curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; .NET CLR 1.1.4322)');
	curl_setopt($ch, CURLOPT_FAILONERROR, true);
	#curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
	curl_setopt($ch, CURLOPT_AUTOREFERER, true);
	curl_setopt($ch, CURLOPT_TIMEOUT, 10);
	$data = curl_exec($ch);
	/*if(curl_errno($ch)){
	echo 'Erreur :' . curl_error($ch);
	echo "<br>";
}*/
curl_close($ch);
unset($ch);
return $data;
}
# refresh
!isset($_GET['ym']) and header('Refresh:1800;url='.basename(__file__));
!isset($_GET['ym']) and header('Refresh:600;url='.basename(__file__));
!isset($_GET['ym']) and header('Refresh:350;url='.basename(__file__));
//!isset($_GET['ym']) and header('Refresh:240;url='.basename(__file__));
// Constants start time and memory usage
define('FILE_START_TIME', microtime(true));
define('FILE_START_MEMORY', memory_get_usage());
// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
// includes
//---------------------------modification 2015-06-20--------------------------------------
$path_parent_current_dir=dirname(dirname(__FILE__));
//echo $path."<br>";
//include_once ('../inc/initializing.inc');
//include_once ('../inc/functions.inc');
//include_once ('../inc/lib.parser.inc');
include_once ($path_parent_current_dir.'/inc/initializing.inc');
include_once ($path_parent_current_dir.'/inc/functions.inc');
include_once ($path_parent_current_dir.'/inc/lib.parser.inc');
//---------------------------fin modification 2015-06-20--------------------------------------
// HTML URI constants
define('HTTP_HOST', env('HTTP_HOST'));
define('HTTP_PROTOCOL', 'http'.(env('HTTPS')?'s':'').'://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');
// include constants
//---------------------------modification 2015-06-20--------------------------------------
//include_once ('../inc/http.inc');
include_once ($path_parent_current_dir.'/inc/http.inc');
//---------------------------fin modification 2015-06-20--------------------------------------
// Classes
$parser = new Parser;
// connect to db rachatdecredit.org
//$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
//mysql_select_db('rachatde' or die(mysql_error($db_rc));
//mysql_ping($db_rc) or die('Not connected on RDC');
#mysql_query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;" or die(mysql_error($db_rc));
include_once('../inc/db_sqlprive.inc');

// request
$t_ym = ((isset($_GET['ym']) and ctype_digit($_GET['ym']) and strlen($_GET['ym']) == 6 and $_GET['ym'] >= 201601)?$_GET['ym']:date('Ym'));
// currently
$t_cd = date('d');
$t_cm = substr($t_ym, -2);
$t_cy = substr($t_ym, 0, 4);
// currently ymd
$t_c_ymd = $t_cy.'-'.$t_cm.'-'.$t_cd;
$t_cymd = $t_cy.$t_cm.$t_cd;
$t_ymd = date('Ymd');
// previous month
if (isset($_GET['ym'])){
	$t_lm = date('Ym', strtotime('last month', strtotime($t_cy.'-'.$t_cm.'-01')));
}
else{
	$t_lm = date('Ym');
}
// next month
$t_nm = date('Ym', strtotime('next month', strtotime($t_cy.'-'.$t_cm.'-01')));
// get total days number for currently month
$t_cm_total_days = intval(date("t", strtotime($t_c_ymd)));
// reset
$courtiers = array();
// get courtiers from DB
$q = "SELECT `idcli`, `login`, `passwd` FROM `client` WHERE `login` != '' AND `stats_distribution` = 'yes' ORDER BY `login`";
// run query
$q = $db_sp->query($q);

// if results
if ((bool)$q->rowCount()) {
	// while
	while ($r = $q->fetch()) {
		$courtiers[$r['idcli']] = $r['login'];
		$logins[md5($r['login'])]=$r['login'];
		$pwd=substr($r['passwd'],0,8);
		$passwords[md5($r['login'])]=$pwd;
	}
	unset($r);
}
//is_resource($q) and mysql_free_result($q);
unset($q);

// add courtiers from others systems
# via csv
#$courtiers[ /*_md5('hsc_empruntis')*/ ] = 'hsc_empruntis';
# via sql
$courtiers[md5('hsc_rouaix')] = 'hsc_rouaix';
#$courtiers[md5('hsc_devisprox')] = 'hsc_devisprox';
$courtiers[md5('hsc_placedesleads')] = 'hsc_placedesleads';
$courtiers[md5('hsc_placedesleads_scv2')] = 'hsc_placedesleads_scv2';
$courtiers[md5('hsc_placedesleads_fonc')] = 'hsc_placedesleads_fonc';
$courtiers[md5('hsc_platinium')] = 'hsc_platinium';
#$courtiers[md5('hsc_boursedescredits')] = 'hsc_boursedescredits';
#$courtiers[md5('hsc_bdc_conso')] = 'hsc_bdc_conso';
#$courtiers[md5('hsc_bcfinance')] = 'hsc_bcfinance';
#$courtiers[md5('hsc_panoranet')] = 'hsc_panoranet';
$courtiers[md5('hsc_credit_immo')] = 'hsc_credit_immo';
$courtiers[md5('hsc_central_finance')] = 'hsc_central_finance';
$courtiers[md5('hsc_Central_fi-propr')] = 'hsc_Central_fi-propr';
$courtiers[md5('hsc_Rouaix-exclusif')] = 'hsc_Rouaix-exclusif';
$courtiers[md5('hsc_rouaixminirac')] = 'hsc_rouaixminirac';
#$courtiers[md5('hsc_impact1')] = 'hsc_impact1';
#$courtiers[md5('hsc_impact2')] = 'hsc_impact2';
$courtiers[md5('hsc_devisprox')] = 'hsc_devisprox';
$courtiers[md5('hsc_happycredit')] = 'hsc_happycredit';


$liste_prix = array(
	'hsc_rouaix' => 16.80, //
	//   'hsc_empruntis' => 6.50, //
	//'impact1' => 8.50, //   -7% a la fin
	#'hsc_solutioncredit' => 12.00, //
	#'hsc_rescuefinance' => 20.00,
	'hsc_Central_fi-propr' => 38.00, //
	'boursedescredits' => 11.50, //
	'boursedescredits-conso' => 13.50, //
	#'hsc_prefeo' => 15.52, //
#	'dan' => 9,
	// 'nouvodepart' => 17.00, //
	'hsc_happycredit'=> 20.00,
	'platinium' => 26.5, //
	'hsc_platinium' => 26.50,
    'hsc_rouaixminirac' => 4.50,
    'hsc_Rouaix-exclusif' => 85.00,
	'hsc_credit_immo' => 19.00,
    'qazle'=> 19.00,
	'hsc_central_finance' => 28.00,
  
);
$liste_reduction_mois = array( //
#	'impact1' => '(%s / 1.07)', //
	#'' => '(%s / 1.10)', // equation en format sprintf
);
// reset
$l = array();
$l['http_autofull'] = HTTP_AUTOFULL;
// get min date
$t_min_ym = '201601';
// eviter les embruilles
if ($t_min_ym > $t_cy.$t_cm) {
	exit('ATTENTION ! Les statistiques pour <em>'.fix_strftime($t_c_ymd, '%B %Y').'</em> ne sont pas disponibles.');
}
$q = $db_sp->query("SELECT MIN(DATE_FORMAT(`date`, '%Y%m')) as `date` FROM `stats_leads_courtiers` LIMIT 1;");
if ((bool)$q->rowCount()) {
	$q = $q->fetch();
	!is_null($q['date']) and $t_min_ym = $q['date'];
}
//is_resource($q) and mysql_free_result($q);
unset($q);
// thead
$t_ym > $t_min_ym and $l['href_prev_month'] = '&laquo; <a href="'.INDEX.'?ym='.$t_lm.'">'.fix_strftime($t_lm.'01', '%B %Y').'</a>';

$t_ym < date('Ym') and $l['href_next_month'] = '<a href="'.INDEX.'?ym='.$t_nm.'">'.fix_strftime($t_nm.'01', '%B %Y').'</a> &raquo;';

$t_ym == date('Ym') and $l['href_next_month'] = '<a href="'.INDEX.'">actualizer (F5)</a>';
if (isset($_GET['ym'])){
	$debut=1;
	$fin=$t_cm_total_days;
}
else{
	$debut=date('j');
	$fin=$debut;
}
for ($d = $debut; $d <= $fin; $d++) {
	$d = str_pad($d, 2, '0', STR_PAD_LEFT);
	$l['ths'][] = array( //
		'day' => substr(fix_strftime($t_cy.'-'.$t_cm.'-'.$d, '%a'), 0, 2), //
		'num' => $d, //
	);
}
unset($d);
$l['currently_month'] = fix_strftime($t_c_ymd, '%B %Y');
$l['total_month'] = 0;
# total proprietaires, locataires
$l['total_proprietaires'] = $l['total_locataires'] = 0;
# montant total
$l['montant_total'] = 0;
$l['tfs'] = array();
$l['tfg'] = array();
if (!(bool)count($courtiers)) {
	$l['tfs'][0] = array('colspan' => ' colspan="'.$t_cm_total_days.'"');
	$l['tfg'][0] = array('colspan' => ' colspan="'.$t_cm_total_days.'"');
	$l['tbody'][0]['tbs'][0] = array('colspan' => ' colspan="'.$t_cm_total_days.'"', 'c_total_day' => 'aucun résultat');
}
// href
$t_ym != substr($t_ymd, 0, 6) and $l['href_index'] = '&raquo; <a href="'.INDEX.'">mois en cours</a>';
print '';
flush();
// process websites
foreach ($courtiers as $a => $b) {
	# md5 login
	$_md5 = md5($b);
	$login="anonymous";
	if (isset($logins[$_md5]))
	$login=$logins[$_md5];
	$password="anonymous";
	if (isset($passwords[$_md5]))
	$password=$passwords[$_md5];
	// reset
	$_l = array();
	$_l['c_idcli'] = $a and $_l['c_login'] = $b;
	$_l['c_login'] = sprintf('<a href="%s?check_again=%s&amp;ym=%d">re-vérifie</a>', INDEX, $b, $t_ym).$_l['c_login'];
	// if check again
	if (isset($_GET['check_again']) and $_GET['check_again'] == $b) {
		# delete all stats for this courtier and this month
		$q = sprintf("DELETE FROM `stats_leads_courtiers` WHERE `code_courtier` = '%s' AND DATE_FORMAT(`date`, '%%Y%%m') = '%d';", $b, $t_ym);
		$db_sp->query($q);
		unset($q);
		# optimize table
		$db_sp->query("OPTIMIZE TABLE `stats_leads_courtiers`;");
		# delete all stats for this courtier and this month
		$q = sprintf("DELETE FROM `stats_leads_vendus` WHERE `code_courtier` = '%s' AND DATE_FORMAT(`vendu_le`, '%%Y%%m') = '%d';", $b, $t_ym);
		$db_sp->query($q);
		unset($q);
		# optimize table
		$db_sp->query("OPTIMIZE TABLE `stats_leads_vendus`;");
	}
	$_l['c_total_month'] = 0;
	# total proprietaires, locataires
	$_l['c_t_p'] = $_l['c_t_l'] = 0;
   
	# montant total
	$_l['c_m_t'] = 0.00;
	// foreach each day of month for this hostname
	if (isset($_GET['ym'])){
		$debut=1;
		$fin=$t_cm_total_days;
	}
	else{
		$debut=date('j');
		$fin=$debut;
	}
	for ($d = $debut; $d <=$fin ; $d++) {
		// fix day
		$d = str_pad($d, 2, '0', STR_PAD_LEFT);
		// urlDossier
		$urlDossier = sprintf('http://www.rachatdecredit.org/script_courtier/dossier/%s/dossier_%02d_%02d_%04d.csv', $_md5, $d, $t_cm, $t_cy);
		#debug($urlDossier.'<br />', true);
		// reset cols
		$__l = array();
		$__l['c_total_day'] = 0;
		$__l['g_total_day'] = 0;
		// sum of column
		!isset($l['tfs'][$d]) and $l['tfs'][$d]['total_day'] = 0;
		!isset($l['tfg'][$d]) and $l['tfg'][$d]['g_total_day'] = 0;
		if ($t_ymd >= $t_cy.$t_cm.$d) {
			// fix prix
			// if ($t_cy.$t_cm.$d >= '20130711') {
			//$b == 'hsc_solutioncredit' and $liste_prix[$b] = 10.00;
			//$b == 'hsc_prefeo' and $liste_prix[$b] = 14.00;
			//}
		//	if ($t_cy.$t_cm.$d >= '20140819') {
//				$b == 'lasolutionavoscredits' and $liste_prix[$b] = 10.00;
//			}

			if ($t_cy.$t_cm.$d >= '20141101') {
				$b == 'hsc_rouaix' and $liste_prix[$b] = 16.80;
			}

		//	if ($t_cy.$t_cm.$d >= '20150901') {
//				$b == 'impact1' and $liste_prix[$b] = 12.00;
//			}
			// if is already indexed
			$q = sprintf("SELECT `total_day`, `total_immo`, `total_conso`, `factures`, `montant_total` FROM `stats_leads_courtiers` WHERE `code_courtier` = '%s' and `date` = '%04d-%02d-%02d' LIMIT 1;", $b, $t_cy, $t_cm, $d);
			$q = $db_sp->query($q);
			if ((bool)$q->rowCount()) {
				$q = $q->fetch();
				$__l['c_total_day'] = $q['total_day'];
				$_l['c_t_p'] += $q['total_immo'];
				$_l['c_t_l'] += $q['total_conso'];
				$_l['c_m_t'] += $q['montant_total'];
				$__l['g_total_day'] += $q['montant_total'];
			}
			else {
				// pour les hors script_courtier
				//if (substr($b, 0, 4) == 'hsc_' and strlen($a) == 32) {
				if ((substr($b, 0, 4) == 'hsc_' || $b=='impact1') && strlen($a) == 32) {
					if ($b=='impact1') $b='hsc_impact1';
					switch (substr($b, 4)):
                    
                    	case 'Rouaix exclusif PAR-335-00-69-00':
						$t_string_proprietaire = 's:8:"logement";i:1';
						$t_string_locataire = 's:8:"logement";i:2';
						$t_string_clause = "AND `info`='ok'";
						$t_string_regexp = '';
						break;
                    
						case 'rouaix':
						$t_string_proprietaire = 's:8:"logement";i:1';
						$t_string_locataire = 's:8:"logement";i:2';
						$t_string_clause = "AND `info` LIKE '%succes : ok%'";
						$t_string_regexp = '';
						break;
					
						case 'devisprox':
						$t_string_proprietaire = 's:9:"locataire";i:1';
						$t_string_locataire = 's:9:"locataire";i:2';
						$t_string_clause = "AND `info`='OK'";
						$t_string_regexp = '';
						break;
						case 'placedesleads':
						$t_string_proprietaire = 'reference_product_refunding_credit_real_estate_situation";s:1:"1"';
						$t_string_locataire = 'reference_product_refunding_credit_real_estate_situation";s:1:"2"';
						$t_string_clause = "AND `info` = '1'";
						$t_string_regexp = '';
						break;
						case 'placedesleads_scv2':
						$t_string_proprietaire = 'reference_product_refunding_credit_real_estate_situation";s:1:"1"';
						$t_string_locataire = 'reference_product_refunding_credit_real_estate_situation";s:1:"2"';
						$t_string_clause = "AND `info` = '1'";
						$t_string_regexp = '';
						break;
						case 'placedesleads_fonc':
						$t_string_proprietaire = 'reference_product_refunding_credit_real_estate_situation";s:1:"1"';
						$t_string_locataire = 'reference_product_refunding_credit_real_estate_situation";s:1:"2"';
						$t_string_clause = "AND `info` = '1'";
						$t_string_regexp = '';
						break;
						case 'platinium':
						$t_string_proprietaire = 'ProLocHeb";s:3:"pro"';
						$t_string_locataire = 'ProLocHeb";s:3:"loc"';
						$t_string_clause = "AND `info` = 'OK'";
						$t_string_regexp = '';
						break;
					//	case 'prefeo':
//						$t_string_proprietaire = 'visitor_type";s:1:"4';
//						$t_string_locataire = 'visitor_type";s:1:"1';
//						$t_string_clause = "AND LOWER(`info`) LIKE '%ok%'";
//						$t_string_regexp = '';
//						break;
//
//						case 'boursedescredits':
//						$t_string_proprietaire = 'statut_logement";s:1:"2';
//						$t_string_locataire = 'statut_logement";s:1:"1';
//						$t_string_clause = "AND SUBSTRING(`info`,1,18)='new file insertion'";
//						$t_string_regexp = '';
//						break;
//						case 'bdc_conso':
//						$t_string_proprietaire = 'statut_logement";s:1:"2';
//						$t_string_locataire = 'statut_logement";s:1:"1';
//						$t_string_clause = "AND SUBSTRING(`info`,1,18)='new file insertion'";
//						$t_string_regexp = '';
//						break;
//
//						case 'panoranet':
//						$t_string_proprietaire = 'Emp1_Qual_Logement";s:1:"1';
//						$t_string_locataire = 'Emp1_Qual_Logement";s:1:"2';
//						$t_string_clause = "AND `info`='ok'";
//						$t_string_regexp = '';
//						break;

						case 'central_finance':
						$t_string_proprietaire = 'proprietaire';
						$t_string_locataire = 'locataire';
						$t_string_clause = "AND `info`='ok'";
						$t_string_regexp = '';
						break;
                        
                        	case 'Central_fi-propr':
						$t_string_proprietaire = 'proprietaire';
						$t_string_locataire = 'locataire';
						$t_string_clause = "AND `info`='ok'";
						$t_string_regexp = '';
						break;
					//	case 'neodevis_conso':
//						$t_string_proprietaire = 'statut_residence_principale";i:5';// 5 prorpiétaire credit payé donc rachat conso
//						$t_string_locataire = 'statut_residence_principale";i:2';
//						$t_string_clause = "AND `info`='le lead a ete transfere avec succes'";
//						$t_string_regexp = '';
//						break;
//						case 'neodevis_immo':
//						$t_string_proprietaire = 'statut_residence_principale";i:1';// 1 proprietaire credit encours donc rachat immo
//						$t_string_locataire = 'statut_residence_principale";i:2';
//						$t_string_clause = "AND `info`='le lead a ete transfere avec succes'";
//						$t_string_regexp = '';
//						break;
                        case 'rouaixminirac':
							$t_string_proprietaire = 'situation";s:1:"1';
							$t_string_locataire = 'situation";s:1:"2';
							$t_string_clause = "AND `info`='ok'";
							$t_string_regexp = '';
							break;
						default:
						$t_string_proprietaire = 'ropri';
						$t_string_locataire = 'ocatair';
						$t_string_clause = "AND `info` LIKE '%ok%'";
						$t_string_regexp = '';
					endswitch;
                    
					$q1 = sprintf("SELECT
						COUNT(DISTINCT `id_devis`) AS `total_day`,
						SUM(IF(`query` LIKE '%%%s%%', 1, 0)) as `total_immo`,
						SUM(IF(`query` LIKE '%%%s%%', 1, 0)) as `total_conso`
						FROM `leads_courtiers`
						WHERE LEFT(`transmis_le`, 10) /*DATE_FORMAT(`transmis_le`, '%%Y%%m%%d')*/ = '%04d-%02d-%02d'
						AND `status` = 'ok'
						AND (`code_courtier` LIKE '%s' OR `code_courtier` LIKE '%s')
						%s
						GROUP BY LEFT(`transmis_le`, 10) /*DATE_FORMAT(`transmis_le`, '%%Y%%m%%d')*/
						LIMIT 1
						;", $t_string_proprietaire, $t_string_locataire, $t_cy, $t_cm, $d, substr($b, 4), $b, $t_string_clause);
						#debug(PHP_EOL);
						#substr($b, 4) == 'prefeo' and debug($q1, true);
						$q1 = $db_sp->query($q1);
						if ((bool)$q1->rowCount()) {
							$q1 = $q1->fetch();
							$__l['c_total_day'] = $q1['total_day'];
							$_l['c_t_p'] += $q1['total_immo'];
							$_l['c_t_l'] += $q1['total_conso'];
							// montant total
							if (isset($liste_prix[$b]) and $liste_prix[$b] > 0) {
								$_l['c_m_t'] += number_format(($__l['c_total_day'] * $liste_prix[$b]), 2, '.', '');
								$__l['g_total_day'] += number_format(($__l['c_total_day'] * $liste_prix[$b]), 2, '.', '');
							}
							// stats leads vendus
							$q2 = sprintf("SELECT `id_devis` as `ident`, `email`, DATE_FORMAT(`transmis_le`, '%%Y-%%m-%%d') as `vendu_le`
							FROM `leads_courtiers`
							WHERE LEFT(`transmis_le`, 10) /*DATE_FORMAT(`transmis_le`, '%%Y%%m%%d')*/ = '%04d-%02d-%02d'
							AND `code_courtier` = '%s'
							AND `status` = 'ok'
							%s
							GROUP BY `id_devis` /*ASC*/
							;", $t_cy, $t_cm, $d, substr($b, 4), $t_string_clause);
							#debug(PHP_EOL);
							#debug($q2, true);
							$q2 = $db_sp->query($q2);
							if ((bool)$q2->rowCount()) {
								while ($r = $q2->fetch()) {
									// check if exists
									$q3 = sprintf("SELECT `id` FROM `stats_leads_vendus` WHERE `ident` = '%d' AND `code_courtier` = '%s' /*AND `email` = '%s' AND `vendu_le` = '%s'*/ LIMIT 1;", $r['ident'], $b, $r['email'], $r['vendu_le']);
									#debug(PHP_EOL.PHP_EOL);
									#debug($q3);
									$q3 = $db_sp->query($q3);
									if (!(bool)$q3->rowCount()) {
										$t1 = array();
										#$t1['id'] = null;
										$t1['email'] = $r['email'];
										$t1['prix'] = 0.00;
										$t1['code_courtier'] = $b;
										$t1['ident'] = $r['ident'];
										$t1['vendu_le'] = $r['vendu_le'];
										# calculate prix
										isset($liste_prix[$b]) and $liste_prix[$b] > 0 and $t1['prix'] = number_format($liste_prix[$b], 2, '.', '');
										// run query
										$t1 = queryInsertRow('stats_leads_vendus', $t1);
										$db_sp->query($t1);
										// optimize
										unset($t1);
									}
									// optimize
									//is_resource($q3) and mysql_free_result($q3);
									unset($q3);
								}
								unset($r);
							}
							// optimize
							//is_resource($q2) and mysql_free_result($q2);
							unset($q2);
						}
						// optimize
						//is_resource($q1) and mysql_free_result($q1);
						unset($q1);
						unset($t_string_proprietaire, $t_string_locataire, $t_string_clause, $t_string_regexp);
					}
					// else
					else {
                        
                        if ($b == 'docker22'){
                            
                            $ymd = substr($t_cy.$t_cm.$d, 2);
                            $q1 = sprintf("SELECT * FROM `dossier` WHERE `date` = '%s' ;", $ymd);
                            $q1 = $db_sp->query($q1);

                            if ((bool)$q1->rowCount()) {
                                while ($t1 = $q1->fetch()) {
                                    $__l['c_total_day']++;

                                    if(isset($t1['total_solde_pret_immo_rachete']) && $t1['total_solde_pret_immo_rachete'] > 0){
                                         $_l['c_t_p']++;
                                    }

                                    if(isset($t1['total_solde_pret_conso_racheter']) && $t1['total_solde_pret_conso_racheter'] > 0){
                                         $_l['c_t_l']++;
                                    }

                                }

                                // only for yesterday
                                if ($t_ymd > $t_cy.$t_cm.$d) {
                                    #$t['id'] = null;
                                    $t['code_courtier'] = $b;
                                    $t['date'] = sprintf('%04d-%02d-%02d', $t_cy, $t_cm, $d);
                                    $t['total_day'] = $__l['c_total_day'];
                                    # already set #_$t['total_immo'] =;
                                    # already set #_$t['total_conso'] =;
                                    # not used $t['factures'] = 'non';
                                    # already set #_$t['montant_total'] =;
                                    // run query
                                    $t = queryInsertRow('stats_leads_courtiers', $t);
                                    #debug($t, true);
                                    $db_sp->query($t);
                                }
                                // optimize
                                unset($t);
                            }
                            else /*if ((string )end($t_matches[1]) == '404')*/ {
                                #debug('#'.__line__.' - '.$urlDossier.' - '.(string )end($t_matches[1]));
                                #debug(PHP_EOL.PHP_EOL);
                                // only for yesterday
                                if ($t_ymd > $t_cy.$t_cm.$d) {
                                    $t = array();
                                    #$t['id'] = null;
                                    $t['code_courtier'] = $b;
                                    $t['date'] = sprintf('%04d-%02d-%02d', $t_cy, $t_cm, $d);
                                    #$t['total_day'] = '0';
                                    # already set #_$t['total_immo'] =;
                                    # already set #_$t['total_conso'] =;
                                    # not used $t['factures'] = 'non';
                                    # already set #_$t['montant_total'] =;
                                    // run query
                                    $t = queryInsertRow('stats_leads_courtiers', $t);
                                    #debug($t, true);
                                    $db_sp->query($t);
                                    // optimize
                                    unset($t);
                                }
                            }
                            // optimize
                            unset($t_matches);
                        }
                    }
					
				}
				// optimize
				//is_resource($q) and mysql_free_result($q);
				unset($q);
			}
			$_l['c_total_month'] += $__l['c_total_day'];
			// sum of column
			$l['tfs'][$d]['total_day'] += $__l['c_total_day'];
			$l['tfg'][$d]['g_total_day'] += $__l['g_total_day'];
			(substr($b, 0, 4) == 'hsc_' and strlen($a) == 32) or !(bool)$__l['c_total_day'] or $__l['c_csv'] = sprintf('<a href="%s" target="_blank" title="Fichier CSV">.</a>', $urlDossier);
			unset($urlDossier);
			// append
			$_l['tbs'][] = $__l;
			unset($__l);
			flush();
		}
		unset($d);
		// clean up
		unset($_md5);
		// show price (la sfarsit-ul buclei)
		if (isset($liste_prix[$b]) and $liste_prix[$b] > 0) {
			if (isset($liste_reduction_mois[$b])) {
				$_l['c_login'] = '<em title="Réduction en fin de mois : '.$liste_reduction_mois[$b].'">'.number_format($liste_prix[$b], 2, '.', '').' &euro;</em>'.$_l['c_login'];
			}
			else {
				$_l['c_login'] = '<em>'.number_format($liste_prix[$b], 2, '.', '').' &euro;</em>'.$_l['c_login'];
			}
		}
		// reductions en fin de moi
		if (isset($liste_reduction_mois[$b]) and $_l['c_m_t'] > 0) {
			// fix
			$_l['c_m_t'] = number_format($_l['c_m_t'], 2, '.', '');
			// calculate
			$_l['c_m_t'] = eval('return '.sprintf($liste_reduction_mois[$b], $_l['c_m_t']).';');
		}
		// fix
		$_l['c_m_t'] = number_format($_l['c_m_t'], 2, '.', '');
		// sum of month
		$_l['c_total_month'] > 0 and $l['total_month'] += $_l['c_total_month'];
		# subtotal
		$_l['c_t_p'] > 0 and $l['total_proprietaires'] += $_l['c_t_p'];
		$_l['c_t_l'] > 0 and $l['total_locataires'] += $_l['c_t_l'];
		# montant
		$_l['c_m_t'] > 0 and $l['montant_total'] += $_l['c_m_t'];
		// append
		$l['tbody'][] = $_l;
		unset($_l);
		flush();
		if (number_format((microtime(true) - FILE_START_TIME), 0) > 25) {
			print '<p style="color:red;text-decoration:blink;font-weight:bold;margin:0 auto; text-align:center;width:100%">ATTENTION !!! Risque de ralentisement du serveur SQL.</p>';   
			flush();
			#break;
		}
	}
	unset($courtiers, $a, $b);
	// optimize
	unset($liste_prix, $liste_reduction_mois);
	// fix
	$l['montant_total'] = number_format($l['montant_total'], 2, '.', ' ');
	// parse
	//----------------------------modification 2015-06-22--------------------------------------------------------
	//rajout test cli pour affichage
	if (substr($sapi_type, 0, 3) !== 'cli') {
		print $parser->parse('../tpl/apps_stats_distributions.tpl', $l);
	}
	//---------------------------- fin modification 2015-06-22--------------------------------------------------------
	unset($l);
	flush();
	// optimization automatique de la BD
	$db_sp->query(sprintf("DELETE FROM `stats_leads_courtiers` WHERE DATE_FORMAT(`date`, '%%Y%%m') < '%d';", $t_min_ym));
	$db_sp->query("OPTIMIZE TABLE `stats_leads_courtiers`;");
	// close connection with db
	//mysql_ping($db_rc) and mysql_close($db_rc);
	unset($db_sp);
	// infos output
	print sprintf('<br />Fichier %s exécuté le %s', INDEX, fix_strftime(date('Y-m-d H:i:s'), '%d %B %Y à', true));
	print sprintf('<br />Execution time : %s sec.', number_format((microtime(true) - FILE_START_TIME), 4));
	print sprintf('<br />Memory usage : start %s; end %s; real %s', convert_size(FILE_START_MEMORY), convert_size(memory_get_usage()), convert_size(memory_get_usage(true)));
	ob_end_flush();
	// ~EOF~
