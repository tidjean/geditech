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
  <script type="text/javascript">function afficheId(baliseId)
  {
    if (document.getElementById && document.getElementById(baliseId) != null)
    {
      document.getElementById(baliseId).style.visibility='visible';
      document.getElementById(baliseId).style.display='block';
    }
  }

  function cacheId(baliseId)
  {
    if (document.getElementById && document.getElementById(baliseId) != null)
    {
      document.getElementById(baliseId).style.visibility='hidden';
      document.getElementById(baliseId).style.display='none';
    }
  }

  cacheId('contenu');
  // si JavaScript est disponible, cache le contenu dès le
  // chargement de la page. Sans JavaScript, le contenu sera
  // affiché.</script>

  <script>(function(w,d,t,r,u){var f,n,i;w[u]=w[u]||[],f=function(){var o={ti:"5037137"};o.q=w[u],w[u]=new UET(o),w[u].push("pageLoad")},n=d.createElement(t),n.src=r,n.async=1,n.onload=n.onreadystatechange=function(){var s=this.readyState;s&&s!=="loaded"&&s!=="complete"||(f(),n.onload=n.onreadystatechange=null)},i=d.getElementsByTagName(t)[0],i.parentNode.insertBefore(n,i)})(window,document,"script","//bat.bing.com/bat.js","uetq");</script><noscript><img src="//bat.bing.com/action/0?ti=5037137&Ver=2" height="0" width="0" style="display:none; visibility: hidden;" /></noscript>
</head>

<body style="background-color:#FDFEFF;" onLoad="loaded();">

  <div data-role="page" data-theme="a" data-add-back-btn="true" style="background-color:#FDFEFF;">





    <div data-role="header" data-theme="b" style="border-style:dashed;border-bottom-color: #BFE7FA;border-top: none;margin-top:4px;">
      <div align="" style="background-color:#FDFEFF;">

        <img src="images/entete-rac4b.png" width="350px" height="110px" title="Exemple Rachat credit" alt="exemples rachat de pret" onClick="window.location='index.php';" style="margin-bottom:;\">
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
      <ul id="menu" style="display:none">
        <li><a class="slicknav_link" href="http://www.geditech.com">Accueil</a>
        </li>
        <li><a class="slicknav_link" href="formulairemobile.php">Devis</a>
        </li>
        <li><a class="slicknav_link" href="http://mobile-rachatcredit.geditech.com/exemple.php">Exemple</a>
        </li>
        <li><a class="slicknav_link" href="http://www.geditech.com/mentions-legales.html">Mentions légales</a>
        </li>
      </ul>
      <div data-role="content">
        <div style="overflow:auto">
          <div id="mobileMenu" style="float:right"></div>
          <h1 style='font-size: 22px; margin-top: 14px; color:#00537A; '><ins>Exemple</ins> <span style="font-size:18px;color:#F58219">rachat crédit</span></h1>
        </div>

        <br><p style="font-size: 14px;color: #FF8000;margin-top: -20px;">  <? //echo $num; ?>Reduire ses mensualités, son taux d'endettement et prétendre à un nouveau pret !</p>

        <p>Monsieur et madame B*** sont propriétaires de leur appartement.<br />
          Madame travail dans la fonction publique et monsieur est comptable.<br />
          Leur revenu est de 3350 €.<br /><br />
          <strong><ins>Avant regroupement</ins></strong> leur mensualité est de 1789 euros par mois (crédit immobilier et  prêt conso).<br />
          Ils souhaitaient faire reprendre leur pret a la conso pour 21000 euros  et leur credit immo restant (80 000 €) de leur appartement et souhaitait 15 000 euros supplementaire pour l'achat d'une nouvele voiture !<br /><br />
          <strong><ins>Apres regroupement</ins></strong> leur  mensualité est de 1090 € avec assurance.<br />
          Un courtier spécialisé leur a trouvé une banque qui leur a permis de realiser leurs projets et de réduire fortement leurs mensualités !<br />
          Le montant du prêt tous frais compris s'élevait à 116 000 € étalé sur 20 ans.<br />
          Une économie mensuelle de 699 € !!!  soit 38% de moins ! </p>

          <p><ins>Il faut noter :</ins></p> <p style="font-size: 14px;color: #FF8000;">Un crédit vous engage et doit etre remboursé. Verifiez vos capacités de remboursement avant de vous engager<br /><br /><center><a href="formulairemobile.php">Devis de RACHAT de CREDIT</a></center></p>
          <p>Le rachat de credit peus vous permettre de <ins>baisser vos mensualités</ins>, il a un coût mais peut également vous permettre de <ins>gagner de l'argent</ins> :<br /><br /> <ins>En effet:</ins> Grâce au regroupement de pret vous pouvez renégocier vos taux d'inêrets à la baisses et ainsi réaliser de belles économies.
            <br /><br /><ins><strong>Exemple:</strong></ins> Vos taux sont respectivement de 14% pour un pret perso et de 3,6 % pour un credit immo, pour le premier il sera aisé de le faire diminuer de moitier et pour le second pour mars 2015 vous pourrez obtenir un taux de 1,5%. En regroupant vos credits vous pouvez aussi obtenir de meilleur taux.</p>

            <p>Le rachat de crédit a néanmoins un cout: Si vous allongez vos annuités vos mensualités seront réduites, il y  faudra néanmoins prévoir des frais bancaires qui peuvent être compensés par la baisse de vos taux d'intérets</p>

            <h3>Le rachat de credit et la trésorerie supplémentaire</h3>
            <p>Avec un rachat de crédit vous avez la possibilité de demander un pret supplementaire, il faut néanmoins que votre taux d'endettement n'exede pas un certain pourcentage souvent positionné à 33%. Le montant de cette trésorerie peut aller jusqu'a 75000 pour un pret ciblé type travaux, ce montant peut etre également de 2000 euros par exemple pour un simple besoin de liquidités.</p>
          </div>
          <br /><br />
          <!--
            <div class="contenant" id="contenu">
              <div class="clicCacher">
                <a href="javascript:cacheId('contenu');">x</a>
              </div>

              <div style="margin-top-10px;">

                <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

                <ins class="adsbygoogle"
                style="display:inline-block;width:320px;height:100px"
                data-ad-client="ca-pub-9379055554418761"
                data-ad-slot="1819837500"></ins>
                <script>
                  (adsbygoogle = window.adsbygoogle || []).push({});
                </script></div>
              -->
              <!-- Code Google de la balise de remarketing -->
              <!--------------------------------------------------
              Les balises de remarketing ne peuvent pas 阾re associ閑s aux informations personnelles ou plac閑s sur des pages li閑s aux cat間ories ?caract鑢e sensible. Pour comprendre et savoir comment configurer la balise, rendez-vous sur la page http://google.com/ads/remarketingsetup.
              --------------------------------------------------->
              <script type="text/javascript">
              /* <![CDATA[ */
              var google_conversion_id = 1070396338;
              var google_custom_params = window.google_tag_params;
              var google_remarketing_only = true;
              /* ]]> */
              </script>
              <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
              </script>
              <noscript>
                <div style="display:inline;">
                  <img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/1070396338/?value=0&amp;guid=ON&amp;script=0"/>
                </div>
              </noscript>
            </div>
          </div>
        </body>

        </html>
