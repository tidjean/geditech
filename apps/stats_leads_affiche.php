<?php
// restrict acces
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
	header('WWW-Authenticate: Basic realm="Restricted area"');
	header('HTTP/1.0 401 Unauthorized');
	print 'Unauthorized area';
	exit(0);
}
# refresh
header('Refresh:3600;url='.basename(__file__));
// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
// includes
include_once ('../inc/initializing.inc');
include_once ('../inc/functions.inc');
include_once ('../inc/lib.parser.inc');
// HTML URI constants
define('HTTP_HOST', env('HTTP_HOST'));
define('HTTP_PROTOCOL', 'http'.(env('HTTPS')?'s':'').'://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');
// include constants
include_once ('../inc/http.inc');
// Classes
$parser = new Parser;
// connect to db rachatdecredit.org
/*
$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
mysql_select_db('rachatde');
mysql_ping($db_rc) or die('Not connected on RDC');
#$db_rc->query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;");
*/
include_once('../inc/db_sqlprive.inc');
// request
$t_ym = ((isset($_GET['ym']) and ctype_digit($_GET['ym']) and strlen($_GET['ym']) == 6 and $_GET['ym'] >= 201311)?$_GET['ym']:date('Ym'));
// currently
$t_cd = date('d');
$t_cm = substr($t_ym, -2);
$t_cy = substr($t_ym, 0, 4);
// currently ymd
$t_c_ymd = $t_cy.'-'.$t_cm.'-'.$t_cd;
$t_cymd = $t_cy.$t_cm.$t_cd;
$t_ymd = date('Ymd');
// previous month
$t_lm = date('Ym', strtotime('last month', strtotime($t_cy.'-'.$t_cm.'-01')));
// next month
$t_nm = date('Ym', strtotime('next month', strtotime($t_cy.'-'.$t_cm.'-01')));
// get total days number for currently month
$t_cm_total_days = intval(date("t", strtotime($t_c_ymd)));
// reset
$websites = array();
// get websites from dossier table this month on this year
$q1 = sprintf("SELECT `a`.`num` as `a_num`, `d`.`num` as `d_num`, `a`.`Url` as `a_url`
FROM `dossier` `d`
LEFT JOIN `affiliers` `a` ON `a`.`num` = `d`.`num`
WHERE `d`.`date` LIKE '%d%%' AND `d`.`num` NOT IN ('') AND `d`.`num` NOT LIKE '%% %%'
GROUP BY `d`.`num`
ORDER BY `d`.`num` ASC
;", substr($t_cy, -2).$t_cm);
#debug($q, true);
// run query
//echo $q1;

$q = $db_sp->query($q1);
// if results
if ((bool)$q->rowCount()) {
	// while
	while ($r = $q->fetch()) {
		// if d_num is numeric
		//print_r($r);
		//echo "<br>";
		if (is_numeric($r['d_num'])) {
			// if affilie
			if (!is_null($r['a_url']) && !empty($r['a_url'])) {
				$r['hostname'] = $r['a_url'] and $r['num'] = $r['a_num'];
			}
			// else
			else {
				$r['hostname'] = $r['num'] = $r['d_num'];
			}
		}
		else {
			$r['hostname'] = $r['d_num'] and $r['num'] = null;
		}
		//echo $r['hostname']."<hr>";
		// if hostname is not numeric
		if (!is_numeric($r['hostname'])) {
			// fix
			$r['hostname'] = strtolower($r['hostname']);
			// pregmatch
			preg_match('~^((?P<scheme>[^:/?#]+):(//))?((\\3|//)?(?:(?P<user>[^:]+):(?P<pass>[^@]+)@)?(?P<host>[^/?:#]*))(:(?P<port>\\d+))?(?P<path>[^?#]*)(\\?(?P<query>[^#]*))?(#(?P<fragment>.*))?~u', $r['hostname'], $t);
				// get
				$r['hostname'] = $t['host'];
				unset($t);
				# delete www.
				$r['hostname'] = str_replace('www.', '', $r['hostname']);
				// set
				if ($r['hostname'] != '') {
					(is_null($r['num']) and $websites[] = $r['hostname']) or $websites['#'.$r['num']] = $r['hostname'];
				}
			}
			else {
				// set
				$r['hostname'] != '' and $websites[] = (int)$r['hostname'];
			}

		}

		unset($r);
	}
	//is_resource($q) and mysql_free_result($q);
	unset($q);
	//print_r($websites);
	//$websites=array();
	//$websites=$test_sites;
	//print_r($websites);

	$count_values_websites=array_count_values($websites);
	if ($count_values_websites['geditech.com']>1){
		$websites=array_unique($websites);
		$websites[]='www.geditech.com';
	}
	$count_values_websites=array_count_values($websites);
	foreach ($count_values_websites as $key => $value){
		if ($value>1) echo "<h3>Doublon site : $key</h3><hr>";
	}
	//print_r($websites);
	//sort($websites);
	/* *
	// all websites that not registered into affiliers table
	!in_array('geditech.com', $websites) and $websites[] = 'geditech.com';
	!in_array('123finances.eu', $websites) and $websites[] = '123finances.eu';
	!in_array('tousnoscredits.com', $websites) and $websites[] = 'tousnoscredits.com';
	!in_array('nouvodepart.com', $websites) and $websites[] = 'nouvodepart.com';
	!in_array('regroupez-vos-credits.fr', $websites) and $websites[] = 'regroupez-vos-credits.fr';
	!in_array('monrachatdecredit.org', $websites) and $websites[] = 'monrachatdecredit.org';
	!in_array('prosante-finances.fr', $websites) and $websites[] = 'prosante-finances.fr';
	!in_array('regroupementdescredits.fr', $websites) and $websites[] = 'regroupementdescredits.fr';
	!in_array('rachatdecredit.org', $websites) and $websites[] = 'rachatdecredit.org';
	#!in_array('',$websites) and $websites[] = '';
	/**/
	// normalize
	# error if sort
	# _sort($websites);
	# error if array_unique
	#_$websites = array_unique($websites);
	#debug($websites, true);
	// reset
	$l = array();
	$l['http_autofull'] = HTTP_AUTOFULL;
	// thead
	$t_ym > 201311 and $l['href_prev_month'] = '&laquo; <a href="'.INDEX.'?ym='.$t_lm.'">'.fix_strftime($t_lm.'01', '%B %Y').'</a>';
	$t_ym < date('Ym') and $l['href_next_month'] = '<a href="'.INDEX.'?ym='.$t_nm.'">'.fix_strftime($t_nm.'01', '%B %Y').'</a> &raquo;';
	$t_ym == date('Ym') and $l['href_next_month'] = '<a href="'.INDEX.'">actualizer (F5)</a>';
	for ($d = 1; $d <= $t_cm_total_days; $d++) {
		$d = str_pad($d, 2, '0', STR_PAD_LEFT);
		$l['ths'][] = array( //
			'day' => substr(fix_strftime($t_cy.'-'.$t_cm.'-'.$d, '%a'), 0, 2), //
			'num' => $d, //
		);
	}
	unset($d, $t);
	$l['currently_month'] = fix_strftime($t_c_ymd, '%B %Y');
	$l['total_month'] = 0;
	# total hypo, conso, renego, ficp+ib, gain, gain moyen
	$l['total_hypo'] = $l['total_hypo_ficp'] = $l['total_renego'] = $l['total_renego_ficp'] = $l['total_conso'] = $l['total_conso_ficp'] = $l['total_ficp'] = $l['total_gains'] = 0;
	$l['tfs'] = array();
	if (!(bool)count($websites)) {
		$l['tfs'][0] = array('colspan' => ' colspan="'.$t_cm_total_days.'"');
		$l['tbody'][0]['tbs'][0] = array('colspan' => ' colspan="'.$t_cm_total_days.'"', 'w_total_day' => 'aucun résultat');
	}
	// href
	$t_ym != substr($t_ymd, 0, 6) and $l['href_index'] = '&raquo; <a href="'.INDEX.'">mois en cours</a>';
	/*
	echo $q1."<br>";
	echo "<hr>";
	var_dump($websites);
	echo "<hr>";
	*/
	// process websites
	foreach ($websites as $a => $b) {
		// reset
		$_l = array();
		$_l['w_hostname'] = $_l['w_hostname_substr'] = $b;
		#strlen($b) > 20 and $_l['w_hostname_substr'] = substr($b, 0, 17).'...';
		$_l['w_total_month'] = 0;
		# total hypo, conso, renego, ficp+ib, gain, gain moyen
		$_l['w_t_h'] = $_l['w_t_c'] = $_l['w_t_r'] =$_l['w_t_v']= $_l['w_t_f_h'] = $_l['w_t_f_c'] =$_l['w_t_f_r'] =$_l['w_t_f']= $_l['w_t_e'] =$_l['w_t_g'] = $_l['w_t_ga']=0;
		// foreach each day of month for this hostname
		for ($d = 1; $d <= $t_cm_total_days; $d++) {
			// fix day
			$d = str_pad($d, 2, '0', STR_PAD_LEFT);
			// reset cols
			$__l = array();
			$__l['w_total_day'] = 0;
			// sum of column
			!isset($l['tfs'][$d]) and $l['tfs'][$d]['total_day'] = 0;
			if ($t_ymd >= $t_cy.$t_cm.$d) {
				$q = sprintf("SELECT ident,email,
				IF(CAST(`total_solde_pret_immo_rachete` as unsigned) > 0, 1,0) AS `hypo`,
				IF(CAST(`total_solde_pret_conso_racheter` as unsigned) >0, 1,0) AS `conso`,
				IF(
					IF(CAST(`total_solde_pret_immo_rachete` as unsigned) > 0, 1,0) +
					IF(CAST(`total_solde_pret_conso_racheter` as unsigned) >0, 1,0)
					=2,1,0)AS `renego`,
					IF(LOWER(`d`.`moyen_connu`) = 'oui', 1, 0)+IF(LOWER(`d`.`autres`) = 'oui', 1, 0) as `ficp`
					FROM `dossier` `d`
					WHERE `d`.`date` = '%d'
					AND (`d`.`num` = '%d' OR `d`.`num` = '%s')
					AND email LIKE '%%@%%'
					GROUP BY LOWER(`d`.email)
					;", substr($t_cy, -2).$t_cm.$d, (is_numeric($a)?0:substr($a, 1)), $b);
					//echo $q."<hr>";
					//AND email LIKE '%%@%%'
					#debug($q.PHP_EOL, true);
					$q = $db_sp->query($q);

					if ((bool)$q->rowCount()) {
						while ($r = $q->fetch()){
							$explode_email=explode('@',$r['email']);
							$domain=$explode_email[1];
							//if (filter_var($r['email'], FILTER_VALIDATE_EMAIL) && checkdnsrr($domain, 'MX')) {
							$__l['w_total_day']++;
							$_l['w_total_month']++;
							if ($r['hypo']==1 && $r['renego']==0){
								$_l['w_t_h']++;
								if($r['ficp']==1){
									$_l['w_t_f_h']++;
									$_l['w_t_f']++;
								}
							}
							if ($r['conso']==1 && $r['renego']==0){
								$_l['w_t_c']++;
								if($r['ficp']==1){
									$_l['w_t_f_c']++;
									$_l['w_t_f']++;
								}
							}
							if ($r['renego']==1){
								$_l['w_t_r']++;
								if($r['ficp']==1){
									$_l['w_t_f_r']++;
									$_l['w_t_f']++;
								}
							}
							if ($r['hypo']+$r['conso']==0){
								$_l['w_t_v']++;
							}
							//}
							/*
							else{
							$affiche_num=(is_numeric($a)?0:substr($a, 1));
							if ($affiche_num==0) $affiche_num=$b;
							echo "num : ".$affiche_num." ".$r['email']." ".$r['ident']."<br>";
							$_l['w_t_e']++;
						}
						*/
					}
				}
				//is_resource($q) and mysql_free_result($q);
				unset($q);
			}
			// sum of column
			$l['tfs'][$d]['total_day'] += $__l['w_total_day'];

			// append
			$_l['tbs'][] = $__l;
			unset($__l);
		}
		unset($d, $t);
		//if ($_l['w_total_month']!=($_l['w_t_l']+$_l['w_t_p'])) echo "<hr>$a|$b| ".($_l['w_total_month']-($_l['w_t_l']+$_l['w_t_p']))."<hr>";
		$q = sprintf("SELECT  IFNULL(SUM(`slv`.`prix`),0) as `total_gains`
		FROM `dossier` `d`
		RIGHT JOIN `stats_leads_vendus` `slv` ON `slv`.`ident` = d.ident
		WHERE `d`.`date` LIKE '%d%%'
		AND (`d`.`num` = '%d' OR `d`.`num` = '%s')
		", substr($t_cy, -2).$t_cm, (is_numeric($a)?0:substr($a, 1)), $b);
		#debug($q.PHP_EOL, true);
		$q = $db_sp->query($q);

		if ((bool)$q->rowCount()) {
			$q = $q->fetch();
			$_l['w_t_g'] = number_format($q['total_gains'], 2,'.',' ');
			$_l['w_t_ga']= number_format(($q['total_gains']/$_l['w_total_month']),2);
		}
		//is_resource($q) and mysql_free_result($q);
		unset($q);
		// sum of month
		$l['total_month'] += $_l['w_total_month'];
		$l['total_hypo'] += $_l['w_t_h'];
		$l['total_hypo_ficp'] += $_l['w_t_f_h'];
		$l['total_conso'] += $_l['w_t_c'];
		$l['total_conso_ficp'] += $_l['w_t_f_c'];
		$l['total_renego'] += $_l['w_t_r'];
		$l['total_renego_ficp'] += $_l['w_t_f_r'];
		$l['total_crd_abs'] += $_l['w_t_v'];
		$l['total_ficp'] += $_l['w_t_f'];
		$l['total_gains'] += $_l['w_t_g'];
		//$l['total_email'] += $_l['w_t_e'];
		// append
		$l['tbody'][] = $_l;
		unset($_l);
	}

	$l['total_gains_moyen'] = number_format($l['total_gains']/$l['total_month'],2,'.',' ');
	$l['total_gains'] = number_format($l['total_gains'],2,'.',' ');
	$l['total_hypo']=number_format($l['total_hypo'],0,'.',' ');
	$l['total_conso']=number_format($l['total_conso'],0,'.',' ');
	$l['total_renego']=number_format($l['total_renego'],0,'.',' ');
	unset($websites, $a, $b);
	// parse
	print $parser->parse('../tpl/apps_stats_leads_affiche.tpl', $l);
	unset($l);
	// close connection with db
	//mysql_ping($db_rc) and mysql_close($db_rc);
	unset($db_sp);
	// ~EOF~
