$(function() {
    
    "use strict";
    
    //===== Prealoder

    
    if ($('.preloader').length) {
        $('.preloader').fadeOut();
    }


    
    
    //===== Sticky
    
    $(window).on('scroll', function(event) {    
        var scroll = $(window).scrollTop();
        if (scroll < 160) {
            $(".main-header").removeClass("sticky");
        } else{
            $(".main-header").addClass("sticky");
        }
    });




    //===== faq accrodion

    if ($('.accrodion-grp').length) {
        var accrodionGrp = $('.accrodion-grp');
        accrodionGrp.each(function () {
            var accrodionName = $(this).data('grp-name');
            var Self = $(this);
            var accordion = Self.find('.accrodion');
            Self.addClass(accrodionName);
            Self.find('.accrodion .accrodion-content').hide();
            Self.find('.accrodion.active').find('.accrodion-content').show();
            accordion.each(function () {
                $(this).find('.accrodion-title').on('click', function () {
                    if ($(this).parent().parent().hasClass('active') === false) {
                        /* $('.accrodion-grp.' + accrodionName).find('.accrodion').removeClass('active');
                        $('.accrodion-grp.' + accrodionName).find('.accrodion').find('.accrodion-content').slideUp(); */
                        $(this).parent().parent().addClass('active');
                        $(this).parent().parent().find('.accrodion-content').slideDown();
                    }else if($(this).parent().parent().hasClass('active') === true){
                      $(this).parent().parent().removeClass('active');
                      $(this).parent().parent().find('.accrodion-content').slideUp();
                    }


                });
            });
        });

    };





    /*---canvas menu activation---*/
    $('.canvas_open').on('click', function(){
        $('.offcanvas_menu_wrapper,.off_canvars_overlay').addClass('active')
    });
    
    $('.canvas_close,.off_canvars_overlay').on('click', function(){
        $('.offcanvas_menu_wrapper,.off_canvars_overlay').removeClass('active')
    });

    /*---Off Canvas Menu---*/
    var $offcanvasNav = $('.offcanvas_main_menu'),
        $offcanvasNavSubMenu = $offcanvasNav.find('.sub-menu');
    $offcanvasNavSubMenu.parent().prepend('<span class="menu-expand"><i class="fa fa-angle-down"></i></span>');
    
    $offcanvasNavSubMenu.slideUp();
    
    $offcanvasNav.on('click', 'li a, li .menu-expand', function(e) {
        var $this = $(this);
        if ( ($this.parent().attr('class').match(/\b(menu-item-has-children|has-children|has-sub-menu)\b/)) && ($this.attr('href') === '#' || $this.hasClass('menu-expand')) ) {
            e.preventDefault();
            if ($this.siblings('ul:visible').length){
                $this.siblings('ul').slideUp('slow');
            }else {
                $this.closest('li').siblings('li').find('ul:visible').slideUp('slow');
                $this.siblings('ul').slideDown('slow');
            }
        }
        if( $this.is('a') || $this.is('span') || $this.attr('clas').match(/\b(menu-expand)\b/) ){
            $this.parent().toggleClass('menu-open');
        }else if( $this.is('li') && $this.attr('class').match(/\b('menu-item-has-children')\b/) ){
            $this.toggleClass('menu-open');
        }
    });



    

    
    



    //===== Slick Slider
    
        function mainSlider() {
            
        var BasicSlider = $('.banner-slider');
            
        BasicSlider.on('init', function(e, slick) {
            var $firstAnimatingElements = $('.banner-area:first-child').find('[data-animation]');
            doAnimations($firstAnimatingElements);
        });
            
        BasicSlider.on('beforeChange', function(e, slick, currentSlide, nextSlide) {
            var $animatingElements = $('.banner-area[data-slick-index="' + nextSlide + '"]').find('[data-animation]');
            doAnimations($animatingElements);
            if( !(typeof view === 'undefined') && view == 'oportunidades')
            {
              setTimeout(function(){
                $("#slide-text").addClass('animated fadeInUp');
              }, 200);
              $("#slide-text").removeClass('animated fadeInUp');
            }
        });
            
        /* BasicSlider.slick({
            autoplay: true,
            autoplaySpeed: 10000,
            pauseOnHover: false,
            dots: false,
            fade: true,
            arrows: true,
            prevArrow: '<span class="prev"><i class="flaticon-back"></i></span>',
            nextArrow: '<span class="next"><i class="flaticon-next"></i></span>',
            responsive: [
                { breakpoint: 992, settings: { dots: false, arrows: false } }
            ]
        }); */
        BasicSlider.slick({
          autoplay: true,
          autoplaySpeed: 10000,
          pauseOnHover: false,
          dots: true,
          fade: true,
          arrows: false,
          prevArrow: '<span class="prev"><i class="flaticon-back"></i></span>',
          nextArrow: '<span class="next"><i class="flaticon-next"></i></span>',
          responsive: [
              { breakpoint: 992, settings: { dots: false, arrows: false } }
          ]
      });

        function doAnimations(elements) {
            var animationEndEvents = 'webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend';
            elements.each(function() {
                var $this = $(this);
                var $animationDelay = $this.data('delay');
                var $animationType = 'animated ' + $this.data('animation');
                $this.css({
                    'animation-delay': $animationDelay,
                    '-webkit-animation-delay': $animationDelay
                });
                $this.addClass($animationType).one(animationEndEvents, function() {
                    $this.removeClass($animationType);
                });
            });
        }
    }
    mainSlider();



    $('.explore-project-active').slick({
        arrows: false,
        dots: true,
        infinite: true,
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        responsive: [
            {
              breakpoint: 1200,
              settings: {
                slidesToShow: 3,
              }
            },
            {
              breakpoint: 992,
              settings: {
                slidesToShow: 2,
              }
            },
            {
              breakpoint: 768,
              settings: {
                slidesToShow: 2,
              }
            },
            {
              breakpoint: 576,
              settings: {
                slidesToShow: 1,
              }
            }
        ]
    });




    $('.explore-project-2-active').slick({
        arrows: false,
        dots: true,
        infinite: true,
        slidesToShow: 2,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        centerMode: false,
        // centerPadding: "445px",
        responsive: [
            {
              breakpoint: 1600,
              settings: {
                slidesToShow: 3,
                centerPadding: "245px",
              }
            },{
              breakpoint: 1200,
              settings: {
                slidesToShow: 2,
                centerPadding: "100px",
              }
            },
            {
              breakpoint: 992,
              settings: {
                slidesToShow: 2,
                centerMode: false,
              }
            },
            {
              breakpoint: 768,
              settings: {
                slidesToShow: 2,
                centerMode: false,
              }
            },
            {
              breakpoint: 576,
              settings: {
                slidesToShow: 1,
                centerMode: false,
              }
            }
        ]
    });

    $('.explore-project-2-active-alt').slick({
      arrows: true,
      prevArrow: '<span class="arrow-desarrollos prev"><i><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#ffffff" class="bi bi-caret-left-fill" viewBox="0 0 16 16"><path d="m3.86 8.753 5.482 4.796c.646.566 1.658.106 1.658-.753V3.204a1 1 0 0 0-1.659-.753l-5.48 4.796a1 1 0 0 0 0 1.506z"/></svg></i></span>',
      nextArrow: '<span class="arrow-desarrollos next"><i><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#ffffff" class="bi bi-caret-right-fill" viewBox="0 0 16 16"><path d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z"/></svg></i></span>',
      dots: true,
      infinite: true,
      slidesToShow: 2,
      slidesToScroll: 1,
      autoplay: false,
      autoplaySpeed: 3000,
      centerMode: false,
      // centerPadding: "445px",
      responsive: [
          {
            breakpoint: 1600,
            settings: {
              slidesToShow: 2,
              centerPadding: "245px",
            }
          },{
            breakpoint: 1200,
            settings: {
              slidesToShow: 2,
              centerPadding: "100px",
            }
          },
          {
            breakpoint: 992,
            settings: {
              slidesToShow: 2,
              centerMode: false,
            }
          },
          {
            breakpoint: 768,
            settings: {
              slidesToShow: 1,
              centerMode: false,
            }
          },
          {
            breakpoint: 576,
            settings: {
              slidesToShow: 1,
              centerMode: false,
            }
          }
      ]
    });

    $('.portfolio-active').slick({
        arrows: false,
        dots: false,
        infinite: true,
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        responsive: [
            {
              breakpoint: 1600,
              settings: {
                slidesToShow: 4,
              }
            },{
              breakpoint: 1200,
              settings: {
                slidesToShow: 4,
              }
            },
            {
              breakpoint: 992,
              settings: {
                slidesToShow: 3,
              }
            },
            {
              breakpoint: 768,
              settings: {
                slidesToShow: 2,
              }
            },
            {
              breakpoint: 576,
              settings: {
                slidesToShow: 1,
              }
            }
        ]
    });



    $('.client-active').slick({
        arrows: false,
        dots: false,
        infinite: true,
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        centerMode:true,
        centerPadding: "0px",
        responsive: [
            {
              breakpoint: 1600,
              settings: {
                slidesToShow: 2,
              }
            },{
              breakpoint: 1200,
              settings: {
                slidesToShow: 2,
              }
            },
            {
              breakpoint: 992,
              settings: {
                slidesToShow: 1,
              }
            },
            {
              breakpoint: 768,
              settings: {
                slidesToShow: 1,
              }
            },
            {
              breakpoint: 576,
              settings: {
                slidesToShow: 1,
              }
            }
        ]
    });




    $('.brand-active').slick({
        arrows: false,
        dots: false,
        infinite: true,
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        responsive: [
            {
              breakpoint: 1600,
              settings: {
                slidesToShow: 5,
              }
            },{
              breakpoint: 1200,
              settings: {
                slidesToShow: 4,
              }
            },
            {
              breakpoint: 992,
              settings: {
                slidesToShow: 4,
              }
            },
            {
              breakpoint: 768,
              settings: {
                slidesToShow: 3,
              }
            },
            {
              breakpoint: 576,
              settings: {
                slidesToShow: 2,
              }
            }
        ]
    });





    $('.testimonials-slide').slick({
        arrows: true,
        prevArrow: '<span class="arrow-desarrollos prev"><i><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#ffffff" class="bi bi-caret-left-fill" viewBox="0 0 16 16"><path d="m3.86 8.753 5.482 4.796c.646.566 1.658.106 1.658-.753V3.204a1 1 0 0 0-1.659-.753l-5.48 4.796a1 1 0 0 0 0 1.506z"/></svg></i></span>',
        nextArrow: '<span class="arrow-desarrollos next"><i><svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#ffffff" class="bi bi-caret-right-fill" viewBox="0 0 16 16"><path d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z"/></svg></i></span>',
        dots: true,
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        focusOnSelect: true,
        fade: true,

    });

    //===== Magnific Popup
    
    $('.image-popup').magnificPopup({
      type: 'image',
      gallery:{
        enabled:true
      }
    });

    $('.video-popup').magnificPopup({
        type: 'iframe'
        // other options
    });
    
    


    //===== Odometer js

    $('.odometer').appear(function(e) {
        var odo = $(".odometer");
        odo.each(function() {
            var countNumber = $(this).attr("data-count");
            $(this).html(countNumber);
        });
    });

    
    
    
    //===== Back to top
    
    // Scroll Event
    $(window).on('scroll', function () {
        var scrolled = $(window).scrollTop();
        if (scrolled > 300) $('.go-top').addClass('active');
        if (scrolled < 300) $('.go-top').removeClass('active');
    });

    // Click Event
    $('.go-top').on('click', function () {
        $("html, body").animate({
            scrollTop: "0"
        }, 1200);
    });
    
    
    //===== 
    
    $(document).ready(function() {
        $("#video-inicio").fadeOut(0);
        $("#bck-video").height(screen.width/3);
        
        $('.separar-monto-comas').each(function (){
          const monto = parseFloat($(this).text().replace("$", ""));
          const montoFormateadoEnMiles = monto.toLocaleString('es-MX');
          const partesMonto = montoFormateadoEnMiles.split(".");
          let montoFormateadoConDecimal;

          if(partesMonto.length != 1)
             montoFormateadoConDecimal = partesMonto[0]+"." + (partesMonto[1].length<2? partesMonto[1]+"0":partesMonto[1]);
          else
             montoFormateadoConDecimal = partesMonto[0]+".00";

          $(this).text("$ "+montoFormateadoConDecimal);
        });
    });
    
    $("#btn-play-video-inicio").click(function(){
      $(this).fadeOut(1500);
      $("#video-inicio").attr("width",$("#ctn-video").width());
      $("#video-inicio").attr("height",$("#ctn-video").height());
      $("#video-inicio").unwrap();
      $("#video-inicio").unwrap();
      $("#video-inicio").unwrap();
      $("#video-inicio").fadeIn(2000);
      $("#video-inicio")[0].src += "?autoplay=1";
      irPantallaCompleta($("#video-inicio")[0]);
    });
    
    $(window).resize(function(){
      $('#video-inicio').css({ width: $(window).innerWidth() + 'px', height: $(window).innerHeight() + 'px' });
    });
    
    function irPantallaCompleta(video) {
      var elem = video
      if (elem.requestFullscreen) {
        elem.requestFullscreen();
      } else if (elem.mozRequestFullScreen) {
        elem.mozRequestFullScreen();
      } else if (elem.webkitRequestFullscreen) {
        elem.webkitRequestFullscreen();
      } else if (elem.msRequestFullscreen) {
        elem.msRequestFullscreen();
      }
    }
    
    var yt_player_obj, th = this;
    $('#yt-video-modal').on('shown.bs.modal', function () {
      th.yt_player_obj = new YT.Player('yt-player-obj', {
        height: $(window).height()/1.5,
        width: $('#modal-container').width() - $('#modal-container').width() * 0.0865,
        videoId: 'XmLxiRRw9G0',
        events: {
          'onReady': onPlayerReady,
        }
      });
    })

    $("#yt-video-modal").on('hide.bs.modal', function(){
      th.yt_player_obj.stopVideo();
      $("#yt-player-obj").remove();
      $("#modalBody").append('<div id="yt-player-obj"></div>');
    });

    function onPlayerReady(event)
    {
      event.target.playVideo();
    }
    
    $(document).ready(function(){
      if(view == 'oportunidades')
      {
        $(".slick-dots").first().addClass("text-center");
        $(".slick-dots").first().append("<br><br><div id='slide-text' data-animation='fadeInRightBig' class='text-white text-center'> Conoce las distintas oportunidades inmobliliarias que te presentamos <br> para crecer tu capital de una manera segura y comienza a diversificar tu portafolio de inversiones. </div>");
        setTimeout(function(){
          $("#slide-text").addClass('animated fadeInUp');
        }, 200);
        
        $("#slide-text").width($(".slick-track").first().width());
        $("#slide-text").css("font-size", "1.2em");
        if(/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)){
          $(".text-if-mobile").html("<br><br><p id='slide-text' data-animation='fadeInRightBig' data-delay='0.8s' class='text-white text-center'> Conoce las distintas oportunidades inmobliliarias que te presentamos <br> para crecer tu capital de una manera segura y comienza a diversificar tu portafolio de inversiones. </p>");
        }
        $("#slide-text").removeClass('animated fadeInUp');
      }
    });
    $(document).ready(function(){
      if(barra_panel_inversionista == 'pills_tab_barra_panel_inversionista')
      {
        if ($(window).width() >= 768) {
          var elemento = $("#pills-tab");
          var fontSize = parseInt(elemento.css("font-size"));
          var newFontSize = fontSize * 0.82;
          elemento.css("font-size", newFontSize + "px");
          elemento.find("*").css("zoom", newFontSize / fontSize);
        }
      }
    });
    
});