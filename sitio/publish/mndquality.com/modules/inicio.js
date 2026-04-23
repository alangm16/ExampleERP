$(document).ready(function(){
	$(".owl-carousel-landing").owlCarousel({
		items:1,
	});
	var dots = $('.owl-dots').css('position', 'absolute').css('bottom', '5px');
	dots.css('left', 'calc(50% - ' + dots.width()/2+'px)');
});

$(document).ready(function(){
	$(".owl-carousel-clients").owlCarousel({
		items:4,
        margin:40,
	});
});