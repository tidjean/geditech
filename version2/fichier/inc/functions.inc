<?php




# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


function debug($string = '', $exit = false) {
    if (defined('WGRSTUDIO') and WGRSTUDIO) {
        if (is_string($string))
            echo $string.'<br />';
        elseif (is_array($string))
            print '<pre>'.print_r($string, true).'</pre>';
        else
            var_dump($string);
        $exit and exit(0);
        flush();
    }
}


function env($key) {
    if ($key == 'HTTPS') {
        if (isset($_SERVER) and !empty($_SERVER)) {
            return (isset($_SERVER['HTTPS']) and $_SERVER['HTTPS'] === 'on');
        }
        return (strpos(env('SCRIPT_URI'), 'https://') === 0);
    }

    if ($key == 'SCRIPT_NAME') {
        if (env('CGI_MODE') and isset($_ENV['SCRIPT_URL'])) {
            $key = 'SCRIPT_URL';
        }
    }

    $val = null;
    if (isset($_SERVER[$key])) {
        $val = $_SERVER[$key];
    }
    elseif (isset($_ENV[$key])) {
        $val = $_ENV[$key];
    }
    elseif (getenv($key) !== false) {
        $val = getenv($key);
    }

    if ($key === 'REMOTE_ADDR' and $val === env('SERVER_ADDR')) {
        $addr = env('HTTP_PC_REMOTE_ADDR');
        if ($addr !== null) {
            $val = $addr;
        }
    }

    if ($val !== null) {
        return $val;
    }

    switch ($key) {
        case 'SCRIPT_FILENAME':
            if (defined('SERVER_IIS') or SERVER_IIS === true) {
                return str_replace('\\\\', '\\', env('PATH_TRANSLATED'));
            }
            break;
        case 'DOCUMENT_ROOT':
            $name = env('SCRIPT_NAME');
            $filename = env('SCRIPT_FILENAME');
            $offset = 0;
            if (!strpos($name, '.php')) {
                $offset = 4;
            }
            return substr($filename, 0, strlen($filename) - (strlen($name) + $offset));
            break;
        case 'PHP_SELF':
            return str_replace(env('DOCUMENT_ROOT'), '', env('SCRIPT_FILENAME'));
            break;
        case 'CGI_MODE':
            return (PHP_SAPI === 'cgi');
            break;
        case 'HTTP_BASE':
            $host = env('HTTP_HOST');
            if (substr_count($host, '.') !== 1) {
                return preg_replace('/^([^.])*/i', null, $host);
            }
            return '.'.$host;
            break;
    }
    return null;
}


spl_autoload_register('autoload');
function autoload($className) {
    if (class_exists($className, false) or interface_exists($className, false)) {
        return;
    }
    try {
        // DEV : 2010-01-28
        $argvar = func_get_args();
        $func = $argvar[0];
        $funcargs = array_slice($argvar, 1);

        // verify if class file exist
        $classFile = strtolower($className);
        if (file_exists('inc/lib.'.$classFile.EXT_INC)) {
            require_once ('inc/lib.'.$classFile.EXT_INC);
        }
        // check again if className exists
        if (!class_exists($className, false) and !interface_exists($className, false)) {
            throw new Exception(vsprintf('%s("<i>%s</i>") - class missing', array(__function__, $className)));
        }
        // if init method call this to initilize class
        if (method_exists($className, 'init')) {
            call_user_func(array($className, 'init'), $funcargs);
        }
        // if destruct method exists call this to destruct class
        if (method_exists($className, 'destruct')) {
            register_shutdown_function(array($className, 'destruct'));
        }
        return true;
    }
    catch (exception $e) {
        // show error message
        exit($e->getMessage());
    }
}


function file_write($path, $data, $mode = 'w+b') {
    if (!$fp = @fopen($path, $mode)) {
        return false;
    }

    flock($fp, LOCK_EX);
    fwrite($fp, $data);
    flock($fp, LOCK_UN);
    fclose($fp);

    return true;
}


function make($path, $mode = 0755) {
    $path = preg_replace("/(\/){2,}|(\\\){1,}/", '/', $path);
    $path = rtrim($path, '/');

    $dirs = explode('/', $path);
    $final = '';
    $i = 0;
    foreach ($dirs as $element) {
        $final .= rtrim($element, '/').'/';
        if (!is_dir($final) and $i > 0) {
            if (!mkdir($final, $mode))
                return false;
        }
        ++$i;
    }
    unset($path, $final, $dirs, $element);
    return true;
}


function entities2chars($string, $keepamp = true) {
    $string = (string )$string;
    $string = preg_replace('/(&#*\w+)[\x00-\x20]+;/i', '$1;', $string);
    $string = preg_replace('/(&#x*)([0-9a-f]+);/i', '$1$2;', $string);
    $string = html_entity_decode($string, ENT_COMPAT /*, 'UTF-8'*/ );
    $keepamp and $string = str_replace('&', '&amp;', $string);

    return $string;
}


function fix_strftime($date, $format = '%d %B %Y', $show_time = false) {
    strpos($date, ' ') !== false and list($date, $time) = explode(' ', $date);
    if (trim($date) == '' or !(bool)($_date = strtotime($date)))
        return $date;
    (($show_time and $time == '00:00:00') or !$show_time) and $time = '';
    return trim(ltrim(fix_utf8_encode(strftime($format, $_date)), '0').' '.$time);
}


function fix_prefix_tel($number, $format = '2 2 2 2 2') {
    // Get rid of all non-digit characters in number string
    $number_clean = preg_replace('/\D+/', '', (string )$number);
    if (strlen($number_clean) == '10') {
        // Array of digits we need for a valid format
        $format_parts = preg_split('/[^1-9][^0-9]*/', $format, -1, PREG_SPLIT_NO_EMPTY);

        // Number must match digit count of a valid format
        if (strlen($number_clean) !== array_sum($format_parts))
            return $number;

        // Build regex
        $regex = '(\d{'.implode('})(\d{', $format_parts).'})';

        // Build replace string
        for ($i = 1, $c = count($format_parts); $i <= $c; $i++) {
            $format = preg_replace('/(?<!\$)[1-9][0-9]*/', '\$'.$i, $format, 1);
        }

        // Hocus pocus!
        return preg_replace('/^'.$regex.'$/', $format, $number_clean);
    }
    else {
        $number = strrev(trim($number));
        $number = chunk_split($number, 2, ' ');
        $number = strrev(trim($number));
        $number = preg_replace('/^([0]{2}|[0 0]{3})(\d+)/', '+\2', $number, 1);
    }
    return $number;
}

function file_read($file) {
    if (!file_exists($file)) {
        return false;
    }

    if (function_exists('file_get_contents')) {
        return file_get_contents($file);
    }

    if (!$fp = @fopen($file, 'rb')) {
        return false;
    }

    flock($fp, LOCK_SH);

    $data = '';
    if (filesize($file) > 0) {
        $data = &fread($fp, filesize($file));
    }

    flock($fp, LOCK_UN);
    fclose($fp);

    return $data;
}


function helper_array_combine($array_1, $array_2, $use_k = null) {

    $r = array(); // return

    foreach ($array_1 as $k => $v) {
        // use key or value of first array
        ((bool)$use_k and $key = $k) or $key = $v;
        // only if is set
        isset($array_2[$key]) and $r[$key] = $array_2[$key];
    }
    unset($k, $v, $key);

    return $r;
}


function helper_mysql_real_escape_string($string, $db = null) {
    static $mres;
    is_null($mres) and $mres = function_exists('mysql_real_escape_string');

    $string = ($mres and !is_null($db))?mysql_real_escape_string($string, $db):addcslashes($string, "'");

    return $string;
}


function object2array($data) {
    if (is_object($data))
        $data = get_object_vars($data);
    return is_array($data)?array_map(__function__, $data):$data;
}


function mysql_field_array($query) {
    for ($names = array(), $total_fields = mysql_num_fields($query), $i = 0; $i < $total_fields; $i++) {
        $names[] = mysql_field_name($query, $i);
    }
    unset($total_fields, $i);
    return $names;

}


function fix_utf8_encode($string) {
    if (mb_detect_encoding($string) === 'UTF-8' and mb_check_encoding($string, 'UTF-8'))
        return $string;
    else
        return utf8_encode($string);
}


function fix_utf8_decode($string) {
    if (mb_detect_encoding($string) === 'UTF-8' and mb_check_encoding($string, 'UTF-8'))
        return utf8_decode($string);
    else
        return $string;
}


function alpha_dash($str, $utf8 = false) {
    return ($utf8 === true)?(bool)preg_match('/^[-\pL\pN_]++$/uD', (string )$str):(bool)preg_match('/^[-a-z0-9_]++$/iD', (string )$str);
}

function _ucfirst($string, $e = 'UTF-8') {
    if (function_exists('mb_strtoupper') and function_exists('mb_substr') and !empty($string)) {
        $upper = mb_strtoupper($string, $e);
        preg_match('#(.)#us', $upper, $matches);
        $string = $matches[1].mb_substr($string, 1, mb_strlen($string, $e), $e);
    }
    else {
        $string = ucfirst($string);
    }
    return $string;
}


function _ucwords($string) {
    return mb_convert_case($string, MB_CASE_TITLE, 'UTF-8');
}


function _strtolower($string) {
    return mb_convert_case($string, MB_CASE_LOWER, 'UTF-8');
}


function _strtoupper($string) {
    return mb_convert_case($string, MB_CASE_UPPER, 'UTF-8');
}


function urlSEO($string) {
    $string = str_replace(array('&nbsp;' /*, '&amp;'*/ ), ' ', $string);
    $string = trim($string);
    if (ctype_digit($string)) {
        return $string;
    }
    else {
        // decode entity
        $string = preg_replace('/(&#*\w+)[\x00-\x20]+;/i', '$1;', $string);
        $string = preg_replace('/(&#x*)([0-9a-f]+);/i', '$1$2;', $string);
        $string = html_entity_decode($string, ENT_COMPAT /*, 'UTF-8'*/ );

        // replace accented chars
        $accents = '/&([A-Za-z]{1,2})(tilde|grave|ring|acute|circ|cedil|uml|slash|lig|aquo|th|horn|zlig);/';
        $string_encoded = htmlentities($string, ENT_NOQUOTES, 'UTF-8');
        $string = preg_replace($accents, '$1', $string_encoded);

        // clean out the rest
        $replace = array(
            '(\/|\%2F)',
            '([\40])',
            '([^a-zA-Z0-9\-])',
            '(-{2,})');
        $with = array(
            '-',
            '-',
            '',
            '-');
        $string = preg_replace($replace, $with, $string);
        unset($replace, $with);

        // normalize
        $string = strtolower($string);
        $string = trim($string, '-');
    }

    $string == '' and $string = 'index';
    return $string;
}


function fix_fullname($firstname = '', $surname = '', $firstname_upper = true, $_1st = 'firstname') {
    $firstname = trim(_strtolower($firstname));
    $surname = trim(_strtolower($surname));

    (strpos($firstname, ':') !== false and $surname == '') and list($firstname, $surname) = array_map('trim', explode(':', $firstname, 2));
    (strpos($firstname, ' ') !== false and $surname == '') and list($firstname, $surname) = array_map('trim', explode(' ', $firstname, 2));
    if ($firstname == '' and $surname == '')
        return '';

    ((bool)$firstname_upper and $firstname = _strtoupper($firstname)) or $firstname = _ucwords($firstname);
    $surname = _ucwords($surname);


    switch ($_1st):
        case 'firstname':
            $string = $firstname.' '.$surname;
            break;
        case 'surname':
            $string = $surname.' '.$firstname;
            break;
        default:
            $string = '';
    endswitch;

    return trim($string);
}


/**
 * convertFormatDate()
 *
 * @param mixed $date
 * @param string $fromFormat
 * @param string $toFormat
 * @return
 */
function convertFormatDate($date, $fromFormat = 'd-m-Y', $toFormat = 'Y-m-d') {
    switch ($fromFormat):
        case 'Y-m-d':
            list($y, $m, $d) = explode('-', $date, 3);
            break;
        case 'd-m-Y':
            list($d, $m, $y) = explode('-', $date, 3);
            break;
    endswitch;

    switch ($toFormat):
        case 'Y-m-d':
            return sprintf("%04d-%02d-%02d", $y, $m, $d);
            break;
        case 'd-m-Y':
            return sprintf("%02d-%02d-%04d", $d, $m, $y);
            break;
    endswitch;
}


/**
 * uniqueID()
 *
 * @param mixed $prefix
 * @param integer $length
 * @return
 */
function uniqueID($prefix = null, $length = 27) {
    $chars = md5(uniqid(mt_rand(), true));
    $r = array();
    $r[] = substr($chars, 0, 8);
    $r[] = substr($chars, 8, 4);
    $r[] = substr($chars, 12, 4);
    $r[] = substr($chars, 16, 4);
    $r[] = substr($chars, 20, 12);
    if (empty($prefix) and $length == 36)
        return implode('-', $r);
    else
        return trim(substr($prefix.implode('', $r), 0, (int)$length));
}


/**
 * queryInsertRow()
 *
 * @param mixed $table
 * @param mixed $array
 * @return
 */
function queryInsertRow($table, $array) {
    $comma = $listofvalues = $listofelements = '';
    $array = array_map('trim', $array);
    foreach ($array as $elem => $value) {
        switch ($value) {
            case '':
            case 'NULL':
            case null:
                $listofvalues .= ''.$comma.'NULL';
                break;
            case 'NOW':
            case 'NOW()':
                $listofvalues .= $comma.'NOW()';
                break;
            case (strpos($value, 'LAST_INSERT_ID') !== false):
            case (strpos($value, 'DATE_ADD') !== false):
            case (substr($value, 0, 1) == '(' and substr($value, -1) == ')'):
                $listofvalues .= $comma.$value;
                break;
            default:
                #$value = mysql_real_escape_string((string )$value);
                $value = helper_mysql_real_escape_string((string )$value);
                $listofvalues .= "".$comma." '".$value."'";
        }
        $listofelements .= "".$comma." `".$elem."`";
        $comma = ', ';
    }
    unset($elem, $value, $array, $elem, $comma);

    $string = sprintf("INSERT HIGH_PRIORITY INTO `%s` (%s) VALUES (%s)", $table, $listofelements, $listofvalues);
    unset($table, $listofelements, $listofvalues, $onduplicate);

    return $string;
}


/**
 * Functions
 **/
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


/**
 * split_route()
 *
 * @param mixed $route
 * @return array()
 */
function split_route($route) {
    $array = preg_split('/(?<=\\w)(?=([A-Z]|uuid\-[a-f0-9]{8}$|id\-[0-9]{1,8}$))/u', (string )$route, 3, PREG_SPLIT_NO_EMPTY);

    $route = array(
        'app' => null,
        'cmd' => null,
        'uuid' => null,
        'id' => null);

    $array = array_map('_strtolower', $array);
    #debug($array);

    isset($array[0]) and $route['app'] = $array[0];
    isset($array[1]) and $route['cmd'] = $array[1];
    if (isset($array[2]) and false !== strpos($array[2], '-')) {
        list($k, $v) = preg_split('~\-~', $array[2], 2, PREG_SPLIT_NO_EMPTY);
        $route[$k] = $v;
        unset($k, $v);
    }
    unset($array);

    return $route;
}


// translation
function t($variable) {
    global $translations;
    return isset($translations[$variable])?$translations[$variable]:$variable;
}


function convert_size($size, $precision = 2) {
    $unit = array(
        'b',
        'kb',
        'mb',
        'gb',
        'tb',
        'pb');
    return round($size / pow(1024, ($i = floor(log($size, 1024)))), $precision).' '.$unit[$i];
}


function fix_array2xml($root_element_name, $array) {
    $xml = new SimpleXMLElement("<?xml version=\"1.0\"?><".$root_element_name."></".$root_element_name.">");
    $f = create_function('$f,$c,$a', 'foreach($a as $k => $v){if(is_array($v)){$ch=$c->addChild($k);$f($f,$ch,$v);}else{$c->addChild($k,$v);}}unset($a,$k,$v);');
    $f($f, $xml, $array);
    return $xml->asXML();
}


function remove_accents($string) {
    // decode entity
    $string = preg_replace('/(&#*\w+)[\x00-\x20]+;/i', '$1;', $string);
    $string = preg_replace('/(&#x*)([0-9a-f]+);/i', '$1$2;', $string);
    $string = html_entity_decode($string, ENT_COMPAT, 'UTF-8');

    // replace accented chars
    $accents = '/&([A-Za-z]{1,2})(tilde|grave|ring|acute|circ|cedil|uml|slash|lig|aquo|th|horn|zlig);/';
    $string_encoded = htmlentities($string, ENT_NOQUOTES, 'UTF-8');
    $string = preg_replace($accents, '$1', $string_encoded);

    return $string;
}

function convert_rdc_data_to_int($string){
	if($string=='') return $string;
	$str=$string;
	$str=str_ireplace('o', '0', $str);
	//echo $str."<br>";
	$str=preg_replace('/[^0-9,.]+/', '', $str);
	//echo $str."<br>";
	$str = ltrim($str, '0');
	//echo $str."<br>";
	$pattern = "/^(\d{1,3}([.,]\d{3})*|\d+)([.,]\d+)?$/";
	$matches=array();
	if (preg_match($pattern, $str, $matches)){
		//print_r($matches);
		$pos_comma=strpos($matches[1],',');
		$pos_dot=strpos($matches[1],'.');
		if ($pos_comma!=false && $pos_dot!==false){// si il existe des blocs de 3 chiffres avec différents séparateurs le dernier est considéré comme la partie decimale.
			$matches[1]=str_replace($matches[2],'',$matches[1]);
			$matches[3]=$matches[2];
		}
		$str=preg_replace("/[,.]/", "", $matches[1]);
		if (!empty($matches[3])) $str.=preg_replace("/[,.]/", ".", $matches[3]);
		
	}
	else $str=0;
	$first_value=$str;
	
	if ($str==0){
		$str=$string;
		$str = str_ireplace('o', '0', $str);
		$str = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $str), 0, '', '');
		//echo "geditech conversion :".round($str,0)."<hr>";
	}
	//echo "nouvelle conversion : ".round($first_value,0)."<hr>";
	$str=round($str,0);
	return $str;
}

// -EOF-


/**
 * The contents of this file is used only in projects designed by WGR Studio.
 * Any change lines below can cause errors in the functioning of the software.
 *
 * @project		GEDITECH
 * @copyright	2002 - 2012
 **/
