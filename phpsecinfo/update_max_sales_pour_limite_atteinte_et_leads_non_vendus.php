<?php
//tableau conetnant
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
$tab_courtier_where_clause_leads_vendu['rouaix']="`info`='succes:ok'";
$tab_courtier_where_clause_leads_vendu['solutioncredit']="`info`='OK'";

function f_getHeader_with_connexion($url,$login,$password,&$error){
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_USERPWD, $login.":".$password);
	curl_setopt($ch, CURLOPT_HEADER, true);
	curl_setopt($ch, CURLOPT_NOBODY, true);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
	curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; .NET CLR 1.1.4322)');
	$data = curl_exec($ch);
	$error = curl_error($ch);
	//var_dump($data);
	curl_close($ch);
	unset($ch);
	return $data;
}

function f_getData_with_connexion($url,$login,$password,&$error){
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_USERPWD, $login.":".$password);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
	curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; .NET CLR 1.1.4322)');
	curl_setopt($ch, CURLOPT_FAILONERROR, true);
	curl_setopt($ch, CURLOPT_AUTOREFERER, true);
	curl_setopt($ch, CURLOPT_TIMEOUT, 10);
	$data = curl_exec($ch);
	$error=curl_error($ch);
	curl_close($ch);
	unset($ch);
	return $data;
}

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

/*
// geditech
include_once ('./inc/db_sqlprive.inc');
(isset($db) and mysql_ping($db)) or exit('No connection to SQL Prive');
// rachatdecredit.org
include_once ('./inc/db_rachatdecredit.org.inc');
(isset($db_rdc) and mysql_ping($db_rdc)) or exit('No connection to SQL RDC');
*/
include('../inc/db_sqlprive.inc');
//(isset($db) and mysql_ping($db)) or exit('No connection to SQL Prive');
include('../inc/db_rachatde.inc');
//(isset($db_rdc) and mysql_ping($db_rdc)) or exit('No connection to SQL RDC');

$nb_days_to_check=1;
//leads qui ont la même valeur pour max_sales et le nombre d'envoi réalisée depuis sc_stats_sales (exported!=no) sur geditech
//mais qui ne sont pas forcément acceptés par les clients champs info de la table leads_courtiers de rdc
$sql="SELECT `ident`, `max_sales`,COUNT(*) AS nb_leads_sends
FROM `sc_leads_4sale`
INNER JOIN `sc_stats_sales` ON `sc_stats_sales`.`id_leads_4sale`= `sc_leads_4sale`.`id` AND `sc_stats_sales`.`exported` != 'no'
WHERE `created_on` >= now() - INTERVAL ".$nb_days_to_check." DAY
AND `exclusif` = 'no'
GROUP BY `sc_leads_4sale`.`id`
HAVING nb_leads_sends=`max_sales`";
//echo $sql."<br>";
$res=$db_sp->query($sql);

$in_ident="";
$leads_to_check=array();
$leads_sales=array();
while ($r=$res->fetch()){
	$in_ident.=$r['ident'].",";
	$leads_to_check[]=$r['ident'];
	$leads_sales[$r['ident']]=array('max_sales'=>$r['max_sales'],'geditech' => 0, 'rdc' => 0);
}
$in_ident=substr($in_ident,0,-1);

foreach ($tab_courtier_where_clause_leads_vendu as $key => $value){
	$sum.="IF(`code_courtier`='$key' AND $value,1,0)+";
}
$sum=substr($sum,0,-1);
//nombre de fois qu'un leads a été vendu dans la table leads_courtiers de rdc ayant était transmis max_sales fois depuis geditech.
//on somme pour chaque lead (id_devis=ident) l'ensemble des fois qu'il a satisfait la where clause d'un courtier présent dans $tab_courtier_where_clause_leads_vendu
$sql="SELECT id_devis,SUM($sum) AS total_ventes_realisees
FROM leads_courtiers
WHERE id_devis IN ($in_ident)
GROUP BY id_devis";
echo $sql."<br>";
$res=$db_rc->query($sql);
while ($r=$res->fetch()){
	$leads_sales[$r['id_devis']]['geditech']=$r['total_ventes_realisees'];
}

$courtier = array();
$sql="SELECT `idcli`, `login`, `passwd`
FROM `client`
WHERE `login` != ''
AND `passwd` != ''
AND `sEmail` != 'marcrenaudeaux@gmail.com'
AND `nbdocmax` !=0
ORDER BY `login`";
//echo $sql."<br>";
$res = $db_rc->query($sql);
while ($r=$res->fetch()){
	echo md5($r['login'])." ".$r['login']." ".substr($r['passwd'],0,8)."<br>";
	$courtier[] = array(
		'idcli' => $r['idcli'],
		'login' => $r['login'],
		'md5' => md5($r['login']),
		'pwd' => substr($r['passwd'],0,8)
	);
}
//print_r($courtier);
//echo "<hr>";

// tous les leads exportes dans les csv sont consideré comme vendu
for ($i=0;$i<count($courtier);$i++){//boucle courtier
	for($j=0;$j<=$nb_days_to_check;$j++){//$j<=$nb_days_to_check car si j=1 un jour script glissant sur 24h il faut donc regarder les fichiers du jour et dela veille
		$date_file=date('d_m_Y', time() - 60 * 60 * 24*$j);
		$url="http://www.rachatdecredit.org/script_courtier/dossier/".$courtier[$i]['md5']."/dossier_".$date_file.".csv";
		//echo $courtier[$i]['login']." ".$url."<br>";
		//recuperation donnee courtier avec curl
		$error="";
		$header=f_getHeader_with_connexion($url,$courtier[$i]['login'],$courtier[$i]['pwd'],$error);
		if ($header !== false) {
			preg_match_all("/HTTP\/1\.[1|0]\s(\d{3})/",$header, $matches);
			//print_r($matches);
			//echo "<br>";
			if ((string)end($matches[1]) == '200'){
				$error="";
				$data=f_getData_with_connexion($url,$courtier[$i]['login'],$courtier[$i]['pwd'],$error);
				if ($data !== false) {
					$lines = preg_split("~\n~", $data, -1, PREG_SPLIT_NO_EMPTY);
					for($k=1;$k<count($lines);$k++){// on commence à 1 pour supprimer l'entete
						$line=$lines[$k];
						//echo "ligne : ".$line."<br>";
						$pos = strpos($line,'"',1); //on cherche dans la ligne la deuxieme occurence de "
						//echo "position ".$pos." ";
						$ident=substr($line, 1, $pos-1);// on élimine le premier caractere "
						//echo "ident : ".$ident."<hr>";
						if (in_array((int)$ident, $leads_to_check)){
							$leads_sales[$ident]['rdc']+=1;
							//$leads_sales[$ident]['client_rdc']=$courtier[$i]['login'];
							//echo $courtier[$i]['login']." ".$ident."<br>";
							//echo $url."<br>";
						}
					}
				}
				else echo $error."<br>";
			}
		}
		else echo $error."<br>";
	}
}
$idents="";
foreach ($leads_sales as $ident => $value){
	echo $ident." ".$value['geditech']." ".$value['rdc']." ".$value['client']." ".$value['max_sales']."<br>";
	if (($value['geditech']+$value['rdc']) < $value['max_sales']){
		$diff=$value['max_sales']-($value['geditech']+$value['rdc']);
		if (!isset($updates[$diff."|".$value['max_sales']])){
			$updates[$diff."|".$value['max_sales']]="";
		}
		$updates[$diff."|".$value['max_sales']].=$ident.",";
		$idents.=$ident.",";
	}
}
foreach ($updates as $key => $in){
	$in=substr($in,0,-1);
	//on splite la cle en $value_diff_max_sales[0] la différence etre max_sales et le nombre total de ventes réalisées
	//et $value_diff_max_sales[1] la valeur de max_sales présente dans la table sc_stats_sales au début du script
	$value_diff_max_sales=explode("|",$key);
	$sql="UPDATE sc_leads_4sale
	SET max_sales=max_sales+".$value_diff_max_sales[0]."
	WHERE ident IN ($in)
	AND max_sales=".$value_diff_max_sales[1];
	//On doit s'assurer au moment de l'update que la valeur de maxsales n'a pas été modifiée entre le début et la fin du script
	//à cause de la possibilité executions multiples de www/script_courtier/cron.php en automatique depuis geditech
	//et depuis rachatdecredit.org (www/script_courtier/include/recup_dossier.php) lors de la validation d'un lead
	echo $sql."<br>";
}
$vars = get_defined_vars();
foreach ($vars as $key => $value){
	echo "unset(\$".$key.");<br>";
}
?>
