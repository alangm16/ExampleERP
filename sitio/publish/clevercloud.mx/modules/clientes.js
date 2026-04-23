let apps = document.getElementById('inicio--apps').querySelectorAll('section');

apps.forEach(function(app) {
    app.addEventListener('click', function() {
		window.location.href = 'apps'
	});
})