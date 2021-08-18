<?php

define('WGRSTUDIO', (in_array($_SERVER['REMOTE_ADDR'], array('297.202.8.294')) ));

//('109.102.8.194', '5.50.1461', '109.98.247.238', '188.24.42.50')or ($_SERVER['HTTP_HOST'] == 'localhost' and $_SERVER['REMOTE_ADDR'] == '127.0.0.1')
define('WGR_MAIL', 'contact@geditech.com');
// Set the default locale
setlocale(LC_ALL, 'fr_FR.UTF-8');


define('EXT_INC', '.inc');


// initialize settings
if (function_exists('ini_set')) {

    //-- errors
    switch (WGRSTUDIO):

            # enabled
        case true:
            error_reporting(E_ALL | E_STRICT);

            ini_set('display_errors', true);
            ini_set('html_errors', true);
            ini_set('display_startup_errors', true);
            ini_set('log_errors', true);
            #ini_set('error_log', 'syslog.txt');
            ini_set('error_prepend_string', '<font color="red">');
            ini_set('error_append_string', '</font>');
            ini_set('ignore_repeated_errors', false);
            break;

            # disabled
        default:
            error_reporting(E_ALL & ~ E_DEPRECATED);
            #error_reporting(E_ALL & ~ E_NOTICE);

            ini_set('display_errors', false);
            ini_set('html_errors', false);
            ini_set('display_startup_errors', false);
            ini_set('log_errors', false);
            ini_set('ignore_repeated_errors', true);
    endswitch;

    //-- security settings
    ini_set('magic_quotes_runtime', 'off');
    ini_set('register_globals', '0');
    ini_set('session.auto_start', '0');
    ini_set('expose_php', 'off');
    ini_set('safe_mode', 'off');
    ini_set('implicit_flush', 'off');
    ini_set('short_open_tag', 'off');
    #ini_set('y2k_compliance', true);

    ini_set('default_charset', 'utf-8');
    ini_set('open_basedir', dirname(dirname(realpath(__file__)))); # PATH_ROOT
    ini_set('unserialize_callback_func', 'spl_autoload_call');

    //-- utf-8
    if (extension_loaded('mbstring')) {
        ini_set('mbstring.language', 'Neutral');
        ini_set('mbstring.internal_encoding', 'UTF-8');
        ini_set('mbstring.encoding_translation', 'On');
        ini_set('mbstring.http_input', 'auto');
        ini_set('mbstring.http_output', 'UTF-8');
        ini_set('mbstring.detect_order', 'auto');
        ini_set('mbstring.substitute_character', 'none');
        ini_set('default_charset', 'UTF-8');
    }
}

# define GMT+1
is_callable('date_default_timezone_set') and date_default_timezone_set('Europe/Paris');


// -EOF-
