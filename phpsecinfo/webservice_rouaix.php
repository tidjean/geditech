<?php
// liste des champs par défaut
$fields = array( //
	'xtor' => '', //* PAR-69-01 // PAR-69-02
	'ident' => '', //
	'situation_famille' => '', //
	'nom_emprunteur' => '', //*
	'prenom_emprunteur' => '', //*
	'date_naissance_emprunteur' => '', //* Y-m-d
	'nombre_enfants' => '0', //
	'coemprunteur' => '', // (t=Oui - f=Non)
	'nom_coemprunteur' => '', //*
	'prenom_coemprunteur' => '', //*
	'date_naissance_coemprunteur' => '', //*
	'adresse' => '', //
	'code_postal' => '', //*
	'ville' => '', //
	'email' => '', //*
	'portable' => '', //*
	'telephone' => '', //*
	'logement' => '', //
	'loyer' => '', //* (si situation = locataire)
	'fichage_banque' => '', // (t=Oui - f=Non)
	'bien_immo' => '', // (si situation = Propriétaire)
	'revenus_nets_imposables' => '', //
	'profession_emprunteur' => '', //*
	'type_contrat_emprunteur' => '', //*
	'anciennete_emprunteur' => '', // AAAA-MM-JJ
	'revenus_nets_imposables2' => '', //
	'profession_coemprunteur' => '', //*
	'type_contrat_coemprunteur' => '', //*
	'anciennete_coemprunteur' => '', // AAAA-MM-JJ
	'montant_mensualite_pret_immo' => '', //*
	'total_solde_pret_immo_rachete' => '', //*
	'total_mensuel_pret' => '', //*
	'total_solde_pret_conso_racheter' => '', //*
	'montant_decouvert' => '', //
	'age_enfants' => '', // (AAAA-MM-JJ;AAAA-MMJJ;etc.)
	'conge_dates' => '', // Y-m-d
	'autres_revenus' => '', //
	'nature_autres_revenus' => '', //
	'montant_autres_dettes' => '', //
	'nature_dettes' => '', //
	'commentaire' => '', //
	'date' => '', // Y-m-d
	'total_allocations_percues' => '', //
	'caf_parent' => '', //
	'revenus_fonciers' => '', //
	'pension_alimentaire_percue' => '', //
	'APL' => '', //
	'hebergement' => '', //
	'pension_alimentaire_versee' => '', //
	'age_enfants_concernes' => '', // (AAAA-MM-JJ;AAAA-MMJJ;etc..)
	'total_solde_pret_immo_non_rachete' => '', //
	'total_solde_pret_conso_non_rachete' => '', //
	'retard_echeance_credits' => '', //
	'rachat_credit' => '', //
	'Indivision' => '', //
	'autres_biens' => '', //
	'projet' => '', //
	'montant_investissement' => '', //
	'apport' => '', //
	'montant_apport' => '', //
	'motif' => '', //
	'reex' => '', //
	'moyen_connu' => '', //
	'autres' => '', //
	'num' => '', //
	'statut' => '', //
	'ip' => '', //
	'traitement' => '', //
	'pass' => '', //
);
if (!function_exists('getKey')) {
	function getKey($value, $array, $default = '1') {
		foreach ($array as $k => $v) {
			if ($v == $value or $v == utf8_decode($value) or $v == utf8_encode($value))
			return $k;
		}
		unset($k, $v);
		return $default;
	}
}
// listes des valeurs
$dropdown = array();
$dropdown['situations_immobilieres'] = array( //
	'1' => 'Proprietaire', //
	'2' => 'Locataire', //
	'3' => 'Hébergé par la famille', //
	'4' => 'Hébergé par un ami', //
	'5' => 'Logement de fonction', //
	'6' => 'Inconnue', //
);
$dropdown['statut_professionnels'] = array( //
	'1' => 'Artisan', //
	'2' => 'Autre', //
	'3' => 'Commerçant', //
	'4' => 'Demandeur d`emploi', //
	'5' => 'Etudiant', //
	'6' => 'Femme / Homme au foyer', //
	'7' => 'Fonctionnaire', //
	'8' => 'Gérant de Société', //
	'9' => 'Intermittent', //
	'10' => 'Invalide', //
	'11' => 'Militaire', //
	'12' => 'Profession libérale', //
	'13' => 'Retraité / Pré retraité', //
	'14' => 'Salarié', //
	'15' => 'Travailleur indépendant', //
);
$dropdown['contrats_de_travail'] = array( //
	'1' => 'CDI', //
	'2' => 'CDD', //
	'3' => 'Interim moins de 3 ans', //
	'4' => 'Interim plus de 3 ans', //
	'5' => 'Sans objet', //
);
$dropdown['situations_familiales'] = array( //
	'1' => 'Célibataire', //
	'2' => 'Union libre', //
	'3' => 'Pacsé', //
	'4' => 'Marié', //
	'5' => 'Séparé', //
	'6' => 'Divorcé', //
	'7' => 'Veuf', //
);
// fix
# $dropdown
$l['logement'] = getKey(ucfirst($l['logement']), $dropdown['situations_immobilieres'], '2');
$l['etat_civil'] = getKey($l['etat_civil'], $dropdown['situations_familiales'], '1');
$l['e_profession'] = getKey($l['e_profession'], $dropdown['statut_professionnels'], '2');
$l['c_profession'] = getKey($l['c_profession'], $dropdown['statut_professionnels'], '2');
$l['e_contrat'] = getKey($l['e_contrat'], $dropdown['contrats_de_travail'], '1');
$l['c_contrat'] = getKey($l['c_contrat'], $dropdown['contrats_de_travail'], '1');
// cas particuliers
// if type_contrat == 1-CDI alors profession = 14-Salarié
$l['e_contrat'] == '1' and $l['e_profession'] = '14';
$l['c_contrat'] == '1' and $l['c_profession'] = '14';
// if profession == 7-Fonctionnaire alors type_contrat = 1-CDI
$l['e_profession'] == '7' and $l['e_contrat'] = '1';
$l['c_profession'] == '7' and $l['c_contrat'] = '1';
if (!empty($l['c_nom'])) {
	empty($l['c_prenom']) and $l['c_prenom'] = 'B';
	(empty($l['c_dob']) or $l['c_dob'] == '0000-00-00') and $l['c_dob'] = '1970-01-01';
}
if (!empty($l['c_revenus'])) {
	empty($l['c_prenom']) and $l['c_prenom'] = 'B';
	(empty($l['c_dob']) or $l['c_dob'] == '0000-00-00') and $l['c_dob'] = '1970-01-01';
}
# emprunteur
empty($l['e_nom']) and $l['e_nom'] = 'no';
empty($l['e_prenom']) and $l['e_prenom'] = 'A';
(empty($l['e_dob']) or $l['e_dob'] == '0000-00-00') and $l['e_dob'] = '1970-01-01';
# loyer
$l['logement'] == '2' and empty($l['loyer']) and $l['loyer'] = '666';
# telephones
$l['tel_fix'] = preg_replace("/\D+/", '', $l['tel_fix']);
$l['tel_gsm'] = preg_replace("/\D+/", '', $l['tel_gsm']);
$l['tel_fix'] = substr($l['tel_fix'], -9);
$l['tel_gsm'] = substr($l['tel_gsm'], -9);
!empty($l['tel_fix']) and $l['tel_fix'] = str_pad($l['tel_fix'], 10, '0', STR_PAD_LEFT);
!empty($l['tel_gsm']) and $l['tel_gsm'] = str_pad($l['tel_gsm'], 10, '0', STR_PAD_LEFT);
strlen($l['tel_gsm']) != 10 and strlen($l['tel_fix']) != 10 and $l['tel_fix'] = '0123456789' and $l['tel_gsm'] = '';
// Vérifie "doublons autre"
$c = curl_init();
curl_setopt($c, CURLOPT_URL, 'http://www.rouaixfinances.fr/partenaire.php?xtor=PAR-69-01');
curl_setopt($c, CURLOPT_TIMEOUT, 3);
curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
curl_setopt($c, CURLOPT_HEADER, false);
curl_setopt($c, CURLOPT_POST, true);
curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query(array(
	'mode' => '2',
	'email' => $l['email'],
	'emp_nom' => $l['e_nom'],
	'emp_prenom' => $l['e_prenom'],
	'emp_naissance' => $l['e_dob'])));
	$retour = curl_exec($c);curl_close($c);if (strpos($retour, 'succes : ok') === false){	$t_status = 'ok';	$t_info = trim($retour);}else{	curl_close($c);	unset($c, $retour);	// XTOR - il ne tiens plus compte de l'exclusif ou non car tout est parreil
		# non exclusif
		$xtor = 'PAR-69-01';
		# exclusif
		$l['site_provenance'] == '787' and $xtor = 'PAR-69-02';
		# test
		###$xtor = 'PAR-69-00';
		// process
		$t = $fields;
		// ecrase les données par défaut
		$t['ident'] = $l['#'];
		$t['situation_famille'] = $l['etat_civil'];
		$t['nom_emprunteur'] = $l['e_nom'];
		$t['prenom_emprunteur'] = $l['e_prenom'];
		$t['date_naissance_emprunteur'] = $l['e_dob'];
		$t['nombre_enfants'] = $l['nb_enf'];
		$t['coemprunteur'] = (!empty($l['c_nom'])?'t':'f');
		$t['nom_coemprunteur'] = $l['c_nom'];
		$t['prenom_coemprunteur'] = $l['c_prenom'];
		$t['date_naissance_coemprunteur'] = $l['c_dob'];
		$t['adresse'] = $l['adresse'];
		$t['code_postal'] = $l['cp'];
		$t['ville'] = $l['ville'];
		$t['email'] = $l['email'];
		$t['portable'] = $l['tel_gsm'];
		$t['telephone'] = $l['tel_fix'];
		$t['logement'] = $l['logement'];
		$t['loyer'] = $l['loyer'];
		$t['fichage_banque'] = ($l['ficp'] == 'oui'?'t':'f'); // (t=Oui - f=Non)
		$t['bien_immo'] = $l['valeur_immo']; // (si situation = Propriétaire)
		$t['revenus_nets_imposables'] = $l['e_revenus'];
		$t['profession_emprunteur'] = $l['e_profession'];
		$t['type_contrat_emprunteur'] = $l['e_contrat'];
		$t['anciennete_emprunteur'] = $l['e_anciennete'];
		$t['revenus_nets_imposables2'] = $l['c_revenus'];
		$t['profession_coemprunteur'] = $l['c_profession'];
		$t['type_contrat_coemprunteur'] = $l['c_contrat'];
		$t['anciennete_coemprunteur'] = $l['c_anciennete'];
		$t['montant_mensualite_pret_immo'] = $l['immo_mens'];
		$t['total_solde_pret_immo_rachete'] = $l['immo_crd'];
		$t['total_mensuel_pret'] = $l['conso_mens'];
		$t['total_solde_pret_conso_racheter'] = $l['conso_crd'];
		$t['montant_decouvert'] = $l['dettes_banque'];
		$t['age_enfants'] = $l['age_enf'];
		$t['conge_dates'] = $row['conge_dates'];
		$t['autres_revenus'] = $l['rev_autre'];
		$t['nature_autres_revenus'] = $l['rev_autre_nature'];
		$t['montant_autres_dettes'] = $l['dettes_autres'];
		$t['nature_dettes'] = $l['dettes_nature'];
		$t['commentaire'] = $l['commentaires'];
		$t['date'] = $row['date'];
		#$t['total_allocations_percues'] = $row['total_allocations_perçues'];
		$t['caf_parent'] = $l['rev_caf'];
		$t['revenus_fonciers'] = $l['rev_fonciers'];
		$t['pension_alimentaire_percue'] = $l['rev_pens_alim'];
		$t['APL'] = $l['rev_apl'];
		$t['hebergement'] = $row['hebergement'];
		$t['pension_alimentaire_versee'] = $l['dep_pens_alim'];
		$t['age_enfants_concernes'] = $row['age_enfants_concernes'];
		$t['total_solde_pret_immo_non_rachete'] = $row['total_solde_pret_immo_non_rachete'];
		$t['total_solde_pret_conso_non_rachete'] = $row['total_solde_pret_conso_non_rachete'];
		$t['retard_echeance_credits'] = $row['retard_echeance_credits'];
		$t['rachat_credit'] = $l['rac_effectue'];
		$t['Indivision'] = $row['Indivision'];
		$t['autres_biens'] = $row['autres_biens'];
		$t['projet'] = $row['projet'];
		$t['montant_investissement'] = $l['tresorerie'];
		$t['apport'] = $row['apport'];
		$t['montant_apport'] = $row['montant_apport'];
		$t['motif'] = $row['motif'];
		$t['reex'] = $row['reex'];
		$t['moyen_connu'] = $l['ficp'];
		$t['autres'] = ($l['ib'] == 'oui'?'1':'0');
		$t['num'] = $l['site_provenance'];
		$t['statut'] = $row['statut'];
		$t['ip'] = $l['ip'];
		$t['traitement'] = $row['traitement'];
		$t['pass'] = $row['pass'];
		unset($row);
		// champs non utilisé mais présents
		$t['total_allocations_percues'] = '';
		$t['caf_parent'] = '';
		$t['revenus_fonciers'] = '';
		$t['pension_alimentaire_percue'] = '';
		$t['APL'] = '';
		$t['hebergement'] = '';
		$t['pension_alimentaire_versee'] = '';
		$t['age_enfants_concernes'] = '';
		$t['total_solde_pret_immo_non_rachete'] = '';
		$t['total_solde_pret_conso_non_rachete'] = '';
		$t['retard_echeance_credits'] = '';
		$t['rachat_credit'] = '';
		$t['Indivision'] = '';
		$t['autres_biens'] = '';
		$t['projet'] = '';
		$t['montant_investissement'] = '';
		$t['apport'] = '';
		$t['montant_apport'] = '';
		$t['motif'] = '';
		$t['reex'] = '';
		$t['moyen_connu'] = '';
		$t['autres'] = '';
		$t['num'] = ''; // attention ! ne pas indiquer que les leads qui viens du site nouvodepart.com
		$t['statut'] = '';
		$t['ip'] = '';
		$t['traitement'] = '';
		// fix
		# cf. mail du 2012-09-12
		if ((int)$t['revenus_nets_imposables2'] > 10 and $t['coemprunteur'] == 'f') {
			empty($t['nom_coemprunteur']) and $t['nom_coemprunteur'] = $t['nom_emprunteur'];
			empty($t['prenom_coemprunteur']) and $t['prenom_coemprunteur'] = $t['prenom_emprunteur'];
			(empty($t['date_naissance_coemprunteur']) or $t['date_naissance_coemprunteur'] == '0000-00-00') and $t['date_naissance_coemprunteur'] = $t['date_naissance_emprunteur'];
			$t['coemprunteur'] = 't';
		}
		// la clé "xtor" est utilisé en GET
		unset($t['xtor']);
		#debug($t, true);
		#continue;
		// Initialisation de la ressource curl
		$c = curl_init();
		curl_setopt($c, CURLOPT_URL, 'http://www.rouaixfinances.fr/partenaire.php?xtor='.$xtor);
		curl_setopt($c, CURLOPT_TIMEOUT, 3);
		// On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
		curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
		// On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour
		curl_setopt($c, CURLOPT_HEADER, false);
		// On indique à curl d'envoyer une requete post
		curl_setopt($c, CURLOPT_POST, true);
		// On donne les paramêtre de la requete post
		curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query($t));
		// append $xtor
		$t['xtor'] = $xtor;
		$t_query = serialize($t);
		// On execute la requete
		$retour = curl_exec($c);
		// On a une erreur alors on l'a leve
		if ($retour === false) {
			$t_status = 'error';
			$t_info = curl_error($c);
		}
		// Si tout c'est bien passé on affiche le contenu de la requête
		else {
			$t_status = 'ok';
			$t_info = trim($retour);
		}
		// On ferme la ressource
	}curl_close($c);unset($c, $retour);
	if (isset($db_rdc)){	$t = array();	$t['code_courtier'] = 'panoranet';	$t['id_devis'] = $l['ident'];	$t['email'] = $l['email'];	$t['transmis_le'] = 'NOW';	$t['status'] = $analyse['ok'];	$t['info'] = $analyse['message'];	$t['query'] = serialize($t_fields);	$t = queryInsertRow('leads_courtiers', $t);	//echo $t."<hr>";	#debug($t, true);	mysql_query($t, $db_rdc) or debug(mysql_error($db_rdc), true);	unset($t);}?>
