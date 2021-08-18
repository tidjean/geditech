<?php
function calculate_age($dob,$date_demande){
	$date1=date_create($dob);
	$date2=date_create($date_demande);
	$diff=date_diff($date1,$date2);
	return $diff->y;
}
function gestion_error($message,$debug_mode){
	if ($debug_mode==true){
		die($message);
	}
	else{
		$message=preg_replace("~\R~u", " ", $message);
		$message= str_replace("\t"," ", $message);
		$message= str_replace("<br>"," ", $message);
		$message= str_replace(" "," ", $message);
		$message=trim($message);
		error_log($message);
	}
}
$t_regions = array();
$t_regions['Alsace'] = '67,68';
$t_regions['Aquitaine'] = '24,33,40,47,64';
$t_regions['Auvergne'] = '03,15,43,63';
$t_regions['Basse-Normandie'] = '14,50,61';
$t_regions['Bourgogne'] = '21,58,71,89';
$t_regions['Bretagne'] = '22,29,35,56';
$t_regions['Centre'] = '18,28,36,37,41,45';
$t_regions['Champagne-Ardenne'] = '08,10,51,52';
$t_regions['Corse'] = '20';
$t_regions['Franche-Comte'] = '25,39,70,90';
$t_regions['Haute-Normandie'] = '27,76';
$t_regions['Ile-de-France'] = '75,77,78,91,92,93,94,95';
$t_regions['Languedoc-Roussillon'] = '11,30,34,48,66';
$t_regions['Limousin'] = '19,23,87';
$t_regions['Lorraine'] = '54,55,57,88';
$t_regions['Midi-Pyrenees'] = '09,12,31,32,46,65,81,82';
$t_regions['Nord-Pas-de-Calais'] = '59,62';
$t_regions['Pays de la Loire'] = '44,49,53,72,85';
$t_regions['Picardie'] = '02,60,80';
$t_regions['Poitou-Charentes'] = '16,17,79,86';
$t_regions['Paca'] = '04,05,06,13,83,84';
$t_regions['Rhone-Alpes'] = '01,07,26,38,42,69,73,74';
$t_regions['DOM'] = '97';
$t_regions_explode = array();
foreach($t_regions as $nom_region => $liste_dep){
	$array_dep=explode(',',$liste_dep);
	for($i=0;$i<count($array_dep);$i++){
		$t_dep_region[$array_dep[$i]]=$nom_region;
	}
}
/*
ksort($t_dep_region);
echo "<hr>";
print_r($t_dep_region);
echo "<hr>";
*/

//include ('function.php');
/*
$debug_mode=true;
$db_host = 'mysql4.60gp';
$db_name = 'rachatde';
$db_user = 'rachatde';
$db_pass = 'bgHtzes45';
try{
// Connexion à la base de données
$db2 = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
// Configuration du pilote : nous voulons des exceptions
$db2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
}
catch(Exception $e){
gestion_error("Échec connexion rdc :<br>".$e->getMessage(),$debug_mode);
}
*/
include_once('../inc/db_rachatde.inc');
$db2 = $db_rc;
if (isset($db)) {
	unset($db);
}

$tab_rdc=array();
$clause=" LEFT(`dateDistribution`,7) BETWEEN  '2014-05' AND  '2015-04'";
if (isset($_GET['ident']))
$clause=" ident IN (".$_GET['ident'].")";
$sql="SELECT `ident`,`code_postal` as cp ,nombre_enfants,logement,situation_famille,
CONCAT(type_contrat_emprunteur,'_',profession_emprunteur) AS `contrat`
FROM  `dossier`
WHERE $clause
ORDER BY `ident` ASC";

try{
	$res= $db2->query($sql);
}
catch(Exception $e){
	$db2 = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$in_ident="";
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	//print_r($r);
	$tab_rdc[$r['ident']]=$r;
	$in_ident.=$r['ident'].",";
}
$in_ident = substr($in_ident,0,-1);
/*
$db_host = 'sqlprive-rm319-001.privatesql';
$db_name = 'geditech';
$db_user = 'geditech';
$db_pass = 'pherthft34';
try{
// Connexion à la base de données
$db = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
// Configuration du pilote : nous voulons des exceptions
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
}
catch(Exception $e){
gestion_error("Échec connexion sql prive :<br>".$e->getMessage(),$debug_mode);
}
*/
include_once('../inc/db_sqlprive.inc'); //Connexion Geditech.
$db = $db_sp;

$sql="SELECT `ident`,`e_dob`, LEFT(`created_on`,10) AS date_demande,
`e_revenus`, `c_revenus`, `immo_crd`, `immo_mens`, `conso_crd`, `conso_mens`
FROM `sc_leads_4sale`
WHERE ident IN ($in_ident)";

try{
	$res= $db->query($sql);
}
catch(Exception $e){
	$db = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}

$tab=array();
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$r['age']=calculate_age($r['e_dob'],$r['date_demande']);
	$r['nb_enf']=$tab_rdc[$r['ident']]['nombre_enfants'];
	$r['situation_famille']=$tab_rdc[$r['ident']]['situation_famille'];
	$r['logement']=$tab_rdc[$r['ident']]['logement'];
	$r['contrat']=$tab_rdc[$r['ident']]['contrat'];
	$r['cp']=$tab_rdc[$r['ident']]['cp'];
	$r['bad_leads']=false;
	$tab[]=$r;
}
$nb_leads=count($tab);
echo "nombre de leads : ".$nb_leads."<hr>";

//departement
$nb_dep_ok=0;
$count_dep=array();

//age
$date_naissance_exclu=array('1974-02-01','1975-02-01','1970-01-01');
$nb_age_ok=0;
$count_age=array();
$tab_age=array('18-25','25-35','35-45','45-60','60 et +' );
for($i=0;$i<5;$i++){
	$count_age[$i]=0;
}

//revenu
$nb_revenu_ok=0;
$count_revenu=array();
$tab_revenu=array('1100-1500','1500-2500','2500-4000','4000 et +');
for($i=0;$i<4;$i++){
	$count_revenu[$i]=0;
}
$count_taux=array();
//contrat
$contrat_array=array('cdi','cdd','independant','stagiaire','interimaire','fonctionnaire','retraite','chomeur','etudiant','rentier','foyer','intermittent','autre');
for($i=0;$i<count($contrat_array);$i++){
	$count_contrat[$contrat_array[$i]]=0;
}
$nb_contrat_ok=0;

//famille
$famille_array=array('celib','marie','pacs','divorce','veuf','concubin','separe');
for($i=0;$i<count($famille_array);$i++){
	$count_famille[$famille_array[$i]]=0;
}
$nb_famille_ok=0;

//nb enfant
$nb_enf_ok=0;

//logement
$logement_array=array('prop','loc','emp','tiers');
for($i=0;$i<count($logement_array);$i++){
	$count_logement[$logement_array[$i]]=0;
}
$nb_logement_ok=0;
$nb_pour_moyenne_prop=0;
$total_credit_prop=0;
$nb_pour_moyenne_loc=0;
$total_credit_loc=0;

//taux endettement
for($i=0;$i<$nb_leads;$i++){
	//depatrement
	$cp=$tab[$i]['cp'];
	//echo $cp."<br>";
	if(preg_match('/\d{5}$/', $cp) && strlen($cp)==5){
		$dep=substr($cp,0,2);
		//echo $dep."<br>";
		if(!isset($count_dep[$dep])) $count_dep["$dep"]=0;
		$count_dep[$dep]++;
		$nb_dep_ok++;
	}
	//print_r($count_dep);
	//__________________________________________________________________________________________________________________________
	//age
	$age=$tab[$i]['age'];
	$e_dob=$tab[$i]['e_dob'];
	if(!in_array($e_dob,$date_naissance_exclu) && preg_match('/\d{4}-\d{2}-\d{2}$/', $e_dob)){
		if ($age>=18 && $age<25) $count_age[0]++;
		else if ($age>=25 && $age<35) $count_age[1]++;
		else if ($age>=35 && $age<45) $count_age[2]++;
		else if ($age>=45 && $age<60) $count_age[3]++;
		else if ($age>=60) $count_age[4]++;
		$nb_age_ok++;
	}
	//__________________________________________________________________________________________________________________________
	//revenu
	if ($tab[$i]['e_revenus']!=0){
		$total_revenu=$tab[$i]['e_revenus']+$tab[$i]['c_revenus'];
		if ($tab[$i]['immo_mens']!=111 && $tab[$i]['conso_mens']!=111){
			$taux=round(($tab[$i]['immo_mens']+$tab[$i]['conso_mens'])/$total_revenu*100);
			if ($taux<200){
				if ($total_revenu>=1100 && $total_revenu<1500){
					$count_revenu[0]++;
					$count_taux[0][]=$taux;
				}
				else if ($total_revenu>=1500 && $total_revenu<2500){
					$count_revenu[1]++;
					$count_taux[1][]=$taux;
				}
				else if ($total_revenu>=2500 && $total_revenu<4000){
					$count_revenu[2]++;
					$count_taux[2][]=$taux;
				}
				else if ($total_revenu>=4000){
					$count_revenu[3]++;
					$count_taux[3][]=$taux;
				}
				//endetrremment par region
				if(preg_match('/\d{5}$/', $cp) && strlen($cp)==5){
					$dep=substr($cp,0,2);
					if (isset($t_dep_region[$dep])){
						$region=$t_dep_region[$dep];
						$taux_endettement_region[$region][]=$taux;
						$taux_endettement_dep[$dep][]=$taux;
					}
					//else echo $cp."<br>";
				}
			}
		}
		/*
		if ($tab[$i]['immo_mens']!=111 && $tab[$i]['conso_mens']!=111){
		if ($value_pas_taux==10) $taux=round(($tab[$i]['immo_mens']+$tab[$i]['conso_mens'])/$total_revenu*10)*10;
		else if ($value_pas_taux==5)$taux=round(($tab[$i]['immo_mens']+$tab[$i]['conso_mens'])/$total_revenu*20)*5;
		else $taux=0;
		if ($taux>200) $taux=0;
	}
	else $taux=0;
	if ($total_revenu>=1100 && $total_revenu<1500){
	$count_revenu[0]++;
	if ($taux!=0){
	if (!isset($count_taux[0][$taux])) $count_taux[0][$taux]=0;
	$count_taux[0][$taux]++;
}
}
else if ($total_revenu>=1500 && $total_revenu<2500){
$count_revenu[1]++;
if ($taux!=0){
if (!isset($count_taux[1][$taux]))$count_taux[1][$taux]=0;
$count_taux[1][$taux]++;
}
}
else if ($total_revenu>=2500 && $total_revenu<4000) {
$count_revenu[2]++;
if ($taux!=0){
if (!isset($count_taux[2][$taux]))$count_taux[2][$taux]=0;
$count_taux[2][$taux]++;
}
}
else if ($total_revenu>=4000){
$count_revenu[3]++;
if ($taux!=0){
if (!isset($count_taux[3][$taux]))$count_taux[3][$taux]=0;
$count_taux[3][$taux]++;
}
}
$nb_revenu_ok++;
*/
}
//__________________________________________________________________________________________________________________________
//contrat
$contrat=$tab[$i]['contrat'];
if ($contrat!='_'){
	if(preg_match("/cdi/i", $contrat)) $count_contrat['cdi']++;
	else if(preg_match("/dur(.*?)e(.*?)ind(.*?)termin/i", $contrat)) $count_contrat['cdi']++;
	else if(preg_match("/cdd/i", $contrat)) $count_contrat['cdd']++;
	else if(preg_match("/dur(.*?)e(.*?)d(.*?)termin/i", $contrat)) $count_contrat['cdd']++;
	else if(preg_match("/ind(.*?)pendant/i", $contrat)) $count_contrat['independant']++;
	else if(preg_match("/stag/i", $contrat)) $count_contrat['stagiaire']++;
	else if(preg_match("/interim/i", $contrat)) $count_contrat['interimaire']++;
	else if(preg_match("/fonction/i", $contrat)) $count_contrat['fonctionnaire']++;
	else if(preg_match("/retrai/i", $contrat)) $count_contrat['retraite']++;
	else if(preg_match("/ch(.*?)meur/i", $contrat)) $count_contrat['chomeur']++;
	else if(preg_match("/tudiant/i", $contrat)) $count_contrat['etudiant']++;
	else if(preg_match("/rentier/i", $contrat)) $count_contrat['rentier']++;
	else if(preg_match("/foyer/i", $contrat)) $count_contrat['foyer']++;
	else if(preg_match("/intermi/i", $contrat)) $count_contrat['intermittent']++;
	else if(preg_match("/inactif/i", $contrat)) $count_contrat['inactif']++;
	else $count_contrat['autre']++;
	$nb_contrat_ok++;
}
//__________________________________________________________________________________________________________________________
//famille
$famille=$tab[$i]['situation_famille'];
if ($famille!='' && $famille!='0'){
	if (preg_match("/libataire/i", $famille)) $count_famille['celib']++;
	else if(preg_match("/mar/i", $famille)) $count_famille['marie']++;
	else if(preg_match("/pacs/i", $famille)) $count_famille['pacs']++;
	else if(preg_match("/divor/i", $famille)) $count_famille['divorce']++;
	else if(preg_match("/veuf/i", $famille)) $count_famille['veuf']++;
	else if(preg_match("/union/i", $famille)) $count_famille['concubin']++;
	else if(preg_match("/concubin/i", $famille)) $count_famille['concubin']++;
	else if(preg_match("/par/i", $famille)) $count_famille['separe']++;
	$nb_famille_ok++;
}
//__________________________________________________________________________________________________________________________
//nb_enf
$nb_enf=$tab[$i]['nb_enf'];
if ($nb_enf!='' && is_numeric($nb_enf) && strlen($nb_enf)==1){
	if(!isset($count_enf)) $count_enf[$nb_enf]=0;
	$count_enf[$nb_enf]++;
	$nb_enf_ok++;
}
//__________________________________________________________________________________________________________________________
//logement
$logement=$tab[$i]['logement'];
//echo $logement."<br>";
if($logement!=''){
	if (preg_match("/prop/i", $logement)){
		$count_logement['prop']++;
		if($tab[$i]['bad_leads']==false){
			$nb_pour_moyenne_prop++;
			$total_credit_prop+=$tab[$i]['immo_crd']+$tab[$i]['conso_crd'];
		}
	}
	if (preg_match("/loc/i", $logement)){
		$count_logement['loc']++;
		if($tab[$i]['bad_leads']==false){
			$nb_pour_moyenne_loc++;
			$total_credit_loc+=$tab[$i]['immo_crd']+$tab[$i]['conso_crd'];
		}
	}
	if (preg_match("/employeur/i", $logement)) $count_logement['emp']++;
	if (preg_match("/heberge/i", $logement)) $count_logement['tiers']++;
	$nb_logement_ok++;
}
}

echo "repartition age<br>";
ksort($count_age);
$nb=array_sum($count_age);
echo "<table border=1><tr><td>age</td><td>ratio</td></tr>";
foreach ($count_age as $key => $value){
	echo "<tr><td>".$tab_age[$key]."</td><td align='right'>".number_format(($value/$nb)*100,2, ',', ' ')."</td></tr>";
}
echo "</table>";

echo "<hr>";
echo "repartition geographique<br>";
arsort($count_dep);
$nb=array_sum($count_dep);
echo "<table border=1><tr><td>dep</td><td>ratio</td></tr>";
foreach ($count_dep as $key => $value){
	echo "<tr><td>$key</td><td align='right'>".number_format(($value/$nb)*100,2, ',', ' ')."</td></tr>";
}
echo "</table>";
echo "<hr>";
echo "repartition revenu";
ksort($count_revenu);
$nb=array_sum($count_revenu);
echo "<table border=1><tr><td>revenu</td><td>ratio</td></tr>";
foreach ($count_revenu as $key => $value){
	echo "<tr><td>".$tab_revenu[$key]."</td><td align='right'>".number_format(($value/$nb)*100,2, ',', ' ')."</td></tr>";
}
echo "</table>";

echo "<hr>";
/*
echo "taux endettement";
ksort($count_taux);
echo "<table border=1><tr><td>revenu</td><td>taux endettement</td><td>ratio</td></tr>";
foreach ($count_taux as $key => $value){
$nb=array_sum($count_taux[$key]);
ksort($count_taux[$key]);
foreach ($count_taux[$key] as $key2 => $value2){
echo "<tr><td>".$tab_revenu[$key]."</td><td align='right'>".($key2-$value_pas_taux)." - $key2</td><td align='right'>".number_format(($value2/$nb)*100,2, ',', ' ')."</td></tr>";
}
if ($key<count($count_taux)-1) echo "<tr><td>revenu</td><td>taux endettement</td><td>ratio</td></tr>";
}
echo "</table>";
*/
echo "taux endettement";
ksort($count_taux);
$total_taux=0;
$nb_total_taux=0;
echo "<table border=1><tr><td>revenu</td><td>taux endettement moyen</td></tr>";
foreach ($count_taux as $key => $value){
	//echo array_sum($count_taux[$key])." ".count($count_taux[$key])."<br>";
	$taux_moyen=array_sum($count_taux[$key])/count($count_taux[$key]);
	$total_taux+=array_sum($count_taux[$key]);
	$nb_total_taux+=count($count_taux[$key]);
	echo "<tr><td>".$tab_revenu[$key]."</td><td align='right'>".number_format($taux_moyen,2, ',', ' ')."</td></tr>";
}
echo "<tr><td>total</td><td align='right'>".number_format($total_taux/$nb_total_taux,2, ',', ' ')."</td></tr>";
echo "</table>";
echo "<hr>";

echo "taux endettement region";
ksort($taux_endettement_region);
echo "<table border=1><tr><td>region</td><td>taux endettement moyen</td></tr>";
foreach ($taux_endettement_region as $region => $value){
	$taux_moyen=array_sum($taux_endettement_region[$region])/count($taux_endettement_region[$region]);
	echo "<tr><td>".$region."</td><td align='right'>".number_format($taux_moyen,2, ',', ' ')."</td></tr>";
}
echo "</table>";
echo "<hr>";

echo "taux endettement departement";
ksort($taux_endettement_dep);
echo "<table border=1><tr><td>departement</td><td>taux endettement moyen</td></tr>";
foreach ($taux_endettement_dep as $dep => $value){
	$taux_moyen=array_sum($taux_endettement_dep[$dep])/count($taux_endettement_dep[$dep]);
	echo "<tr><td>".$dep."</td><td align='right'>".number_format($taux_moyen,2, ',', ' ')."</td></tr>";
}
echo "</table>";
echo "<hr>";

echo "contrat";
ksort($count_contrat);
$nb=array_sum($count_contrat);
echo "<table border=1><tr><td>contrat</td><td>ratio</td></tr>";
foreach ($count_contrat as $key => $value){
	echo "<tr><td>".$key."</td><td align='right'>".number_format(($value/$nb)*100,2, ',', ' ')."</td></tr>";
}
echo "</table>";

echo "<hr>";
echo "situation familiale";
ksort($count_famille);
$nb=array_sum($count_famille);
echo "<table border=1><tr><td>famille</td><td>ratio</td></tr>";
foreach ($count_famille as $key => $value){
	echo "<tr><td>".$key."</td><td align='right'>".number_format(($value/$nb)*100,2, ',', ' ')."</td></tr>";
}
echo "</table>";

echo "<hr>";
echo "enfants";
ksort($count_enf);
$nb=array_sum($count_enf);
echo "<table border=1><tr><td>nb enf</td><td>ratio</td></tr>";
foreach ($count_enf as $key => $value){
	echo "<tr><td>".$key."</td><td align='right'>".number_format(($value/$nb)*100,2, ',', ' ')."</td></tr>";
}
echo "</table>";
echo "<hr>";
echo "logements";
ksort($count_logement);
$nb=array_sum($count_logement);
echo "<table border=1><tr><td>logement</td><td>ratio</td></tr>";
foreach ($count_logement as $key => $value){
	echo "<tr><td>".$key."</td><td align='right'>".number_format(($value/$nb)*100,2, ',', ' ')."</td></tr>";
}
echo "</table>";
echo "<hr>";
echo "prop credit moyen : ".number_format($total_credit_prop/$nb_pour_moyenne_prop,0,',',' ')."<br>";
echo "loc credit moyen : ".number_format($total_credit_loc/$nb_pour_moyenne_loc,0,',',' ')."<br>";

$db=null;
$db2=null;
?>
