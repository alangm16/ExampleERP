<style type="text/css">
    .page-title-area .page-title-content::before{
        display: none;
    }
	.titulo-custom{
		color: white;
	}
    .titulo-custom h1{
        font-size: 92px !important;
        font-weight: bold;
        line-height: 1;
    }
    .titulo-custom h3{
        font-family: "Poppins", Sans-serif;
        color: white;
        font-size: 26px;
        font-weight: 300;
    }
    .titulo-custom p{
        color: #ffffff;
        font-size: 16px;
    }
    .page-title-area{
        max-height: 480px !important;
    }
    .nuestra-mision h2{
        color: #343433;
        font-size: 50px;
        font-weight: bold;
        line-height: 1.4em;
    }
    .nuestra-mision h4{
        font-size: 18px;
        font-weight: 300;
    }
    .nuestra-mision p{
        font-size: 16px;
        font-weight: 300;
        line-height: 2;
    }
    .nuestra-mision-section{
        margin-top: 150px;
        margin-bottom: 150px;
    }
    .nuestra-mision-title{
        padding: 0px 0px 0px 30px;
        border-style: solid;
        border-width: 0px 0px 0px 4px;
        border-color: #d3b574;
    }
    .nuestra-mision-subtitle{
        margin-bottom: 20px;
        padding-left: 30px;
    }
    .separador-custom{
        border-top: 3px solid rgba(255,255,255,0.35);
        margin-top: 2rem;
        margin-bottom: 2rem;
    }
    .page-title-content-custom{
        height: 400px !important;
    }
    .testimonials-area .testimonials-slide .testimonials-box::before{
        background: #B79F5B;
    }
    .custom-last h2{
        color: #ffffff !important;
        font-size: 55px !important;
        font-weight: bold;
        line-height: 1.2em;
    }
    .btn {
      background-color: #343433;
      border: none;
      color: #FFFFFF;
      padding: 15px 30px;
      text-align: center;
      font-size: 16px;
      transition: 0.16s;
      width: 195px;
      height: 47px;
    }

    .btn:hover {
      background-color: #ffffff;
      color: #000000;
    }
    .video-container {
        height: 100%;
        width: 100%;
        top: 0;
        left: 0;
        overflow: hidden;
        z-index: 0;
        direction: ltr;
        transition: opacity 1s;
        pointer-events: none;
        transition: opacity 1s;
        pointer-events: none;
        position: absolute;
    }
    .section-video {
        background: url("./assets/images/background-Fallback-404.2.jpg") 50% 50%;
        background-size: cover;
        transition: background 0.16s, border 0.16s, border-radius 0.16s, box-shadow 0.16s;
        position: relative;
    }
    .video-background-overlay {
        background-color: #000000;
        opacity: 0.4;
        transition: background 0.16s, border-radius 0.16s, opacity 0.16s;
        height: 100%;
        width: 100%;
        top: 0;
        left: 0;
        position: absolute;
    }
    .video-content-text {
        display: flex;
        margin-right: auto;
        margin-left: auto;
        position: relative;
        max-width: 740px;
        min-height: 100vh;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
    }
    .video-content-text .title {
        color: #ffffff;
        font-family: "Poppins", Sans-serif;
        font-size: 92px;
        font-weight: bold;
        text-transform: uppercase;
        line-height: 1;
        text-align: center;
    }
    .video-content-text .desc-1 {
        color: #ffffff;
        font-family: "Poppins", Sans-serif;
        font-size: 26px;
        font-weight: 300;
        text-align: center;
    }
    .video-content-text .desc-2 {
        color: #ffffff;
        font-size: 16px;
        font-weight: normal;
    }
    .video-content-text .separador-custom {
        padding-top: 12px;
        padding-bottom: 12px;
        width: 60px;
    }
    .header-area .main-header {
        position: inherit;
    }
    .header-area .container-first{
        max-width: 100%;
        padding: 0;
    }

    .header-area .container-first {
        max-width: 100%;
        padding: 0;
    }

    .header-area .container-first .row {
        max-width: 1200px;
        margin: 0 auto;
    }

    @media (max-width: 1024px) {
        .video-content-text .title {
            font-size: 70px;
        }
        .video-content-text .desc-1 {
            font-size: 20px;
        }
    }

    @media (max-width: 767px) {
        .video-content-text .title {
            font-size: 40px;
        }
        .video-content-text .desc-1 {
            font-size: 18px;
            line-height: 25px;
        }
        .video-content-text .desc-2 {
            font-size: 14px;
            line-height: 20px;
        }
    }
    #player {
        visibility: hidden;
        width: 100vw;
    }
    .team-main-area .team-item .team-thumb img{
        height: 355px;
    }
</style>
<section class="section-video">
    <div class="video-container">
        <div id="player"></div>
        <!-- <iframe class="" frameborder="0" allowfullscreen="1" allow="" title="YouTube video player" width="100%" height="100%" src="https://www.youtube.com/embed/ZcBw06UbAws?autoplay=1&mute=1&loop=1&playlist=ZcBw06UbAws&showinfo=1&controls=0&amp;rel=0&amp;playsinline=1&amp;enablejsapi=1&amp;origin=https%3A%2F%2Ftreceinversiones.com&amp;widgetid=1" id="widget2" style="width: 1249px; height: 558.812px;"></iframe> -->
    </div>	  
    <div class="video-background-overlay"></div>
    <div class="video-content-text d-flex flex-column justify-content-center">
        <h1 class="title p-2 bd-highlight"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["encabezado-imagen-banner"][0]; ?></h1>
        <h3 class="p-2 bd-highlight desc-1"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-imagen-banner"][0]; ?></h3>
        <div class="d-flex justify-content-center">
            <hr class="solid separador-custom">
        </div>
        <p class="desc-2"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["bold-imagen-banner"][0]; ?></p>	
    </div>
</section>
<script type="text/javascript">
    var new_height = screen.width/1.778;
    console.log(new_height);
    console.log(screen.width);
    document.querySelector("#player").style.height=new_height+'px';
    /*window.addEventListener("resize", function(){
        // tu código aquí
        console.log( new_height = screen.width/1.778);
        var player_yt = document.querySelector("#player");
        //player_yt.style.height=new_height+'px';
        player_yt.style.width=screen.width+'px';
    });*/
</script>
<!--====== ABOUT INTRODUCTION PART START ======-->

<section class="nuestra-mision-section">
    <div class="container">
        <div class="row nuestra-mision">
            <div class="col-lg-4">
                <div class="nuestra-mision-subtitle">
                    <h4><?php echo $SECCIONES["NUESTRO_EQUIPO"]["encabezado-mision"][0]; ?></h4>
                </div>
                
                <div class="nuestra-mision-title">
                    <h2><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-mision"][0]; ?></h2>
                </div>
                
            </div>
            <div class="col-lg-4">
                <p><?php echo $SECCIONES["NUESTRO_EQUIPO"]["texto-mision-1"][0]; ?></p>
            </div>
            <div class="col-lg-4">
               <p><?php echo $SECCIONES["NUESTRO_EQUIPO"]["texto-mision-2"][0]; ?></p> 
            </div>           
        </div>
    </div>
</section>
    
<!--====== ABOUT INTRODUCTION PART ENDS ======-->
<!--====== TEAM PART START ======-->
<div class="container">
<div class="page-title-content text-center d-flex justify-content-center">
    <div class="d-flex flex-column bd-highlight mb-3">				            
        <div class="p-2 bd-highlight"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["encabezado-socios"][0]; ?>
        </div>
        <h1 class="p-2 bd-highlight">
            <b><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-socios"][0]; ?></b>
        </h1>
    </div>
</div>
</div>
<div class="team-main-area about-team-main-area team-page-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["imagen-socio-1"][0]; ?>" alt="team">
                            </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-img-socio-1"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-img-socio-1"][0]; ?>
                                
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["imagen-socio-2"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-img-socio-2"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-img-socio-2"][0]; ?>
                                
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["imagen-socio-3"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-img-socio-3"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-img-socio-3"][0]; ?>
                                
                            </span>
                        </div>
                    </div>
                </div>
            	<div class="container">
				    <div class="page-title-content text-center d-flex justify-content-center">
				        <div class="d-flex flex-column bd-highlight mb-3">				            
				            <div class="p-2 bd-highlight"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["encabezado-asociados"][0]; ?>            
                            </div>
				            <h1 class="p-2 bd-highlight">
                                <b><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asociados"][0]; ?></b>
                            </h1>
				        </div>
				    </div>
				</div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-1"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-1"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-1"][0]; ?>       
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-2"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-2"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-2"][0]; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-3"][0]; ?>" alt="team">
                            </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-3"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-3"][0]; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-4"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-4"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-4"][0]; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-5"][0]; ?>" alt="team">
                            </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-5"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-5"][0]; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-6"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-6"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-6"][0]; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-7"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-7"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-7"][0]; ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-8"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-8"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-8"][0]; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-9"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-9"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-9"][0]; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-10"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-10"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-10"][0]; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-11"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-11"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-11"][0]; ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-9">
                    <div class="team-item mt-30">
                        <div class="team-thumb">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-asoc-12"][0]; ?>" alt="team">
                        </div>
                        <div class="team-content text-center">
                            <h5 class="title"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-asoc-12"][0]; ?></h5>
                            <span><?php echo $SECCIONES["NUESTRO_EQUIPO"]["desc-asoc-12"][0]; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!--====== TEAM PART ENDS ======-->
<!--====== TESTIMONIALS PART START ======-->
<section class="testimonials-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="testimonials-slide">
                    <div class="testimonials-box mt-30">
                        <div class="row">
                            <div class="col">
                                <div class="col-lg-12">
                                    <div class="section-title text-left">
                                        <span style="font-family: Poppins, sans-serif; font-weight: 300; font-size: 18px;"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["encabezado-testimonio"][0]; ?>
                                        </span>
                                        <h3 class="title" style="font-family: Poppins, sans-serif; font-weight: 300; font-size: 40px;"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-testimonio"][0]; ?>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="col-ld-12">
                                    <div class="testimonials-thumb text-center">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-testimonio-1"][0]; ?>" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="col">    
                                <div class="col-lg-12">
                                    <div class="testimonials-content">
                                        <p style="font-family: Poppins, sans-serif; font-weight: 300; font-size: 18px;">"<?php echo $SECCIONES["NUESTRO_EQUIPO"]["descripcion-testimonio-1"][0]; ?>".</p>
                                        <br>
                                        <h4 class="title" style="font-family: Poppins, sans-serif; font-size: 16px;"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["Titulo-testimonio-1"][0]; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonials-box mt-30">
                        <div class="row">
                            <div class="col">
                                <div class="col-lg-12">
                                    <div class="section-title text-left">
                                        <span style="font-family: Poppins, sans-serif; font-weight: 300; font-size: 18px;"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["encabezado-testimonio"][0]; ?>
                                        </span>
                                        <h3 class="title" style="font-family: Poppins, sans-serif; font-weight: 300; font-size: 40px;"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-testimonio"][0]; ?>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="col-ld-12">
                                    <div class="testimonials-thumb text-center">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-testimonio-2"][0]; ?>" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="col">    
                                <div class="col-lg-12">
                                    <div class="testimonials-content">
                                        <p style="font-family: Poppins, sans-serif; font-weight: 300; font-size: 18px;">"<?php echo $SECCIONES["NUESTRO_EQUIPO"]["descripcion-testimonio-2"][0]; ?>".</p>
                                        <br>
                                        <h4 class="title" style="font-family: Poppins, sans-serif; font-size: 16px;"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["Titulo-testimonio-2"][0]; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonials-box mt-30">
                        <div class="row">
                            <div class="col">
                                <div class="col-lg-12">
                                    <div class="section-title text-left">
                                        <span style="font-family: Poppins, sans-serif; font-weight: 300; font-size: 18px;"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["encabezado-testimonio"][0]; ?>
                                        </span>
                                        <h3 class="title" style="font-family: Poppins, sans-serif; font-weight: 300; font-size: 40px;"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-testimonio"][0]; ?>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="col-ld-12">
                                    <div class="testimonials-thumb text-center">
                                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NUESTRO_EQUIPO"]["img-testimonio-3"][0]; ?>" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="col">    
                                <div class="col-lg-12">
                                    <div class="testimonials-content">
                                        <p style="font-family: Poppins, sans-serif; font-weight: 300; font-size: 18px;">"<?php echo $SECCIONES["NUESTRO_EQUIPO"]["descripcion-testimonio-3"][0]; ?>".</p>
                                        <br>
                                        <h4 class="title" style="font-family: Poppins, sans-serif; font-size: 16px;"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["Titulo-testimonio-3"][0]; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    
    <!--====== TESTIMONIALS PART ENDS ======-->
      <!--====== CTA PART START ======-->
    
    <section class="cta-area" style="margin-bottom: 150px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="cta-item" style="background-color: #B79F5B;">
                        <div class="cta-content d-block d-lg-flex justify-content-between align-items-center custom-last">
                            <h2 class="title col-8"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-banner-2"][0]; ?>.</h2>
                            <a class="btn d-flex align-items-center" href="#"><?php echo $SECCIONES["NUESTRO_EQUIPO"]["titulo-boton-2"][0]; ?>   
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== CTA PART ENDS ======-->