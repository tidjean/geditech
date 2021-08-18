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

   rachat de credit demande de devis  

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

  <img src="images/head-mobile-rac1bc.png" width="100%" height="110px" title="Geditech MIOB" alt="MIOB mentions legales" onClick="window.location='index.php';" style="margin-bottom:-1px\">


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
			<li><a class="slicknav_link" href="formulairemobile.php">Devis</a></li>
			<li><a class="slicknav_link" href="exemple.php">Exemple</a></li>
			<li><a class="slicknav_link" href="mentions_legales.php">Mentions légales</a></li>
		</ul>
      <div data-role="content">
		 <div style="overflow:auto">
			 <div id="mobileMenu" style="float:right"></div>
			 <h1 style='font-size: 22px; margin-top: 14px; color:#00537A; '>Mentions légales</h1>
		 </div>
		 
		 <br><p style="font-size: 13px;color: #FF8000;margin-top: -20px;">  <? //echo $num; ?> Comment ils ont réduit leurs mensualités.</p>

			<p>Rachatdecredit.org est un site de la société Geditech<br />
			<p>Mandataire Intermediaire en Operation de Banques inscrit au Registre des intermédiaires en assurance ORIAS sous le numéro d’immatriculation 13004068.<br />
			<p>Directeur de publication : Mr Renaudeaux marc</p>
			<p>Contact a marcrenaudeaux@gmail.com<br />
			<p>30 rue de la republique<br />
			<p>33150 Cenon</p>

      </div>

    </div>
  </body>

</html>

