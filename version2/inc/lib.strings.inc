<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


class Strings {


    /**
     * remove_invisible_characters() :: remove invisible characters from the string
     *
     * @param mixed $str
     * @return
     */
    static function remove_invisible_characters($str) {
        static $non_displayables;
        if (!isset($non_displayables)) {
            // every control character except newline (dec 10), carriage return (dec 13), and horizontal tab (dec 09),
            $non_displayables = array('/%0[0-8bcef]/', // url encoded 00-08, 11, 12, 14, 15
                '/%1[0-9a-f]/', // url encoded 16-31
                '/[\x00-\x08]/', // 00-08
                '/\x0b/', '/\x0c/', // 11, 12
                '/[\x0e-\x1f]/' // 14-31
                );
        }
        do {
            $cleaned = $str;
            $str = preg_replace($non_displayables, '', $str);
        } while ($cleaned != $str);
        return $str;
    }


    /**
     * reduce_double_slashes() :: reduce double // except ://
     *
     * @param mixed $str
     * @return
     */
    static function reduce_double_slashes($str) {
        return preg_replace("#([^:])//+#", "\\1/", $str);
    }


    /**
     * reduce_multiples() :: reduce multiple character
     *
     * @param mixed $str
     * @param string $character
     * @param bool $trim
     * @return
     */
    static function reduce_multiples($str, $character = ',', $trim = false) {
        $str = preg_replace('#'.preg_quote($character, '#').'{2,}#', $character, $str);
        if ($trim === true) {
            $str = trim($str, $character);
        }
        return $str;
    }


    /**
     * word_limiter() :: limits a string to X number of words.
     *
     * @access	public
     * @param	string
     * @param	integer
     * @param	string	the end character. Usually an ellipsis
     * @return	string
     */
    static function word_limiter($str, $limit = 100, $end_char = '&#8230;') {
        if (trim($str) == '') {
            return $str;
        }
        preg_match('/^\s*+(?:\S++\s*+){1,'.(int)$limit.'}/', $str, $matches);
        if (strlen($str) == strlen($matches[0])) {
            $end_char = '';
        }
        return rtrim($matches[0]).$end_char;
    }


    /**
     * character_limiter() :: limits the string based on the character count.
     * Preserves complete words so the character count may not be exactly as specified.
     *
     * @access	public
     * @param	string
     * @param	integer
     * @param	string	the end character. Usually an ellipsis
     * @return	string
     */
    static function character_limiter($str, $n = 500, $end_char = '&#8230;') {
        #$str = preg_replace("/\s+/", ' ', str_replace(array("\r\n", "\r", "\n", "\t"), ' ', $str));
        if (strlen($str) <= $n) {
            return $str;
        }
        $out = '';
        foreach (explode(' ', trim($str)) as $val) {
            $out .= $val.' ';
            if (strlen($out) >= $n) {
                $out = trim($out);
                return (strlen($out) == strlen($str))?$out:$out.$end_char;
            }
        }
    }


    /**
     * ascii_to_entities() :: converts High ascii text and MS Word special characters to character entities
     *
     * @access	public
     * @param	string
     * @return	string
     */
    static function ascii_to_entities($str) {
        $count = 1;
        $out = '';
        $temp = array();
        for ($i = 0, $s = strlen($str); $i < $s; $i++) {
            $ordinal = ord($str[$i]);
            if ($ordinal < 128) {
                if (count($temp) == 1) {
                    $out .= '&#'.array_shift($temp).';';
                    $count = 1;
                }
                $out .= $str[$i];
            }
            else {
                if (count($temp) == 0) {
                    $count = ($ordinal < 224)?2:3;
                }
                $temp[] = $ordinal;
                if (count($temp) == $count) {
                    $number = ($count == 3)?(($temp['0'] % 16) * 4096) + (($temp['1'] % 64) * 64) + ($temp['2'] % 64):(($temp['0'] % 32) * 64) + ($temp['1'] % 64);
                    $out .= '&#'.$number.';';
                    $count = 1;
                    $temp = array();
                }
            }
        }
        return $out;
    }


    /**
     * entities_to_ascii() :: converts character entities back to ASCII
     *
     * @access	public
     * @param	string
     * @param	bool
     * @return	string
     */
    static function entities_to_ascii($str, $all = true) {
        if (preg_match_all('/\&#(\d+)\;/', $str, $matches)) {
            for ($i = 0, $s = count($matches['0']); $i < $s; $i++) {
                $digits = $matches['1'][$i];
                $out = '';
                if ($digits < 128) {
                    $out .= chr($digits);

                } elseif ($digits < 2048) {
                    $out .= chr(192 + (($digits - ($digits % 64)) / 64));
                    $out .= chr(128 + ($digits % 64));
                }
                else {
                    $out .= chr(224 + (($digits - ($digits % 4096)) / 4096));
                    $out .= chr(128 + ((($digits % 4096) - ($digits % 64)) / 64));
                    $out .= chr(128 + ($digits % 64));
                }
                $str = str_replace($matches['0'][$i], $out, $str);
            }
        }
        if ($all) {
            $str = str_replace(array("&amp;", "&lt;", "&gt;", "&quot;", "&apos;", "&#45;"), array("&", "<", ">", "\"", "'", "-"), $str);
        }
        return $str;
    }


    static function specialchars($str, $double_encode = true) {
        // Force the string to be a string
        $str = (string )$str;
        // Do encode existing HTML entities (default)
        if ($double_encode === true) {
            $str = htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
        }
        else {
            // Do not encode existing HTML entities
            // From PHP 5.2.3 this functionality is built-in, otherwise use a regex
            if (version_compare(PHP_VERSION, '5.2.3', '>=')) {
                $str = htmlspecialchars($str, ENT_QUOTES, 'UTF-8', false);
            }
            else {
                $str = preg_replace('/&(?!(?:#\d++|[a-z]++);)/ui', '&amp;', $str);
                $str = str_replace(array('<', '>', "'", '"'), array('&lt;', '&gt;', '&#39;', '&quot;'), $str);
            }
        }
        return $str;
    }


    static function chars2entities($string, $charsetString = 'ISO-8859-1') {
        if (is_string($string)) return htmlentities(iconv($charsetString, 'UTF-8//IGNORE', $string), ENT_QUOTES, 'UTF-8');
        return $string;
    }


    static function entities2chars($string, $keepamp = true) {
        $string = (string )$string;
        $string = preg_replace('/(&#*\w+)[\x00-\x20]+;/i', '$1;', $string);
        $string = preg_replace('/(&#x*)([0-9a-f]+);/i', '$1$2;', $string);
        $string = html_entity_decode($string, ENT_COMPAT, 'UTF-8');
        $keepamp and $string = str_replace('&', '&amp;', $string);

        return $string;
    }


    static function quotes2entities($str) {
        return str_replace(array('<', '>', "\'", "\"", "'", '"'), array("&lt;", "&gt;", "&#39;", "&quot;", "&#39;", "&quot;"), $str);
    }


    static function entities2quotes($str) {
        return str_replace(array( /*"&lt;", "&gt;", "&amp;", /**/ "&#39;", "&quot;", "&#39;", "&quot;"), array( /*'<', '>', '&', /**/ "\'", "\"", "'", '"'), $str);
    }


    static function repeater($data, $num = 1) {
        return (((int)$num > 0)?str_repeat($data, $num):'');
    }


    /**
     * parses a string meant for printf and returns an array of found parameters (or NULL if it contains syntax errors)
     *
     * @param mixed $string
     * @return
     */
    static function getPaternString($string) {
        $valid = '/^(?:%%|%(?:[0-9]+\$)?[+-]?(?:[ 0]|\'.)?-?[0-9]*(?:\.[0-9]+)?[bcdeufFosxX])/';
        $originalString = $string;

        $result = array();
        while (strlen($string)) {
            if (!$string = preg_replace('/^[^%]*/', '', $string)) break;

            if (preg_match($valid, $string, $matches)) {
                $result[] = $matches[0];
                $string = substr($string, strlen($matches[0]));
            }
            else {
                print sprintf('"%s" has an error near "%s".', $originalString, $string);
                return null;
            }
        }
        return $result;
    }


    function unicode2entities($string) {
        /* Only do the slow convert if there are 8-bit characters */
        /* avoid using 0xA0 (\240) in ereg ranges. RH73 does not like that */
        if (!ereg("[\200-\237]", $string) and !ereg("[\241-\377]", $string)) return $string;

        // decode three byte unicode characters
        $string = preg_replace("/([\340-\357])([\200-\277])([\200-\277])/e", "'&#'.((ord('\\1')-224)*4096 + (ord('\\2')-128)*64 + (ord('\\3')-128)).';'", $string);

        // decode two byte unicode characters
        $string = preg_replace("/([\300-\337])([\200-\277])/e", "'&#'.((ord('\\1')-192)*64+(ord('\\2')-128)).';'", $string);

        return $string;
    }


    // here's a function which explodes string with delimiter, but if delimiter is "escaped" by backslash, function won't split in that point.
    function explode_escaped($delimiter, $string) {
        $exploded = explode($delimiter, $string);
        $fixed = array();
        for ($k = 0, $l = count($exploded); $k < $l; ++$k) {
            if ($exploded[$k][strlen($exploded[$k]) - 1] == '\\') {
                if ($k + 1 >= $l) {
                    $fixed[] = trim($exploded[$k]);
                    break;
                }
                $exploded[$k][strlen($exploded[$k]) - 1] = $delimiter;
                $exploded[$k] .= $exploded[$k + 1];
                array_splice($exploded, $k + 1, 1);
                --$l;
                --$k;
            }
            else  $fixed[] = trim($exploded[$k]);
        }
        return $fixed;
    }


    function strip_html_tags($str, $allow_tags = array()) {
        !is_array($allow_tags) and $allow_tags = explode(',', $allow_tags);

        $tags = array();
        foreach ((array )($temp = $allow_tags) as $a => $b) {
            $tags[] = '<'.$b.'>';
        }
        unset($temp, $a, $b);

        return strip_tags($str, implode('', $tags));
    }


    function __destruct() {
        unset($this);
    }


}

?>