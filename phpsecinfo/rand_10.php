<?php
function get_3_random_sum_equal_10(){
	$ayn[0]=rand(2,6);
	do{
		$ayn[1] = rand(2,6);
	}	while(($ayn[0]+$ayn[1])> 8);
	$ayn[2]=10-$ayn[0]-$ayn[1];
	return $ayn;
}

function split_pret_conso($capital,$mens,$ayn){
	$split_pret=array();
	$total_capital=0;
	$total_mens=0;
	for ($i=0;$i<(count($ayn)-1);$i++){
		$split_pret[$i]['capital']=round($capital*$ayn[$i]*0.1,0);
		$total_capital+=$split_pret[$i]['capital'];
		$split_pret[$i]['mens']=round($mens*$ayn[$i]*0.1,0);
		$total_mens+=$split_pret[$i]['mens'];
	}
	$split_pret[$i]['capital']=$capital-$total_capital;
	$split_pret[$i]['mens']=$mens-$total_mens;
	return $split_pret;
}
$t=array();
$t['conso_crd']='25000';
$t['conso_mens']='500';
$t['dev_pens_alim']='3';
if ($t['conso_crd']!="" && (int)$t['conso_crd']>=15000){
	if ((int)$t['dev_pens_alim']==0) $t['dev_pens_alim']=2;
	$capital=(int)$t['conso_crd'];
	$mens=(int)$t['conso_mens'];
	$ayn=array();
	$pret_conso=array();
	if ((int)$t['dev_pens_alim']==2){
		$ayn[0]=rand(2,8);
		$ayn[1]=10-$ayn[0];
	}
	if ((int)$t['dev_pens_alim']==3){
		$ayn=get_3_random_sum_equal_10();
	}
	$pret_conso=split_pret_conso($capital,$mens,$ayn);
	for ($nb_split=0;$nb_split<count($ayn);$nb_split++){
		$xml.="\t\t<pret>\n";
		$xml.="\t\t\t<naturePret>pretPersonnel</naturePret>\n";
		$xml.="\t\t\t<organisme>''</organisme>\n";
		$xml.="\t\t\t<capitalRestantDu>".$pret_conso[$nb_split]['capital']."</capitalRestantDu>\n";
		$xml.="\t\t\t<dureeRestante>''</dureeRestante>\n";
		$xml.="\t\t\t<mensualite>".$pret_conso[$nb_split]['mens']."</mensualite>\n";
		$xml.="\t\t\t<nombreMensualiteRetard>0</nombreMensualiteRetard>\n";
		$xml.="\t\t\t<aRacheter>1</aRacheter>\n";
		$xml.="\t\t</pret>\n";
	}
	/*	$xml.="\t\t<pret>\n";
	$xml.="\t\t\t<naturePret>pretPersonnel</naturePret>\n";
	$xml.="\t\t\t<organisme>''</organisme>\n";
	$xml.="\t\t\t<capitalRestantDu>".$capital2."</capitalRestantDu>\n";
	$xml.="\t\t\t<dureeRestante>''</dureeRestante>\n";
	$xml.="\t\t\t<mensualite>".$mens2."</mensualite>\n";
	$xml.="\t\t\t<nombreMensualiteRetard>0</nombreMensualiteRetard>\n";
	$xml.="\t\t\t<aRacheter>1</aRacheter>\n";
	$xml.="\t\t</pret>\n";
	*/
}
echo $xml."<br>";
?>
