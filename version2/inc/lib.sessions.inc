<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


class Sessions {

    private $config = array();


    // Session singleton
    private static $instance;
    static function getInstance() {
        if (self::$instance == null) {
            $className = __class__;
            self::$instance = new $className();
        }
        return self::$instance;
    }


    function __construct() {

        // settings
        $ini = array();
        $ini['name'] = 'CMSSESSID';
        //$ini['cookie_path'] = preg_replace('#(?<!:)//+#', '/', HTTP_ROOT);
        $ini['cookie_path'] = '/';
		//$ini['cookie_domain'] = null;
        $ini['cookie_domain'] ='.geditech.com';
		$ini['cookie_secure'] = ((bool)env('HTTPS')?true:0);
        $ini['httponly'] = true;
        $ini['gc_probability'] = '2';
        $ini['gc_maxlifetime'] = '7200'; // 2H

        // get config
        $this->config = $ini;
        // ini set
        if (function_exists('ini_set')) {
            ini_set('session.use_cookies', '1');
            ini_set('session.use_only_cookies', '0');
            ini_set('session.use_trans_sid', '0');
            ini_set('url_rewriter.tags', '');
            ini_set('session.cookie_path', $this->config['cookie_path']);
            ini_set('session.cookie_domain', $this->config['cookie_domain']);
            ini_set('session.cookie_secure', $this->config['cookie_secure']);
            ini_set('session.hash_bits_per_character', 4);
            ini_set('session.auto_start', 'off');
            ini_set('session.gc_probability', $this->config['gc_probability']);
            ini_set('session.gc_divisor', 100);
            ini_set('session.gc_maxlifetime', $this->config['gc_maxlifetime']);
        }
    }

    function __destruct() {
        if (isset($_SESSION)) {
            session_write_close();
        }
        return true;
    }

    function start() {
        //session_set_cookie_params((time() + $this->config['gc_maxlifetime']), $this->config['cookie_path'], $this->config['cookie_domain'], $this->config['cookie_secure'], $this->config['httponly']);

        //!self::_verifyCookie($this->config['name']) and session_id(sha1(uniqid(mt_rand(), true)));

        session_name($this->config['name']);

        if (headers_sent()) {
            if (!isset($_SESSION)) {
                $_SESSION = array();
            }
        }
        elseif (!isset($_SESSION)) {
            session_cache_limiter('must-revalidate');
            session_start();
            header('P3P: CP="NOI ADM DEV PSAi COM NAV OUR OTRo STP IND DEM"');
        }
        else {
            session_start();
        }
    }

    private function _verifyCookie($name, $return = false) {
        if (!empty($_COOKIE[$name])) {
            if (self::checkID($_COOKIE[$name]) != null and strlen($_COOKIE[$name]) == 40) {
                $return = true;
            }
        }
        return $return;
    }

    function destroy() {
        $_SESSION = array();
        session_unset();
        session_destroy();
        call_user_func_array('setcookie', self::getCookieParameters(false, -($this->config['gc_maxlifetime'] * 60)));
    }

    private function getCookieParameters($value = null, $expire = 0) {
        $return = array(
            session_name(),
            $value,
            $expire,
            $this->config['cookie_path'],
            $this->config['cookie_domain'],
            $this->config['cookie_secure']);
        return $return;
    }

    function _open($path, $name) {
        return true;
    }

    function _close() {
        //if (date('i') < 18) self::_gc();
        return true;
    }

    function _read($id_session) {
        return '';
    }

    function _write($id_session, $data) {
        return true;
    }

    function _destroy($id_session) {
        return true;
    }

    function _gc() {
        return true;
    }

    private function checkID($id) {
        if (!preg_match('#^([0-9a-f]{40})$#', $id))
            return null;
        return $id;
    }
}

?>