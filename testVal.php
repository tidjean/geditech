<?php
include_once ('./inc/db_sqlprive.inc');
include_once ('./inc/db_rachatde.inc');

// récupération du dernier ident de sqlprive.dossier

$dt = date("ymd");

$req = "SELECT * FROM `dossier` WHERE `date` = ".$dt;

$q = $db_sp->query($req);
$sp = $q->fetchAll();

// récupération des nouveaux leads
$q = $db_rc->query($req);
$rdc = $q->fetchAll();

for($j = 0 ; $j < count($rdc); $j++){
    $present=false;
    
    for($k = 0 ; $k < count($sp); $k++){
    
        if($rdc[$j]["email"]==$sp[$k]["email"]){
            $present=true;
        }
    }
    if($present==false){
        $r = $rdc[$j];
        
        //$qr = "INSERT INTO `dossier` (`nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `anciennete_emprunteur`, `type_contrat_emprunteur`, `nom_coemprunteur`, `prenom_coemprunteur`, `date_naissance_coemprunteur`, `profession_coemprunteur`, `anciennete_coemprunteur`, `type_contrat_coemprunteur`, `adresse`, `code_postal`, `ville`, `portable`, `telephone`, `email`, `situation_famille`, `nombre_enfants`, `age_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`, `total_allocations_per鐄es`, `caf_parent`, `conge_dates`, `revenus_fonciers`, `pension_alimentaire_percue`, `APL`, `autres_revenus`, `nature_autres_revenus`, `Logement`, `loyer`, `hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`, `total_solde_pret_immo_rachete`, `total_solde_pret_immo_non_rachete`, `montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_solde_pret_conso_non_rachete`, `total_mensuel_pret`, `montant_decouvert`, `montant_autres_dettes`, `Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `bien_immo`, `Indivision`, `autres_biens`, `projet`, `montant_investissement`, `apport`, `montant_apport`, `motif`, `reex`, `moyen_connu`, `autres`, `commentaire`, `date`, `num`, `statut`, `ip`, `traitement`, `pass`, `bDistribue`, `sDistribution`, `dateDistribution`) VALUES (" ;
          $i=1;

          while($i<69){
              $value = str_replace('"', "",$r[$i]);
              $qr.= '"'.$value.'",';
              $i++;
          }
          $qr = substr($qr,0,-1);
          $qr.= ")";
          echo $qr;
            echo '<br>';
          //$qr = $db_sp->query($qr);
    }
}

/*
if ((bool)$q->rowCount()) {
    echo $q->rowCount().' dossiers transférés<br>';
  //transfert de rachatde vers sqlprive
    
    while ($r = $q->fetch()) {

      $qr = "INSERT INTO `dossier` (`nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `anciennete_emprunteur`, `type_contrat_emprunteur`, `nom_coemprunteur`, `prenom_coemprunteur`, `date_naissance_coemprunteur`, `profession_coemprunteur`, `anciennete_coemprunteur`, `type_contrat_coemprunteur`, `adresse`, `code_postal`, `ville`, `portable`, `telephone`, `email`, `situation_famille`, `nombre_enfants`, `age_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`, `total_allocations_per鐄es`, `caf_parent`, `conge_dates`, `revenus_fonciers`, `pension_alimentaire_percue`, `APL`, `autres_revenus`, `nature_autres_revenus`, `Logement`, `loyer`, `hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`, `total_solde_pret_immo_rachete`, `total_solde_pret_immo_non_rachete`, `montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_solde_pret_conso_non_rachete`, `total_mensuel_pret`, `montant_decouvert`, `montant_autres_dettes`, `Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `bien_immo`, `Indivision`, `autres_biens`, `projet`, `montant_investissement`, `apport`, `montant_apport`, `motif`, `reex`, `moyen_connu`, `autres`, `commentaire`, `date`, `num`, `statut`, `ip`, `traitement`, `pass`, `bDistribue`, `sDistribution`, `dateDistribution`) VALUES (" ;
      $i=1;

      while($i<69){
          $value = str_replace('"', "",$r[$i]);
          $qr.= '"'.$value.'",';
          $i++;
      }
      $qr = substr($qr,0,-1);
      $qr.= ")";

      $qr = $db_sp->query($qr);
  }

}
else{
    echo 'Aucun dossier à transférer<br>';
}
*/



