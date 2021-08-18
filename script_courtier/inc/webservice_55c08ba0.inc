<?php


$log_solution_credit = false;

$verif = $db_sp->query("SELECT `id` FROM `leads_courtiers` WHERE (`code_courtier`='hsc_Rouaix-exclusif' OR `code_courtier`='Rouaix-exclusif') AND `id_devis` = '".$l['ident']."' AND `info` = 'ok' LIMIT 1");
if ((bool)$verif->rowCount()) {
	echo "ROUAIS Exclusif";
} else {
	//FUNCTION
	function situation_familiale_happycredit($string)
	{
		if (preg_match("/libataire/i", $string)) {
			return 'CELB';
		}
		if (preg_match("/mar/i", $string)) {
			return 'MAE';
		}
		if (preg_match("/pacs/i", $string)) {
			return 'PAC';
		}
		if (preg_match("/divor/i", $string)) {
			return 'DIV';
		}
		if (preg_match("/veuf/i", $string)) {
			return 'VEUF';
		}
		if (preg_match("/union/i", $string)) {
			return 'UNLB';
		}
		if (preg_match("/par/i", $string)) {
			return 'SEPR';
		}
		return 'CELB';
	}

	function situation_immobiliere_happycredit($string)
	{
		if (preg_match("/prop/i", $string)) {
			return 'PROP';
		}
		if (preg_match("/locat/i", $string)) {
			return 'LOC';
		}
		if (preg_match("/fami/i", $string)) {
			return 'HPF';
		}
		if (preg_match("/emplo/i", $string)) {
			return 'LOF';
		}
		if (preg_match("/tiers/i", $string)) {
			return 'HPUT';
		}
		if (preg_match("/par un/i", $string)) {
			return 'HPUT';
		}
		if (preg_match("/cieux/i", $string)) {
			return 'HPUT';
		}
		return 'LOC';
	}

	function profession_happycredit($string)
	{
		// if (preg_match("/employ/i", $string)) return '';
		// if (preg_match("/ouvrie/i", $string)) return '';
		// if (preg_match("/vrp/i", $string)) return '';
		// if (preg_match("/sentant/i", $string)) return '';
		if (preg_match("/rale/i", $string)) {
			return 'LIB';
		}
		if (preg_match("/ind(.*?)penda/i", $string)) {
			return 'LIB';
		}
		if (preg_match("/agricul/i", $string)) {
			return 'AGRM';
		}
		if (preg_match("/artisan/i", $string)) {
			return 'COM';
		}
		if (preg_match("/commer/i", $string)) {
			return 'COM';
		}
		if (preg_match("/polic/i", $string)) {
			return 'POLIC';
		}
		if (preg_match("/gendar/i", $string)) {
			return 'POLIC';
		}
		if (preg_match("/milita/i", $string)) {
			return 'POLIC';
		}
		if (preg_match("/insti/i", $string)) {
			return 'PROF';
		}
		if (preg_match("/prof/i", $string)) {
			return 'PROF';
		}
		if (preg_match("/spital/i", $string)) {
			return 'SANT';
		}
		if (preg_match("/dical/i", $string)) {
			return 'SANT';
		}
		if (preg_match("/socia/i", $string)) {
			return 'SANT';
		}
		if (preg_match("/foncti/i", $string)) {
			return 'FONC';
		}
		// if (preg_match("/agen/i", $string)) return '';
		// if (preg_match("/interm/i", $string)) return '';
		if (preg_match("/cadre/i", $string)) {
			return 'ING';
		}
		if (preg_match("/nieur/i", $string)) {
			return 'ING';
		}
		if (preg_match("/g(.*?)rant/i", $string)) {
			return '';
		}
		if (preg_match("/chef(.*?)prise/i", $string)) {
			return 'CHEF';
		}
		if (preg_match("/retrai/i", $string)) {
			return 'RETR';
		}
		if (preg_match("/ch(.*?)meur/i", $string)) {
			return 'CHOM';
		}
		if (preg_match("/tudiant/i", $string)) {
			return 'ELEV';
		}
		if (preg_match("/foye/i", $string)) {
			return '';
		}
		if (preg_match("/rentier/i", $string)) {
			return '';
		}
		if (preg_match("/intermi/i", $string)) {
			return '';
		}
		if (preg_match("/inactif/i", $string)) {
			return 'PAPM';
		}
		return 'EMPA';
	}
	function type_contrat_happycredit($string)
	{
		if (preg_match("/cdi/i", $string)) {
			return 'CDI';
		}
		if (preg_match("/dur(.*?)e(.*?)ind(.*?)termin/i", $string)) {
			return 'CDI';
		}
		if (preg_match("/cdd/i", $string)) {
			return 'CDD';
		}
		if (preg_match("/dur(.*?)e(.*?)d(.*?)termin/i", $string)) {
			return 'CDD';
		}
		if (preg_match("/ind(.*?)pendant/i", $string)) {
			return '';
		}
		if (preg_match("/stag/i", $string)) {
			return 'SG';
		}
		if (preg_match("/interim/i", $string)) {
			return 'CI';
		}
		if (preg_match("/fonctionn/i", $string)) {
			return 'CDI';
		}
		if (preg_match("/retrai/i", $string)) {
			return 'RET';
		}
		if (preg_match("/ch(.*?)meur/i", $string)) {
			return 'CHO';
		}
		if (preg_match("/tudiant/i", $string)) {
			return 'ATR';
		}
		if (preg_match("/rentier/i", $string)) {
			return 'ATR';
		}
		if (preg_match("/foyer/i", $string)) {
			return 'ATR';
		}
		if (preg_match("/intermi/i", $string)) {
			return 'ATR';
		}
		if (preg_match("/inactif/i", $string)) {
			return 'CHO';
		}
		if (preg_match("/emploi(.*?)service/i", $string)) {
			return 'ATR';
		}
		return 'ATR';
	}
	//GENERATE THE DATA
	$data = [
"data" =>
[
"infoGlobal" =>
[ 
	"codeProvenance" => "AFF0006",
	"typeProposition" => "REC",
	"codeSociete" => "FFC",
    "Login" => "rd30b2",
    "Password" => "ory4-uiew-zgln-sl0h",
	"avecCoEmprunteur" => 1,
	"tresorerieDemande" => (int) $l['tresorerie'],
	"racDeRac" => [
		"anciennete" => 0,
		"valeur" => 0
	]
],
"emprunteur" =>
[
	"civiliteEmprunteur" => "Mr",
	"nomEmprunteur" => $l['e_nom'],
	"prenomEmprunteur" => $l['e_prenom'],
	"dateNaissanceEmprunteur" => $l['e_dob'],
	"natinaliteEmprunteur" => "FR",
	"codePostalEmprunteur" => $l['cp'],
	"villeEmprunteur" => $l['ville'],
	"adresseEmprunteur" => $l['adresse'],
	"email1Emprunteur" => $l['email'],
	"telephone1Emprunteur" => ($l['tel_fix'])?$l['tel_fix']:(($l['tel_gsm'])?$l['tel_gsm']:'0100000000'),
	"telephone2Emprunteur" => $l['tel_gsm'],
	"situationFamilialeEmprunteur" => situation_familiale_happycredit($l['etat_civil']),
	"situationImmobiliereEmprunteur" => situation_immobiliere_happycredit($l['logement']),
	"profession" =>
	[
		"profession" => profession_happycredit($l['e_profession'] . " " . $l['e_contrat']),
		"typeContrat" => type_contrat_happycredit($l['e_profession'] . " " . $l['e_contrat']),
		"anciennete" => "4"
	],
],
"revenus" => [
	[
		"montant" => $l['e_revenus'],
		"emprunteur" => 1,
		"typeRevenu" => "SAM",
		"aReprendre" => "1",
		"periodicite" => "MEN"
	],
]
]
];

	if ($data['data']['emprunteur']['situationImmobiliereEmprunteur'] == 'LOC') {
	}

	if ($l['c_nom'] != '' || $l['c_prenom'] != '') {
		$data['data']['coemprunteur'] = [
"civiliteCoEmprunteur" => "Mme",
"nomCoEmprunteur" => $l['c_nom'],
"prenomCoEmprunteur" => $l['c_prenom'],
"dateNaissanceCoEmprunteur" => $l['e_dob'],
"ageCoEmprunteur" => "",
"nationaliteCoEmprunteur" => "FR",
"codePostalCoEmprunteur" => "",
"villeCoEmprunteur" => "",
"emailCoEmprunteur" => "emmanuel.celine@gmail.com",
"telephoneCoEmprunteur" => "",
"profession" => [
	"dateDebutContratCoEmprunteur" => "1999-02-02",
	"dateFinContratCoEmprunteur" => "",
	"anciennete" => "4",
	"profession" => profession_happycredit($l['c_profession'] . " " . $l['c_contrat']),
	"typeContrat" => type_contrat_happycredit($l['c_profession'] . " " . $l['c_contrat'])
]
];
	}

	//charge du loyer
	if ($l['loyer'] > 0) {
		$data['data']["charges"][] = [
"montant" => $l['loyer'],
"emprunteur" => "1",
"typeCharge" => "LHC",
"periodicite" => "MEN"
];
	}

	//credit imo
	if ($l['immo_crd'] > 0) {
		$data['data']["credits"][] = [
"montant" => $l['immo_crd'],
"typeCredit" => "CRA",
"nombreCredit" => "1",
"mensualite" => $l['immo_mens'],
"aRachete" => "1"
];
	}

	//credit conso
	if ($l['conso_crd'] > 0) {
		$data['data']["credits"][] = [
"montant" => $l['conso_crd'],
"typeCredit" => "CRA",
"nombreCredit" => random_int(3, 8),
"mensualite" => $l['conso_mens'],
"aRachete" => "1"
];
	}

	//enfant
	for ($i = 0; $i < $l['nb_enf']; $i++) {
		$data['data']["enfants"][] = [
"nom" => "enfant" . $i,
"prenom" => "",
"dateNaissance" => "",
"tranche" => "",
"age" => ""
];
	}

	if ($l['c_revenus'] > 0) {
		$data['data']["revenus"][] = [
"montant" => $l['c_revenus'],
"emprunteur" => 0,
"typeRevenu" => "SAM",
"aReprendre" => "1",
"periodicite" => "MEN"
];
	}

	$data = json_encode($data);
	// echo $data;
	// echo PHP_EOL;
	$ch = curl_init();
	// curl_setopt($ch, CURLOPT_URL, "https://api-fcrm.etcinfo.fr/api/WebServiceInscriptions"); //preprod
curl_setopt($ch, CURLOPT_URL, "https://apiws.ixia-crm.com/api/WebServiceInscriptions"); //prod
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array(
'Content-Type: application/json',
'Content-Length: ' . strlen($data)
));
	curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	$dataRet = curl_exec($ch);

	$dataJson = json_decode($dataRet, true);
	curl_close($ch);
	unset($ch);

	$t_info = '';
	$t_status = '';
	if ($log_solution_credit == true) {
		$now_write = date('Y-m-d H:i:s');
		$line = $l['ident'] . " " . $l['email'] . " " . $now_write . " curl_retour : " . $dataRet . "\n";
		file_put_contents($file, $line, FILE_APPEND);
	}
	if (!isset($dataJson['statut'])) {
		$t_status = 'No';
		$t_info = $dataRet;
	} else {
		$t_status = $dataJson['statut'];
		$t_info = is_array($dataJson['log'])?implode(', ', $dataJson['log']):$dataJson['log'];
	}


	if (is_array($t_info) || $t_info == '') {
		$t_info = $t_status;
	}

	echo "status : " . $t_status . " & info :" . $t_info . "<br>";

	if (isset($db_sp)) {
		$t = array();
		$t['code_courtier'] = 'happycredit';
		$t['id_devis'] = $l['ident'];
		$t['email'] = $l['email'];
		$t['transmis_le'] = 'NOW';
		$t['status'] = $t_status;
		$t['info'] = $t_info;
		$t['query'] = serialize($data);
		$t = queryInsertRow('leads_courtiers', $t);
		if ($log_solution_credit == true) {
			$line = $t . "\n\n";
			file_put_contents($file, $line, FILE_APPEND);
		}
		$db_sp->query($t);
	}
	unset($dataRet);
	echo PHP_EOL;
	echo "fini!";
}