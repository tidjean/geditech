<?php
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
// connect to db
# geditech
include_once ('../inc/db_sqlprive.inc');
//(isset($db) and mysql_ping($db)) or exit('No connection to SQL Prive');
# rachatdecredit.org
include_once ('../inc/db_rachatde.inc');
//(isset($db_rdc) and mysql_ping($db_rdc)) or exit('No connection to SQL RDC');
//tableau conetnant les where clause d'acceptation des leads
$tab_courtier_where_clause_leads_vendu['babbad']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['bcfinance']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['bdc_conso']="SUBSTRING(info,1,18)='new file insertion'";
$tab_courtier_where_clause_leads_vendu['boursedescredits']="SUBSTRING(info,1,18)='new file insertion'";
$tab_courtier_where_clause_leads_vendu['central_finance']="`info`='ok'";
$tab_courtier_where_clause_leads_vendu['credit_immo']="`info`='ok'";
$tab_courtier_where_clause_leads_vendu['devisprox']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['hsc_bcfinance']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['panoranet']="`info`='ok'";
$tab_courtier_where_clause_leads_vendu['placedesleads']="`info`='1'";
$tab_courtier_where_clause_leads_vendu['placedesleads_scv2']="`info`='1'";
$tab_courtier_where_clause_leads_vendu['platinium']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['prefeo']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['rouaix']="`info` LIKE '%ok%'";
$tab_courtier_where_clause_leads_vendu['solutioncredit']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['impact1']="`info`='ok'";
$tab_courtier_where_clause_leads_vendu['impact2']="`info`='ok'";

$sql="SELECT  `value` FROM  `sc_settings` WHERE  `key` =  'leads_sales_limit'";

$res=$db_sp->query($sql);
while ($r=$res->rowCount()){
	$nb_total_vente=$r[0];
}
//echo $nb_total_vente."<br>";
$nb_days_to_check=1;
//leads qui ont atteint le quota de transmission
//nombre de transmission realis�es dans sc_stats_sales (exported !='no') = max_sales_sales
$sql="SELECT `ident`, `max_sales`,COUNT(*) AS nb_leads_sends
FROM `sc_leads_4sale`
INNER JOIN `sc_stats_sales` ON `sc_stats_sales`.`id_leads_4sale`= `sc_leads_4sale`.`id` AND `sc_stats_sales`.`exported` != 'no'
WHERE `created_on` >= now() - INTERVAL ".$nb_days_to_check." DAY
AND `exclusif` = 'no'
GROUP BY `sc_leads_4sale`.`id`
HAVING nb_leads_sends=`max_sales`";

echo $sql."<hr>";
$res=$db_sp->query($sql);

$in_ident="";
$leads_to_check=array();
$leads_sales=array();
while ($r=$res->fetch()){ //fetch assoc
	$in_ident.=$r['ident'].",";
	$leads_to_check[]=$r['ident'];
	$leads_sales[$r['ident']]=array('max_sales'=>$r['max_sales'],'geditech' => 0, 'rdc' => 0);
}
$in_ident=substr($in_ident,0,-1);
$sum="";
foreach ($tab_courtier_where_clause_leads_vendu as $key => $value){
	$sum.="IF(`code_courtier`='$key' AND $value,1,0)+";
}
$sum=substr($sum,0,-1);
//nombre de fois qu'un leads a �t� vendu dans la table leads_courtiers de rdc ayant �tait transmis max_sales fois depuis geditech.
//on somme pour chaque lead (id_devis=ident) l'ensemble des fois qu'il a satisfait la where clause d'un courtier pr�sent dans $tab_courtier_where_clause_leads_vendu
$sql="SELECT id_devis,SUM($sum) AS total_ventes_realisees
FROM leads_courtiers
WHERE id_devis IN ($in_ident)
GROUP BY id_devis";
echo $sql."<br>";
$res=$db_rc->query($sql);
//$res=$db_sp->query($sql,$db_rdc) or debug('#'.__line__.' '.mysql_error($db_rdc), true);
while ($r=$res->fetch()){
	$leads_sales[$r['id_devis']]['geditech']=$r['total_ventes_realisees'];
}
$idents="";
foreach ($leads_sales as $ident => $value){
	//echo $ident." ".$value['geditech']." ".$value['rdc']." ".$value['client']." ".$value['max_sales']."<br>";
	//$total_sales=$value['geditech']+$value['rdc'];
	$total_sales=$value['geditech'];
	$diff=$nb_total_vente-$total_sales;
	echo $dient." ".$ident." ".$diff."<br>";
	//si le lead n'a pas �t� accept� autant de fois que max sales alors on augmente de la diff�rence la valeur de max_sale
	//pour que le lead soit transmis � de nouveaux courtier
	if ($total_sales < $nb_total_vente){
		$sql="UPDATE sc_leads_4sale
		SET max_sales=max_sales+$diff
		WHERE ident=$ident
		AND max_sales=total_sales";// pour �viter un update en cas d'execution de cron.php avant �a fin(lancement automatique et manuel)
		echo $sql."<br>";
		//$res=$db_sp->query($sql);
	}
}

//unset de toutes les variables utilis�es dans le script except� les varaibles d'environnements et $db et $db_rdc connexion au base de donn�es.
unset($tab_courtier_where_clause_leads_vendu);
unset($nb_days_to_check);
unset($sql);
unset($res);
unset($in_ident);
unset($leads_to_check);
unset($leads_sales);
unset($r);
unset($value);
unset($key);
unset($sum);
unset($courtier);
unset($i);
unset($j);
unset($date_file);
unset($url);
unset($error);
unset($header);
unset($matches);
unset($data);
unset($lines);
unset($k);
unset($line);
unset($pos);
unset($ident);
unset($idents);
unset($diff);
unset($updates);
unset($in);
unset($value_diff_max_sales);
?>
