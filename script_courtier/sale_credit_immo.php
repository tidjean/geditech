<?php
ob_start();
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
define('DS', DIRECTORY_SEPARATOR);
define('CMS_ROOT', '.'.DS);
include ('../inc/initializing.inc');
include ('../inc/functions.inc');
include ('./inc/function_webservice.php');
define('HTTP_HOST', 'www.geditech.com');
define('HTTP_PROTOCOL', 'http://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');
# geditech
include('../inc/db_sqlprive.inc');
//(isset($db) and mysql_ping($db)) or exit('No connection to SQL Prive');
include_once ('../inc/lib.requests.inc');
$request = new Requests();
$uuid='0d96c626';// uuid du courtier credit_immo de la table sc_courtiers
$ident=$_GET['ident'];
//echo $ident."<hr>";
$prix='19.00';
//if (isset($_GET['sale']) and $_GET['sale'] == 'credit_immo' and isset($_GET['ident']) and is_numeric($_GET['ident'])) {
//	$sql="SELECT id FROM leads_courtiers WHERE code_courtier='credit_immo' AND id_devis=$ident;";
//	$res=$db_sp->query($sql);
//	if ($res->rowCount()!=0) {
//		echo " le lead $ident a déjà été envoyé à credit_immo<hr>";
//	}
//	else{
		$sql = sprintf("SELECT
			'$prix' as prix,
			`ident` as ident,
			`nom_emprunteur` as `e_nom`,
			`prenom_emprunteur` as `e_prenom`,
			IF((`date_naissance_emprunteur` != '0000-00-00' AND `date_naissance_emprunteur` IS NOT NULL), DATE_FORMAT(`date_naissance_emprunteur`, '%%Y-%%m-%%d'), NULL) as `e_dob`,
			`profession_emprunteur` as `e_profession`,
			`anciennete_emprunteur` as `e_anciennete`,
			`type_contrat_emprunteur` as `e_contrat`,
			`Revenus_nets_imposables` as `e_revenus`,
			`nom_coemprunteur` as `c_nom`,
			`prenom_coemprunteur` as `c_prenom`,
			IF((`date_naissance_coemprunteur` != '0000-00-00' AND `date_naissance_coemprunteur` IS NOT NULL), DATE_FORMAT(`date_naissance_coemprunteur`, '%%Y-%%m-%%d'), NULL) as `c_dob`,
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
			DATE_FORMAT(`date`, '%%Y-%%m-%%d') as `date`,
			`ip` as `ip`,
			`num` as `site_provenance`
			FROM `dossier`
			WHERE `ident` = '%d'
			AND `traitement` NOT LIKE '%%%s|%%'
			LIMIT 1
			;", abs((int)$_GET['ident']), $_GET['sale']);
			#debug($q, true);
			# run query

			$res=$db_sp->query($sql);
			if ($res->rowCount()==0) {
				echo " le lead $ident n existe pas";
			}
		else {
				$l=$res->fetch();
				//print_r($l);
				if (!file_exists('./inc/webservice_'.$uuid.'.inc')) echo 'le fichier ./inc/webservice_'.$uuid.'.inc n existe pas';
				include ('./inc/webservice_'.$uuid.'.inc');
			}
           // else {
//				$l=$res->fetch();
//				//print_r($l);
//				if (!file_exists('./inc/webservice_0d96c626A.inc')) echo 'le fichier ./inc/webservice_0d96c626A.inc n existe pas';
//				include ('./inc/webservice_0d96c626A.inc');
//			}
			//var_dump($affichage_manuel_t);
			echo "status : ".$affichage_manuel_t['status']."<br>";
			echo "info : ".$affichage_manuel_t['info']."<br>";
			unset($affichage_manuel_t);
	//	}
	//}
	ob_end_flush();
	// -EOF-
	?>
