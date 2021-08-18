<?php
session_start();
$affilie=$_GET['nume'];
$nume=$_GET['nume'];

//session_register
$_SESSION['nume'] = (bool)abs(intval($_GET['nume']))?(int)$_GET['nume']:'mobi-1Rdcs';

?>
<!doctype html>
<html lang="fr">
<head>

  <title>

    Mentions legales

  </title>

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

  <link rel="stylesheet" href="css/theme7.min.css" type="text/css">


  <link rel="stylesheet" href="mobile.css" type="text/css">

  <link rel="stylesheet" href="css/jquery.mobile.structure-1.3.2.min.css" type="text/css">

  <link rel="stylesheet" href="css/pays.css" type="text/css">

  <script src="jquery/jquery-1.10.2.js" type="text/javascript"></script>

  <script src="jquery/jquery.mobile-1.3.2.min.js" type="text/javascript"></script>

  <script type="text/javascript">
  function loaded() {
    $("#coemp_showhide").css("display","none");

    $("#co-emprunteur").change(function() {
      if ($("#co-emprunteur").val() == "1")
      $("#coemp_showhide").css("display","block");
      else
      $("#coemp_showhide").css("display","none");
    });
  }
  </script>
</head>

<body style="background-color:#FDFEFF;" onload="loaded();">

  <div data-role="page" data-theme="a" data-add-back-btn="true" style="background-color:#FDFEFF;">

    <div data-role="header" data-theme="b" style="border:none;">
      <div align="" style="background-color:#FDFEFF;">

        <img src="images/head-mobile-rac1.png" width="100%" height="81px" title="1rachatdecredits.com" alt="Devis rachat de credit" onClick="window.location='index.php';" style="margin-bottom:-1px\">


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

    <div data-role="content">


      <!--
      <H1 style="font-size: 18px;color: #FF8000;margin-top: 1px;"><center>Simulation</center></H1>
    -->  <h1 style='font-size: 24px; margin-top: 1px; color:#F58219'>Mentions <span style="font-size:18px;">Legales</span></h1>
    <p style="font-size: 13px;color: #FF8000;margin-top: -20px;">  <? //echo $num; ?> Mandataire en opérations de banques</p>

    <p>« Un crédit vous engage et doit être remboursé. Vérifiez vos capacités de remboursement avant de vous engager. »</p>
    <p>Ce site est proposé par la société Geditech, MIOB dont le siege social est situé à  Cenon 33150 au 30 rue de la repblique. Les demandes de rachat de credits sont transmises à des partenaires courtiers de banques qui proposerons aux internautes des devis personnalisés. </p>
    <p>Quelques un de nos partenaires: Partners finances, Solutions credits , Boursesdescredits, rouaix finances.</p>
    <p> Vous pouvez nous contacter par mail a contact@geditech.com <br />Directeur de publication , mr Renaudeaux Tel : 06.79.04.12.18</p>
  </div>
</div>
</body>
</html>
