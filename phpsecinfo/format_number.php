<?php
function convert_bastard_data_to_int($string){
	$str=$string;
	$str=str_ireplace('o', '0', $str);
	//echo $str."<br>";
	$str=preg_replace('/[^0-9,.]+/', '', $str);
	//echo $str."<br>";
	$str = ltrim($str, '0');
	//echo $str."<br>";
	$pattern = "/^(\d{1,3}([.,]\d{3})*|\d+)([.,]\d+)?$/";
	$matches=array();
	if (preg_match($pattern, $str, $matches)){
		//print_r($matches);
		$pos_comma=strpos($matches[1],',');
		$pos_dot=strpos($matches[1],'.');
		if ($pos_comma!=false && $pos_dot!==false){// si il existe des blocs de 3 chiffres avec diff�rents s�parateurs le dernier est consid�r� comme la partie decimale.
			$matches[1]=str_replace($matches[2],'',$matches[1]);
			$matches[3]=$matches[2];
		}
		$str=preg_replace("/[,.]/", "", $matches[1]);
		if (!empty($matches[3])) $str.=preg_replace("/[,.]/", ".", $matches[3]);
	}
	else $str=0;
	$first_value=$str;

	//if ($str==0){
	$str=$string;
	$str = str_ireplace('o', '0', $str);
	$str = number_format((float)preg_replace('~[^0-9\.\,]*~', '', $str), 0, '', '');
	echo "geditech conversion :".round($str,0)."<hr>";
	//}
	echo "nouvelle conversion : ".round($first_value,0)."<hr>";
	$str=round($str,0);
	return $str;
}
$str=$_GET['num'];
echo "value = ".$str."<hr>";
$str=convert_bastard_data_to_int($str);
//echo "<hr>"." convert value = ".$str;
?>
