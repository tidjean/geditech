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

  <img src="images/head-mobile-rac1bc.png" width="100%" height="110px" title="Geditech.com" alt="Simulation rachat credit" onClick="window.location='index.php';" style="margin-bottom:-1px\">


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
		 <h1 style='font-size: 22px; margin-top: 14px; color:#00537A; '>Accueil <span style="font-size:18px;color:#F58219">rachat crédit</span></h1>
	 </div>
	 
		<h2>Comparer les offres de rachat de crédits (devis en ligne)</h2>

		<p>Spécialistes du regroupement de dettes, votre demande de rachat crédit, ou de renégociation sera analysée dans les plus brefs delais.</p>

		<p>Quels sont les avantages ?</p>
		<ul>
			<li>L'allongement des annuités, avec des mensualités moins élevées</li>
			<li>La baisse des taux d'intérêts . (tous vos credits regroupés en un)</li>
		</ul>

		<p>Beneficiez d'une tresorerie supplémentaire en plus de votre rachat de pret: Que ce soit pour vos travaux, vos besoins en conso (voitures, dettes perso, machine à lavé ..)</p>
		
		<h2>Les differents taux</h2>
		<ul>
			<li>Taux fixes (Les taux d'interets peuvent etre fixes ou variables, cela est à négocier avec l'intermediaire de banques ) Une periode peut etre fixe, une autre variable ou bien tout fixe ou tout variable.</li>
			<li>Taux variables. le rehaussement des taux, leur fluctuation ainsi que le taux maximal peut etre négocié et defini au moment du contrat .
			Les credits incluant un rachat credit immobilier :</li>
			<ul style="display: inline-block; vertical-align: top">
				<li>La première période du taux nominal, pour la partie rachat immobilier : ( consulter les iobs)</li>
				<li>EURIBOR: l'indice de référence à taux variables des prets immobilier (3 mois moyen mensuel ou un an).</li>
			</ul>
		</ul>

		<p>Les taux, fluctuent par rapport à l'indice de référence. Ils peuvent etre plafonnés, à definir selon les courtiers.</p>

      </div>

    </div>
  </body>

</html>

