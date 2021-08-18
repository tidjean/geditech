$(function(){
	mY=0;
	$(".header").mousemove(function(e){
		if (e.pageY < mY) {
			$('.hide_show_pub').slideDown("slow");
		}
		mY=e.pageY;
	});
	$(".body").mouseenter(function() {
		$('.hide_show_pub').slideUp("slow");
	});
});