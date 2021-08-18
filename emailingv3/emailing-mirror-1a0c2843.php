<?php
include ('./inc/parse_url_to_uuid.php');
$uuid=uuid();
$stop='';
$_GET['email']=urldecode($_GET['email']);
if (isset($_GET['email']) and !empty($_GET['email']) and (bool)filter_var($_GET['email'], FILTER_VALIDATE_EMAIL)) {
$stop=sprintf('<br /><font size="2">Conformément à l\'article 34 de la loi n°78-17 du 6 janvier 1978 relative à l\'informatique, aux fichiers et aux libertés, vous disposez d\'un droit d\'accès et de modification aux informations vous concernant. Si vous ne souhaitez plus recevoir de messages <a href="http://%s/stop-%s?email=%s" target="_blank"><strong>cliquez ici</strong></a></font>', $_SERVER['HTTP_HOST'], $uuid ,$_GET['email']);
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
<head>
<title></title>
<meta name="robots" content="none" />
<meta name="Language" content="fr" />
<meta http-equiv="ImageToolbar" content="No" />
<meta http-equiv="X-UA-Compatible" content="IE=EmulateIE7" />
<meta http-equiv="Content-Script-Type" content="text/javascript" />
<meta http-equiv="Content-Style-Type" content="text/css" />
<meta http-equiv="Content-Language" content="fr" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta http-equiv="Pragma" content="no-cache" />
</head>
<body style="text-align:center">
<div>
<center>
<center>
<table id="pour-contenu" width="640" class="tablewidth" border="0" cellpadding="0" cellspacing="0" align="center" style="font-family: Arial, Geneva, sans-serif; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
	<tr>
		<td bgcolor="#c6c7c8" width="640" height="38" colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;"><p style="font-family: Verdana, Geneva, sans-serif; font-size: 12px; color: #fefefe; text-align: center; margin: 0; padding: 5px 20px 0px 20px;" align="center">Si vous ne visualisez pas cet email correctement, <a href="##" style="color: #fefefe; text-decoration: underline;">cliquez ici</a> pour voir la version en ligne</p></td>
	</tr>
	<tr>
		<td colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
			<span id="imgswitch1"><img src="http://crdi06.net/GEmoneybank/k/1607_2/img/ge.jpg" width="640" height="75" class="not-on-mobile" alt="GE Money Bank" style="display: block; outline: none; -ms-interpolation-mode: bicubic; border: none;"></a></span>
</td>
	</tr>
	<tr>
		<td width="640" colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;"><p style="font-family: Verdana, Geneva, sans-serif; font-size: 23px; color: #3a72b8; text-align: left; margin: 0; padding: 15px 0px 15px 27px;" align="center">Envie de nouveaux projets ?<br>
Regroupez vos crédits !</p></td>
	</tr>
	<tr>
		<td colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
			<span id="imgswitch2"><img src="http://crdi06.net/GEmoneybank/k/1607_2/img/vert.png" width="640" height="58" class="not-on-mobile" alt="" style="display: block; outline: none; -ms-interpolation-mode: bicubic; border: none;"></a></span>
</td>
	</tr>
	<tr>
		<td width="640" colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;"><p style="font-family: Verdana, Geneva, sans-serif; font-size: 15px; color: #3a72b8; text-align: left; margin: 0; padding: 10px 20px;" align="center">Vos prêts actuels et vos nouveaux besoins en 1 seul prêt avec GE Money Bank</p></td>
	</tr>
	<tr>
		<td class="not-on-mobile" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
			<img src="http://crdi06.net/GEmoneybank/k/1607_2/img/gens.jpg" width="229" height="200" class="not-on-mobile" alt="" style="display: block; outline: none; -ms-interpolation-mode: bicubic; border: none;">
</td>
		<td bgcolor="#e5eefe" width="411" height="162" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
<p style="font-family: Verdana, Geneva, sans-serif; font-size: 12px; color: #3a72b8; text-align: left; margin: 0; padding: 5px 10px 0px 20px;" align="center"><b><strong>Carole et Thierry, 44 et 45 ans sont propriétaires à Nantes.
Ils disposent de 3 550 € de revenus, et remboursent 1 638,38 € pour leurs crédits</strong></b><br>
<br>
</p>
		  <p style="font-family: Verdana, Geneva, sans-serif; font-size: 11px; color: #545454; text-align: left; margin: 0; padding: 0px 10px 5px 20px;" align="center">"Nous   remboursons les mensualités de notre crédit immobillier et plusieurs   prêts à la consommation et il nous est impossible d’envisager   aujourd’hui la rénovation pourtant indispensable de notre système de   chauffage...<br>
		    <br>
	      <b><strong>La solution de rachat de crédits GE Money Bank va nous<br>
permettre d’effectuer ces travaux et réaliser des économies
sur notre facture énergétique.”</strong></b></p>
</td>
	</tr>
	<tr>
		<td colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
			<span id="imgswitch3"><img src="http://crdi06.net/GEmoneybank/k/1607_2/img/visuel.jpg" width="640" height="366" class="not-on-mobile" alt="" style="display: block; outline: none; -ms-interpolation-mode: bicubic; border: none;"></a></span>
</td>
	</tr>
	<tr>
		<td width="640" colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;"><p style="font-family: Verdana, Geneva, sans-serif; font-size: 15px; color: #f8a046; text-align: center; margin: 0; padding: 15px 20px;" align="center">Un crédit vous engage et doit être remboursé. <br>
Vérifiez vos capacités de remboursement avant de vous engager.</p></td>
	</tr>
	<tr>
		<td colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
			<span id="imgswitch4"><img src="http://crdi06.net/GEmoneybank/k/1607_2/img/comprendre.jpg" width="640" height="132" class="not-on-mobile" alt="" style="display: block; outline: none; -ms-interpolation-mode: bicubic; border: none;"></a></span>
</td>
	</tr>
    <tr>
		<td colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
        	<table id="etude" width="640" class="tablewidth" border="0" cellpadding="0" cellspacing="0" align="center" style="font-family: Arial, Geneva, sans-serif; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
            	<tr>
                	<td style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
			<span id="imgswitch5"><a href="http://clk.tradedoubler.com/click?p=55606&amp;a=1363241&amp;g=23221334" style="color: #01abe0; text-decoration: none;"><img src="http://crdi06.net/GEmoneybank/k/1607_2/img/cta-smart.jpg" width="264" height="224" class="not-on-mobile" alt="DEMANDER UNE ETUDE GRATUITE via smartphone" style="display: block; outline: none; -ms-interpolation-mode: bicubic; border: none;"></a></span>
					</td>
                    <td class="not-on-mobile" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
			<a href="http://clk.tradedoubler.com/click?p=55606&amp;a=1363241&amp;g=21726148" style="color: #01abe0; text-decoration: none;"><img src="http://crdi06.net/GEmoneybank/k/1607_2/img/cta-ordi.jpg" width="376" height="224" class="not-on-mobile" alt="DEMANDER UNE ETUDE GRATUITE via ordinateur" style="display: block; outline: none; -ms-interpolation-mode: bicubic; border: none;"></a></span>
					</td>
				</tr>
            </table>
    	</td>
	<tr>
		<td width="640" colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;"><p style="font-family: Verdana, Geneva, sans-serif; font-size: 11px; color: #8e8785; text-align: left; margin: 0; padding: 10px 20px;" align="center">Vous pouvez vous opposer, sans frais, à l'utilisation de vos données personnelles à des fins de prospection en nous contactant soit par téléphone au 01 58 13 33 30, soit par courrier :
            <br>
      GE Money Bank - 20, Avenue André Prothin - API 24E1 - 92063 Paris La Défense Cedex<br>
      <br>
		</p></td>
	</tr>
	<tr>
		<td colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
			<span id="imgswitch6"><img src="http://crdi06.net/GEmoneybank/k/1607_2/img/logo.png" width="640" height="90" class="not-on-mobile" alt="" style="display: block; outline: none; -ms-interpolation-mode: bicubic; border: none;"></a></span>
</td>
	</tr>
	<tr>
		<td bgcolor="#c7c7c9" width="640" colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
<p class="mentions" style="font-family: Verdana, Geneva, sans-serif; font-size: 11px; color: #000000; text-align: left; margin: 0; padding: 8px;" align="center">Dans   l'exemple financier de cette page, il s'agit d'une opération de   regroupement de crédits sous la forme d'un crédit hypothécaire à taux   fixe soumis aux articles L.313 et suivants du code de la consommation,   d'un montant de
134 889,74 € et d'une durée de 12 ans. Le taux effectif global (TEG) est   de 3,57 % pour un coût total de</br> 30 236,58 €. Le coût total et le TEG   sont calculés frais de dossiers et d'actes inclus, hors assurance   emprunteur facultative.<br>
L'emprunteur dispose d'un délai de réflexion de 10   jours à réception de l'offre. Si la vente est subordonnée à l'obtention   d'un prêt et que celui-ci n'est pas obtenu, le vendeur doit rembourser   les sommes versées.<br>
<br>
Les conditions et taux de l'exemple financier sont applicables au 01/07/2016, susceptibles d'évolution et sous réserve des prises de garantie demandées. <br>
<br>
Le regroupement de crédits suppose un allongement de   la durée de remboursement des crédits et majore le coût total de   ceux-ci.<br>
<br>
Crédit accordé sous réserve d'étude et d'acceptation du dossier par le prêteur, GE Money Bank,<br>
SCA au capital de 594 078 024 Euros, 784 393 340 RCS Nanterre. Tour Europlaza- 92063 Paris La Défense Cedex. Intermédiaire en assurance immatriculé sous le numéro 07 023 998 (www.orias.fr).</p>
      </td>
	</tr>
	<tr>
		<td bgcolor="#c7c7c9" width="640" colspan="2" style="border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;"><p style="font-family: Verdana, Geneva, sans-serif; font-size: 12px; color: #7b7b7d; text-align: center; margin: 0; padding: 10px 20px;" align="center"><a href="##" style="color: #7b7b7d; text-decoration: underline;">Cliquez ici</a> pour vous désabonner et ne plus recevoir de communication de notre part.</p></td>
	</tr>
</table>
<img src="http://impfr.tradedoubler.com/imp?type(img)g(23221334)a(1363241)" height="1" width="1">
</center><?php echo $stop; ?>
</center>
</div>
</body>
</html>
