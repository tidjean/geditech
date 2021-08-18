<?php
# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

// base HTTP
define('HTTP_AUTOFULL', preg_replace_callback('#(?<!:)//+#', function($matches){ return '/'; }, HTTP_PROTOCOL.HTTP_HOST.HTTP_ROOT));
define('HTTP_FULL', preg_replace_callback('#(?<!:)//+#', function($matches){ return '/'; }, 'http://'.HTTP_HOST.HTTP_ROOT));
#define('HTML_THEMES', 'themes/');
#define('HTML_UPLOAD', 'upload/');
define('HTML_ASSETS', 'assets/');

// IDN and HOST_NAME
$_hn = str_replace('www.', '', HTTP_HOST);
if (substr($_hn, 0, 4) == 'xn--') {
  # 2003 version
  #$IDN = new idna_convert(array('idn_version' => 2003));
  # 2008 version
  $IDN = new idna_convert(array('idn_version' => 2008));
  # redefine
  define('HOST_NAME', $IDN->decode($_hn));
  unset($IDN);
}
else {
  define('HOST_NAME', $_hn);
}
unset($_hn);
