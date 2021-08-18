<?php
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
$dirname_include=dirname(dirname(dirname(__FILE__)));
include($dirname_include.'/inc/connexion.inc.php');
include($dirname_include.'/inc/lib.mailer.inc');
extract($_POST);
$return=array();
$return['error']=false;
$return['msg']="";
$email_to_send=$email;
//$email_to_send='dupebe.arnaud@gmail.com';
$sql="SELECT
	`l4s`.`id`,
	`l4s`.`ident`,
	`l4s`.`e_nom`,
	`l4s`.`e_prenom`,
	`l4s`.`e_dob`,
	`l4s`.`e_profession`,
	`l4s`.`e_anciennete`,
	`l4s`.`e_contrat`,
	`l4s`.`e_revenus`,
	`l4s`.`c_nom`,
	`l4s`.`c_prenom`,
	`l4s`.`c_dob`,
	`l4s`.`c_profession`,
	`l4s`.`c_anciennete`,
	`l4s`.`c_contrat`,
	`l4s`.`c_revenus`,
	`l4s`.`adresse`,
	`l4s`.`cp`,
	`l4s`.`ville`,
	`l4s`.`tel_gsm`,
	`l4s`.`tel_fix`,
	`l4s`.`email`,
	`l4s`.`etat_civil`,
	`l4s`.`nb_enf`,
	`l4s`.`age_enf`,
	`l4s`.`rev_fonciers`,
	`l4s`.`rev_caf`,
	`l4s`.`rev_apl`,
	`l4s`.`rev_pens_alim`,
	`l4s`.`rev_autre`,
	`l4s`.`rev_autre_nature`,
	`l4s`.`logement`,
	`l4s`.`valeur_immo`,
	`l4s`.`loyer`,
	`l4s`.`dep_pens_alim`,
	`l4s`.`immo_crd`,
	`l4s`.`immo_mens`,
	`l4s`.`conso_crd`,
	`l4s`.`conso_mens`,
	`l4s`.`dettes_banque`,
	`l4s`.`dettes_autres`,
	`l4s`.`dettes_nature`,
	`l4s`.`tresorerie`,
	`l4s`.`rac_effectue`,
	`l4s`.`ficp`,
	`l4s`.`ib`,
	`l4s`.`commentaires`,
	`l4s`.`ip`,
	`l4s`.`site_provenance`,
	`l4s`.`date`,
	`l4s`.`created_on`
FROM `sc_leads_4sale` `l4s`
WHERE `l4s`.`ident`=".$ident;
try{
	$res= $bdd->query($sql);
}
catch(Exception $e){
	$bdd=null;
	$return['error']=true;
	$return['msg']= "Erreur sql : ".$e->getMessage();
	echo json_encode($return);
	exit();
}
$results=array();
while ($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$results[]=$r;
}
foreach ($results[0] as $key => $value){
	if ($value=='no') $results[0][$key]='non';
	if ($value=='yes') $results[0][$key]='oui';
}
extract($results[0]);
$nb_credit_conso=0;
if ($conso_crd!=0){ 
	$nb_credit_conso=1;
}
if ($dep_pens_alim==1 || $dep_pens_alim==2 || $dep_pens_alim==3) $nb_credit_conso=$dep_pens_alim;
//echo $conso_crd." ".$dep_pens_alim." ".$nb_credit_conso."<hr>";
$export_cib=0;
$email_name_cib='CIB';
if ($email_name==$email_name_cib){
	$r=$results[0];
	$r['nb_credit_conso']=$nb_credit_conso;
	$r['dettes_totales']=(int)$r['dettes_banque']+(int)$r['dettes_autres'];
	$r['autre_revenu_total']=(int)$r['rev_fonciers']+(int)$r['rev_caf']+(int)$r['rev_apl']+(int)$r['rev_pens_alim']+(int)$r['rev_autre'];
	$r['rien']='';
	$r['e_nom']=strtoupper($r['e_nom']);
	$r['c_nom']=strtoupper($r['c_nom']);
	$r['e_prenom']=ucfirst($r['e_prenom']);
	$r['c_prenom']=ucfirst($r['c_prenom']);
	
	
	foreach($r as $key => $value){
		if (is_null($value)) $r[$key]='';
	}
	$entete="Vide;Vide;Vide;Vide";
	$values=";;;";
	$field_cib_to_geditech=array();
	$field_cib_to_geditech['Civilité Emprunteur']='rien';
	$field_cib_to_geditech['NOM_EMPRUNTEUR']='e_nom';
	$field_cib_to_geditech['Civilite co-emp']='rien';
	$field_cib_to_geditech['NOM_COEMPRUNTEUR']='c_nom';
	$field_cib_to_geditech['PRENOM_EMPRUNTEUR']='e_prenom';
	$field_cib_to_geditech['PRENOM_COEMPRUNTEUR']='c_prenom';
	$field_cib_to_geditech['DAT_NAISS_EMP']='e_dob';
	$field_cib_to_geditech['DAT_NAISS_COEMP']='c_dob';
	$field_cib_to_geditech['TEL_EMPRUNTEUR']='tel_gsm';
	$field_cib_to_geditech['TEL_COEMPRUNTEUR']='tel_fix';
	$field_cib_to_geditech['MAIL_EMPRUNTEUR']='email';
	$field_cib_to_geditech['MAIL_COEMPRUNTEUR']='rien';
	$field_cib_to_geditech['Total mensualité Immo']='immo_mens';
	$field_cib_to_geditech['RESTANT_IMMO']='immo_crd';
	$field_cib_to_geditech['CRD_IMMO']='rien';
	$field_cib_to_geditech['MENS_CONSO']='conso_mens';
	$field_cib_to_geditech['RESTANT_CONSO']='conso_crd';
	$field_cib_to_geditech['NB_CONSO']='nb_credit_conso';
	$field_cib_to_geditech['MONTANT_DETTES']='dettes_totales';
	$field_cib_to_geditech['MONTANT_TRESO']='tresorerie';
	$field_cib_to_geditech['SITUATION_EMPRUNTEUR_LOGEMENT']='logement';
	$field_cib_to_geditech['LOYER TC']='loyer';
	$field_cib_to_geditech['ADRESSE 1']='adresse';
	$field_cib_to_geditech['ADRESSE 2']='rien';
	$field_cib_to_geditech['CODE_POSTAL']='cp';
	$field_cib_to_geditech['VILLE_EMPRUNTEUR']='ville';
	$field_cib_to_geditech['CATPROFEMP']='rien';
	$field_cib_to_geditech['CATPROFCOEMP']='rien';
	$field_cib_to_geditech['EMPRUNTEUR Contrat travail']='e_contrat';
	$field_cib_to_geditech['COEMPRUNTEUR Contrat de travail']='c_contrat';
	$field_cib_to_geditech['REVENUMENSUEL empr']='e_revenus';
	$field_cib_to_geditech['REVENUMENSUEL Coemprunt']='c_revenus';
	$field_cib_to_geditech['Vide']='rien';
	$field_cib_to_geditech['VALEUR_BIEN']='valeur_immo';
	$field_cib_to_geditech['NOMBRE_ENFANT']='nb_enf';
	$field_cib_to_geditech['AGES_DES_ENFANTS']='age_enf';
	$field_cib_to_geditech['AUTREREVENU1']='autre_revenu_total';
	$field_cib_to_geditech['AUTREREVENU2']='rien';
	
	$values=";;;";
	foreach ($field_cib_to_geditech as $key=> $key_geditech){
		$entete.=";".$key;
		$values.=";".$r[$key_geditech];
	}
	$entete=$entete.PHP_EOL;
	$values=$values.PHP_EOL;
	$file_content="";
	$datetime = new DateTime();
	$hour=date('G');
	if ($hour>=15){
		$version=1;
		$datetime = new DateTime('tomorrow');
	}
	else if ($hour<7){
		$version=1;
	}
	else{
		$version=2;
	}
	$date=$datetime->format('Y_m_d');
	$file_date=$date."_".$version;
	$file_name=$dirname_include."/apps/email_attach_file/geditech_".$file_date.".csv";
	if (!file_exists($file_name))
		$file_content.= iconv("UTF-8", "Windows-1252",$entete);
	$file_content.=iconv("UTF-8", "Windows-1252",$values);
	set_error_handler(
		create_function(
			'$severity, $message, $file, $line',
			'throw new ErrorException($message, $severity, $severity, $file, $line);'
		)
	);
	try {
		file_put_contents($file_name, $file_content,FILE_APPEND | LOCK_EX);
		$return['msg'].="Lead $ident rajouté au fichier";
		$date=date ('Y-m-d H:i:s');
		$note="csv genere pour $email_name à $date";
		$export_cib=1;
	}
	catch (Exception $e) {
		$bdd = null;
		$return['error']=true;
		$return['msg'].="Une erreur est survenue lors de la création du fichier $file_name.<br>Erreur : ".$e->getMessage();
		echo json_encode($return);
		exit;
	}
	restore_error_handler();
}
else{
	$mail= new Mailer();
	$mail->SetFrom('contact@geditech.com', 'Geditech'); // sender
	$mail->AddTo($email_to_send); // recipient
	$mail->AddBCC('marcrenaudeaux@gmail.com');
	$mail->setSubject('Nouveau lead de Geditech No : '.$ident); // subject
	$body='<table style="width:1200px;border-collapse: collapse;">
		<tr><td><strong>Emprunteur(s)</strong></td></tr>
		<tr><td style="border:2px solid black;">
			<table style="width:100%;border-collapse: collapse;">
			<tr style="vertical-align: text-top;">
				<td style="width:20%; font-weight:bold; font-style:italic; ">
				  - Emprunteur :
					<br />
				   - Né(e) le :
					<br />
				   - Profession :
					<br />
				  - Contrat :
					<br />
				  - Anciennete :
					<br />
				  - Salaire :
				</td>
				  <td style="width:30%;">
					'.$e_nom.' '.$e_prenom.'
					<br />
					'.$e_dob.'
					<br />
					'.$e_profession.'
					<br />
					'.$e_contrat.'
					<br />
					'.$e_anciennete.'
					<br />
					'.$e_revenus.' &euro;
				</td>
				<td style="width:20%; font-weight:bold; font-style:italic;">
					- Co-emprunteur :
					<br />
					- Né(e) le :
					<br />
					- Profession :
					<br />
					- Contrat :
					<br />
					- Anciennete :
					<br />
					- Salaire :
				</td>
				<td style="width:30%">
					'.$c_nom.' '.$c_prenom.'
					<br />
					'.$c_dob.'
					<br />
					'.$c_profession.'
					<br />
					'.$c_contrat.'
					<br />
					'.$c_anciennete.'
					<br />
					'.$c_revenus.' &euro;
				</td>
			</tr>
			</table>
	</td></tr>
	<tr><td><strong>Coordonnées</strong></td></tr>
		<tr><td style="border:2px solid black;">
			<table style="width:100%;border-collapse: collapse;">
			<tr style="vertical-align: text-top;">
				<td style="width:20%; font-weight:bold; font-style:italic">
					- Adresse postale :
					<br />
					- Code postal, ville :
				</td>
				 <td style="width:auto">
					'.$adresse.'
					<br />
					'.$cp.' '.$ville.'
				</td>
				<td style="width:20%; font-weight:bold; font-style:italic;">
					- Téléphone(s) :
					<br />
					- E-mail :
				</td>
				 <td style="width:30%">
					'.$tel_gsm.'  (<em>mob</em>) ;  '.$tel_fix.' (<em>fix</em>)
					<br />
					'.$email.'
				</td>
			</tr>
		</table>
	</td></tr>
	<tr><td><strong>Situation familiale et logement</strong></td></tr>
	<tr><td style="border:2px solid black;">
		<table style="width:100%;border-collapse: collapse;">
			<tr style="vertical-align: text-top;">
				<td style="width:20%; font-weight:bold; font-style:italic">
					- Etat civil :
					<br />
					- Nombre enfants :
					<br />
					- Age enfants :
				</td>
				<td style="width:30%">
					'.$etat_civil.'
					<br />
					'.$nb_enf.'
					<br />
					'.$age_enf.'
				</td>
				<td style="width:20%; font-weight:bold; font-style:italic;">
					- Logement :
					<br />
					- Loyer :
					<br />
					- Valeur immobilierre :
				</td>
				<td style="width:30%">
					'.$logement.'
					<br />
					'.$loyer.' &euro;
					<br />
					'.$valeur_immo.' &euro;
				</td>
			</tr>
		</table>
	</td></tr>
	<tr><td><strong>Revenus et dépenses</strong></td></tr>
		<tr><td style="border:2px solid black;">
		<table style="width:100%;border-collapse: collapse;">
			<tr style="vertical-align: text-top;">
				<td style="width:20%; font-weight:bold; font-style:italic">
					- Revenus fonciers :
					<br />
					- CAF :
					<br />
					- APL :
				</td>
				<td style="width:30%">
					'.$rev_fonciers.' &euro;
					<br />
					'.$rev_caf.' &euro;
					<br />
					'.$rev_apl.' &euro;
				</td>
				<td style="width:20%; font-weight:bold; font-style:italic;">
					- Autres revenus :
					<br />
					- Nature autres revenus :
				</td>
				<td style="width:30%">
					'.$rev_autre.' &euro;
					<br />
					'.$rev_autre_nature.'
				</td>
			</tr>
		</table>
	</td></tr>
		<tr><td><strong>Crédits et prêts en cours</strong></td></tr>
		<tr><td style="border:2px solid black;">
			<table style="width:100%;border-collapse: collapse;">
			<tr style="vertical-align: text-top;">
				<td style="width:20%; font-weight:bold; font-style:italic">
					<u>Crédit(s) consommation</u>
					<br />
					- CRD :
					<br />
					- Mensualités :
					<br />
					- Nombre de credits conso :
				</td>
				<td style="width:30%">
					<br />
					'.$conso_crd.' &euro;
					<br />
					'.$conso_mens.' &euro;
					<br />
					'.$nb_credit_conso.'
				</td>
				<td style="width:20%; font-weight:bold; font-style:italic;">
					<u>Prêt(s) immobilier(s)</u>
					<br />
					- CRD :
					<br />
					- Mensualités :
				</td>
				<td style="width:30%">
					<br />
					'.$immo_crd.' &euro;
					<br />
					'.$immo_mens.' &euro;
				</td>
			</tr>
			<tr style="border-top:1px solid white">
				<td style="width:20%; font-weight:bold; font-style:italic">
					- Autres dettes :
					<br />
					- Trésorerie :
				</td>
				<td style="width:auto" colspan="3">
					(<em>découvert</em>) '.$dettes_banque.'  &euro; ; (<em> '.$dettes_nature.'</em>)  '.$dettes_autres.' &euro;
					<br />
					'.$tresorerie.' &euro;
				</td>
			</tr>
		</table>
	</td></tr>
	<tr><td><strong>Infos complémentaires</strong></td></tr>
		<tr><td style="border:2px solid black;">
			<table style="width:100%;border-collapse: collapse;">
			<tr style="vertical-align: text-top;">
				<td style="width:20%">
					<strong><em>- RAC effectue :</em></strong> '.$rac_effectue.'
				</td>
				<td style="width:20%">
					<strong><em>- FICP :</em></strong> '.$ficp.'
				</td>
				<td style="width:auto">
					<strong><em>- interdit bancaire :</em></strong> '.$ib.'
				</td>
			</tr>
			<tr style="border-top:1px solid white">
				<td colspan="3">
					<strong><em>- Commentaires :</em></strong> '.$commentaires.'
				</td>
			</tr>
			</table>
		</td></tr>
	</table>';
	$mail->IsHTML(true);
	$mail->MsgHTML($body); // body content
	if ($mail->Send()) {
		$return['msg']="Le lead $ident a été envoyé à $email_name";
		$date=date ('Y-m-d H:i:s');
		$note="Demande envoyée à $email_name le $date";
	}
	else{
		$bdd = null;
		$return['error']=true;
		$return['msg']= "Une erreur c'est produite lors de l'envoi du mail";
		echo json_encode($return);
		exit;
	}
}
$query="UPDATE `sc_relance` SET `envoye_a`=CONCAT(:envoye_a,',',envoye_a), `notes` = CONCAT( notes, '\n', :note ) WHERE ident = :ident";
$sql= $bdd->prepare($query);
$array=array('ident' => $ident, 'envoye_a' => $email_name, 'note' => $note);
try{
	$sql->execute($array);
	$bdd=null;
	$return['msg'].="<br>Les Notes ont été mises à jour";
}
catch (Exception $e){
	$bdd = null;
	$return['error']=true;
	$return['msg'].="Une erreur est survenue lors de la mise à jour du champ note.<br>Erreur sql : ".$e->getMessage();
	echo json_encode($return);
	exit;
}
$bdd = null;
echo json_encode($return);
?>