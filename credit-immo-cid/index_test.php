<?php

$rows = array_map('str_getcsv', file('sc_leads_4sale.csv'));

$csv = array();
$header = array();
foreach ($rows as $id_row => $row) {
    $row_exploded = explode(";", $row[0]);
    foreach ($row_exploded as $id_col => $col) {
        if ($id_row == 0) {
            $header[$id_col] = $col;
        } else {
            $csv[$id_row][$header[$id_col]] = $col;
        }
    }
}

function get_birth($dob) {
    if ($dob == "") {
        return "";
    } else {
        return array(
            "jourNaissance" => get_day_birth($dob),
            "moisNaissance" => get_month_birth($dob),
            "anneeNaissance" => get_year_birth($dob)
        );
    }
}

function get_year_birth($dob) {
    return explode("/", $dob)[2];
}

function get_month_birth($dob) {
    return explode("/", $dob)[1];
}

function get_day_birth($dob) {
    return explode("/", $dob)[0];
}

function get_contrat_type($contrat) {
    if (strpos($contrat, "cdi") !== false) {
        return "6";
    } else if (strpos($contrat, "cdd") !== false) {
        return "5";
    } else if (strpos($contrat, "onctionnair") !== false) {
        return "2";
    } else if (strpos($contrat, "iberal") !== false || strpos($contrat, "ndependan") !== false) {
        return "10";
    } else if (strpos($contrat, "tisant") !== false) {
        return "11";
    } else if (strpos($contrat, "trait") !== false) {
        return "8";
    } else if (strpos($contrat, "emploi") !== false) {
        return "1";
    } else if (strpos($contrat, "utre") !== false) {
        return "17";
    } else {
        return "";
    }
}

function get_logement_type($logement) {
    if (strpos($logement, "cataire") !== false) {
        return "locataire";
    } else if (strpos($logement, "eberge") !== false) {
        return "heberge";
    } else if (strpos($logement, "oprietaire") !== false) {
        return "proprietaire";
    } else if (strpos($logement, "amille") !== false) {
        return "heberge";
    } else {
        return "";
    }
}

function get_ficp($ficp) {
    if ($ficp == "yes") {
        return true;
    } else {
        return false;
    }
}

function get_personnal_situation($situation) {
    if (strpos($situation, "arie") !== false) {
        return "marie";
    } else if (strpos($situation, "elibataire") !== false) {
        return "celibataire";
    } else if (strpos($situation, "libre") !== false) {
        return "union";
    } else if (strpos($situation, "ivorce") !== false) {
        return "divorce";
    } else if (strpos($situation, "euf") !== false) {
        return "veuf";
    } else {
        return "";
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
        "nom" => $l['e_nom'],
        "prenom" => $l['e_prenom'],
        "dateNaissance" => get_birth($l['e_dob']),
        "situationPersonnelle" => get_personnal_situation($l['etat_civil']),
        "situationProfessionnelle" => get_contrat_type($l['e_profession']),
        "salaireMensuel" => (int) $l['e_revenus'],
        "allocationsCaf" => $l['rev_caf'] + $l['rev_apl'],
        "revenusLocatifs" => (int) $l['rev_fonciers'],
        "pensionAlimentaireRecue" => (int) $l['rev_pens_alim'],
        "autresRevenus" => get_autres_revenus($l['rev_autre'], $l['rev_autre_nature'])
    );
    if ($to_return['situationPersonnelle'] == "") {
        unset($to_return['situationPersonnelle']);
    }
    if ($to_return['situationProfessionnelle'] == "") {
        unset($to_return['situationProfessionnelle']);
    }
    if ($to_return['dateNaissance'] == "") {
        unset($to_return['dateNaissance']);
    }
    return $to_return;
}

function get_co_emprunteur($l) {
    $to_return = array(
        "nom" => $l['c_nom'],
        "prenom" => $l['c_prenom'],
        "dateNaissance" => get_birth($l['c_dob']),
        "situationProfessionnelle" => get_contrat_type($l['c_profession']),
        "salaireMensuel" => (int) $l['c_revenus']
    );
    if ($to_return['situationProfessionnelle'] == "") {
        unset($to_return['situationProfessionnelle']);
    }
    if ($to_return['dateNaissance'] == "") {
        unset($to_return['dateNaissance']);
    }
    return $to_return;
}

function get_coord($l) {
    $tels = array();
    if ($l['tel_gsm'] != "") {
        $tels[] = "33" . $l['tel_gsm'];
    }
    if ($l['tel_fix'] != "") {
        $tels[] = "33" . $l['tel_fix'];
    }
    $to_return = array(
        "typeLogement" => get_logement_type($l['logement']),
        "email" => $l['email'],
        "adresse" => $l['adresse'],
        "codePostal" => $l['cp'],
        "ville" => $l['ville'],
        "telephone" => $tels
    );
    if ($to_return['typeLogement'] == "") {
        unset($to_return['typeLogement']);
    }
    return $to_return;
}

function get_prets($l) {
    $to_return = array();
    if ($l['conso_crd'] != 0 || $l['conso_mens'] != 0) {
        $to_return[] = array(
            "naturePret" => "pretPersonnel",
            "mensualite" => (int) $l['conso_mens'],
            "capitalRestantDu" => (int) $l['conso_crd'],
            "aRacheter" => true
        );
        if ($l['dep_pens_alim'] == "" || $l['dep_pens_alim'] == 0 || $l['dep_pens_alim'] == "NULL" || $l['dep_pens_alim'] == NULL) {
            $l['dep_pens_alim'] = 3;
        }
        for ($i = 1; $i < $l['dep_pens_alim']; $i++) {
            $to_return[] = array(
                "naturePret" => "pretPersonnel",
                "mensualite" => 0,
                "capitalRestantDu" => 0,
                "aRacheter" => true
            );
        }
    }
    if ($l['immo_crd'] != 0 || $l['immo_mens'] != 0) {
        $to_return[] = array(
            "naturePret" => "pretImmobilier",
            "mensualite" => (int) $l['immo_mens'],
            "capitalRestantDu" => (int) $l['immo_crd'],
            "aRacheter" => true
        );
    }
    if (!isset($to_return[0])) {
        return "";
    }
    return $to_return;
}

function getCurlRequest($url) {
    $username = "geditech";
    $password = "zNJ9RsPZLSIlO";
    $process = curl_init();
    curl_setopt($process, CURLOPT_URL, $url);
    curl_setopt($process, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
    curl_setopt($process, CURLOPT_USERPWD, $username . ":" . $password);
    curl_setopt($process, CURLOPT_RETURNTRANSFER, TRUE);
    $return = curl_exec($process);
    curl_close($process);
    return $return;
}

function postCurlRequest($url, $array) {
    $username = "geditech";
    $password = "zNJ9RsPZLSIlO";
    $process = curl_init();
    curl_setopt($process, CURLOPT_URL, $url);
    curl_setopt($process, CURLOPT_HTTPAUTH, CURLAUTH_ANY);
    curl_setopt($process, CURLOPT_USERPWD, $username . ":" . $password);
    curl_setopt($process, CURLOPT_HTTPHEADER, array('Content-Type: text/plain'));
    curl_setopt($process, CURLOPT_POST, 1);
    curl_setopt($process, CURLOPT_POSTFIELDS, $array);
    curl_setopt($process, CURLOPT_RETURNTRANSFER, TRUE);
    $return = curl_exec($process);
    curl_close($process);
    return $return;
}

foreach ($csv as $l) {

// Starting 
    foreach ($l as $id => $infos) {
        if ($infos == NULL || $infos == "NULL") {
            $l[$id] = "";
        }
    }

    try {

//    $url_env = "https://ws.groupe-cid.com/apporteur/3.0.0/"; // Prod
        $url_env = "http://test.ws.groupe-cid.com/apporteur/3.0.0/"; // Test

        $doublon_email = false;

        $doublon_json = getCurlRequest($url_env . "/rac/doublon/" . $l['email']);
        $doublon = json_decode($doublon_json, true);

        if ($doublon['code'] == 'C001') {
            $doublon_email = true;
            $analyse['ok'] = 'ok';
            $analyse['message'] = "Doublon email : " . $l['email'];
        }

        if ($doublon_email == false) {
            $to_send = array(
                "lead" => array(
                    "campagne" => "",
                    "coordonneesContact" => get_coord($l),
                    "emprunteurs" => array(
                        get_emprunteur($l),
                        get_co_emprunteur($l)
                    ),
                    "enfants" => array(
                        "nombreEnfantsACharge" => (int) $l['nb_enf']
                    ),
                    "projet" => array(
                        "tresorerieSouhaitee" => (int) $l['tresorerie']
                    ),
                    "chargesPatrimoine" => array(
                        "prets" => get_prets($l),
                        "charges" => array(
                            "loyerMensuel" => (int) $l['loyer']
                        ),
                        "dettes" => array(
                            "decouvert" => (int) $l['dettes_banque'],
                            "autresDettes" => (int) $l['dettes_autres']
                        ),
                        "situationFinanciere" => array(
                            "fichageBancaire" => get_ficp($l['ficp'])
                        ),
                        "patrimoineImmobilier" => array(
                            array(
                                "valeurEstimee" => $l['valeur_immo']
                            )
                        )
                    )
                )
            );

            if ($to_send["lead"]["chargesPatrimoine"]["prets"] == "") {
                unset($to_send["lead"]["chargesPatrimoine"]["prets"]);
            }

            print_r($to_send);
            $json_to_send = json_encode($to_send);
            $response = json_decode(postCurlRequest($url_env . "/rac/lead", $json_to_send), true);

            $fiche_acceptee = false;
            if (strpos($response['statut'], "Lead enregistr") !== false) {
                $fiche_acceptee = true;
            }
            if ($fiche_acceptee == true) {
                //echo $GET['#']. " fiche acceptee<br>";
                $analyse['ok'] = 'ok';
                $analyse['message'] = 'ok';
            } else {
                //echo "Fiche refusee<br>";
                $analyse['ok'] = 'ok'; // quand une fiche est refusé on doit mettre status à OK pour l'accusé de trasnmission
                $analyse['message'] = "Lead refusé";
            }
            //echo "<hr>";
        }
    } catch (Exception $ex) {
        echo $ex;
        $analyse['ok'] = 'error';
        $analyse['message'] = "Imposssible de se connecter à l'API";
    }

    print_r($analyse);
}
/*
if (isset($db_sp)) {
    $t = array();
    $t['code_courtier'] = 'credit_immo';
    $t['id_devis'] = $l['ident'];
    $t['email'] = $l['email'];
    $t['transmis_le'] = 'NOW';
    $t['status'] = $analyse['ok'];
    $t['info'] = $analyse['message'];
    $t['query'] = serialize($array_send);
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
