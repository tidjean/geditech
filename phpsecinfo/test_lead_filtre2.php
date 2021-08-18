<?php
//header( 'Content-type: text/html; charset=utf-8' );
//read config.ini

//read db.ini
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
include_once('../inc/$db_sqlprive.inc'); //version 2017 - Connexion BDD
$db = $db_sp;

echo "<div style='text-align:left;padding-left:50px;padding-bottom:20px;'>";
echo "<table><tr><td style='width:150px;'>connexion geditech</td>";
$micro_time = microtime(true);
$micro = sprintf("%06d",($micro_time - floor($micro_time)) * 1000000);
$d = new DateTime( date('Y-m-d H:i:s.'.$micro, $micro_time) );
echo "<td style='width:200px;'>";
print $d->format("Y-m-d H:i:s.u");
echo "</td></tr>";
/*
//read db.ini
$db_host = 'mysql4.60gp';
$db_name = 'rachatde';
$db_user = 'rachatde';
$db_pass = 'bgHtzes45';
*/
//include_once('../inc/db_rachatde.inc'); //version 2017 - Connexion BDD
//$db2 = $db_rc;

class Cipher {
	private $securekey, $iv;
	function __construct($textkey) {
		$this->securekey = hash('sha256',$textkey,TRUE);
		$this->iv = mcrypt_create_iv(32);
	}
	function encrypt($input) {
		return base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $this->securekey, $input, MCRYPT_MODE_ECB, $this->iv));
	}
	function decrypt($input) {
		return trim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, $this->securekey, base64_decode($input), MCRYPT_MODE_ECB, $this->iv));
	}
}
$sapi_type = php_sapi_name();
if (substr($sapi_type, 0, 3) !== 'cli') {
	if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
		header('WWW-Authenticate: Basic realm="Restricted area"');
		header('HTTP/1.0 401 Unauthorized');
		print 'Unauthorized area';
		exit(0);
	}
}
function parenthese_filtre($id,$clause){
	if($id==18){
		$clause="(`site_provenance` !='12')";
	}
	else if ($id==26){
		$clause="(`ficp` !='yes' OR `ib` !='yes')
		AND ((`conso_crd` + `dettes_autres` + `dettes_banque`) >= '15000')
		AND (`logement` !='proprietaire')
		AND ((`e_revenus` + `c_revenus`+ `rev_fonciers` + `rev_pens_alim` + `rev_autre`)>='1300')
		AND (`cp`!='99')
		AND (LOWER(`e_contrat`) REGEXP '(cdi|fonctionnaire|public|independant)'
		OR LOWER(`c_contrat`) REGEXP '(cdi|fonctionnaire|public|independant)'
		OR LOWER(`e_profession`) REGEXP '(retraite)'
		OR LOWER(`c_profession`) REGEXP '(retraite)')
		AND (`created_on` > '2014-07-29 09:00:00')";
	}
	else if ($id==4){
		$clause="(`ficp` != 'yes' AND `ib` != 'yes')
		AND (LEFT(`cp`,2) NOT IN ('99', '97'))
		AND (`conso_mens`>2 AND `conso_crd`>2)
		AND ((`immo_crd` + `conso_crd`) >= '20000')
		AND ((`e_revenus` + `c_revenus`) >= '1300')
		AND (YEAR(CURRENT_DATE()) - YEAR(`e_dob`)- (DATE_FORMAT(CURRENT_DATE(), '%m%d') < DATE_FORMAT(`e_dob`, '%m%d')) BETWEEN 26 AND 75
		OR YEAR(CURRENT_DATE()) - YEAR(`c_dob`)- (DATE_FORMAT(CURRENT_DATE(), '%m%d') < DATE_FORMAT(`c_dob`, '%m%d')) BETWEEN 26 AND 75
		)
		AND ((`conso_mens` + `conso_crd`) >=6000)
		AND (`created_on` > '2015-03-01 23:59:59')";
	}
	else if ($id==25){
		$clause="(`ficp`!='yes' OR `ib`!='yes')
		AND ((`conso_crd` + `immo_crd` + `dettes_autres` + `dettes_banque`)>= '15000')
		AND ((`conso_crd`+ `dettes_autres` + `dettes_banque`) >= '5000')
		AND ((`e_revenus` + `c_revenus` + `rev_fonciers` + `rev_autre`)>='1300')
		AND (`logement` = 'proprietaire')
		AND (`cp`!='99')
		AND (LOWER(  `e_contrat` ) REGEXP  '(cdi|fonctionnaire|public|independant)'
		OR LOWER(  `c_contrat` ) REGEXP  '(cdi|fonctionnaire|public|independant)'
		OR LOWER(  `e_profession` ) REGEXP  '(retraite)'
		OR LOWER(  `c_profession` ) REGEXP  '(retraite)')";
	}
	else if ($id==2){
		$clause="(`ficp` != 'yes' AND `ib`!= 'yes')
		AND (`cp` NOT REGEXP  '(20|9[789])[0-9]{3}')
		AND (CONCAT(IFNULL(`e_profession`,''),' ', IFNULL(`e_contrat`,'')) NOT REGEXP '(independant|artisan|commer[c|ç]ant|g[é|e]rant|entreprise)'
		OR CONCAT(IFNULL(`c_profession`,''),' ', IFNULL(`c_contrat`,'')) NOT REGEXP '(independant|artisan|commer[c|ç]ant|g[é|e]rant|entreprise)'
		)
		AND (`logement` REGEXP 'propri'
		AND (`conso_crd` + `dettes_autres` + `tresorerie` + `immo_crd` >= 30000)
		AND (`conso_crd` + `dettes_autres` + `tresorerie`   >= 12000)
		AND (`e_revenus` + `c_revenus` >= 2000)
		)OR(`logement` NOT REGEXP 'propri'
		AND (`conso_crd` + `dettes_autres` >= 24999)
		AND (`e_revenus` + `c_revenus` >= 1800)
		)
		AND (created_on > '2015-03-09 09:30:00')";
	}
	else if ($id==32){
		$clause="(`ib`!='yes' AND `ficp`!='yes')
		AND (`logement` REGEXP 'propri')
		AND (LOWER(CONCAT(IFNULL(`e_contrat`,''), IFNULL(`e_profession`,''), IFNULL(`c_contrat`,''), IFNULL(`c_profession`,''))) REGEXP  '(cdi|fonctionnaire|public|retrait)')
		AND ((`conso_crd` + `tresorerie`) >=25000)
		AND (created_on > '2015-03-18 13:00:00')";
	}
	else if ($id==35){
		$clause="(LOWER(`ib`) != 'yes' AND LOWER(`ficp`) != 'yes')
		AND (LEFT(`cp`,2) NOT IN (97,98))
		AND (LOWER(`etat_civil`)!='separe')
		AND (LOWER(`logement`) REGEXP '(loc|prop|emp)')
		AND (YEAR(CURRENT_DATE()) - YEAR(`e_dob`)- (DATE_FORMAT(CURRENT_DATE(), '%m%d') < DATE_FORMAT(`e_dob`, '%m%d')) BETWEEN 27 AND 67)
		AND(((LOWER(`logement`) REGEXP '(loc|emp)')
		AND (`conso_crd` BETWEEN 10000 AND 70000)
		AND (LOWER(`e_contrat`) REGEXP '(foncti|cdi|retra)')
		AND (`loyer`/(`e_revenus` + `c_revenus` + `rev_autre` ) < 0.3)
		)OR(
			(LOWER(`logement`) REGEXP '(propr)')
			AND (`conso_crd` >= 9000)
			AND ((LOWER(`e_contrat`) REGEXP '(foncti|cdi|retra)' OR `e_profession` REGEXP '(entreprise|lib.rale|artisan|commer.ant|assistante)'))
			)
			)
			AND (`dep_pens_alim` IN (0,2,3))
			AND (`e_revenus` + `c_revenus` + `rev_autre` >= '1400')";
		}
		else if ($id==36){
			$clause="(`ficp`!='yes' AND `ib`!='yes')
			AND ((`conso_crd` + `immo_crd` + `dettes_autres` + `dettes_banque`)>= '20000')
			AND ((`conso_crd`+ `dettes_autres` + `dettes_banque`) >= '15000')
			AND ((`e_revenus` + `c_revenus` + `rev_fonciers` + `rev_autre`)>='1500')
			AND (LOWER(`logement`) REGEXP 'propri')
			AND (LEFT(`cp`,2) !='99')
			AND (LEFT(`cp`,2) !='97')
			AND (LOWER( `e_contrat` ) REGEXP '(cdi|fonctionnaire|public|retraite)'
			OR LOWER( `c_contrat` ) REGEXP '(cdi|fonctionnaire|public|retraite)'
			OR LOWER( `e_profession` ) REGEXP '(retraite)'
			OR LOWER( `c_profession` ) REGEXP '(retraite)')";
		}
		else if ($id==12){
			$clause="(IFNULL(`cp`,'') NOT REGEXP '^(20[12][0-9]{2}|(9(6|7)[1-6]|98[4678])[0-9]{2})')
			AND ((`e_revenus` + `c_revenus` + `rev_autre`) >= '1300')
			AND (`ficp` != 'yes' AND `ib` != 'yes')
			AND((`e_dob` IS NULL OR YEAR(CURDATE()) - YEAR(`e_dob`) BETWEEN '24' AND '75')
			OR(`c_dob` IS NOT NULL AND YEAR(CURDATE()) - YEAR(`c_dob`) BETWEEN '24' AND '75'))
			AND ((`conso_crd` + `dettes_autres` + `dettes_banque` + `tresorerie` )>= '17000')
			AND ((CONCAT(IFNULL(`e_profession`,''), ' ', IFNULL(`e_contrat`,'')) REGEXP '(ncti|cdi)')
			OR (CONCAT(IFNULL(`c_profession`,''), ' ', IFNULL(`c_contrat`,'')) REGEXP '(ncti|cdi)'))
			AND (IFNULL(`logement`,'') NOT REGEXP '^(propri)')";
		}
		else if ($id==17){
			$clause="(`cp` NOT REGEXP '^(20[12][0-9]{2}|(9(6|7)[1-6]|98[4678])[0-9]{2})')
			AND ((`e_revenus` + `c_revenus` + `rev_autre`) >= '1300')
			AND ((`e_dob` IS NULL OR YEAR(CURDATE()) - YEAR(`e_dob`) BETWEEN '24' AND '74')
			OR(`c_dob` IS NOT NULL AND YEAR(CURDATE()) - YEAR(`c_dob`) BETWEEN '25' AND '74'))
			AND ((`conso_crd` + `immo_crd` + `dettes_autres` + `dettes_banque` + `tresorerie` )>= '15000')
			AND((CONCAT(IFNULL(`e_profession`,''),' ', `e_contrat`) REGEXP '(nction|cdi)')
			OR(CONCAT(IFNULL(`c_profession`,''), ' ', `c_contrat`) REGEXP '(nction|cdi)'))
			AND (`logement` = 'proprietaire')";
		}
		else if($id==40){
			$clause="(ficp!='yes' AND ib!='yes')
			AND ((`conso_crd` + `dettes_autres` + `dettes_banque`) >= '20000')
			AND (`logement`!='proprietaire' AND `logement`!='heberge')
			AND (`e_revenus` + `c_revenus`+ `rev_fonciers` + `rev_pens_alim` + `rev_autre`)>='1500'
			AND (`cp`!='99')
			AND created_on > '2015-08-29 09:00:00'
			AND (LOWER( `e_contrat` ) REGEXP '(cdi|fonctionnaire|public|independant)'
			OR LOWER( `c_contrat` ) REGEXP '(cdi|fonctionnaire|public|independant)'
			OR LOWER( `e_profession` ) REGEXP '(retraite)'
			OR LOWER( `c_profession` ) REGEXP '(retraite)')";
		}
		return $clause;
	}
	function all_char_pos($string,$find,$debut,&$char_positions){
		$pos = strpos($string,$find,$debut);
		if ($pos !== false) {
			$char_positions[]=$pos;
			//echo $char_positions."|";
			$debut=$pos+1;
			all_char_pos($string,$find,$debut,$char_positions);
		}
		$nb_occurence=count($char_positions);
		return $nb_occurence;
	}
	function extract_different_clause($clause,&$array_ouverture_fermeture){
		// recuperation de la position de toutes les parentheses de la where clause
		$array_pos_ouvre=array();
		$nb_pos_ouvre=all_char_pos($clause,'(',0,$array_pos_ouvre);
		$array_pos_ferme=array();
		$nb_pos_ferme=all_char_pos($clause,')',0,$array_pos_ferme);
		if ($nb_pos_ouvre!=$nb_pos_ferme){
			$message="L expression contient un nombre different de parenthese ouvrante et fermente<br>
			nombre de parenthese(s) ouverte(s) : $nb_pos_ouvre<br>
			nombre de parenthese(s) fermee(s) : $nb_pos_ferme";
			throw new Exception($message);
		}
		else{
			$parenthese_ouverte_deja_ferme=array();
			$nb_fermeture=0;
			for($i=0;$i<count($array_pos_ferme);$i++){
				//echo $i." ".$array_pos_ferme[$i]."<br>";
				//pour chaque parenthèse fermée on recherche quelle est la parenthèse ouverte associée soit :
				//celle dont la position est la plus élevée
				//mais inférieure à la position de la parenthese fermée ($array_pos_ouvre[$j] < $array_pos_ferme[$i])
				//et qui n'a pas déjà été associée à une parenthese fermée (!in_array($array_pos_ouvre[$j],$parenthese_ouverte_deja_ferme))
				for($j=0;$j<count($array_pos_ouvre) && $array_pos_ouvre[$j] < $array_pos_ferme[$i];$j++){
					if (!in_array($array_pos_ouvre[$j],$parenthese_ouverte_deja_ferme)){
						//echo $j." ".$array_pos_ouvre[$j]."<br>";
						$parenthese_ouverte=$array_pos_ouvre[$j];
						$array_ouverture_fermeture[$nb_fermeture]=array($array_pos_ouvre[$j],$array_pos_ferme[$i]);
					}
				}
				$parenthese_ouverte_deja_ferme[]=$parenthese_ouverte;//on stocke la position de la parentheses ouverte qui est fermee
				$nb_fermeture++;
				//echo "<hr>";
			}
			//print_r($array_ouverture_fermeture);
			//echo "<hr>";
			for ($i=0;$i<count($array_ouverture_fermeture)-1;$i++){
				//les positions stockees dans le dernier element du tableau sont forcement à prendrevcar contenant la posotion de la derniere paranthese fermante
				for ($j=1;$j<count($array_ouverture_fermeture);$j++){
					//Si l'expression entre une parathese ouverte est fermmee est contenu dans une autre parenthese il faut supprimer la position des parentheses
					if($array_ouverture_fermeture[$i][0]>$array_ouverture_fermeture[$j][0] && $array_ouverture_fermeture[$i][1]< $array_ouverture_fermeture[$j][1]){
						$unset[]=$i;
					}
				}
			}
			//suppression des positions de parenthese ouvrante fermante contenu contenues dans une autre parathese ouvrante fermante
			for($i=0;$i<count($unset);$i++){
				unset($array_ouverture_fermeture[$unset[$i]]);
			}
			//print_r($array_ouverture_fermeture);
			//echo "<hr>";
		}
		return true;
	}
	function email_correction($email,$web_mail_correction){
		$array_email=explode('@',$email);
		if (isset($array_email[1])){
			if (isset($web_mail_correction[$array_email[1]])){
				$array_email[1]=$web_mail_correction[$array_email[1]];
			}
			$email=$array_email[0]."@".$array_email[1];
		}
		else $email='';
		return $email;
	}
	function encode_to_utf8($string) {
		if (mb_detect_encoding($string, 'UTF-8', true) === false) {
			$string =utf8_encode($string);
		}
		return $string;
	}
	function gestion_error($message,$debug_mode){
		$message_echo=$message;
		if ($debug_mode==false){
			$date=date('Y-m-d');
			$message=preg_replace("~\R~u", " ", $message);
			$message= str_replace("\t"," ", $message);
			$message= str_replace("<br>"," ", $message);
			$message= str_replace(" "," ", $message);
			$message=trim($message);
			$file="./log/".$date.".txt";
			file_put_contents($file,$message, FILE_APPEND);
			echo $message;
		}
		else{
			die("<div style='text-align:left!important'><pre>".$message_echo."</pre></div>");
			exit(0);
		}
	}
	//include ('function.php');
	$debug_mode=true;
	$now_less_one_hour= date('Y-m-d H:i:s', time() - 3600);
	$today=date('Y-m-d');
	$tomonth=date('Y-m');
	$day_3_letter=date("D", strtotime($today));
	$sql="SELECT `from`, `to` FROM `sc_webmail_corrections` WHERE `deactivated` != 'yes'";
	$web_mail_correction=array();
	try{
		$res= $db->query($sql);
	}
	catch(Exception $e){
		$db=null;
		gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
	}
	while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
		$web_mail_correction[$r['from']]=$r['to'];
	}

	$sql="SELECT `sc_courtiers`.`id`, `sc_courtiers`.`uuid`, `sc_courtiers`.`code_courtier`,`sc_courtiers`.`interval_doubloons`, `sc_courtiers`.`order`,
	`sc_filtres`.`id` AS 'id_filtre', `sc_filtres`.`clause`, `sc_filtres`.`type`, `sc_filtres`.`interval_older`, `sc_filtres`.`created_on`, `sc_schedule`.`limit`,
	IF(`sc_courtiers`.`deactivated`='no' AND `sc_courtiers`.`deleted`='no' AND `sc_filtres`.`status`='enabled' AND `sc_filtres`.`deleted`='no'
		AND `sc_courtiers`.`type` !='3-demo' AND COALESCE(`sc_schedule`.`limit`,-1)!=0,
		'oui','non') AS courtier_actif,
		`sc_filtres`.`daily_quota_min`, `sc_filtres`.`daily_quota_max`, `sc_filtres`.`weekly_quota`, `sc_filtres`.`monthly_quota`, `sc_filtres`.`ratio_auto2manual`,
		`sc_filtres`.`hourly_quota`, `sc_filtres`.`interval_older`, `sc_filtres`.`order`, `sc_filtres`.`prix`, `sc_filtres`.`prix_manual`,
		`sc_filtres`.`reduction`, `sc_filtres`.`start_date`, `sc_filtres`.`end_date`, `sc_filtres`.`validity_daily`, `sc_filtres`.`start_time`, `sc_filtres`.`end_time`,
		`sc_filtres`.`monday_leads_weekend`, `sc_filtres`.`daily_quota_weekend`, `sc_filtres`.`skip_first_weekend`, `sc_filtres`.`interval_sale`,`sc_filtres`.`limit_sales_cron`
		FROM `sc_courtiers`
		INNER JOIN `sc_filtres` ON `sc_filtres`.`id_courtier`= `sc_courtiers`.`id`
		LEFT JOIN `sc_schedule` ON `sc_schedule`.`id_filter`=`sc_filtres`.`id` AND `sc_schedule`.`year`='$year' AND `sc_schedule`.`month`='$month' AND `sc_schedule`.`day`='$day'
		WHERE `sc_filtres`.`id` NOT IN (33)
		ORDER BY `sc_courtiers`.`order` ASC, `sc_filtres`.`order` ASC";
		//AND `sc_filtres`.`id` IN (18,26,15,4,24,25,2,32,35,36,12,17)
		//echo "<pre>".$sql."</pre><hr>";
		try{
			$res= $db->query($sql);
		}
		catch(Exception $e){
			$db = null;
			gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
		}

		$max_interval_doubloons=0;
		$courtier=array();
		$filtre=array();
		$filtre_affiche=array();
		$array_as=array();
		$ifs="";

		while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
			if (substr($r['code_courtier'],0,4)=='hsc_') $r['code_courtier']=substr($r['code_courtier'],4);
			$id_courtier_geditech[$r['id']]=$r['code_courtier'];
			if (substr($r['clause'],0,4 )=='AND ') $r['clause']=substr($r['clause'],4);
			$courtier[$r['id']]=$r;
			$r['affiche_nom_courtier']=$r['code_courtier'];
			$findme = 'proprietaire';
			$find_immo_crd=strpos($r['clause'],$findme);
			if($r['affiche_nom_courtier']=='placedesleads'){
				if ($find_immo_crd!==false){
					$r['affiche_nom_courtier']='placedesleads_prop';
				}
				else $r['affiche_nom_courtier']='placedesleads_loc';
			}
			$filtre[$r['id_filtre']]=$r;
			$id_filtre_courtier[$r['id_filtre']]=$r['code_courtier'];
			//echo $r['clause']."<br>";
			$clause=$r['clause']." AND (`created_on` > '".$r['created_on']."')";
			$clause=str_replace('   ','&nbsp;&nbsp;',$clause);
			$filtre_affiche[$r['code_courtier']."_filtre_".$r['id_filtre']]=nl2br($clause);
			$ifs.="IF((".$r['clause']."),'oui','non') AS total_filtre_".$r['code_courtier']."_filtre_".$r['id_filtre'].", ";
			$r['clause']=parenthese_filtre($r['id_filtre'],$r['clause']);
			$r['clause'].=" AND (`created_on` > '".$r['created_on']."')";
			$different_clause=array();
			//$r['clause']="abcd='toto'";;
			if($r['courtier_actif']=='oui'){
				try{
					$extract_different_clause=extract_different_clause($r['clause'],$different_clause);
					if (count($different_clause)!=0){
						$i=0;
						foreach ($different_clause as $key => $value){
							$debut=$value[0];
							$fin=$value[1];
							$longeur=$fin-$debut+1;
							//echo substr($r['clause'],$debut,$longeur)."<br>";
							$array_as[$r['code_courtier']."_filtre_".$r['id_filtre']][$i]=substr($r['clause'],$debut,$longeur);
							$as=$r['code_courtier']."_filtre_".$r['id_filtre'].'|_|'.$i;
							$ifs.="IF(".substr($r['clause'],$debut,$longeur).",'oui','non') AS '$as', ";
							$i++;
						}
					}
					else{
						$as=$r['code_courtier']."|_|".$as;
						$ifs.="IF(".$r['clause'].",'oui','non') AS '$as', ";
					}
				}
				catch (Exception $e){
					$db=null;
					exit ('Interruption script<hr>Exception reçue :<hr>'.($e->getMessage()));
				}
			}
		}
		//echo "<hr>";
		//echo $ifs."<hr>";
		/*
		if ($debug_mode==true){
		//echo "<hr>";
		//print_r($courtier);
		//echo "<hr>";
	}
	*/
	$ifs=substr($ifs,0,-2);//space and comma
	//echo $ifs."<br>";
	//$dates[]=date('Y-m-d');
	/*
	$dates=array();
	$debut_jour=0;
	for($i=5;$i>1;$i--){
	$total_days=$i+$debut_jour;
	$date=date('Y-m-d',strtotime("-".$i." days"));
	if($date>='2016-02-01') $dates[]=$date;
}
*/
/*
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
include_once('../inc/$db_rachatde.inc'); //version 2017 - Connexion BDD
$db2 = $db_rc;

echo "<tr><td style='width:150px;'>connexion RDC</td>";
$micro_time = microtime(true);
$micro = sprintf("%06d",($micro_time - floor($micro_time)) * 1000000);
$d = new DateTime( date('Y-m-d H:i:s.'.$micro, $micro_time) );
echo "<td style='width:200px;'>";
print $d->format("Y-m-d H:i:s.u");
echo "</td></tr>";
//for ($a=0;$a<count($dates);$a++){
//echo $date."<br>";
$date_dossier=date("ymd",strtotime($date));
$sql="SELECT `ident`, `nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `anciennete_emprunteur`, `type_contrat_emprunteur`,
`nom_coemprunteur`, `prenom_coemprunteur`, `date_naissance_coemprunteur`, `profession_coemprunteur`, `anciennete_coemprunteur`, `type_contrat_coemprunteur`,
`adresse`, `code_postal`, `ville`, `portable`, `telephone`, `email`, `situation_famille`, `nombre_enfants`, `age_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`,
`total_allocations_perçues`, `caf_parent`, `conge_dates`, `revenus_fonciers`, `pension_alimentaire_percue`, `APL`, `autres_revenus`, `nature_autres_revenus`,
`Logement`, `loyer`, `hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`, `total_solde_pret_immo_rachete`, `total_solde_pret_immo_non_rachete`,
`montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_solde_pret_conso_non_rachete`, `total_mensuel_pret`, `montant_decouvert`, `montant_autres_dettes`,
`Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `bien_immo`, `Indivision`, `autres_biens`, `projet`, `montant_investissement`, `apport`, `montant_apport`,
`motif`, `reex`, `moyen_connu`, `autres`, `commentaire`, `date`, `num`, `statut`, `ip` ,
IF(
	(`moyen_connu`!='yes' OR `autres`!='yes')
	AND (`total_solde_pret_conso_racheter` + `total_solde_pret_immo_rachete` + `montant_autres_dettes` + `montant_decouvert`)>= '20000'
	AND (`total_solde_pret_conso_racheter`+ `montant_autres_dettes` + `montant_decouvert`) >= '15000'
	AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `revenus_fonciers` + `autres_revenus`)>='1500'
	AND LOWER(`Logement`) REGEXP 'propri'
	AND LEFT(`code_postal`,2) !='99'
	AND LEFT(`code_postal`,2) !='97'
	AND (
		LOWER( `type_contrat_emprunteur` ) REGEXP '(cdi|fonctionnaire|public|retraite)'
		OR LOWER( `type_contrat_coemprunteur` ) REGEXP '(cdi|fonctionnaire|public|retraite)'
		OR LOWER( `profession_emprunteur` ) REGEXP '(retraite)'
		OR LOWER( `profession_coemprunteur` ) REGEXP '(retraite)'
	)
	,1,0) as `href_impact1`,
	IF((
		LOWER(`Logement`) REGEXP '(ocatair)'
		AND `code_postal` NOT REGEXP '^(20[12][0-9]{2}|(97[1-6]|98[4678])[0-9]{2})'
		AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus`>= 1400)
		AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement` + `total_solde_pret_immo_rachete`) >= 15000
		AND LOWER(`moyen_connu`) NOT LIKE '%%ui%%' AND LOWER(`autres`) NOT LIKE '%%ui%%' ),
		1, 0) as `href_placedesleads_loc`,
		IF((
			LOWER(`Logement`) REGEXP '(ropri)'
			AND `code_postal` NOT REGEXP '^(20[12][0-9]{2}|(97[1-6]|98[4678])[0-9]{2})'
			AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus`>= 1400)
			AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement` + `total_solde_pret_immo_rachete`) >= 15000
			AND LOWER(`moyen_connu`) NOT LIKE '%%ui%%' AND LOWER(`autres`) NOT LIKE '%%ui%%' ),
			1, 0) as `href_placedesleads_prop`,

			IF((
				(`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement` + `total_solde_pret_immo_rachete`) >= 15000
				AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus`) >= 1500
				AND `code_postal` REGEXP '^(16|17|79|86|44|49|53|72|85|24|33|40|47|64|18|28|36|37|41|45|19|23|85)'
			), 1, 0) as `href_lasolutionavoscredits`,

			IF((
				(LOWER(`autres`) != 'oui' OR LOWER(`moyen_connu`) != 'oui')
				AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement`) >= '15000'
				AND logement!='proprietaire'
				AND logement!='heberge'
				AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus` >= '1300')
				AND (
					LOWER(`type_contrat_emprunteur`) REGEXP '(cdi|fonctionnaire|public|retrait)'
					OR LOWER(`type_contrat_coemprunteur`) REGEXP '(cdi|fonctionnaire|public|retrait)'
					OR LOWER(  `profession_emprunteur` ) REGEXP  '(retraite)'
					OR LOWER(  `profession_coemprunteur` ) REGEXP  '(retraite)'
				)
			), 1, 0) as `href_bdc_conso`,

			IF((
				(total_solde_pret_immo_rachete + total_solde_pret_conso_racheter + `montant_investissement`) >=15000 AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement`) >= '8000'
				AND (
					LOWER(`type_contrat_emprunteur`) REGEXP '(cdi|fonctionnaire)'
					OR LOWER(`type_contrat_coemprunteur`) REGEXP '(cdi|fonctionnaire)'
				)
			), 1, 0) as `href_panoranet`,

			IF((
				(LOWER(`autres`) != 'oui' AND (LOWER(`moyen_connu`) != 'oui' OR LOWER(`Logement`) LIKE '%%prop%%'))
				AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement` - `montant_apport` + `total_solde_pret_immo_rachete`) >= '12000'
				AND (`Revenus_nets_imposables` >= '1300' OR (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus` >= '1300'))
			), 1, 0) as `href_bcfinance`,

			IF((
				(LOWER(`autres`) != 'oui' AND LOWER(`moyen_connu`) != 'oui')
				AND (LEFT(code_postal,2) NOT IN (97,98))
				AND ( LOWER(situation_famille)!='separe')
				AND ( LOWER(logement) REGEXP '(loc|prop|emp)')
				AND ((unix_timestamp(current_date) - unix_timestamp(`date_naissance_emprunteur`))/(3600*24*366) BETWEEN 27 AND 67)
				AND (
					(LOWER(logement) REGEXP '(loc|emp)'
					AND `total_solde_pret_conso_racheter` BETWEEN 15000 AND 70000
					AND LOWER(`type_contrat_emprunteur`) REGEXP  '(foncti|cdi|retra)'
					AND loyer/(`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus` ) < 0.3
				)
				OR(
					LOWER(logement) REGEXP '(propr)'
					AND `total_solde_pret_conso_racheter` > 15000
					AND (LOWER(`type_contrat_emprunteur`) REGEXP  '(foncti|cdi|retra)'
					OR profession_emprunteur REGEXP '(entreprise|lib.rale|artisan|commer.ant|assistante)')
				)
			)
			AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus` >= '1600')
			AND (`pension_alimentaire_versee` ='' OR `pension_alimentaire_versee`='3') /* pension_alimentaire_versee correspond au nombre de credit conso a racheter*/
		), 1, 0) as `href_creditimmo`,

		IF((
			(LOWER(`autres`) != 'oui')
			AND (LEFT(code_postal,2) NOT IN (97,98))
			AND (( CAST(`total_solde_pret_immo_rachete` as unsigned) + CAST(`total_solde_pret_conso_racheter` as unsigned)) >= '20000' AND ( CAST(`total_solde_pret_conso_racheter` as unsigned) > '15000') OR CAST(`total_solde_pret_conso_racheter` as unsigned) > '15000')

			AND `total_mensuel_pret` !=''

			AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` >= '1400')
			AND (  LOWER(  `type_contrat_emprunteur` ) NOT REGEXP  '(chomeur|sans profession|sans_profession)')
			AND (  LOWER(  `type_contrat_coemprunteur` ) NOT REGEXP  '(chomeur|sans profession|sans_profession)')
		), 1, 0) as `href_central_finance`,

		IF((
			(`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement` + `total_solde_pret_immo_rachete`) >= '7000'
			AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus`) >= 1100
			AND LOWER(CONCAT(`profession_emprunteur`, `type_contrat_emprunteur`, `profession_coemprunteur`, `type_contrat_coemprunteur`)) REGEXP '(cdd|cdi|foncti|retrait|prof|independant)'
		), 1, 0) as `href_devisprox`,

		IF((
			(`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus`) >= 1700
		), 1, 0) as `href_platinium`,

		IF((
			LOWER(`autres`) != 'oui' AND LOWER(`moyen_connu`) != 'oui'
			AND (LEFT(`pension_alimentaire_versee`,1) BETWEEN 2 AND 9)
			AND (`total_solde_pret_conso_racheter` >= 22000)
			AND (`total_solde_pret_immo_rachete` <=100)
			AND (LEFT(`code_postal`,2) NOT IN ('97','98','99'))
			AND (
				((unix_timestamp(current_date) - unix_timestamp(`date_naissance_emprunteur`))/(3600*24*366)  BETWEEN 20 and 72)
				OR
				((unix_timestamp(current_date) - unix_timestamp(`date_naissance_coemprunteur`))/(3600*24*366)  BETWEEN 20 and 72)
			)
		),1,0) as `href_neodevis_conso`,

		IF((
			LOWER(`autres`) != 'oui' AND LOWER(`moyen_connu`) != 'oui'
			AND (`total_solde_pret_conso_racheter`> 100 AND `total_solde_pret_immo_rachete` > 100)
			AND (`total_solde_pret_conso_racheter` + total_solde_pret_immo_rachete >= 22000)
			AND (LEFT(`code_postal`,2) NOT IN ('97','98','99'))
			AND (
				((unix_timestamp(current_date) - unix_timestamp(`date_naissance_emprunteur`))/(3600*24*366)  BETWEEN 20 and 72)
				OR
				((unix_timestamp(current_date) - unix_timestamp(`date_naissance_coemprunteur`))/(3600*24*366)  BETWEEN 20 and 72)
			)
		),1,0) as `href_neodevis_immo`
		FROM `dossier`
		WHERE `date`='$date_dossier'
		ORDER BY `ident` DESC";
		//echo $sql."<br>";
		try{
			$sql=utf8_decode($sql);
			$res= $db2->query($sql);
		}
		catch(Exception $e){
			$db2 = null;
			gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
		}
		$array_emails=array();
		$idents_dossier="";
		$nb_result=0;
		while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
			$nb_result++;
			$dossier[$r['ident']]=$r;
			$idents_dossier.="'".$r['ident']."',";
			$liste_dossier[$r['ident']]=$r;
			$array_emails[]=$r['email'];
			$corrected_email=strtolower(remove_accents(encode_to_utf8($r['email'])));
			$corrected_email=email_correction($r['email'],$web_mail_correction);
			if ($corrected_email!='' && $corrected_email!=$r['email'])
			$array_emails[]=$corrected_email;
		}
		if($nb_result==0) die ("No lead on date : $date");
		$emails_dossier=substr($emails_dossier,0,-1);
		$idents_dossier=substr($idents_dossier,0,-1);
		$sql="SELECT `ident`, `result` , `comments`
		FROM `sc_leads_processed`
		WHERE ident IN ($idents_dossier)";
		try{
			$res= $db->query($sql);
		}
		catch(Exception $e){
			$db = null;
			gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
		}

		while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
			$leads_processed[$r['ident']]=$r;
		}

		$sql="SELECT *, $ifs
		FROM `sc_leads_4sale`
		WHERE `ident` IN ($idents_dossier)
		ORDER BY id DESC";
		//echo $sql."<hr>";
		try{
			$res= $db->query($sql);
		}
		catch(Exception $e){
			$db = null;
			gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
		}

		$tab_envoi=array();
		$data_lead=array();
		$affiche_result=array();
		$id_from_ident=array();
		$ident_from_id=array();
		//$emails=$emails_dossier.",";
		while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
			//print_r($r);
			//echo "<br>";
			$ident_from_id[$r['id']]=$r['ident'];
			$id_from_ident[$r['ident']]=$r['id'];
			$affiche_result[]=$r;
			$array_emails[]=$r['email'];
		}
		$affiche_filtre=array();;
		$affiche_lead=array();
		$array_affiche_lead=array();
		$array_affiche_courtier=array();
		$array_affiche_filtre=array();
		for ($i=0;$i<count($affiche_result);$i++){
			foreach ($affiche_result[$i] as $key => $value){
				//echo $key." => ".$value."<br>";
				$pos=strpos($key,"total_filtre_");
				$pos2=strpos($key,"|_|");
				if ($key=='id'){
					//echo "<hr><hr><hr>";
					$id_lead=$value;
					//echo $id_lead."<br>";
				}
				else if ($pos!==false){//on recupere la valeur du test filtre
					$courtier_filtre_name=str_replace('total_filtre_','',$key);
					//echo "<hr>".$courtier_filtre_name."<br>";
					$array_affiche_lead[$id_lead]['courtier_name'][]=$courtier_filtre_name;
					$array_affiche_courtier[$id_lead][$courtier_filtre_name]=array("filtre"=>$filtre_affiche[$courtier_filtre_name],"value"=>$value);
				}
				else if ($pos2!==false){
					$courtier_if=explode("|_|",$key);
					$pos_anti_quote=array();
					$as_string=$array_as[$courtier_if[0]][$courtier_if[1]];
					all_char_pos($as_string,'`',0,$pos_anti_quote);
					$values_fields_in_if="";
					for ($j=0;$j<count($pos_anti_quote);$j++){//on recupere la valeur des champs de chaque sous filtre
						$debut=$pos_anti_quote[$j]+1;
						$j++;
						$fin=$pos_anti_quote[$j];
						$longeur=$fin-$debut;
						$field=substr($as_string,$debut,$longeur);
						//echo $field."<br>";
						$field_already_exists=strpos($values_fields_in_if,$field);
						if ($field_already_exists===false){
							if (is_null($affiche_result[$i][$field])) $affiche_result[$i][$field]="NULL";
							if (empty($affiche_result[$i][$field])) $affiche_result[$i][$field]="empty";
							$values_fields_in_if.=$field." => ".$affiche_result[$i][$field]." ";
						}
					}
					$array_affiche_filtre[$id_lead][$courtier_filtre_name][]=array('clause' => substr($as_string,1,-1),'value_clause'=> $value,'value_fields' => $values_fields_in_if);
				}
				else{//on recupere la valeur des champs du lead
					$array_affiche_lead[$id_lead][$key]=$value;
					//echo $key." ".$value."<br>";
				}
			}
		}
		if (count($array_emails)!=0){
			$emails=implode("','",$array_emails);
			$sql="SELECT `id`,`id_devis`,`code_courtier`,`email`,`status`,`info`,`transmis_le`
			FROM `leads_courtiers`
			WHERE `email` IN ('$emails')
			AND transmis_le >= '$date_min'
			ORDER BY id_devis DESC, transmis_le ASC, id ASC";
			//echo $date."<br>";
			//echo $sql."<hr>";
			try{
				$res= $db2->query($sql);
			}
			catch(Exception $e){
				$db2 = null;
				gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
			}
			$array_affiche_vente=array();
			$id_devis=" ";
			while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
				$id_devis.=$r['id_devis'].",";
				//echo "<br>";
				//if(!isset($array_affiche_vente[$r['email']][$r['id_devis']][$r['code_courtier']]))
				$array_affiche_vente[$r['email']][$r['id_devis']][$r['id']][$r['code_courtier']]=$r;
			}
			$db2=null;
			echo "<tr><td style='width:150px;'>fermeture RDC</td>";
			$micro_time = microtime(true);
			$micro = sprintf("%06d",($micro_time - floor($micro_time)) * 1000000);
			$d = new DateTime( date('Y-m-d H:i:s.'.$micro, $micro_time) );
			echo "<td style='width:200px;'>";
			print $d->format("Y-m-d H:i:s.u");
			echo "</td></tr>";
			$id_devis=substr($id_devis,0,-1);
			//print_r($array_affiche_lead);
			$array_affiche_lead_sc_stats_sales=array();
			$sql="SELECT `id_filter`, `id_leads_4sale`, `email`, `datetime_sale`, `datetime_export`
			FROM `sc_stats_sales`
			WHERE `email` IN ('$emails')
			AND `datetime_sale` >='$date_min'
			ORDER BY datetime_export DESC";
			//echo $sql."<hr>";
			try{
				$res= $db->query($sql);
			}
			catch(Exception $e){
				$db = null;
				gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
			}
			$id_leads_4sale=" ";
			while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
				$id_leads_4sale.=$r['id_leads_4sale'].",";
				$full_array_affiche_lead_sc_stats_sales[$r['id_filter']][$r['email']][]=$r['id_leads_4sale'];
				if (!isset($array_affiche_lead_sc_stats_sales[$r['id_filter']][$r['email']]))
				$array_affiche_lead_sc_stats_sales[$r['id_filter']][$r['email']]=array('id_lead'=>$r['id_leads_4sale'],'ajout'=>$r['datetime_sale'],'envoye'=>$r['datetime_export']);
			}
			$id_leads_4sale=substr($id_leads_4sale,0,-1);
			$where_clause="";
			if ($id_devis!='' && $id_leads_4sale!=''){
				$where_clause=" `ident` IN ($id_devis) OR `id` IN ($id_leads_4sale)";
			}
			if ($id_devis=='' && $id_leads_4sale!=''){
				$where_clause=" `id` IN ($id_leads_4sale)";
			}
			if ($id_devis!='' && $id_leads_4sale==''){
				$where_clause=" `ident` IN ($id_devis)";
			}
			if ($where_clause!=''){
				$sql="SELECT id, ident
				FROM `sc_leads_4sale`
				WHERE $where_clause
				ORDER BY id DESC";
				//echo $sql."<hr>";
				try{
					$res= $db->query($sql);
				}
				catch(Exception $e){
					$db = null;
					gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
				}
				while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
					$ident_from_id[$r['id']]=$r['ident'];
					$id_from_ident[$r['ident']]=$r['id'];
				}
			}
		}
		//echo $file."<br>";
		//print_r($array_affiche_lead_sc_stats_sales);
		/*
		$date_file=str_replace('-','_',$date);
		$path_parent_current_dir=(dirname(__FILE__));
		$file=$path_parent_current_dir."/data_filtre/".$date_file.".txt";
		$cipher = new Cipher('babar et celeste vont au ski a cauteret');
		if(file_exists($file)) unlink($file);
		$serialize=base64_encode(serialize($array_affiche_lead));
		$serialize = $cipher->encrypt($serialize);
		file_put_contents($file, $serialize.PHP_EOL,FILE_APPEND);
		//print_r($array_affiche_courtier);
		$serialize1=base64_encode(serialize($array_affiche_courtier));
		$serialize1 = $cipher->encrypt($serialize1);
		file_put_contents($file, $serialize1.PHP_EOL,FILE_APPEND);
		//print_r($array_affiche_filtre);
		$serialize2=base64_encode(serialize($array_affiche_filtre));
		$serialize2 = $cipher->encrypt($serialize2);
		file_put_contents($file, $serialize2.PHP_EOL,FILE_APPEND);
		//print_r($array_affiche_vente);
		$serialize3=base64_encode(serialize($array_affiche_vente));
		$serialize3 = $cipher->encrypt($serialize3);
		file_put_contents($file, $serialize3.PHP_EOL,FILE_APPEND);
		$serialize4=base64_encode(serialize($array_affiche_lead_sc_stats_sales));
		$serialize4 = $cipher->encrypt($serialize4);
		file_put_contents($file, $serialize4,FILE_APPEND);
		*/
		/*
		$sql="SHOW processlist";
		try{
		$res= $db->query($sql);
	}
	catch(Exception $e){
	$db = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
if ($r['Command'] == "Sleep"){
//echo $r['id'];
$sql="KILL ".$r['Id'];
echo $sql."<br>";
}
}
*/
$db=null;
echo "<tr><td style='width:150px;'>fermeture geditech</td>";
$micro_time = microtime(true);
$micro = sprintf("%06d",($micro_time - floor($micro_time)) * 1000000);
$d = new DateTime( date('Y-m-d H:i:s.'.$micro, $micro_time) );
echo "<td style='width:200px;'>";
print $d->format("Y-m-d H:i:s.u");
echo "</td></tr></table><br>";
?>
