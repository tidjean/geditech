<?php

#return; //mises en pause du service

# CMS :: security

defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

/**

* Variables utilisés
* $l - lead
* $c - courtier

**/

//Situation de famille : 1=Marie, 2=célibataire, 3=Divorcé, 4=séparé, 5=veuf, 6=vie maritale, 7=Pacsé 
if (strpos($l['etat_civil'], 'libataire') !== false) {

  $l['etat_civil'] = '2';

}

elseif (strpos($l['etat_civil'], 'oncubin') !== false or strpos($l['etat_civil'], 'nion') !== false) {

  $l['etat_civil'] = '6';

}

elseif (strpos($l['etat_civil'], 'mari') !== false){

  $l['etat_civil'] = '1';

}

elseif (strpos($l['etat_civil'], 'separe') !== false) {

  $l['etat_civil'] = '4';

}

elseif (strpos($l['etat_civil'], 'veu') !== false) {

  $l['etat_civil'] = '5';

}

elseif ($l['etat_civil'] == '' and $l['c_dob'] != '') {

  $l['etat_civil'] = '6';

}

elseif(strpos($l['etat_civil'], 'pacs') !== false){

  $l['etat_civil'] = '7';

}
        
elseif (strpos($l['etat_civil'], 'divorc') !== false) {

  $l['etat_civil'] = '3';

}        

else {

  $l['etat_civil'] = '2';

}

        
//Logement : 1=propriétaire, 2=locataire, 3=logé à titre gratuit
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

    $l['logement'] = '2';

  }

  else {

    $l['logement'] = '3';

  }

}

else {
    
    $l['logement'] = '1';
    
}

//Type de contrat de travail 1=CDI; 2=CDD; 3=interim; 4=qualification; 5=non salarié; 6=CNE; 7=Vacataire; 8=CDI (période d’essai), 9=chômage; 10=inactif; 11=retraite 
//Catégorie socioprofessionnelle :1=Salarié du privé 2=Salarié du public 3=Artisan commerçant 4=Profession libérale 6=Dirigeant de société 7=Travailleur indépendant 8=Intermittent du spectacle 20=Chômeur 21=Retraité 22=Sans activité 30=Autre
        
## emprunteur

if (strpos($l['e_profession'].' '.$l['e_contrat'], 'cdi') !== false) {

  $l['e_profession'] = '1';

  $l['e_contrat'] = '1'; 

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'cdd') !== false) {
    
  $l['e_profession'] = '1';

  $l['e_contrat'] = '2';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'fonctionnaire') !== false //

or strpos($l['e_profession'].' '.$l['e_contrat'], 'public') !== false //

) {

  $l['e_profession'] = '2';

  $l['e_contrat'] = '1';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'retrait') !== false) {

  $l['e_profession'] = '21';

  $l['e_contrat'] = '11';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'rim') !== false) {

  $l['e_profession'] = '1';

  $l['e_contrat'] = '3'; 

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'rmi') !== false) {

  $l['e_profession'] = '8';

  $l['e_contrat'] = '2';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'travailleur') !== false //

or strpos($l['e_profession'].' '.$l['e_contrat'], 'independant') !== false //

or strpos($l['e_profession'].' '.$l['e_contrat'], 'chef') !== false //

) {

  $l['e_profession'] = '6';

  $l['e_contrat'] = '5';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'autre') !== false) {

  $l['e_profession'] = '30';

  $l['e_contrat'] = '1';
}

else{
    
  $l['e_profession'] = '1';

  $l['e_contrat'] = '1'; 

}
     
        
       
## coemprunteur
        
if (strpos($l['c_profession'].' '.$l['c_contrat'], 'cdi') !== false) {

  $l['c_profession'] = '1';

  $l['c_contrat'] = '1'; 

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'cdd') !== false) {
    
  $l['c_profession'] = '1';

  $l['c_contrat'] = '2';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'fonctionnaire') !== false //

or strpos($l['c_profession'].' '.$l['c_contrat'], 'public') !== false //

) {

  $l['c_profession'] = '2';

  $l['c_contrat'] = '1';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'retrait') !== false) {

  $l['c_profession'] = '21';

  $l['c_contrat'] = '11';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'rim') !== false) {

  $l['c_profession'] = '1';

  $l['c_contrat'] = '3'; 

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'rmi') !== false) {

  $l['c_profession'] = '8';

  $l['c_contrat'] = '2';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'travailleur') !== false //

or strpos($l['c_profession'].' '.$l['c_contrat'], 'independant') !== false //

or strpos($l['c_profession'].' '.$l['c_contrat'], 'chef') !== false //

) {

  $l['c_profession'] = '6';

  $l['c_contrat'] = '5';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'autre') !== false) {

  $l['c_profession'] = '30';
    
  $l['c_contrat'] = '1';
}

else{
    
  $l['c_profession'] = '1';
  
  $l['c_contrat'] = '1';
}

       
// Transforme la date du format AAAA-MM-JJ hh:mm:ss -> JJ/MM/AAAA hh:mm:ss
$l['created_on'] = date_format(date_create($l['created_on']), 'd/m/Y H:i:s');

$l['e_dob'] = date_format(date_create($l['e_dob']), 'd/m/Y');

$l['_coemprunteur'] = ($l['c_revenus'] > 100?'1':'0'); // 0 Non; 1 Oui

if($l['_coemprunteur']==1){
    $l['c_dob'] = date_format(date_create($l['c_dob']), 'd/m/Y');
}
    
        
$t_fields = array();


$t_fields['WebDateCreation'] = $l['created_on'];

//1=immo, 2=rachat prêt immo, 3=consolidation de crédits, [4=prêt conso affecté,5=prêt personnel, 8=financement professionnel] 
$t_fields['BaseTypeDDP'] = 3; 


$t_fields['Client1Nom'] = $l['e_nom'];

$t_fields['Client1Prenom'] = $l['e_prenom'];

$t_fields['Client1DateNaiss'] = $l['e_dob'];

$t_fields['Client1SFamille'] = $l['etat_civil'];

$t_fields['Client1Adresse1'] = $l['adresse'];

$t_fields['Client1Ville'] = $l['ville'];

$t_fields['Client1CPostal'] = $l['cp'];

$t_fields['Client1TelMobile'] = $l['tel_gsm'];

$t_fields['Client1TelDomicile'] = $l['tel_fix'];

$t_fields['Client1Email'] = $l['email'];

$t_fields['Client1TypeOccup'] = $l['logement'];

if($l['logement']==2){
    $t_fields['Client1OccupLoyer'] = $l['loyer'];
}
        
$t_fields['Client1TypeCT'] = $l['e_contrat']; 

$t_fields['Client1TypeCsp'] = $l['e_profession']; 
        
$t_fields['Client1RevSalaire']  = $l['e_revenus'];

if($l['rev_fonciers']>0){
    $t_fields['Client1RevFoncier']  = $l['rev_fonciers'];
}

if($l['rev_pens_alim']>0){
    $t_fields['Client1RevPaRecu']  = $l['rev_pens_alim'];
}

if($l['rev_caf']>0){
    $t_fields['Client1MnRevAllocFam']  = $l['rev_caf'];
}

if($l['rev_apl']>0){
    $t_fields['Client1MnRevAplAl']  = $l['rev_apl']; 
}

if($l['_coemprunteur']==0){
    $t_fields['ClientNbClient'] = '1';
}
else{
    $t_fields['ClientNbClient'] = '2';
    
    $t_fields['Client2Nom'] = $l['c_nom'];
    
    $t_fields['Client2Prenom'] = $l['c_prenom']; 

    $t_fields['Client2DateNaiss'] = $l['c_dob'];
    
    $t_fields['Client2TypeCsp'] = $l['c_profession'];

    $t_fields['Client2TypeCT'] = $l['c_contrat'];

    $t_fields['Client2RevSalaire'] = $l['c_revenus'];
}

$t_fields['MenageNbCharge']  = $l['nb_enf'];
        
$t_fields['MenageEnfantAges']  = $l['age_enf'];
        
        
// Dettes
$count=0;

if($l['immo_crd']>0){
    $count++;
    
    $t_fields['Dette'.$count.'TypeDette']  = '1';

    $t_fields['Dette'.$count.'TypeDevenir']  = '2';
    
    $t_fields['Dette'.$count.'DateTerme1']  = '14/10/2030'; //Date de fin du crédit (re-calculable si 1 durée résiduelle est saisie) 
    
    $t_fields['Dette'.$count.'Mensual1']  = $l['immo_mens'];
    
    $t_fields['Dette'.$count.'Crd']  = $l['immo_crd'];
    
}
        
if($l['conso_crd']>100){
    
    $nb_credits_init = $count;
    
    //calcul du nb de credits conso
    $rand=rand(2,8);
    
    for($count = $nb_credits_init+1 ; $count <  $rand + $nb_credits_init + 1; $count++){
        
        $t_fields['Dette'.$count.'TypeDette']  = '3';

        $t_fields['Dette'.$count.'TypeDevenir']  = '2';
        
        $t_fields['Dette'.$count.'DateTerme1']  = '14/10/2030'; //Date de fin du crédit (re-calculable si 1 durée résiduelle est saisie) 

        $t_fields['Dette'.$count.'Mensual1']  = (string)round($l['conso_mens']/$rand);

        $t_fields['Dette'.$count.'Crd']  = (string)round($l['conso_crd']/$rand); 
        
    }
    
    $count--;
}
 
$t_fields['PrjType']  = '18';
        
$t_fields['PrjDestine']  = '1';

$t_fields['PrjIs1erAchat']  = '0';
       
$t_fields['DetteNbPret'] = $count;  

$t_fields['PrjRcPret']  = $l['immo_crd'] + $l['conso_crd'];

unset($nb_credits_init);

unset($count);

// Initialisation de la ressource curl
$curl = curl_init();

$url_envoi_data='http://5.39.85.6/cifaimport_gedi17/CifacilImport_PutData.asp?CodeVerifId=b1vau4ks';

curl_setopt($curl, CURLOPT_URL, $url_envoi_data);

// On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

// Le courtier demande l'entête suivant 'Content-Type: application/x-www-form-urlencoded'
curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded'));                                     
                                            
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

        
        
// On teste les erreurs et on ajoute la description correspondante
if (strpos($curl_retour, '=0') !== false) {

    $t_status = 'ok';

    $t_info = $curl_retour.' : ok';

} 
elseif (strpos($curl_retour, '1001') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : POST vide ou quasi-vide';

}
elseif (strpos($curl_retour, '1004') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : autres erreurs';

}
elseif (strpos($curl_retour, '1010') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : Impossible de se connecter a la base';

}
elseif (strpos($curl_retour, '1011') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : Erreur lors de lenregistrement';

}
elseif (strpos($curl_retour, '3001') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : nom client1 obligatoire';

}
elseif (strpos($curl_retour, '3002') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : ClientNbClient incorrect';

}
elseif (strpos($curl_retour, '3003') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : PrjType incorrect';

}
elseif (strpos($curl_retour, '3004') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : BaseTypeDDP incorrect';

}
elseif (strpos($curl_retour, '3005') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : PrjDestine obligatoire sauf si rachat de crédit';

}
elseif (strpos($curl_retour, '3011') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : ClientNbClient incorrect';

}
elseif (strpos($curl_retour, '3012') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : DetteNbPret incorrect';

}
elseif (strpos($curl_retour, '3013') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : Eléments manquants sur les dettes';

}
elseif (strpos($curl_retour, '3014') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : PatrimNbBien incorrect';

}        
elseif (strpos($curl_retour, '3015') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : Eléments manquants sur le patrimoine';

}
elseif (strpos($curl_retour, '3051') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : Nombre trop grand pour un champ de type SHORT';

}
elseif (strpos($curl_retour, '3052') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : Valeur incorrect pour un champ booleen (0/1)';

}
elseif (strpos($curl_retour, '3053') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : Valeur non numérique transmise pour un champ numérique';

}
elseif (strpos($curl_retour, '3054') !== false) {

  $t_status = 'error';

  $t_info = $curl_retour.' : Type de valeur non géré';

}
else {

  $t_status = 'error';

  $t_info = $curl_retour;

}

       

// clean up
unset($curl_retour, $curl_error);
unset($url_envoi_data);

// link with v1
if (isset($db_sp)) {

  $t = array();

  $t['code_courtier'] = 'rescuefinance';
    
  $t['id_devis'] = $l['ident'];

  $t['email'] = $l['email'];

  $t['transmis_le'] = 'NOW';

  $t['status'] = $t_status;

  $t['info'] = $t_info;

  $t['query'] = serialize($t_fields);
    
  $t = queryInsertRow('leads_courtiers', $t);
      
  $db_sp->query($t);

  unset($t);
    
}

// clean up
unset($t_info, $t_status);

// optimize
unset($t_fields);

// ~EOF~
