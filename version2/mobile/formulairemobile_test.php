<?php 
session_start(); 
$affilie=$_GET['nume']; 
$nume=$_GET['nume']; 
//session_register
$_SESSION['nume'] =( bool)abs(intval($_GET['nume']))?(int)$_GET['nume']: 'mo-rac-ged'; 
if(empty($_SESSION['nume'])){
$_SESSION['nume'] = 'www.geditech.com';
}
?>
<!doctype html>
<html lang="fr">

<head>
    <title>rachat de credit devis</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" href="css/theme7.min.css" type="text/css">
    <link rel="stylesheet" href="css/jquery.mobile.structure-1.3.2.min.css" type="text/css">

    <link rel="stylesheet" href="SlickNav/slicknav.css" />
    <link rel="stylesheet" href="css/pays.css" type="text/css">
    <link rel="stylesheet" href="mobile.css" type="text/css">
    <script src="jquery/jquery-1.11.2.min.js" type="text/javascript"></script>
    <script src="jquery/jquery.validate.min.js" type="text/javascript"></script>
    <script src="jquery/additional-methods.min.js" type="text/javascript"></script>
    <script type="text/javascript" src="jquery/messages_fr.min.js"></script>
    <script src="jquery/jquery.mobile-1.3.2.min.js" type="text/javascript"></script>
    <script src="SlickNav/jquery.slicknav.min.js"></script>
<!--    
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?libraries=places&key=AIzaSyCg7PebzYsEnTrmg0Q9jgQ7lqyQU1NasQU">
    </script>
    <script type="text/javascript" src="jquery/autocomplete.js"></script>
-->
	<script type="text/javascript">
        function loaded() {
            $("#coemp_showhide").css("display", "none");

            $("#co-emprunteur").change(function () {
                if ($("#co-emprunteur").val() == "1")
                    $("#coemp_showhide").css("display", "block");
                else
                    $("#coemp_showhide").css("display", "none");
            });

            $(function () {
                $('#menu').slicknav({
                    prependTo: '#mobileMenu'
                });
            });
        }

        function afficheId(baliseId) {
            if (document.getElementById && document.getElementById(baliseId) != null) {
                document.getElementById(baliseId).style.visibility = 'visible';
                document.getElementById(baliseId).style.display = 'block';
            }
        }

        function cacheId(baliseId) {
            if (document.getElementById && document.getElementById(baliseId) != null) {
                document.getElementById(baliseId).style.visibility = 'hidden';
                document.getElementById(baliseId).style.display = 'none';
            }
        }
        cacheId('contenu');
        // si JavaScript est disponible, cache le contenu dès le
        // chargement de la page. Sans JavaScript, le contenu sera
        // affiché.
    </script>
</head>


<body style="background-color:#FDFEFF;" onLoad="loaded();">
    <div class="content">
        <div data-role="page" data-theme="a" data-add-back-btn="true" style="background-color:#FDFEFF;">
            <div data-role="header" data-theme="b" style="border-style:dashed;border-bottom-color: #BFE7FA;border-top: none;margin-top:4px;">
                <div align="" style="background-color:#FDFEFF;">
                    <img src="images/head-mobile-rac1bc.png" width="350px" height="110px" title="Geditech.com" alt="Devis rachat de crédit" onClick="window.location='index.php';" style="margin-bottom:-1px\">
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
                <li><a class="slicknav_link" href="accueil.php">Accueil</a>
                </li>
                <li><a class="slicknav_link" href="formulairemobile.php">Devis</a>
                </li>
                <li><a class="slicknav_link" href="exemple.php">Exemple</a>
                </li>
                <li><a class="slicknav_link" href="mentions_legales.php">Mentions légales</a>
                </li>
            </ul>
            <div data-role="content">
                <!--
	<H1 style="font-size: 18px;color: #FF8000;margin-top: 1px;"><center>Simulation</center></H1>
                -->
                <div style="overflow:auto;">
                    <div id="mobileMenu" style="float:right"></div>
                    <h1 style='font-size: 22px; margin-top: 14px; color:#00537A; '>Devis <span style="font-size:18px;color:#F58219">Rachat de crédit</span></h1>
                </div>
                <br>
                <p style="font-size: 13px;color: #FF8000;margin-top: -20px;">
                    <? //echo $num; ?> Diminuer ses mensualités / obtenir une tresorerie</p>

                <form action="sendmobile_test.php" data-ajax="false" method="post" id="contactForm" name="contactForm">

                    <h3>Votre situation personnelle </h3>
<input type="text" style="display:none" data-role="none" id="nume" name="nume" value="<?php echo $_SESSION['nume'];?>" />
                    <label class="select" style="margin-top:-18px;"> Logement</label>
                    <select data-native-menu="false" id="iam" name="iam">
                        <option value="Locataire">Locataire</option>
                        <option value="Proprietaire"> Proprietaire</option>
                        <option value="Heberge"> Hébergé </option>
                    </select>
                    <div id="loyer">
                        <label for='montant_loyer'>Loyer Cc €</label>
                        <input type="text" id="montant_loyer" name="montant_loyer"/>
                    </div>
                    <label class="select">Regime matrimonial</label>
                    <select data-native-menu="false" id="situation" name="famille">
                        <option value="Marie">Marié(e)</option>
                        <option value="Union libre">Union libre</option>
                        <option value="divorce(e)">Divorcé(e)</option>
                        <option value="Celibataire">Célibataire</option>
                        <option value="Veuf">Veuf(ve)</option>
                    </select>
                    <label>Enfants de moins de 18 ans</label>
                    <select data-native-menu="false" id="enfant" name="nombre">
                        <option value="0">Aucun</option>
                        <option value="1">Un</option>
                        <option value="2">Deux</option>
                        <option value="3"> Plus de trois</option>
                    </select>

                    <!-- <label class="select">Votre âge</label>
<input type="date" name="annee_naissance_emprunteur" >
-->
                    <label class="select">Votre année de naissance</label>
                    <select name="annee_naissance_emprunteur">
                        <option value=""></option>
                        <option value="1999">1999</option>
                        <option value="1998">1998</option>
                        <option value="1997">1997</option>
                        <option value="1996">1996</option>
                        <option value="1995">1995</option>
                        <option value="1994">1994</option>
                        <option value="1993">1993</option>
                        <option value="1992">1992</option>
                        <option value="1991">1991</option>
                        <option value="1990">1990</option>
                        <option value="1989">1989</option>
                        <option value="1988">1988</option>
                        <option value="1987">1987</option>
                        <option value="1986">1986</option>
                        <option value="1985">1985</option>
                        <option value="1984">1984</option>
                        <option value="1983">1983</option>
                        <option value="1982">1982</option>
                        <option value="1981">1981</option>
                        <option value="1980">1980</option>
                        <option value="1979">1979</option>
                        <option value="1978">1978</option>
                        <option value="1977">1977</option>
                        <option value="1976">1976</option>
                        <option value="1975">1975</option>
                        <option value="1974">1974</option>
                        <option value="1973">1973</option>
                        <option value="1972">1972</option>
                        <option value="1971">1971</option>
                        <option value="1970">1970</option>
                        <option value="1969">1969</option>
                        <option value="1968">1968</option>
                        <option value="1967">1967</option>
                        <option value="1966">1966</option>
                        <option value="1965">1965</option>
                        <option value="1964">1964</option>
                        <option value="1963">1963</option>
                        <option value="1962">1962</option>
                        <option value="1961">1961</option>
                        <option value="1960">1960</option>
                        <option value="1959">1959</option>
                        <option value="1958">1958</option>
                        <option value="1957">1957</option>
                        <option value="1956">1956</option>
                        <option value="1955">1955</option>
                        <option value="1954">1954</option>
                        <option value="1953">1953</option>
                        <option value="1952">1952</option>
                        <option value="1951">1951</option>
                        <option value="1950">1950</option>
                        <option value="1949">1949</option>
                        <option value="1948">1948</option>
                        <option value="1947">1947</option>
                        <option value="1946">1946</option>
                        <option value="1945">1945</option>
                        <option value="1944">1944</option>
                        <option value="1943">1943</option>
                        <option value="1942">1942</option>
                        <option value="1941">1941</option>
                        <option value="1940">1940</option>
                        <option value="1939">1939</option>
                        <option value="1938">1938</option>
                        <option value="1937">1937</option>
                        <option value="1936">1936</option>
                    </select>
                    <h3>
            Les crédits en cours
          </h3>
                    <label for='credit-conso-rachat'>Nombre de credits conso a regrouper ?</label>
                    <fieldset data-role="controlgroup" data-type="horizontal">
                        <input name="nbrcredit" id="radio-choice-d" value="1" type="radio">
                        <label for="radio-choice-d">1</label>
                        <input name="nbrcredit" id="radio-choice-e" value="2" type="radio">
                        <label for="radio-choice-e">2</label>
                        <input name="nbrcredit" id="radio-choice-f" value="3" type="radio">
                        <label for="radio-choice-f">3+</label>
                    </fieldset>

                    <label for='credit-conso-rachat'>Montant total crédits conso à racheter €*</label>
                    <input class="dependance" type="text" id="cap_conso" name="cap_conso">
                    <label for='revenus'>Mensualités des crédits consommation €</label>
                    <input type="text" id="mes_conso" name="mes_conso">
                    <fieldset id="radioCreditImmo" data-role="controlgroup" data-type="horizontal" data-mini="true">
                        <legend>Avez-vous un credit immobilier ?</legend>
                        <input name="CrImmo" id="OuiCrImmo" value="oui" type="radio">
                        <label for="OuiCrImmo">oui</label>
                        <input name="CrImmo" id="NonCrImmo" value="non" type="radio" checked="checked">
                        <label for="NonCrImmo">non</label>
                    </fieldset>
                    <div id="creditImmo">
                        <label for='montant'>Total crédits immobilier €</label>
                        <input class="dependance" id="cap_immo" name="cap_immo" type="text">

                        <label for='montant'>Mensualités crédit immobilier €</label>
                        <input id="mes_immo" name="mes_immo" type="text">

                        <label for='valeurImmo'>Valeur bien immobillier €</label>
                        <input id="valeurImmo" name="valeurImmo" type="text">
                    </div>


                    <label for='credit-conso-rachat'>Trésorerie supplémentaire souhaités €</label>
                    <input type="text" id="tresoreire" name="mon_souh" />

                    <label class="select">Fiché à la banque de France ?</label>
                    <select data-native-menu="false" id="delai" name="banque">
                        <option value="non">Non</option>
                        <option value="oui">Oui</option>
                    </select>

                    <h3>Vos coordonnées</h3>



                    <label for="nom">Nom*</label>
                    <input class="required" id="nom" name="nom" type="text" required>

                    <label for="prenom">Prénom</label>
                    <input id="prenom" name="prenom" type="text">

                    <label for="telephone">Tél*</label>
                    <input class="required" id="telephone" name="telephone" type="text" required>
                    <!--
              pattern="^((\+\d{1,3}(-| )?\(?\d\)?(-| )?\d{1,5})|(\(?\d{2,6}\)?))(-| )?(\d{3,4})(-| )?(\d{4})(( x| ext)\d{1,5}){0,1}$"
-->
                    <label for="email">Mail*</label>
                    <input class="required" id="email" name="email" type="text" required>

                    <label for="cp">Adresse*</label>
                    <input class="required" id="adresse" name="adresse" type="text" required>

                    <label for="cp">Code Postal*</label>
                    <input class="required" id="postal_code" name="codepostal" type="text" required>

                    <label for="ville">Ville</label>
                    <input id="locality" name="ville" type="text">
                    <!--
          <ul>
            <li class="special">
              <label for="last">Pays</label> <input type="text" name="last" value="" id="last"/>
            </li>
          </ul>
-->

                    <h3>Situation professionnelle</h3>
                    <label class="select">Contrat de travail*</label>
                    <select data-native-menu="false" id="metier" name="travail" required>
                        <option value="CDI">CDI</option>
                        <option value="CDD">CDD/Interimaire</option>
                        <option value="Fonctionnaire">Fonctionnaire</option>
                        <option value="independant">Independant, Libéral</option>
                        <option value="artisant">Artisan / commerçant</option>
                        <option value="retraite">Retraité</option>
                        <option value="sans emploi">Sans emploi</option>
                        <option value="Autre">Autres</option>
                    </select>

                    <label for='salaire'>Revenus global mensuel €*</label>
                    <input type="text" class="required" id="salaire" name="salaire" required>

                    <label class="select">Co emprunteur</label>
                    <select data-native-menu="false" id="co-emprunteur" name="co-emprunteur">
                        <option value="0" selected>Non</option>
                        <option value="1">Oui</option>
                    </select>
                    <div id="coemp_showhide">
                        <label for="nom_coemprunteur">Nom*</label>
                        <input id="nom_coemprunteur" name="nom_coemprunteur" type="text">

                        <label for="prenom_coemprunteur">Prénom*</label>
                        <input id="prenom_coemprunteur" name="prenom_coemprunteur" type="text">
						<label class="select">Son année de naissance</label>
						<select name="annee_naissance_coemprunteur">
							<option value=""></option>
							<option value="1999">1999</option>
							<option value="1998">1998</option>
							<option value="1997">1997</option>
							<option value="1996">1996</option>
							<option value="1995">1995</option>
							<option value="1994">1994</option>
							<option value="1993">1993</option>
							<option value="1992">1992</option>
							<option value="1991">1991</option>
							<option value="1990">1990</option>
							<option value="1989">1989</option>
							<option value="1988">1988</option>
							<option value="1987">1987</option>
							<option value="1986">1986</option>
							<option value="1985">1985</option>
							<option value="1984">1984</option>
							<option value="1983">1983</option>
							<option value="1982">1982</option>
							<option value="1981">1981</option>
							<option value="1980">1980</option>
							<option value="1979">1979</option>
							<option value="1978">1978</option>
							<option value="1977">1977</option>
							<option value="1976">1976</option>
							<option value="1975">1975</option>
							<option value="1974">1974</option>
							<option value="1973">1973</option>
							<option value="1972">1972</option>
							<option value="1971">1971</option>
							<option value="1970">1970</option>
							<option value="1969">1969</option>
							<option value="1968">1968</option>
							<option value="1967">1967</option>
							<option value="1966">1966</option>
							<option value="1965">1965</option>
							<option value="1964">1964</option>
							<option value="1963">1963</option>
							<option value="1962">1962</option>
							<option value="1961">1961</option>
							<option value="1960">1960</option>
							<option value="1959">1959</option>
							<option value="1958">1958</option>
							<option value="1957">1957</option>
							<option value="1956">1956</option>
							<option value="1955">1955</option>
							<option value="1954">1954</option>
							<option value="1953">1953</option>
							<option value="1952">1952</option>
							<option value="1951">1951</option>
							<option value="1950">1950</option>
							<option value="1949">1949</option>
							<option value="1948">1948</option>
							<option value="1947">1947</option>
							<option value="1946">1946</option>
							<option value="1945">1945</option>
							<option value="1944">1944</option>
							<option value="1943">1943</option>
							<option value="1942">1942</option>
							<option value="1941">1941</option>
							<option value="1940">1940</option>
							<option value="1939">1939</option>
							<option value="1938">1938</option>
							<option value="1937">1937</option>
							<option value="1936">1936</option>
						</select>
                        <label for='salaire'>Ses revenus global mensuel €*</label>
                        <input type="text" id="salaire_co" name="salaire_co" />

                        <label class="select">Son contrat de travail</label>
                        <select data-native-menu="false" id="travail_co" name="travail_co">
                            <option value="0" selected></option>
                            <option value="CDI">CDI</option>
                            <option value="CDD">CDD/Interimaire</option>
                            <option value="Fonctionnaire">Fonctionnaire</option>
                            <option value="independant">Independant, Libéral</option>
                            <option value="artisant">Artisan / commerçant</option>
                            <option value="retraite">Retraité</option>
                            <option value="sans emploi">Sans emploi</option>
                            <option value="Autre">Autres</option>
                        </select>

                    </div>
                    <br />

                    <div id="ui-btn-sec">
                        <input type="submit" value="Envoyer" />
                    </div>
                </form>
                <!--
<br /><br /><br /><br /><br /><center><script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
mobile-geditech2 
<ins class="adsbygoogle"
     style="display:inline-block;width:320px;height:100px"
     data-ad-client="ca-pub-9379055554418761"
     data-ad-slot="1819837500"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script></center>
-->
                <br />
                <br />
                <br />
            </div>

            <!--
<div class="contenant" id="contenu">
  <div class="clicCacher">
    <a href="javascript:cacheId('contenu');">x</a>
  </div>
<div style="margin-top-10px;">
 </div>
 </div>
-->

        </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function () {
            $("#creditImmo").hide("slow");
            $("#iam").change(function () {
                if ($(this).val() == "Proprietaire") {
                    $("#radioCreditImmo").hide("slow");
                    $("#creditImmo").show("slow");
                    $("#loyer").hide("slow");
                } else {
                    $("#loyer").show("slow");
                    $("#radioCreditImmo").show("slow");
                    $("#creditImmo").hide("slow");

                }
            });

            $("input[name=CrImmo]").change(function () {
                if ($(this).val() == "oui") {
                    $("#creditImmo").show("slow");
                } else {
                    $("#creditImmo").hide("slow");
                }
            });



            $("#contactForm").validate({
                lang: 'fr',
                errorPlacement: function (error, element) {
                    error.insertAfter($(element).parent());
                },
                groups: {
                    names: "cap_immo cap_conso"
                },

                rules: {
                    cap_conso: {
                        number: true,
                        require_from_group: [1, ".dependance"],
                        required: function (element) {
                            return $("#mes_conso").val().length > 0;
                        }
                    },
                    cap_immo: {
                        number: true,
                        require_from_group: [1, ".dependance"],
                        required: function (element) {
                            return $("#mes_immo").val().length > 0;

                        }
                    },
                    valeurImmo: {
                        number: true,
                        required: function (element) {
                            return $("#cap_immo").val().length > 0;
                        }
                    },
                    email: {
                        email: true
                    },
                    codepostal: {
                        number: true,
                        minlength: 5,
                        maxlength: 6

                    },
                    salaire: {
                        number: true
                    },
                    salaire_co: {
                        number: true
                    },
                    telephone: {
                        regex: /^(\+33|0)[0-9]{9}$/
                    },
                    nom_coemprunteur: {
                        required: function (element) {
                            return $("#co-emprunteur").val() === "1";
                        }
                    },
                    salaire_co: {
                        number: true,
                        required: function (element) {
                            return $("#co-emprunteur").val() === "1";
                        }
                    },
                    travail_co: {
                        required: function (element) {
                            return $("#co-emprunteur").val() === "1";
                        },
                        selectcheck: true
                    },
                    annee_naissance_emprunteur: {
                        required: true,
                        selectcheck: true
                    }
                },
                messages: {
                    cap_conso: "Veuillez remplir ce champs ou bien le montant total credit immobilier a racheter.",
                    cap_immo: "Veuillez remplir ce champs ou bien le montant total credit conso a racheter.",
                    annee_naissance_emprunteur: "Veuillez choisir l'année de naissance"
                }

            });
            jQuery.validator.addMethod(
                "regex",
                function (value, element, regexp) {
                    if (regexp.constructor != RegExp)
                        regexp = new RegExp(regexp);
                    else if (regexp.global)
                        regexp.lastIndex = 0;
                    return this.optional(element) || regexp.test(value);
                }, "erreur expression reguliere"
            );
            jQuery.validator.addMethod('selectcheck', function (value) {
                return (value != '0');
            }, "Veuillez choisir le contrat du co-emprunteur");

        });
    </script>

</body>

</html>