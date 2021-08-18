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

foreach ($csv as $l) {
    print_r($l);


// Starting 
    foreach ($l as $id => $infos) {
        if ($infos == NULL || $infos == "NULL") {
            $l[$id] = "";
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
        switch ($contrat) {
            case 'CDI':
                return "6";
            case 'CDD':
                return "5";
            case 'Fonctionnaire':
                return "2";
            case 'independant':
                return "10";
            case 'artisant':
                return "11";
            case 'retraite':
                return "8";
            case 'sans emploi':
                return "1";
            case 'autre':
                return "17";
            default:
                return "";
        }
    }

    function get_logement_type($logement) {
        switch ($logement) {
            case 'locataire':
                return "locataire";
            case 'heberge':
                return "heberge";
            case 'proprietaire':
                return "proprietaire";
            case 'loge par la famille':
                return "heberge";
            default:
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
        switch ($situation) {
            case 'celibataire':
                return "celibataire";
            case 'marie':
                return "marie";
            case 'union libre':
                return "union";
            case 'divorce(e)':
                return "divorce";
            case 'veuf':
                return "veuf";
            default:
                return "";
        }
    }

    function get_left_crd($crd) {
        if ($crd == "") {
            return false;
        } else {
            return true;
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
        $to_return = array(
            "typeLogement" => get_logement_type($l['logement']),
            "email" => $l['email'],
            "adresse" => $l['adresse'],
            "codePostal" => $l['cp'],
            "ville" => $l['ville'],
            "telephone" => array($l['tel_gsm'], $l['tel_fix'])
        );
        if ($to_return['typeLogement'] == "") {
            unset($to_return['typeLogement']);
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

    try {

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
                        "prets" => array(
                            array(
                                "mensualite" => (int) $l['conso_mens'],
                                "aRacheter" => get_left_crd($l['conso_crd'])
                            ),
                            array(
                                "mensualite" => (int) $l['immo_mens'],
                                "aRacheter" => get_left_crd($l['immo_crd'])
                            )
                        ),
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

            $json_to_send = json_encode($to_send);
            $response = json_decode(postCurlRequest($url_env . "/rac/lead", $json_to_send), true);
            print_r($response);
            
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