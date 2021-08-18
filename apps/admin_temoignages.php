<?php
// restrict acces
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
  header('WWW-Authenticate: Basic realm="Restricted area"');
  header('HTTP/1.0 401 Unauthorized');
  print 'Unauthorized area';
  exit;
}

# refresh
#header('Refresh:300;url='.basename(__file__));

// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));

// includes
include_once ('../inc/initializing.inc');
include_once ('../inc/functions.inc');
include_once ('../inc/lib.parser.inc');
include_once ('../inc/lib.requests.inc');

// HTML URI constants
define('HTTP_HOST', env('HTTP_HOST'));
define('HTTP_PROTOCOL', 'http'.(env('HTTPS')?'s':'').'://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');

// include constants
include_once ('../inc/http.inc');

// include database
//include_once ('../inc/config.inc');
include_once ('../inc/db_sqlprive.inc'); //db_sp

// Classes
$parser = new Parser;
$request = new Requests;

// actions
$t_id = abs((int)$request->get('id'));
switch (($t_op = $request->get('op'))):
  case 'supprimer':
  $db_sp->query(sprintf("UPDATE `temoignages` SET `contenu` = NULL, `deactivated` = 'yes', `statut` = 'vide' WHERE `id` = '%d' LIMIT 1;", $t_id));
  break;
  case 'activer':
  $db_sp->query(sprintf("UPDATE `temoignages` SET `deactivated` = 'no' WHERE `id` = '%d' LIMIT 1;", $t_id));
  break;
  case 'desactiver':
  $db_sp->query(sprintf("UPDATE `temoignages` SET `deactivated` = 'yes' WHERE `id` = '%d' LIMIT 1;", $t_id));
  break;
  case 'valider':
  $db_sp->query(sprintf("UPDATE `temoignages` SET `statut` = 'valide' WHERE `id` = '%d' LIMIT 1;", $t_id));
  break;
  case 'brouillon':
  $db_sp->query(sprintf("UPDATE `temoignages` SET `statut` = 'brouillon' WHERE `id` = '%d' LIMIT 1;", $t_id));
  break;
  default:
endswitch;
unset($t_op, $t_id);

// tpl
$l = array();
$l['http_autofull'] = HTTP_AUTOFULL;
$l['href_actualizer'] = '<a href="'.INDEX.'">actualiser (F5)</a>';

// query
$q = $db_sp->query("SELECT `id`, `nom`, `prenom`, `email`, `password`, `region`, `contenu`, `courtier`, `statut`, `deactivated`, `created_on`  FROM `temoignages` WHERE `statut` IN ('brouillon','valide') /*AND `deactivated` = 'no' AND `created_on` IS NOT NULL*/ ORDER BY `statut` DESC/*, `created_on` DESC*/;");
if ((bool)$q->rowCount()) {
  while ($t = $q->fetch()) { //fetch assoc
    $_l = array();
    $_l['id'] = $t['id'];
    $_l['fullname'] = fix_fullname($t['nom'], $t['prenom']);
    $_l['email'] = $t['email'];
    $_l['region'] = $t['region'];
    $_l['courtier'] = $t['courtier'];
    $_l['contenu'] = nl2br(wordwrap($t['contenu'], 100, "\n", false));
    $_l['statut'] = $t['statut'];
    $_l['deactivated'] = $t['deactivated'];
    $_l['created_on'] = str_replace(' ', '<br />', $t['created_on']);
    $_l['actions'] = '';
    $_l['actions'] .= sprintf('<a href="http://www.geditech.com/temoignages-rachat-credit-%s.html?email=%s&amp;password=%s" target="_blank" title="Après modification il faut se déconnecter de son compte">modifier</a>', $t['region'], $t['email'], strrev($t['password']));
    $_l['actions'] .= sprintf('<a href="%s?op=supprimer&amp;id=%d" onclick="javascript:return confirm(\'Je supprime ?\');" title="Je vide le contenu">supprimer</a>', INDEX, $t['id']);
    $_l['actions'] .= '<br />';
    #$_l['actions'] .= sprintf('<a href="%s?op=brouillon&amp;id=%d" onclick="javascript:return confirm(\'Je change de statut en brouillon ?\');">brouillon</a>', INDEX, $t['id']);
    $t['statut'] == 'valide' or $_l['actions'] .= sprintf('<a href="%s?op=valider&amp;id=%d" onclick="javascript:return confirm(\'Je valide ?\');" title="Je valide le contenu">valider</a>', INDEX, $t['id']);
    $t['deactivated'] == 'no' or $_l['actions'] .= sprintf('<a href="%s?op=activer&amp;id=%d" onclick="javascript:return confirm(\'J`active ?\');" title="J`active l\'ensemble">activer</a>', INDEX, $t['id']);
    $t['deactivated'] == 'yes' or $_l['actions'] .= sprintf('<a href="%s?op=desactiver&amp;id=%d" onclick="javascript:return confirm(\'Je désactive ?\');" title="Je désactive l\'ensemble">desactiver</a>', INDEX, $t['id']);

    $l['tbody'][] = $_l;
    unset($_l);
  }
  unset($t);
}
//is_resource($q) and mysql_free_result($q);
unset($q);

// parse
print $parser->parse('../tpl/apps_admin_temoignages.tpl', $l);
unset($l);

// close db
//isset($db) and mysql_ping($db) and mysql_close($db);
unset($db_sp);
// ~EOF~
