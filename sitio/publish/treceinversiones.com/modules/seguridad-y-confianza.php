<?php
    $SECCIONES = get_secciones($token); 
?>
<style type="text/css">
    .page-title-area .page-title-content::before{
        display: none;
    }
    .page-title-area .page-title-content{
        height: 90vh;    }
	.page-title-area{
        min-height: 90vh;;
    }
	.news-thumb i{
		font-size: 90px !important;
		color: #B1964D;
	}
    .news-area .news-content{
        background-color:rgba(243,243,243,0.90);
        background: #ffffff;
        padding: 0px;
    }
    .testimonials-area .testimonials-slide .testimonials-box::before{
        background: #B79F5B;
    }
    .title-custom h4{
        margin-bottom: 20px;
    }
    .title-custom h2{
        color: #B1964D;
        font-family: "Poppins", Sans-serif;
        font-weight: 200;
        font-size: 40px;
        padding-top: 20px;
        padding-bottom: 33px;
    }
    .title-custom h3{
        color: #3D4E60;
        font-family: "Poppins", Sans-serif;
        font-size: 32px;
        font-weight: 300;
        margin-bottom: 20px;
    }
    .item-custom{
        border-radius: 50px 50px 50px 50px;
        padding: 26px 35px 43px 35px;
    }
    .item-custom p{
        color: #858585;
        font-family: "Montserrat", Sans-serif !important;
        font-size: 20px;
        font-weight: 300;
        line-height: 1px;
    }
    .news-area .news-content span{
        background-color: #ffffff;
        color: #000000;
        font-family: "Montserrat", Sans-serif;
        font-size: 20px;
        font-weight: 400;
    }
    .section-title h3{
        padding-top: 60px;
        color: #3D4E60;
        font-family: "Poppins", Sans-serif;
        font-size: 25px;
        font-weight: 200;
    }
    .section-title h1{
        color: #B1964D;
        font-family: "Poppins", Sans-serif;
        font-size: 49px;
        font-weight: 200;
        /* font-weight: bold; */
        line-height: 1.2em;
        margin: 80px 0px 55px 0px;
    }
    .main-btn-custom{
        position: relative;
        font-size: 15px;
        font-weight: 300;
        fill: #ffffff;
        color: #FFFFFF;
        background-color: #B1964D;
        border-radius: 11px;
        padding: 8px 20px 8px 20px;
        box-shadow: 0px 15px 30px 0px rgba(0, 0, 0, 0.15);
    }
    .main-btn-custom:hover {
        color: #FFFFFF;
    }
    /* .main-btn-custom:hover{
        color: #635DFF;
        fill: #635DFF;
        bottom: 15px;
        background-color: #ffffff;

    } */
    @media screen and (min-width: 768px){
        .padding-left-add-100px{
            padding-left: 100px;
        }
    }
    @media screen and (max-width: 767px){
        .center-img-movil{
            display: block !important;
            margin: 0 auto !important;
        }
    }
</style>
<!--====== PAGE TITLE PART START ======-->
<section class="page-title-area bg_cover" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["imagen-banner"][0]; ?>); margin-top: 17vh !important;">
    <div style="background-color:rgba(243,243,243,0.90); border-radius: 0px 0px 100px 100px; min-height: 90vh;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-title-content d-flex justify-content-center">
                        <div class="col-lg-12">
                            <div class="section-title">
                                <h1 class="poppins-regular h1custom"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["titulo-2-simple"][0]; ?> <br><b><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["titulo-2-bold"][0]; ?></b></h1>

                              
                            </div>

                            <div class="section-title text-center">
                                <a class="main-btn-custom poppins-btn" href="single-project.html"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["texto-boton"][0]; ?></a>
                                <h3 class="poppinsCustomH3"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["titulo-1-simple"][0]; ?> <b><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["titulo-1-bold"][0]; ?></b></h3>
                            </div>
   
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== PAGE TITLE PART ENDS ======-->
<div class="row d-flex justify-content-center" style="margin-right: 0!important;">
	<div class="col-lg-8 ">
         <div class="section-title text-center title-custom">
		    <h2 class="poppins-regular"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tit-car-1"][0]; ?></h2>
		    <h4 class="poppins-light" style="padding-top: 10px;"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tit-car-2-sim"][0]; ?> <b><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tit-car-1-bold"][0]; ?></b></h4>
		</div>
	</div>
</div>
<!--====== NEWS PART START ======-->
<section class="news-area news-2-area news-page-area mt-2 text-center padding-left-add-100px" style="padding-top: 10px; padding-bottom: 20px;">
    <div class="row m-2 p-2 justify-content-center">
            <div class="col-sm">
                <div style="background-color:rgba(243,243,243,0.90); " class="news-item borde-caracteristica">
                    <div class="d-flex justify-content-center text-center">
                         <img class="icono-caracteristica center-img-movil" src="<?php echo $global_public_repo . '/' . $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["img-caracteristica-1"][0]; ?>">
                    </div>
                    <div style="background-color:rgba(243,243,243,0.0);" class="news-content text-center pb-3">
                        <span class="poppins-medium" style="background-color:rgba(243,243,243,0.0);font-weight: bold;"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"] ["tit-caract-1"][0]; ?></span>
                        <p class="poppins-light" style="color: #000000;">
                           <?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tex-caract-1"][0]; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div style="background-color:rgba(243,243,243,0.90); " 
                 class="news-item borde-caracteristica">
                    <div class="d-flex text-center justify-content-center">
                         <img class="icono-caracteristica center-img-movil" src="<?php echo $global_public_repo . '/' . $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["img-caracteristica-2"][0]; ?>">
                    </div>
                    <div style="background-color:rgba(243,243,243,0.0);" class="news-content text-center pb-3">
                        <span class="poppins-medium" style="background-color:rgba(243,243,243,0.0);font-weight: bold;"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tit-caract-2"][0]; ?></span>
                        <p class="poppins-light" style="color: #000000;">
                           <?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tex-caract-2"][0]; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div style="background-color:rgba(243,243,243,0.90); "class="news-item borde-caracteristica">
                    <div class="d-flex text-center justify-content-center">
                         <img class="icono-caracteristica center-img-movil" src="<?php echo $global_public_repo . '/' . $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["img-caracteristica-3"][0]; ?>">
                    </div>
                    <div style="background-color:rgba(243,243,243,0.0);" class="news-content text-center pb-3">
                        <span class="poppins-medium" style="background-color:rgba(243,243,243,0.0);font-weight: bold;"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tit-caract-3"][0]; ?></span>
                        <p class="poppins-light" style="color: #000000;">
                           <?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tex-caract-3"][0]; ?>
                        </p>
                    </div>
                </div>
            </div>
    </div>
    <div class="row m-2 p-2">
            <div class="col-sm">
                <div style="background-color:rgba(243,243,243,0.90); " class="news-item borde-caracteristica">
                    <div class="d-flex text-center justify-content-center">
                         <img class="icono-caracteristica center-img-movil" src="<?php echo $global_public_repo . '/' . $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["img-caracteristica-4"][0]; ?>">
                    </div>
                    <div style="background-color:rgba(243,243,243,0.0);" class="news-content text-center pb-3">
                        <span class="poppins-medium" style="background-color:rgba(243,243,243,0.0);font-weight: bold;"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tit-caract-4"][0]; ?></span>
                        <p class="poppins-light" style="color: #000000;">
                           <?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tex-caract-4"][0]; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div style="background-color:rgba(243,243,243,0.90); " class="news-item borde-caracteristica">
                    <div class="d-flex text-center justify-content-center">
                         <img class="icono-caracteristica center-img-movil" src="<?php echo $global_public_repo . '/' . $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["img-caracteristica-5"][0]; ?>">
                    </div>
                    <div style="background-color:rgba(243,243,243,0.0);" class="news-content text-center pb-3">
                        <span class="poppins-medium" style="background-color:rgba(243,243,243,0.0);font-weight: bold;"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tit-caract-5"][0]; ?></span>
                        <p class="poppins-light" style="color: #000000;">
                           <?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tex-caract-5"][0]; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div style="background-color:rgba(243,243,243,0.90); " class="news-item borde-caracteristica">
                    <div class="d-flex text-center justify-content-center">
                         <img class="icono-caracteristica center-img-movil" src="<?php echo $global_public_repo . '/' . $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["img-caracteristica-6"][0]; ?>">
                    </div>
                    <div style="background-color:rgba(243,243,243,0.0);" class="news-content text-center pb-3">
                        <span class="poppins-medium" style="background-color:rgba(243,243,243,0.0);font-weight: bold;"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tit-caract-6"][0]; ?></span>
                        <p class="poppins-light" style="color: #000000;">
                           <?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tex-caract-6"][0]; ?>
                        </p>
                    </div>
                </div>
            </div>
    </div>
</section>

<!--====== NEWS PART ENDS ======-->
<style type="text/css">
    .slick-slide{
      margin:1px;
    }
    .slick-slide .item-content-carousel p{
        color: #ffffff;
        font-family: "Montserrat", Sans-serif !important;
        font-size: 22px;
        line-height: 1.5;
        margin-bottom: 30px;
    }
    .item-content-carousel i{
        font-size: 60px !important;
        color: #B1964D;
    }
    .item-content-carousel h3{
        color: #1b1f2e;
        font-size: 28px;
        font-weight: 500;
        line-height: 1.4;
    }
    .item-content-carousel img{
        width: 65px;
        height: 65px;
        border-radius: 15px;
    }
    .item-content-carousel{
        text-align: center;
    }
    .carousel-seguridad-confianza{
        width:70%;
    }
    .wrapper button {
        text-decoration: none;
        display: inline-block;
        border-radius: 50%;
        background-color: #B1964D;
        color: white;
    }
    
    .slick-prev {
        visibility: hidden;
        position: relative;
        
    }
    .slick-next {
        visibility: hidden;
        position: relative;



    }
    .slick-prev:after {
        visibility: visible;
         position: relative;
        content:"<<";
        font-size: 30px;
        top: 110px;
        right: 100px;
        z-index: 1000;
    }

    .slick-next:after {
        visibility: visible;
        position: relative;
        font-size: 30px;
        left: 1050px;
        bottom: 100px;
        z-index: 1000;
        content:">>";
    }

    .testimonials-slide {
        background-color: #B1964D;
        border-radius: 50px;
        margin-bottom: -39px;
        z-index: 20;
    }

    .testimonials-slide .item-content-carousel {
        padding-left: 6vw;
        padding-right: 6vw;
        padding-top: 8%;
        padding-bottom: 6vh;
    }

    .testimonials-slide .item-content-carousel .quote-custom {
        height: 0px;
    }

    .testimonials-slide .item-content-carousel .quote-custom i {
        color: #000000CC;
        position: relative;
        left: -50%;
        top: 10px;
        line-height: 0px;
        z-index: 0;
    }

    .testimonials-slide .item-content-carousel .paragraph-test {
        z-index: 99;
    }

    .testimonials-slide .arrow-desarrollos {
        background-color: #B1964D;
    }

    .testimonials-slide .arrow-desarrollos.prev {
        left: -45px;
    }

    .testimonials-slide .arrow-desarrollos.next {
        left: calc(100% - 1px);
    }

    .testimonials-slide .slick-dots {
        position: absolute;
        left: 50%;
        bottom: 18px;
        transform: translateX(-50%); 
    }

    .testimonials-slide .slick-dots li {
        display: inline-block;
    }

    .testimonials-slide .slick-dots li.slick-active button {
        width: 40px;
        background: #ffffff;
        border-radius: 6px;
    }

    .testimonials-slide .slick-dots li button {
        font-size: 0;
        border: 0;
        background: #000000;
        height: 11px;
        width: 11px;
        border-radius: 50%;
        margin: 0 3px;
    }

    .wrapper{
        top: 50px;
        z-index: 20;
        background-color: #B1964D;
        padding: 80px 0px 90px 0px;
        border-radius: 100px 100px 100px 100px;
       
    }
    .titulo-carousel{
        color: #ffffff;
        font-family: "Montserrat", Sans-serif !important;
        font-size: 18px;
        font-weight: 400;
    }
    .lugar-carousel{
        color: #FFFFFF;
        font-family: "Montserrat", Sans-serif !important;
        font-size: 16px;
        font-weight: 300;
    }
    .quote{
        position: absolute;
        left: 100px;
        font-size: 70px;
        line-height: 64px;
        color: #FFFFFF;
    }
    .font-size-testimonios{
        font-size: calc(1.5vh + 1.5vw) !important;
    }
    .font-size-autor-testimonio{
        font-size: calc(1.2vh + 1.2vw) !important;
    }

    @media screen and (min-width: 768px){
        
    }
    @media screen and (max-width: 767px){
        .quote-size{
            width: 7vw;
            height: 7vw;
        }
    }
</style>
<!--====== TESTIMONIALS PART START ======-->
 <div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="title-custom text-center">
                <!-- <h3><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["titulo-1-opiniones"][0]; ?><b> -->
                <h2 class="title poppins-bold"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tit-opinion-2-sim"][0]; ?> <b><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["tit-opinion-2-bold"][0]; ?></b></h2>
            </div>
        </div>
    </div>
</div>
<div>
    <div class="d-flex justify-content-center">
        <!-- <div class="wrapper col-lg-10 d-flex justify-content-center">
            <div class="quote">
                <i style="color: #000000CC;" class="flaticon-left-quotes-sign"></i>
            </div> -->
            
            <div class="d-flex testimonials-slide carousel-seguridad-confianza">
                <div class="">
                    <div class="item-content-carousel d-flex flex-column">
                        <div class="quote-custom quote-size">
                            <i class="flaticon-left-quotes-sign"></i>
                        </div>
                        <p class="poppins-medium paragraph-test font-size-testimonios"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["men-1-opinion"][0]; ?></p>
                        <!-- <div class="row justify-content-center">
                            <div class="col-lg-3 d-flex justify-content-end">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["img-1-opinion"][0]; ?>">
                            </div>
                            <div class="col-lg-4 d-flex flex-column text-left">
                                <span class="titulo-carousel poppins-light"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["nomb-1-opinion"][0]; ?></span>
                                <span class="lugar-carousel poppins-light"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["ubi-1-opinion"][0]; ?></span>
                            </div> 
                        </div> -->
                        <div class="d-flex justify-content-center">
                            <span class="titulo-carousel poppins-light font-size-autor-testimonio">- <?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["nomb-1-opinion"][0]; ?></span>
                        </div>
                    </div>
                </div>
                <div class="">
                    <div class="item-content-carousel d-flex flex-column">
                        <div class="quote-custom quote-size">
                            <i class="flaticon-left-quotes-sign"></i>
                        </div>
                        <p class="poppins-medium paragraph-test font-size-testimonios">
                            <?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["men-2-opinion"][0]; ?>
                        </p>
                        <!-- <div class="row justify-content-center">
                            <div class="col-lg-3 d-flex justify-content-end">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["img-2-opinion"][0]; ?>">
                            </div>
                            <div class="col-lg-4 d-flex flex-column text-left">
                                <span class="titulo-carousel poppins-light"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["nomb-2-opinion"][0]; ?></span>
                                <span class="lugar-carousel poppins-light"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["ubi-2-opinion"][0]; ?></span>
                            </div> 
                        </div> -->
                        <div class="d-flex justify-content-center">
                            <span class="titulo-carousel poppins-light font-size-autor-testimonio">- <?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["nomb-2-opinion"][0]; ?></span>
                        </div>
                    </div>
                </div>
                <div class="">
                    <div class="item-content-carousel d-flex flex-column">
                        <div class="quote-custom quote-size">
                            <i class="flaticon-left-quotes-sign"></i>
                        </div>
                        <p class="poppins-medium paragraph-test font-size-testimonios">
                            <?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["men-3-opinion"][0]; ?>
                        </p>
                        <!-- <div class="row justify-content-center">
                            <div class="col-lg-3 d-flex justify-content-end">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["img-3-opinion"][0]; ?>">
                            </div>
                            <div class="col-lg-4 d-flex flex-column text-left">
                                <span class="titulo-carousel poppins-light"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["nomb-3-opinion"][0]; ?></span>
                                <span class="lugar-carousel poppins-light"><?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["ubi-3-opinion"][0]; ?></span>
                            </div> 
                        </div> -->
                        <div class="d-flex justify-content-center">
                            <span class="titulo-carousel poppins-light font-size-autor-testimonio">- <?php echo $SECCIONES["CONFIANZA_Y_SEGURIDAD"]["nomb-3-opinion"][0]; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <!-- </div> -->
    </div>
</div>

    <!--====== TESTIMONIALS PART ENDS ======-->