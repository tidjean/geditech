<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// check
if (!isset($_SESSION['my_account']) or !is_array($_SESSION['my_account'])) {
    return;
}

unset($_SESSION['my_account']);
header('Location:'.HTTP_AUTOFULL);
