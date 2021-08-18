<?php
$l['tel_gsm']='';
$l['tel_fix']='+33675                  						414 																376';
echo $l['tel_gsm']."<br>";
echo $l['tel_fix']."<hr>";
$l['tel_gsm'] = preg_replace('/\D+/', '', $l['tel_gsm']);
$l['tel_gsm'] = substr($l['tel_gsm'], -10);
$l['tel_fix'] = preg_replace('/\D+/', '', $l['tel_fix']);
$l['tel_fix'] = substr($l['tel_fix'], -10);

if (strlen($l['tel_gsm'])==10 && substr($l['tel_gsm'], 0, 1)=='3'){
	$l['tel_gsm'] = '0'.substr($l['tel_gsm'], 1,9);
}
if (strlen($l['tel_fix'])==10 && substr($l['tel_fix'], 0, 1)=='3'){
	$l['tel_fix'] = '0'.substr($l['tel_fix'], 1,9);
}

# good place and formaixt
$l['tel_gsm_'] = $l['tel_gsm'];
$l['tel_fix_'] = $l['tel_fix'];
$l['tel_gsm'] = '';
if ((bool)preg_match('/^(0[67]\d{8})$/', $l['tel_gsm_'])) {
	$l['tel_gsm'] = $l['tel_gsm_'];
}
elseif ((bool)preg_match('/^(0[67]\d{8})$/', $l['tel_fix_'])) {
	$l['tel_gsm'] = $l['tel_fix_'];
}
$l['tel_fix'] = '';
if ((bool)preg_match('/^(0[1-589]\d{8})$/', $l['tel_fix_'])) {
	$l['tel_fix'] = $l['tel_fix_'];
}
elseif ((bool)preg_match('/^(0[1-589]\d{8})$/', $l['tel_gsm_'])) {
	$l['tel_fix'] = $l['tel_gsm_'];
}
unset($l['tel_gsm_'], $l['tel_fix_']);
print_r($l);
// fake phone numbers
$l['tel_fix'] = preg_replace('~^(0[1-589]23456789|(0[1-589]){5}|([01]|[02]|[03]|[04]|[05]|[08]|[09]){5}|0[1-589](0{8}|1{8}|2{8}|3{8}|4{8}|5{8}|6{8}|7{8}|8{8}|9{8}))$~', '', $l['tel_fix']);
$l['tel_gsm'] = preg_replace('~^(0[67]12345678|(0[67]){5}|([06]|[07]){5}|0[67]{9}|0[67](0{8}|1{8}|2{8}|3{8}|4{8}|5{8}|6{8}|7{8}|8{8}|9{8}))$~', '', $l['tel_gsm']);
print_r($l);
?>
