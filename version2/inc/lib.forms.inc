<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


class Forms {

    // prefix form fields (length)
    private $prefixField = 'form,';
    private $lengthPrefix = '5';
    // if use tabindex
    private $tabIndex = 1;
    // beautifier code
    private $beautifier = true;

    private $form_oppened = false;

    function __get($property) {
        // return static if isset
        if (isset(self::${$property})) {
            return $this->${$property};
        }
        // return private or protected if isset
        elseif (isset($this->{$property})) {
            return $this->{$property};
        }
        // return null if not
        else  return null;
    }

    function select($name, $options = array(), $selected = array(), $translate = null, $prefixTranslate = null, $useEmpty = null, $size = null, $usePrefix = true, $disabled = null, $attrs = array()) {
        $usePrefix and $name = $this->prefixField.$name;
        $a = $attrs;
        $a['name'] = $name;
        // if use tabIndex set him
        if ((int)$this->tabIndex != 0) $a['tabindex'] = ++$this->tabIndex;
        // valid size
        if (!is_numeric($size) or (!empty($a['size']) and !is_numeric($a['size']))) $size = 1;
        // if multiple
        if ((int)$size > 1 or (!empty($a['size']) and (int)$a['size'] > 1)) {
            $a['size'] = (isset($a['size'])?$a['size']:$size);
            $a['multiple'] = 'multiple';
            $a['name'] = $a['name'].'[]';
        }
        if ($disabled or (isset($a['disabled']) and ($a['disabled'] == 'yes' or (bool)$a['disabled'] == true))) $a['disabled'] = 'disabled';
        // valid useEmpty
        $textEmpty = '&nbsp;';
        if (($useEmpty === true or (!empty($useEmpty) and $textEmpty = $useEmpty)) or (!empty($a['useempty']) and $a['useempty'] === 'yes')) $useEmpty = true;
        #if ((bool)$prefixTranslate === false or (isset($a['prefixtranslate']) and is_string($a['prefixtranslate']))) $prefixTranslate = $a['prefixtranslate'];
        // valid $translate value
        if ($translate === true and (isset($a['translate']) and empty($a['translate']))) $translate = 'yes';
        if (!is_string($translate) and (isset($a['translate']) and empty($a['translate']))) $translate = 'no';
        if (isset($a['translate']) and is_string($a['translate'])) $translate = $a['translate'];
        is_null($translate) and $translate = 'no';
        // save arguments to use later
        $_args = $a;
        unset($a); // ATTENTION!!! if something not work do not unset $a - some keys is not realy attributes
        // begin output
        $output = '';
        // valid options
        if (empty($options)) $options = array();
        if (is_string($options) and strpos($options, '|') !== false) $options = preg_split('~\|~', $options, -1, PREG_SPLIT_NO_EMPTY);
        if (!is_array($options) and !empty($options)) $options = array($options);
        #sort($options);
        // valid selected
        if (empty($selected)) $selected = array();
        if (is_string($selected) and strpos($selected, '|') !== false) $selected = preg_split('~\|~', $selected, -1, PREG_SPLIT_NO_EMPTY);
        if (!is_array($selected) and !empty($selected)) $selected = array($selected);
        #sort($selected);
        # BUG :: 2010-02-02 no merge recursive problems with option group
        // make sure you have options and selected arrays
        #if (substr($translate, -7) !== 'special' AND !empty($selected)) {
        #	$options = array_merge_recursive($selected, $options);
        #}
        # BUG :: 2009-06-10 if $options values is array table array_unique has not been recomanded
        #$options = array_unique($options);
        if (count($options) > 1) unset($options[implode('', array_keys($options, null, true))]);
        if (!(bool)count($options) or $useEmpty) {
            $output .= self::tag('option', (((!isset($options[0]) or $options[0] === null) and $useEmpty)?array('value' => '', 'selected' => 'selected'):array('value' => '')), null, 3).$textEmpty.self::closeTag('option');
        }
        // process options
        // natural case sort
        //natsort($options);


        // if options
        if (count($options)) {
            #print_r($name."\n");
            #print_r($options);
            #print_r($selected);
            // options tags
            foreach ($options as $a => $b) {
                // if optgroup present
                if (is_array($b)) {
                    $output .= self::tag('optgroup', array('label' => (substr($translate, 0, 3) == 'yes'?t('_optgroup.'.$a):$a)), null, 3);
                    foreach ($b as $c => $d) {
                        $d = (string )$d;
                        // make sure the $string is in valid format $translate
                        if (substr($translate, -7) === 'special' and strpos($d, ';') === false) {
                            $translate = 'no';
                        }
                        // process translate
                        switch ($translate) {
                            case 'yes':
                                $text = $d;
                                $t['value'] = $d;
                                if (!empty($selected)) {
                                    if (in_array($d, $selected, true)) $t['selected'] = 'selected';
                                }
                                break;
                            case 'no':
                                $text = $t['value'] = $d;
                                if (!empty($selected)) {
                                    if (in_array($d, $selected, true)) $t['selected'] = 'selected';
                                }
                                break;
                            case 'yes-special';
                                list($d, $text) = preg_split('~;~', $d, 2, PREG_SPLIT_NO_EMPTY);
                                $t['value'] = $d;
                                if (!empty($selected)) {
                                    if (in_array($d, $selected, true)) $t['selected'] = 'selected';
                                }
                                break;
                            case 'no-special';
                                list($d, $text) = preg_split('~;~', $d, 2, PREG_SPLIT_NO_EMPTY);
                                $t['value'] = $d;
                                if (!empty($selected)) {
                                    if (in_array($d, $selected, true)) $t['selected'] = 'selected';
                                }
                                break;
                        }
                        $text = str_replace('&', '&amp;', $text); // fix amp
                        // get html option
                        if ($t['value'] == $text and ctype_digit($text)) {
                            unset($t['value']);
                        }
                        $output .= self::tag('option', $t, null, 4).$text.self::closeTag('option');
                        unset($t);
                        unset($text);
                    }
                    unset($c, $d);
                    $output .= self::closeTag('optgroup', 3);
                }
                // else
                else {
                    $b = (string )$b;
                    // make sure the $string is in valid format $translate
                    if (substr($translate, -7) === 'special' and strpos($b, ';') === false) {
                        $translate = 'no';
                    }
                    switch ($translate) {
                        case 'yes':
                            #$text = function_exists('t')?t('_option.'.$b):$b;
                            $text = t('_option.'.$b);
                            $t['value'] = $b;
                            if (in_array($b, $selected, true)) $t['selected'] = 'selected';
                            break;
                        case 'no':
                            $text = $t['value'] = $b;
                            if (in_array($b, $selected, true)) $t['selected'] = 'selected';
                            break;
                        case 'yes-special';
                            list($b, $text) = preg_split('~;~', $b, 2, PREG_SPLIT_NO_EMPTY);
                            $t['value'] = $b;
                            if (in_array($b, $selected, true)) $t['selected'] = 'selected';
                            break;
                        case 'no-special';
                            list($b, $text) = preg_split('~;~', $b, 2, PREG_SPLIT_NO_EMPTY);
                            $t['value'] = $b;
                            if (in_array($b, $selected, true)) $t['selected'] = 'selected';
                            break;
                    }
                    $text = str_replace('&', '&amp;', $text); // fix amp
                    // get html option
                    if ($t['value'] == $text and ctype_digit($text)) {
                        unset($t['value']);
                    }
                    $output .= self::tag('option', $t, null, 3).$text.self::closeTag('option');
                    unset($t);
                    unset($text);
                }
            }
            unset($a, $b);
        }
        // if no options
        else {
            if (count($selected)) {
                // must be disabled
                $_args['disabled'] = 'disabled';
                // reset $output
                $output = '';
                foreach ($selected as $a => $b) {
                    // make sure the $string is in valid format $translate
                    if (substr($translate, -7) === 'special' and strpos($b, ';') === false) {
                        $translate = 'no';
                    }
                    switch ($translate) {
                        case 'yes':
                            $text = $b;
                            $t['value'] = $b;
                            if (in_array($b, $selected, true)) $t['selected'] = 'selected';
                            break;
                        case 'no':
                            $text = $t['value'] = $b;
                            if (in_array($b, $selected, true)) $t['selected'] = 'selected';
                            break;
                        case 'yes-special';
                            list($b, $text) = preg_split('~;~', $b, 2, PREG_SPLIT_NO_EMPTY);
                            $t['value'] = $b;
                            if (in_array($b, $selected, true)) $t['selected'] = 'selected';
                            break;
                        case 'no-special';
                            list($b, $text) = preg_split('~;~', $b, 2, PREG_SPLIT_NO_EMPTY);
                            $t['value'] = $b;
                            if (in_array($b, $selected, true)) $t['selected'] = 'selected';
                            break;
                    }
                    // get html option
                    unset($t['value'], $t['selected']);
                    $_args['style'] = 'font-style:italic;color:#FFC4C4';
                    $output .= self::tag('option', $t, null, 3).$text.self::closeTag('option');
                    unset($t);
                    unset($text);
                }
                unset($a, $b);
            }
        }


        unset($options, $selected);

        $r = self::tag(__function__, $_args).$output.self::closeTag(__function__, 2);
        unset($_args, $output);
        // return output
        return $r;
    }

    function textarea($name, $content = null, $usePrefix = true, $readonly = null, $disabled = null, $attrs = array()) {
        // fix wysiwyg
        static $contor_wysiwyg;
        is_null($contor_wysiwyg) and $contor_wysiwyg = 0;


        $usePrefix and $name = $this->prefixField.$name;

        $extra = '';
        $a = $attrs;
        $a['name'] = $name;
        // if use tabIndex set him
        if ((int)$this->tabIndex != 0) $a['tabindex'] = ++$this->tabIndex;
        if ((bool)$readonly or (isset($a['readonly']) and $a['readonly'] == 'yes')) $a['readonly'] = 'readonly';
        if ((bool)$disabled or (isset($a['disabled']) and $a['disabled'] == 'yes')) $a['disabled'] = 'disabled';

        if (isset($a['wysiwyg']) and $a['wysiwyg'] == 'little') {

            global $html;

            $html['head_more'] .= '<script src="'.HTML_ASSETS.'wysiwyg/javascript.js" type="text/javascript" charset="utf-8"></script>';
            $html['head_more'] .= '<link rel="stylesheet" type="text/css" href="'.HTML_ASSETS.'wysiwyg/style.css" />';
            $extra = '<script type="text/javascript">$(document).ready(function(){$(\'textarea[name$="'.$name.'"]\').wysiwyg();});</script>';

            // must encode HTML
            $content = Strings::quotes2entities($content);
        }
        unset($a['wysiwyg']);

        if (empty($a['cols'])) $a['cols'] = '28';
        if (empty($a['rows'])) $a['rows'] = '7';

        return self::tag(__function__, $a).$content.self::closeTag(__function__ ).$extra;
    }

    function text($name, $value = false, $usePrefix = true, $readonly = null, $disabled = null, $maxlength = null, $attrs = array()) {
        $usePrefix and $name = $this->prefixField.$name;
        $a = $attrs;
        $a['type'] = __function__;
        $a['name'] = $name;
        if (empty($attrs['value']) and $value != '') $a['value'] = $value;
        if ((bool)$readonly or (isset($a['readonly']) and $a['readonly'] == 'yes')) $a['readonly'] = 'readonly';
        if ((bool)$disabled or (isset($a['disabled']) and $a['disabled'] == 'yes')) $a['disabled'] = 'disabled';
        if (isset($a['maxlength']) and is_numeric($a['maxlength'])) $maxlength = $a['maxlength'];
        if (is_numeric($maxlength)) $a['maxlength'] = (int)$maxlength;
        unset($name, $usePrefix, $readonly, $disabled, $maxlength, $attrs);
        return self::getInput($a);
    }

    function password($name, $usePrefix = true, $readonly = null, $disabled = null, $maxlength = null, $attrs = array()) {
        $usePrefix and $name = $this->prefixField.$name;
        $a = $attrs;
        $a['type'] = __function__;
        $a['name'] = $name;
        if (empty($attrs['value'])) $a['value'] = '';
        if ((bool)$readonly) $a['readonly'] = 'readonly';
        if ((bool)$disabled) $a['disabled'] = 'disabled';
        if (isset($a['maxlength']) and is_numeric($a['maxlength'])) $maxlength = $a['maxlength'];
        if (is_numeric($maxlength)) $a['maxlength'] = $maxlength;
        unset($name, $usePrefix, $readonly, $disabled, $maxlength, $attrs);
        return self::getInput($a);
    }

    function button($value = null, $id = null, $name = null, $disabled = null, $class = null, $style = null) {
        $a = array();
        $a['type'] = __function__;
        if ($name) $a['name'] = $name;
        if ($value) $a['value'] = $value;
        if ($id) $a['id'] = $id;
        if ($disabled) $a['disabled'] = 'disabled';
        if ($class) $a['class'] = $class;
        if ($style) $a['style'] = $style;
        return self::getInput($a);
    }

    function submit($value = null, $id = null, $name = null, $disabled = null, $class = null, $style = null) {
        $a = array();
        $a['type'] = __function__;
        if ($name) $a['name'] = $name;
        if ($value) $a['value'] = $value;
        if ($id) $a['id'] = $id;
        if ($disabled) $a['disabled'] = 'disabled';
        if ($class) $a['class'] = $class;
        if ($style) $a['style'] = $style;
        return self::getInput($a);
    }

    function reset($value = null, $id = null, $name = null, $disabled = null, $class = null, $style = null, $attrs = array()) {
        $a = $attrs;
        $a['type'] = __function__;
        if ($name) $a['name'] = $name;
        if ($value) $a['value'] = $value;
        if ($id) $a['id'] = $id;
        if ($disabled) $a['disabled'] = 'disabled';
        if ($class) $a['class'] = $class;
        if ($style) $a['style'] = $style;
        return self::getInput($a);
    }

    function checkbox($name, $value, $text = '', $usePrefix = true, $checked = null, $id = null, $class = null, $style = null, $disabled = null, $attrs = array()) {
        $usePrefix and $name = $this->prefixField.$name;
        $a = $attrs;
        $a['type'] = __function__;
        $a['name'] = $name;
        $a['value'] = $value;
        if ($checked) $a['checked'] = 'checked';
        if ($disabled) $a['disabled'] = 'disabled';
        if ($id) $a['id'] = $id;
        if ($class) $a['class'] = $class;
        if ($style) $a['style'] = $style;
        return self::getInput($a, $text);
    }

    function radio($name, $value, $text = '', $usePrefix = true, $checked = null, $id = null, $class = null, $style = null, $disabled = null, $attrs = array()) {
        $usePrefix and $name = $this->prefixField.$name;
        $a = $attrs;
        $a['type'] = __function__;
        $a['name'] = $name;
        $a['value'] = $value;
        if ($checked) $a['checked'] = 'checked';
        if ($disabled) $a['disabled'] = 'disabled';
        if ($id) $a['id'] = $id;
        if ($class) $a['class'] = $class;
        if ($style) $a['style'] = $style;
        return self::getInput($a, $text);
    }

    function hidden($name, $value, $usePrefix = true) {
        $usePrefix and $name = $this->prefixField.$name;
        $a = array();
        $a['type'] = __function__;
        $a['name'] = $name;
        $a['value'] = $value;
        return self::getInput($a);
    }

    function file($name, $usePrefix = true, $disabled = null, $accept = array(), $attrs = array()) {
        $usePrefix and $name = $this->prefixField.$name;
        $a = $attrs;
        $a['type'] = __function__;
        $a['name'] = $name;

        if (is_array($accept) and count($accept)) $a['accept'] = implode(',', $accept);
        if ((bool)$disabled or (isset($a['disabled']) and $a['disabled'] == 'yes')) $a['disabled'] = 'disabled';
        unset($name, $usePrefix, $disabled, $accept, $attrs);
        return self::getInput($a);
    }

    function getListHidden($fields, $value = '', $usePrefix = false) {
        // Make sure that the fields is always a array
        if (!is_array($fields)) {
            $fields = array($fields => $value);
        }
        $output = '';
        foreach ($fields as $name => $value) {
            $usePrefix and $name = $this->prefixField.$name;
            $attrs = array('type' => 'hidden', 'name' => $name, 'value' => $value);
            $output .= self::getInput($attrs);
        }
        unset($fields, $name, $value);
        // return
        return $output;
    }

    private function getInput($data, $extra = '') {
        // check if $data is a array or a string
        if (!is_array($data)) {
            $data = array('name' => $data);
            // type and value are required attributes
            $data += array('type' => 'text', 'value' => null);
        }
        // Make sure default type if not set or is empty
        if (empty($data['type'])) {
            $data['type'] = 'text';
        }
        // if use tabIndex set him
        if ((int)$this->tabIndex != 0) $data['tabindex'] = ++$this->tabIndex;
        // define $output
        $output = '';
        // make sur valid type
        switch ($data['type']) {
            case 'text':
            case 'password':
            case 'hidden':
            case 'file':
            case 'submit':
            case 'reset':
            case 'button':
            case 'image':
            case 'checkbox':
            case 'radio':
                $attrs = self::getAttrs($data, $data['type']);
                break;
        }
        if (trim($attrs) !== '') {
            // create forms input
            $output = '<input'.$attrs.' />'.$extra; // use $extra when must add text(radiobox, checkbox) or javascript
        }
        unset($data, $value, $attrs, $extra);
        // return
        return $output;
    }

    private function getAttrs($attrs = array(), $typeField) {
        // if no attributes return
        if (!count($attrs)) return;

        // normalize id where is allowed and set for typeField
        $output = '';
        foreach ($attrs as $a => $b) {
            $output .= sprintf(' %s="%s"', $a, $b);
        }
        unset($attrs, $a, $b);
        unset($typeField);
        return $output;
    }

    function tag($name, $attrs = array(), $close = '>', $tab = '') {
        if ($this->beautifier and is_int($tab)) $tab = "\n".str_repeat("\t", $tab);
        else  $tab = '';
        if ($close != '>' or $close != ' />') $close = '>';
        return $tab.'<'.$name.self::getAttrs($attrs, $name).$close;
    }

    function closeTag($name, $tab = '') {
        if ($this->beautifier and is_int($tab)) $tab = "\n".str_repeat("\t", $tab);
        else  $tab = '';
        return $tab.'</'.$name.'>';
    }


    function openForm($action = null, $name = null, $method = 'post', $enctype = null, $attrs = array()) {

        $this->form_oppened = true;

        // If the method is invalid, use post
        ($method !== 'post' and $method !== 'get') and $method = 'post';

        $attrs['method'] = $method;
        // Make sure that the enctype is always set
        if (empty($enctype)) {
            $enctype = 'application/x-www-form-urlencoded';
        }
        $attrs['enctype'] = $enctype;
        // Make sure that the action is always set
        if ($action === null and defined('HTTP_AUTOFULL')) {
            // Use the current URL as the default action
            $action = HTTP_AUTOFULL;
        }
        // Fix &amp;
        $action = preg_replace('~(&(?!amp;))~i', '\1amp;', $action);
        $attrs['action'] = $action;
        if (!empty($name)) $attrs['name'] = $name;

        $output = self::tag('form', $attrs);
        unset($action, $name, $method, $enctype, $attrs);
        // return output
        return $output;
    }

    function closeForm() {
        $return = '';
        (bool)$this->form_oppened and $return = '</form>' and $this->form_oppened = false;
        return $return;
    }


    function __destruct() {
        unset($this);
    }


}

?>