<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// cmd
switch ($_route['cmd']):


        // default
    default:

        // tpl reset
        $t = array();

        $t['http_autofull'] = HTTP_AUTOFULL;
        $t['token'] = $_SESSION['courtier']['uuid'];
        $t['Y-m'] = date('Y-m');
        $t['Y-m-d'] = date('Y-m-d');
        $t['strftime Y-m-d'] = fix_strftime(date('Y-m-d'));
        $t['strftime Y-m'] = fix_strftime(date('Y-m-d'), '%B %Y');

        // tpl parse
        $_content .= $parser->parse('./tpl/export.tpl', $t);
        unset($t);
endswitch;


// ~EOF~
