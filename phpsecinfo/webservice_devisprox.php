<?php
$locataire = locataire($l['logement'], $l['loyer']);
$detail_projet = detail_projet($l['immo_mens']);
$estimation_patrimoine = $estimation_par = '';
if ($locataire == 1) { //echo $l['valeur_immo'];
	$estimation_patrimoine = estimation_patrimoine($l['valeur_immo']);
	$estimation_par = 3; //pas de champ dans la base faisant reference � qui � fait l'estimation.
}
$projet_seul = projet_seul($l['c_nom']);
$situation_famille = situation_famille($l['etat_civil']);
$nbre_enfant = nbre_enfant($l['nb_enf']);
$dob_enf = dob_enf($l['nb_enf']);
$nb_credit_conso = rand(2, 4);
$montant_remboursement_mensuel_conso = montant_remboursement_mensuel_conso($l['conso_mens']);
$capitaux_restant_dus_conso = capitaux_restant_dus_conso($l['conso_crd'], $l['dettes_autres'], $l['tresorerie']);
$nb_credit_immo = nb_credit_immo($l['immo_mens']); //si montant alors nb_credit_immo=1;
$montant_remboursements_mensuel_immo = montant_remboursements_mensuel_immo($l['immo_mens']);
$capitaux_restant_dus_immo = capitaux_restant_dus_immo($l['immo_crd']);
//$tresorerie="&tresorerie=0";
$salaire = $l['e_revenus'];
if (($l['c_revenus']) != "")
$cj_salaire = $l['c_revenus'];
else
$cj_salaire = "";
if ($l['rev_caf'] != 0 && is_nombre($l['rev_caf']))
$allocation_famill = $l['rev_caf'];
else
$allocation_famill = "";
if ($l['rev_fonciers'] != 0 && is_nombre($l['rev_fonciers']))
$loyers_percu = $l['rev_fonciers'];
else
$loyers_percu = "";
if (is_nombre($l['rev_autre']) && $l['rev_autre'] != 0)
$autres_revenus = $l['rev_autre'];
else
$autres_revenus = "";
if ($l['loyer'] != 0 && is_nombre($l['loyer']))
$montant_votre_loyer = $l['loyer'];
else
$montant_votre_loyer = "";
if ($l['dep_pens_alim'] != 0 && is_nombre($l['dep_pens_alim']))
$montant_pension_versee = $l['dep_pens_alim'];
else
$montant_pension_versee = "";
$ficp = ($l['ficp'] == "oui")?1:2;
$deja_restructure = ($l['motif'] == 'oui'?1:2); // ce champ vaut rac_deja_fait;
list($year, $month, $day) = explode("-", $l['e_dob']);
$dob = $year."-".$month."-".$day;
$nationalite = 1;
$profession = profession($l['e_profession'], "&profession=");
$secteur_activite = 18;
$contrat_de_travail = contrat_travail($l['e_contrat'], "&contrat_travail=");
$anciennete = anciennete($l['e_anciennete'], "&anciennete=");
if ($l['c_revenus'] != "") {
	if ($l['c_nom'] != "") {
		$cj_nom = $l['c_nom'];
		$cj_prenom = $l['c_prenom'];
	}
	else {
		$cj_nom = $l['e_nom'];
		$cj_prenom = 'NC';
	}
	list($year, $month, $day) = explode("-", $l['c_dob']);
	$cj_dob = $year."-".$month."-".$day;
	$cj_profession = profession($l['c_profession'], "&cj_profession=");
	$cj_secteur_activite = 18;
	$cj_contrat_de_travail = contrat_travail($l['c_contrat'], "&cj_contrat_travail=");
	$cj_anciennete = anciennete($l['c_anciennete'], "&cj_anciennete=");
}
else {
	$cj_nom = "";
	$cj_prenom = "";
	$cj_dob = "";
	$cj_profession = "";
	$cj_secteur_activite = "";
	$cj_contrat_de_travail = "";
	$cj_anciennete = "";
	$cj_salaire = 0;
}
$civilite = 1;
$nom = $l['e_nom'];
$prenom = $l['e_prenom'];
$adresse = $l['adresse'];
$pays = pays($l['cp']);
$cp = (strlen($l['cp']) == 5)?$l['cp']:"";
$ville = $l['ville'];
$telephone = telephone($l['tel_gsm'], $l['tel_fix']);
$tresorerie = $l['tresorerie'];
$email = $l['email'];
$t = array();
$t['locataire'] = $locataire;
$t['detail_projet'] = $detail_projet;
$t['estimation_patrimoine'] = $estimation_patrimoine;
$t['estimation_par'] = $estimation_par;
$t['projet_seul'] = $projet_seul;
$t['situation_famille'] = $situation_famille;
$t['nbre_enfant'] = $nbre_enfant;
for ($i = 1; $i <= $nbre_enfant; $i++) {
	$t['dob_enf'.$i] = "0000-00-00";
}
unset($i);
$t['nb_credit_conso'] = $nb_credit_conso;
$t['montant_remboursements_mensuel_conso'] = $montant_remboursement_mensuel_conso;
$t['capitaux_restant_dus_conso'] = $capitaux_restant_dus_conso;
$t['nb_credit_immo'] = $nb_credit_immo;
$t['montant_remboursements_mensuel_immo'] = $montant_remboursements_mensuel_immo;
$t['capitaux_restant_dus_immo'] = $capitaux_restant_dus_immo;
$t['tresorerie'] = $tresorerie;
$t['salaire'] = $salaire;
$t['cj_salaire'] = $cj_salaire;
$t['loyers_percu'] = $loyers_percu;
$t['autres_revenus'] = $autres_revenus;
$t['montant_votre_loyer'] = $montant_votre_loyer;
$t['montant_pension_versee'] = $montant_pension_versee;
$t['FICP'] = $ficp;
$t['deja_restructure'] = $deja_restructure;
$t['dob'] = $dob;
$t['nationalite'] = $nationalite;
$t['profession'] = $profession;
$t['secteur_activite'] = $secteur_activite;
$t['contrat_travail'] = $contrat_de_travail;
$t['anciennete'] = $anciennete;
$t['cj_nom'] = $cj_nom;
$t['cj_prenom'] = $cj_prenom;
$t['cj_profession'] = $cj_profession;
$t['cj_secteur_activite'] = $cj_secteur_activite;
$t['cj_contrat_travail'] = $cj_contrat_de_travail;
$t['cj_anciennete'] = $cj_anciennete;
$t['civilite'] = $civilite;
$t['nom'] = $nom;
$t['prenom'] = $prenom;
$t['adresse'] = $adresse;
$t['pays'] = $pays;
$t['cp'] = $cp;
$t['ville'] = $ville;
$t['tel_mobile'] = $telephone[0];
$t['tel_domicile'] = $telephone[1];
$t['email'] = $email;
$t['mail_partenaire'] = 2;
$t['type_locataire'] = ($locataire == 2)?1:'';
?>
