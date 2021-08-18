<?php
// restrict acces
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
  header('WWW-Authenticate: Basic realm="Restricted area"');
  header('HTTP/1.0 401 Unauthorized');
  print 'Unauthorized area';
  exit(0);
}

# refresh
header('Refresh:3600;url='.basename(__file__));


// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));

// includes
include_once ('../inc/initializing.inc');
include_once ('../inc/functions.inc');
include_once ('../inc/lib.parser.inc');

// HTML URI constants
define('HTTP_HOST', env('HTTP_HOST'));
define('HTTP_PROTOCOL', 'http'.(env('HTTPS')?'s':'').'://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');

// include constants
include_once ('../inc/http.inc');

// Classes
$parser = new Parser;

// connect to db rachatdecredit.org
/*
$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45');
mysql_select_db('rachatde');
mysql_ping($db_rc) or die('Not connected on RDC');
#$db_rc->query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;");
*/
include_once('../inc/db_rachatde.inc');
include_once('../inc/db_sqlprive.inc');
// request
$t_ym = ((isset($_GET['ym'])
and ((ctype_digit($_GET['ym']) and strlen($_GET['ym']) == 6 and $_GET['ym'] >= 201311)
or (ctype_digit($_GET['ym']) and strlen($_GET['ym']) == 8 and $_GET['ym'] >= 20131101))
)?$_GET['ym']:date('Ym'));
$t_ym=substr($t_ym,0,6);
//echo $t_ym."<br>";
$first_day=1;
if (ctype_digit($_GET['ym']) && strlen($_GET['ym']) == 8 && $_GET['ym'] >= 20131101) $first_day=substr($_GET['ym'],-2);
//echo $first_day."<br>";
// currently
$t_cd = date('d');
$t_cm = substr($t_ym, -2);
$t_cy = substr($t_ym, 0, 4);
// currently ymd
$t_c_ymd = $t_cy.'-'.$t_cm.'-'.$t_cd;
$t_cymd = $t_cy.$t_cm.$t_cd;

$t_ymd = date('Ymd');

// previous month
$t_lm = date('Ym', strtotime('last month', strtotime($t_cy.'-'.$t_cm.'-01')));
// next month
$t_nm = date('Ym', strtotime('next month', strtotime($t_cy.'-'.$t_cm.'-01')));
// get total days number for currently month

$t_c_ym01=$t_cy.'-'.$t_cm.'-01';
if (date("Y-m-t", strtotime($t_c_ym01))>date('Y-m-d')){
  $t_cm_total_days = intval($t_cd);
}
else{
  $t_cm_total_days = intval(date("t", strtotime($t_c_ym01)));
}
//echo $t_cm_total_days."<hr>";
$date_deb=substr($_GET['ym'],2,6);
$date_fin=date('ymt', strtotime($t_c_ym01));
//echo $t_c_ym01." ".$date_fin." ".date('ymd');
if ($date_fin>date('ymd')) $date_fin=date('ymd');
//echo " ".$date_fin."<br>";
//echo $t_cd."<br>";
// reset
$websites = array();


// get websites from dossier table this month on this year
$q = sprintf("SELECT `a`.`num` as `a_num`, `d`.`num` as `d_num`, `a`.`Url` as `a_url`
FROM `dossier` `d`
LEFT JOIN `affiliers` `a` ON `a`.`num` = `d`.`num`
WHERE `d`.`date` LIKE '%d%%' AND `d`.`num` NOT IN ('') AND `d`.`num` NOT LIKE '%% %%'
GROUP BY `d`.`num`
ORDER BY `d`.`num` ASC
;", substr($t_cy, -2).$t_cm);

if (ctype_digit($_GET['ym']) && strlen($_GET['ym']) == 8 && $_GET['ym'] >= 20131101){
  $q = sprintf("SELECT `a`.`num` as `a_num`, `d`.`num` as `d_num`, `a`.`Url` as `a_url`
  FROM `dossier` `d`
  LEFT JOIN `affiliers` `a` ON `a`.`num` = `d`.`num`
  WHERE `d`.`date` BETWEEN '%d' AND '%d' AND `d`.`num` NOT IN ('') AND `d`.`num` NOT LIKE '%% %%'
  GROUP BY `d`.`num`
  ORDER BY `d`.`num` ASC
  ;", $date_deb, $date_fin);
}
#debug($q, true);
// run query
//echo $q;
$q = $db_sp->query($q);
// if results
if ((bool)$q->rowCount()) {
  // while
  while ($r = $q->fetch()) {

    // if d_num is numeric
    if (is_numeric($r['d_num'])) {
      // if affilie
      if (!is_null($r['a_url'])) {
        $r['hostname'] = $r['a_url'] and $r['num'] = $r['a_num'];
      }
      // else
      else {
        $r['hostname'] = $r['num'] = $r['d_num'];
      }
    }
    else {
      $r['hostname'] = $r['d_num'] and $r['num'] = null;
    }

    // if hostname is not numeric
    if (!is_numeric($r['hostname'])) {
      // fix
      $r['hostname'] = strtolower($r['hostname']);
      // pregmatch
      preg_match('~^((?P<scheme>[^:/?#]+):(//))?((\\3|//)?(?:(?P<user>[^:]+):(?P<pass>[^@]+)@)?(?P<host>[^/?:#]*))(:(?P<port>\\d+))?(?P<path>[^?#]*)(\\?(?P<query>[^#]*))?(#(?P<fragment>.*))?~u', $r['hostname'], $t);
        // get
        $r['hostname'] = $t['host'];
        unset($t);
        # delete www.
        $r['hostname'] = str_replace('www.', '', $r['hostname']);
        // set
        if ($r['hostname'] != '') {
          (is_null($r['num']) and $websites[] = $r['hostname']) or $websites['#'.$r['num']] = $r['hostname'];
        }
      }
      else {
        // set
        $r['hostname'] != '' and $websites[] = $r['hostname'];
      }
    }
    unset($r);
  }
  //is_resource($q) and mysql_free_result($q);
  unset($q);

  /* *
  // all websites that not registered into affiliers table
  !in_array('geditech.com', $websites) and $websites[] = 'geditech.com';
  !in_array('123finances.eu', $websites) and $websites[] = '123finances.eu';
  !in_array('tousnoscredits.com', $websites) and $websites[] = 'tousnoscredits.com';
  !in_array('nouvodepart.com', $websites) and $websites[] = 'nouvodepart.com';
  !in_array('regroupez-vos-credits.fr', $websites) and $websites[] = 'regroupez-vos-credits.fr';
  !in_array('monrachatdecredit.org', $websites) and $websites[] = 'monrachatdecredit.org';
  !in_array('prosante-finances.fr', $websites) and $websites[] = 'prosante-finances.fr';
  !in_array('regroupementdescredits.fr', $websites) and $websites[] = 'regroupementdescredits.fr';
  !in_array('rachatdecredit.org', $websites) and $websites[] = 'rachatdecredit.org';
  #!in_array('',$websites) and $websites[] = '';
  /**/
  // normalize
  # error if sort
  # _sort($websites);
  # error if array_unique
  #_$websites = array_unique($websites);
  #debug($websites, true);

  // reset
  $l = array();
  $l['http_autofull'] = HTTP_AUTOFULL;

  // thead
  $t_ym > 201311 and $l['href_prev_month'] = '&laquo; <a href="'.INDEX.'?ym='.$t_lm.'">'.fix_strftime($t_lm.'01', '%B %Y').'</a>';
  $t_ym < date('Ym') and $l['href_next_month'] = '<a href="'.INDEX.'?ym='.$t_nm.'">'.fix_strftime($t_nm.'01', '%B %Y').'</a> &raquo;';
  $t_ym == date('Ym') and $l['href_next_month'] = '<a href="'.INDEX.'">actualizer (F5)</a>';


  for ($d = $first_day; $d <= $t_cm_total_days; $d++) {
    $d = str_pad($d, 2, '0', STR_PAD_LEFT);
    $l['ths'][] = array( //
      'day' => substr(fix_strftime($t_cy.'-'.$t_cm.'-'.$d, '%a'), 0, 2), //
      'num' => $d, //
    );
  }
  unset($d, $t);

  $l['currently_month'] = fix_strftime($t_c_ymd, '%B %Y');
  $l['total_month'] = 0;
  # total proprietaires, locataires et ficp
  $l['total_proprietaires'] = $l['total_locataires'] = $l['total_ficp'] = $l['total_ib'] = $l['total_gains'] = 0;


  $l['tfs'] = array();

  if (!(bool)count($websites)) {
    $l['tfs'][0] = array('colspan' => ' colspan="'.$t_cm_total_days.'"');
    $l['tbody'][0]['tbs'][0] = array('colspan' => ' colspan="'.$t_cm_total_days.'"', 'w_total_day' => 'aucun résultat');
  }


  // href
  $t_ym != substr($t_ymd, 0, 6) and $l['href_index'] = '&raquo; <a href="'.INDEX.'">mois en cours</a>';


  // process websites
  foreach ($websites as $a => $b) {
    //echo $a." | ".$b." > ";
    // reset
    $_l = array();

    $_l['w_hostname'] = $_l['w_hostname_substr'] = $b;
    #strlen($b) > 20 and $_l['w_hostname_substr'] = substr($b, 0, 17).'...';

    $_l['w_total_month'] = 0;

    # total proprietaires, locataires et ficp
    $_l['w_t_p'] = $_l['w_t_l'] = $_l['w_t_f'] = $_l['w_t_i'] = $_l['w_t_g'] = 0;

    // foreach each day of month for this hostname
    for ($d = $first_day; $d <= $t_cm_total_days; $d++) {
      // fix day
      //echo " ".$d.";";
      $d = str_pad($d, 2, '0', STR_PAD_LEFT);

      // reset cols
      $__l = array();
      $__l['w_total_day'] = 0;

      // sum of column
      !isset($l['tfs'][$d]) and $l['tfs'][$d]['total_day'] = 0;


      if ($t_ymd >= $t_cy.$t_cm.$d) {
        // count
        $q = sprintf("SELECT
        COUNT(DISTINCT `d`.`email`) as `total`,
        SUM(IF(LOWER(`d`.`Logement`) LIKE '%%ocataire%%', 1, 0)) as `total_locataires`,
        SUM(IF(LOWER(`d`.`Logement`) LIKE '%%ropri%%', 1, 0)) as `total_proprietaires`,
        SUM(IF(LOWER(`d`.`moyen_connu`) = 'oui', 1, 0)) as `total_ficp`,
        SUM(IF(LOWER(`d`.`autres`) = 'oui', 1, 0)) as `total_ib`
        FROM `dossier` `d`
        WHERE `d`.`date` = '%d'
        AND (`d`.`num` = '%d' OR `d`.`num` = '%s')
        LIMIT 1
        ;", substr($t_cy, -2).$t_cm.$d, (is_numeric($a)?0:substr($a, 1)), $b);
        #debug($q.PHP_EOL, true);
        //echo $q."<hr>";
        $q = $db_sp->query($q);
        if ((bool)$q->rowCount()) {
          $q = $q->fetch();
          $__l['w_total_day'] = $q['total'];
          $_l['w_total_month'] += $q['total'];
          $_l['w_t_l'] += $q['total_locataires'];
          $_l['w_t_p'] += $q['total_proprietaires'];
          $_l['w_t_f'] += $q['total_ficp'];
          $_l['w_t_i'] += $q['total_ib'];
        }
        //is_resource($q) and mysql_free_result($q);
        unset($q);
      }

      // sum of column
      $l['tfs'][$d]['total_day'] += $__l['w_total_day'];

      // append
      $_l['tbs'][] = $__l;
      unset($__l);
    }
    unset($d, $t);
    $q = sprintf("SELECT  SUM(`slv`.`prix`) as `total_gains`
    FROM `dossier` `d`
    RIGHT JOIN `stats_leads_vendus` `slv` ON `slv`.`ident` = d.ident
    WHERE `d`.`date` LIKE '%d%%'
    AND (`d`.`num` = '%d' OR `d`.`num` = '%s')
    ", substr($t_cy, -2).$t_cm, (is_numeric($a)?0:substr($a, 1)), $b);

    if (ctype_digit($_GET['ym']) && strlen($_GET['ym']) == 8 && $_GET['ym'] >= 20131101){
      $q =sprintf("SELECT  SUM(`slv`.`prix`) as `total_gains`
      FROM `dossier` `d`
      RIGHT JOIN `stats_leads_vendus` `slv` ON `slv`.`ident` = d.ident
      WHERE `d`.`date` BETWEEN '%d' AND '%d'
      AND (`d`.`num` = '%d' OR `d`.`num` = '%s')
      ",$date_deb,$date_fin ,(is_numeric($a)?0:substr($a, 1)), $b);
    }
    //echo "<hr><hr>".$q."<hr>";
    #debug($q.PHP_EOL, true);
    $q = $db_sp->query($q);
    if ((bool)$q->rowCount()) {
      $q = $q->fetch();
      $_l['w_t_g'] = $q['total_gains'];
      $_l['w_t_ga']=number_format(($_l['w_t_g']/$_l['w_total_month']),2);
    }
    //is_resource($q) and mysql_free_result($q);
    unset($q);


    // sum of month
    $l['total_month'] += $_l['w_total_month'];
    $l['total_proprietaires'] += $_l['w_t_p'];
    $l['total_locataires'] += $_l['w_t_l'];
    $l['total_ficp'] += $_l['w_t_f'];
    $l['total_ib']+=$_l['w_t_i'];
    $l['total_gains'] += $_l['w_t_g'];
    $l['total_gains_moyen'] = number_format($l['total_gains']/$l['total_month'],2);

    // append
    $l['tbody'][] = $_l;
    unset($_l);
    //echo "<hr>";
  }
  unset($websites, $a, $b);

  // parse
  print $parser->parse('../tpl/apps_stats_leads.tpl', $l);
  unset($l);

  // close connection with db
  //mysql_ping($db_rc) and mysql_close($db_rc);
  unset($db_sp);
  // ~EOF~
