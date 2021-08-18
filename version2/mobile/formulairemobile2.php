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

   rachat de credit devis 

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
			function loaded() {
				$("#coemp_showhide").css("display","none");
				
				$("#co-emprunteur").change(function() {
					if ($("#co-emprunteur").val() == "1")
						$("#coemp_showhide").css("display","block");
					else
						$("#coemp_showhide").css("display","none");
				});
				
				$(function(){
					$('#menu').slicknav({
							prependTo:'#mobileMenu'
					});
				});
			}
			$(document).on("pageinit", "#pageID", function () {
				var selectID = "#" + $("select", this)[6].id + "-dialog";
				//alert(pos.top);
				$(document).on("pageinit", selectID, function () {
					var height = ($.mobile.getScreenHeight()/2);
					height=height+25;
					$(".ui-content", this).css({
						height: height
					});
				});
			});
			/*$(document).on("change", selectID, function () {
				var selectID = "#" + $("select", this)[4].id + "-dialog";
				var pos = $(selectID).offset();
				alert(pos.top);
				$(document).scrollTop(pos.top);
			});*/
			$(document).on("pageinit", "#pageID", function () {
				var selectID = "#" + $("select", this)[6].id + "-dialog";
				$(document).on("pageinit", selectID, function () {
					var height = ($.mobile.getScreenHeight()/2);
					height=height+25;
					$(".ui-content", this).css({
						height: height
					});
				});
			});
		</script>
  </head>

  <body style="background-color:#FDFEFF;" onLoad="loaded();">

    <div data-role="page" data-theme="a" data-add-back-btn="true" style="background-color:#FDFEFF;" id="pageID">

      <div data-role="header" data-theme="b" style="border:none;">
	  <div align="" style="background-color:#FDFEFF;">

  <img src="images/head-mobile-rac1bc.png" width="100%" height="110px" title="Geditech.com" alt="Devis rachat de crédit" onClick="window.location='index.php';" style="margin-bottom:-1px\">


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
	<!--
	<H1 style="font-size: 18px;color: #FF8000;margin-top: 1px;"><center>Simulation</center></H1>
-->  
	 <div style="overflow:auto">
		 <div id="mobileMenu" style="float:right"></div>
		 <h1 style='font-size: 22px; margin-top: 14px; color:#00537A; '>Devis <span style="font-size:18px;color:#F58219">rachat crédit</span></h1>
	 </div>
	 <br><p style="font-size: 13px;color: #FF8000;margin-top: -20px;">  <? //echo $num; ?> Diminuer ses mensualités / optenir une tresorerie</p>


        <form action="sendmobile.php" data-ajax="false" method="post" id="contactForm"

        name="contactForm">
        
           <h3>

            Votre situation personnelle

          </h3>


	  <label class="select" style="margin-top:-18px;"> Logement</label>

          <select data-native-menu="false" id="destination" name="iam">

         
		    <option value="Locataire">
            Locataire
          </option> 
         <option value="Proprietaire">
            Proprietaire
          </option>
           <option value="Heberge">
            Hébergé
          </option>
		  

          </select> 
          
          	<label for='loyer'>Loyer Cc €</label> 

			<input type="text" id="salaire" name="montant_loyer" />

		  <label class="select">Regime matrimonial</label> 

		  <select data-native-menu="false" id="situation" name="famille">

            
			
			<option value="Marie">
				Marié(e)
			</option>
			
			<option value="Union libre">
				Union libre
			</option>
			
			<option value="divorce(e)">
				Divorcé(e)
			</option>
            
            <option value="Celibataire">
				Célibataire
			</option>
			
			<option value="Veuf">
				Veuf(ve)
			</option>

          </select> 

		  <label>Enfants de moins de 18 ans</label>

          <select data-native-menu="false" id="enfant" name="nombre">

            <option value="0">

              Aucun

            </option>

            <option value="1">

              Un

            </option>

            <option value="2">

              Deux

            </option>

            <option value="3">

              Trois ou plus

            </option>

          </select> 

		  <label class="select">Votre âge</label>

<input type="date" name="annee_naissance_emprunteur" >

        

     <h3>

            Les crédits en cours

          </h3>

		

			<label for='credit-conso-rachat'>Total crédits consommation à racheter*</label> 

			<input type="text" id="rac-conso" name="cap_conso" required>

			<label for='revenus'>Mensualités des crédits consommation €</label> 

			<input type="text" id="revenus" name="mes_conso" >
 
            
            
    
		  <label for='montant'>Total crédit(s) immobilier €</label> 	

            <input id="montant2" name="cap_immo" type="text"> 
            	  <label for='montant'>Mensualités crédit immobilier €</label> 

            <input id="montant" name="mes_immo" type="text"> 
          
            
	  <label for='credit-conso-rachat'>Trésorerie supplémentaire souhaités €</label> 
              
              <input type="text" id="tresoreire" name="mon_souh" />

		  <label class="select">Fiché à la banque de France ?</label>

          <select data-native-menu="false" id="delai" name="banque">
             
               <option value="non">
           Non
          </option>
            <option value="oui">
            Oui
          </option>

          </select> 
	       

		  <h3>

          Vos coordonnées

		  </h3>  
			
		  <fieldset data-role="controlgroup" data-type="horizontal" data-mini="true">

            <legend>Civilité</legend> 

				<input name="cemp" id="radio-choice-d" value="madame" type="radio" checked="checked"> <label for="radio-choice-d">Madame</label>

				<input name="cemp" id="radio-choice-e" value="" type="radio"> <label for="radio-choice-e">Monsieur</label>

          </fieldset>

			  <label for="nom">Nom*</label> 

			  <input id="nom" name="nom" type="text" required> 

			  <label for="prenom">Prénom*</label> 

			  <input id="prenom" name="prenom" type="text" required> 

			  <label for="tel">Tél*</label> 

			  <input id="tel" name="telephone" type="text"  required> 
<!--
              pattern="^((\+\d{1,3}(-| )?\(?\d\)?(-| )?\d{1,5})|(\(?\d{2,6}\)?))(-| )?(\d{3,4})(-| )?(\d{4})(( x| ext)\d{1,5}){0,1}$"
-->

			  <label for="email">Mail*</label> 

			  <input id="email" name="email" type="text" required>

			  <label for="cp">Adresse*</label> 

			  <input id="adresse" name="adresse" type="text" required> 

			  <label for="cp">Code Postal*</label> 

			  <input id="cp" name="codepostal" type="text" required> 

			  <label for="ville">Ville</label> 

			  <input id="ville" name="ville" type="text">
<!--

          <ul>

            <li class="special">

              <label for="last">Pays</label> <input type="text" name="last" value="" id="last"/>

            </li>

          </ul>
-->



          <h3>

            Situation professionnelle

          </h3>

		  <label class="select">Contrat de travail*</label>

          <select data-native-menu="false" id="metier" name="travail" label="Contrat de travail" required>

            
          <option value="CDI">CDI</option>
          <option value="Fonctionnaire">Fonctionnaire</option>
          <option value="retraite">Retraite</option>
          <option value="CDD">CDD</option>
          <option value="Autre">Autre</option>
          <option value="Interim">Intérim</option>
          <option value="etudiant">Etudiant</option>
          <option value="sans emploi">Sans emploi</option>
          </select> 

			<label for='salaire'>Votre salaire mensuel €*</label> 

			<input type="text" id="salaire" name="salaire"  required>

			<label for='revenus'>Revenus complémentaire €</label> 

			<input type="text" id="revenus" name="autre" />
            
 <label class="select">Co emprunteur</label>
        <select data-native-menu="false" id="co-emprunteur" name="co-emprunteur">

              <option value="0" selected>Non</option>
              <option value="1">Oui</option>
              </select>
	<div id="coemp_showhide">
	<label for='salaire'>Ses revenus mensuels €</label> 
    <input type="text" id="revenus2" name="salaire_co"/>
     <label class="select">Son contrat de travail</label>

          <select data-native-menu="false" id="metier2" name="travail_co">

          <!--<option value="0" selected></option>-->
          <option value="CDI">CDI</option>
          <option value="Fonctionnaire">Fonctionnaire</option>
          <option value="retraite">Retraite</option>
          <option value="CDD">CDD</option>
          <option value="Autre">Autre</option>
          <option value="Interim">Intérim</option>
          <option value="etudiant">Etudiant</option>
          <option value="sans emploi">Sans emploi</option>

          </select>
          
           <input type="hidden"  name="nume"  value="<? echo "$nume"; ?>">
		  </div> <br />
		  
		  <div id="ui-btn-sec">
			<input type="submit" value="Envoyer" />
           
		  </div>
        </form>

      </div>

    </div>
  </body>

</html>

