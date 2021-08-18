<?php

// restrict acces
if ( !($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
  header('WWW-Authenticate: Basic realm="Restricted area"');
  header('HTTP/1.0 401 Unauthorized');
  print 'Unauthorized area';
  exit;
}


// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));

// includes
include_once ('../inc/initializing.inc');
include_once ('../inc/functions.inc');

// HTML URI constants
define('HTTP_HOST', env('HTTP_HOST'));
define('HTTP_PROTOCOL', 'http'.(env('HTTPS')?'s':'').'://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');

// Settings
$websites = array(
  'http://www.123finances.eu/datas/', //
  'http://www.geditech.com/datas/', //
  'http://www.monrachatdecredit.org/datas/', //
  'http://www.rachatdecredit.org/datas/', //
  'http://www.nouvodepart.com/datas/', //
  'http://www.prosante-finances.fr/datas/', //
  'http://www.regroupez-vos-credits.fr/datas/', //
  #'', //
);

// Session
/*
if ( null == session_start() ) {
session_start();
}
*/

// Timezone - set this before all called function date() and time()
is_callable('date_default_timezone_set') and date_default_timezone_set('Europe/Paris');


// Default settings
$today = date('Y-m-d');
$fake_list = 'fake_%s.txt'; // sprintf format
# refresh every 30 seconds
isset($_GET['today']) or header('Refresh:30;url='.INDEX);

// Overwrite
isset($_GET['today']) and (bool)preg_match('~^(201[2345])[\-](0?[1-9]|1[0-2])[\-](0?[1-9]|[12][0-9]|3[01])$~', $_GET['today']) and $today = $_GET['today'];
$fake_list = sprintf($fake_list, $today);


// Check list
# check again if cURL extension is installed on your serveur
isset($_SESSION['cURL']) or (in_array('curl', get_loaded_extensions()) and $_SESSION['cURL'] = true) or exit('STOP ! cURL not installed.');
# websites list
(is_array($websites) and (bool)count($websites)) or exit('STOP ! list of remote websites is empty');


print 'Check fakes leads for ';

print sprintf('<a href="%s?today=%s" style="text-decoration:none">&laquo;</a>', INDEX, date('Y-m-d', strtotime('-1 day', strtotime($today))));
print sprintf(' <a href="%s" style="text-decoration:none">'.$today.'</a> ', INDEX);
$today < date('Y-m-d') and  print sprintf('<a href="%s?today=%s" style="text-decoration:none">&raquo;</a>', INDEX, date('Y-m-d', strtotime('+1 day', strtotime($today))));

print '<br /><br />';

// Process websites
foreach ($websites as $a => $b) {

  // Set
  # filename
  $b = $b.$fake_list;


  $a != 0 and print '<br /><br />';
  print sprintf('Process of %1$s - <a href="%2$s" target="_blank">%2$s</a>', parse_url($b, PHP_URL_HOST), $b);
  print '<hr />';


  // Check connecion
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_URL, $b);
  curl_setopt($ch, CURLOPT_HEADER, true);
  curl_setopt($ch, CURLOPT_NOBODY, true);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  #curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
  curl_setopt($ch, CURLOPT_MAXREDIRS, 3);
  curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
  curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; .NET CLR 1.1.4322)');
  $t_data = curl_exec($ch);
  curl_close($ch);
  unset($ch);

  // check
  if ($t_data === false) {
    print '&bull; could not connect to URL_HOST<br />';
    #continue;
  }
  else {
    // Get Header code
    preg_match_all("/HTTP\/1\.[1|0]\s(\d{3})/", $t_data, $t_matches);
    // optimize
    unset($t_data);

    // Process
    if ((string )end($t_matches[1]) == '200') {

      // Get content file
      $p_content = f_getData($b);

      // Get lines into a array
      $p_array = preg_split("~\n~", $p_content, -1, PREG_SPLIT_NO_EMPTY);
      // optimize
      unset($p_content);


      if (is_array($p_array)) {

        // debug
        #print '<pre>'.print_r($p_array, true).'</pre>';

        // foreach
        foreach ($p_array as $c => $d) {

          // SPAM
          if (strpos($d, '://') !== false or strpos($d, 'www.') !== false) {
            print '&bull; SPAM <br />';
            #var_dump($d);
            continue;
          }

          // reset
          $_time = '';

          // Process each line
          # delete time #H:i:s#
          if (substr($d, 0, 1) == '#' and substr($d, 9, 1) == '#') {
            $_time = substr($d, 1, 8);
            $d = substr($d, 10);

          }
          # unserialize
          substr($d, 0, 2) == 'a:' and substr($d, -3) == '";}' and $d = unserialize($d);
          # if array
          if (is_array($d)) {
            # append
            $d['_time'] = $_time;
            # trim spaces
            $d = array_map('trim', $d);
            # sort
            ksort($d);
            // debug
            print '<pre>'.print_r($d, true).'</pre>';
          }

          // optimize
          unset($_time);

        }
        // optimize
        unset($c, $d);
      }
      // optimize
      unset($p_array);


    }
    elseif ((string )end($t_matches[1]) == '404') {
      print '&bull; requested file has not found';
    }
    else {
      print '&bull; header code : '.(string )end($t_matches[1]).'<br />';
      #continue;
    }

    // optimize
    unset($t_matches);
  }
  // optimize
  unset($t_data);

}
unset($websites, $a, $b);


// Clean
unset($today);

/**
* Functions
**/
if (!function_exists('f_getData')) {
  function f_getData($url) {
    #if (!(bool)filter_var($url, FILTER_VALIDATE_URL, FILTER_FLAG_HOST_REQUIRED)) {return;}
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1; .NET CLR 1.1.4322)');
    curl_setopt($ch, CURLOPT_FAILONERROR, true);
    #curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_AUTOREFERER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $data = curl_exec($ch);
    curl_close($ch);
    unset($ch);
    return $data;
  }
}
// ~EOF~
