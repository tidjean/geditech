$(function() {
	$(".statut_liste" ).change(function() {
		ident=$(this).attr("id");
		ident=ident.replace( /[^0-9]/g, '' );
		value=$(this).val();
		$.ajax({
			type : 'POST',
			url : '../js/ajax/update_list.php',
			dataType : 'json',
			data: {
				ident : ident,
				field : 'statut',
				value : value
			},
			success : function(data){
				if (data.error==true){
					alert(data.msg);
				}
				else{
					$('#hide_statut_'+ident).val(value);
					$('#result_ajax').removeClass().addClass((data.error === true) ? 'error' : 'success').html(data.msg).show(500).delay(1000).hide(0);
				}
			},
			error : function(XMLHttpRequest, textStatus, errorThrown){
				console.log(arguments);
				alert("Status: " + textStatus+" "+"Error: " + errorThrown);
			}
		});
		return false;
	});
	$(".email_envoye_liste" ).change(function() {
		ident=$(this).attr("id");
		ident=ident.replace( /[^0-9]/g, '' );
		value=$(this).val()
		//alert(ident+" "+value);
		$.ajax({
			type : 'POST',
			url : '../js/ajax/update_list.php',
			dataType : 'json',
			data: {
				ident : ident,
				field : 'email_envoye',
				value : value
			},
			success : function(data){
				if (data.error==true){
					alert(data.msg);
				}
				else{
					$('#result_ajax').removeClass().addClass((data.error === true) ? 'error' : 'success').html(data.msg).show(500).delay(1000).hide(0);
				}
			},
			error : function(XMLHttpRequest, textStatus, errorThrown){
				console.log(arguments);
				alert("Status: " + textStatus+" "+"Error: " + errorThrown);
			}
		});
		return false;
	});
});