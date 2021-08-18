<?php
ob_start();
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
define('DS', DIRECTORY_SEPARATOR);
define('CMS_ROOT', '.'.DS);
include ('../inc/initializing.inc');
include ('../inc/functions.inc');
define('HTTP_HOST', 'www.geditech.com');
define('HTTP_PROTOCOL', 'http://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');
# geditech
include('../inc/db_sqlprive.inc');
//(isset($db) and mysql_ping($db)) or exit('No connection to SQL Prive');
# rachatdecredit.org
include('../inc/db_rachatde.inc');
//(isset($db_rdc) and mysql_ping($db_rdc)) or exit('No connection to SQL RDC');
include_once ('../inc/lib.requests.inc');
//-----------modification 2015-03-22----------------------------------------------
include('./inc/function_webservice.php');
//--------------------------------------------------------------------------------
$request = new Requests();
$uuid='05e6d748';// uuid du courtier impact1 de la table sc_courtiers
$ident=$_GET['ident'];
echo $ident."<hr>";
$prix='12.00';
if (isset($_GET['sale']) and $_GET['sale'] == 'impact1' and isset($_GET['ident']) and is_numeric($_GET['ident'])) {
	$sql = sprintf("SELECT ident FROM `dossier` WHERE `ident` = '%d'
		LIMIT 1;", abs((int)$_GET['ident']), $_GET['sale']);
		#debug($q, true);
		# run query
		echo $sql."<hr>";
		$res=$db_sp->query($sql);
		if ($res->rowCount()==0) {
			echo " le lead $ident n existe pas dans la table dossier de rdc";
		}
		else {
			$sql = "SELECT `sc_courtiers`.`id` AS courtier_id, `sc_courtiers`.`code_courtier` ,`sc_filtres`.`id` AS filtre_id, `sc_filtres`.`clause`
			FROM`sc_courtiers`
			INNER JOIN`sc_filtres` ON`sc_filtres`.`id_courtier` =`sc_courtiers`.`id`
			WHERE`sc_courtiers`.`deleted` ='no'
			AND `sc_courtiers`.`deactivated` ='no'
			AND `sc_filtres`.`deleted` ='no'
			AND `sc_filtres`.`status` ='enabled'
			AND `sc_courtiers`.`uuid`='".$uuid."'";
			unset($res);
			echo $sql."<hr>";
			$res=$db_sp->query($sql);
			if ($res->rowCount()==0) {
				echo " le lead $ident n existe pas dans la table dossier de rdc";
			}
			else{
				$test_filtre="";
				while ($r=$res->fetch()){ //fetch assoc
					$tab_filtre[]=$r;
					$test_filtre.=" IF((".$r['clause']."), 1, 0) as clause_filtre_".$r['filtre_id'].",";
				}
				$test_filtre=substr($test_filtre,0,-1);
				$sql="SELECT `id`,`ident`,`e_nom`,`e_prenom`,`e_dob`,`e_profession`,`e_anciennete`,`e_contrat`,`e_revenus`,`c_nom`,`c_prenom`,`c_dob`,
				`c_profession`,`c_anciennete`,`c_contrat`,`c_revenus`,`adresse`,`cp`,`ville`,`tel_gsm`,`tel_fix`,`email`,`etat_civil`,`nb_enf`,
				`age_enf`,`rev_fonciers`,`rev_caf`,`rev_apl`,`rev_pens_alim`,`rev_autre`,`rev_autre_nature`,`logement`,`valeur_immo`,`loyer`,
				`dep_pens_alim`,`immo_crd`,`immo_mens`,`conso_crd`,`conso_mens`,`dettes_banque`,`dettes_autres`,`dettes_nature`,`tresorerie`,
				`rac_effectue`,`ficp`,`ib`,`commentaires`,`ip`,`site_provenance`,`date`,$test_filtre
				FROM sc_leads_4sale
				WHERE ident='".$ident."'";
				echo $sql."<hr>";
				unset($res);
				$res=$db_sp->query($sql);
				$r=$res->fetch(); //fetch assoc
				$filtre_ok=false;
				for($j=0;$j<count($tab_filtre) && $filtre_ok==false;$j++){
					if ($r['clause_filtre_'.$tab_filtre[$j]['filtre_id']]==1){
						$filtre_id=$tab_filtre[$j]['filtre_id'];
						$filtre_ok=true;
					}
				}
				if ($filtre_ok==false){
					echo "le lead ".$ident." ne passe aucun filtre du courtier ".$tab_filtre[0]['code_courtier']."<br>";
				}
				else{
					$fields="`id_courtier`, `id_filter`, `id_leads_4sale`, `email`,";
					$values="'".$tab_filtre[0]['courtier_id']."','".$filtre_id."','".$r['id']."','".$r['email']."',";
					if (!is_null($r['tel_fix'])){
						$fields.="`tel_fix`,";
						$values.="'".$r['tel_fix']."',";
					}
					if (!is_null($r['tel_gsm'])){
						$fields.="`tel_gsm`,";
						$values.="'".$r['tel_gsm']."',";
					}
					$fields.="`prix`, `datetime_sale`, `sale_mode`, `total_sales`, `exported`, `dispute`, `_preview`";
					$values.="'".$prix."',NOW(),'manual','1','no','no','no'";
					$sql = "INSERT INTO sc_stats_sales (".$fields .") VALUES (".$values.");";;
					echo $sql."<hr>";
					$res=$db_sp->query($sql);
					$l=$r;
					echo "le lead ".$ident." a été vendu à impact1";
					//print_r(var_dump($l));
					/*
					if (!file_exists('./inc/webservice_'.$uuid.'.inc')) echo 'le fichier ./inc/webservice_'.$uuid.'.inc n existe pas';
					include ('./inc/webservice_'.$uuid.'.inc');
					*/
				}
			}
		}
	}
	ob_end_flush();
	// -EOF-
	#http://www.geditech.com/script_courtier/sale_impact1.php?sale=impact1&amp;ident=412899#ident412899
	//mysql_close($db);
	//mysql_close($db_rdc);
	unset($db_sp, $db_rc);
	?>
