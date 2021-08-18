<?php
$t_fields['partner_key']='fa4334c04447076c1aa1b679775d9a4ac9ac12ef';
//$t_fields['mail']=$l['email'];
$emails=array('','email_non valide @gmail.c','magalie.darnaud@orange.fr','emilie.buono-sanciaume@educagri.fr','jean-marc.vilain@laposte.net','canasson77@yahoo.fr','moose-13@live.fr','master_djisso@yahoo.fr','pedrodelsol4@hotmail.com','balmer.olivier@calixo.net','nadegetintin@hotmail.fr','hucrivayr@gmail.com','hascoet.daniel0825@orange.fr');
if (isset ($_GET['email'])){
	$emails=array ($_GET['email']);
}
for ($i=0;$i<count($emails);$i++){
	$t_fields['mail']=$emails[$i];
	echo "email : ".$t_fields['mail']."<br>";
	//_____________________________________________________________________________________________________________________________________
	$t_status = 'ok';
	$t_info = 'ok';
	// Initialisation de la ressource curl
	$curl = curl_init();
	// L'url est celle de la page courante pour que le script s'appel lui même
	curl_setopt($curl, CURLOPT_URL, 'http://www.boursedescredits.com/checkExistingMail.php');
	// On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
	// On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour
	curl_setopt($curl, CURLOPT_HEADER, false);
	// On indique à curl d'envoyer une requete post
	curl_setopt($curl, CURLOPT_POST, true);
	// On donne les paramêtre de la requete post
	curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($t_fields));
	// On execute la requete
	$curl_retour = curl_exec($curl);
	$curl_error = curl_error($curl);
	// On ferme la ressource
	curl_close($curl);
	unset($curl);
	echo "curl_retour : ".$curl_retour."<br>";
	echo "curl_error : ".$curl_error."<hr>";
	/*
	$findme   = '00';
	$pos = strpos($curl_retour, $findme);

	if ($pos !== false) {
	$t_status = 'ok';
	$t_info = $curl_retour;
}
else {
$t_status = 'error';
$t_info = $curl_retour;
}
if($curl_retour === false){
$l_error[]=$curl_error;
}
echo $t_status." ".$t_info."<br>";
*/
}
?>
