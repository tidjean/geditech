<?php


# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

// include db settings
include_once (CMS_INC.'config.inc');

// liste des indicateurs (opi) sur la carte dynamique
$_indicateurs = array();
$_indicateurs['Aix-en-provence'] = array('Aix-en-provence', '');
$_indicateurs['Nice'] = array('Nice', '');
$_indicateurs['69-les-cheres'] = array('69-les-Chères', '');
$_indicateurs['Bretagne'] = array('Bretagne', '');
$_indicateurs['Nantes'] = array('Nantes', '');
$_indicateurs['Angers'] = array('Angers', '');
$_indicateurs['Vendee'] = array('Vendee', '');
$_indicateurs['St-arnoult-en-yvelines'] = array('St-Arnoult-en-Yvelines', '');
$_indicateurs['Paris'] = array('Paris', '');
$_indicateurs['St-germain-en-laye'] = array('St-Germain-en-Laye', '');
$_indicateurs['Neuilly-sur-seine'] = array('Neuilly-sur-SeineLanguedoc-Roussillon', '');
$_indicateurs['Marseilles'] = array('MarseillesLimousin', '');
//$_indicateurs['Bordeaux'] = array('Bordeaux', '112,243,127,261',"Geditech 30 Rue de la Republique 33150 Cenon");
//$_indicateurs['Bordeaux'] = array('Bordeaux', '884,538,897,556',"Geditech 30 Rue de la Republique 33150 Cenon");
$_indicateurs['Bordeaux'] = array('Bordeaux', '112,245,8',"Geditech 30 Rue de la Republique 33150 Cenon");
$_indicateurs['Auxerre'] = array('Auxerre', '');

$_indicateurs['Issy-les-Moulineaux'] = array('Issy-les-Moulineaux', '','Agence Issy-les-Moulineaux 2bis bd rodin 92130');
$_indicateurs['Blois'] = array('Blois', '', 'Agence Blois 122bis rue michel begon 41000 Blois');
$_indicateurs['Olivet'] = array('Olivet', '', 'Agence Olivet 415 rue de la juine 45160 Olivet');
$_indicateurs['Bourges'] = array('Bourges', '', 'Agence Bourges 48 rue d\'auron 18000 Bourges');
$_indicateurs['Nogent-le-phaye'] = array('Nohent-le-phaye', '', 'Espace Boat - le bois Paris RN10  28630 Nogent-le-phaye');

// fonction javascript pour ladaptation de la div suivant le survol de la carte dynamique
/*
var result = document.getElementById('resultat');
    result.innerHTML.replace(/\<address>(\w+)\<\/address\>/g,'voila');
*/
$_content = "<script type=text/javascript>function remplir_adresse(valeur) {

    var result = document.getElementsByTagName('address')[0];
    result.innerHTML=valeur;
    }
    </script><br />";


$_content .= '
<div class="temoignages">

    <h1 style="margin-top:20px">Credit immobilier, renégociation de credit, pret hypothequaire</h1>

</div>



<table cellspacing="0" cellpadding="0" class="subheader" style="margin-left:0;margin-right:-20px">

    <tr>

        <td>

            <p>

               <strong>Geditech</strong> est mandatée par des courtiers en crédit immobilier sur toute la France.
               En faisant votre demande de pret ou de renégociation sur ce site, bénéficier d\'une étude approfondie de votre demande. Un <strong>courtier de banque</strong> de proximité dans votre région, vous propose les offres au meilleur taux.


            </p>



			<br />
<table width="98%" border="0">
  <tr>
    <td width="300">   <div class="dossier2_haut"><span>Taux de credit immobilier</span></div>

			<div class="dossier2_mil">

                <div>

    			    <table width="180" border="0" cellpadding="0" cellspacing="0">

                        <tr>

                            <td width="130">10 ans ................</td>

                            <td align="right">2,60 %</td>

                        </tr>

                        <tr>

                            <td>15 ans ................</td>

                            <td align="right">2,95 %</td>

                        </tr>

                        <tr>

                            <td>20 ans ................</td>

                            <td align="right">3,10 %</td>

                        </tr>

                        <tr>

                            <td>25 ans ................</td>

                            <td align="right">3,39 %</td>

                        </tr>

                        <tr>

                            <td>30 ans ................</td>

                            <td align="right">3,69 %</td>

                        </tr>

                        <tr>

                            <td>35 ans ................</td>

                            <td align="right">3,95 %</td>

                        </tr>

                        <tr>

                            <td>40 ans ................</td>

                            <td align="right">4 %</td>

                        </tr>

                        <tr>

                            <td colspan="2"><hr style="margin-left:-10px;width:100%" /></td>

                        </tr>

                        <tr>

                            <td colspan="2" align="center"><em style="font-size: 13px;">Taux nominaux hors assurance <br /> mai 2013</em></td>

                        </tr>

                    </table>



                </div>



            </div>

		  <div class="dossier2_bas">&nbsp;</div></td>
    <td width="320">


       <div class="encadrer" style="margin-top:0px;margin-left:;margin-right:0px;z-index:1;"><img src="images/presentation-femme.jpg" width="140" height="70" alt="region" />
       <div id="resultat" style="border: 1px solid #005880; -webkit-border-radius:8px;-moz-border-radius:8px;border-radius:8px;">



                    <h4 style="margin-top:6px;margin-left:6px;">

                    <ins>Mon pret Immo, des agences</ins>

                    <br />

                    <ins>sur toute la France</ins>

                </h4>
                <p style="margin-bottom:6px;margin-left:6px;">
                <address style="margin-left:7px;">Siege social 30 rue de la republique à Cenon 33150</address>
                <br>
                Un conseillé à votre écoute pour vous guider dans votre projet.</p>';


    $_content .= '
    </div></div>

    </td>
  </tr>
</table>



             <br /> <a href="calculette.htm" title="Calculatrice">Calculatrice frais & mensualités</a>

        </td>

        <td>

            <map name="rachat-credit-france" id="rachat-credit-france">';

                foreach ($_indicateurs as $a => $b) {

                    if (strlen($b[1]) > 0) {

                        $lien = "javascript:remplir_adresse(\"$b[2]\");";


                    }
                    else {
                        $lien = "javascript:void(0);";
                    }

                    $_content .= "<area onmouseover='$lien' title='$b[0]' alt=\"$b[0]\" class=\"area\" href=\"http://geditech.com/credit-immobilierb.php\"  target=\"_self\"  shape=\"circle\" coords=\"$b[1]\" />";
                    //$_content .= "<area shape='circle' onmouseover='$lien' title='$b[0]' alt=\"$b[0]\" class=\"area\" href=\"http://geditech.com/credit-immobilierb.php\"  target=\"_self\"  coords='112,245,8' />";
                }

            unset($a, $b);

            $_content .= '

                       </map>

            <div class="map_div">

                <img src="images/Agence-credit-immo-regio.jpg" alt="Agences de courtiers immobilier en France" usemap="#rachat-credit-france" style="float:right; clear:right; border:0; margin-top:30px" class="map" />

                <div style="float:right; clear:both; margin-top:-20px;">

                    <!--{{html_formulaire_mini}}-->

                </div>

            </div>

        </td>

    </tr>

</table>



<div class="page">

<br /><br />

<p>

    Il existe plusieurs types de prêts immobiliers. C’est le contenu de ce contrat qui détermine les conditions de remboursement, et c’est parce qu’il existe <strong>plusieurs formules</strong> que l’on assiste à divers crédits immobiliers. Des préalables sont à considérer avant la signature effective du contrat.

</p>



<h2>La capacité d’emprunt du débiteur</h2>

<br />

<p>

    La capacité d’emprunt est un facteur déterminant que la banque va examiner avant d’accorder un crédit. Il s’agit de voir dans quelle mesure le débiteur peut rembourser son emprunt. Généralement, <strong>le taux d’endettement maximum</strong> que peut supporter un budget se situe à 33%. L’appréciation des ressources et des dépenses est pourtant différent selon les banques.

</p>

<br />



<h3>Le coût du dossier d’emprunt</h3>

<br />

<p>

    Un crédit immobilier génère <strong>des frais de dossier</strong> qui seront à la charge du client. Mais le contenu du prêt en soi doit être considéré, car il existe des rubriques particulières, comme <strong>les indemnités de remboursement anticipé</strong>, l’assurance emprunteur, la garantie, la durée de l’emprunt, etc. Ces divers éléments déterminent le coût final de l’emprunt, et non uniquement <strong>le taux d’intérêt</strong> du crédit immobilier. Pour être sûr de choisir le format qui lui convient le mieux, le client va comparer les différentes propositions de financement dont il dispose.

</p>

<br />



<h3>La renégociation de crédit immobilier</h3>

<br />

<p>

    Cette opération a lieu lorsque le client estime que le taux de crédit immobilier en cours sur le marché pourrait être plus avantageux. Il devra néanmoins effectuer une évaluation éclairée de quelques éléments : l’écart de deux points au moins entre le taux en vigueur et le taux de son emprunt en cours, il se trouve au début de son crédit (5ans sur 15 ans par exemple), le capital restant dû est au <strong>minimum de 50 000 euros</strong>.

</p>

<br />



<h3>Les différents types de crédits immobiliers</h3>

<br /><br />



<h4>La formule la plus utilisée est le prêt dit amortissable</h4>

<p>

    Le remboursement du capital et des intérêts se fait simultanément à <strong>chaque échéance de paiement</strong>.

</p>



<h4>Un crédit à terme ou prêt in fine est bien différent</h4>

<p>

    Dans ce procédé, la totalité du capital est remboursée uniquement à la <strong>dernière échéance de l’emprunt</strong>.

    <br />

    Pendant la durée du crédit, l’emprunteur aura donc remboursé uniquement les intérêts ainsi que <strong>les coûts d’assurance</strong>.

</p>





<h4>Le crédit progressif</h4>

<p>

    Le débiteur va rembourser une somme de plus en plus importante au fur et à mesure. Il s’agit d’un prêt amortissable, dont le but consiste à <strong>payer moins les premières années</strong>, afin de permettre au débiteur de renforcer sa situation financière.

    <br />

    Vers la fin du crédit, il est donc censé pouvoir payer des montants plus importants.

</p>



<h4>Le crédit dégressif</h4>

<p>

    A l\'inverse du credit progressif, on paye beaucoup au début du crédit <strong>pour payer moins vers la fin</strong>.

</p>





<h4>Lorsqu’un crédit immobilier ne suffit pas pour acquérir le bien immobilier</h4>

<p>

    Il y a <strong>les prêts complémentaires</strong>, d’autres emprunts pour compléter la somme requise.

    <br />

    Il s’agit du crédit relais, du <abbr title="prêt à taux zéro plus">PTZ+</abbr>, du prêt employeur (1% patronal), du prêt bonifié, du prêt épargne logement, du prêt à l’accession sociale, <abbr title="du prêt conventionné">PC</abbr>, du <abbr title="prêt locatif social">PLS</abbr>, du <abbr title="prêt locatif intermédiaire">PLI</abbr>.

    <br />

    Et justement, on parlera alors de <strong>crédit à paliers</strong> dans les modalités de remboursement.

    <br />

    Plutôt que de <strong>cumuler le remboursement</strong> de plusieurs crédits qui se chevauchent, le débiteur va réunir ses mensualités en une seule qui sera moins conséquente.

    <br />

    Par ce procédé, les échéances à payer sont fixes jusqu’à la fin du remboursement.

</p>



    <h4>Signalons enfin le crédit modulable</h4>

    <p>

        C\'est une formule très intéressante aussi car elle permet au débiteur d’augmenter ou de diminuer les mensualités de remboursement.

        <br />

        Il peut même, le cas échéant, <strong>reporter le paiement</strong> d’une ou de plusieurs échéances.

    </p>





</div>';

return $_content;