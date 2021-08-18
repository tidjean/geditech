pdl proprietaire


`cp` NOT REGEXP '^(20[12][0-9]{2}|(97[1-6]|98[4678])[0-9]{2})' AND
((`e_revenus` + `c_revenus` + `rev_autre`) >= '1500') AND
(`conso_crd` <= '70000') AND
(`ficp` != 'yes' AND `ib` != 'yes') AND
(
    (`e_dob` IS NULL OR YEAR(CURDATE()) - YEAR(`e_dob`) BETWEEN '26' AND '100')
    OR
    (`c_dob` IS NOT NULL AND YEAR(CURDATE()) - YEAR(`c_dob`) BETWEEN '26' AND '100')
) AND
`etat_civil` REGEXP '(celibataire|concubin|pacs|mari|veuf|union)' AND
(
    (CONCAT(`e_profession`, ' ', `e_contrat`) NOT REGEXP '(rim|chom|sans)')
    OR
    (CONCAT(`c_profession`, ' ', `c_contrat`) NOT REGEXP '(rim|chom|sans)')
) AND
`logement` = 'proprietaire'




pdl locataire

`cp` NOT REGEXP '^(20[12][0-9]{2}|(97[1-6]|98[4678])[0-9]{2})' AND
((`e_revenus` + `c_revenus` + `rev_autre`) >= '1500') AND
(`conso_crd` >= '15000') AND
(`ficp` != 'yes' AND `ib` != 'yes') AND
(
    (`e_dob` IS NULL OR YEAR(CURDATE()) - YEAR(`e_dob`) BETWEEN '26' AND '100')
    OR
    (`c_dob` IS NOT NULL AND YEAR(CURDATE()) - YEAR(`c_dob`) BETWEEN '26' AND '100')
) AND
`etat_civil` REGEXP '(celibataire|concubin|pacs|mari|veuf|union)' AND
(
    (CONCAT(`e_profession`, ' ', `e_contrat`) NOT REGEXP '(rim|chom|sans)')
    OR
    (CONCAT(`c_profession`, ' ', `c_contrat`) NOT REGEXP '(rim|chom|sans)')
) AND
`logement` = 'locataire'