<?php
# CMS :: security
defined('INDEX') OR exit(header('HTTP/1.1 404 Not Found'));

class Requests{
    // prefix form fields (length)
    private $prefixField = 'form,';
    private $lengthPrefix = '5';

    // Enable or disable automatic XSS cleaning
    protected $usexssclean = TRUE;

    // Are magic quotes enabled?
    protected $magic_quotes_gpc = FALSE;

    // need class Forms
    protected $forms;

    /**
    * Sanitizes global GET, POST and COOKIE data. Also takes care of
    * magic_quotes and register_globals, if they have been enabled.
    *
    * @return  void
    */
    function __construct()
    {

        // magic_quotes_runtime is enabled
        if (get_magic_quotes_runtime()) {
            set_magic_quotes_runtime(0);
        }

        // magic_quotes_gpc is enabled
        if (get_magic_quotes_gpc()) {
            $this->magic_quotes_gpc = TRUE;
        }

        // $_GET
        if (is_array($_GET)) {
            foreach ($_GET as $key => $val) {
                // Sanitize $_GET
                //echo $key."<br>";
                if ($key!='http://www_geditech_com/formulaire_html?nume'
                && $key !='http://www_geditech_com/formulaire_html'
                && $key !='http%3A%2F%2Fwww_geditech_com%2Fformulaire_html'

                && $key!='https://www_geditech_com/formulaire_html?nume'
                && $key !='https://www_geditech_com/formulaire_html'
                && $key !='https%3A%2F%2Fwww_geditech_com%2Fformulaire_html'

                )
                $_GET[self::clean_input_keys($key)] = self::clean_input_data($val);
            }
            unset($key, $val);
        }
        else
        {
            $_GET = array();
        }

        // $_POST
        if (is_array($_POST)) {
            foreach ($_POST as $key => $val) {
                // Sanitize $_POST
                $_POST[self::clean_input_keys($key)] = self::clean_input_data($val);
            }
            unset($key, $val);
        }
        else
        {
            $_POST = array();
        }

        // $_COOKIE
        if (is_array($_COOKIE)) {
            foreach ($_COOKIE as $key => $val) {
                // Sanitize $_COOKIE
                $_COOKIE[self::clean_input_keys($key)] = self::clean_input_data($val);
            }
            unset($key, $val);
        }
        else
        {
            $_COOKIE = array();
        }
    }


    /**
    * Fetch an item from the $_GET array.
    *
    * @param   string   key to find
    * @param   boolean  use value of Forms::$prefixField
    * @return  mixed
    */
    function get($key = array(), $usePrefix = FALSE)
    {
        if ($this->prefixField AND $usePrefix AND $key !== array()) $key = $this->prefixField.$key;
        return self::search_array($_GET, $key);
    }


    /**
    * Fetch an item from the $_POST array.
    *
    * @param   string   key to find
    * @param   boolean  use value of Forms::$prefixField
    * @return  mixed
    */
    function post($key = array(), $usePrefix = FALSE)
    {
        if ($this->prefixField AND $usePrefix AND $key !== array()) $key = $this->prefixField.$key;
        return self::search_array($_POST, $key);
    }


    function postsprefix()
    {
        $all = self::search_array($_POST, array());
        $return = array();
        foreach ($all as $a => $b) {
            if (substr($a, 0, $this->lengthPrefix) === $this->prefixField) {
                $key = substr($a, $this->lengthPrefix);
                $return[$key] = $b;
                unset($key);
            }
        }
        unset($all, $a, $b);
        return $return;
    }

    function getsprefix()
    {
        $all = self::search_array($_GET, array());
        $return = array();
        foreach ($all as $a => $b) {
            if (substr($a, 0, $this->lengthPrefix) === $this->prefixField) {
                $key = substr($a, $this->lengthPrefix);
                $return[$key] = $b;
                unset($key);
            }
        }
        unset($all, $a, $b);
        return $return;
    }



    /**
    * Fetch an item from the $_COOKIE array.
    *
    * @param   string   key to find
    * @return  mixed
    */
    function cookie($key = array())
    {
        return self::search_array($_COOKIE, $key);
    }


    /**
    * Fetch an item from the $_SERVER array.
    *
    * @param   string   key to find
    * @return  mixed
    */
    function server($key = array())
    {
        return self::search_array($_SERVER, $key);
    }


    /**
    * Fetch an item from a global array.
    *
    * @param   array    array to search
    * @param   string   key to find
    * @return  mixed
    */
    private function search_array($array, $key)
    {
        if ($key === array()) return $array;
        // if the key is a array
        if (($l = strpos($key, '[')) !== FALSE) {
        $n = substr($key, 0, $l);
        $k = substr(trim($key, ']'), ($l + 1));

        if (!isset($array[$n][$k])) return NULL;
            // Get the value
            $value = $array[$n][$k];
        }
        // else
        else {
            if (!isset($array[$key])) return NULL;
            // Get the value
            $value = $array[$key];
        }

        if ($this->usexssclean === TRUE) $value = self::xss_clean($value);

        return $value;
    }


    /**
    * Clean cross site scripting exploits from string.
    * Note - This function should only be used to deal with data upon submission.
    * It's not something that should be used for general runtime processing
    * since it requires a fair amount of processing overhead.
    *
    * @param   string  data to clean
    * @return  string
    */
    private static function xss_clean($data)
    {
        if (is_array($data)) {
            foreach ($data as $key => $val) {
                $data[$key] = self::xss_clean($val);
            }
            return $data;
        }

        // Do not clean empty strings
        if (($data = trim($data)) === '') return $data;

        // Fix &entity;
        $data = preg_replace('/&(?!#?[a-zA-Z0-9]{2,};)/ui', '&amp;', $data); // convert & to &amp;
        $data = str_replace(array('&amp;', '&lt;', '&gt;'), array('&amp;amp;', '&amp;lt;', '&amp;gt;'), $data);
        $data = preg_replace('/(&#*\w+)[\x00-\x20]+;/u', '$1;', $data);
        $data = preg_replace('/(&#x*[0-9A-F]+);*/iu', '$1;', $data);
        $data = html_entity_decode($data, ENT_COMPAT, 'UTF-8');

        // Remove any attribute starting with "on" or xmlns
        $data = preg_replace('#(<[^>]+?[\x00-\x20"\'])(?:on|xmlns)[^>]*+>#iu', '$1>', $data);

        // Remove javascript: and vbscript: protocols
        $data = preg_replace('#([a-z]*)[\x00-\x20]*=[\x00-\x20]*([`\'"]*)[\x00-\x20]*j[\x00-\x20]*a[\x00-\x20]*v[\x00-\x20]*a[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2nojavascript...', $data);
        $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*v[\x00-\x20]*b[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2novbscript...', $data);
        $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*-moz-binding[\x00-\x20]*:#u', '$1=$2nomozbinding...', $data);

        // Only works in IE: <span style="width: expression(alert('Ping!'));"></span>
        $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?expression[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
        $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?behaviour[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
        $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:*[^>]*+>#iu', '$1>', $data);

        // Remove namespaced elements (we do not need them)
        $data = preg_replace('#</*\w+:\w[^>]*+>#i', '', $data);

        // Remove really unwanted tags
        do {
            $old_data = $data;
            // BUG : 2010-03-11 - if uncomment you can post object tags (used by youtube or other video flash player)
            //$data = preg_replace('#</*(?:applet|b(?:ase|gsound|link)|embed|frame(?:set)?|i(?:frame|layer)|l(?:ayer|ink)|meta|object|s(?:cript|tyle)|title|xml)[^>]*+>#i', '', $data);
            // without "object" tag
            $data = preg_replace('#</*(?:applet|b(?:ase|gsound|link)|embed|frame(?:set)?|i(?:frame|layer)|l(?:ayer|ink)|meta|s(?:cript|tyle)|title|xml)[^>]*+>#i', '', $data);
        } while ($old_data !== $data);

        return $data;
    }


    /**
    * This is a helper method. It enforces W3C specifications for allowed
    * key name strings, to prevent malicious exploitation.
    *
    * @param   string  string to clean
    * @return  string
    */
    private function clean_input_keys($str)
    {
        if (!preg_match('#^[a-z-A-Z0-9\:_,\.\-]++$#uD', $str)) {
            exit(sprintf('%s() - Disallowed key characters in global data.', __METHOD__));
        }
        return $str;
    }


    /**
    * This is a helper method. It escapes data and forces all newline
    * characters to "\n".
    *
    * @param   unknown_type  string to clean
    * @return  string
    */
    private function clean_input_data($str)
    {
        if (is_array($str)) {
            $new_array = array();
            
            foreach ($str as $key => $val) {
                // Recursion!
                $new_array[self::clean_input_keys($key)] = self::clean_input_data($val);
            }
            unset($key, $val);
            return $new_array;
        }

        if ($this->magic_quotes_gpc === TRUE) {
            // Remove annoying magic quotes
            $str = stripslashes($str);
        }

        if ($this->usexssclean === TRUE) {
            $str = self::xss_clean($str);
        }

        if (strpos($str, "\r") !== FALSE) {
            // Standardize newlines
            $str = str_replace(array("\r\n", "\r"), "\n", $str);
        }

        return $str;
    }

    function __destruct()
    {
        //unset($this);
    }
}
?>
