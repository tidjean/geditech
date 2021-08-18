<?php
$rdc_to_geditech=array();
$rdc_to_geditech['ident']='#';
$rdc_to_geditech['nom_emprunteur']='e_nom';
$rdc_to_geditech['prenom_emprunteur']='e_prenom';
$rdc_to_geditech['date_naissance_emprunteur']='e_dob';
$rdc_to_geditech['profession_emprunteur']='e_profession';
$rdc_to_geditech['anciennete_emprunteur']='e_anciennete';
$rdc_to_geditech['type_contrat_emprunteur']='e_contrat';
$rdc_to_geditech['Revenus_nets_imposables']='e_revenus';
$rdc_to_geditech['nom_coemprunteur']='c_nom';
$rdc_to_geditech['prenom_coemprunteur']='c_prenom';
$rdc_to_geditech['date_naissance_coemprunteur']='c_dob';
$rdc_to_geditech['profession_coemprunteur']='c_profession';
$rdc_to_geditech['anciennete_coemprunteur']='c_anciennete';
$rdc_to_geditech['type_contrat_coemprunteur']='c_contrat';
$rdc_to_geditech['Revenus_nets_imposables2']='c_revenus';
$rdc_to_geditech['adresse']='adresse';
$rdc_to_geditech['code_postal']='cp';
$rdc_to_geditech['ville']='ville';
$rdc_to_geditech['portable']='tel_gsm';
$rdc_to_geditech['telephone']='tel_fix';
$rdc_to_geditech['email']='email';
$rdc_to_geditech['situation_famille']='etat_civil';
$rdc_to_geditech['nombre_enfants']='nb_enf';
$rdc_to_geditech['age_enfants']='age_enf';
$rdc_to_geditech['revenus_fonciers']='rev_fonciers';
$rdc_to_geditech['caf_parent']='rev_caf';
$rdc_to_geditech['APL']='rev_apl';
$rdc_to_geditech['pension_alimentaire_percue']='rev_pens_alim';
$rdc_to_geditech['autres_revenus']='rev_autre';
$rdc_to_geditech['nature_autres_revenus']='rev_autre_nature';
$rdc_to_geditech['Logement']='logement';
$rdc_to_geditech['bien_immo']='valeur_immo';
$rdc_to_geditech['loyer']='loyer';
$rdc_to_geditech['pension_alimentaire_versee']='dep_pens_alim';
$rdc_to_geditech['total_solde_pret_immo_rachete']='immo_crd';
$rdc_to_geditech['montant_mensualite_pret_immo']='immo_mens';
$rdc_to_geditech['total_solde_pret_conso_racheter']='conso_crd';
$rdc_to_geditech['total_mensuel_pret']='conso_mens';
$rdc_to_geditech['montant_decouvert']='dettes_banque';
$rdc_to_geditech['montant_autres_dettes']='dettes_autres';
$rdc_to_geditech['Nature_dettes']='dettes_nature';
$rdc_to_geditech['montant_investissement']='tresorerie';
$rdc_to_geditech['rachat_credit']='rac_effectue';
$rdc_to_geditech['moyen_connu']='ficp';
$rdc_to_geditech['autres']='ib';
$rdc_to_geditech['commentaire']='commentaires';
$rdc_to_geditech['ip']='ip';
$rdc_to_geditech['num']='site_provenance';

$geditech_to_rdc = array();
foreach ($rdc_to_geditech as $key => $value){
	$geditech_to_rdc[$value]=$key;
}

$filtre = "(`ficp`!='yes' OR `ib`!='yes')
AND (`conso_crd` + `immo_crd` + `dettes_autres` + `dettes_banque`)>= '20000'
AND (`conso_crd`+ `dettes_autres` + `dettes_banque`) >= '15000'
AND (`e_revenus` + `c_revenus` + `rev_fonciers` + `rev_autre`)>='1500'
AND LOWER(`logement`) REGEXP 'propri'
AND LEFT(`cp`,2) !='99'
AND LEFT(`cp`,2) !='97'
AND (
	LOWER(  `e_contrat` ) REGEXP  '(cdi|fonctionnaire|public|retraite)'
	OR LOWER(  `c_contrat` ) REGEXP  '(cdi|fonctionnaire|public|retraite)'
	OR LOWER(  `e_profession` ) REGEXP  '(retraite)'
	OR LOWER(  `c_profession` ) REGEXP  '(retraite)'
	)";
	$filtre_replace=$filtre;
	foreach ($geditech_to_rdc as $key => $value){
		$filtre_replace=str_replace("`".$key."`","`".$value."`",$filtre_replace);
	}
	echo $filtre_replace;
	/*
	$lines="";
	$handle = fopen("filtre_rouaix.txt", "r");
	if ($handle) {
	while (($line = fgets($handle)) !== false) {
	foreach ($rdc_to_geditech as $key => $value){
	//$line=str_replace("row['$key']","l['$value']",$line);
	//$line=str_replace('row["'.$key.'"]','l["'.$value.'"]',$line);
	$line=str_replace("`$key`","`$value`",$line);
	//$line=str_replace($key,$value,$line);
}
$lines.=$line;
}
fclose($handle);
}
else {
echo "error opening the file";
}
$file='filtre_rouaix_geditech.txt';
file_put_contents($file, $lines);
//echo $lines;
*/
?>
