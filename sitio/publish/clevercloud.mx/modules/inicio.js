$(document).ready(function(){
 	$(".owl-carousel").owlCarousel({
		items: 1,
		navText:['<i class="fas fa-arrow-left"></i>','<i class="fas fa-arrow-right"></i>'],
		loop:true,
		autoplay:true,
		autoplayHoverPause:true,
		nav:true,
	});
});

var gradient2 = new Gradient();
gradient2.initGradient("#gradient-canvas2");

let apps = document.getElementById('inicio--apps').querySelectorAll('section');

apps.forEach(function(app) {
    app.addEventListener('click', function() {
		window.location.href = 'apps'
	});
})