<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


return;
$html['html_footer'] = '';
$html['html_footer'] .= '';
#$html['html_footer'] .= '<br />Copyright 2007 - '.date('Y').' &copy; geditech.com | Tous droits réservés';


if (isset($_file) and is_array($_file)) {
    $html['html_footer'] .= '<ul>';

    // switch
    switch ($_file['filename']):
        case 'index':
            $html['html_footer'] .= '<li>
                    </li>';
            break;

       case 'surendettement.htm':
            #$html['html_footer'] .= '<li><a href="http://www.surendettement.free.fr title="Le surendettement" target="_blank">Surendettement</a></li>';
            break;


        default:
            $html['html_footer'] .= '';
    endswitch;

    $html['html_footer'] .= '<li><a href="http://www.rachatdecredit.org" title="Rachat de credit" target="_blank">Rachat de credit</a></li>';
    $html['html_footer'] .= '</ul>';
}
