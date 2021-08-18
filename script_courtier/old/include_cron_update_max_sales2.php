<?php
echo "include OK<br>";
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
	unset($url);
	unset($login);
	unset($password);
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
	unset($url);
	unset($login);
	unset($password);
	return $data;
}
$sql="SELECT  `value` 
	FROM  `sc_settings` 
	WHERE  `key` =  'leads_sales_limit'";
$res=mysql_query($sql,$db) or debug('#'.__line__.' '.mysql_error($db), true);
while ($r=mysql_fetch_row($res)){
	$nb_total_vente=$r[0];
}
echo $nb_total_vente."<br>";


$courtier = array();
//recuperation des courtiers actif sur rdc
$sql="SELECT `idcli`, `login`, `passwd` 
	FROM `client` 
	WHERE `login` != ''
	AND `passwd` != ''
	AND `sEmail` != 'marcrenaudeaux@gmail.com'
	AND `nbdocmax` !=0
	ORDER BY `login`";
//echo $sql."<br>"; 
//$res = mysql_query($sql, $db_rdc) or die($sql." error :".mysql_error($db_rdc));
$res=mysql_query($sql,$db_rdc) or debug('#'.__line__.' '.mysql_error($db_rdc), true);
while ($r=mysql_fetch_assoc($res)){
	//echo md5($r['login'])." ".$r['login']." ".substr($r['passwd'],0,8)."<br>";
	$courtier[] = array(
		'idcli' => $r['idcli'],
		'login' => $r['login'],
		'md5' => md5($r['login']),
		'pwd' => substr($r['passwd'],0,8)
	);
}
$idents_rdc=array();
// tous les leads exportes dans les csv sont consideré comme vendu
for ($i=0;$i<count($courtier);$i++){//boucle courtier
	for($j=0;$j<=$nb_days_to_check;$j++){//$j<=$nb_days_to_check car si j=1 un jour script glissant sur 24h il faut donc regarder les fichiers du jour et dela veille
		$date_file=date('d_m_Y', time() - 60 * 60 * 24*$j);
		$url="http://www.rachatdecredit.org/script_courtier/dossier/".$courtier[$i]['md5']."/dossier_".$date_file.".csv";
		echo $url."<br>";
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
						$ident_rdc=substr($line, 1, $pos-1);
						//echo "position ".$pos." ";
						if (!isset($idents_rdc[$ident_rdc])) $idents_rdc[$ident_rdc]=0;
						$idents_rdc[$ident_rdc]+=1;// on élimine le premier caractere "
						//echo "ident : ".$ident."<hr>";
						
					}
				}
				else echo $error."<br>";
			}
		}
		else echo $error."<br>";
	}
}
//Décrémentation de max_sales du nombre de fois qu'un lead a été vendu sur rdc 
foreach $idents_rdc as $ident => $value){
	if (!isset($update_max_sale[$value])) $update_max_sale[$value]="";
	$update_max_sale[$value].="'".$ident."',";
}
foreach ($update_max_sale as $value_update => $in_ident){
	$in_ident=substr($in_ident,0,-1);
	$sql="UPDATE sc_leads_4sale SET max_sales=max_sales-$value_update
		WHERE ident in ($in_ident)
			AND max_sales='$nb_total_vente'";//
	echo $sql."<br>";
	//$res=mysql_query($sql,$db) or debug('#'.__line__.' '.mysql_error($db), true);
}
unset($ident_rdc);
unset($idents_rdc);
unset($ident);
unset($update_max_sale);
unset($value_update);
unset($in_ident);
unset($sql);
$nb_days_to_check=1;
//leads qui ont atteint le quota de transmission 
//nombre de transmission realisées dans sc_stats_sales (exported !='no') = max_sales_sales
$sql="SELECT `ident`, `max_sales`,COUNT(*) AS nb_leads_sends
	FROM `sc_leads_4sale`
	INNER JOIN `sc_stats_sales` ON `sc_stats_sales`.`id_leads_4sale`= `sc_leads_4sale`.`id` AND `sc_stats_sales`.`exported` != 'no'
	WHERE `created_on` >= now() - INTERVAL ".$nb_days_to_check." DAY
		AND `exclusif` = 'no'
	GROUP BY `sc_leads_4sale`.`id`
	HAVING nb_leads_sends=`max_sales`";
//echo $sql."<br>";
//$res=mysql_query($sql,$db) or die ($sql." ".mysql_error($db));
$res=mysql_query($sql,$db) or debug('#'.__line__.' '.mysql_error($db), true);
$in_ident="";
$leads_to_check=array();
$leads_sales=array();
while ($r=mysql_fetch_assoc($res)){
	$in_ident.=$r['ident'].",";
	$leads_to_check[]=$r['ident'];
	$leads_sales[$r['ident']]=array('max_sales'=>$r['max_sales'],'geditech' => 0);
}
$in_ident=substr($in_ident,0,-1);
$sum="";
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
//echo $sql."<br>";
//$res=mysql_query($sql,$db_rdc) or die ($sql." ".mysql_error($db_rdc));
$res=mysql_query($sql,$db_rdc) or debug('#'.__line__.' '.mysql_error($db_rdc), true);
while ($r=mysql_fetch_assoc($res)){
	$leads_sales[$r['id_devis']]['geditech']=$r['total_ventes_realisees'];
}

//print_r($courtier);
//echo "<hr>";



$idents="";
foreach ($leads_sales as $ident => $value){
	echo $ident." ".$value['geditech']." ".$value['max_sales']."<br>";
	$total_sales=$value['geditech'];
	$diff=$nb_total_vente-$total_sales;
	//si le lead n'a pas été accepté autant de fois que max sales alors on augmente de la différence la valeur de max_sale 
	//pour que le lead soit transmis à de nouveaux courtier
	if ($total_sales < $nb_total_vente){
		$sql="UPDATE sc_leads_4sale 
		SET max_sales=max_sales+$diff
		WHERE ident=$ident
			AND max_sales=total_sales";// pour éviter un update en cas d'execution de cron.php avant ça fin(lancement automatique et manuel)
		echo $sql."<br>";
		//$res=mysql_query($sql,$db) or debug('#'.__line__.' '.mysql_error($db), true);
	}
}

//unset de toutes les variables utilisées dans le script excepté les varaibles d'environnements et $db et $db_rdc connexion au base de données.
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