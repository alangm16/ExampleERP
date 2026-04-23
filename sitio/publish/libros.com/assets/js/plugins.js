// Plugins initialization
$(document).ready(function()
{
    if(typeof WOW !== 'undefined')
    {
        new WOW().init();
    }
    
    if(typeof $.magnificPopup !== 'undefined')
    {
        $('.popup-link').magnificPopup({
            type: 'image',
            gallery: {
                enabled: true
            }
        });
    }
    
    if(typeof $.fn.slick !== 'undefined')
    {
        $('.slick-carousel').slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 1,
            adaptiveHeight: true
        });
    }
    
    if(typeof $.fn.counterUp !== 'undefined')
    {
        $('.counter').counterUp({
            delay: 10,
            time: 1000
        });
    }
    
    if(typeof $.fn.scrollUp !== 'undefined')
    {
        $.scrollUp({
            scrollName: 'scrollUp',
            topDistance: '300',
            topSpeed: 300,
            animation: 'fade',
            animationInSpeed: 200,
            animationOutSpeed: 200,
            scrollText: '<i class="fa fa-angle-up"></i>',
            activeOverlay: false
        });
    }
    
    if(typeof $.fn.meanmenu !== 'undefined')
    {
        $('nav').meanmenu({
            meanScreenWidth: "767"
        });
    }
});
