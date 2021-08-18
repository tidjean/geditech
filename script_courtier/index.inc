<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


switch ($_route['cmd']):
        /*
        //
        case '';
        break;


        //
        case '';
        break;


        //
        case '';
        break;


        //
        case '';
        break;


        //
        case '';
        break;
        */

        //
    default:
        header('Location:Leads?search_datetime_sale='.date('Y-m-d'), true, 301);
endswitch;
