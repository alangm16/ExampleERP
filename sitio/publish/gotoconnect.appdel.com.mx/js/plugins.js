// Avoid `console` errors in browsers that lack a console.
(function () {
    var method;
    var noop = function () {
    };
    var methods = [
        'assert', 'clear', 'count', 'debug', 'dir', 'dirxml', 'error',
        'exception', 'group', 'groupCollapsed', 'groupEnd', 'info', 'log',
        'markTimeline', 'profile', 'profileEnd', 'table', 'time', 'timeEnd',
        'timeline', 'timelineEnd', 'timeStamp', 'trace', 'warn'
    ];
    var length = methods.length;
    var console = (window.console = window.console || {});

    while (length--) {
        method = methods[length];

        // Only stub undefined methods.
        if (!console[method]) {
            console[method] = noop;
        }
    }
}());


(function ($) {
    $.extend($.validator.messages, {
        required: "Este campo es obligatorio.",
        remote: "Por favor, rellena este campo.",
        email: "Dirección de correo inválida.",
        url: "Por favor, escribe una URL válida.",
        date: "Por favor, escribe una fecha válida.",
        dateISO: "Por favor, escribe una fecha (ISO) válida.",
        number: "Por favor, escribe un número entero válido.",
        digits: "Por favor, escribe sólo dígitos.",
        creditcard: "Por favor, escribe un número de tarjeta válido.",
        equalTo: "Por favor, escribe el mismo valor de nuevo.",
        extension: "Por favor, escribe un valor con una extensión aceptada.",
        maxlength: $.validator.format("Por favor, no escribas más de {0} caracteres."),
        minlength: $.validator.format("Por favor, no escribas menos de {0} caracteres."),
        rangelength: $.validator.format("Por favor, escribe un valor entre {0} y {1} caracteres."),
        range: $.validator.format("Por favor, escribe un valor entre {0} y {1}."),
        max: $.validator.format("Por favor, escribe un valor menor o igual a {0}."),
        min: $.validator.format("Por favor, escribe un valor mayor o igual a {0}."),
        nifES: "Por favor, escribe un NIF válido.",
        nieES: "Por favor, escribe un NIE válido.",
        cifES: "Por favor, escribe un CIF válido."
    });

    $(document).ready(function () {

        $(function() {
            $('a[href*=#]:not([href=#])').click(function() {
                if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
                    var target = $(this.hash);
                    target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                    if (target.length) {
                        $('html,body').animate({
                            scrollTop: target.offset().top
                        }, 1000);
                        return false;
                    }
                }
            });
        });

        //$('.nav-collapse').hide();
        $('.nav-toggle').on('click', function (event) {
            $('.nav-collapse').slideToggle();
            $('.nav-toggle').toggleClass('close');
        });

        $('.view, .viw_info1 span').on('click', function (event) {
            $('.viw_info1').slideToggle();
            $('.viw_info1 span').toggleClass('close');
        });
        
        $('.view2, .viw_info2 span').on('click', function (event) {
            $('.viw_info2').slideToggle();
            $('.viw_info2 span').toggleClass('close');
        });

        $('.bxslider').bxSlider({
            mode:'fade',
            auto: true,
            autoStart: true,
            pause: 9000,
            controls: false
        });

        $("#contact").validate({
            rules: {
                field: {
                    required: true,
                    email: true
                }
            },
            submitHandler: function (form) {
                var data = $(form).serialize();
                var url = $(form).attr('action');
                var container = $(form).parent();
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    crossDomain: false
                }).success(function (data) {
                    $(container).slideToggle('fast', function () {
                        $(container).html(data.HTML);
                        $(container).slideToggle('fast');
                        dataLayer.push({'event': 'formSubmitOK'});
                    });

                });
            }
        });

        // Button Fixed
        $("#btn-fixed").append(function () {
            var doc = $(document);
            function checkOffset() {
                var $btn = $('#btn-fixed'),
                    $form = $('#form_box'),
                    formTop = $form.offset().top,
                    cssPos = $btn.css('opacity');
                if (($btn.offset().top + $btn.height()) >= formTop && cssPos != 'none') {
                    $btn.css('opacity', '0');
                }
                if ((doc.scrollTop() + window.innerHeight) < formTop && cssPos != 'block') {
                    $btn.css('opacity', '1');
                }
            }
            doc.scroll(function () {
                checkOffset();
            });
        });

        $(function init() {
                // Basic options for a simple Google Map
                // For more options see: https://developers.google.com/maps/documentation/javascript/reference#MapOptions
                google.maps.event.addDomListener(window, 'load', init);
                
                var mapOptions = {
                    // How zoomed in you want the map to start at (always required)
                    zoom: 15,
                    scrollwheel: false,

                    // The latitude and longitude to center the map (always required)
                    center: new google.maps.LatLng(19.391030, -99.156399), // New York

                    // How you would like to style the map. 
                    // This is where you would paste any style found on Snazzy Maps.
                    styles: [{"stylers":[{"saturation":-100},{"gamma":0.8},{"lightness":4},{"visibility":"on"}]},{"featureType":"landscape.natural","stylers":[{"visibility":"on"},{"color":"#f68c19"},{"gamma":4.97},{"lightness":-5},{"saturation":100}]}]
                };

                // Get the HTML DOM element that will contain your map 
                // We are using a div with id="map" seen below in the <body>
                var mapElement = document.getElementById('map');

                // Create the Google Map using our element and options defined above
                var map = new google.maps.Map(mapElement, mapOptions);

                // Let's also add a marker while we're at it
                var marker = new google.maps.Marker({
                    position: new google.maps.LatLng(19.391030, -99.156399),
                    map: map,
                    title: 'Appdel'
                });
                marker.setIcon(src="images/mark.png");
                google.maps.event.addListener(marker, 'click', funcionClick);
            });


    });


}(jQuery));
//
