$(document).ready(function() { 
  $(".owl-carousel").owlCarousel({
    center: true,
    loop: true, 
    nav: true, 
    mouseDrag: false, 
    items: 1, 
    dots: false, 
    autoplay: true, 
    smartSpeed: 1500, 
    autoplayHoverPause: true, 
    mouseDraggable: false,
    navText: ["<i style='color: white; background-color: #212529; opacity: 0.8; padding: 3px; ' class='flaticon-left-arrow'></i>", 
    "<i style='color: white; background-color: #212529; opacity: 0.8; padding: 3px;' class='flaticon-right-arrow'></i>",]
   });

   $(".slide-1").click(function(){
    window.location.assign(slide1);
    // console.log("hola1");
   })
   $(".slide-2").click(function(){
    window.location.assign(slide2);
    // console.log("hola2");
   })
   $(".slide-3").click(function(){
    window.location.assign(slide3);
    // console.log("hola3");
   })
   $(".slide-4").click(function(){
    window.location.assign(slide4);
    // console.log("hola4");
   })

});