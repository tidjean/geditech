<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


class Parser {


    private $l_delim = '{{';
    private $r_delim = '}}';
    var $sanitize = false;


    /**
     * Parser::parse() - parses pseudo-variables contained in the specified template,
     * replacing them with the data in the second param
     */
    function parse($file, $data, $useFile = true, $cleanTags = true) {
        switch ((bool)$useFile) {
            case true:
                $c = self::getContentFile($file);
                if ((bool)$c === false) return false;
                break;
            case false:
                $c = trim($file);
                break;
        }

        if (trim($c) === '') return false;
        #$c = self::removeEmptyLines($c);

        if (is_array($data)) {
            foreach ($data as $key => $val) {
                if (is_array($val)) {
                    $c = $this->_parse_pair($key, $val, $c);
                }
                else {
                    $c = $this->_parse_single($key, (string )$val, $c);
                }
            }
            unset($key, $val);
        }
        unset($file, $data, $useFile);

        (bool)$cleanTags and $c = self::cleanTags($c);
        if ($this->sanitize) $c = self::sanitize($c);
        // remove comments
        #$c = self::removeComments($c);
        // return content
        return $c;
    }

    private function removeComments($content) {
        return preg_replace('#<!--(.+?)-->#', ' merde', $content);
    }

    /**
     * Parser::removeEmptyLines()
     *
     * @param mixed $content
     * @return
     */
    private function removeEmptyLines($content) {
        return preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", "\n", $content);
    }


    /**
     * Parser::sanitize()
     *
     * @param mixed $content
     * @return
     */
    private function sanitize($content) {
        // replace some characteres with [::space::]
        $content = str_replace(array("\v", "\f", "\x"), ' ', $content);
        // replace NULL chars
        $content = preg_replace('/\0+/', '', $content);
        $content = preg_replace('/(\\\\0)+/', '', $content);
        // sanitize content
        //BUG: already removed empty lines
        $content = preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", "\n", $content);
        //BUG:accent chars not allowed
        #$content = preg_replace(array('/\>[^\S ]+/s', '/[^\S ]+\</s', '/(\s)+/s'), array('>', '<', '\\1'), $content); # remove spaces after >, before < and double spaces
        $content = preg_replace('/>[\s]+</', '><', $content); #trim all spaces from > [here] <
        // return
        return $content;
    }


    /**
     * Parser::cleanTags()
     *
     * @return
     */
    private function cleanTags($content) {
        return preg_replace('/'.preg_quote($this->l_delim).'(\/?\w+)'.preg_quote($this->r_delim).'/i', '', $content);
    }


    /**
     * Parser::_parse_single() - parse a single key/value
     *
     * @param mixed $key
     * @param mixed $val
     * @param mixed $string
     * @return
     */
    private function _parse_single($key, $val, $string) {
        return str_replace($this->l_delim.$key.$this->r_delim, $val, $string);
    }


    /**
     * Parser::_parse_pair() - {some_tag} string... {/some_tag}
     *
     * @param mixed $variable
     * @param mixed $data
     * @param mixed $string
     * @return
     */
    private function _parse_pair($variable, $data, $string) {
        if (($match = self::_match_pair($string, $variable)) === false) {
            return $string;
        }
        $str = '';
        foreach ($data as $row) {
            $temp = $match['1'];
            foreach ($row as $key => $val) {
                if (!is_array($val)) {
                    $temp = self::_parse_single($key, $val, $temp);
                }
                else {
                    $temp = self::_parse_pair($key, $val, $temp);
                }
            }
            $str .= $temp;
        }
        return str_replace($match['0'], $str, $string);
    }


    /**
     * Parser::_match_pair() - matches a variable pair
     *
     * @param mixed $string
     * @param mixed $variable
     * @return
     */
    private function _match_pair($string, $variable) {
        if (!preg_match('|'.$this->l_delim.$variable.$this->r_delim.'(.+?)'.$this->l_delim.'/'.$variable.$this->r_delim.'|sU', $string, $match)) {
            return false;
        }
        return $match;
    }


    /**
     * Parser::getContentFile()
     *
     * @param mixed $file
     * @return
     */
    private function getContentFile($file) {
        // check file
        if (!file_exists($file)) return false;
        // get contents
        $c = file_get_contents($file);
        // encode content in to utf8
        $c = mb_convert_encoding($c, 'UTF-8', mb_detect_encoding($c, 'auto', true));
        // Remove UTF-8 BOM and marker character in input, if present.
        $c = preg_replace("{^\xEF\xBB\xBF|\x1A}", '', $c);
        // return contents
        return trim($c);
    }


    /**
     * Parser::set_delimiters() - set the left/right variable delimiters
     *
     * @param string $l
     * @param string $r
     * @return void
     */
    function set_delimiters($l = '{{', $r = '}}') {
        $this->l_delim = $l;
        $this->r_delim = $r;
    }


    function get_tags($string, $path_file = null) {
        // initialize
        $r = array();
        $string = (string )$string;
        if (!is_null($path_file)) {
            $string = (string )self::getContentFile($path_file);
        }
        unset($path_file);

        // get array's
        $is_array = preg_match_all('#('.$this->l_delim.'([\w]+)'.$this->r_delim.')(.+?)('.$this->l_delim.'\/\\2'.$this->r_delim.')#sU', $string, $match, PREG_SET_ORDER);
        if ((bool)$is_array) {
            foreach ($match as $k => $v) {
                if (($v[3] = trim($v[3])) != '') {
                    $r[(string )$v[2]] = self::get_tags($v[3]);
                }
            }
            unset($match, $k, $v);
        }
        unset($is_array);
        // clean array's from string
        $string = preg_replace('#('.$this->l_delim.'([\w]+)'.$this->r_delim.')(.+?)('.$this->l_delim.'\/\\2'.$this->r_delim.')#sU', '', $string);
        // get is_string
        $is_string = preg_match_all('#'.$this->l_delim.'([\w]+)'.$this->r_delim.'#', $string, $match, PREG_SET_ORDER);
        if ((bool)$is_string) {
            foreach ($match as $k => $v) {
                if (($v = trim($v[1])) != '') {
                    $r[] = $v;
                }
            }
            unset($match, $k, $v);
        }
        unset($is_string);
        // clean
        unset($string);
        // return array
        return $r;
    }


    function __destruct() {
        unset($this);
    }


}

?>