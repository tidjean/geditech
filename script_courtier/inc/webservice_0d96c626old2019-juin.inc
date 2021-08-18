<?php

//$rows = array_map('str_getcsv', file('sc_leads_4sale.csv'));
//
//$csv = array();
//$header = array();
//foreach ($rows as $id_row => $row) {
//    $row_exploded = explode(";", $row[0]);
//    foreach ($row_exploded as $id_col => $col) {
//        if ($id_row == 0) {
//            $header[$id_col] = $col;
//        } else {
//            $csv[$id_row][$header[$id_col]] = $col;
//        }
//    }
//}
//$l = $csv[10];
//print_r($l);
// Starting 
foreach ($l as $id => $infos) {
    if ($infos == NULL || $infos == "NULL") {
        $l[$id] = "";
    }
}

function get_etat_civil($l) {
    $to_return = array(
        "logement" => get_logement_type($l['logement']),
        "montantLoyer" => (int) $l['loyer'],
        "situationFamille" => get_personnal_situation($l['etat_civil']),
        "nbEnfantsACharge" => (int) $l['nb_enf']
    );
    if ($to_return['nbEnfantsACharge'] == "") {
        $to_return['nbEnfantsACharge'] = 0;
    }
    if ($to_return['montantLoyer'] == "") {
        unset($to_return['montantLoyer']);
    }
    return $to_return;
}

function get_coord($l) {
    $to_return = array(
        "adresse1" => $l['adresse'],
        "cp" => $l['cp'],
        "ville" => $l['ville'],
        "telDomicile" => "0" . $l['tel_fix'],
        "telMobile" => "0" . $l['tel_gsm'],
        "pays" => "FR"
    );
    if ($to_return['telDomicile'] == "0") {
        unset($to_return['telDomicile']);
    }
    if ($to_return['telMobile'] == "0") {
        unset($to_return['telMobile']);
    }
    return $to_return;
}

function get_logement_type($logement) {
    if (strpos($logement, "cataire") !== false) {
        return 1;
    } else if (strpos($logement, "eberge") !== false) {
        return 4;
    } else if (strpos($logement, "oprietaire") !== false) {
        return 3;
    } else if (strpos($logement, "amille") !== false) {
        return 4;
    } else {
        return 4;
    }
}

function get_personnal_situation($situation) {
    if (strpos($situation, "arie") !== false) {
        return 2;
    } else if (strpos($situation, "elibataire") !== false) {
        return 1;
    } else if (strpos($situation, "libre") !== false) {
        return 3;
    } else if (strpos($situation, "ivorce") !== false) {
        return 5;
    } else if (strpos($situation, "euf") !== false) {
        return 6;
    } else {
        return 1;
    }
}

function get_ficp($ficp) {
    if ($ficp == "yes") {
        return true;
    } else {
        return false;
    }
}

function get_prets($l) {
    $nb_conso = 0;
    if ($l['conso_crd'] != 0 || $l['conso_mens'] != 0) {
        $nb_conso = random_int(2, 5);
        $to_return["montantRemboursementMensuelConso"] = (int) $l['conso_mens'];
        $to_return["capitauxRestantDusConso"] = (int) $l['conso_crd'];
    }
    $to_return["nbCreditConso"] = $nb_conso;
    $nb_immo = 0;
    if ($l['immo_crd'] != 0 || $l['immo_mens'] != 0) {
        $nb_immo = 1;
        $to_return["montantRemboursementMensuelImmo"] = (int) $l['immo_mens'];
        $to_return["capitauxRestantDusImmo"] = (int) $l['immo_crd'];
    }
    $to_return["nbCreditImmo"] = $nb_immo;
    if ($l['tresorerie'] != 0) {
        $to_return["projetTresorerie"] = (int) $l['tresorerie'];
    }
    return $to_return;
}

function get_emploi_type($emploi) {
    if (strpos($emploi, "cdi") !== false) {
        return 2;
    } else if (strpos($emploi, "cdd") !== false) {
        return 1;
    } else if (strpos($emploi, "onctionnair") !== false) {
        return 4;
    } else if (strpos($emploi, "iberal") !== false || strpos($emploi, "ndependan") !== false) {
        return 9;
    } else if (strpos($emploi, "tisant") !== false) {
        return 7;
    } else if (strpos($emploi, "trait") !== false) {
        return 16;
    } else if (strpos($emploi, "emploi") !== false) {
        return 13;
    } else {
        return 1;
    }
}

function get_contrat_type($contrat) {
    if (strpos($contrat, "cdi") !== false) {
        return 2;
    } else if (strpos($contrat, "cdd") !== false) {
        return 4;
    } else if (strpos($contrat, "onctionnair") !== false) {
        return 1;
    } else if (strpos($contrat, "iberal") !== false || strpos($contrat, "ndependan") !== false) {
        return 7;
    } else if (strpos($contrat, "tisant") !== false) {
        return 7;
    } else if (strpos($contrat, "trait") !== false) {
        return 10;
    } else if (strpos($contrat, "emploi") !== false) {
        return 18;
    } else {
        return 11;
    }
}

function get_autres_revenus($rev_autre, $rev_autre_nature) {
    if ($rev_autre == "") {
        $rev_autre = 0;
    }
    if ($rev_autre_nature == "") {
        $rev_autre_nature = 0;
    }
    return $rev_autre + $rev_autre_nature;
}

function get_emprunteur($l) {
    $to_return = array(
        "nomUsage" => $l['e_nom'],
        "prenom" => $l['e_prenom'],
        "dateNaissance" => $l['e_dob'], // "1947-03-29",
        "salaire" => (int) $l['e_revenus'],
        "emploi" => get_emploi_type($l['e_profession']),
        "contrat" => get_contrat_type($l['e_profession']),
        "allocationFamiliale" => $l['rev_caf'] + $l['rev_apl'],
        "revenusLocatifs" => (int) $l['rev_fonciers'],
        "pension" => (int) $l['rev_pens_alim'],
        "autresRevenus" => get_autres_revenus($l['rev_autre'], $l['rev_autre_nature']),
        "totalAutresDettes" => $l['dettes_banque'] + $l['dettes_autres']
    );
    if ($to_return['dateNaissance'] == "") {
        unset($to_return['dateNaissance']);
    }
    if ($to_return['totalAutresDettes'] == "") {
        unset($to_return['totalAutresDettes']);
    }
    return $to_return;
}

function get_co_emprunteur($l) {
    if ($l['c_nom'] == "") {
        return "";
    }
    $to_return = array(
        "nomUsage" => $l['c_nom'],
        "prenom" => $l['c_prenom'],
        "dateNaissance" => $l['c_dob'], // "1947-03-29",
        "salaire" => (int) $l['c_revenus'],
        "emploi" => get_emploi_type($l['c_profession']),
        "contrat" => get_contrat_type($l['c_profession'])
    );
    if ($to_return['dateNaissance'] == "") {
        unset($to_return['dateNaissance']);
    }
    return $to_return;
}

function get_patrimoine($l) {
    if ($l['valeur_immo'] == 0) {
        return "";
    }
    $to_return = array(
        "estimationTotaleBien" => (int) $l['valeur_immo'],
        "nbBien" => (int) 1
    );
    return $to_return;
}

function getCurlRequest($url) {
    //$token = "79aff462-037a-4eaf-83ba-ab46fddc158a";
    $token = "6cf1a0eb-d131-4539-9844-07f6c3086991";
    $process = curl_init();
    curl_setopt($process, CURLOPT_URL, $url);
    curl_setopt($process, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($process, CURLOPT_HTTPHEADER, array('x-auth-token:' . $token));
    $return = curl_exec($process);
    curl_close($process);
    return $return;
}

function postCurlRequest($url, $array) {
    $token = "6cf1a0eb-d131-4539-9844-07f6c3086991";
    //$token = "79aff462-037a-4eaf-83ba-ab46fddc158a";
    $process = curl_init();
    curl_setopt($process, CURLOPT_URL, $url);
    curl_setopt($process, CURLOPT_HTTPHEADER, array('x-auth-token:' . $token, 'Content-Type: text/plain'));
    curl_setopt($process, CURLOPT_POST, 1);
    curl_setopt($process, CURLOPT_POSTFIELDS, $array);
    curl_setopt($process, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($process, CURLOPT_SSL_VERIFYPEER, false);
    $return = curl_exec($process);
    curl_close($process);
    return $return;
}

try {

//    $url_env = "https://ws.groupe-cid.com/apporteur/3.0.0/"; // Prod
    //$url_env = "https://preprod.admin.qazle.com/api/leads/refinancement"; // Test
    $url_env = "https://admin.qazle.com/api/leads/refinancement"; 
//    $doublon_email = false;
//
//    $doublon_json = getCurlRequest($url_env . "/rac/doublon/" . $l['email']);
//    $doublon = json_decode($doublon_json, true);
//
//    if ($doublon['code'] == 'C001') {
//        $doublon_email = true;
//        $analyse['ok'] = 'ok';
//        $analyse['message'] = "Doublon email : " . $l['email'];
//    }
//    if ($doublon_email == false) {

    $to_send = array(
        "etatCivil" => get_etat_civil($l),
        "contact" => get_coord($l),
        "fichage" => array(
            "fichage" => get_ficp($l['ficp'])
        ),
        "credit" => get_prets($l),
        "demandeur" => get_emprunteur($l),
        "coDemandeur" => get_co_emprunteur($l),
        "patrimoine" => get_patrimoine($l),
        "email" => $l['email']
    );
    if ($to_send['coDemandeur'] == "") {
        unset($to_send['coDemandeur']);
    }
    if ($to_send['patrimoine'] == "") {
        unset($to_send['patrimoine']);
    }

    $json_to_send = json_encode($to_send);
//    print_r($to_send);

    $response_string = postCurlRequest($url_env, $json_to_send);
    $response = json_decode($response_string, true);
//    print_r($response);

    $fiche_acceptee = false;
    if (isset($response['id'])) {
        $fiche_acceptee = true;
    }
    if ($fiche_acceptee == true) {
        $analyse['ok'] = 'ok';
        $analyse['message'] = '';
    
    
   if ((stristr($response_string, 'ok') === false)) {
         $analyse['message'] = 'erreur refus';
   //echo ' non trouvé dans la chaîne de caractères';
  } else { $analyse['message'] = 'ok';}
  
  } 
    else {
        $analyse['ok'] = 'ok'; // quand une fiche est refuséé on doit mettre status à OK pour l'accusé de transmission
        $analyse['message'] = "Lead refusée : " . $response_string;
    }
} catch (Exception $ex) {
    echo $ex;
    $analyse['ok'] = 'error';
    $analyse['message'] = "Imposssible de se connecter à l'API";
}

print_r($analyse);

if (isset($db_sp)) {
    $t = array();
    $t['code_courtier'] = 'hsc_credit_immo';
    //$t['code_courtier'] = 'qazle';
    $t['id_devis'] = $l['ident'];
    $t['email'] = $l['email'];
    $t['transmis_le'] = 'NOW';
    $t['status'] = $analyse['ok'];
    $t['info'] = $analyse['message'];
    $t['query'] = $response_string;
    //$t['query'] = serialize($array_send);
    $affichage_manuel_t = $t;
    $t = queryInsertRow('leads_courtiers', $t);
    //echo $t."<hr>";
    #debug($t, true);
    $db_sp->query($t);
    unset($t);
}

// clean up
unset($array_send);
unset($curl_retour, $curl_error);
unset($t_info, $t_status);
unset($analyse);

// ~EOF~
