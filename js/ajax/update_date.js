$(function() {
	$(".datetime").datepicker({
		onSelect: function(dateText) {
			var d = new Date();
			var H = d.getHours();
			if (H<10) {
				H="0"+H.toString();
			}
			var i = d.getMinutes();
			if (i<10) {
				i="0"+i.toString();
			}
			var s = d.getSeconds();
			if (s<10) {
				s="0"+s.toString();
			}
			var datetime=this.value+" "+H+":"+i+":"+s;
			var field_ident = $(this).closest('td').attr("id");
			//alert("field_ident : "+field_ident +" datetime : "+datetime);
			$(this).val(datetime);
			$.ajax({
				type : 'POST',
				url : '../js/ajax/update_date.php',
				dataType : 'json',
				data: {
					field_ident : field_ident,
					datetime : datetime
				},
				success : function(data){
					if (data.error==true){
						alert(data.msg);
					}
					else{
						//alert(data.msg);
					}
				},
				error : function(XMLHttpRequest, textStatus, errorThrown){
					console.log(arguments);
					alert("Status: " + textStatus+" "+"Error: " + errorThrown);
				}
			});
			return false;
		}
	});
});