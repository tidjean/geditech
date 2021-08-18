<?php
# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));
// link with v1
if (isset($db_sp)) {
    $t = array();
    $t['code_courtier'] = 'babbad';
    $t['id_devis'] = $l['ident'];
    $t['email'] = $l['email'];
    $t['transmis_le'] = 'NOW';
    $t['status'] = 'ok';
    $t['info'] = 'ok';
    $t['query'] = serialize($l);
    $t = queryInsertRow('leads_courtiers', $t);
    //echo $t."<br>";
	#debug($t, true);
    $db_sp->query($t);
    unset($t);
}
// clean up
unset($t_info, $t_status);
// optimize
unset($t_fields);
// ~EOF~
