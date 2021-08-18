<?php
$nb_limit_rouaix=array();
//valeur par défaut : no limit du nombre d'envoi accepte par rouaix
$nb_limit_rouaix['mon']='no limit';
$nb_limit_rouaix['tue']='no limit';
$nb_limit_rouaix['wed']='no limit';
$nb_limit_rouaix['thu']='no limit';
$nb_limit_rouaix['fri']='no limit';
$nb_limit_rouaix['sat']='no limit';
$nb_limit_rouaix['sun']='no limit';

//__________________________________________________________________________________________________________________________
/*nombre de leads acceptés par rouaix quand il y a une limite pour un jour de la semaine qui écrase la valeur par défaut
attention les valeurs doivent être saisie entre '' car comparé à 0 'no limit' retourne TRUE alors que '0' compare à 'no limit' vaut FALSE
var_dump($nb_limit_rouaix[$day]=='no limit') vaut TRUE pour $nb_limit_rouaix[$day]=0*/


//$nb_limit_rouaix['mon']='5';
//$nb_limit_rouaix['tue']='0';
//$nb_limit_rouaix['wed']='0';
//$nb_limit_rouaix['thu']='0';
//$nb_limit_rouaix['fri']='0';
//$nb_limit_rouaix['sat']='0';
//$nb_limit_rouaix['sun']='0';
//__________________________________________________________________________________________________________________________
$day=date('D');
$day=strtolower($day);
$row=array();
$sql_count_lead_accepte_rouaix="
SELECT COUNT(*) 
FROM leads_courtiers
WHERE code_courtier = 'Rouaix exclusif PAR-335-00-69-00'
	AND info = 'succes : ok'
	AND SUBSTRING(transmis_le, 1, 10) = CURDATE()";
//version mysql 4.0 on ne peut caster un datetime en date avec la fonction DATE() 
//donc on prend les 10 premiers caracteres du champ transmis_le pour le comparer à la date du jour avec SUBSTRING 
//$res_count_lead_accepte_rouaix=mysqli_query($db_rdc, $sql_count_lead_accepte_rouaix) or debug(mysqli_error($db_rdc), true);
$res_count_lead_accepte_rouaix2=mysqli_query($db_rdc, $sql_count_lead_accepte_rouaix) or die (mysqli_error($db_rdc));
$count=mysqli_fetch_row($res_count_lead_accepte_rouaix2);
$nb_lead_accepte_rouaix=$count[0];
//echo $nb_limit_rouaix[$day]." ".$nb_lead_accepte_rouaix."<br>";
//si on a pas encore atteint la limite de lead accepte par rouaix aujourd'hui on soumet le lead
if ($nb_limit_rouaix[$day]=='no limit' || ((int)$nb_lead_accepte_rouaix < (int)$nb_limit_rouaix[$day])){
	//conversion champ $l[key_geditech] en $row[key_rdc]
	$row['ident']=$l['ident'];
	$row['nom_emprunteur']=$l['e_nom'];
	$row['prenom_emprunteur']=$l['e_prenom'];
	$row['date_naissance_emprunteur']=$l['e_dob'];
	$row['profession_emprunteur']=$l['e_profession'];
	$row['anciennete_emprunteur']=$l['e_anciennete'];
	$row['type_contrat_emprunteur']=$l['e_contrat'];
	$row['Revenus_nets_imposables']=$l['e_revenus'];
	$row['nom_coemprunteur']=$l['c_nom'];
	$row['prenom_coemprunteur']=$l['c_prenom'];
	$row['date_naissance_coemprunteur']=$l['c_dob'];
	$row['profession_coemprunteur']=$l['c_profession'];
	$row['anciennete_coemprunteur']=$l['c_anciennete'];
	$row['type_contrat_coemprunteur']=$l['c_contrat'];
	$row['Revenus_nets_imposables2']=$l['c_revenus'];
	$row['adresse']=$l['adresse'];
	$row['code_postal']=$l['cp'];
	$row['ville']=$l['ville'];
	$row['portable']=$l['tel_gsm'];
	$row['telephone']=$l['tel_fix'];
	$row['email']=$l['email'];
	$row['situation_famille']=$l['etat_civil'];
	$row['nombre_enfants']=$l['nb_enf'];
	$row['age_enfants']=$l['age_enf'];
	$row['revenus_fonciers']=$l['rev_fonciers'];
	$row['caf_parent']=$l['rev_caf'];
	$row['APL']=$l['rev_apl'];
	$row['pension_alimentaire_percue']=$l['rev_pens_alim'];
	$row['autres_revenus']=$l['rev_autre'];
	$row['nature_autres_revenus']=$l['rev_autre_nature'];
	$row['Logement']=$l['logement'];
	$row['bien_immo']=$l['valeur_immo'];
	$row['loyer']=$l['loyer'];
	$row['pension_alimentaire_versee']=$l['dep_pens_alim'];
	$row['total_solde_pret_immo_rachete']=$l['immo_crd'];
	$row['montant_mensualite_pret_immo']=$l['immo_mens'];
	$row['total_solde_pret_conso_racheter']=$l['conso_crd'];
	$row['total_mensuel_pret']=$l['conso_mens'];
	$row['montant_decouvert']=$l['dettes_banque'];
	$row['montant_autres_dettes']=$l['dettes_autres'];
	$row['Nature_dettes']=$l['dettes_nature'];
	$row['montant_investissement']=$l['tresorerie'];
	$row['rachat_credit']=$l['rac_effectue'];
	$row['moyen_connu']=$l['ficp'];
	$row['autres']=$l['ib'];
	$row['commentaire']=$l['commentaires'];
	$row['ip']=$l['ip'];
	$row['num']=$l['site_provenance'];
	// liste des champs par défaut
	$fields = array( //
		'xtor' => '', //* PAR-335-00-69-00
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
	$row['Logement'] = getKey(ucfirst($row['Logement']), $dropdown['situations_immobilieres'], '2');
	$row['situation_famille'] = getKey($row['situation_famille'], $dropdown['situations_familiales'], '1');
	$row['profession_emprunteur'] = getKey($row['profession_emprunteur'], $dropdown['statut_professionnels'], '2');
	$row['profession_coemprunteur'] = getKey($row['profession_coemprunteur'], $dropdown['statut_professionnels'], '2');
	$row['type_contrat_emprunteur'] = getKey($row['type_contrat_emprunteur'], $dropdown['contrats_de_travail'], '1');
	$row['type_contrat_coemprunteur'] = getKey($row['type_contrat_coemprunteur'], $dropdown['contrats_de_travail'], '1');
	// cas particuliers
	// if type_contrat == 1-CDI alors profession = 14-Salarié
	$row['type_contrat_emprunteur'] == '1' and $row['profession_emprunteur'] = '14';
	$row['type_contrat_coemprunteur'] == '1' and $row['profession_coemprunteur'] = '14';
	// if profession == 7-Fonctionnaire alors type_contrat = 1-CDI
	$row['profession_emprunteur'] == '7' and $row['type_contrat_emprunteur'] = '1';
	$row['profession_coemprunteur'] == '7' and $row['type_contrat_coemprunteur'] = '1';
	if (!empty($row['nom_coemprunteur'])) {
		empty($row['prenom_coemprunteur']) and $row['prenom_coemprunteur'] = 'B';
		(empty($row['date_naissance_coemprunteur']) or $row['date_naissance_coemprunteur'] == '0000-00-00') and $row['date_naissance_coemprunteur'] = '1970-01-01';
	}


	if (!empty($row['Revenus_nets_imposables2'])) {
		 empty($row['prenom_coemprunteur']) and $row['prenom_coemprunteur'] = 'B';
		 (empty($row['date_naissance_coemprunteur']) or $row['date_naissance_coemprunteur'] == '0000-00-00') and $row['date_naissance_coemprunteur'] = '1970-01-01';
	}
	# emprunteur
	empty($row['nom_emprunteur']) and $row['nom_emprunteur'] = 'no';
	empty($row['prenom_emprunteur']) and $row['prenom_emprunteur'] = 'A';
	(empty($row['date_naissance_emprunteur']) or $row['date_naissance_emprunteur'] == '0000-00-00') and $row['date_naissance_emprunteur'] = '1970-01-01';
	# loyer
	$row['Logement'] == '2' and empty($row['loyer']) and $row['loyer'] = '666';
	# telephones
	$row['telephone'] = preg_replace("/\D+/", '', $row['telephone']);
	$row['portable'] = preg_replace("/\D+/", '', $row['portable']);
	$row['telephone'] = substr($row['telephone'], -9);
	$row['portable'] = substr($row['portable'], -9);
	!empty($row['telephone']) and $row['telephone'] = str_pad($row['telephone'], 10, '0', STR_PAD_LEFT);
	!empty($row['portable']) and $row['portable'] = str_pad($row['portable'], 10, '0', STR_PAD_LEFT);
	strlen($row['portable']) != 10 and strlen($row['telephone']) != 10 and $row['telephone'] = '0123456789' and $row['portable'] = '';
	// Vérifie "doublons autre"
	$c = curl_init();
	curl_setopt($c, CURLOPT_URL, 'http://www.leadivide.com/service/partenaire.php?xtor=PAR-335-00-69-00');
	//curl_setopt($c, CURLOPT_TIMEOUT, 3);
	curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($c, CURLOPT_HEADER, false);
	curl_setopt($c, CURLOPT_POST, true);
	curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query(array(
		'mode' => '2',
		'email' => $row['email'],
		'emp_nom' => $row['nom_emprunteur'],
		'emp_prenom' => $row['prenom_emprunteur'],
		'emp_naissance' => $row['date_naissance_emprunteur'])));
	$retour = curl_exec($c);
	if (strpos($retour, 'succes : ok') === false){
		$t_status = 'error';
		$t_info = "doublon ".trim($retour);
	}
	else{
		curl_close($c);
		unset($c, $retour);
		// XTOR - il ne tiens plus compte de l'exclusif ou non car tout est parreil
		# non exclusif
		$xtor = 'PAR-335-00-69-00';
		# exclusif
		$row['num'] == '787' and $xtor = 'PAR-335-00-69-00';
		# test
		###$xtor = 'PAR-69-00';
		// process
		$t = $fields;
		if ($row['total_solde_pret_immo_rachete']=='0') $row['total_solde_pret_immo_rachete']=1;
		// ecrase les données par défaut
		$t['ident'] = $row['ident'];
		$t['situation_famille'] = $row['situation_famille'];
		$t['nom_emprunteur'] = $row['nom_emprunteur'];
		$t['prenom_emprunteur'] = $row['prenom_emprunteur'];
		$t['date_naissance_emprunteur'] = $row['date_naissance_emprunteur'];
		$t['nombre_enfants'] = $row['nombre_enfants'];
		$t['coemprunteur'] = (!empty($row['nom_coemprunteur'])?'t':'f');
		$t['nom_coemprunteur'] = $row['nom_coemprunteur'];
		$t['prenom_coemprunteur'] = $row['prenom_coemprunteur'];
		$t['date_naissance_coemprunteur'] = $row['date_naissance_coemprunteur'];
		$t['adresse'] = $row['adresse'];
		$t['code_postal'] = $row['code_postal'];
		$t['ville'] = $row['ville'];
		$t['email'] = $row['email'];
		$t['portable'] = $row['portable'];
		$t['telephone'] = $row['telephone'];
		$t['logement'] = $row['Logement'];
		$t['loyer'] = $row['loyer'];
		$t['fichage_banque'] = ($row['moyen_connu'] == 'oui'?'t':'f'); // (t=Oui - f=Non)
		$t['bien_immo'] = $row['bien_immo']; // (si situation = Propriétaire)
		$t['revenus_nets_imposables'] = $row['Revenus_nets_imposables'];
		$t['profession_emprunteur'] = $row['profession_emprunteur'];
		$t['type_contrat_emprunteur'] = $row['type_contrat_emprunteur'];
		$t['anciennete_emprunteur'] = $row['anciennete_emprunteur'];
		$t['revenus_nets_imposables2'] = $row['Revenus_nets_imposables2'];
		$t['profession_coemprunteur'] = $row['profession_coemprunteur'];
		$t['type_contrat_coemprunteur'] = $row['type_contrat_coemprunteur'];
		$t['anciennete_coemprunteur'] = $row['anciennete_coemprunteur'];
		$t['montant_mensualite_pret_immo'] = $row['montant_mensualite_pret_immo'];
		$t['total_solde_pret_immo_rachete'] = $row['total_solde_pret_immo_rachete'];
		$t['total_mensuel_pret'] = $row['total_mensuel_pret'];
		$t['total_solde_pret_conso_racheter'] = $row['total_solde_pret_conso_racheter'];
		$t['montant_decouvert'] = $row['montant_decouvert'];
		$t['age_enfants'] = $row['age_enfants'];
		$t['conge_dates'] = $row['conge_dates'];
		$t['autres_revenus'] = $row['autres_revenus'];
		$t['nature_autres_revenus'] = $row['nature_autres_revenus'];
		$t['montant_autres_dettes'] = $row['montant_autres_dettes'];
		$t['nature_dettes'] = $row['Nature_dettes'];
		$t['commentaire'] = $row['commentaire'];
		$t['date'] = $row['date'];
		#$t['total_allocations_percues'] = $row['total_allocations_perçues'];
		$t['caf_parent'] = $row['caf_parent'];
		$t['revenus_fonciers'] = $row['revenus_fonciers'];
		$t['pension_alimentaire_percue'] = $row['pension_alimentaire_percue'];
		$t['APL'] = $row['APL'];
		$t['hebergement'] = $row['hebergement'];
		$t['pension_alimentaire_versee'] = $row['pension_alimentaire_versee'];
		$t['age_enfants_concernes'] = $row['age_enfants_concernes'];
		$t['total_solde_pret_immo_non_rachete'] = $row['total_solde_pret_immo_non_rachete'];
		$t['total_solde_pret_conso_non_rachete'] = $row['total_solde_pret_conso_non_rachete'];
		$t['retard_echeance_credits'] = $row['retard_echeance_credits'];
		$t['rachat_credit'] = $row['rachat_credit'];
		$t['Indivision'] = $row['Indivision'];
		$t['autres_biens'] = $row['autres_biens'];
		$t['projet'] = $row['projet'];
		$t['montant_investissement'] = $row['montant_investissement'];
		$t['apport'] = $row['apport'];
		$t['montant_apport'] = $row['montant_apport'];
		$t['motif'] = $row['motif'];
		$t['reex'] = $row['reex'];
		$t['moyen_connu'] = $row['moyen_connu'];
		$t['autres'] = ($row['autres'] == 'oui'?'1':'0');
		$t['num'] = $row['num'];
		$t['statut'] = $row['statut'];
		$t['ip'] = $row['ip'];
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
		//echo "<hr>";
		//print_r($t);
		//echo "<hr>";
		#debug($t, true);
		#continue;
		// Initialisation de la ressource curl
		
		$c = curl_init();
		curl_setopt($c, CURLOPT_URL, 'http://www.leadivide.com/service/partenaire.php?xtor='.$xtor);
		//curl_setopt($c, CURLOPT_TIMEOUT, 3);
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
			$t_info = "erreur curl envoi ".curl_error($c);
		}
		// Si tout c'est bien passé on affiche le contenu de la requête
		else {
			$t_status = 'ok';
			$t_info = trim($retour);
		}
		
		
	}
	// On ferme la ressource
	curl_close($c);
	unset($c, $retour);
	if (isset($db_rc)){
		$t = array();
		$t['code_courtier'] = 'Rouaix exclusif PAR-335-00-69-00';
		$t['id_devis'] = $l['ident'];
		$t['email'] = $l['email'];
		$t['transmis_le'] = 'NOW';
		$t['status'] = $t_status;
		$t['info'] = $t_info;
		$t['query'] = "webservice : ".$t_query;
		$t = queryInsertRow('leads_courtiers', $t);
		//echo $t."<hr>";
		#debug($t, true);
		$db_rc->query($t);
		unset($t);
	}
}
?>