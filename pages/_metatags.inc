<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// switch
switch ($_file['filename']):
  case 'index':
  $html['meta_title'] = "";
  $html['meta_description'] = "";
  $html['meta_keywords'] = "";
  $html['meta_subject'] = "";
  break;


  case 'formulaire':
    $html['meta_title'] = "Simulation, devis, demande de rachat de credit en ligne";
    $html['meta_description'] = "";
    $html['meta_keywords'] = "";
    $html['meta_subject'] = "";
    break;


    case 'devis-en-ligne':
    $html['meta_title'] = "Les bonnes raisons pour faire un rachat de crédit en ligne";
    $html['meta_description'] = "Le rachat de crédit est une opération financière destinée à réduire le montant du remboursement mensuel du débiteur";
    $html['meta_keywords'] = "";
    $html['meta_subject'] = "";
    break;



    case 'rachat-credit-solutions':
    $html['meta_title'] = "Rachat de crédit immobilier proprietaires, hypothécaire locataire";
    $html['meta_description'] = "Les differents solutions de rachat de credit pour les proprietaires, les locataires, le réméré";
    $html['meta_keywords'] = "rachat de credit immobilier, rachat de pret hypothecaire, proprietaire, locataire, regroupement de pret, rachat crédit consommation";
    $html['meta_subject'] = "";
    break;

 case 'accepter-taux':
  $html['meta_title'] = "Les prets perso conditions d'acceptation bien choisir";
  $html['meta_description'] = "Pret perso qu'elle pret choisir ? qu'elle taux et sous qu'elle conditions ?";
  $html['meta_keywords'] = "credit, consommation, pret, personnel, renouvelable, revolving";
  $html['meta_subject'] = "";
  break;

    //case 'rachat-credit-professionnels':
    //        $html['meta_title'] = "Rachat de crédit pour les professionnels, fonctionnaire, profession libérale";
    //        $html['meta_description'] = "Certains organismes exigent plusieurs garanties avant de procéder à l’octroi de crédit à ces professions libérales, et que pour réaliser un rachat de crédit, le principe demeure";
    //        $html['meta_keywords'] = "";
    //        $html['meta_subject'] = "";
    //        break;

    case 'credit-immobilier':
    $html['meta_title'] = "credit immobilier, renégociation de credit , pret hypothequaire ";
    $html['meta_description'] = "financer un emprunt immobilier,  étudier les différentes formules de crédit pour trouver celle répondant au mieux à votre capacité financière (credit immobilier, renégociation ..) ";
    $html['meta_keywords'] = "prets complémentaires, taux d’endettement maximum, taux d’endettement maximum";
    $html['meta_subject'] = "";
    break;


    case 'surendettement':
    $html['meta_title'] = "Surendettement banque de france commission de surendettement";
    $html['meta_description'] = "Trop de credit en cours, en situation de surendettement ? existe t'il une solution autre que la banque de france ? le regroupement de credit en est une !";
    $html['meta_keywords'] = "surendettement, banque de france, commission de surendettement";
    $html['meta_subject'] = "";
    break;


    case 'documents-a-fournir':
    $html['meta_title'] = "Document a fournir dossier de rachat de pret ou de surendettement";
    $html['meta_description'] = "Pour realiser un dossier de rachat de pret ou de surendettement, il est nécéssaire de regrouper un certaine nombre de documents qui atteste votre situation aupres des banques";
    $html['meta_keywords'] = "document, dossier, surendettement, rachat de credit, pieces justificatives";
    $html['meta_subject'] = "";
    break;


    case 'legislation':
    $html['meta_title'] = "Legislation rachat de credit, loi surendettement";
    $html['meta_description'] = "Le devoir d’informer le client sur les conséquences de son choix fait partie d’autres obligations que la Loi Lagarde impose aux établissements bancaires et financiers";
    $html['meta_keywords'] = "";
    $html['meta_subject'] = "";
    break;


    case 'contact':
    $html['meta_title'] = "Contactez-nous par mail";
    $html['meta_description'] = "Pour avoir de plus amples informations ou toutes autres demandes, vous pouvez nous contacter via le formulaire ci-dessous";
    $html['meta_keywords'] = "contact";
    $html['meta_subject'] = "";
    break;


    case 'courtiers-banques-partenaires':
    $html['meta_title'] = "Courtier crédit, intermediaire de banques ? Devenez partenaire";
    $html['meta_description'] = "Le principe est la mises en relation d'un client avec plusieurs courtiers afin que plusieurs devis lui soit remis";
    $html['meta_keywords'] = "courtier de banques, courtier, courtiers, IOB, intermediaire de banques";
    $html['meta_subject'] = "";
    break;


    case 'taux-rachat-credit':
    $html['meta_title'] = "Les taux du rachat de crédit et le principe du remboursement";
    $html['meta_description'] = "Il s’agit d’un taux brut, il sert de base au calcul des intérêts à rembourser. Durant le calcul, les frais inhérents au dossier ne sont pas pris en considération";
    $html['meta_keywords'] = "";
    $html['meta_subject'] = "";
    break;


    case 'assurances-credit':
    $html['meta_title'] = "L’assurance de pret, de rachat de credit devis";
    $html['meta_description'] = "Bien que ce ne soit pas une obligation légale, il arrive que la souscription d’une assurance de crédit soit réclamée avant tout octroi d’emprunt";
    $html['meta_keywords'] = "assurance credit, assurance de pret, assurance rachat de credit, banque, devis, emprunteur, assureur";
    $html['meta_subject'] = "";
    break;


    case 'rachatcredit-poste-axa-gmf':
    $html['meta_title'] = "rachat de credit La poste, GMF banque postale ";
    $html['meta_description'] = " Banque  habilitées à effectuer toutes opérations bancaires : crédit, rachat de crédit, bourse, épargne, placement (GMF, la banque postale..)";
    $html['meta_keywords'] = "";
    $html['meta_subject'] = "";
    break;


case 'rachat-credit-axa':
  $html['meta_title'] = "Axa banque rachat de credit";
    $html['meta_description'] = " Le groupe axa propose de regouper vos crédits";
    $html['meta_keywords'] = "Axa banque, regroupemet de credit";
    $html['meta_subject'] = "";
    break;
    /**

    *   case 'rachat-credit-gmf':
    *         $html['meta_title'] = "Rachat de credit GMF, Garantie Mutuelle des Fonctionnaires";
    *         $html['meta_description'] = "Outre la possibilit?de réduire le montant de vos mensualités actuelles, vous obtenez une réponse de principe en 7 minutes ainsi qu’un financement rapide.";
    *         $html['meta_keywords'] = "";
    *         $html['meta_subject'] = "";
    *         break;


    *     case 'rachat-credit-la-poste':
    *         $html['meta_title'] = "Rachat de credit la poste, la Banque Postale, conseil financier";
    *         $html['meta_description'] = "Le rachat de credit par la Banque Postale, héritière des services financiers de La Poste .";
    *         $html['meta_keywords'] = "rachat de credit la poste, regroupement de pret la banque postale";
    *         $html['meta_subject'] = "";
    *         break;
    */


    case 'simulation-assurance-pret':
    $html['meta_title'] = "Simulation assurance de prêt";
    $html['meta_description'] = "";
    $html['meta_keywords'] = "simulation assurance, devis assurance, simulation assurance prets, devis assurance pret";
    $html['meta_subject'] = "";
    break;
    
case 'temoignages-regional-rachat-credit':
   if ($request->get('_region') == 'bretagne' and isset($_regions)) {
      $html['meta_title'] = " ".$_regions[$request->get('_region')][0]." Rennes, Brest .. témoignages, avis clients";
      $html['meta_description'] = "Découvrez les avis et témoignages des clients en ".$_regions[$request->get('_region')][0]." region bretagne ayant obtenu un solution de rachat de crédits grâce aux courtiers et IOB.";
      $html['meta_keywords'] = "temoignage rachat credit ".$_regions[$request->get('_region')][0].", témoignages rachat de crédits, témoignage ".$request->get('_region').", témoignages courtiers bancaires";
      $html['meta_subject'] = "";
    }

 elseif ($request->get('_region') == 'alsace' and isset($_regions)) {
      $html['meta_title'] = "Rachat de credit ".$_regions[$request->get('_region')][0]." Strasbourg, l 	Mulhouse .. témoignages, avis clients";
      $html['meta_description'] = "Découvrez les avis et témoignages des clients en ".$_regions[$request->get('_region')][0]." region nouvelle aquitaine ayant obtenu un solution de rachat de crédits grâce aux courtiers et IOB.";
      $html['meta_keywords'] = "temoignage rachat credit ".$_regions[$request->get('_region')][0].", témoignages rachat de crédits, témoignage ".$request->get('_region').", témoignages courtiers bancaires";
      $html['meta_subject'] = "";
    }

   elseif ($request->get('_region') == 'aquitaine' and isset($_regions)) {
      $html['meta_title'] = "".$_regions[$request->get('_region')][0]." Bordeaux, La rochelle .. témoignages, avis clients rachat credit";
      $html['meta_description'] = "Découvrez les avis et témoignages des clients en ".$_regions[$request->get('_region')][0]." region nouvelle aquitaine ayant obtenu un solution de rachat de crédits grâce aux courtiers et IOB.";
      $html['meta_keywords'] = "temoignage rachat credit ".$_regions[$request->get('_region')][0].", témoignages rachat de crédits, témoignage ".$request->get('_region').", témoignages courtiers bancaires";
      $html['meta_subject'] = "";
    }
    
   
   elseif ($request->get('_region') == 'ile-de-france' and isset($_regions)) {
      $html['meta_title'] = "Rachat de credit ".$_regions[$request->get('_region')][0]." Paris, témoignages, avis clients";
      $html['meta_description'] = "Découvrez les avis et témoignages des clients en ".$_regions[$request->get('_region')][0]." region parisienne ayant obtenu un solution de rachat de crédits grâce aux courtiers et IOB.";
      $html['meta_keywords'] = "temoignage rachat credit ".$_regions[$request->get('_region')][0].", témoignages rachat de crédits, témoignage ".$request->get('_region').", témoignages courtiers bancaires";
      $html['meta_subject'] = "";
    }
    elseif ($request->get('_region') != '' and isset($_regions)) {
      $html['meta_title'] = "Rachat de credit ".$_regions[$request->get('_region')][0]." témoignages, avis clients";
      $html['meta_description'] = "Découvrez les avis et témoignages des clients en ".$_regions[$request->get('_region')][0]." ayant obtenu un solution de rachat de crédits grâce aux courtiers et IOB.";
      $html['meta_keywords'] = "temoignage rachat credit ".$_regions[$request->get('_region')][0].", témoignages rachat de crédits, témoignage ".$request->get('_region').", témoignages courtiers bancaires";
      $html['meta_subject'] = "";
    }
    else {
      $html['meta_title'] = "Témoignages, avis clients rachat de crédits courtiers ";
      $html['meta_description'] = "Découvrez les avis et témoignages des clients ayant obtenu un solution de rachat de crédits adapté à leurs besoins grâce aux courtiers et IOB.";
      $html['meta_keywords'] = "temoignage rachat credit, témoignages rachat de crédits, témoignage Geditech, témoignages courtiers bancaires";
      $html['meta_subject'] = "";
    }
    break;


    case 'mentions-legales':
    $html['meta_title'] = "Mentions légales";
    $html['meta_description'] = "Mention legale de la société Geditech";
    $html['meta_keywords'] = "mention legale";
    $html['meta_subject'] = "";
    break;

    case 'rachat-credit-professionnels':
    $html['meta_title'] = "Rachat de credit CDI fonctionnaires liberaux professionnels  ";
    $html['meta_description'] = "Réorganiser ses credits, quand on est de profession liberale, fonctionnaire ou salarié, qu'elles sont les recours ? regroupement de credit pour les sociétés et les professions independantes ";
    $html['meta_keywords'] = "Rachat de credit, professionnel, société, profession, independante, regroupement de pret, fonctionnaire ";
    $html['meta_subject'] = "";
    break;

    case 'defiscaliser':
    $html['meta_title'] = "Defiscaliser impots Immobilier defiscalisation Loi Pinel";
    $html['meta_description'] = "Grâce à l'immobilier vous avez la possibilité de defiscaliser vos revenus. La loi Pinel permet nottament la defiscalisation de vos revenus";
    $html['meta_keywords'] = "Defiscalisation, Loi Pinel, defiscaliser, revenus, Impots, Immobilier, Neuf";
    $html['meta_subject'] = "";
    break;


    case 'plan-site':
    $html['meta_title'] = "Plan du site";
    $html['meta_description'] = "Cette page vous présente le plan du site. Vous pouvez y trouver toutes les pages indispensables pour bien naviguer sur le site";
    $html['meta_keywords'] = "";
    $html['meta_subject'] = "";
    break;


    case 'financement-projet':
    $html['meta_title'] = "Financement de projets personnel tresorerie supplementaires  ";
    $html['meta_description'] = "Besoins de réaliser un nouveau projet, besoins d'un financement ? les solutions de financements existantes";
    $html['meta_keywords'] = "financer, projet, tresorerie, argent, budget, credit";
    $html['meta_subject'] = "";
    break;


    case 'rachat-credit-sans-garantie':
    $html['meta_title'] = "Rachat de credit sans garantie, cessions sur salaire, caution solidaire";
    $html['meta_description'] = "Le rachat de crédit sans garantie s’applique aux locataires ou propriétaires n’ayant pas souscrit de prêt immobilier, ou alors avec un crédit immobilier conservé";
    $html['meta_keywords'] = "Rachat de credit sans garantie, cessions sur salaire, caution solidaire, crédit immobilier conservé";
    $html['meta_subject'] = "";
    break;

    case 'calculette':
    $html['meta_title'] = "Calcul mensualités de pret immobilier calculette frais de notaire ";
    $html['meta_description'] = "Comment calculer mes mensualités de credit immobilier, taux , mensualités, assurances frais de notaire, calculette pour l'estimmation de votre pret immobilier";
    $html['meta_keywords'] = "Calcul, calculer, pret immobilier, frais de notaire, taux d'interet, credit, mensualités, coût";
    $html['meta_subject'] = "";
    break;


    case 'aides-pret-immobilier':
    $html['meta_title'] = "Differentes aides credit immobilier, pret pas, taux zero, conventionné, cel";
    $html['meta_description'] = "Ce résultat est possible grâce à l’application d’un taux de remboursement unique, négocié et adapté aux besoins du débiteur";
    $html['meta_keywords'] = "aides credit immobilier, taux de remboursement unique, Prêt à taux zéro plus, Prêt Accession Sociale, Prêt Conventionné, Prêt CEL et PEL, Prêt 1% employeur, Prêt relais, Prêt multipalier, Prêt in fine";
    $html['meta_subject'] = "Technique bancaire qui consiste à regrouper plusieurs dettes en cours";
    break;

    case 'renegociation-credit_immobilier2014':
    $html['meta_title'] = "renégociation de credit immobilier, taux, mensualités";
    $html['meta_description'] = "Diminuer ses mensualités de credits grace a la renégociation des taux de credits immobilier";
    $html['meta_keywords'] = "renégociation, credit, immobilier, taux, mensualités";
    $html['meta_subject'] = "";
    break;
    /*
    case '':
    $html['meta_title'] = "";
    $html['meta_description'] = "";
    $html['meta_keywords'] = "";
    $html['meta_subject'] = "";
    break;
    */

  endswitch;


  // fix
  empty($html['meta_title']) and $html['meta_title'] = "Geditech Rachat de crédit, regroupement de credits en France ";
  #empty($html['meta_title']) and $html['meta_title'] = "GEDITECH Rachat de credit devis en ligne mises en relation";
  empty($html['meta_description']) and $html['meta_description'] = "GEDITECH est en relation avec de nombreux courtiers de banques afin de vous fournir plusieurs de devis de regroupement de credit ou de renégociation de pret. Geditech MIOB en credit immobilier";
  empty($html['meta_keywords']) and $html['meta_keywords'] = "geditech.com, rachat de crédit, rachat des crédits, surendettement, assurance prêt, profession libérale, IOB et courtiers de banques, crédit consommation, credit immobilier, pret hypothecaire";
  empty($html['meta_subject']) and $html['meta_subject'] = "Rachat de credit devis en ligne mises en relation";
