<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// optimize db
$q = mysql_query("SHOW TABLES LIKE 'sc_%'", $db) or debug('#'.__line__.' '.mysql_error($db), true);
if ((bool)mysql_num_rows($q)) {
    while ($t = mysql_fetch_array($q, MYSQL_NUM)) {
        # execute query
        mysql_query(sprintf("ANALYZE TABLE `%s`;", $t[0]), $db) or debug('#'.__line__.' '.mysql_error($db), true);
        mysql_query(sprintf("REPAIR TABLE `%s`;", $t[0]), $db) or debug('#'.__line__.' '.mysql_error($db), true);
        mysql_query(sprintf("OPTIMIZE TABLE `%s`;", $t[0]), $db) or debug('#'.__line__.' '.mysql_error($db), true);
    }
    unset($t);
}
# optimize
isset($q) and is_resource($q) and mysql_free_result($q);
unset($q);


// -EOF-
