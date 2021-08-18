<?php
session_start();
$affilie=$_GET['nume'];
$nume=$_GET['nume'];
//session_register
$_SESSION['nume'] = (bool)abs(intval($_GET['nume']))?(int)$_GET['nume']:'mo-rac';
?>
<!doctype html>
<html lang="fr">
<head>
  <title>rachat de credit demande de devis</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <link rel="stylesheet" href="css/theme7.min.css" type="text/css">
  <link rel="stylesheet" href="mobile.css" type="text/css">
  <link rel="stylesheet" href="css/jquery.mobile.structure-1.3.2.min.css" type="text/css">
  <link rel="stylesheet" href="SlickNav/slicknav.css" />
  <link rel="stylesheet" href="css/pays.css" type="text/css">
  <script src="jquery/jquery-1.10.2.js" type="text/javascript"></script>
  <script src="jquery/jquery.mobile-1.3.2.min.js" type="text/javascript"></script>
  <script src="SlickNav/jquery.slicknav.min.js"></script>
  <script type="text/javascript">
  $(function(){
    $('#menu').slicknav({
      prependTo:'#mobileMenu'
    });
  });
  </script>
</head>
<body style="background-color:#FDFEFF;" onLoad="loaded();">
  <div data-role="page" data-theme="a" data-add-back-btn="true" style="background-color:#FDFEFF;">
    <div data-role="header" data-theme="b" style="border:none;">
      <div align="" style="background-color:#FDFEFF;">
        <img src="entete-defisc.png" width="100%" height="110px" title="Defiscalisation PINEL-DUFLOT" alt="Pinel" onClick="window.location='index.php';" style="margin-bottom:-1px\">
        <table cellpadding="0" cellspacing="0" class="bandeau">
          <tr>
            <td class="l"></td>
            <td class="e"></td>
            <td class="c"></td>
            <td class="e"></td>
            <td class="r"></td>
          </tr>
        </table>
      </div>
    </div>
    <ul id="menu" style="display:none">
      <li><a class="slicknav_link" href="accueil.php">Accueil</a></li>
      <li><a class="slicknav_link" href="http://pinel-duflot.geditech.com/">Nos offres</a></li>
      <li><a class="slicknav_link" href="exemple.php">Exemple</a></li>
      <li><a class="slicknav_link" href="mentions_legales.php">Mentions légales</a></li>
    </ul>
    <div data-role="content">
      <div style="overflow:auto">
        <div id="mobileMenu" style="float:right"></div>
        <h1 style='font-size: 22px; margin-top: 14px; color:#87BDD6; '>Accueil <br /><span style="font-size:18px;color:#F58219">Loi Pinel /Duflot</span></h1>
      </div>
      <h1 style='margin-top: -4px; color:#87BDD6; '>Défiscalisation</h1>
      <p>Destiné à ameliorer la loi Duflot, la loi Pinel est effective depuis le 1 er septembre 2014. Elle a pour objectif d'ameliorer la construction de logement en France. Pour cela elle procure des avantages fiscaux aux investisseurs :</p>
      <p style="color:#F58219">Quels sont les avantages ?</p>
      <ul>
        <li>Redution d'impots pour l'acquisition d'un logement neuf (21% sur l'exagone et jusqu'a 32 % en metropole) Plus interssante que la loi Duflot à 18%</li>
        <li>Déduction d'impot sur 6,9 ou 12 ans au lieu de 9</li>
        <li>Possibilité de location a membre de la famille, une nouveauté rapporta a la loi Duflot !</li>
        <li>Totale éxonération au bout de 22 ans de détention</li>
      </ul>
      <p>Beneficiez des avantages fiscaux pour les logements neufs (appartement ou maison) ou ancien réhabilité en défiscalisation, dans des zone géographique ou l'immobilier est insufisiant. Limite de l'investissement a 2 logements /an, limite de l'investissement 300 000 euros </p>
      <h2><center><a href="http://pinel-duflot.geditech.com/" style="color:#FF0000"><span >Découvrez nos offres ! </span></a></center></h2>
    </div>
  </div>
</body>
</html>
