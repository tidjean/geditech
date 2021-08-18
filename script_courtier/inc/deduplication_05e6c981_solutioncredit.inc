<?php
# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));
/**
* Variables utilisés
* $l - lead
* $_c - courtier
*
**/
#debug($l, true);

// check doublons
$_c = curl_init();
curl_setopt($_c, CURLOPT_URL, 'http://www.solutioncredit.com/affiliation/post/check_doublon.php?email='.$l['email']);
curl_setopt($_c, CURLOPT_RETURNTRANSFER, true);
curl_setopt($_c, CURLOPT_HEADER, false);
$_retour = curl_exec($_c);
curl_close($_c);
if ($_retour !== false) {
  # 1 = existe ; 0 = n'existe pas
  if ((string )$_retour == '1') {

    // count leads_courtiers
    $db_rc->query("INSERT HIGH_PRIORITY INTO `leads_courtiers` (`id`, `code_courtier`, `id_devis`, `email`, `transmis_le`, `status`, `info`, `query`)
    VALUES (NULL, 'solutioncredit', '".$l['ident']."', '".$l['email']."', NOW(), 'error', 'doublon deduplication', NULL);
    ");

    // on saute ce lead
    $_d = true;
  }
}
unset($_c, $_retour);
