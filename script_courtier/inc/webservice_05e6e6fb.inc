<?php

#return; //mises en pause du service

# CMS :: security

defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


/**

* Variables utilisés

* $l - lead

* $c - courtier

*

**/


#debug($l, true);


// fix


# 1 Célibataire; 2 Concubin, pacsé; 3 Marié; 4 Divorcé, séparé; 5 Veuf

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


# 1 Salarié cadre; 2 Salarié non cadre; 3 Fonctionnaire cadre; 4 Fonctionnaire non cadre; 5 Enseignant; 6 Commercant; 7 Agriculteur; 8 Artisan; 9 Chef d'entreprise; 10 Profession libérale sédentaire; 11 Profession libérale non sédentaire; 12 VRP; 13 Militaire; 14 Ouvrier; 15 Intermittant du spectable; 16 Forain; 17 Etudiant; 18 Retraité; 19 Sans activité professionelle; 20 Autre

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



// 1 Propriétaire; 2 Locataire; 3 Hébergé à titre gratuit; 4 Logement de fonction; 5 Autres

if (strpos($l['logement'], 'ocataire') !== false) {

  $l['logement'] = '2';

}

elseif (strpos($l['logement'], 'propri') !== false) {

  $l['logement'] = '1';

}

elseif (strpos($l['logement'], 'heberg') !== false or strpos($l['logement'], 'loge') !== false) {

  if (strpos($l['logement'], 'fam') !== false) {

    $l['logement'] = '2';

  }

  elseif (strpos($l['logement'], 'employeur') !== false or strpos($l['logement'], 'fonction') !== false) {

    $l['logement'] = '4';

  }

  else {

    $l['logement'] = '5';

  }

}


if ($l['conso_crd'] <= 15000) {
    
    $l['conso_crd'] = '15000';
}

$l['_coemprunteur'] = ($l['c_revenus'] > 100?'1':'0'); // 0 Non; 1 Oui


// champs non utilisés

// `ident`, `age_enfants`, `conge_dates`, `nature_autres_revenus`, `hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`, `total_solde_pret_immo_non_rachete`, `total_solde_pret_conso_non_rachete`, `Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `Indivision`, `autres_biens`, `projet`, `apport`, `montant_apport`, `motif`, `reex`, `autres`, `commentaire`, `date`, `num`, `ip`



$t_fields = array();

$t_fields['webservice_key']='2ba1bb232e7907ba5a263ee056c4e71b';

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


if ($l['tresorerie'] < 3500 && $l['conso_crd']>100){
  $montant_tresorerie=rand(40,50);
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
// L'url est celle de la page courante pour que le script s'appel lui même
$url_envoi_data='https://lmt.timeonegroup.com/post/import/584/';
$t_fonc=false;
//-----------------------------------modification 2015-06-30-------------------------------------------------------
//mise en place d'une url d'envoi différente de celle déja présente pour les leads :
//·         Fonctionnaires
//·         Propriétaires
//·         Minimum 45K€ à racheter
//·         Non fichés
//·         Salaire minimum 1600€
//et notification dans le champ query de leads_courtiers rdc) des envois realisés vers la nouvelle url par la concatenation de la variable $complement_string_query

//-----------------------------------modification 2015-08-10-------------------------------------------------------
//mise en pause envoi fonctionnaire
//if (($t_fields['reference_profession'] == '3' || $t_fields['reference_product_refunding_credit_coborrower_profession'] == '3')//fonctionnaire
//	&& ($t_fields['reference_product_refunding_credit_real_estate_situation']  == '1')//proprietaire
//	&& ($t_fields['consumer_total_outstanding_amount']+$t_fields['mortgage_total_outstanding_amount']+$t_fields['other_total_amount']>=45000)
//	&& ($t_fields['reference_product_refunding_credit_ficp']=='0')//non fiché
//	&& ($t_fields['monthly_net_income']+$t_fields['monthly_other_income']+$t_fields['coborrower_monthly_net_income']>=1600)//total revenu > 1600
//	){
//	$url_envoi_data='https://www.placedesleads.com/post/import/9868/';
//	$t_fonc=true;
//}

//-----------------------------------fin modification 2015-08-10-------------------------------------------------------

//-----------------------------------fin modification 2015-06-30-------------------------------------------------------
curl_setopt($curl, CURLOPT_URL, $url_envoi_data);


// On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher

curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

// On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour

curl_setopt($curl, CURLOPT_HEADER, false);

// On indique à curl d'envoyer une requete post

curl_setopt($curl, CURLOPT_POST, true);

// On donne les paramêtre de la requete post

curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($t_fields));

// On execute la requete

$curl_retour = curl_exec($curl);

$curl_error = curl_error($curl);

// On ferme la ressource

curl_close($curl);

unset($curl);

$retour = json_decode($curl_retour);
$statut_code = $retour->status_code;
$statut_label = $retour->status_label;
//var_dump($retour);
//$try_to_sell_status = $retour->try_to_sell_status;

//{"id_lead":"12345","status_code":"1","status_label":"Success"}
//Les valeurs possibles de "status_code" sont :
//Status code
// On a une erreur alors on l'a leve

/*

- "1" : import ok

- "0" : échec technique

- "3" : Lead invalide (faux email, faux nom, faux téléphone, doublon, ...) : le lead n'est pas importé.

- "4" : aucun partenaire n'accepte le lead, le lead n'est pas importé Non revente du lead

*/

if ($curl_retour === false or (string )$statut_code == '0') {

    $t_status = 'error';

    $t_info = 'Invendu/refuse';
    //$t_info = $retour->try_to_sell_status;
    

}

// Si tout c'est bien passé on affiche le contenu de la requête

elseif ((string )$statut_code == '1') {

    $t_status = 'ok';

    $t_info = '1';
    //$t_info = $retour->resales_number.' | '.$retour->revenue;
    
   // {"id_lead":"123456","resales_number":2,"revenue":"11","status_code":"1","status_label":"Success"}

}
elseif ((string )$statut_code == '2') {

    $t_status = 'ok';

    $t_info = $curl_retour;
    
}

elseif ((string )$statut_code == '3') {

    $t_status = 'ok';

    //$t_info = $curl_retour.' doublon';
    $t_info = $retour->status_code_2.' | '.$retour->status_label_2;
    //$retour['status_code_2'].' | '.$retour['status_label_2'];
    
//{"id_lead":"","status_code":"3","status_label":"Lead not valid","status_code_2":"invalid_double","status_label_2":"Invalide - Doublon"}
}

elseif ((string )$statut_code == '4') {

    $t_status = 'ok';

    $t_info = 'invendu '.$retour->status_label;
    //{"id_lead":"","try_to_sell_status":["Invalid from order profile"],"status_code":"4","status_label":"Lead not sellable"}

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
//-----------------------------------modification 2015-06-30-------------------------------------------------------
unset($url_envoi_data);
//-----------------------------------fin modification-------------------------------------------------------


// link with v1

if (isset($db_sp)) {

  $t = array();

  $t['code_courtier'] = 'placedesleads_scv2';
  //-----------------------------------modification 2015-06-30-------------------------------------------------------
  if($t_fonc==true) $t['code_courtier'] = 'placedesleads_fonc';
  //-----------------------------------fin modification-------------------------------------------------------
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
