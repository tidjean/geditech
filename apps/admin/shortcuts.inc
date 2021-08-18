<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// cmd
switch ($_route['cmd']):

    default:
        $_content .= '<span>CRONS</span><br />';
        $_content .= '&bull; <a href="cron.php?run_mode=manual" target="_blank">CRON distribution leads</a><br />';
        #$_content .= '&bull; <a href="javascript:void(0);" target="_blank"></a><br />';
        #$_content .= '&bull; <a href="" target="_blank"></a><br />';
        #$_content .= '&bull; <a href="" target="_blank"></a><br />';

        $_content .= '<br /><span>APPS</span><br />';
        #$_content .= '&bull; <a href="" target="_blank"></a><br />';
        #$_content .= '&bull; <a href="" target="_blank"></a><br />';
        #$_content .= '&bull; <a href="" target="_blank"></a><br />';
        #$_content .= '&bull; <a href="" target="_blank"></a><br />';
        #$_content .= '&bull; <a href="" target="_blank"></a><br />';
endswitch;


// ~EOF~
