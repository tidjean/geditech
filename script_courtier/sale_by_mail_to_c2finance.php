<?php
ob_start();
$get_ident=$_GET['ident'];
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
$dirname_include=dirname(dirname(__FILE__));
include('../inc/db_sqlprive.inc');
$bdd = $db_sp;
//include($dirname_include.'/inc/connexion.inc.php');
include($dirname_include.'/inc/lib.mailer.inc');
$mail= new Mailer();
$mail->IsHTML(true);
$mail->SetFrom('contact@geditech.com', 'Geditech'); // sender
$mail->AddTo('marcrenaudeaux@gmail.com', 'Marc Renaudeaux'); // recipient
$mail->AddTo('agence@c2-finances.fr','SALAH Nadia');
$mail->setSubject('Nouveau lead de Geditech No : '.$get_ident); // subject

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
WHERE `l4s`.`ident`=".$get_ident;
//echo $sql."<br>";
try{
	$res= $bdd->query($sql);
	$bdd=null;
}
catch(Exception $e){
	$bdd=null;
	die("Érreur sql :<br>$sql<br>".$e->getMessage());
}
$results=array();
while ($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$results[]=$r;
}
if (count($results)==0) die ("le lead ident $get_ident n existte pas");
if (count($results)> 1) die ("le lead $get_ident existe plus d une fois");
//print_r($result);
//echo "<hr>";
foreach ($results[0] as $key => $value){
	if ($value=='no') $results[0][$key]='non';
	if ($value=='yes') $results[0][$key]='oui';
}
extract($results[0]);
$nb_credit_conso=0;
if ($conso_crd!=0) $nb_credit_conso=1;
if ($dep_pens_alim==1 || $dep_pens_alim==2 || $dep_pens_alim==3) $nb_credit_conso=$dep_pens_alim;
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
echo $body."<hr>";

$mail->MsgHTML($body); // body content
if ($mail->Send()) {
	echo "<h1 style='color:blue'>lead $ident envoyé</h1>";
}
else{
	echo "<h1 style='color:red'>une erreur est survenue lors de l'envois";
}
ob_end_flush();
?>
