<?php



#return; //mises en pause du service

# CMS :: security

defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));





/**

* Variables utilis�s

* $l - lead

* $c - courtier

*

**/





#debug($l, true);





// fix



# 1 C�libataire; 2 Concubin, pacs�; 3 Mari�; 4 Divorc�, s�par�; 5 Veuf

if (strpos($l['etat_civil'], 'libataire') !== false) {

  $l['etat_civil'] = '1';

}

elseif (strpos($l['etat_civil'], 'oncubin') !== false or strpos($l['etat_civil'], 'nion') !== false) {

  $l['etat_civil'] = '2';

}

elseif (strpos($l['etat_civil'], 'mari') !== false or strpos($l['etat_civil'], 'pacs') !== false) {

  $l['etat_civil'] = '3';

}

elseif (strpos($l['etat_civil'], 'separe') !== false or strpos($l['etat_civil'], 'divorc') !== false) {

  $l['etat_civil'] = '4';

}

elseif (strpos($l['etat_civil'], 'veu') !== false) {

  $l['etat_civil'] = '5';

}

elseif ($l['etat_civil'] == '' and $l['c_dob'] != '') {

  $l['etat_civil'] = '2';

}

else {

  $l['etat_civil'] = '1';

}





# 1 Salari� cadre; 2 Salari� non cadre; 3 Fonctionnaire cadre; 4 Fonctionnaire non cadre; 5 Enseignant; 6 Commercant; 7 Agriculteur; 8 Artisan; 9 Chef d'entreprise; 10 Profession lib�rale s�dentaire; 11 Profession lib�rale non s�dentaire; 12 VRP; 13 Militaire; 14 Ouvrier; 15 Intermittant du spectable; 16 Forain; 17 Etudiant; 18 Retrait�; 19 Sans activit� professionelle; 20 Autre

## emprunteur

if (strpos($l['e_profession'].' '.$l['e_contrat'], 'cdi') !== false) {

  $l['e_profession'] = '2';

  $l['e_contrat'] = '1';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'cdd') !== false) {

  $l['e_profession'] = '2';

  $l['e_contrat'] = '2';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'fonctionnaire') !== false //

or strpos($l['e_profession'].' '.$l['e_contrat'], 'public') !== false //

) {

  $l['e_profession'] = '3';

  $l['e_contrat'] = '1';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'retrait') !== false) {

  $l['e_profession'] = '18';

  #$l['e_contrat'] = '4';

  # valori cdi

  #$l['e_profession'] = '2';

  $l['e_contrat'] = '1';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'rim') !== false) {

  $l['e_profession'] = '14';

  $l['e_contrat'] = '3';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'rmi') !== false) {

  $l['e_profession'] = '15';

  $l['e_contrat'] = '2';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'travailleur') !== false //

or strpos($l['e_profession'].' '.$l['e_contrat'], 'independant') !== false //

or strpos($l['e_profession'].' '.$l['e_contrat'], 'chef') !== false //

) {

  $l['e_profession'] = '9';

  $l['e_contrat'] = '4';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'autre') !== false) {

  $l['e_profession'] = '20';

  $l['e_contrat'] = '4';

}





## coemprunteur

if (strpos($l['c_profession'].' '.$l['c_contrat'], 'cdi') !== false) {

  $l['c_profession'] = '2';

  $l['c_contrat'] = '1';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'cdd') !== false) {

  $l['c_profession'] = '2';

  $l['c_contrat'] = '2';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'fonctionnaire') !== false //

or strpos($l['c_profession'].' '.$l['c_contrat'], 'public') !== false //

) {

  $l['c_profession'] = '3';

  $l['c_contrat'] = '1';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'retrait') !== false) {

  $l['c_profession'] = '18';

  #$l['c_contrat'] = '4';

  # valori cdi

  #$l['c_profession'] = '2';

  $l['c_contrat'] = '1';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'rim') !== false) {

  $l['c_profession'] = '14';

  $l['c_contrat'] = '3';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'rmi') !== false) {

  $l['c_profession'] = '15';

  $l['c_contrat'] = '2';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'travailleur') !== false //

or strpos($l['c_profession'].' '.$l['c_contrat'], 'independant') !== false //

or strpos($l['c_profession'].' '.$l['c_contrat'], 'chef') !== false //

) {

  $l['c_profession'] = '9';

  $l['c_contrat'] = '4';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'autre') !== false) {

  $l['c_profession'] = '20';

  $l['c_contrat'] = '4';

}





$l['ficp'] = ($l['ficp'] == 'yes'?'1':'0'); // 0 Non; 1 Oui



// 1 Propri�taire; 2 Locataire; 3 H�berg� � titre gratuit; 4 Logement de fonction; 5 Autres

if (strpos($l['logement'], 'ocataire') !== false) {

  $l['logement'] = '2';

}

elseif (strpos($l['logement'], 'propri') !== false) {

  $l['logement'] = '1';

}

elseif (strpos($l['logement'], 'heberg') !== false or strpos($l['logement'], 'loge') !== false) {

  if (strpos($l['logement'], 'fam') !== false) {

    $l['logement'] = '3';

  }

  elseif (strpos($l['logement'], 'employeur') !== false or strpos($l['logement'], 'fonction') !== false) {

    $l['logement'] = '4';

  }

  else {

    $l['logement'] = '5';

  }

}





$l['_coemprunteur'] = ($l['c_revenus'] > 100?'1':'0'); // 0 Non; 1 Oui



// champs non utilis�s

// `ident`, `age_enfants`, `conge_dates`, `nature_autres_revenus`, `hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`, `total_solde_pret_immo_non_rachete`, `total_solde_pret_conso_non_rachete`, `Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `Indivision`, `autres_biens`, `projet`, `apport`, `montant_apport`, `motif`, `reex`, `autres`, `commentaire`, `date`, `num`, `ip`





$t_fields = array();



$t_fields['reference_civility'] = '1';

$t_fields['last_name'] = $l['e_nom'];

$t_fields['first_name'] = $l['e_prenom'];

$t_fields['address'] = $l['adresse'];

$t_fields['zipcode'] = $l['cp'];

$t_fields['city'] = $l['ville'];

$t_fields['birth_date'] = $l['e_dob'];

$t_fields['reference_family_situation'] = $l['etat_civil'];

$t_fields['reference_profession'] = $l['e_profession'];

$t_fields['email'] = $l['email'];

$t_fields['phone_number_mobile'] = $l['tel_gsm'];

$t_fields['phone_number_office'] = '';

$t_fields['phone_number_home'] = $l['tel_fix'];

$t_fields['fax_number'] = '';

$t_fields['reference_zipcode_short'] = '';

$t_fields['insee_code'] = '';

$t_fields['reference_preferred_contact_time'] = 'anytime'; // morning; noon; afternoon; evening; week_end; anytime

$t_fields['misc'] = '';

$t_fields['date_create'] = $l['created_on'];

$t_fields['reference_product_refunding_credit_contract'] = $l['e_contrat'];

$t_fields['employment_date'] = (bool)$l['e_anciennete']?$l['e_anciennete']:'N/A';

$t_fields['monthly_net_income'] = $l['e_revenus'];

$t_fields['monthly_other_income'] = (int)$l['rev_caf'] + (int)$l['rev_fonciers'] + (int)$l['rev_pens_alim'] + (int)$l['rev_apl'] + (int)$l['rev_autre'];

$t_fields['monthly_loads_amount'] = $l['loyer'];

$t_fields['debt_ratio'] = ''; // taux d'endettement

$t_fields['reference_product_refunding_credit_children'] = $l['nb_enf'];
$t_fields['reference_product_refunding_credit_consumer_credit_number'] =0;
if ($l['conso_crd']>100)// on donne un nombre de credit conso si il y a un montant
$t_fields['reference_product_refunding_credit_consumer_credit_number'] = rand(3, 5); // nombre de credits conso

$t_fields['consumer_monthly_credit_amount'] = $l['conso_mens'];

$t_fields['consumer_total_outstanding_amount'] = $l['conso_crd'];

$t_fields['reference_product_refunding_credit_mortgage_credit_number'] = (int)((string )$l['immo_mens'] > '1000');

$t_fields['mortgage_monthly_credit_amount'] = $l['immo_mens'];

$t_fields['mortgage_total_outstanding_amount'] = $l['immo_crd'];

$t_fields['other_total_amount'] = $l['dettes_autres'] + $l['dettes_banque'];


if ($l['tresorerie'] < 3000 &&  $l['conso_crd']>100){
  $montant_tresorerie=rand(29,35);
  $l['tresorerie']=$montant_tresorerie*100;
}
$t_fields['extra_cash_total_amount'] = $l['tresorerie'];


$t_fields['reference_product_refunding_credit_ficp'] = $l['ficp'];

$t_fields['reference_product_refunding_credit_real_estate_situation'] = $l['logement'];

$t_fields['real_estate_value'] = $l['valeur_immo'];

$t_fields['real_estate_purchase_date'] = '';

$t_fields['reference_product_refunding_credit_coborrower'] = $l['_coemprunteur'];

$t_fields['reference_product_refunding_credit_coborrower_civility'] = '';

$t_fields['coborrower_first_name'] = $l['c_nom'];

$t_fields['coborrower_last_name'] = $l['c_prenom'];

$t_fields['coborrower_birth_date'] = $l['c_dob'];

$t_fields['reference_product_refunding_credit_coborrower_profession'] = $l['c_profession'];

$t_fields['reference_product_refunding_credit_coborrower_contract'] = $l['c_contrat'];

$t_fields['coborrower_employment_date'] = (bool)$l['c_anciennete']?$l['c_anciennete']:'N/A';

$t_fields['coborrower_monthly_net_income'] = $l['c_revenus'];

$t_fields['coborrower_monthly_loads_amount'] = ''; //



#debug($t_fields, true);



// Initialisation de la ressource curl

$curl = curl_init();

// L'url est celle de la page courante pour que le script s'appel lui m�me

curl_setopt($curl, CURLOPT_URL, 'https://www.placedesleads.com/post/import/9868/');

// On indique � curl de nous retourner le contenu de la requ�te plut�t que de l'afficher

curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

// On indique � curl de ne pas retourner les headers http de la r�ponse dans la chaine de retour

curl_setopt($curl, CURLOPT_HEADER, false);

// On indique � curl d'envoyer une requete post

curl_setopt($curl, CURLOPT_POST, true);

// On donne les param�tre de la requete post

curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($t_fields));

// On execute la requete

$curl_retour = curl_exec($curl);

$curl_error = curl_error($curl);

// On ferme la ressource

curl_close($curl);

unset($curl);



// On a une erreur alors on l'a leve

/*

- "1" : import ok

- "0" : �chec technique

- "3" : doublon ou faux num�ro, le lead n'est pas import�

- "4" : aucun partenaire n'accepte le lead, le lead n'est pas import�

*/

if ($curl_retour === false or (string )$curl_retour == '0') {

  $t_status = 'error';

  $t_info = $curl_retour;

}

// Si tout c'est bien pass� on affiche le contenu de la requ�te

elseif ((string )$curl_retour == '1') {

  $t_status = 'ok';

  $t_info = $curl_retour;

}

elseif ((string )$curl_retour == '3') {

  $t_status = 'ok';

  $t_info = $curl_retour.' doublon';

}

elseif ((string )$curl_retour == '4') {

  $t_status = 'ok';

  $t_info = 'invendu';

}

else {

  $t_status = 'error';

  $t_info = $curl_retour;

}



// debug

debug($curl_retour);

debug($curl_error);



// clean up

unset($curl_retour, $curl_error);





// link with v1

if (isset($db_sp)) {

  $t = array();

  $t['code_courtier'] = 'placedesleads_fonc';

  $t['id_devis'] = $l['ident'];

  $t['email'] = $l['email'];

  $t['transmis_le'] = 'NOW';

  $t['status'] = $t_status;

  $t['info'] = $t_info;

  $t['query'] = serialize($t_fields);

  $t = queryInsertRow('leads_courtiers', $t);

  #debug($t, true);

  $db_sp->query($t);

  unset($t);

}



// clean up

unset($t_info, $t_status);





// optimize

unset($t_fields);





// ~EOF~
