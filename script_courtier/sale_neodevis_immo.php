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
include('./inc/function_webservice.php');
$request = new Requests();
//webservice_9819de2d_neodevis_immo.inc
$uuid='9819de2d';// uuid du courtier hsc_neodevis_immo de la table sc_courtiers
if(!file_exists('./inc/webservice_'.$uuid.'_neodevis_immo.inc')){
	die ('./inc/webservice_'.$uuid.'_neodevis_immo.inc absent');
}
$ident=$_GET['ident'];
echo $ident."<hr>";
$prix='0.00';
$sql = "SELECT
'$prix' as prix,
`ident` as ident,
`nom_emprunteur` as `e_nom`,
`prenom_emprunteur` as `e_prenom`,
IF((`date_naissance_emprunteur` != '0000-00-00' AND `date_naissance_emprunteur` IS NOT NULL), date_naissance_emprunteur, '1970-01-01') as `e_dob`,
`profession_emprunteur` as `e_profession`,
`anciennete_emprunteur` as `e_anciennete`,
`type_contrat_emprunteur` as `e_contrat`,
`Revenus_nets_imposables` as `e_revenus`,
`nom_coemprunteur` as `c_nom`,
`prenom_coemprunteur` as `c_prenom`,
IF((`date_naissance_coemprunteur` != '0000-00-00' AND `date_naissance_coemprunteur` IS NOT NULL), date_naissance_coemprunteur, '1970-01-01') as `c_dob`,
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
DATE_FORMAT(`date`, '%Y-%m-%d') as `date`,
`ip` as `ip`,
`num` as `site_provenance`
FROM `dossier`
WHERE `ident` = '$ident'
AND `traitement` NOT LIKE '%%%s|%%'";
//echo $sql."<hr>";

$res=$db_sp->query($sql);
if ($res->rowCount()==0){
	echo "<font color='magenta'>le leads $ident n existe pas<br></font>";
}
else {
	$sql2="SELECT id FROM leads_courtiers WHERE id_devis='$ident' and code_courtier='hsc_neodevis_immo'";
	$res2=$db_sp->query($sql2);
	if ($res2->rowCount()==0) {
		$l=$res->fetch(); //fetch assoc
		print_r($l);
		//webservice_9819de2d_neodevis_immo.inc
		$l_error=array();
		include ('./inc/webservice_'.$uuid.'_neodevis_immo.inc');
		if (count($l_error)) {
			echo $curl_retour;
		}
		else {
			echo "<font color='green'>Le lead $ident a été envoyé à neodevis_immo<br></font>";
		}
	}
	else{
		echo "<font color='orange'>Le lead $ident a déjà été envoyé à neodevis_immo<br></font>";
	}
}
ob_end_flush();
// -EOF-
