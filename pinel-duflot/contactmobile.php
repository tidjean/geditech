<?php
session_start();
$affilie=$_GET['nume'];
$nume=$_GET['nume'];
//session_register
$_SESSION['nume'] = (bool)abs(intval($_GET['nume']))?(int)$_GET['nume']:'mo-defisc';
?>
<!doctype html>
<html lang="fr">
<head>
  <title>
    Loi Pinel - Loi Duflot defiscalisation immobilier
  </title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <link rel="stylesheet" href="css/theme7.min.css" type="text/css">
  <style type="text/css">
  #contactForm label.error{
    color: #FB3A3A;
    display: block;
    padding: 0;
    text-align: left;
    width: 100%;
  }
  </style>
  <link rel="stylesheet" href="mobile.css" type="text/css">
  <link rel="stylesheet" href="css/jquery.mobile.structure-1.3.2.min.css" type="text/css">
  <link rel="stylesheet" href="SlickNav/slicknav.css" />
  <link rel="stylesheet" href="css/pays.css" type="text/css">
  <script src="jquery/jquery-1.10.2.js" type="text/javascript"></script>
  <script src="jquery/jquery.mobile-1.3.2.min.js" type="text/javascript"></script>
  <script src="SlickNav/jquery.slicknav.min.js"></script>
  <!--<script type="text/javascript" src="http://ajax.microsoft.com/ajax/jQuery.Validate/1.6/jQuery.Validate.min.js"></script>-->
  <script type="text/javascript">
  function loaded(){
    $(function(){
      $('#menu').slicknav({
        prependTo:'#mobileMenu'
      });
    });
  }
  </script>
  <script type="text/javascript">
  var datefield=document.createElement("input")
  datefield.setAttribute("type", "date")
  if (datefield.type!="date"){ //if browser doesn't support input type="date", load files for jQuery UI Date Picker
  //document.write('<link href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8/themes/base/jquery-ui.css" rel="stylesheet" type="text/css" />\n')
  document.write('<link href="./css/jquery-ui.css" rel="stylesheet" type="text/css" />\n')
  //document.write('<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.4/jquery.min.js"><\/script>\n')
  document.write('<script src="./jquery/jquery-ui_datepicker.js"><\/script>\n')
  document.write('<script src="./jquery/datepicker_french.js"><\/script>\n')
}
if (datefield.type!="date"){ //if browser doesn't support input type="date", initialize date picker widget:
jQuery(function($){ //on document.ready
  $('#birthday').datepicker({
    changeMonth: true,
    changeYear: true,
    yearRange: "-120:-15",
    reverseYearRange: true,
    dateFormat: "yy-mm-dd",
    defaultDate:"-15y-mm-dd"
  });
});
}
</script>
<!--<script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.9/jquery.validate.min.js"></script>-->
<script src="./jquery/jquery_validate_1-9.min.js"></script>
<script type="text/javascript">
(function($,W,D){
  var JQUERY4U = {};
  JQUERY4U.UTIL ={
    setupFormValidation: function(){
      //form validation rules
      $("#contactForm").validate({
        rules: {
          nom : "required",
          prenom : "required",
          telephone : "required",
          email : {
            required : true,
            email : true
          },
          adresse : "required",
          codepostal : "required",
          ville : "required",
          annee_naissance : "required",
          impot : "required"
        },
        messages: {
          nom : "Veuillez saisir votre nom",
          prenom : "Veuillez saisir votre prénom",
          telephone : "Veuillez saisir votre numéro de téléphone",
          email: {
            required : "Veuillez saisir votre email",
            email : "Veuillez saisir une adresse email valide"
          },
          /*email: "Please enter a valid email address",*/
          adresse : "Veuillez saisir votre adresse",
          codepostal : "Veulliez saisir votre code postal",
          ville : "Veuillez saisir votre ville",
          annee_naissance : "Veuillez saisir votre date de naissance",
          impot : "Veuillez selectionner un montant"
        },
        submitHandler: function(form) {
          form.submit();
        }
      });
    }
  }
  //when the dom has loaded setup form validation rules
  $(D).ready(function($) {
    JQUERY4U.UTIL.setupFormValidation();
  });
})(jQuery, window, document);
$(document).ready(function(){
  $('#impot').change(function(){
    $("#contactForm label[for='impot']").remove();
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
      <!--
      <li><a class="slicknav_link" href="formulairemobile.php">Nos offres</a></li>
    -->
    <li><a class="slicknav_link" href="exemple.php">Exemple</a></li>
    <li><a class="slicknav_link" href="mentions_legales.php">Mentions légales</a></li>
  </ul>
  <div data-role="content">
    <!--
    <H1 style="font-size: 18px;color: #FF8000;margin-top: 1px;"><center>Simulation</center></H1>
  -->
  <div style="overflow:auto">
    <div id="mobileMenu" style="float:right"></div>
    <h1 style='font-size: 22px; margin-top: 14px; color:#00557D; '>Defiscalisation <br /><span style="font-size:18px;color:#F58219">Loi Duflox  / Pinel</span></h1>
  </div>
  <br><p style="font-size: 13px;color: #FF8000;margin-top: -20px;">Demande d'informations sur votre region :<? //echo $num; ?> </p>
  <form action="http://pinel-duflot.geditech.com/enregistre-demande.php" data-ajax="false" method="post" id="contactForm" name="contactForm">
    <h3>Recevoir les offres :</h3>
    <fieldset data-role="controlgroup" data-type="horizontal" data-mini="true">
      <legend>Civilité</legend>
      <input name="cemp" id="radio-choice-d" value="madame" type="radio" checked="checked"> <label for="radio-choice-d">Madame</label>
      <input name="cemp" id="radio-choice-e" value="monsieur" type="radio"> <label for="radio-choice-e">Monsieur</label>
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
  <!--<input id="email" name="email" type="text" required>-->
  <input id="email" name="email" type="text" required>

  <label for="cp">Adresse*</label>
  <input id="adresse" name="adresse" type="text" required>

  <label for="cp">Code Postal*</label>
  <input id="cp" name="codepostal" type="text" required>

  <label for="ville">Ville</label>
  <input id="ville" name="ville" type="text" required>

  <label class="select">Date de naissance</label>
  <input type="date" id="birthday" name="annee_naissance" required>

  <!--
  <ul>
  <li class="special">
  <label for="last">Pays</label> <input type="text" name="last" value="" id="last"/>
</li>
</ul>
-->
<h3>Imposition</h3>
<select data-native-menu="false" id="impot" name="impot" required>
  <option value="" selected>Niveau d'imposition</option>
  <option value="0 a 1500">de 0 à 1500 euros</option>
  <option value="1500 a 2500">de 1500 à 2500 euros</option>
  <option value="2500 a 5000">de 2500 à 5000 euros</option>
  <option value="5000 a 10000">de 5000 à 10000 euros</option>
  <option value="sup 10000">Supérieur à 10000 euros</option>
</select>
<br />
<div id="ui-btn-sec">
  <input type="submit" value="Envoyer" id="submit" />
</div>
</form>
</div>
</div>
<!--</div>-->
</body>
</html>
