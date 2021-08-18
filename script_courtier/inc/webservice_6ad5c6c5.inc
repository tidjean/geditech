<?php

// Uncomment for test from csv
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
//$l = $csv[1];
// Starting 
foreach ($l as $id => $infos) {
    if ($infos == NULL || $infos == "NULL") {
        $l[$id] = 0;
    }
}

//print_r($l);

function getCurlRequest($url_env, $param) {
    $token = "732be8ad992e293317593fcf83c96dd0";
    $url = $url_env . $token . "?" . $param;
    $process = curl_init();
    curl_setopt($process, CURLOPT_URL, $url);
    curl_setopt($process, CURLOPT_RETURNTRANSFER, TRUE);
    $return = curl_exec($process);
    curl_close($process);
    return $return;
}

function set_status_logement($logement) {
    if (strpos($logement, "cataire") !== false) {
        return "locataire";
    } else if (strpos($logement, "eberge") !== false) {
        return "loge";
    } else if (strpos($logement, "oprietaire") !== false) {
        return "proprietaire";
    } else if (strpos($logement, "amille") !== false) {
        return "loge";
    } else {
        return "loge";
    }
}

function get_ficp($ficp) {
    if ($ficp == "yes") {
        return "1";
    } else {
        return "0";
    }
}

function get_phone($l) {
    if ($l['tel_gsm'] != "") {
        return $l['tel_gsm'];
    } else {
        return $l['tel_fix'];
    }
}

try {
    $url_env = "http://datas.coreg-feed.com/ws/";
    $url_params = "";

    $array_params = array(
        "_ip" => $l['ip'],
        "_user_agent" => "Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/73.0.3683.86 Safari/537.36",
        "_url" => "http://www.geditech.com",
        "email" => $l['email'],
        "lastname" => $l['e_nom'],
        "firstname" => $l['e_prenom'],
        "dateofbirth" => $l['e_dob'],
        "phone" => get_phone($l),
        "__15816" => $l['e_revenus'] + $l['c_revenus'],
        "__15817" => $l['immo_mens'],
        "__15818" => $l['immo_crd'],
        "__15819" => $l['conso_mens'],
        "__15820" => $l['conso_crd'],
        "__15821" => "auto",
        "__15822" => set_status_logement($l['logement']),
        "__15823" => get_ficp($l['ficp'])
    );

    foreach ($array_params as $param => $value_param) {
        $url_params .= $param . "=" . urlencode($value_param) . "&";
    }

    $url_params = substr($url_params, 0, -1);

    print("<br/><br/>L'URL envoyee est :  " . $url_params . "<br/><br/>");

    $response_string = getCurlRequest($url_env, $url_params);
    $response = json_decode($response_string, true);
//    print_r($response);
//    $fiche_acceptee = false;
//    if (strpos($response['statut'], "Lead enregistr") !== false) {
//        $fiche_acceptee = true;
//    }
//    if ($fiche_acceptee == true) {
    $analyse['ok'] = 'ok';
    $analyse['message'] = 'ok';
//    } else {
//        $analyse['ok'] = 'ok'; // quand une fiche est refuséé on doit mettre status à OK pour l'accusé de transmission
//        $analyse['message'] = "Lead refusée : " . $response_string;
//    }
//    }
} catch (Exception $ex) {
    echo $ex;
    $analyse['ok'] = 'error';
    $analyse['message'] = "Imposssible de se connecter à l'API";
}

print_r($analyse);

if (isset($db_sp)) {
    $t = array();
    $t['code_courtier'] = '6ad5c6c5';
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
