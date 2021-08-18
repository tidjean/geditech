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

  <script>(function(w,d,t,r,u){var f,n,i;w[u]=w[u]||[],f=function(){var o={ti:"5037137"};o.q=w[u],w[u]=new UET(o),w[u].push("pageLoad")},n=d.createElement(t),n.src=r,n.async=1,n.onload=n.onreadystatechange=function(){var s=this.readyState;s&&s!=="loaded"&&s!=="complete"||(f(),n.onload=n.onreadystatechange=null)},i=d.getElementsByTagName(t)[0],i.parentNode.insertBefore(n,i)})(window,document,"script","//bat.bing.com/bat.js","uetq");</script><noscript><img src="//bat.bing.com/action/0?ti=5037137&Ver=2" height="0" width="0" style="display:none; visibility: hidden;" /></noscript>
</head>

<body style="background-color:#FDFEFF;" onLoad="loaded();">

  <div data-role="page" data-theme="a" data-add-back-btn="true" style="background-color:#FDFEFF;">


    <div data-role="header" data-theme="b" style="border-style:dashed;border-bottom-color: #BFE7FA;border-top: none;margin-top:4px;">
      <div align="" style="background-color:#FDFEFF;">

        <img src="images/head-mobile-rac1bc.png" width="350px" height="110px" title="Geditech.com" alt="Accueil" onClick="window.location='index.php';" style="margin-bottom:-1px\">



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
        <ins> <h1 style='font-size: 22px; margin-top: 14px; color:#00537A; '>Accueil <span style="font-size:18px;color:#F58219">Rachat crédit</span></h1></ins>
      </div>

      <h3><u>Comparer les offres :</u></h3>

      <p>Comment réduire ses mensualités de maniere efficasse ?</p>

      <p><u><b>Les outils :</b></u></p>
      <ul>
        <li>Des mensualités plus basses grâce a l'allongement des annuités</li>
        <li>Baisser les taux intérêts, réduits les mensualités (et permet de faire de belles économies) </li>
      </ul>

      <p>Le rachat de credit permet également d'obtenir une trésorerie supplémentaire. En renégociant vos credits ,vous retrouvé du pouvoir d'achat et donc une capacité a emprunter de nouveau pour l'achat d'une nouvelle voiture ou de toute autres besoins de consommation courante y compris pour réaliser des travaux !</p>

      <h2><u>Comaprer les offres !</u></h2>
      <ul>
        <li>- C'est bénéficier de plusieurs devis !</li>
        <li>- Choisir la meilleure offre !</li>

        <li>- Bénéficier du suivis d'un expert financié</li>
        <li>- Comparer l'ensemble des banques du marché en quelques clics !</li>
      </ul>
    </ul>

    <center><a href="formulairemobile.php">Simulation de RACHAT DE CREDIT</a></center>
    <h3>Les conditions pour réussir votre demande</h3>
    <p><u>Les garanties financières</u> restent la condition principale à l'octroi d'une restructuration. Le <strong>salaire</strong> de la personne est donc évalué mais également sa situation sociale et professionnelle .
      Si la personne est en <strong>CDI</strong> ou <strong>fonctionnaire</strong> depuis de nombreuses années on pourra considérer que ses revenus sont fixes et sûrs, s'il a des enfants à charges et s'il est marié le montant de ces revenus devra être plus important. En outre, si il est marié, il y aura probablement un <strong>co-emprunteur</strong> qui pourra apporter ses garanties au contrat. On examinera aussi les autres richesses de la personne si il est <strong>propriétaire</strong> par-exemple, car en cas d'impossibilité de rachat son bien pourra être hypothéqué. Le taux d'endettement ainsi que le reste à vivre du foyer (revenus-credits) sera également pris en compte.
      <br /> <br /> <u>Les éléments négatifs:</u> <br/> - Une personne ayant plusieurs <strong>impayés</strong> aura un dossier difficile à défendre , il pourra néanmoins intégrer ces dettes à son rachat, le courtier aura donc un travail plus difficile à faire pour valider la demande. <br/>-  Une personne <strong>interdit bancaire</strong> sera elle aussi dans une situation difficile bien que certaines banques (trés peu) peuvent accepter sous  certaines conditions. <br />  Les personnes <strong>sans emploi, les intermittants ou les personnes en CDD</strong> devront vraisemblablement faire appel à un co-emprunteur .  Le <strong>comportement</strong> du demandeur est également examiné par les banques. En effet les personnes ayant rapport aux jeux d'argent ne sont pas appréciés par les banquiers, au même titre que ceux qui tentent de dissimuler certaines dettes. Elles peuvent être vite considérées comme voulant tricher. <br /><br /><u>Un dossier bien rempli</u> <br /> Il est donc essentiel de bien remplir sa demande afin que votre dossier ne soit pas refoulé, vous éviterez ainsi de faire perdre du temps à vous-même et au banquier.<br /><br /><u>Anticipé</u><br />Souvent à cause d'un incident de la vie, les particuliers ont besoin de faire un rachat de crédit (une séparation, une perte de revenus, un arrêt de travail ..)
      Dans ce cas, le mieux est d'anticiper pour réagir au plus vite. On évitera ainsi l'accumulation de certaines créances et donc une situation qui peut vite devenir critique.
      Dans d'autres cas, le surendettement peut être le resultat de négligeances ou de l'accumulation de trop nombreux crédits. Là aussi ne laissez pas la situation devenir ingérable. Le cas échéant, il faudrait faire appel à la <strong>Banque de France</strong>, ce qui n'ait pas sans pénalités ou autres contrariétés. </p><br /><br /><br /><br /><br /><br />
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
