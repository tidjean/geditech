<html>
<head>
<meta charset="UTF-8">
<title>delete emailing</title>
<style>
.orange{
	background-color:orange;
}
.green{
	background-color:green;
}
.new_email_value{
	width:250px;
}

.new_email_value{
	background-color:black;
	color: white;
}
</style>
<script type="text/javascript" src="js/jquery.js" /></script>
<script type="text/javascript">
$(document).ready(function() {
	$(window).keydown(function(event){
		if(event.keyCode == 13) {
			event.preventDefault();
			return false;
		}
	});
});
$(function() {
	$(".checkAll").click(function() {
		var allChecked = $(this);
		var name=this.name;
		$("#"+name+" input[type=checkbox]").each(function(){
			$(this).prop("checked", allChecked.is(':checked'));
		});
	});
	$(".checkAll_smtp").click(function() {
		var allChecked = $(this);
		var name=this.name;
		var my_class="check_email_"+name+"_smtp";
		$("input."+my_class+":checkbox").each(function(){
			$(this).prop("checked", allChecked.is(':checked'));
		});
		if ($(".checkAll_smtp[name='"+name+"']:checkbox").is(':checked') && $(".checkAll_other[name='"+name+"']:checkbox").is(':checked')){
			$(".checkAll[name='"+name+"']:checkbox").prop('checked', true);
		}
		else{
			$(".checkAll[name='"+name+"']:checkbox").prop('checked', false);
		}
	});
	$(".checkAll_other").click(function() {
		var allChecked = $(this);
		var name=this.name;
		var my_class="check_email_"+name+"_other";
		//alert($("#"+name+" "+my_class+" input[type=checkbox]")
		$("input."+my_class+":checkbox").each(function(){
			$(this).prop("checked", allChecked.is(':checked'));
		});
		if ($(".checkAll_smtp[name='"+name+"']:checkbox").is(':checked') && $(".checkAll_other[name='"+name+"']:checkbox").is(':checked')){
			$(".checkAll[name='"+name+"']:checkbox").prop('checked', true);
		}
		else{
			$(".checkAll[name='"+name+"']:checkbox").prop('checked', false);
		}
	});
});


$(function () {
	$(".editable").dblclick(function (e) {
		e.stopPropagation();//<-------stop the bubbling of the event here
		var currentEle = $(this);
		var value = $(this).html();
		var my_top=$(this).offset().top;
		my_top=my_top;
		my_top=parseInt(my_top);
		if($('#editable_open').length == 0){
			$('#top_pos_edit').val(my_top);
			updateVal(currentEle, value);
		}
		else{
			my_top=$('#top_pos_edit').val();
			my_top=my_top-20;
			$(window).scrollTop(my_top);
		}
	});
});
function updateVal(currentEle, value) {
	var currentEle_val=currentEle.html();
	$(currentEle).html('<input id="editable_open" type="hidden" value="open" /><input class="email_to_update" type="hidden" value="' + value + '" /><input class="new_email_value" type="text" value="' + value + '" /><input type="button" class="ok" value="OK" /><input type="button" class="cancel" value="Cancel" />');
	var email_to_update=$(".email_to_update").val();
	var new_email_value = $(".new_email_value").val();
	$(".new_email_value").focus();
	//give focus at the end of input
	$(".new_email_value").val('');
	$(".new_email_value").val(new_email_value);

	$('.ok').click(function (){
		email_to_update=$(".email_to_update").val();
		new_email_value = $(".new_email_value").val();
		//ids_to_update=$(currentEle).closest('td').prev().find('[type=checkbox]').prop('value');
		//alert(email_to_update+" => "+new_email_value)
		if (new_email_value!=email_to_update && new_email_value.length !== 0){
			$.ajax({
				type : 'POST',
				url : 'update_email.php',
				dataType : 'json',
				data: {
					new_email_value: new_email_value,
					email_to_update: email_to_update
				},
				success : function(data){
					if (data.error==true){
						alert(data.msg);
						$(currentEle).html(email_to_update);
					}
					else{
						alert(data.msg);
						$(currentEle).closest("td").prev().empty();
						$(currentEle).closest("td").next().empty();
						$(currentEle).closest("tr").attr('class', 'green');
						$(currentEle).html(new_email_value);
					}
				},
				error : function(XMLHttpRequest, textStatus, errorThrown) {
					console.log(arguments);
					alert("Status: " + textStatus+"\n"+"Error: " + errorThrown);
				}
			});
			return false;
		}
		else{ 
			$(currentEle).html(email_to_update);
		}
	});
	$('.cancel').click(function (){
		email_to_update=$(".email_to_update").val();
		$(currentEle).html(email_to_update);
	});
}
$(function() {
	$(".submit").click(function(){
		var id=$(this).val();
		domaine=id.replace("submit_", "");
		confirm("Confirmer avant d effacer les donnees pour "+domaine.toUpperCase());
		$("#"+domaine).submit();
	});
});
</script>
</head>
<body>
<input type="hidden" id="top_pos_edit" value="0" />
<?php
function read_mail($server,$username,$password,$port,$read,$folder,$date){
	$hostname = "{".$server."/imap/notls:".$port."}INBOX";
	$inbox = imap_open($hostname,$username,$password) or die('Cannot connect to: ' . imap_last_error());
	$emails = imap_search($inbox,$read);
	$return=array();
	if($emails) {
		$count = 1;
		sort($emails);
		foreach($emails as $email_number) {
			$overview = imap_fetch_overview($inbox,$email_number,0);
			$date_email=strtotime(str_replace('.','/',$overview[0]->date));
			$date_email_ymd=date('Y-m-d',$date_email);
			if ($date_email_ymd >= $date){
				$return[$email_number]['subject']=$overview[0]->subject;
				$from=explode('<',$overview[0]->from);
				$return[$email_number]['from']=rtrim($from[0],'>');
				$return[$email_number]['from_addr']=rtrim($from[count($from)-1],'>');
				$return[$email_number]['date']= date('Y-m-d H:i:s',$date_email);
				$return[$email_number]['body']=imap_fetchbody($inbox,$email_number,1);
				$return[$email_number]['body']=utf8_encode($return[$email_number]['body']);
			}
		}
	} 
	imap_close($inbox);
	return $return;
}
function parse_emails($array_emails){
	$t=array();
	if(count($array_emails)>0){
		foreach ($array_emails as $email_number => $emails){
			$body=str_replace('E-mail','debut_data ligne E-mail',$emails['body']);
			$body=str_replace('Erreurs','ligne Erreurs',$body);
			$body=str_replace('Message','ligne Message',$body);
			$body=str_replace('Original-Recipient','ligne Original-Recipient',$body);
			$body=str_replace('Action','ligne Action',$body);
			$body=str_replace('Status','ligne Status',$body);
			$body=str_replace('Remote-MTA','ligne Remote-MTA',$body);
			$body=str_replace('Diagnostic-Code','ligne Diagnostic-Code',$body);
			preg_match('/au domaine(.*?)en date/', $body, $match);
			$domaines=explode(".",trim($match[1]));
			$domaine=$domaines[0];
			//if ($email_number=='5') $domaine='geditech';//test pour traiter le forward d'un rapport annoncesemploi comme preovenant d'un autre site
			//if ($email_number=='6') $domaine='rdc';
			$array_body=explode('debut_data',$body);
			for ($i=1;$i<count($array_body);$i++){
				$lines=explode('ligne',$array_body[$i]);
				for ($j=1;$j<count($lines);$j++){
					list($key,$value)=explode(':',$lines[$j],2);
					$key=trim(strtolower($key));
					$value=trim($value);
					if($key=='e-mail') $email=$value;
					if($key=='diagnostic-code'){ 
						$diagnostic=explode('Vous avez la possibilit',$value);//gestion fin contenu email
					}
				}
				$t[$domaine]['data'][]=array('email'=>$email,'diagnostic'=>$diagnostic[0]);
				$t[$domaine]['emails'].="'".addslashes($email)."', ";
			}
		}
	}
	else echo "No email unread";
	return($t);
}

$server="ns0.ovh.net"; 
$username="email@geditech.com" ; 
$password="email5454" ;
$port=143;
$read='FROM support@ovh.com';
//$read='ALL';
$folder='';
$date=date("Y-m-d",strtotime('-5 days'));

$array_emails=read_mail($server,$username,$password,$port,$read,$folder,$date);
$t=parse_emails($array_emails);

$db_host = 'sqlprive-rm319-001.privatesql';
$db_name = 'emailing';
$db_user = 'emailing';
$db_pass = 'taverthg7765';
try{
	$db = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(Exception $e){
	die("Échec connexion sql prive :<br>".$e->getMessage());
}

if(isset($_POST['submit'])){
	foreach($t as $key => $value){
		$submit_value="submit_$key";
		 if($_POST['submit']==$submit_value){
			if(isset($_POST['id'][$key])){
				$id_update="";
				foreach ($_POST['id'][$key] as $key2 => $value_ids){
					$id_update.=$value_ids.", ";
				}
				$id_update=substr($id_update,0,-2);
				$sql="UPDATE `users` SET `deleted`='yes' WHERE `id` IN ($id_update)";
				//echo $sql."<br>";
				try{
					$db->query($sql);
					echo "Mise a jour effectuee<br>";
				}
				catch(Exception $e){
					$db = null;
					die("Érreur sql :<br>$sql<br>".$e->getMessage());
				}
			}
			else echo "Vous n'avez sélectionné aucun email à effacer";
		}
	}
}
$nb_domaine=0;
foreach($t as $key => $value){
	$nb_domaine++;
	$num_line=0;
	$nb_email_to_delete=0;
	$other_than_smtp=false;
	$emails=substr($value['emails'],0,-2);
	
	$array=$value['data'];
	$email=array();
	$row=array();
	// tris des emails par ordre alphabetique
	foreach ($array as $i => $row) {
		$email[$i]  = $row['email'];
	}
	array_multisort($email, SORT_ASC, $array);
	$emails_not_deleted=array();
	$sql="SELECT `id`, `email` FROM `users` WHERE `email` IN ($emails) AND `deleted` !='yes'";
	//echo $sql."<br>";
	try{
		$res= $db->query($sql);
	}
	catch(Exception $e){
		$db = null;
		die("Érreur sql :<br>$sql<br>".$e->getMessage());
	}
	while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
		$emails_not_deleted[]=trim($r['email']);
		$id[$r['email']].=$r['id'].",";
	}
	
	$nb_email_to_delete=count(array_unique($emails_not_deleted));
	echo "<center><h2>".strtoupper($key)."</h2></center>";
	if ($nb_email_to_delete>0){
		echo "<form id='$key' method='POST' action='read_email.php'>";
		echo "<table style='border-collapse:collapse; border:1px solid black;'>";
	}
	$first_char_previous='';
	$email_previous='';
	$deb=0;
	//$fin=$deb+5;
	$fin=count($array);
	for($i=$deb;$i<$fin;$i++){
		$pixels='1px';
		$color='black';
		$first_char=substr($array[$i]['email'],0,1);
		if ($first_char!=$first_char_previous && !is_numeric($first_char)  && $i>0){
			$pixels='5px';
			$color='red';
		}
		if (in_array($array[$i]['email'],$emails_not_deleted) && $email_previous!=$array[$i]['email']){
			$num_line++;
			$ids_list_update=substr($id[$array[$i]['email']],0,-1);
			$style_smtp='';
			$editable="class='editable'";
			$class="check_email_".$key."_smtp";
			if (substr($array[$i]['diagnostic'],0,4)!='smtp'){ 
				$style_smtp="class='orange'";
				$class=$class="check_email_".$key."_other";
				$other_than_smtp=true;
				$editable="class='editable'";
			}
			$input="<input name='id[$key][]' class='$class' type='checkbox' value='".$ids_list_update."'/>";
			echo "<tr style='border-top:$pixels solid $color;' $style_smtp>
					<!--<td style='border-right:1px solid black;'>$num_line</td>-->
					<td style='border-right:1px solid black;'>$input</td>
					<td style='border-right:1px solid black;width:350px;' $editable>".$array[$i]['email']."</td>
					<td>".$array[$i]['diagnostic']."</td>
				</tr>";
		}
		$first_char_previous=$first_char;
		$email_previous=$array[$i]['email'];
	}
	if($nb_email_to_delete>0){
		echo "</table>";
		echo "<input type='checkbox' name='$key' class='checkAll' style='margin-top:20px;padding-top:10px;' />Check all $key |";
		echo "<input type='checkbox' name='$key' class='checkAll_smtp' style='margin-top:20px;padding-top:10px;' />Check all $key SMTP |";
		if ($other_than_smtp) echo "<input type='checkbox' name='$key' class='checkAll_other' style='margin-top:20px;padding-top:10px;' />Check all $key OTHER";
	}
	echo "<br><b>Nombre d'erreurs recensées : ".$nb_email_to_delete."</b>";
	if($nb_email_to_delete>0){
		echo "<input style='margin-left:700px;margin-top:20px;margin-bottom:50px;' type='submit' class='submit' name='submit' value='submit_$key' />";
		echo "</form>";
	}
	if ($nb_domaine<count($t)) echo "<hr style='background-color: green;height:10px;'>";
}
$db=null;
?>
</body>
</html>