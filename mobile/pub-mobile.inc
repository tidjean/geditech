<?php

$heure_ouverture = 8; //sert ?afficher le script ?partir de 9h et non 8h
$heure_fermeture = 19;//sert ?afficher le script ?partir de 21h
$temps = time();
$heure_actuelle = date('H', $temps);
$jour_actuel = date('w', $temps);
$planning_des_fermetures = array (0,8);//dans ce tableau on s�lectionne les jours de 0 ?6 (lundi au vendredi)
//http://ad.zanox.com/ppc/?39398547C1059410354T
//https://www.awin1.com/cread.php?s=629193&v=7067&q=309624&r=287111


//  if (($planning_des_fermetures == 7) or ($planning_des_fermetures == 8)){
//     $heure_ouverture = 1; //sert ?afficher le script ?partir de 9h et non 8h
//$heure_fermeture = 2;//sert ?afficher le script ?partir de 21h
//}
if ((in_array($jour_actuel, $planning_des_fermetures)) //la fonction in_array() est tr�s importante car elle seul peut chercher des entier
or ($heure_actuelle <= $heure_ouverture)
or ($heure_actuelle >= $heure_fermeture))
{
  $pub="Votre demande est bien enregistree. <br />
  Vous pouvez egalement faire appel a ces organismes :
  <br />
  <br />
  <table width='100%' border='0' cellpadding='0' cellspacing='6'>
 
  <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
  <td width='139' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'><img src='http://www.geditech.com/images/cofidis.gif' align='left' width='120' height='60' border='0' hspace='1' alt='Logo Cofidis 130x68'   > </a></td>
  <td width='' valign='middle' bgcolor='#EFEFEF'><br />
  A partir de 3000 euros avec Cofidis <br />
  <img src='' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'>Regroupez vos credits a la consommation en un seul et reduisez vos mensualites !</a> Sans justificatifs</td>
  <td width='159' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'><br />
  <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
  </tr>
  </table>

  <br><br>
  ";
} else {

  $pub="Votre demande est bien enregistree. <br />
  Vous pouvez egalement faire appel a ces organismes :
  <br />
  <br />
  <table width='100%' border='0' cellpadding='0' cellspacing='6'>
 
  <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
  <td width='139' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'><img src='http://www.geditech.com/images/cofidis.gif' align='left' width='150' height='70' border='0' hspace='1' alt='Logo Cofidis 130x68'   > </a></td>
  <td width='' valign='middle' bgcolor='#EFEFEF'><br />
  A partir de 3000 euros avec Cofidis <br />
  <img src='' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'>Regroupez vos credits a la consommation en un seul et reduisez vos mensualites !</a> Sans justificatifs</td>
  <td width='159' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'><br />
  <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
  </tr>
  </table>

  <br><br>";


}





$pubfonctionnaire=$pub;


$pubgoogle=" Site en relation avec votre recherche de rachat de credit:<br /><br> </td>
</tr>
</table>
<table width='100%' border='0' cellpadding='0' cellspacing='6'>
 
  <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
  <td width='139' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'><img src='http://www.geditech.com/images/cofidis.gif' align='left' width='150' height='70' border='0' hspace='1' alt='Logo Cofidis 130x68'   > </a></td>
  <td width='' valign='middle' bgcolor='#EFEFEF'><br />
  A partir de 3000 euros avec Cofidis <br />
  <img src='' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'>Regroupez vos credits a la consommation en un seul et reduisez vos mensualites !</a> Sans justificatifs</td>
  <td width='159' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'><br />
  <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
  </tr>
  </table><br />
<table width=\"530\" height=\"67\" align=\"left\" cellpadding=\"0\" cellspacing=\"0\" style=\"\">
<tr>
<td height=\"65\" align=\"left\" valign=\"top\"><div align=\"center\">
<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
<tr>
<td width=\"98%\" background=\"filetBg_assoRachatCredit_vert.gif\"><script type=\"text/javascript\"><!--
google_ad_client = \"pub-9379055554418761\";
/* 336x280, date de cr�ation 19/08/08 */
google_ad_slot = \"0230219763\";
google_ad_width = 336;
google_ad_height = 280;
//-->
</script>
<script type=\"text/javascript\" src=\"http://pagead2.googlesyndication.com/pagead/show_ads.js\"></script><br />
<br />
</td>
</tr>
</table>";


$pub_old="Votre demande est bien enregistree. <br />
Vous pouvez egalement faire appel a ces organismes :
<br />
<br />
<table width='100%' border='0' cellpadding='0' cellspacing='6'>


<tr style='border-left:1px solid #333333;'>
<td width='160' height='' bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?39398547C1059410354T'' target='_blank'><img src='http://www.geditech.com/mobile/images/credigo.gif' align='middle' width='120' height='60' border='0' hspace='1' alt='Credit-Go'   > </a></td>

<td width='614' bgcolor='#EFEFEF'>&nbsp;CreditGO Courtier en rachat de credit         </td>

<td width='208' bgcolor='#EFEFEF'>  <a href='http://ad.zanox.com/ppc/?39398547C1059410354T'' target='_blank'> Simulation en ligne &gt;&gt;&gt;</a> </td>

</tr>

</table>

<br><br>
";
?>
