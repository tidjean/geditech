/* savoir comme bien de fois une fiche à été vendue via script_courtier sauf courtier idcli = 100 et hors relances */
SELECT
    `ident` as `#`,
    `email`,
    `date`,
    `num` as `provenance`,
    IF( LOWER(`Logement`) LIKE '%%ocataire%%', 'locataire', IF(LOWER(`Logement`) LIKE '%%ropri%%', 'proprietaire', 'autre') ) as `fiche`,
    (ROUND((LENGTH(`sDistribution`) - LENGTH(REPLACE(`sDistribution`, ' ok}', ''))) / LENGTH(' ok}')) - IF(`sDistribution` LIKE '%{100 ok}%', 1, 0)) as `ventes`,
    `Logement` as `_logement`,
    `sDistribution` as `_sdistribution`
FROM `dossier`
WHERE `sDistribution` != ''
AND `sDistribution` NOT LIKE '%VIDE%'
AND `sDistribution` NOT LIKE '%DOUBLON%'
AND `sDistribution` NOT LIKE '%0000-00-00%'
AND `sDistribution` NOT LIKE '%devisprox%'
AND `sDistribution` LIKE '% ok}%'
AND `num` != 'Geditech'
/*AND `num` = 'nouvodepart.com'*/
ORDER BY `date` DESC;



DROP TABLE IF EXISTS `stats_leads_vendus`;
CREATE TABLE IF NOT EXISTS `stats_leads_vendus` (
  `id` mediumint(5) unsigned NOT NULL auto_increment,
  `code_courtier` varchar(50) NOT NULL,
  `ident` mediumint(5) unsigned NOT NULL,
  `email` varchar(120) NOT NULL,
  `vendu_le` date NOT NULL,
  `prix` decimal(10,2) unsigned NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `row` (`code_courtier`, `ident`)
) TYPE=MyISAM COMMENT='statistiques sur les leads vendus aux courtiers';



DROP TABLE IF EXISTS `leads_assurance_pret`;
CREATE TABLE IF NOT EXISTS `leads_assurance_pret` (
  `id` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
-- coordonnées
  `email` varchar(100) NOT NULL COMMENT 'email',
  `telephone` varchar(14) DEFAULT NULL COMMENT 'telephone',
  `mobile` varchar(14) DEFAULT NULL COMMENT 'mobile',
  `adresse` varchar(100) DEFAULT NULL COMMENT 'adresse',
  `codepostal` varchar(5) DEFAULT NULL COMMENT 'code postal',
  `ville` varchar(100) DEFAULT NULL COMMENT 'ville',
-- emprunteur
  `civilite` enum('Mr', 'Mlle', 'Mme') DEFAULT NULL COMMENT 'civilite: Mr;Mlle;Mme',
  `nom` varchar(30) NOT NULL DEFAULT 'no name' COMMENT 'nom',
  `prenom` varchar(60) DEFAULT NULL COMMENT 'prenom',
  `datenaissance` date DEFAULT NULL COMMENT 'date naissance',
  `fumeur` enum('0', '1') NOT NULL DEFAULT '0' COMMENT 'fumeur',
  `profession` varchar(50) DEFAULT NULL COMMENT 'profession',
  `statut` varchar(50) DEFAULT NULL COMMENT 'statut',
-- emprunteur autres
  `optionSenior` varchar(30) NOT NULL DEFAULT 'undefined' COMMENT 'optionSenior',
  `epargne` varchar(6) DEFAULT '0' COMMENT 'epargne',
  `manuel` enum('0', '1') NOT NULL DEFAULT '0' COMMENT 'manuel',
  `hauteur` enum('0', '1') NOT NULL DEFAULT '0' COMMENT 'hauteur',
  `nbkm` enum('0', '1') NOT NULL DEFAULT '0' COMMENT 'nb km',
  `formule` varchar(30)/*enum('DC - PTIA', 'DC - PTIA - IPT - ITT', 'DC - PTIA - IPT - ITT - PE')*/ NOT NULL /*DEFAULT 'DC - PTIA'*/ COMMENT 'formule: DC - PTIA;DC - PTIA - IPT - ITT;DC - PTIA - IPT - ITT - PE',
-- co-emprunteur
  `civilite_coemprunteur` enum('Mr', 'Mlle', 'Mme') DEFAULT NULL COMMENT 'civilite: Mr;Mlle;Mme',
  `nom_coemprunteur` varchar(30) DEFAULT NULL COMMENT 'nom',
  `prenom_coemprunteur` varchar(60) DEFAULT NULL COMMENT 'prenom',
  `datenaissance_coemprunteur` date DEFAULT NULL COMMENT 'date naissance',
  `fumeur_coemprunteur` enum('0', '1') DEFAULT NULL COMMENT 'fumeur',
  `profession_coemprunteur` varchar(50) DEFAULT NULL COMMENT 'profession',
  `statut_coemprunteur` varchar(50) DEFAULT NULL COMMENT 'statut',
-- co-emprunteur autres
  `optionSenior_coemprunteur` varchar(30) NOT NULL DEFAULT 'undefined' COMMENT 'optionSenior',
  `epargne_coemprunteur` varchar(6) DEFAULT '0' COMMENT 'epargne',
  `manuel_coemprunteur` enum('0', '1') DEFAULT NULL COMMENT 'manuel',
  `hauteur_coemprunteur` enum('0', '1') DEFAULT NULL COMMENT 'hauteur',
  `nbkm_coemprunteur` enum('0', '1') DEFAULT NULL COMMENT 'nb km',
  `formule_coemprunteur` varchar(30)/*enum('DC - PTIA', 'DC - PTIA - IPT - ITT', 'DC - PTIA - IPT - ITT - PE')*/ DEFAULT NULL COMMENT 'formule: DC - PTIA;DC - PTIA - IPT - ITT;DC - PTIA - IPT - ITT - PE',
-- autres
  `situationprojet` varchar(20) NOT NULL DEFAULT 'Debut' COMMENT 'situationProjet: Debut;Recherche;Compromis',
  `autreproduits` varchar(30) NOT NULL DEFAULT 'undefined' COMMENT 'autreProduits',
  `nb_prets` tinyint(2) NOT NULL DEFAULT '1' COMMENT 'nb prets',
  `montant_total_prets` mediumint(6) NOT NULL DEFAULT '0' COMMENT 'montant total des prets',
--  `nb_emprunteur` enum('1', '2') NOT NULL DEFAULT '1' COMMENT 'nb emprunteurs',
--  `randomStr` varchar(20) NOT NULL COMMENT 'randomStr (alias UUID())',
  `commentaire` tinytext DEFAULT NULL COMMENT 'commentaire',
  `saved_on` datetime NOT NULL COMMENT 'recorded at',
-- prets
  `pret_type_1` varchar(30) DEFAULT NULL COMMENT 'type pret 1',
  `pret_duree_1` tinyint DEFAULT NULL COMMENT 'duree pret 1',
  `pret_montant_1` mediumint(6) DEFAULT NULL COMMENT 'montant pret 1',
  `pret_quotite_1` tinyint DEFAULT NULL COMMENT 'duree pret 1',
  `pret_type_2` varchar(30) DEFAULT NULL COMMENT 'type pret 2',
  `pret_duree_2` tinyint DEFAULT NULL COMMENT 'duree pret 2',
  `pret_montant_2` mediumint(6) DEFAULT NULL COMMENT 'montant pret 2',
  `pret_quotite_2` tinyint DEFAULT NULL COMMENT 'duree pret 2',
  `pret_type_3` varchar(30) DEFAULT NULL COMMENT 'type pret 3',
  `pret_duree_3` tinyint DEFAULT NULL COMMENT 'duree pret 3',
  `pret_montant_3` mediumint(6) DEFAULT NULL COMMENT 'montant pret 3',
  `pret_quotite_3` tinyint DEFAULT NULL COMMENT 'duree pret 3',
  `pret_type_4` varchar(30) DEFAULT NULL COMMENT 'type pret 4',
  `pret_duree_4` tinyint DEFAULT NULL COMMENT 'duree pret 4',
  `pret_montant_4` mediumint(6) DEFAULT NULL COMMENT 'montant pret 4',
  `pret_quotite_4` tinyint DEFAULT NULL COMMENT 'duree pret 4',
  `pret_type_5` varchar(30) DEFAULT NULL COMMENT 'type pret 5',
  `pret_duree_5` tinyint DEFAULT NULL COMMENT 'duree pret 5',
  `pret_montant_5` mediumint(6) DEFAULT NULL COMMENT 'montant pret 5',
  `pret_quotite_5` tinyint DEFAULT NULL COMMENT 'duree pret 5',
  PRIMARY KEY (`id`),
--  UNIQUE KEY `email` (`email`),
  KEY `emprunteur` (`nom`, `prenom`),
  KEY `coemprunteur` (`nom_coemprunteur`, `prenom_coemprunteur`)
) ENGINE=MyISAM DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci ROW_FORMAT=DYNAMIC COMMENT='leads assurance pret';




DROP TABLE IF EXISTS `temoignages`;
CREATE TABLE IF NOT EXISTS `temoignages` (
  `id` mediumint(5) unsigned NOT NULL auto_increment,
  `nom` varchar(30) NOT NULL DEFAULT 'Anonyme' COMMENT 'nom',
  `prenom` varchar(60) DEFAULT NULL COMMENT 'prenom',
  `email` varchar(120) NOT NULL COMMENT 'email',
  `password` varchar(10) NOT NULL COMMENT 'mot de passe',
  `code_postal` varchar(5) DEFAULT NULL COMMENT 'code postal',
  `ville` varchar(50) DEFAULT NULL COMMENT 'nom de la ville',
  `region` varchar(120) DEFAULT NULL COMMENT 'region SEO',
  `courtier` varchar(100) DEFAULT NULL COMMENT 'courtier',
  `mens_avant` mediumint(4) DEFAULT NULL COMMENT 'mensualite avant',
  `mens_apres` mediumint(4) DEFAULT NULL COMMENT 'mensualite apres',
  `contenu` text DEFAULT NULL COMMENT 'texte',
  `statut` enum('valide', 'brouillon', 'vide') NOT NULL DEFAULT 'vide' COMMENT 'statut',
  `deactivated` enum('yes', 'no') NOT NULL DEFAULT 'yes' COMMENT 'deactivated',
  `mail_sended` datetime DEFAULT NULL COMMENT 'mail envoyé le',
  `created_on` datetime DEFAULT NULL COMMENT 'ajouté le',
  PRIMARY KEY  (`id`),
  UNIQUE KEY `email` (`email`)
) TYPE=MyISAM COMMENT='temoignages clients';



