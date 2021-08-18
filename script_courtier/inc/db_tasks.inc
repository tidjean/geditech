<?php
# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

// optimize db
$q = $db_sp->query("SHOW TABLES LIKE 'sc_%'");
if ((bool)$q->rowCount()) {
  //while ($t = mysql_fetch_array($q, MYSQL_NUM)) {
    while ($t = $q->fetch()) { //fetch array
        # execute query
        $db_sp->query(sprintf("ANALYZE TABLE `%s`;", $t[0]));
        $db_sp->query(sprintf("REPAIR TABLE `%s`;", $t[0]));
        $db_sp->query(sprintf("OPTIMIZE TABLE `%s`;", $t[0]));
    }
    unset($t);
}
# optimize
//isset($q) and is_resource($q) and mysql_free_result($q);
unset($q);
// -EOF-
