<?php
$email=$_GET['email'];
//tableau conetnant les where clause d'acceptation des leads
$tab_courtier_where_clause_leads_vendu['babbad']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['bcfinance']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['bdc_conso']="SUBSTRING(info,1,18)='new file insertion'";
$tab_courtier_where_clause_leads_vendu['boursedescredits']="SUBSTRING(info,1,18)='new file insertion'";
$tab_courtier_where_clause_leads_vendu['central_finance']="`info`='ok'";
$tab_courtier_where_clause_leads_vendu['credit_immo']="`info`='ok'";
$tab_courtier_where_clause_leads_vendu['devisprox']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['hsc_bcfinance']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['panoranet']="`info`='ok'";
$tab_courtier_where_clause_leads_vendu['placedesleads']="`info`='1'";
$tab_courtier_where_clause_leads_vendu['placedesleads_scv2']="`info`='1'";
$tab_courtier_where_clause_leads_vendu['platinium']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['prefeo']="`info`='OK'";
$tab_courtier_where_clause_leads_vendu['rouaix']="`info` LIKE '%ok%'";
$tab_courtier_where_clause_leads_vendu['solutioncredit']="`info`='OK'";
$sum="";

foreach ($tab_courtier_where_clause_leads_vendu as $key => $value){
	$sum.="IF(`code_courtier`='$key' AND $value,1,0)+";
}
$sum=substr($sum,0,-1);
//nombre de fois qu'un leads a �t� vendu dans la table leads_courtiers de rdc ayant �tait transmis max_sales fois depuis geditech.
//on somme pour chaque lead (id_devis=ident) l'ensemble des fois qu'il a satisfait la where clause d'un courtier pr�sent dans $tab_courtier_where_clause_leads_vendu
$sql="SELECT id_devis,code_courtier,$sum as vente_ok
FROM leads_courtiers
WHERE email='$email'";
echo $sql."<br>";
?>
