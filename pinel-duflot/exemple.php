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
  <title>
    Exemple de defiscalisation Loi PINEL
  </title>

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

        <img src="entete-defisc.png" width="100%" height="110px" title="Defiscalisation PINEL exemple" alt="Pinel" onClick="window.location='index.php';" style="margin-bottom:-1px\">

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
        <h1 style='font-size: 22px; margin-top: 14px; color:#87BDD6; '>Exemple <span style="font-size:18px;color:#F58219">Défiscalisation loi Pinel</span></h1>
      </div>

      <br><p style="font-size: 13px;color: #FF8000;margin-top: -20px;">  <? //echo $num; ?>Diminuer ses impots, bénéficier d'avantages fiscaux</p>

      <p>1/ Investissement situé à Bordeaux d'un appartement T3 au prix de 200.000 euros.

        200 000 euros x 18 % = 36 000 euros / 9 ans = 4 000 euros /an</p><p>Ce qui represente 4000 euros de déduction d'impots par ans.</p>

        <ul> <li>12 % sur 6 ans </li>
          <li>18 % sur 9 ans </li>
          <li>21 % sur 12 ans </li>
        </ul>
        <p>A l'inverse de la Duflot,  la loi Pinel autorise la location à un ascendant ou à un descendant</p>
        <h2><center><a href="http://pinel-duflot.geditech.com/" style="color:#FF0000"><span >Découvrez nos offres !</span></a></center></h2>
      </div>
    </div>
  </body>
  </html>
