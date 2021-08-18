<?php

#return; //mises en pause du service

# CMS :: security

defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

/**

* Variables utilisés
* $l - lead
* $c - courtier

**/
 
//Situation de famille 1=Célibataire 2=Union libre 3=Pacsé 4=Marié 5=Séparé 6=En instance de divorce 7=Divorcé 8=Veuf

if (strpos($l['etat_civil'], 'libataire') !== false) {

  $l['etat_civil'] = '1';

}

elseif (strpos($l['etat_civil'], 'oncubin') !== false or strpos($l['etat_civil'], 'nion') !== false) {

  $l['etat_civil'] = '2';

}

elseif (strpos($l['etat_civil'], 'mari') !== false){

  $l['etat_civil'] = '4';

}

elseif (strpos($l['etat_civil'], 'separe') !== false) {

  $l['etat_civil'] = '5';

}

elseif (strpos($l['etat_civil'], 'veu') !== false) {

  $l['etat_civil'] = '8';

}

elseif ($l['etat_civil'] == '' and $l['c_dob'] != '') {

  $l['etat_civil'] = '2';

}

elseif(strpos($l['etat_civil'], 'pacs') !== false){

  $l['etat_civil'] = '3';

}
        
elseif (strpos($l['etat_civil'], 'divorc') !== false) {

  $l['etat_civil'] = '7';

}        

else {

  $l['etat_civil'] = '1';

}

 
     
//Logement : 1=propriétaire, 2=locataire, 3=Hébergé par la famille, 4=Hébergé par un ami, 5=Logement de fonction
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

    $l['logement'] = '5';

  }

  else {

    $l['logement'] = '4';

  }

}

else {
    
    $l['logement'] = '1';
    
}

// Type de contrat de travail : 1=CDI 2=CDD 3=Intérim 4=Titulaire 5=Contractuel 6=Stagiaire

// Catégorie socioprofessionnelle :  
// 1=Agriculteur exploitant 2=Artisan 3=Commerçant 4=Chef d’entreprise 5=Profession libérale 6=Cadre d’entreprise 7=Technicien 8=Contremaître, agent de maitrise 9=Employé administratifs d’entreprise
// 10=Employé de commerce 11=Personnel des services directs aux particuliers 12=Ouvrier qualifié 13=Ouvrier non qualifié 14=Ouvrier agricole 15=Employé de la fonction publique
// 16=Cadre de la fonction publique 17=Enseignant 18=Militaire 19=Intermittent 20=Retraité 21=Etudiant 22=Chômeur 23=Inactif divers
        
## emprunteur

if (strpos($l['e_profession'].' '.$l['e_contrat'], 'cdi') !== false) {

  $l['e_profession'] = '7';

  $l['e_contrat'] = '1';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'cdd') !== false) {
    
  $l['e_profession'] = '7';

  $l['e_contrat'] = '2';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'fonctionnaire') !== false //

or strpos($l['e_profession'].' '.$l['e_contrat'], 'public') !== false //

) {

  $l['e_profession'] = '16';

  $l['e_contrat'] = '1';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'retrait') !== false) {

  $l['e_profession'] = '20';

  $l['e_contrat'] = '1';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'rim') !== false) {

  $l['e_profession'] = '13';

  $l['e_contrat'] = '3';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'rmi') !== false) {

  $l['e_profession'] = '19';

  $l['e_contrat'] = '2';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'travailleur') !== false //

or strpos($l['e_profession'].' '.$l['e_contrat'], 'independant') !== false //

or strpos($l['e_profession'].' '.$l['e_contrat'], 'chef') !== false //

) {

  $l['e_profession'] = '4';

  $l['e_contrat'] = '1';

}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'artisant') !== false) {

  $l['e_profession'] = '2';
  
  $l['e_contrat'] = '1';
}

elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'autre') !== false) {

  $l['e_profession'] = '23';

  $l['e_contrat'] = '1';
}

else{

  $l['e_profession'] = '7';
  
  $l['e_contrat'] = '1';
}
  
       
## coemprunteur
        
if (strpos($l['c_profession'].' '.$l['c_contrat'], 'cdi') !== false) {

  $l['c_profession'] = '7';

  $l['c_contrat'] = '1';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'cdd') !== false) {
    
  $l['c_profession'] = '7';

  $l['c_contrat'] = '2';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'fonctionnaire') !== false //

or strpos($l['c_profession'].' '.$l['c_contrat'], 'public') !== false //

) {

  $l['c_profession'] = '16';

  $l['c_contrat'] = '1';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'retrait') !== false) {

  $l['c_profession'] = '20';

  $l['c_contrat'] = '1';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'rim') !== false) {

  $l['c_profession'] = '13';

  $l['c_contrat'] = '3';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'rmi') !== false) {

  $l['c_profession'] = '19';

  $l['c_contrat'] = '2';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'travailleur') !== false //

or strpos($l['c_profession'].' '.$l['c_contrat'], 'independant') !== false //

or strpos($l['c_profession'].' '.$l['c_contrat'], 'chef') !== false //

) {

  $l['c_profession'] = '4';

  $l['c_contrat'] = '1';

}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'artisant') !== false) {

  $l['c_profession'] = '2';
  
  $l['c_contrat'] = '1';
}

elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'autre') !== false) {

  $l['c_profession'] = '23';

  $l['c_contrat'] = '1';
}

else{

  $l['c_profession'] = '7';
  
  $l['c_contrat'] = '1';
}



$l['_coemprunteur'] = ($l['c_revenus'] > 100?'1':'0'); // 0 Non; 1 Oui

    
        
$t_fields = array();


$t_fields['mode'] = '0';


$t_fields['emp_nom'] = $l['e_nom'];

$t_fields['emp_prenom'] = $l['e_prenom'];

$t_fields['emp_naissance'] = $l['e_dob'];

$t_fields['emp_id_civilite'] = $l['etat_civil'];

$t_fields['adresse'] = $l['adresse'];

$t_fields['ville'] = $l['ville'];

$t_fields['code_postal'] = $l['cp'];

$t_fields['tel_port'] = $l['tel_gsm'];

$t_fields['tel_pro'] = $l['tel_gsm'];

$t_fields['tel_dom'] = $l['tel_fix'];

$t_fields['email'] = $l['email'];

$t_fields['situation'] = $l['logement'];

if($l['logement']==2){
    $t_fields['loyer'] = $l['loyer'];
}

if($l['logement']==1){
    $t_fields['valeur_bien_im'] = $l['valeur_immo'];
}
        
$t_fields['emp_id_contrat_travail'] = $l['e_contrat']; 

$t_fields['emp_id_statut_pro'] = $l['e_profession']; 
        
$t_fields['emp_revenus']  = $l['e_revenus'];

if($l['rev_fonciers']>0){
    $t_fields['mnt_revfonmens_emp']  = $l['rev_fonciers'];
}

if($l['rev_pens_alim']>0){
    $t_fields['mnt_pa_percu_emp']  = $l['rev_pens_alim'];
}

if($l['rev_caf']>0){
    $t_fields['mnt_alfam_emp']  = $l['rev_caf'];
}

if($l['rev_apl']>0){
    $t_fields['mnt_allog_emp']  = $l['rev_apl']; 
}

if($l['_coemprunteur']==1){
    
    $t_fields['co_nom'] = $l['c_nom'];
    
    $t_fields['co_prenom'] = $l['c_prenom'];
    
    if (!isset($l['c_dob']) || $l['c_dob']===''){
        
        $t_fields['co_naissance'] = $l['e_dob'];
        
    }else{
        
        $t_fields['co_naissance'] = $l['c_dob'];
    }
    
    $t_fields['co_id_statut_pro'] = $l['c_profession'];

    $t_fields['co_id_contrat_travail'] = $l['c_contrat'];

    $t_fields['co_revenus'] = $l['c_revenus'];
}
else{
    $t_fields['e_revenus'] += $l['c_revenus'];
}

$t_fields['tel_prefere'] = 'M';
        
// Dettes
$count=0;

if($l['immo_crd']>0){
    $count++;
    
    $t_fields['type_credit_0'.$count]  = 'I';
    
    $t_fields['mensualite_0'.$count]  = $l['immo_mens'];
    
    $t_fields['crd_0'.$count]  = $l['immo_crd'];
    
}
        
if($l['conso_crd']>100){
    
    $nb_credits_init = $count;
    
    //calcul du nb de credits conso
    $rand=rand(2,8);
    
    for($count = $nb_credits_init+1 ; $count <  $rand + $nb_credits_init + 1; $count++){
        
        $t_fields['type_credit_0'.$count]  = 'P';

        $t_fields['mensualite_0'.$count]  = (string)round($l['conso_mens']/$rand);

        $t_fields['crd_0'.$count]  = (string)round($l['conso_crd']/$rand); 
        
    }
}
 
$t_fields['type_form']  = '1';


unset($nb_credits_init);

unset($count);

// Initialisation de la ressource curl
$curl = curl_init();

$url_envoi_data='http://www.leadivide.com/service/partenaire.php?xtor=PAR-69-10';

curl_setopt($curl, CURLOPT_URL, $url_envoi_data);

// On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);                                
                                            
// On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour
curl_setopt($curl, CURLOPT_HEADER, false);

// On indique à curl d'envoyer une requete post
curl_setopt($curl, CURLOPT_POST, true);

// On donne les paramêtre de la requete post
curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($t_fields));

echo http_build_query($t_fields);
// On execute la requete
$curl_retour = curl_exec($curl);
$curl_error = curl_error($curl);


echo "result- rouaix:".$curl_retour."  ".$curl_error;

if(!curl_errno($curl))
{
 $info = curl_getinfo($curl);
echo "<br>--".CURLOPT_HEADER."--".CURLOPT_POST."--".CURLOPT_POSTFIELDS;
 echo 'La requête a mis ' . $info['total_time'] . ' secondes à être envoyée à ' . $info['url'];
 echo "<br>--".$url_envoi_data;
}
// On ferme la ressource
curl_close($curl);

unset($curl);

        
// Parse XML de la réponse
$data = new SimpleXMLElement($curl_retour);

// succes ou echec
$resultat = $data->resultat;

// Motif de l'erreur
$raison = $data->raison;

if ($curl_retour === false) {
    $t_status = 'error';
    $t_info = $curl_retour;
}
else{
    // On teste les erreurs et on ajoute la description correspondante
    if (strpos($resultat, 'echec') !== false) {

        $t_status = 'ok';

        $t_info = $resultat.' : '.$raison;
    }
    else{

        $t_status = 'ok';

        $t_info = 'ok';
    }
} 

// clean up
unset($curl_retour, $curl_error);
unset($url_envoi_data);


// link with v1
if (isset($db_sp)) {

  $t = array();

  $t['code_courtier'] = 'Rouaix-exclusif';
    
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
