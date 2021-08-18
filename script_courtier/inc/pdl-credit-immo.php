<?php
/**
* fichier CRON qui envoi des leads immo �� placedesleads
**/
// active ou desactive le fonctionnnement du fichier return (desactive)
return;

// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));

// includes
include_once ('../inc/initializing.inc');
include_once ('../inc/functions.inc');

// db connection
include_once ('../inc/db_sqlprive.inc');

// query
$q = "SELECT * FROM `ci_leads4sale` WHERE DATE(`created_on`) >= DATE(DATE_SUB(NOW(), INTERVAL 1 DAY)) AND `sale_pdl` IS NULL ORDER BY `id`;";

// run query
$q = $db_sp->query($q,$db_sp->query);
// if results
if ((bool)$q->rowCount()) {

  // dropdown
  $_dropdown = get_dropdowns(! $db, 'value_pdl');
  #debug($_dropdown, true);

  while ($l = $q->fetch()) {

    #debug($l);

    // lead processed
    $db_sp->query(sprintf("UPDATE `ci_leads4sale` SET `sale_pdl` = 'processed' WHERE `id` ='%d' LIMIT 1;", $l['id']));


    // appy filters
    if ( // OR
      !(bool)preg_match('~^(13|14|30|31|33|38|59|60|62|69|75|76|77|78|83|91|92|93|94|95|99)~', $l['cp']) //
    ) {

      // lead blocked by filters
      $db_sp->query(sprintf("UPDATE `ci_leads4sale` SET `sale_pdl` = 'blocked' WHERE `id` ='%d' LIMIT 1;", $l['id']));

      continue;
    }
    if ( // 2013-07-07
      !(bool)preg_match('~^(06|13|21|26|34|35|40|44|51|69|71|75|77|78|84|91|92|93|94|95|99)~', $l['cp']) //
    ) {

      // lead blocked by filters
      $db_sp->query(sprintf("UPDATE `ci_leads4sale` SET `sale_pdl` = 'blocked' WHERE `id` ='%d' LIMIT 1;", $l['id']));
       continue;
    }


    // lead filtered
    $db_sp->query(sprintf("UPDATE `ci_leads4sale` SET `sale_pdl` = 'filtered' WHERE `id` ='%d' LIMIT 1;", $l['id']));

    // translate values
    foreach ($l as $a => $b) {
      if (isset($_dropdown[$a][$b])) {
        $l[$a] = substr($_dropdown[$a][$b], 1 + strpos($_dropdown[$a][$b], ';'));
      }
      elseif (isset($_dropdown[substr($a, 1)][$b])) {
                     $l[$a] = substr($_dropdown[substr($a, 1)][$b], 1 + strpos($_dropdown[substr($a, 1)][$b], ';'));
      }
    }
    unset($a, $b);
    #debug($l, true);


    // fix - set default
    in_array($l['projet_type'], array('1', '2')) or $l['projet_type'] = '2';

    // set fields
    $t = array();
    #$t['reference_preferred_contact_time'] = $l[''];
    #$t['url'] = $l[''];
    #$t['reference_email_bounce_status'] = $l[''];
    
    $t['reference_civility'] = $l['e_civility'];
    $t['last_name'] = $l['e_nom'];
    $t['first_name'] = $l['e_prenom'];
    $t['address'] = $l['adresse'];
    $t['zipcode'] = $l['cp'];
    $t['city'] = $l['ville'];
    $t['birth_date'] = $l['e_dob'];
    $t['reference_family_situation'] = $l['etat_civil'];
    $t['reference_profession'] = $l['e_profession'];
    $t['email'] = $l['email'];
    $t['phone_number_mobile'] = $l['tel_gsm'];
    #$t['phone_number_office'] = $l[''];         $t['phone_number_home'] = $l['tel_fix'];
    #$t['company_name'] = $l[''];
    #$t['company_naf_code'] = $l[''];
    #$t['company_siret'] = $l[''];
    #$t['company_zipcode'] = $l[''];
    $t['anciennete_emploi_coemp'] = $l['c_anciennete'];
    $t['anciennete_emploi_emp'] = $l['e_anciennete'];
    #$t['autre_charge'] = $l['']; // pens_alim
    #$t['autre_loyer'] = $l['']; //
    #$t['autre_revenu'] = $l[''];
    #$t['banque_coemp'] = $l[''];
    #--$t['banque_emp'] = $l[''];
    
    $t['cp_logement'] = $l['projet_cp'];
    $t['crd_credit_conso_1'] = $l['credits_crd'];
    #$t['crd_credit_conso_2'] = $l[''];
    #$t['crd_credit_conso_3'] = $l[''];
    #$t['crd_credit_conso_4'] = $l[''];
    #$t['crd_credit_immo_1'] = $l[''];
    #$t['crd_credit_immo_2'] = $l[''];
    #$t['date_acquisition_bien_1'] = $l[''];
    #$t['date_acquisition_bien_2'] = $l[''];
    $t['date_naissance_coemp'] = $l['c_dob'];
    $t['duree_emprunt'] = $l['projet_duree_emprunt'];
    $t['loyer_re! sidence_principale'] = $l['loyer'];
    $t['mensualite_credit_conso_1'] = $l['credits_mens'];
    #$t['mensualite_credit_conso_2'] = $l[''];
    #$t['mensualite_credit_conso_3'] = $l[''];
    #$t['mensualite_credit_conso_4'] = $l[''];
    #$t['mensualite_credit_immo_1'] = $l[''];
    #$t['mensualite_credit_immo_2'] = $l[''];
    $t['montant_allocation_fam'] = $l['rev_autre'];
    #$t['montant_apport'] = $l[''];
    $t['montant_emprunt'] = $l['projet_montant']; // (sans frais notaire)
    #$t['montant_loyer_percu'] = $l[''];
    $t['montant_pension_versee'] = $l['de! p_pens_alim'];
    $t['montant_revenu_locatif'] = $l['rev_fonciers']; // rev_fonc
    #$t['montant_travaux'] = $l[''];
    #$t['nationalite_coemp'] = $l[''];
    #$t['nationalite_emp'] = $l[''];
    $t['nom_coemp'] = $l['c_nom'];
    $t['nombre_enfant'] = $l['nb_enf'];
    $t['prenom_coemp'] = $l['c_prenom'];
    $t['prix_achat_bien'] = $l['projet_montant'];
    $t['project_description'] = $l['commentaires'];
    $t['reference_produit_credit_immo_civilite_coemp'] = $l['c_civility'];
    $t['refer! ence_produit_credit_immo_destination_bien'] = $l['projet_usage_bien'];
    #$t['reference_produit_credit_immo_horizon_projet'] = '';
    $t['reference_produit_credit_immo_nature_projet'] = $l['projet_nature_bien'];
    #$t['reference_produit_credit_immo_operation_seul'] = $l[''];
    $t['reference_produit_credit_immo_profession_coemp'] = $l['c_profession'];
    $t['reference_produit_credit_immo_situation_logement'] = $l['logement'];
    $t['reference_produit_credit_immo_stade_projet'] = $l['projet_etat_avancement'];
    $t['reference_produit_credit_immo_type_contrat_coemp'] = $l['c_contrat'];
    $t['reference_produit_credit_immo_type_contrat_emp'] = $l['e_contrat'];
    
    $t['reference_produit_credit_immo_type_projet'] = $l['projet_type'];
    $t['salaire_mensuel_coemp'] = $l['c_revenus'];
    $t['salaire_mensuel_emp'] = $l['e_revenus'];
    $t['valeur_estimee_bien'] = $l['valeur_immo'];
    $t['ville_logement'] = $l['ville'];
    #$t[''] = $l[''];
    #debug($t, true);

    // Initialisation de la ressource curl
    $c = curl_init();
    // L'url est celle de la page courante pour que le script s'appel lui m��me
    curl_setopt($c, CURLOPT_URL, 'https://www.placedesleads.com/post/import/888/');
    // On indique �� curl de nous retourner le contenu de la requ��te plut?t que de l'afficher
    curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
    // On indique �� curl de ne pas retourner les headers http de la r��ponse dans la chaine de retour
    curl_setopt($c, CURLOPT_HEADER, false);
    // On indique �� curl d'envoyer une requete post
    curl_setopt($c, CURLOPT_POST, true);
    // On donne les param��tre de la requete post
    curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query($t));
    unset($t);
      // On execute la requete
    $r = curl_exec($c);
    // On a une erreur alors on l'a leve
    if (false === $r) {
      debug(curl_error($c), true);

      // lead not sent
      $db_sp->query(sprintf("UPDATE `ci_leads4sale` SET `sale_pdl` = NULL WHERE `id` ='%d' LIMIT 1;", $r, $l['id']));
    }
    else {
      // lead sent
      $db_sp->query(sprintf("UPDATE `ci_! leads4sale` SET `sale_pdl` = 'sent;%s' WHERE `id` ='%d' LIMIT 1;", $r, $l['id']));

      debug($l['email'].' - '.$r.'<br />');
    }
    unset($r);
    // On ferme la ressource
    curl_close($c);
    unset($c);
    // unset
    unset($l);
  }
}
//is_resource($q) and mysql_free_result($q);
unset($q);
// ~EOF~
