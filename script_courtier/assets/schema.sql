-- -- -- -- -- -- --

SET SQL_MODE = 'REAL_AS_FLOAT,PIPES_AS_CONCAT,ANSI_QUOTES,IGNORE_SPACE';

SET NAMES `utf8`;

SET CHARACTER SET `utf8`;

SET COLLATION_CONNECTION = 'utf8_general_ci';

SET COLLATION_SERVER = 'utf8_general_ci';

SET CHARACTER_SET_SERVER = 'utf8';

SET CHARACTER_SET_DATABASE = 'utf8';

DROP DATABASE IF EXISTS `script_broker`;

CREATE DATABASE IF NOT EXISTS `script_broker` CHARACTER SET `utf8` DEFAULT CHARACTER SET `utf8` COLLATE `utf8_general_ci` DEFAULT COLLATE `utf8_general_ci`;

USE `script_broker`;

ALTER DATABASE `script_broker` CHARACTER SET `utf8` DEFAULT CHARACTER SET `utf8` COLLATE `utf8_general_ci` DEFAULT COLLATE `utf8_general_ci`;

-- -- -- -- -- -- --


DROP TABLE IF EXISTS `sc_suppliers`;
CREATE TABLE IF NOT EXISTS `sc_suppliers` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `name` varchar(50) NOT NULL DEFAULT 'no name' COMMENT 'name',
  `type` enum('adwords', 'mailing', 'affiliated', 'broker', 'self') NOT NULL DEFAULT 'self' COMMENT 'type',
  `email` varchar(150) NOT NULL DEFAULT 'email@domaine.tld' COMMENT 'email/username',
  `password` varchar(8) NOT NULL COMMENT 'password',
  `deactivated` enum('yes', 'no') NOT NULL DEFAULT 'yes' COMMENT 'deactivated row',
  `deleted` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'deleted row',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`email`),
  KEY `name` (`name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='suppliers leads';


DROP TABLE IF EXISTS `sc_filtres_suppliers`;
CREATE TABLE IF NOT EXISTS `sc_filtres_suppliers` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_supplier` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of supplier',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `name` varchar(120) NOT NULL DEFAULT 'default' COMMENT 'filter name',
  `id_criteria` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of criteria',
  `operator` enum('>', '=', '<', '!=', 'REGEXP', 'NOT REGEXP', 'LIKE', 'NOT LIKE') NOT NULL COMMENT 'operator',
  `values` tinytext NOT NULL COMMENT 'value(s)',
--  `clause` TEXT NOT NULL COMMENT 'part string of where clause on sql query - default: TRUE',
  `start_date` date NOT NULL COMMENT 'valid from date',
  `end_date` date DEFAULT NULL COMMENT 'valid until date',
  `start_time` time DEFAULT NULL  COMMENT 'valid from time',
  `end_time` time DEFAULT NULL COMMENT 'valid until time',
  `hidden` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'hidden row to supplier',
  `created_on` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'created on',
  `deleted` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'deleted row',
  PRIMARY KEY (`id`),
  KEY `name` (`name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='filter list for suppliers leads';


DROP TABLE IF EXISTS `sc_affiliations`;
CREATE TABLE IF NOT EXISTS `sc_affiliations` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_supplier` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of affiliated',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `name` varchar(50) NOT NULL DEFAULT 'no name' COMMENT 'name',
  `hostname` varchar(70) NOT NULL COMMENT 'domain name with out "www."',
  `url_referer` tinytext DEFAULT NULL COMMENT 'url referer',
  `reference` varchar(10) DEFAULT NULL COMMENT 'reference if affiliated or adwords',
  `old_id` mediumint(8) unsigned DEFAULT NULL COMMENT 'old unique identifier (sequential)',
  `deleted` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'deleted row',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`id_supplier`, `id_product`, `hostname`, `reference`),
  KEY `name` (`name`),
  KEY `hostname` (`hostname`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='affiliated websites';


DROP TABLE IF EXISTS `sc_criteria_leads`;
CREATE TABLE IF NOT EXISTS `sc_criteres_leads` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `label` varchar(130) NOT NULL COMMENT 'name of critere',
  `code_php` varchar(30) NOT NULL COMMENT 'key reconized in PHP source code',
  `formfield` enum('range', 'list', 'text', 'radio') NOT NULL DEFAULT 'text' COMMENT 'type of formfield',
  `values` text NOT NULL COMMENT 'value(s)',
  `operator` enum('>', '=', '<', '!=', 'REGEXP', 'NOT REGEXP', 'LIKE', 'NOT LIKE') NOT NULL COMMENT 'operator',
  `sql_fields` tinytext DEFAULT NULL COMMENT 'champs SQL concernes',
  `comments` tinytext DEFAULT NULL COMMENT 'comments',
  `deactivated` enum('yes', 'no') NOT NULL DEFAULT 'yes' COMMENT 'deactivated row',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`id_product`, `code_php`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='the criteria of leads';


DROP TABLE IF EXISTS `sc_products`;
CREATE TABLE IF NOT EXISTS `sc_products` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `name` varchar(30) NOT NULL DEFAULT 'unknown' COMMENT 'name of product',
  `sql_sale_table` varchar(50) NOT NULL COMMENT 'name of SQL table used for sale (without prefix)',
  `code_php` varchar(20) NOT NULL COMMENT 'key reconized in PHP source code',
  `sales_limit` enum('1', '2', '3', '4', '5', '6', '7', 'auto') NOT NULL DEFAULT '5' COMMENT 'nombre des ventes maximum',
  `force_sales_limit` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'ignore le nombre des ventes maximum (+2/3)',
  `lifetime_lead` enum('3', '4', '5', '6', '7') NOT NULL DEFAULT '3' COMMENT 'durée de vie d`un lead (jours)',
  `deleted` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'deleted row',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`name`),
  UNIQUE KEY `code_php` (`code_php`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='liste des produits traités par cette plateforme (type de leads et formulaires)';

LOCK TABLES `sc_settings` WRITE;
INSERT INTO `sc_products` (`name`, `sql_table`, `code_php`, `sales_limit`, `lifetime_lead`) VALUES
('leads conso', 'leads_conso', 'conso', '5', '3'),
('leads immo', 'leads_hypo', 'hypo', '3', '5');
UNLOCK TABLES;


DROP TABLE IF EXISTS `sc_brokers`;
CREATE TABLE IF NOT EXISTS `sc_brokers` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `uuid` varchar(8) NOT NULL COMMENT 'universally unique identifier',
  `code_courtier` varchar(20) DEFAULT NULL COMMENT 'code broker from old DB',
  `type` enum('?', '0-owner', '1-broker', '2-reseller', '3-demo') NOT NULL DEFAULT '?' COMMENT 'type bussines',
  `fullname` varchar(90) NOT NULL DEFAULT 'no name' COMMENT 'full name/bussines name',
  `email` varchar(120) NOT NULL COMMENT 'email address',
  `password` varchar(8) NOT NULL COMMENT 'password encoded/encrypted',
  `created_on` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'created on',
  `logged_on` datetime DEFAULT NULL COMMENT 'logged on',
  `lostpass_on` date DEFAULT NULL COMMENT 'date of lost password',
  `order` tinyint(2) unsigned NOT NULL DEFAULT '1' COMMENT 'order queue',

  `limit_reached_broker` tinyint(8) unsigned DEFAULT NULL COMMENT 'wait until the boundary of the previous element, is reached',
  `interval_lead_doubloon` tinyint(2) unsigned NOT NULL DEFAULT '12' COMMENT 'number of months when a lead has considered a doubloon',
  `sell_leads_yesterday` enum('00', '23', '22', '21', '20', '19', '18') NOT NULL DEFAULT '00' COMMENT 'vends les leads depuis hier à',
  `last_mail_cron_alert` datetime DEFAULT NULL COMMENT 'date and time of last sended mail',
  `counter_mail_cron_alert` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT 'counter of alerts by mail on cron',

  `deactivated` enum('yes', 'no') NOT NULL DEFAULT 'yes' COMMENT 'deactivated',
  `deleted` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'deleted',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uuid` (`uuid`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`),
  KEY `fullname` (`fullname`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='brokers list';


DROP TABLE IF EXISTS `sc_products_brokers`;
CREATE TABLE IF NOT EXISTS `sc_products_brokers` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_broker` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of broker',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `type` enum('?', '1-exclusif', '2-partage') NOT NULL DEFAULT '?' COMMENT 'type',
  `clause` TEXT NOT NULL COMMENT 'part string of where clause on sql query - default: TRUE',
  `daily_quota_min` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT 'minim daily limit of sending leads',
  `daily_quota_max` tinyint(3) unsigned NOT NULL DEFAULT '255' COMMENT 'maxim daily limit of sending leads',
  `ratio_auto2manual` enum('100', '90', '80', '70', '60', '50', '40', '30', '20', '10', '0') NOT NULL DEFAULT '100' COMMENT 'pourcent of total sales in mode auto',
  `hourly_quota` tinyint(2) unsigned NOT NULL DEFAULT '0' COMMENT 'maxim hourly limit of sending leads',
  `weekly_quota` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT 'maxim weekly limit of sending leads',
  `monthly_quota` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT 'maxim monthly limit of sending leads',
  `interval_older` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT 'minutes interval entre la reception du lead et sa vente',

  `prix` DECIMAL(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT 'prix of each lead that passed this filter',
  `prix_manual_sale` DECIMAL(10,2) unsigned DEFAULT NULL COMMENT 'prix of each lead sold manually',
  `prix_manual_purchase` DECIMAL(10,2) unsigned DEFAULT NULL COMMENT 'prix of each lead purchase manually',

  `reduction` DECIMAL(5,2) unsigned DEFAULT NULL COMMENT '(%) reduction applique sur le total des leads vendu pour ce produit',

  `start_date` date NOT NULL COMMENT 'valid from date',
  `end_date` date DEFAULT NULL COMMENT 'valid until date',
  `validity_daily` varchar(27) DEFAULT 'Mon|Tue|Wed|Thu|Fri|Sat|Sun' COMMENT 'on days when this row is allowed (3chr)',
  `start_time` time DEFAULT NULL  COMMENT 'valid from time',
  `end_time` time NOT NULL DEFAULT '23:59:59' COMMENT 'valid until time', /* câmpul ãsta nu trebuie editat, eviti erori */
  `monday_leads_weekend` enum('Sat+Sun', 'Sun', 'deactivated') NOT NULL DEFAULT 'deactivated' COMMENT 'on monday also buys the leads being received during the last weekend',
  `daily_quota_weekend` tinyint(3) unsigned DEFAULT NULL COMMENT 'daily quota limit of leads received during the last weekend',
  `skip_first_weekend` enum('yes', 'no') NOT NULL DEFAULT 'yes' COMMENT 'skip leads from first weekend',
  `interval_sale` tinyint(2) unsigned NOT NULL DEFAULT '0' COMMENT 'pause between sales (minutes)',
  `sell_leads_yesterday` time DEFAULT NULL COMMENT 'sell ​​the leads received the day before',
  `limit_sales_cron` tinyint(2) unsigned NOT NULL DEFAULT '10' COMMENT 'limit automatic sales by cron',
  `export_method` enum('deactivated', 'url', 'webservice') NOT NULL DEFAULT 'deactivated' COMMENT 'export method',

  `export_fields` text NOT NULL COMMENT 'le nom des champs à exporter',
  `last_export` datetime DEFAULT NULL COMMENT 'date and time of last export',

  `status` enum('pending', 'enabled', 'deactivated') NOT NULL DEFAULT 'pending' COMMENT 'status row',
  `notify_mail` enum('no', 'broker', 'admin', 'both') NOT NULL DEFAULT 'no' COMMENT 'notify broker and/or admin when new leads passed this filter',
  `created_on` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'created on',
  `deleted` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'deleted row',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`id_broker`, `id_product`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='list of products for each broker';


DROP TABLE IF EXISTS `sc_criteres_products_brokers`;
CREATE TABLE IF NOT EXISTS `sc_criteres_products_brokers` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product parent',
  `label` varchar(130) NOT NULL COMMENT 'nom du critére',
  `order` tinyint(2) unsigned NOT NULL DEFAULT '99' COMMENT 'when more than one define order passed', /* pentru optimizare php tine cont de acest camp */
  `id_critere` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of critere',
  `operator` enum('>', '=', '<', '!=', 'REGEXP', 'NOT REGEXP', 'LIKE', 'NOT LIKE') NOT NULL COMMENT 'opérator',
  `values` varchar(100) NOT NULL COMMENT 'valeur(s)',
  `comments` tinytext DEFAULT NULL COMMENT 'comments',
  `order` tinyint(3) unsigned NOT NULL DEFAULT '99' COMMENT 'when more than one define order',
  `start_date` date DEFAULT NULL COMMENT 'valid from date',
  `end_date` date DEFAULT NULL COMMENT 'valid until date',
  `start_time` time DEFAULT NULL  COMMENT 'valid from time',
  `end_time` time DEFAULT NULL COMMENT 'valid until time',
  `hidden` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'hidden row to broker',
  `deactivated` enum('yes', 'no') NOT NULL DEFAULT 'yes' COMMENT 'deactivated row',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`id_filter`, `id_critere`, `operator`, `start_date`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='critére des filtres des brokers';


DROP TABLE IF EXISTS `sc_filtres_standard`;
CREATE TABLE IF NOT EXISTS `sc_filtres_standard` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `field` varchar(50) NOT NULL COMMENT 'field name',
  `operator` enum('>', '=', '<', '!=', 'REGEXP', 'NOT REGEXP', 'LIKE', 'NOT LIKE') NOT NULL COMMENT 'opérator',
  `value` varchar(100) NOT NULL COMMENT 'valeur',
  `do` enum('?', 'ignore', 'process') NOT NULL DEFAULT '?' COMMENT 'que faire au lead trouvé',
  `comments` tinytext DEFAULT NULL COMMENT 'comments',
  `deactivated` enum('yes', 'no') NOT NULL DEFAULT 'yes' COMMENT 'deactivated row',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`field`, `value`),
  KEY `field` (`field`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='filtres standards pour le traitement des leads';


DROP TABLE IF EXISTS `sc_leads4sale`;
CREATE TABLE IF NOT EXISTS `sc_leads4sale` (
  `id` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `ident` mediumint unsigned NOT NULL COMMENT 'value of `ident` field from old table `rachatde`.`dossier`',
  `e_civility` varchar(50) DEFAULT NULL COMMENT '',
  `e_nom` varchar(50) NOT NULL DEFAULT 'no name' COMMENT '',
  `e_prenom` varchar(50) DEFAULT NULL COMMENT '',
  `e_dob` date DEFAULT NULL COMMENT '',
  `e_profession` varchar(50) NOT NULL DEFAULT '' COMMENT '',
  `e_anciennete` varchar(50) DEFAULT NULL COMMENT '',
  `e_contrat` varchar(50) NOT NULL DEFAULT '' COMMENT '',
  `e_revenus` smallint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `c_civility` varchar(50) DEFAULT NULL COMMENT '',
  `c_nom` varchar(50) DEFAULT NULL COMMENT '',
  `c_prenom` varchar(50) DEFAULT NULL COMMENT '',
  `c_dob` date DEFAULT NULL COMMENT '',
  `c_profession` varchar(50) DEFAULT NULL COMMENT '',
  `c_anciennete` varchar(50) DEFAULT NULL COMMENT '',
  `c_contrat` varchar(50) DEFAULT NULL COMMENT '',
  `c_revenus` smallint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `adresse` varchar(100) DEFAULT NULL COMMENT '',
  `cp` mediumint(5) unsigned zerofill DEFAULT NULL COMMENT '',
  `ville` varchar(50) DEFAULT NULL COMMENT '',
  `tel_gsm` varchar(14) DEFAULT NULL COMMENT '',
  `tel_fix` varchar(14) DEFAULT NULL COMMENT '',
  `email` varchar(150) DEFAULT NULL COMMENT '',
  `etat_civil` varchar(20) DEFAULT NULL COMMENT '',
  `nb_enf` tinyint(2) unsigned NOT NULL DEFAULT '0' COMMENT '',
  `age_enf` varchar(20) DEFAULT NULL COMMENT '',
  `rev_fonciers` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `rev_caf` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `rev_apl` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `rev_pens_alim` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `rev_autre` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `rev_autre_nature` varchar(50) DEFAULT NULL COMMENT '',
  `logement` varchar(50) DEFAULT NULL COMMENT '',
  `valeur_immo` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `loyer` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `dep_pens_alim` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `total_immo` tinyint(2) unsigned NOT NULL DEFAULT '0' COMMENT '',
  `immo_crd` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `immo_mens` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `total_conso` tinyint(2) unsigned NOT NULL DEFAULT '0' COMMENT '',
  `conso_crd` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `conso_mens` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `dettes_banque` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `dettes_autres` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `dettes_nature` varchar(50) DEFAULT NULL COMMENT '',
  `tresorerie` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  `rac_effectue` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT '',
  `ficp` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT '',
  `ib` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT '',
  `commentaires` text DEFAULT NULL COMMENT '',
  `date` date NOT NULL COMMENT '',
  `ip` varchar(15) NOT NULL DEFAULT '127.0.0.1' COMMENT '',
  `site_provenance` varchar(70) NOT NULL COMMENT '',
  `created_on` datetime NOT NULL COMMENT 'row created at',
  `max_sales` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '',
  `total_sales` tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '',
  `exclusif` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'exclusif sale/row',
  `id_broker_exclusif` smallint unsigned DEFAULT NULL COMMENT 'unique identifier (sequential) of broker',
  `total_points` mediumint unsigned NOT NULL DEFAULT '0' COMMENT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`id_product`, `ident`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='leads à vendre';


DROP TABLE IF EXISTS `sc_leads_processed`;
CREATE TABLE IF NOT EXISTS `sc_leads_processed` (
  `id` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `ident` mediumint unsigned NOT NULL DEFAULT '0' COMMENT 'ident value from id_product table',
  `site_provenance` varchar(70) DEFAULT NULL COMMENT '',
  `processed_on` datetime NOT NULL COMMENT 'row processed at',
  `result` enum('?', 'accepted', 'doubloon', 'relance', 'test', 'fake', 'empty', 'ignore') NOT NULL DEFAULT '?' COMMENT 'resultat',
  `comments` tinytext DEFAULT NULL COMMENT 'comments',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`id_product`, `ident`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='leads traités';


DROP TABLE IF EXISTS `sc_leads_ratings`;
CREATE TABLE IF NOT EXISTS `sc_leads_ratings` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `label` varchar(130) NOT NULL COMMENT 'nom du critére',
  `code_php` varchar(20) NOT NULL COMMENT 'key reconized in PHP source code',
  `operator` enum('<', '=', '>', 'REGEXP', 'NOT REGEXP', 'LIKE', 'NOT LIKE') NOT NULL COMMENT 'opérator',
  `values` varchar(100) NOT NULL COMMENT 'valeur(s)',
  `comments` tinytext DEFAULT NULL COMMENT 'comments',
  `points` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT 'equivalent en points (+/-)',
  `deactivated` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'deactivated row',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`id_product`, `code_php`, `operator`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='classement des leads en fonction de leurs valeurs';


DROP TABLE IF EXISTS `sc_leads_sales_limit`;
CREATE TABLE IF NOT EXISTS `sc_leads_sales_limit` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `points_min` mediumint(3) unsigned NOT NULL DEFAULT '1' COMMENT 'points minimum',
  `points_max` mediumint(3) unsigned NOT NULL COMMENT 'points maximum',
  `limit_sales` tinyint(3) unsigned NOT NULL DEFAULT '1' COMMENT 'limit sales',
  `deactivated` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'deactivated row',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='nombre des ventes autorisés par lead en fonction de nombre de ses points';


DROP TABLE IF EXISTS `sc_settings`;
CREATE TABLE IF NOT EXISTS `sc_settings` (
  `key` varchar(30) NOT NULL COMMENT 'name of key',
  `value` tinytext DEFAULT NULL COMMENT 'value',
  `form` enum('edit', 'view', 'no') NOT NULL DEFAULT 'no' COMMENT 'this row can be modified',
  `field` enum('text', 'textarea', 'select') NOT NULL DEFAULT 'text' COMMENT 'field type for this key',
  `select_options` tinytext DEFAULT NULL COMMENT 'options for select fields',
  `translate` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'translate select_options',
  UNIQUE KEY `row` (`key`)
) ENGINE=MyISAM DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci ROW_FORMAT=DYNAMIC COMMENT='configuration logiciel';


DROP TABLE IF EXISTS `sc_stats_sales`;
CREATE TABLE IF NOT EXISTS `sc_stats_sales` (
  `id` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_broker` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of broker',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `id_filter` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of filter',
  `id_leads4sale` mediumint unsigned NOT NULL COMMENT 'id of row from leads4sale',
  `sale_mode` enum('auto' , 'manual') NOT NULL COMMENT 'mode of sale',
  `email` varchar(120) NOT NULL COMMENT 'email address of lead',
  `tel_fix` varchar(10) DEFAULT NULL COMMENT 'phone fix of lead',
  `tel_gsm` varchar(10) DEFAULT NULL COMMENT 'phone gsm of lead',
  `prix` DECIMAL(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT 'prix of each lead that passed this filter',
  `datetime_sale` datetime NOT NULL COMMENT 'date and time of sale',
  `total_sales` smallint(1) unsigned NOT NULL DEFAULT '1' COMMENT 'total real sales',
  `exported` enum('no', 'url', 'webservice') NOT NULL DEFAULT 'no' COMMENT 'first lead exported mode',
  `datetime_export` datetime DEFAULT NULL COMMENT 'date and time of export',
  `dispute` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'lead contesté',
  `comments` tinytext DEFAULT NULL COMMENT 'comments',
  `_preview` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'lead consulté',
  PRIMARY KEY (`id`),
  UNIQUE KEY `sale_broker_id_leads4sale` (`id_broker`, `id_product`, `id_leads4sale`),
  UNIQUE KEY `sale_broker_email` (`id_broker`, `id_product`, `email`),
  UNIQUE KEY `sale_broker_tel_fix` (`id_broker`, `id_product`, `tel_fix`),
  UNIQUE KEY `sale_broker_tel_gsm` (`id_broker`, `id_product`, `tel_gsm`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='statistiques sur les ventes de chaque lead';


DROP TABLE IF EXISTS `sc_schedule`;
CREATE TABLE IF NOT EXISTS `sc_schedule` (
  `id` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `id_filter` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of filter',
  `year` year(4) DEFAULT NULL COMMENT 'year',
  `month` tinyint(2) unsigned zerofill DEFAULT NULL COMMENT 'month',
  `day` tinyint(2) unsigned zerofill DEFAULT NULL COMMENT 'day',
  `limit` tinyint(3) unsigned NOT NULL DEFAULT '0' COMMENT 'limit',
  `sale_manually` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'sale manually',
  `sell_leads_yesterday` enum('23', '22', '21', '20', '19', '18', '17', '16', '15', '14', '13', '12', '11', '10', '09', '08', '07', '06', '05', '04', '03', '02', '01', '00') NOT NULL DEFAULT '00' COMMENT 'sell ​​the leads received the day before',/* campul asta nu poate fi editat in zilele de luni */
  `comments` tinytext DEFAULT NULL COMMENT 'comments',
  `deactivated` enum('yes', 'no') NOT NULL DEFAULT 'yes' COMMENT 'deactivated row',
  PRIMARY KEY (`id`),
  UNIQUE KEY `schedule` (`id_product`, `id_filter`, `year`, `month`, `day`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='planing des distributions des leads';


DROP TABLE IF EXISTS `sc_webmail_corrections`;
CREATE TABLE IF NOT EXISTS `sc_webmail_corrections` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `from` varchar(74) NOT NULL DEFAULT 'domain.tdl' COMMENT 'incorrect value',
  `to` varchar(74) NOT NULL DEFAULT 'domaine.tld' COMMENT 'correct value',
  `deactivated` enum('no', 'yes') NOT NULL DEFAULT 'yes' COMMENT 'deactivated',
  PRIMARY KEY (`id`),
  UNIQUE KEY `from` (`from`)
) ENGINE=MyISAM DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci ROW_FORMAT=DYNAMIC COMMENT='automatic correction of webmail name in a email address';


DROP TABLE IF EXISTS `sc_compta_brokers`;
CREATE TABLE IF NOT EXISTS `sc_compta_brokers` (
  `id` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_broker` tinyint unsigned NOT NULL COMMENT 'unique identifier (sequential) of broker',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `year` year(4) NOT NULL COMMENT 'année',
  `month` tinyint(2) unsigned zerofill NOT NULL COMMENT 'mois',
  `distributed` smallint unsigned NOT NULL DEFAULT '0' COMMENT 'total leads distribues',
  `contested` smallint unsigned NOT NULL DEFAULT '0' COMMENT 'total leads contestés',
  `invoiced` smallint unsigned NOT NULL DEFAULT '0' COMMENT 'total leads à facturér',
  `total_amount` DECIMAL(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT 'montant total à facturer',
  `discount` DECIMAL(5,2) unsigned DEFAULT NULL COMMENT '(pourcentage %) reduction appliqué sur le `total_amount`',
  `amount_invoiced` DECIMAL(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT 'montant total facturé',
  `invoice_issued` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'facture émise',
  `amount_paid` DECIMAL(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT 'montant payé',
  `payment_received` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'paiement reçu',
  `payment_date` date DEFAULT NULL COMMENT 'date du payement',
  `payment_type` enum('other', 'cash', 'bank_transfer', 'bank_check') DEFAULT NULL COMMENT 'type du paiement',
  `comments` tinytext DEFAULT NULL COMMENT 'comments',
  `archived` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'archivé',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`id_broker`, `id_product`, `year`, `month`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='comptabilité : distribution des leads aux brokers';


DROP TABLE IF EXISTS `sc_compta_affilies`;
CREATE TABLE IF NOT EXISTS `sc_compta_affilies` (
  `id` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_supplier` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of affilie',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `year` year(4) NOT NULL COMMENT 'année',
  `month` tinyint(2) unsigned zerofill NOT NULL COMMENT 'mois',
  `received` smallint unsigned NOT NULL DEFAULT '0' COMMENT 'total leads reçus',
  `contested` smallint unsigned NOT NULL DEFAULT '0' COMMENT 'total leads contestés',
  `invoiced` smallint unsigned NOT NULL DEFAULT '0' COMMENT 'total leads à facturér',
  `total_amount` DECIMAL(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT 'montant total (à) facturé(er)',
  `sales` smallint unsigned NOT NULL DEFAULT '0' COMMENT 'total leads (re)vendus',
  `total_sales` DECIMAL(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT 'montant total des (re)ventes',
  `invoice_received` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'facture reçue',
  `amount_paid` DECIMAL(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT 'montant payé',
  `payment_sent` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'paiement envoyé',
  `payment_date` date DEFAULT NULL COMMENT 'date du payement',
  `payment_type` enum('other', 'cash', 'bank_transfer', 'bank_check') DEFAULT NULL COMMENT 'type du paiement',
  `comments` tinytext DEFAULT NULL COMMENT 'comments',
  `archived` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'archivé',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`id_supplier`, `id_product`, `year`, `month`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='comptabilité : réception des leads des affiliés';


DROP TABLE IF EXISTS `sc_compta_leads`;
CREATE TABLE IF NOT EXISTS `sc_compta_leads` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `id_leads4sale` mediumint unsigned NOT NULL COMMENT 'unique identifier (sequential) of leads4sale',
  `year` year(4) NOT NULL COMMENT 'année de la vente du lead',
  `month` tinyint(2) unsigned zerofill NOT NULL COMMENT 'mois de la vente du lead',
  `sales` tinyint unsigned NOT NULL DEFAULT '0' COMMENT 'nombre de ventes',
  `disputed` tinyint unsigned NOT NULL DEFAULT '0' COMMENT 'nombre de contestations',
  `incomes` DECIMAL(10,2) unsigned NOT NULL DEFAULT '0.00' COMMENT 'montant total des ventes',
  `archived` enum('yes', 'no') NOT NULL DEFAULT 'no' COMMENT 'archivé',
  PRIMARY KEY (`id`),
  UNIQUE KEY `row` (`id_product`, `id_leads4sale`, `year`, `month`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='comptabilité : CA des leads';





DROP TABLE IF EXISTS `sc_log_leads4sale`;
CREATE TABLE IF NOT EXISTS `sc_log_leads4sale` (
  `id` mediumint unsigned NOT NULL AUTO_INCREMENT COMMENT 'unique identifier (sequential)',
  `id_broker` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of broker',
  `id_product` smallint unsigned NOT NULL COMMENT 'unique identifier (sequential) of product',
  `id_leads4sale` mediumint unsigned NOT NULL COMMENT 'id of row from leads4sale',
  `created_on` datetime NOT NULL COMMENT 'date and time of log',
  `doublon` enum('no', 'yes') NOT NULL DEFAULT 'no' COMMENT 'doublon',
  `log` text DEFAULT NULL COMMENT 'log',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COMMENT='log de chaque lead exporté via le webservice du broker';











-- delimiter
DELIMITER $$

-- trigger insert filter
DROP TRIGGER IF EXISTS `trigger_filter_add`$$
CREATE TRIGGER `trigger_filter_add` AFTER INSERT ON `sc_brokers` FOR EACH ROW BEGIN
    INSERT INTO `sc_filtres_brokers` (`id_broker`, `clause`, `start_date`) VALUES (NEW.`id`, 'TRUE', DATE(NOW()));
END$$

-- trigger remove filter
DROP TRIGGER IF EXISTS `trigger_filter_remove`$$
CREATE TRIGGER `trigger_filter_remove` AFTER DELETE ON `sc_filtres_brokers` FOR EACH ROW BEGIN
    DELETE FROM `sc_filtres_brokers_criteres` WHERE `id_filter` = OLD.`id`;
    DELETE FROM `sc_stats_sales` WHERE `id_filter` = OLD.`id`;
    DELETE FROM `sc_schedule` WHERE `id_filter` = OLD.`id`;
END$$

-- trigger update broker
DROP TRIGGER IF EXISTS `trigger_brokers_dd`$$
CREATE TRIGGER `trigger_brokers_dd` AFTER UPDATE ON `sc_brokers` FOR EACH ROW BEGIN
    -- deactivated
    IF NEW.`deactivated` = 'yes' THEN
        UPDATE `sc_filtres_brokers` SET `status` = 'deactivated' WHERE `id_broker` = OLD.`id`;
    END IF;
    -- deleted
    IF NEW.`deleted` = 'yes' THEN
        UPDATE `sc_filtres_brokers` SET `deleted` = NEW.`deleted`, `status` = 'deactivated' WHERE `id_broker` = OLD.`id`;
    END IF;
END$$

-- trigger remove broker
DROP TRIGGER IF EXISTS `trigger_brokers_remove`$$
CREATE TRIGGER `trigger_brokers_remove` AFTER DELETE ON `sc_brokers` FOR EACH ROW BEGIN
    DELETE FROM `sc_filtres_brokers` WHERE `id_broker` = OLD.`id` AND `deleted` = 'yes';
    DELETE FROM `sc_stats_sales` WHERE `id_broker` = OLD.`id`;
END$$

-- trigger stats leads remove
DROP TRIGGER IF EXISTS `trigger_stats_leads_remove`$$
CREATE TRIGGER `trigger_stats_leads_remove` AFTER DELETE ON `sc_stats_sales` FOR EACH ROW BEGIN
    UPDATE `sc_leads4sale` SET `total_sales` = (`total_sales` - 1) WHERE `id` = OLD.`id_leads4sale` LIMIT 1;
    UPDATE `sc_leads4sale` SET `id_broker_exclusif` = NULL, `exclusif` = 'no' WHERE `id` = OLD.`id_leads4sale` AND `id_broker_exclusif` = OLD.`id_broker` LIMIT 1;
END$$

-- trigger update stats_sales
DROP TRIGGER IF EXISTS `trigger_stats_sales_ed`$$
CREATE TRIGGER `trigger_stats_sales_ed` AFTER UPDATE ON `sc_stats_sales` FOR EACH ROW BEGIN
    -- exported
--    IF NEW.`exported` != 'no' THEN
--        UPDATE `sc_brokers` SET `last_export` = NOW() WHERE `id` = OLD.`id_broker` AND `export_method` != 'deactivated' AND `deactivated` != 'yes' LIMIT 1;
--    END IF;
    -- dispute
    IF NEW.`dispute` = 'yes' AND LEFT(NEW.`comments`, 2) = 'ok' THEN
        UPDATE `sc_leads4sale` SET `total_sales` = (`total_sales` - 1) WHERE `id` = OLD.`id_leads4sale` LIMIT 1;
    END IF;
END$$
/*
-- trigger remove leads_processed
DROP TRIGGER IF EXISTS `trigger_leads_processed_remove`$$
CREATE TRIGGER `trigger_leads_processed_remove` AFTER DELETE ON `sc_leads_processed` FOR EACH ROW BEGIN
    DELETE FROM `sc_leads4sale` WHERE `ident` = OLD.`ident`;
END$$

-- trigger remove leads4sale
DROP TRIGGER IF EXISTS `trigger_leads4sale_remove`$$
CREATE TRIGGER `trigger_leads4sale_remove` AFTER DELETE ON `sc_leads4sale` FOR EACH ROW BEGIN
    DELETE FROM `sc_stats_sales` WHERE `id_leads4sale` = OLD.`id`;
END$$
*/
-- delimiter
DELIMITER ;

/*
LOCK TABLES `sc_affilies` WRITE;
INSERT INTO `sc_affilies` (`name`, `hostname`, `type`, `old_id`) VALUES
('123finances', '123finances.eu', 'geditech', NULL),
('1rachatcredit.com', '1rachatcredit.com', 'geditech', NULL),
('1rachatdecredits.com', '1rachatdecredits.com', 'geditech', 787),
('Géditech', 'geditech.com', 'geditech', NULL),
('Mon rachat de credit', 'monrachatdecredit.org', 'geditech', NULL),
('PTannonce', 'ptannonce.free.fr', 'geditech', 64),
('rachatde-credit.org', 'rachatde-credit.org', 'geditech', NULL),
('Rachat de crédit', 'rachatdecredit.org', 'geditech', 1251),
('WGR Studio', 'regroupementdescredits.fr', 'affilie', NULL),
('Regroupez vos crédits', 'regroupez-vos-credits.fr', 'geditech', NULL),
('Impact Finances', 'impact-finances.fr', 'broker', NULL),
('NouvoDépart', 'nouvodepart.com', 'broker', NULL),
('Prosante Finances', 'prosante-finances.fr', 'broker', NULL),
('TousNosCrédits', 'tousnoscredits.com', 'broker', NULL),
('CreditNéto', '1rachatdecredits.com', 'affilie', '939');
UNLOCK TABLES;
*/

LOCK TABLES `sc_products` WRITE;
INSERT INTO `sc_products` (`name`, `sql_table`, `code_php`, `deleted`) VALUES
('RAC', 'lead_rac', 'rac', 'no'),
('renégo', 'lead_renego', 'renego', 'no');
UNLOCK TABLES;


LOCK TABLES `sc_brokers` WRITE;
INSERT INTO `sc_brokers` (`uuid`, `type`, `fullname`, `email`, `username`, `password`, `export_fields`) VALUES
(UUID(), '1-broker', 'Bourse des crédits', 'sc_bdc@geditech.com', 'boursedescredits', UUID(), '*'),
(UUID(), '1-broker', 'Solution crédit', 'sc_sc@geditech.com', 'solutioncredit', UUID(), '*'),
(UUID(), '1-broker', 'Tous nos crédits', 'sc_tnc@geditech.com', 'tousnoscredits', UUID(), '*'),
(UUID(), '1-broker', 'Rouaix', 'sc_r@geditech.com', 'rouaix', UUID(), '*'),
(UUID(), '1-broker', 'Empruntis', 'sc_e@geditech.com', 'empruntis', UUID(), '*'),
(UUID(), '1-broker', 'Impact Finances', 'sc_if@geditech.com', 'impact', UUID(), '*'),
(UUID(), '3-demo', 'Geditech', 'marcrenaudeaux@gmail.com', 'geditech', 'levocram', '*'),
(UUID(), '3-demo', 'WGR Studio', 'webmaster@wgrstudio.com', 'wgrstudio', '52innaig', '*'),
(UUID(), '2-centrale', 'Devisprox', 'sc_dp@geditech.com', 'devisprox', UUID(), '*'),
(UUID(), '2-centrale', 'Place des leads', 'sc_pdl@geditech.com', 'placedesleads', UUID(), '*');
UNLOCK TABLES;


LOCK TABLES `sc_settings` WRITE;
INSERT INTO `sc_settings` (`key`, `value`, `form`, `field`, `select_options`, `translate`) VALUES
('software_name', 'Leads RAC Geditech', 'edit', 'text', NULL, 'no'),
('admin_username', 'admin', 'view', 'text', NULL, 'no'),
('admin_password', 'drowssap', 'edit', 'text', NULL, 'no'),
('fullname_noreply', 'GEDITECH', 'edit', 'text', NULL, 'no'),
('mail_noreply', 'noreply@geditech.com', 'view', 'text', NULL, 'no'),
('fullname_contact', 'Contact GEDITECH', 'edit', 'text', NULL, 'no'),
('mail_contact', 'contact@geditech.com', 'view', 'text', NULL, 'no'),
('fullname_account', 'Mon compte GEDITECH', 'edit', 'text', NULL, 'no'),
('mail_account', 'compte@geditech.com', 'view', 'text', NULL, 'no'),
('fullname_admin', 'Marc RENAUDEAUX', 'edit', 'text', NULL, 'no'),
('mail_admin', 'marcrenaudeaux@gmail.com', 'edit', 'text', NULL, 'no'),
('fullname_developpeur', 'WGR Studio', 'view', 'text', NULL, 'no'),
('mail_developpeur', 'webmaster@wgrstudio.com', 'view', 'text', NULL, 'no'),
('run_loop', '120', 'edit', 'select', '120|180|240|300|600|900', 'no'),
('doublon_time_lead', '0', 'edit', 'select', '0|1|2|3|4|5', 'no'),
('counter_alert_cron', '0', 'no', NULL, NULL, 'no'),
('send_mail_alert_cron', 'no', 'no', NULL, NULL, 'no'),
('run_on_host', NULL, 'no', NULL, NULL, 'no'),
('strftime_day', NULL, 'no', NULL, NULL, 'no'),
('datetime_last_cron', NULL, 'no', NULL, NULL, 'no');
UNLOCK TABLES;


LOCK TABLES `sc_webmail_corrections` WRITE;
INSERT INTO `sc_webmail_corrections` (`from`, `to`, `deactivated`) VALUES
('wanado.fr', 'wanadoo.fr', 'no'),
('orang.fr', 'orange.fr', 'no'),
('fre.fr', 'free.fr', 'no'),
('hotmail.gr', 'hotmail.fr', 'no'),
-- ('', '', 'no'),
('sf.fr', 'sfr.fr', 'no');
UNLOCK TABLES;


LOCK TABLES `sc_filtres_standard` WRITE;
INSERT INTO `sc_filtres_standard` (`field`, `operator`, `value`, `do`, `comments`, `deactivated`) VALUES
('tel_gsm', '=', '0617119291', 'ignore', 'tel virgil', 'no'),
('tel_gsm', '=', '0679041218', 'ignore', 'tel marc', 'no'),
('tel_gsm', '=', '0701020304', 'ignore', 'tel bidon', 'no'),
('tel_gsm', '=', '0601020304', 'ignore', 'tel bidon', 'no'),
-- ('', '=', '', 'ignore', '', 'no'),
-- ('ip', '=', '85.171.74.54', 'ignore', 'IP marc', 'no'),
('email', 'REGEXP', '(renaudeaux)', 'ignore', 'mail marc', 'no'),
('email', 'REGEXP', '(wgrstudio)', 'ignore', 'mail virgil', 'no');
UNLOCK TABLES;




-- -- -- -- -- -- --

TRUNCATE `sc_leads4sale`;
TRUNCATE `sc_leads_processed`;
TRUNCATE `sc_stats_sales`;

-- -- -- -- -- -- --

SET lc_time_names = 'fr_FR';

-- -- -- -- -- -- --

DROP VIEW IF EXISTS `sc_stats_affilies`;
CREATE VIEW `sc_stats_affilies` AS
    SELECT
           CONCAT(`sa`.`id`) as `#affilie`,
           `sa`.`name`,
           `sa`.`hostname`,
           DATE_FORMAT(`l4s`.`created_on`, '%m-%Y') as `période`,
           COUNT(`l4s`.`id`) as `leads`,
           SUM(IF(DATE(`l4s`.`created_on`) = DATE_SUB(CURDATE(), INTERVAL 2 DAY), 1, 0)) as `avant-hier`,
           SUM(IF(DATE(`l4s`.`created_on`) = DATE_SUB(CURDATE(), INTERVAL 1 DAY), 1, 0)) as `hier`,
           SUM(IF(DATE(`l4s`.`created_on`) = CURDATE(), 1, 0)) as `aujourd’hui`

      FROM `sc_leads4sale` `l4s`
RIGHT JOIN `sc_affilies` `sa` ON (`sa`.`id` = `l4s`.`site_provenance` OR `sa`.`reference` = LEFT(`l4s`.`site_provenance`, 2)) AND `sa`.`deleted` != 'yes'

     WHERE TRUE

  GROUP BY `sa`.`id`, DATE_FORMAT(`l4s`.`created_on`, '%Y%m')
  ORDER BY `sa`.`name`;

-- -- -- -- -- -- --

DROP VIEW IF EXISTS `sc_stats_brokers`;
CREATE VIEW `sc_stats_brokers` AS
    SELECT
           CONCAT(`sc`.`id`) as `#broker`,
           CONCAT(`sc`.`fullname`, ' (', SUBSTR(`sc`.`type`, 3), ')') as `dénomination`,
           DATE_FORMAT(`ss`.`datetime_sale`, '%m-%Y') as `période`,
           COUNT(`ss`.`id`) as `leads`,
           SUM(IF(`ss`.`prix` IS NOT NULL, `ss`.`prix`, 0)) as `montant`,
           SUM(IF(DATE(`ss`.`datetime_sale`) = DATE_SUB(CURDATE(), INTERVAL 2 DAY), 1, 0)) as `avant-hier`,
           SUM(IF(DATE(`ss`.`datetime_sale`) = DATE_SUB(CURDATE(), INTERVAL 1 DAY), 1, 0)) as `hier`,
           SUM(IF(DATE(`ss`.`datetime_sale`) = CURDATE(), 1, 0)) as `aujourd’hui`

      FROM `sc_stats_sales` `ss`
RIGHT JOIN `sc_brokers` `sc` ON `sc`.`id` = `ss`.`id_broker` AND `sc`.`deleted` != 'yes'

     WHERE (`ss`.`dispute` != 'yes' OR `ss`.`id` IS NULL)

  GROUP BY `sc`.`id`, DATE_FORMAT(`ss`.`datetime_sale`, '%Y%m')
  ORDER BY `sc`.`order`, `sc`.`type`, `sc`.`fullname`;

-- -- -- -- -- -- --

DROP VIEW IF EXISTS `sc_stats_leads4sale`;
CREATE VIEW `sc_stats_leads4sale` AS
    SELECT
           CONCAT(`sl4s`.`id`) as `#lead`,
           CONCAT(`sl4s`.`e_nom`, ' ', `sl4s`.`e_prenom`) as `emprunteur`,
           CONCAT(`sl4s`.`email`) as `email`,
           CONCAT(`sl4s`.`tel_fix`) as `tél. fix`,
           CONCAT(`sl4s`.`tel_gsm`) as `tél. gsm`,
           CONCAT(`sl4s`.`created_on`) as `arrivé le`,
           IF(`sa`.`id` IS NOT NULL, `sa`.`name`, `sl4s`.`site_provenance`) as `provenance`,
           CONCAT(`sl4s`.`exclusif`) as `exclusif`,
           SUM(`ss`.`total_sales`) as `ventes`,
           SUM(IF(`ss`.`total_sales` > 0, `ss`.`prix`, '0.00')) as `montant`

      FROM `sc_leads4sale` `sl4s`
 LEFT JOIN `sc_stats_sales` `ss` ON `ss`.`id_leads4sale` = `sl4s`.`id`
 LEFT JOIN `sc_affilies` `sa` ON `sa`.`id` = `sl4s`.`site_provenance`
 LEFT JOIN `sc_brokers` `sc` ON `sc`.`id` = `ss`.`id_broker` AND `sc`.`deleted` != 'yes'

     WHERE DATE(`sl4s`.`created_on`) >= CONCAT('01-' COLLATE `utf8_general_ci`, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%m-%Y'))

  GROUP BY `sl4s`.`id` DESC;

-- -- -- -- -- -- --

DROP VIEW IF EXISTS `sc_stats_leads4sale`;
CREATE VIEW `sc_stats_leads4sale` AS
    SELECT
           `sl4s`.`id`,
           `sl4s`.`e_nom`,
           `sl4s`.`e_prenom`,
           `sl4s`.`email`,
           `sl4s`.`tel_fix`,
           `sl4s`.`tel_gsm`,
           `sl4s`.`created_on`,
           IF(`sa`.`id` IS NOT NULL, `sa`.`name`, `sl4s`.`site_provenance`) as `site_provenance`,
           `sl4s`.`exclusif`,
           SUM(`ss`.`total_sales`) as `total_sales`,
           SUM(IF(`ss`.`total_sales` > 0, `ss`.`prix`, '0.00')) as `prix`

      FROM `sc_leads4sale` `sl4s`
 LEFT JOIN `sc_stats_sales` `ss` ON `ss`.`id_leads4sale` = `sl4s`.`id`
 LEFT JOIN `sc_affilies` `sa` ON `sa`.`id` = `sl4s`.`site_provenance`
 LEFT JOIN `sc_brokers` `sc` ON `sc`.`id` = `ss`.`id_broker` AND `sc`.`deleted` != 'yes'

     WHERE DATE(`sl4s`.`created_on`) >= CONCAT('01-' COLLATE `utf8_general_ci`, DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%m-%Y'))

  GROUP BY `sl4s`.`id` DESC;

-- -- -- -- -- -- --

DELIMITER $$
DROP PROCEDURE IF EXISTS add_newdate_stats $$
CREATE PROCEDURE add_newdate_stats()
BEGIN
    -- add a column safely
    IF NOT EXISTS( (SELECT * FROM `information_schema`.`COLUMNS` WHERE `TABLE_SCHEMA` = DATABASE() AND `COLUMN_NAME` = 'my_additional_column' AND `TABLE_NAME` = 'sc_stats_brokers') ) THEN
        ALTER TABLE `my_table_name` ADD `my_additional_column` varchar(200) NOT NULL DEFAULT '';
    END IF;
END $$
CALL add_newdate_stats() $$
DELIMITER ;

-- -- -- -- -- -- --


