<?php
// start php
ob_start();

// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));

define('DS', DIRECTORY_SEPARATOR);
define('CMS_ROOT', '..'.DIRECTORY_SEPARATOR);

// Set the full path to the docroot
define('PATH_ROOT', realpath(dirname(__file__)).DIRECTORY_SEPARATOR);

// If the front controller is a symlink, change to the real docroot
is_link(PATH_ROOT) and chdir(dirname(realpath(__file__)));

//--------------------------------------------------------------------------
//le dossier page utiliser est celui du répertoire courrant
define('CMS_CURRENT_PAGES','./pages/');
//----------------------------------------------------------tmpl------------------
include_once ('../inc/functions.inc');
// include constants
include_once ('../inc/http.inc');
include_once ('../inc/cms.inc');

include_once ('../inc/lib.requests.inc');
include_once ('../inc/lib.parser.inc');
include_once ('../inc/lib.sessions.inc');
include_once ('../inc/lib.forms.inc');
// HTML URI constants
define('HTTP_HOST', env('HTTP_HOST'));
define('HTTP_PROTOCOL', 'http'.(env('HTTPS')?'s':'').'://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');

//include all inc in ../inc
//foreach (glob(CMS_ROOT."/inc/*.inc") as $filename){
//	include_once $filename;
//}

// include db settings
#include_once ('inc/config.inc');

// load classes
$request = new Requests();
$parser = new Parser;

// start session
$session = new Sessions;
$session->start();

// forms fields
$forms = new Forms();


// start website here
$html = array();
//echo HTTP_AUTOFULL."<br>";
$html['http_autofull'] = HTTP_AUTOFULL;
//redirection vers la home page
$html['http_link_home_page'] = "http://www.geditech.com";
$html['html_assets'] = HTML_ASSETS;
$html['html_body'] = '&nbsp;';
$html['html_navigation'] = file_read(CMS_TPL.'full_path_navigation.tpl');
$html['head_more'] = '';


// check route
$_route = (!is_null($request->get(':route'))?$request->get(':route'):INDEX);

// only if post send_lead
(isset($_POST['step']) and $_POST['step'] == 'send_lead' and $_route = 'devis.php');


// fix end slash
substr($_route, -6) == '.html/' and exit(header('Location:/'.substr($_route, 0, -1), true, 301));
#debug($_route, true);


// process route
$_file = pathinfo($_route);

// global replaced variables
$_r = array();
$_r['current_url'] = str_replace(INDEX, '', /*HTTP_AUTOFULL.*/ $_route);
$_r['html_assets'] = HTML_ASSETS;
# my account
$_r['html_my_account'] = isset($_SESSION['my_account'])?$parser->parse(CMS_TPL.'my_account.tpl', $_r, true, false):$parser->parse(CMS_TPL.'account_forms.tpl', $_r, true, false);
isset($_SESSION['my_account']) and $_file['filename'] == 'formulaire' and exit(header('Location:mon-formulaire.html', true, 301));
# slider
$_r['html_slider'] = $parser->parse(CMS_TPL.'slider.tpl', $_r, true, false);
# respect order for next tpl files
$_r['html_formulaire_mini'] = $parser->parse(CMS_TPL.'formulaire_mini.tpl', $_r, true, false);

$_r['html_formulaire_defisc'] = $parser->parse(CMS_TPL.'formulaire_defisc.tpl', $_r, true, false);

// affiliation - même système que sur 1rachatdecredits.com
// set
if (isset($_GET['nume'])) {
  $_SESSION['num_affilie'] = (bool)abs(intval($_GET['nume']))?(int)$_GET['nume']:'1229';


  include_once ('inc/db_sqlprive.inc');
  if (isset($db_sp)) {
    $t = array();
    $t['affilie'] = $_SESSION['num_affilie'];
    $t['ip'] = env('REMOTE_ADDR');
    $t['site_target'] = env("HTTP_HOST");
    $t['site_referer'] = (!is_null(env("HTTP_REFERER"))?env("HTTP_REFERER"):'acces direct');
    $t['visit_on'] = 'NOW';
    #$t['posted_on'] = '';
    $q = queryInsertRow('stats_clics_affilies', $t);
    $db_sp->query($q);
    //$_SESSION['stats_clics_affilies'] = mysql_insert_id($db_sp);
    $_SESSION['stats_clics_affilies'] = $db_sp->lastInsertId();
    unset($t, $q);

    //mysql_close($db_sp);
    unset($db_sp);
  }

  #WGRSTUDIO and
  exit(header('Location:'.HTTP_AUTOFULL.$_route, true, 301));
}
// fix
isset($_SESSION['num_affilie']) and !is_numeric($_SESSION['num_affilie']) and $_SESSION['num_affilie'] = '1229';


// si fichier HTM
if (file_exists(CMS_CURRENT_PAGES.$_file['filename'].'.htm')) {

  $html['html_content'] = $parser->parse(CMS_CURRENT_PAGES.$_file['filename'].'.htm', $_r);
}
// si fichier PHP
elseif (file_exists(CMS_CURRENT_PAGES.$_file['filename'].'.inc')) {

  $_content = '';
  include_once (CMS_CURRENT_PAGES.$_file['filename'].'.inc');
  $_content = $parser->parse($_content, $_r, false);
  $html['html_content'] = $_content;
  unset($_content);
}
// else
else {
  $html['html_content'] = 'unknow request';
  WGRSTUDIO and $html['html_content'] .= ' '.$_file['filename'];

  // redirect
  WGRSTUDIO or header('Refresh:2;url='.HTTP_AUTOFULL, true, 404);
}

// metatags
file_exists(CMS_CURRENT_PAGES.'_metatags.inc') and include_once (CMS_CURRENT_PAGES.'_metatags.inc');

// footer
file_exists(CMS_CURRENT_PAGES.'_footer.inc') and include_once (CMS_CURRENT_PAGES.'_footer.inc');

unset($_r);
unset($_file);
unset($_route);

// close db connection
//isset($db) and mysql_ping($db) and mysql_close($db);
unset($db);

// parse content
print $parser->parse(CMS_TPL.'full_path_html.tpl', $html);
unset($html);

// cleanup session
$session->__destruct();
unset($session);

ob_end_flush();
// -EOF-
