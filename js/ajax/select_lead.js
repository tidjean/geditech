function select_lead(ident,page){
	$.ajax({
		type : 'POST',
		url : '../js/ajax/select_lead.php',
		dataType : 'json',
		data: {
			ident : ident,
			page : page
		},
		success : function(data){
			if (data.error==true){
				alert(data.msg);
			}
			else{
				$('#result_ajax').removeClass().addClass((data.error === true) ? 'error' : 'success').html('lead '+ident+' sélectionné').show(500).delay(1000).hide(0);
				if (page=='modifier'){
					$('#select_lead').hide();
				}
				if (page=='stat_vente'){
					$('#select_lead_'+ident).hide();
					$('#send_mail_'+ident).show();
				}
				if (page=='relance'){
					$('#select_lead_'+ident).hide();
					my_link="<a href='http://www.geditech.com/apps/modifier2.php?ident="+ident+"' target='_blank'>Modifier</a>"
					$('#modifier_'+ident).html(my_link);
					datetime_input="<input type='text' class='datetime' value='0000-00-00 00:00:00' />";
					$('#contact_'+ident).html(datetime_input);
					$('#relance2_'+ident).html(datetime_input);
					$('#relance3_'+ident).html(datetime_input);
					$('#ident_'+ident).addClass('selected_tr');
					$('#email_envoye_'+ident).val('0');
					$('#statut_'+ident).val('1');
					$('#buttons_'+ident).show();
					$('#statut_'+ident+' option[value="2"]').css('background-color','#FF0000');
					$('#email_envoye_'+ident+' option[value="0"]').css('background-color','#FF0000');
				}
			}
		},
		error : function(XMLHttpRequest, textStatus, errorThrown){
			console.log(arguments);
			alert("Status: " + textStatus+" "+"Error: " + errorThrown);
		}
	});
	return false;
}