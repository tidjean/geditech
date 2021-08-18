<?php
# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

//----------------------------------------------modification 2015-09-03---------------------------------------------------------------
//ajout du check doublon
$t_post=array('email'=>$l['email']);
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://www.impact-finances.fr/detect_rdcorg.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $t_post);
$data = curl_exec($ch);
curl_close($ch);
unset($ch);
$t_info='ok';
if (substr(strtolower($data),0,7)=='doublon'){
	$t_info='doublon';
}
//--------------------------------------------fin modification------------------------------------------------------------------------
// link with v1
if (isset($db_sp)) {
	$t = array();
	$t['code_courtier'] = 'impact1';
	$t['id_devis'] = $l['ident'];
	$t['email'] = $l['email'];
	$t['transmis_le'] = 'NOW';
	$t['status'] = 'ok';
	$t['info'] = $t_info;
	$t['query'] = serialize($l);
	$t = queryInsertRow('leads_courtiers', $t);
	//echo $t."<br>";
	#debug($t, true);
	$db_sp->query($t);
	unset($t);
}
//----------------------------------------------modification 2015-09-03---------------------------------------------------------------
//si doublon on met à jour le champ comments pour n'afficher que les leads admis pour impact dans l'interface cleint (fichier : leads.inc)
if($t_info=='doublon'){
	if (isset($db)){
		$db_sp->query(sprintf("UPDATE `sc_stats_sales` SET comments='doublon' WHERE `id` = '%d' AND `exported` = 'no' LIMIT 1",$l['id']));
	}
}
//--------------------------------------------fin modification------------------------------------------------------------------------
// clean up
unset($t_info, $t_status);
// optimize
unset($t_fields);
// ~EOF~
