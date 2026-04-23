
<style type="text/css">
    .container-como-seleccionamos{
        padding:60px;
    }
    .container-como-seleccionamos p{
        line-height: 1.8 !important;
    }
    .container-como-seleccionamos h1{
        padding-bottom:34px;
        color:white;
        font-weight: bold;
        font-size: 56px;
    }
    .cont-analisis, .titulo-analisis{
        line-height: 2.1 !important;   
    }
    .titulo-analisis{
        margin: 15px 0px 25px;
        color: #455b64;
        font-size: 17px;
        font-weight: 900;
        letter-spacing: 1px;
        font-family: "Roboto", Sans-serif;
    }

    .titulo-como-seleccionamos{
        margin-bottom:20px;
        color:#455b64;
        font-size: 30px;
        line-height: 1.3em;
        letter-spacing: 1px;
    }
    .separador-como-seleccionamos{
        border-top: 3px solid #B1964D;
        margin-top: 2rem;
        margin-bottom: 2rem;
    }
    .col-como-seleccionamos{
        background-color: #ebebeb; padding:0px;
    }
    .row-como-seleccionamos{
        margin-bottom: 100px;
    }
    .icon-custom{
        font-size: 25px !important;
        color: #aec4d0;
    }
    .icon-custom:hover{
        color: #4B4B4E;
    }
    @import url("https://fonts.googleapis.com/css?family=Roboto:400,400i,700");
     .round-button {
        box-sizing: border-box;
        display:block;
        width:80px;
        height:80px;
        padding-top: 14px;
        padding-left: 8px;
        line-height: 20px;
        border: 6px solid #fff;
        border-radius: 50%;
        color:#f5f5f5;
        text-align:center;
        text-decoration:none;
        background-color: rgba(0,0,0,0.5);
        font-size:20px;
        font-weight:bold;
        transition: all 0.3s ease;
    }
    .round-button:hover {
        background-color: rgba(0,0,0,0.8);
        box-shadow: 0px 0px 10px rgba(255,255,100,1);
        text-shadow: 0px 0px 10px rgba(255,255,100,1);
    }
    .reproductor-como-seleccionamos{
        width: 100%;
        height: 100%;
        background-color: rgb(255,255,255,0.5);
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .reproductor-como-seleccionamos:hover{
        background-color: rgb(255,255,255,0);
    }
</style>

<div class="container-fluid" style="margin-top: 10vh !important;">
    <div class="row">
        <div class="col" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["img-banner-video"][0]; ?>); background-size: cover; padding: 0px;">
            <div class="d-flex align-items-center justify-content-center reproductor-como-seleccionamos">
                <a class="round-button"><i class="fa fa-play fa-2x button" style="color: white;"></i></a>
            </div> 
        </div>
        <div class="col container-como-seleccionamos" style="background-color:#B1964D; padding:0px">
            <div style="padding: 220px 200px 260px 100px;">
                <h1 class="poppins-medium"><?php echo $SECCIONES["COMO_INVERTIR"]["tit-banner-prin"][0]; ?></h1>
                <p class="poppins-light" style="color: #ffffff;"><?php echo $SECCIONES["COMO_INVERTIR"]["tex-banner-prin"][0]; ?></p>
            </div>
        </div>
    </div>
</div>
<div class="container">
   <div class="row justify-content-center text-center m-0 p-5">
        <div class="col p-3">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["img-serv-1"][0]; ?>" class="img-servicio">
            <h4 class="titulo-analisis poppins-extra-bold"><?php echo $SECCIONES["COMO_INVERTIR"]["tit-serv-1"][0]; ?></h4>
            <p class="cont-analisis poppins-light"><?php echo $SECCIONES["COMO_INVERTIR"]["tex-serv-1"][0]; ?></p>
        </div>
        <div class="col p-3">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["img-serv-2"][0]; ?>" class="img-servicio">
            <h4 class="titulo-analisis poppins-extra-bold"><?php echo $SECCIONES["COMO_INVERTIR"]["tit-serv-2"][0]; ?></h4>
            <p class="cont-analisis poppins-light"><?php echo $SECCIONES["COMO_INVERTIR"]["tex-serv-2"][0]; ?></p>
        </div>
        <div class="col p-3">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["img-serv-3"][0]; ?>" class="img-servicio">
            <h4 class="titulo-analisis poppins-extra-bold"><?php echo $SECCIONES["COMO_INVERTIR"]["tit-serv-3"][0]; ?></h4>
            <p class="cont-analisis poppins-light"><?php echo $SECCIONES["COMO_INVERTIR"]["tex-serv-3"][0]; ?></p>
        </div>
        <div class="col p-3">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["img-serv-4"][0]; ?>" class="img-servicio">
            <h4 class="titulo-analisis poppins-extra-bold"><?php echo $SECCIONES["COMO_INVERTIR"]["tit-serv-4"][0]; ?></h4>
            <p class="cont-analisis poppins-light"><?php echo $SECCIONES["COMO_INVERTIR"]["tex-serv-4"][0]; ?></p>
        </div>
    </div> 
</div>
<div class="container">
    <hr style="border-top: 1px solid black; margin-bottom: 25px">
</div>
<div class="container-fluid">
    <div class="row row-como-seleccionamos">
        <div class="col">
            <div class="row justify-content-end">
                <div class="col-7 col-como-seleccionamos">
                    <div class="container-como-seleccionamos">
                        <h2 class="titulo-como-seleccionamos poppins-medium"><b><?php echo $SECCIONES["COMO_INVERTIR"]["tit-banner-1"][0]; ?></b></h2>
                        <hr class="solid col-1 separador-como-seleccionamos">
                        <p class="poppins-light"><?php echo $SECCIONES["COMO_INVERTIR"]["text-banner-1"][0]; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col align-items-center justify-content-center" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["img-banner-1"][0]; ?>); background-size:cover;">
        </div> 
    </div>
    <div class="row row-como-seleccionamos">
        <div class="col order-last">
            <div class="row justify-content-start">
                <div class="col-7 col-como-seleccionamos">
                    <div class="container-como-seleccionamos">
                        <h2 class="titulo-como-seleccionamos poppins-medium"><b><?php echo $SECCIONES["COMO_INVERTIR"]["tit-banner-2"][0]; ?></b></h2>
                        <hr class="solid col-1 separador-como-seleccionamos">
                        <p class="poppins-light"><?php echo $SECCIONES["COMO_INVERTIR"]["text-banner-2"][0]; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col align-items-center justify-content-center" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["img-banner-2"][0]; ?>); background-size:cover;">
        </div> 
    </div>
    <div class="row row-como-seleccionamos">
        <div class="col">
            <div class="row justify-content-end">
                <div class="col-7 col-como-seleccionamos">
                    <div class="container-como-seleccionamos">
                        <h2 class="titulo-como-seleccionamos poppins-medium"><b><?php echo $SECCIONES["COMO_INVERTIR"]["tit-banner-3"][0]; ?></b></h2>
                        <hr class="solid col-1 separador-como-seleccionamos">
                        <p class="poppins-light"><?php echo $SECCIONES["COMO_INVERTIR"]["text-banner-3"][0]; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col align-items-center justify-content-center" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["img-banner-3"][0]; ?>); background-size:cover;">
        </div> 
    </div>
    <div class="row row-como-seleccionamos">
        <div class="col order-last">
            <div class="row justify-content-start">
                <div class="col-7 col-como-seleccionamos">
                    <div class="container-como-seleccionamos">
                        <h2 class="titulo-como-seleccionamos poppins-medium"><b><?php echo $SECCIONES["COMO_INVERTIR"]["tit-banner-4"][0]; ?></b></h2>
                        <hr class="solid col-1 separador-como-seleccionamos">
                        <p class="poppins-light"><?php echo $SECCIONES["COMO_INVERTIR"]["text-banner-4"][0]; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col align-items-center justify-content-center" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["img-banner-4"][0]; ?>); background-size:cover;">
        </div> 
    </div>
</div>
<div class="container">
    <hr style="border-top: 1px solid black; margin-bottom: 25px; margin-top: 45px">
</div>
<div class="container" style="padding:10px">
    <div class="row justify-content-center">
        <div class="col d-flex justify-content-center text-center">
            <div class="container-fluid">
                <a href="#" style="background-color: #B1964D; color: white; border-radius: 3px; padding: 12px 24px;" class="col-3 poppins-regular"><?php echo $SECCIONES["COMO_INVERTIR"]["btn-left"][0]; ?></a>
            </div>
        </div> 
        <div class="col d-flex justify-content-center text-center">
            <div class="container-fluid">
                <a href="#" style="background-color: #818a91; color: white; border-radius: 3px; padding: 12px 24px;" class="col-7 poppins-regular"><?php echo $SECCIONES["COMO_INVERTIR"]["btn-right"][0]; ?></a>
            </div>
        </div> 
    </div>
</div>
<div class="container mt-4 mb-4" style="padding: 45px 0px 65px">
    <div class="row justify-content-center">
        <div class="col-3 d-flex justify-content-between">
            <a href="<?php echo $SECCIONES["COMO_INVERTIR"]["btn-facebook-link"][0]; ?>" target="_blank"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["btn-facebook"][0]; ?>" class="icon-social"></a>
            <a href="<?php echo $SECCIONES["COMO_INVERTIR"]["btn-twitter-link"][0]; ?>" target="_blank"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["btn-twitter"][0]; ?>" class="icon-social" ></a>
            <a href="<?php echo $SECCIONES["COMO_INVERTIR"]["btn-linkedIn-link"][0]; ?>" target="_blank"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["btn-linkedIn"][0]; ?>" class="icon-social" ></a>
            <a href="<?php echo $SECCIONES["COMO_INVERTIR"]["btn-whatssapp-link"][0]; ?>" target="_blank"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_INVERTIR"]["btn-whatssapp"][0]; ?>" class="icon-social" ></a>
        </div>
    </div>
</div>

