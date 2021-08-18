AND ((`e_revenus` + `c_revenus`) >= '1500')
AND (`conso_crd` BETWEEN '1000' AND '93000')
AND (`cp` NOT REGEXP '^(99|(97[1-6]|98[4678])[0-9]{2})$')
AND ((`conso_crd` + `immo_crd` + `tresorerie`) >= '15000')
AND (`ficp` != 'yes' AND `ib` != 'yes')
AND (`etat_civil` NOT REGEXP '(separe|divorc)')
AND (`logement` REGEXP '(locataire|proprietaire|employeur)')
AND (CONCAT(`e_profession`, ' ', `e_contrat`) NOT REGEXP '(cdd)')
AND (
  (CONCAT(`e_profession`, ' ', `e_contrat`) NOT REGEXP '(rim|chom|sans|artis|comer)')
  OR
  (CONCAT(`c_profession`, ' ', `c_contrat`) NOT REGEXP '(rim|chom|sans|artis|comer)')
)
AND (
  (`e_dob` IS NULL OR YEAR(CURDATE()) - YEAR(`e_dob`) BETWEEN '25' AND '65')
  OR
  (`c_dob` IS NOT NULL AND YEAR(CURDATE()) - YEAR(`c_dob`) BETWEEN '25' AND '65')
)
AND CASE
WHEN (`immo_crd` < '1000' AND `valeur_immo` < '1000') THEN TRUE
WHEN (`immo_crd` > '1000' AND `valeur_immo` > '1000') THEN (ROUND(((((`conso_crd` + `immo_crd` + `tresorerie`) + (((`conso_crd` + `immo_crd` + `tresorerie`) * 9) / 100)) * 100) / `valeur_immo`), 0) < '80')
ELSE FALSE
END


SELECT `id`, `email`, `tel_gsm`, `tel_fix`, `max_sales`, `total_sales`, ROUND(((((`conso_crd` + `immo_crd` + `tresorerie`) + (((`conso_crd` + `immo_crd` + `tresorerie`) * 9) / 100)) * 100) / `valeur_immo`), 0) as `ratio_hypo` FROM `sc_leads_4sale` WHERE (`max_sales` - `total_sales`) > '0' AND `created_on` >= '2013-01-01 00:00:00' AND `exclusif` != 'yes' AND ((`e_revenus` + `c_revenus`) >= '1500') AND ((`conso_crd` + `tresorerie`) >= '25000') AND (`conso_crd` >= '1000') AND (`conso_crd` <= '93000') AND (CONCAT(`e_profession`, ' ', `e_contrat`) NOT REGEXP '(cdd)') AND (`ficp` != 'yes' AND `ib` != 'yes') AND ( (CONCAT(`e_profession`, ' ', `e_contrat`) NOT REGEXP '(rim|chom|sans|artis|comer)') OR (CONCAT(`c_profession`, ' ', `c_contrat`) NOT REGEXP '(rim|chom|sans|artis|comer)') ) AND (`etat_civil` NOT REGEXP '(separe|divorc)') AND (`logement` REGEXP '(locataire|proprietaire|employeur)') AND ((`conso_crd` + `immo_crd` + `tresorerie`) >= '15000') AND ( (YEAR(CURDATE()) - YEAR(`e_dob`) BETWEEN '25' AND '65') OR (`c_dob` IS NOT NULL AND YEAR(CURDATE()) - YEAR(`c_dob`) BETWEEN '25' AND '65') ) AND (`cp` NOT REGEXP '^(99|(97[1-6]|98[4678])[0-9]{2})$') ORDER BY DATE(`created_on`) ASC, `max_sales` ASC, `total_sales` DESC

DELETE FROM `sc_stats_sales` WHERE `datetime_sale` LIKE '2013-04-19%'

AND (`cp` != '99')
AND ((`e_revenus` + `c_revenus` + `rev_autre`) >= '1500')
AND ((`conso_crd` + `dettes_autres` + `tresorerie`) >= '25000')
AND (`ficp` != 'yes' or `ib` != 'yes')
AND (`logement` != 'proprietaire')
AND (CONCAT(`e_profession`, ' ', `e_contrat`, ' ', `c_profession`, ' ', `c_contrat`) REGEXP '(cdi|fonctionnaire|public|independant)')

AND ((`conso_crd` + `dettes_autres` + `tresorerie`) > '0')
AND (`site_provenance` NOT IN ('11', '14'))

AND (`cp` != '99')
AND ((`e_revenus` + `c_revenus` + `rev_autre`) >= '1500')
AND ((`conso_crd` + `immo_crd` + `dettes_autres` + `tresorerie`) >= '20000')
AND (`ficp` != 'yes' or `ib` != 'yes')
AND (`logement` != 'proprietaire')
AND (CONCAT(`e_profession`, ' ', `e_contrat`, ' ', `c_profession`, ' ', `c_contrat`) REGEXP '(cdi|fonctionnaire|public|independant)')


e_nom|e_prenom|e_dob|e_profession|e_anciennete|e_contrat|e_revenus|
c_nom|c_prenom|c_dob|c_profession|c_anciennete|c_contrat|c_revenus|
adresse|cp|ville|tel_gsm|tel_fix|email|etat_civil|nb_enf|age_enf|
rev_fonciers|rev_caf|rev_apl|rev_pens_alim|rev_autre|rev_autre_nature|
logement|valeur_immo|loyer|dep_pens_alim|
immo_crd|immo_mens|conso_crd|conso_mens|dettes_banque|dettes_autres|dettes_nature|tresorerie|
rac_effectue|ficp|ib|commentaires|
ip|site_provenance|date|created_on
