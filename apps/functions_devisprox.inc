<?php

function is_nombre($valeur) {
  return is_numeric($valeur);
}

function locataire($loc, $loyer) {
  $locataire = 2;
  if (strpos($loc, 'roprietaire') !== false) {
    $locataire = 1;
  }
  $locataire == 1 and !empty($loyer) and $locataire = 2;

  return $locataire;
}

function detail_projet($montant) {
  $detail_projet = 3;
  empty($montant) and $detail_projet = 2;

  return $detail_projet;
}

function estimation_patrimoine($valeur) {
  $val = "";
  is_nombre($valeur) and $val = $valeur;

  return $val;
}

function projet_seul($nom_coemprunteur) {
  $projet_seul = 1;
  !empty($nom_coemprunteur) and $projet_seul = 2;

  return $projet_seul;
}

function situation_famille($situation) {

  if (strpos($situation, 'libataire') !== false) {
    $situation_famille = 1;
  }
  elseif (strpos($situation, 'ivorc') !== false) {
    $situation_famille = 5;
  }
  elseif (strpos($situation, 'ari') !== false) {
    $situation_famille = 2;
  }
  elseif (strpos($situation, 'acs') !== false) {
    $situation_famille = 2;
  }
  elseif (strpos($situation, 'epar') !== false) {
    $situation_famille = 4;
  }
  elseif (strpos($situation, 'nion') !== false) {
    $situation_famille = 2;
  }
  elseif (strpos($situation, 'euf') !== false) {
    $situation_famille = 6;
  }
  else {
    $situation_famille = 2;
  }

  return $situation_famille;
}

function nbre_enfant($nbre) {
  $nbre_enfant = 0;
  is_numeric($nbre) and $nbre_enfant = $nbre;

  return $nbre_enfant;
}
function dob_enf($nbre) {
  $dob_enf = array();
  for ($i = 0; $i < $nbre; $i++)
  $dob_enf[$i] = "0000-00-00";
  return $dob_enf;
}
function montant_remboursement_mensuel_conso($valeur) {
  return preg_replace('/\D+/', '', $valeur);
}

function capitaux_restant_dus_conso($valeur, $valeur2) {
  //echo $valeur."<br>";
  if (is_nombre($valeur))
  $capitaux_restant = $valeur;
  else
  $capitaux_restant = 0;
  if (is_nombre($valeur2))
  $capitaux_restant2 = $valeur2;
  else
  $capitaux_restant2 = 0;
  return $capitaux_restant + $capitaux_restant2;
}

function nb_credit_immo($valeur) {
  return (int)(empty($valeur));
}

function montant_remboursements_mensuel_immo($valeur) {
  return preg_replace('/\D+/', '', $valeur);
}

function capitaux_restant_dus_immo($valeur) {
  return preg_replace('/\D+/', '', $valeur);
}

function profession($valeur, $emprunteur) {
  if (substr($valeur, 0, 7) == "Employe" && $valeur != "Employe fonction publique")
  $profession = 1;
  elseif ($valeur == "Technicien(e) du prive")
  $profession = 1;
  elseif ($valeur == "Contremaitre agt maitrise du prive")
  $profession = 1;
  elseif ($valeur == "Agent de securite-surveillance")
  $profession = 1;
  elseif ($valeur == "Attache commercial")
  $profession = 1;
  elseif ($valeur == "Chauffeur-livreur-coursier")
  $profession = 1;
  elseif ($valeur == "Contremaitre agt maitrise du prive")
  $profession = 1;
  elseif ($valeur == "Infirmier aide soignant")
  $profession = 1;
  elseif ($valeur == "Journaliste")
  $profession = 1;
  elseif ($valeur == "Interimaire " || $valeur == "Interimaire")
  $profession = 1;
  elseif (substr($valeur, 0, 5) == "Cadre")
  $profession = 2;
  elseif ($valeur == "Autre cadre du prive")
  $profession = 2;
  elseif (substr($valeur, 0, 10) == "Commercant")
  $profession = 3;
  elseif ($valeur == "Employe fonction publique")
  $profession = 4;
  elseif ($valeur == "Militaire de carriere gendarme")
  $profession = 4;
  elseif ($valeur == "Agent hospitalier")
  $profession = 4;
  elseif ($valeur == "Agent maitrise fonction publique")
  $profession = 4;
  elseif ($valeur == "Medico social assistante sociale")
  $profession = 4;
  elseif ($valeur == "Policier")
  $profession = 4;
  elseif ($valeur == "Enseignant")
  $profession = 5;
  elseif ($valeur == "Chercheur prof ens sup")
  $profession = 5;
  elseif ($valeur == "Agriculteur")
  $profession = 6;
  elseif ($valeur == "Artisan")
  $profession = 7;
  elseif ($valeur == "Chef d entreprise")
  $profession = 8;
  elseif ($valeur == "Profession liberale, medecin")
  $profession = 9;
  elseif ($valeur == "Representant vrp")
  $profession = 10;
  elseif ($valeur == "Etudiant")
  $profession = 11;
  elseif ($valeur == "Retraite(e)")
  $profession = 12;
  elseif ($valeur == "Demandeur d emploi")
  $profession = 14;
  else
  $profession = 15;

  //$profession=$emprunteur.$profession;
  return $profession;
}

function contrat_travail($valeur, $emprunteur) {

  $valeur = strtolower($valeur);
  if (strpos($valeur, 'cdi') !== false) {
    $contrat = 1;
  }
  elseif (strpos($valeur, 'cdd') !== false) {
    $contrat = 2;
  }
  elseif (strpos($valeur, 'rim') !== false) {
    $contrat = 3;
  }
  elseif (strpos($valeur, 'ecteur') !== false) {
    $contrat = 7;
  }
  elseif (strpos($valeur, 'unction') !== false) {
    $contrat = 7;
  }
  elseif (strpos($valeur, 'ntermittent') !== false) {
    $contrat = 8;
  }
  elseif (strpos($valeur, 'utre') !== false) {
    $contrat = 9;
  }
  else {
    $contrat = 1;
  }

  //$contrat_de_travail=$emprunteur.$contrat;
  return $contrat;
}
function anciennete($valeur, $emprunteur) {

  if ($valeur != "-6 mois" && $valeur != "-2ans" && $valeur != "-6ans" && $valeur != "+6ans") {
    $annee = explode(" ", $valeur);
    isset($annee[1]) or $annee[1] = 0;
    $ancien = date("Y") - $annee[1];
    if ($ancien < 60)
    $anciennete = $ancien;
    else
    $anciennete = "";
    if ($anciennete == "")
    $anciennete = 0;
    //$anciennete=$emprunteur.$anciennete;
  }
  else {
    if ($valeur == "-6 mois")
    $anciennete = 0;
    elseif ($valeur == "-2ans")
    $anciennete = 1;
    elseif ($valeur == "-6ans")
    $anciennete = 5;
    elseif ($valeur == "+6ans")
    $anciennete = 6;
    else
    $anciennete = "";
    if ($anciennete == "")
    $anciennete = 0;
    //$anciennete=$emprunteur.$anciennete;
  }

  return $anciennete;
}

function pays($valeur) {
  if (strlen($valeur) == 5) {
    if (substr($valeur, 0, 2) == 97) // outre_mer
    {
      if ($valeur[2] == 1)
      $pays = "GP";
      elseif ($valeur[2] == 2)
      $pays = "MQ";
      elseif ($valeur[2] == 3)
      $pays = "GF";
      elseif ($valeur[2] == 4)
      $pays = "RE";
      elseif ($valeur[2] == 5)
      $pays = "PM";
    }
    elseif (substr($valeur, 0, 2) == 98) {
      if ($valeur[2] == 8)
      $pays = "NC";
      elseif ($valeur[2] == 7)
      $pays = "PF";
      elseif ($valeur[2] == 0)
      $pays = "MC";
    }
    else
    $pays = "FR";
  }
  else
  $pays = "";
  return $pays;
}

function telephone($gsm, $dom) {
  if ($gsm != "" || $dom != "") {
    $gsm = str_replace('.', '', $gsm);
    $dom = str_replace('.', '', $dom);
    $gsm = str_replace(' ', '', $gsm);
    $dom = str_replace(' ', '', $dom);
    if ($gsm != "" && strlen($gsm) == 10)
    $tel[0] = $gsm;
    else
    $tel[0] = "";
    if ($dom != "" && strlen($dom) == 10)
    $tel[1] = $dom;
    else
    $tel[1] = "";
  }
  return $tel;
}
function nature_projet($valeur) {
}
?>
