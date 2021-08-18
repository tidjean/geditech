<?php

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
# CatPro - salarie , prollib , sanspro , artisancom , autre
# TypeContrat - cdi , cdd , interim , autre

if (strpos($l['e_profession'].' '.$l['e_contrat'], 'cdi') !== false) {
    $l['e_profession'] = 'salarie';
    $l['e_contrat'] = 'cdi';
}
elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'cdd') !== false) {
    $l['e_profession'] = 'salarie';
    $l['e_contrat'] = 'cdd';
}
elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'fonctionnaire') !== false //
    or strpos($l['e_profession'].' '.$l['e_contrat'], 'public') !== false //
    ) {
    $l['e_profession'] = 'salarie';
    $l['e_contrat'] = 'cdi';
}
elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'retrait') !== false) {
    $l['e_profession'] = 'autre';
    $l['e_contrat'] = 'autre';
}
elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'rim') !== false) {
    $l['e_profession'] = 'salarie';
    $l['e_contrat'] = 'interim';
}
elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'rmi') !== false) {
    $l['e_profession'] = 'salarie';
    $l['e_contrat'] = 'cdd';
}
elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'travailleur') !== false //
    or strpos($l['e_profession'].' '.$l['e_contrat'], 'independant') !== false //
    or strpos($l['e_profession'].' '.$l['e_contrat'], 'chef') !== false //
    ) {
    $l['e_profession'] = 'prollib';
    $l['e_contrat'] = 'autre';
}
elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'autre') !== false) {
    $l['e_profession'] = 'autre';
    $l['e_contrat'] = 'autre';
}
else {
    $l['e_profession'] = 'autre';
    $l['e_contrat'] = 'autre';
}

if (strpos($l['c_profession'].' '.$l['c_contrat'], 'cdi') !== false) {
    $l['c_profession'] = 'salarie';
    $l['c_contrat'] = 'cdi';
}
elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'cdd') !== false) {
    $l['c_profession'] = 'salarie';
    $l['c_contrat'] = 'cdd';
}
elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'fonctionnaire') !== false //
    or strpos($l['c_profession'].' '.$l['c_contrat'], 'public') !== false //
    ) {
    $l['c_profession'] = 'salarie';
    $l['c_contrat'] = 'cdi';
}
elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'retrait') !== false) {
    $l['c_profession'] = 'autre';
    $l['c_contrat'] = 'autre';
}
elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'rim') !== false) {
    $l['c_profession'] = 'salarie';
    $l['c_contrat'] = 'interim';
}
elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'rmi') !== false) {
    $l['c_profession'] = 'salarie';
    $l['c_contrat'] = 'cdd';
}
elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'travailleur') !== false //
    or strpos($l['c_profession'].' '.$l['c_contrat'], 'independant') !== false //
    or strpos($l['c_profession'].' '.$l['c_contrat'], 'chef') !== false //
    ) {
    $l['c_profession'] = 'prollib';
    $l['c_contrat'] = 'autre';
}
elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'autre') !== false) {
    $l['c_profession'] = 'autre';
    $l['c_contrat'] = 'autre';
}
else {
    $l['c_profession'] = 'autre';
    $l['c_contrat'] = 'autre';
}


# ProLocHeb - pro , loc , heb
if (strpos($l['logement'], 'ocataire') !== false) {
    $l['logement'] = 'loc';
}
elseif (strpos($l['logement'], 'propri') !== false) {
    $l['logement'] = 'pro';
}
else {
    $l['logement'] = 'heb';
}


# Situation - celibataire , instancedivorce , divorce , marie , veuf , pacs , unionlibre , separe
if (strpos($l['etat_civil'], 'libataire') !== false) {
    $l['etat_civil'] = 'celibataire';
}
elseif (strpos($l['etat_civil'], 'oncubin') !== false or strpos($l['etat_civil'], 'nion') !== false) {
    $l['etat_civil'] = 'unionlibre';
}
elseif (strpos($l['etat_civil'], 'mari') !== false or strpos($l['etat_civil'], 'pacs') !== false) {
    $l['etat_civil'] = 'marie';
}
elseif (strpos($l['etat_civil'], 'separe') !== false or strpos($l['etat_civil'], 'divorc') !== false) {
    $l['etat_civil'] = 'separe';
}
elseif (strpos($l['etat_civil'], 'veu') !== false) {
    $l['etat_civil'] = 'veuf';
}
elseif ($l['etat_civil'] == '' and $l['c_dob'] != '') {
    $l['etat_civil'] = 'unionlibre';
}
else {
    $l['etat_civil'] = 'celibataire';
}

# date of birth
is_null($l['e_dob']) or $l['e_dob'] = strftime('%d/%m/%Y', strtotime($l['e_dob']));
is_null($l['c_dob']) or $l['c_dob'] = strftime('%d/%m/%Y', strtotime($l['c_dob']));

#debug($l, true);

// fields
$t_fields = array();

$t_fields['Pays'] = 'fr';
$t_fields['Intitule'] = 'm';
$t_fields['Nom'] = $l['e_nom'];$t_fields['NomJF'] = '';$t_fields['Prenom'] ='a';
if(!is_null($l['e_prenom']) && $l['e_prenom']!='') $t_fields['Prenom'] = $l['e_prenom'];
$t_fields['Naissance'] = $l['e_dob']; // JJ/MM/AAAA
$t_fields['NaissanceDep'] = '';
$t_fields['NaissanceVille'] = '';
$t_fields['NaissancePays'] = '';
$t_fields['Nationalite'] = '';
$t_fields['CatPro'] = $l['e_profession'];
$t_fields['Anciennete'] = $l['e_anciennete'];
$t_fields['TypeContrat'] = $l['e_contrat'];
$t_fields['Employeur'] = '';
$t_fields['NoSS'] = '';
$t_fields['Co_Intitule'] = '';
$t_fields['Co_Nom'] = $l['c_nom'];
$t_fields['Co_NomJF'] = '';
$t_fields['Co_Prenom'] = $l['c_prenom'];
$t_fields['Co_Naissance'] = $l['c_dob']; // JJ/MM/AAAA
$t_fields['Co_NaissanceDep'] = '';
$t_fields['Co_NaissanceVille'] = '';
$t_fields['Co_NaissancePays'] = '';
$t_fields['Co_Nationalite'] = '';
$t_fields['Co_CatPro'] = $l['c_profession'];
$t_fields['Co_Anciennete'] = $l['c_anciennete'];
$t_fields['Co_TypeContrat'] = $l['c_contrat'];
$t_fields['Co_Employeur'] = '';
$t_fields['Co_NoSS'] = '';
$t_fields['Adresse'] = $l['adresse'];
$t_fields['Adresse2'] = '';
$t_fields['Cp'] = $l['cp'];
$t_fields['Ville'] = $l['ville'];
$t_fields['TelFix'] = $l['tel_fix'];
$t_fields['TelPro'] = '';
$t_fields['TelPor'] = $l['tel_gsm'];
$t_fields['TelFax'] = '';
$t_fields['Email'] = $l['email'];
$t_fields['ProLocHeb'] = $l['logement'];
$t_fields['Situation'] = $l['etat_civil'];
$t_fields['RegimeMat'] = '';
$t_fields['NbPersonnesFoyer'] = $l['nb_enf'] + 1;
$t_fields['NbEnfantsACharge'] = $l['nb_enf'];
$t_fields['EnfantsAges'] = $l['age_enf'];
$t_fields['FichageBanqueFrance'] = $l['ficp'];
$t_fields['BienMontant1'] = $l['valeur_immo'];
$t_fields['BienDate1'] = '';
$t_fields['BienMontant2'] = '';
$t_fields['BienDate2'] = '';
$t_fields['RevenuSalaire'] = $l['e_revenus'];
$t_fields['RevenuFoncier'] = $l['rev_fonciers'];
$t_fields['RevenuBicBnc'] = '';
$t_fields['RevenuAlloc'] = $l['rev_apl'] + $l['rev_caf'] + $l['rev_pens_alim'];
$t_fields['RevenuAssedic'] = '';
$t_fields['RevenuAutre'] = $l['rev_autre'];
$t_fields['Co_RevenuSalaire'] = $l['c_revenus'];
$t_fields['Co_RevenuFoncier'] = '';
$t_fields['Co_RevenuBicBnc'] = '';
$t_fields['Co_RevenuAlloc'] = '';
$t_fields['Co_RevenuAssedic'] = '';
$t_fields['Co_RevenuAutre'] = '';
$t_fields['ChargeLoyer'] = $l['loyer'];
$t_fields['ChargeLoyerHC'] = '';
$t_fields['ChargeAutre'] = '';
$t_fields['CreditImmoRestantDu'] = $l['immo_crd'];
$t_fields['CreditImmoEcheance'] = $l['immo_mens'];
$t_fields['CreditAutreRestantDu'] = $l['conso_crd'];
$t_fields['CreditAutreEcheance'] = $l['conso_mens'];
$t_fields['CreditDetteRestantDu'] = $l['dettes_autres'];
$t_fields['Rubrique'] = 'rac';
$t_fields['ProjetNature'] = '';
$t_fields['ProjetNatureAutre'] = '';
$t_fields['ProjetMontant'] = '';
$t_fields['TresorieMontant'] = $l['tresorerie'];
$t_fields['ImmoMontant'] = '';
$t_fields['ImmoCompromis'] = '';
$t_fields['ImmoType'] = '';
$t_fields['Commentaires'] = $l['commentaires'];
$t_fields['DispoAppelJour'] = rand(1, 5);
$t_fields['DispoAppelHeur'] = rand(8, 19);
$t_fields['Provenance'] = '35440';

	if($l['logement']=='pro') { $t_fields['NbImmo'] = rand(1, 5); }

        else { //$t_fields['NbImmo'] = 0;
        $t_fields['NbImmo'] = rand(1, 5);}
             echo $t_fields['NbImmo'];

        $t_fields['NbAutre'] = rand(3, 7);
//$t_fields['NbImmo'] = rand(1, 5);
//$t_fields['NbAutre'] = rand(2, 7);
# fix
$t_fields['Co_Intitule'] = strlen($l['c_nom']) > 3?'m':'';

$t_fields['BienMontant1'] = @number_format($t_fields['BienMontant1'], 2, ',', '');
$t_fields['BienMontant2'] = @number_format($t_fields['BienMontant2'], 2, ',', '');
$t_fields['RevenuSalaire'] = @number_format($t_fields['RevenuSalaire'], 2, ',', '');
$t_fields['RevenuFoncier'] = @number_format($t_fields['RevenuFoncier'], 2, ',', '');
$t_fields['RevenuBicBnc'] = @number_format($t_fields['RevenuBicBnc'], 2, ',', '');
$t_fields['RevenuAlloc'] = @number_format($t_fields['RevenuAlloc'], 2, ',', '');
$t_fields['RevenuAssedic'] = @number_format($t_fields['RevenuAssedic'], 2, ',', '');
$t_fields['RevenuAutre'] = @number_format($t_fields['RevenuAutre'], 2, ',', '');
$t_fields['Co_RevenuSalaire'] = @number_format($t_fields['Co_RevenuSalaire'], 2, ',', '');
$t_fields['Co_RevenuFoncier'] = @number_format($t_fields['Co_RevenuFoncier'], 2, ',', '');
$t_fields['Co_RevenuBicBnc'] = @number_format($t_fields['Co_RevenuBicBnc'], 2, ',', '');
$t_fields['Co_RevenuAlloc'] = @number_format($t_fields['Co_RevenuAlloc'], 2, ',', '');
$t_fields['Co_RevenuAssedic'] = @number_format($t_fields['Co_RevenuAssedic'], 2, ',', '');
$t_fields['Co_RevenuAutre'] = @number_format($t_fields['Co_RevenuAutre'], 2, ',', '');
$t_fields['ChargeLoyer'] = @number_format($t_fields['ChargeLoyer'], 2, ',', '');
$t_fields['ChargeLoyerHC'] = @number_format($t_fields['ChargeLoyerHC'], 2, ',', '');
$t_fields['ChargeAutre'] = @number_format($t_fields['ChargeAutre'], 2, ',', '');
$t_fields['CreditImmoRestantDu'] = @number_format($t_fields['CreditImmoRestantDu'], 2, ',', '');
$t_fields['CreditImmoEcheance'] = @number_format($t_fields['CreditImmoEcheance'], 2, ',', '');
$t_fields['CreditAutreRestantDu'] = @number_format($t_fields['CreditAutreRestantDu'], 2, ',', '');
$t_fields['CreditAutreEcheance'] = @number_format($t_fields['CreditAutreEcheance'], 2, ',', '');
$t_fields['CreditDetteRestantDu'] = @number_format($t_fields['CreditDetteRestantDu'], 2, ',', '');
$t_fields['ProjetMontant'] = @number_format($t_fields['ProjetMontant'], 2, ',', '');
$t_fields['TresorieMontant'] = @number_format($t_fields['TresorieMontant'], 2, ',', '');
$t_fields['ImmoMontant'] = @number_format($t_fields['ImmoMontant'], 2, ',', '');

$t_fields['ImmoCompromis'] = (int)$t_fields['CreditImmoRestantDu'] > 0?'oui':'non';


#debug($t_fields, true);

// Initialisation de la ressource curl
$curl = curl_init();
// L'url est celle de la page courante pour que le script s'appel lui même
###___curl_setopt($curl, CURLOPT_URL, 'https://suivi.partners-finances.com/webservice/webservice_test.asp');
curl_setopt($curl, CURLOPT_URL, 'https://suivi.partners-finances.com/webservice/webservice_client.asp');
$t_fields['login'] = 'wbs2';
$t_fields['pass'] = '4wp2bv72';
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


// On a une erreur alors on l'a leve
/*
- "OK" : import ok
- "REFUSE" : échec technique ou lead refusé
*/
if ($curl_retour === false or (string )$curl_retour == '0') {
    $t_status = 'error';
    $t_info = $curl_retour;
}
// Si tout c'est bien passé on affiche le contenu de la requête
elseif ((string )$curl_retour == 'OK') {
    $t_status = 'ok';
    $t_info = $curl_retour;
}
elseif ((string )$curl_retour == 'REFUSE') {
    $t_status = 'ok';
    $t_info = 'invendu/refuse';
}
else {
    $t_status = 'ok';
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
    $t['code_courtier'] = 'platinium';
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
