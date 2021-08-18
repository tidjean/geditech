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
  <script type="text/javascript">
  function afficheId(baliseId)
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
  // affiché.
  </script>
</script>
<script>(function(w,d,t,r,u){var f,n,i;w[u]=w[u]||[],f=function(){var o={ti:"5037137"};o.q=w[u],w[u]=new UET(o),w[u].push("pageLoad")},n=d.createElement(t),n.src=r,n.async=1,n.onload=n.onreadystatechange=function(){var s=this.readyState;s&&s!=="loaded"&&s!=="complete"||(f(),n.onload=n.onreadystatechange=null)},i=d.getElementsByTagName(t)[0],i.parentNode.insertBefore(n,i)})(window,document,"script","//bat.bing.com/bat.js","uetq");</script><noscript><img src="//bat.bing.com/action/0?ti=5037137&Ver=2" height="0" width="0" style="display:none; visibility: hidden;" /></noscript>
</head>

<body style="background-color:#FDFEFF;" onLoad="loaded();">

  <div data-role="page" data-theme="a" data-add-back-btn="true" style="background-color:#FDFEFF;">



    <div data-role="header" data-theme="b" style="border-style:dashed;border-bottom-color: #BFE7FA;border-top: none;margin-top:4px;">
      <div align="" style="background-color:#FDFEFF;">

        <img src="images/head-mobile-rac1bc.png" width="350px" height="110px" title="Geditech MIOB" alt="MIOB" onClick="window.location='index.php';" style="margin-bottom:-1px\">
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
        <h1 style='font-size: 22px; margin-top: 14px; color:#00537A';><u>Mentions légales</u></h1>
      </div>

      <br><p style="font-size: 13px;color: #FF8000;margin-top: -20px;">Un crédit vous engage et doit etre remboursé.Verifiez vos capacités de remboursement avant de vous engager</p>
      <p>Société Geditech<br />   <p><strong>M</strong>andataire <strong>I</strong>ntermediaire en <strong>O</strong>pération de <strong>B</strong>anques inscrit sous le numéro d’immatriculation 13004068 au Registre des intermédiaires en assurance ORIAS .<br /> <p>Email marcrenaudeaux @ gmail.com<br /> <p>30 rue de la republique<br /> <p>33150 Cenon</p> <p>Directeur  publication : Mr Renaudeaux marc</p> <p>Service de mise en relation avec des <strong>courtiers de banques</strong> spécialisés en Rachat de crédit, recevez tres rapidement plusieurs devis de regroupement de pret en un seul banques.</p> <p>Demandes gratuites et sans engagements</p> <p>Contact Téléphonique: 0679041218</p>
      <br /><br /><br /><br /><br /><br /><br /><br />
    </div>
    <div class="contenant" id="contenu">
      <div class="clicCacher">
        <a href="javascript:cacheId('contenu');">x</a>
      </div>

      <div style="margin-top-10px;">

        <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
        <!-- mobile-geditech2 -->
        <ins class="adsbygoogle"
        style="display:inline-block;width:320px;height:100px"
        data-ad-client="ca-pub-9379055554418761"
        data-ad-slot="1819837500"></ins>
        <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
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
