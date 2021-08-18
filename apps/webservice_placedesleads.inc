<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

include_once('../inc/db_sqlprive.inc');

/**
* send lead to placedesleads via webservice
**/
if (isset($_GET['sale']) and $_GET['sale'] == 'placedesleads' and isset($_GET['ident']) and is_numeric($_GET['ident'])) {

  #return ('Développement en cours');

  // on récupere la liste des devis (envoyés ou non) depuis moins de 90 jours
  $q = "SELECT `id_devis`, `email`
  FROM `leads_courtiers`
  WHERE `code_courtier` = 'placedesleads'
  AND DATE_FORMAT(`transmis_le`, '%Y-%m-%d') >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)
  GROUP BY `email`
  ;";
  #debug($q, true);

  $q = $db_rc->query($q);

  $already_filtered = array();

  // on récupére les mails envoyés
  if ((bool)$q->rowCount()) {
    while ($t = $q->fetch()) {
      $t['email'] = strtolower($t['email']);
      $already_filtered[$t['email']] = $t['id_devis'];
    }
    unset($t);
  }
  //is_resource($q) and mysql_free_result($q);
  unset($q);


  $q = sprintf("SELECT *
  FROM `dossier`
  WHERE `ident` = '%d'
  /*AND `date` = DATE_FORMAT(NOW(), '%%y%%m%%d')*/
  LIMIT 1
  ;", abs((int)$_GET['ident']));
  #debug($q, true);

  $q = $db_sp->query($q);

  if ($q->rowCount()) {
    while ($ligne = $q->fetch()) {

      // fix
      function_exists('_strtolower') and $ligne = array_map('_strtolower', $ligne);
      function_exists('trim') and $ligne = array_map('trim', $ligne);
      function_exists('stripslashes') and $ligne = array_map('stripslashes', $ligne);


      #debug($ligne, true);

      // si ce mail existe dans la table des leads_courtiers, on continue
      if (isset($already_filtered[$ligne['email']])) {
        // optimization
        unset($already_filtered[$ligne['email']]);
        debug('#'.__line__.' '.$ligne['email'].' - existe'.PHP_EOL);
        // continue
        continue;
      }


      // fix

      # 1 Célibataire; 2 Concubin, pacsé; 3 Marié; 4 Divorcé, séparé; 5 Veuf
      if (strpos($ligne['situation_famille'], 'libataire') !== false) {
        $ligne['situation_famille'] = '1';
      }
      elseif (strpos($ligne['situation_famille'], 'oncubin') !== false) {
        $ligne['situation_famille'] = '2';
      }
      elseif (strpos($ligne['situation_famille'], 'mari') !== false or strpos($ligne['situation_famille'], 'pacs') !== false) {
        $ligne['situation_famille'] = '3';
      }
      elseif (strpos($ligne['situation_famille'], 'separe') !== false or strpos($ligne['situation_famille'], 'divorc') !== false) {
        $ligne['situation_famille'] = '4';
      }
      elseif (strpos($ligne['situation_famille'], 'veu') !== false) {
        $ligne['situation_famille'] = '5';
      }
      elseif ($ligne['situation_famille'] == '' and $ligne['coemprunteur_date_naissance'] != '') {
        $ligne['situation_famille'] = '2';
      }


      # 1 Salarié cadre; 2 Salarié non cadre; 3 Fonctionnaire cadre; 4 Fonctionnaire non cadre; 5 Enseignant; 6 Commercant; 7 Agriculteur; 8 Artisan; 9 Chef d'entreprise; 10 Profession libérale sédentaire; 11 Profession libérale non sédentaire; 12 VRP; 13 Militaire; 14 Ouvrier; 15 Intermittant du spectable; 16 Forain; 17 Etudiant; 18 Retraité; 19 Sans activité professionelle; 20 Autre
      ## emprunteur
      if (strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'cdi') !== false) {
        $ligne['profession_emprunteur'] = '2';
        $ligne['type_contrat_emprunteur'] = '1';
      }
      elseif (strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'cdd') !== false) {
        $ligne['profession_emprunteur'] = '2';
        $ligne['type_contrat_emprunteur'] = '2';
      }
      elseif (strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'fonctionnaire') !== false //
      or strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'public') !== false //
    ) {
      $ligne['profession_emprunteur'] = '3';
      $ligne['type_contrat_emprunteur'] = '1';
    }
    elseif (strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'retrait') !== false) {
      $ligne['profession_emprunteur'] = '18';
      $ligne['type_contrat_emprunteur'] = '4';
    }
    elseif (strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'rim') !== false) {
      $ligne['profession_emprunteur'] = '14';
      $ligne['type_contrat_emprunteur'] = '3';
    }
    elseif (strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'rmi') !== false) {
      $ligne['profession_emprunteur'] = '15';
      $ligne['type_contrat_emprunteur'] = '2';
    }
    elseif (strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'travailleur') !== false //
    or strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'independant') !== false //
    or strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'chef') !== false //
  ) {
    $ligne['profession_emprunteur'] = '9';
    $ligne['type_contrat_emprunteur'] = '4';
  }
  elseif (strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'autre') !== false) {
    $ligne['profession_emprunteur'] = '20';
    $ligne['type_contrat_emprunteur'] = '4';
  }


  ## coemprunteur
  if (strpos($ligne['profession_coemprunteur'].' '.$ligne['type_contrat_coemprunteur'], 'cdi') !== false) {
    $ligne['profession_coemprunteur'] = '2';
    $ligne['type_contrat_coemprunteur'] = '1';
  }
  elseif (strpos($ligne['profession_coemprunteur'].' '.$ligne['type_contrat_coemprunteur'], 'cdd') !== false) {
    $ligne['profession_coemprunteur'] = '2';
    $ligne['type_contrat_coemprunteur'] = '2';
  }
  elseif (strpos($ligne['profession_coemprunteur'].' '.$ligne['type_contrat_coemprunteur'], 'fonctionnaire') !== false //
  or strpos($ligne['profession_coemprunteur'].' '.$ligne['type_contrat_coemprunteur'], 'public') !== false //
) {
  $ligne['profession_coemprunteur'] = '3';
  $ligne['type_contrat_coemprunteur'] = '1';
}
elseif (strpos($ligne['profession_coemprunteur'].' '.$ligne['type_contrat_coemprunteur'], 'retrait') !== false) {
  $ligne['profession_coemprunteur'] = '18';
  $ligne['type_contrat_coemprunteur'] = '4';
}
elseif (strpos($ligne['profession_coemprunteur'].' '.$ligne['type_contrat_coemprunteur'], 'rim') !== false) {
  $ligne['profession_coemprunteur'] = '14';
  $ligne['type_contrat_coemprunteur'] = '3';
}
elseif (strpos($ligne['profession_coemprunteur'].' '.$ligne['type_contrat_coemprunteur'], 'rmi') !== false) {
  $ligne['profession_coemprunteur'] = '15';
  $ligne['type_contrat_coemprunteur'] = '2';
}
elseif (strpos($ligne['profession_coemprunteur'].' '.$ligne['type_contrat_coemprunteur'], 'travailleur') !== false //
or strpos($ligne['profession_coemprunteur'].' '.$ligne['type_contrat_coemprunteur'], 'independant') !== false //
or strpos($ligne['profession_coemprunteur'].' '.$ligne['type_contrat_coemprunteur'], 'chef') !== false //
) {
  $ligne['profession_coemprunteur'] = '9';
  $ligne['type_contrat_coemprunteur'] = '4';
}
elseif (strpos($ligne['profession_coemprunteur'].' '.$ligne['type_contrat_coemprunteur'], 'autre') !== false) {
  $ligne['profession_coemprunteur'] = '20';
  $ligne['type_contrat_coemprunteur'] = '4';
}


$ligne['moyen_connu'] = ($ligne['moyen_connu'] == 'oui'?'1':'0'); // 0 Non; 1 Oui

// 1 Propriétaire; 2 Locataire; 3 Hébergé à titre gratuit; 4 Logement de fonction; 5 Autres
if (strpos($ligne['Logement'], 'locataire') !== false) {
  $ligne['Logement'] = '2';
}
elseif (strpos($ligne['Logement'], 'propri') !== false) {
  $ligne['Logement'] = '1';
}
elseif (strpos($ligne['Logement'], 'heberg') !== false or strpos($ligne['Logement'], 'loge') !== false) {
  if (strpos($ligne['Logement'], 'fam') !== false) {
    $ligne['Logement'] = '3';
  }
  elseif (strpos($ligne['Logement'], 'employeur') !== false or strpos($ligne['Logement'], 'fonction') !== false) {
    $ligne['Logement'] = '4';
  }
  else {
    $ligne['Logement'] = '5';
  }
}


$ligne['_coemprunteur'] = ($ligne['Revenus_nets_imposables2'] > 100?'1':'0'); // 0 Non; 1 Oui

// champs non utilisés
// `ident`, `age_enfants`, `conge_dates`, `nature_autres_revenus`, `hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`, `total_solde_pret_immo_non_rachete`, `total_solde_pret_conso_non_rachete`, `Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `Indivision`, `autres_biens`, `projet`, `apport`, `montant_apport`, `motif`, `reex`, `autres`, `commentaire`, `date`, `num`, `ip`


$d = array();

$d['reference_civility'] = '1';
$d['last_name'] = $ligne['nom_emprunteur'];
$d['first_name'] = $ligne['prenom_emprunteur'];
$d['address'] = $ligne['adresse'];
$d['zipcode'] = $ligne['code_postal'];
$d['city'] = $ligne['ville'];
$d['birth_date'] = $ligne['date_naissance_emprunteur'];
$d['reference_family_situation'] = $ligne['situation_famille'];
$d['reference_profession'] = $ligne['profession_emprunteur'];
$d['email'] = $ligne['email'];
$d['phone_number_mobile'] = $ligne['portable'];
#$d['phone_number_office'] = '';
$d['phone_number_home'] = $ligne['telephone'];
#$d['fax_number'] = '';
#$d['reference_zipcode_short'] = '';
#$d['insee_code'] = '';
$d['reference_preferred_contact_time'] = 'anytime'; // morning; noon; afternoon; evening; week_end; anytime
#$d['misc'] = '';
$d['date_create'] = date('Y-m-d H:i:s');
$d['reference_product_refunding_credit_contract'] = $ligne['type_contrat_emprunteur'];
$d['employment_date'] = ''; #$ligne['anciennete_emprunteur'];
$d['monthly_net_income'] = $ligne['Revenus_nets_imposables'];
$d['monthly_other_income'] = (int)$ligne['caf_parent'] + (int)$ligne['revenus_fonciers'] + (int)$ligne['pension_alimentaire_percue'] + (int)$ligne['APL'] + (int)$ligne['autres_revenus'];
$d['monthly_loads_amount'] = $ligne['loyer'];
$d['debt_ratio'] = ''; // taux d'endettement
$d['reference_product_refunding_credit_children'] = $ligne['nombre_enfants'];
$d['reference_product_refunding_credit_consumer_credit_number'] = rand(3, 4, 5); // nombre de credits conso
$d['consumer_monthly_credit_amount'] = $ligne['total_mensuel_pret'];
$d['consumer_total_outstanding_amount'] = $ligne['total_solde_pret_conso_racheter'];
$d['reference_product_refunding_credit_mortgage_credit_number'] = (int)((string )$ligne['total_solde_pret_immo_rachete'] > '1000');
$d['mortgage_monthly_credit_amount'] = $ligne['montant_mensualite_pret_immo'];
$d['mortgage_total_outstanding_amount'] = $ligne['total_solde_pret_immo_rachete'];
$d['other_total_amount'] = $ligne['montant_autres_dettes'] + $ligne['montant_decouvert'];
$d['extra_cash_total_amount'] = $ligne['montant_investissement'];
$d['reference_product_refunding_credit_ficp'] = $ligne['moyen_connu'];
$d['reference_product_refunding_credit_real_estate_situation'] = $ligne['Logement'];
$d['real_estate_value'] = $ligne['bien_immo'];
#$d['real_estate_purchase_date'] = '';
$d['reference_product_refunding_credit_coborrower'] = $ligne['_coemprunteur'];
$d['reference_product_refunding_credit_coborrower_civility'] = '';
$d['coborrower_first_name'] = $ligne['nom_coemprunteur'];
$d['coborrower_last_name'] = $ligne['prenom_coemprunteur'];
$d['coborrower_birth_date'] = $ligne['date_naissance_coemprunteur'];
$d['reference_product_refunding_credit_coborrower_profession'] = $ligne['profession_coemprunteur'];
$d['reference_product_refunding_credit_coborrower_contract'] = $ligne['type_contrat_coemprunteur'];
$d['coborrower_employment_date'] = ''; #$ligne['anciennete_coemprunteur'];
$d['coborrower_monthly_net_income'] = $ligne['Revenus_nets_imposables2'];
$d['coborrower_monthly_loads_amount'] = ''; //


// Initialisation de la ressource curl
$c = curl_init();
// L'url est celle de la page courante pour que le script s'appel lui même
curl_setopt($c, CURLOPT_URL, 'https://www.placedesleads.com/post/import/584/');
// On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
// On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour
curl_setopt($c, CURLOPT_HEADER, false);
// On indique à curl d'envoyer une requete post
curl_setopt($c, CURLOPT_POST, true);
// On donne les paramêtre de la requete post
curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query($d));
// On execute la requete
$retour = curl_exec($c);
// On a une erreur alors on l'a leve
if ($retour === false or $retour == 'failed') {
  $t_status = 'ko';
  $t_info = curl_error($c).' '.$retour;
  debug(curl_error($c), true);
}
// Si tout c'est bien passé on affiche le contenu de la requête
else {
  $t_status = 'ok';
  $t_info = $retour;
}
unset($retour);

// On ferme la ressource
curl_close($c);
unset($c);
unset($d);
debug($t_info);


// insert new row into leads_courtiers
$sql_query = "INSERT HIGH_PRIORITY INTO `leads_courtiers` (`id`, `code_courtier`, `id_devis`, `email`, `transmis_le`, `status`, `info`, `query`)
VALUES (NULL, 'placedesleads', '".$ligne['ident']."', '".$ligne['email']."', NOW(), '".$t_status."', '".$t_info."', '".$db_rc->query($t_query)."');
";
$db_sp->query($sql_query);

unset($sql_query);
unset($t_status, $t_info);
}
unset($ligne);
}
//is_resource($q) and mysql_free_result($q);
unset($q);
}
