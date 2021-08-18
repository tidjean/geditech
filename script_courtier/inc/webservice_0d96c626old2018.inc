<?php
//echo $l['email']."<br>";
//echo removeAccents(trim($l['email']))."<br>";
//$l['email']=strtolower(removeAccents(trim($l['email'])));

//echo $l['email']."<br>";
$xml=xml_credit_immo($l);
//echo $xml."<br>";

libxml_use_internal_errors(true);
$doc = simplexml_load_string($xml);
$xml_doc = explode("\n", $xml);
if (!$doc) {
	$errors = libxml_get_errors();
	foreach ($errors as $error) {
		//echo $error."<br>";
	}
	libxml_clear_errors();
}

$xmlparse= simplexml_load_string($xml);
$json = json_encode($xmlparse);
$array_send= json_decode($json,TRUE);
$array_send=recursive_array_replace_credit_immo("''","",$array_send);

/*
echo "<hr>";
print_r($array_send);
echo "<hr>";
echo serialize($array_send);
echo "<hr><hr>";
*/
//------------------------------commenté le 2014-07-15-----------------------------------//
////echo $l['#']."\n".$xml."\n\n";
//-----------------------------fin commentaire -----------------------------------------//


try {
	$url='https://ws.groupe-cid.com/apporteur-v2/refinancement/REFIServicesApporteur.wsdl';//production
	//$url='https://wsdl02.groupe-cid.com/apporteur-v2/refinancement/REFIServicesApporteur.wsdl';//test
	ini_set('soap.wsdl_cache_enabled', 0);
	$client = new SoapClient($url, array('trace' => 1,'soap_version' => SOAP_1_1));
        echo "test4<br>";
	// appel de la méthode du service web
	$headers = array();
	$headers[] = new SoapHeader('https://ws.groupe-cid.com/apporteur-v2/refinancement/','login','geditech');
	$headers[] = new SoapHeader('https://ws.groupe-cid.com/apporteur-v2/refinancement/','password','zNJ9RsPZLSIlO');
	// public idee pwd log
	//'password',
	//'84LKKcM9o6rlJ'
	//__________________________TEST________________________________________________________________________________________
	//$headers[] = new SoapHeader('https://wsdl02.groupe-cid.com/apporteur-v2/refinancement/','login','geditech');
	//$headers[] = new SoapHeader('https://wsdl02.groupe-cid.com/apporteur-v2/refinancement/','password','zNJ9RsPZLSIlO');
	//_______________________________________________________________________________________________________________________
	$client->__setSoapHeaders($headers);
	//$stringObjectVersion = $client -> __call('getVersion', array());
	//echo $client->__getLastRequest();
	//echo $stringObjectVersion->versionWebService;
	//echo "<hr>";
	$doublon=$client->checkDoublon(array('email'=>$l['email']));
	$doublon_array=object_to_array_credit_immo($doublon);
	//print_r($doublon_array);
	//echo $client->__getLastResponse();
	//echo "<hr>";
	//echo "code doublon email : ".$doublon_array['code']."<br>";
	if ($doublon_array['code'] =='C001'){
		//echo $l['email']." doublon!<br>";
		$doublon_email=true;
		$analyse['ok']='ok';
		$analyse['message']="Doublon email : ".$l['email'];
	}
	$xmlparse= simplexml_load_string($xml);
	$json = json_encode($xmlparse);
	$array_send= json_decode($json,TRUE);
	$array_send=recursive_array_replace_credit_immo("''","",$array_send);
	//echo "<hr>";
	//print_r($array_send);
	//echo "<hr>";
	//$doublon_email=false;
	if ($doublon_email==false){
		$diagnostic=$client->processFormREFI($array_send);
		//$diagnostic_array=$client->__getLastResponse();
		$diagnostic_array=object_to_array_credit_immo($diagnostic);
		//echo "<hr>";
		//print_r($diagnostic_array);
		//echo "<hr>";
		if ($diagnostic_array['diagnostic']['etatTransfert']==1) $fiche_acceptee=true;
		if ($fiche_acceptee==true){
			//echo $GET['#']. " fiche acceptee<br>";
			$analyse['ok']='ok';
			$analyse['message']='ok';
		}
		else {
			//echo "Fiche refusee<br>";
			$analyse['ok']='ok';// quand une fiche est refusé on doit mettre status à OK pour l'accusé de trasnmission
			$analyse['message']="libelle :".$diagnostic_array['diagnostic']['libelle'];
		}
		//echo "<hr>";
	} 
}
catch (SoapFault $fault){
    echo $fault;
	$analyse['ok']='error';
	$analyse['message']=$client->__getLastResponse();
	$analyse['message'].=serialize($fault);
	//echo "<pre>";
	//print_r($fault);
	//echo "</pre>";
}


if (isset($db_sp)){
	$t = array();
	$t['code_courtier'] = 'credit_immo';
	$t['id_devis'] = $l['ident'];
	$t['email'] = $l['email'];
	$t['transmis_le'] = 'NOW';
	$t['status'] = $analyse['ok'];
	$t['info'] = $analyse['message'];
	$t['query'] = serialize($array_send);
	$affichage_manuel_t=$t;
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
