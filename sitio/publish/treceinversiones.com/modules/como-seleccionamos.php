
<style type="text/css">
    /* BOX */
    .analisis{
        /* box-shadow: rgba(0, 0, 0, 0.18) 0px 2px 4px; */
        background-color: #ebebeb;
        border-radius: 80px;
        width:360px;
        padding: 45px 35px ;
        margin: 50px 0;
    }
    .analisis-space{
        display: flex;
        justify-content: space-around !important;
    }
    .containter-analisis{
        /* background-color:red;  */
        width: 100% !important;
        padding-left: 10% !important; 
        padding-right: 10% !important;
    }
    .opcion-carru{
        display:flex;
        justify-content: flex-start; 
        padding-left:100px;
    }
    .boton-regis{
        width:270px;
        border-radius: 80px !important;
    }
    .img-behind{
        position:absolute;
        margin-left: -100px;
        margin-top:-150px;
        opacity: .8;
        /* z-index: -1; */
    }
    .name-p{
        /* background-color: red; */
        position:absolute;
        margin-left: 100px;
        margin-top:158px;
        text-align: right;
    }
    .container-como-seleccionamos{
        padding:20%;
    }
    .container-como-seleccionamos p{
        line-height: 1.8 !important;
        font-size: 14px;
        color:black;
        padding-left:50px;
        font-weight: 300;
        font-family: "Roboto", sans-serif;
    }
    .container-como-seleccionamos h2{
        line-height: 1.8;
        text-align: justify;
        font-size: 16px;
        font-weight: 300;
        font-family: "Poppins", sans-serif;
    }
    .container-como-seleccionamos h1{
        padding-bottom:34px;
        color:white;
        font-weight: bolder;
        font-size: 44px;
    }
    .cont-analisis{
        /* line-height: 2.1 !important; */
        font-size: 16px;
        /* color:#455b64; */
        color:black;
        font-weight: 300;
        /* font-family: "Roboto", sans-serif;    */
    }
    .titulo-analisis{
        margin: 15px 0px 25px;
        color: black;
        /* font-size: 30px; */
        font-weight: bold !important;
        /* letter-spacing: 1px;
        font-family: "Roboto", Sans-serif; */
    }

    .titulo-como-seleccionamos{
        margin-bottom:20px;
        color:#b1964d;
        font-size: 30px;
        line-height: 1em;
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
        margin-bottom: 4%;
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
        width:90px;
        height:90px;
        padding-top: 20px;
        padding-left: 8px;
        line-height: 20px;
        border: 6px solid #fff;
        border-radius: 50%;
        color:#f5f5f5;
        text-align:center;
        text-decoration:none;
        background-color: rgba(0,0,0,0.0);
        font-size:20px;
        font-weight:bold;
        transition: all 0.3s ease;
    }
    .round-button:hover {
        background-color: rgba(0,0,0,0.0);
        box-shadow: 0px 0px 10px rgba(0,0,0,0.0);
        text-shadow: 0px 0px 10px rgba(0,0,0,0.0);
    }
    .reproductor-como-seleccionamos{
        width: 100%;
        height: 100%;
        background-color: rgb(0,0,0,0.0);
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .reproductor-como-seleccionamos:hover{
        background-color: rgba(60, 59, 98, 0.44);
    }
    @media all and (max-width: 450px) {
  .row2 {
    flex-direction: column;
  }
  .row2 .column1 {
    width: 100%;
    order: 1;
  }
  .row2 .column2 {
    width: 100%;
    order: 2;
  }
    .row2 .column3 {
    width: 100%;
    order: 3;
  }
  .row3 {
    flex-direction: column;
  }
  .row3 .columnI {
    width: 100%;
    order: 1;
  }
  .row3 .columnII {
    width: 100%;
    order: 2;
  }
  .analisis{
    padding: 0 px;
    margin: 10px;
    margin-left:15px;
    width: auto !important;
    height: 290px;
  }
  .analisis-space{
    display: flex;
    justify-content:center;
  }
  .new-container{
    width: auto  !important;
  }
  .cont-cont .text-inf .div-texy-p{
    width: auto !important;
    display: flex;
    justify-content:center;
  }
  .cont-cont .text-inf .text-p{
    max-width:275px !important;
    font-size: 15px !important;
  }
  .cont-cont .img-p{
    display:none !important;
  }
  .cont-cont .name-per{
    display:none !important;
  }
}
    .cont-banner-prin{
        line-height: 1.5 !important;
        font-size: 22px !important;
    }
    .cont-banner-check{
        font-size: 22px !important;
        line-height: 1.3 !important;
        padding-left: 20px !important;
    }
    .container-analisis-large{
        padding:10% 14% 10% 15% !important;
    }
    .container-analisis-large p{
        font-size: 22px !important;
        line-height: 28px !important;
        color: black;
        padding-left:80px;
    }
    /* ------------ MOSTRAR DE MANERA CORRECTA LOS CARD ---------------- */
    @media only screen and (max-width: 1200px) {
        .titulo-como-seleccionamos{font-size: 35px;}
        .text-author{display: none;}
        .container-analisis-large p{
          font-weight: 300;
          font-size: 16px !important;
          line-height: 19px !important;
          padding-left: 30px;
    }
    }
    @media only screen and (max-width: 900px) {
        .titulo-como-seleccionamos{ font-size: 30px;}
    }
    @media only screen and (max-width: 800px) {
      .row3 { flex-direction: column;}
    }
    @media only screen and (max-width: 770px) {
      .titulo-como-seleccionamos{ font-size: 25px;}
      .container-analisis-large p{ padding-left: 15px;}
    }
    @media only screen and (max-width: 670px) {
      .titulo-como-seleccionamos{ font-size: 20px;}
    }
/* Estilos del banner final, los moví para que no esten a mitad del código. */

    .banner-final {
        display:flex; 
        background-color: #b1964d; 
        justify-content: center; 
        align-items:center; 
        height:520px;
    }

    @media only screen and (min-width: 1900px) {
        .banner-final {
            justify-content: center;
        }
    }

    .banner-final .bf-img {
        opacity: 0.8; 
        height: 350px; 
        position: relative; 
        bottom: -59px; 
        left: -156px;
    }

    @media only screen and (min-width: 1900px) {
        .banner-final .bf-img {
            left: -47px;
        }
    }

    .banner-final .bf-img-legend {
        text-align: right;
        position: relative;
        bottom: -216px;
        left: -89px;
    }

    @media only screen and (min-width: 1900px) {
        .banner-final .bf-img-legend {
            left: 0px;
        }
    }

</style>

<div class="container-fluid" style="margin-top: 10vh !important;">
    <div class="row">
        <div class="col-sm-4" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["COMO_SELECCIONAMOS"]["miniatura-video"][0]; ?>); background-size: cover; padding: 0px;">
           
        </div>
        <div class="col-sm-8 container-como-seleccionamos" style="background-color:#B1964D; padding:0px">
            <div style="padding: 22% 10% 22% 10%;">
                <h3 class="poppins-regular" style="color:black"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["titulo-banner-p-1"][0]; ?></h3>
                <h1 class="poppins-medium"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["titulo-banner-p-2-p"][0]; ?></h1>
                <h2 class="poppins-regular" style="color: #ffffff; padding-left: 20px;"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-banner-p-1"][0]; ?></h2>
                <br>
                <span class="opcion-carru">
                    <img src="<?=$ref_rel;?>assets/images/checkmark-white.png" alt="" style="widht: 30px; height: 30px;">
                    <h2 class="poppins-regular-p cont-banner-check" style="color: #ffffff;"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-banner-p-2"][0]; ?></h2>  
                </span>
                <!-- <h2 style="color: #ffffff; padding-left: 100px;">[*]<?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-banner-p-2"][0]; ?></h2> -->
            </div>
        </div>
    </div>
</div>
<div class="container"></div>
    <div class="containter-analisis">
        <div class="row row2 analisis-space text-center justify-content-around">
            <div class="column1 analisis">
                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_SELECCIONAMOS"]["img-carac-1"][0]; ?>" height="60" width="60">
                <h4 class="titulo-analisis poppins-medium spaceh4"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["titulo-carac-1"][0]; ?></h4>
                <p class="cont-analisis poppins-regular"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-carac-1"][0]; ?></p>
            </div>
            <div class="column2 analisis">
                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_SELECCIONAMOS"]["img-carac-2"][0]; ?>" height="60" width="60">
                <h4 class="titulo-analisis poppins-medium spaceh4"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["titulo-carac-2"][0]; ?></h4>
                <p class="cont-analisis poppins-regular"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-carac-2"][0]; ?></p>
            </div>
            <div class="column3 analisis">
                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_SELECCIONAMOS"]["img-carac-3"][0]; ?>" height="60" width="60">
                <h4 class="titulo-analisis poppins-medium spaceh4"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["titulo-carac-3"][0]; ?></h4>
                <p class="cont-analisis poppins-regular"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-carac-3"][0]; ?></p>
            </div>
        </div> 
    </div>
</div>

<!-- <div class="container">
    <hr style="border-top: 1px solid black; margin-bottom: 30px">
</div> -->

<section>
<div class="container-fluid">
    <div class="row row3 row-como-seleccionamos">
        <div class="col justify-content-around">
            <div class="row justify-content-end">
                <div class="col-sm-10 col-como-seleccionamos columnI">
                    <div class="container-analisis-large">
                        <h6 class="titulo-como-seleccionamos poppins-medium"><b><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["titulo-banner-1"][0]; ?></b></h6>
                        <p class="poppins-regular"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-banner-1-1"][0]; ?></p>
                        <br>
                        <p class="poppins-regular"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-banner-1-2"][0]; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col align-items-center justify-content-center columnII" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["COMO_SELECCIONAMOS"]["img-banner-1"][0]; ?>); background-size:cover;">
        </div> 
    </div>

    <div class="row row3 row-como-seleccionamos">
        <div class="col order-last">
            <div class="row justify-content-start">
                <div class="col-sm-10 col-como-seleccionamos columnI">
                    <div class="container-analisis-large">
                        <h6 class="titulo-como-seleccionamos poppins-medium"><b><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["titulo-banner-2"][0]; ?></b></h6>
                        <!-- <hr class="solid col-1 separador-como-seleccionamos"> -->
                        <p class="poppins-regular"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-banner-2-1"][0]; ?></p>
                        <br>
                        <p class="poppins-regular"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-banner-2-2"][0]; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col align-items-center justify-content-center columnII" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["COMO_SELECCIONAMOS"]["img-banner-2"][0]; ?>); background-size:cover;">
        </div> 
    </div>

    <div class="row row3 row-como-seleccionamos">
        <div class="col">
            <div class="row justify-content-end">
                <div class="col-sm-10 col-como-seleccionamos columnI">
                    <div class="container-analisis-large">
                        <h6 class="titulo-como-seleccionamos poppins-medium"><b><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["titulo-banner-3"][0]; ?></b></h6>
                        <!-- <hr class="solid col-1 separador-como-seleccionamos"> -->
                        <p class="poppins-regular"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-banner-3-1"][0]; ?></p>
                        <p class="poppins-regular"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-banner-3-2"][0]; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col align-items-center justify-content-center columnII" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["COMO_SELECCIONAMOS"]["img-banner-3"][0]; ?>); background-size:cover;">
        </div> 
    </div>
</section>

<!-- <div class="container">
    <hr style="border-top: 1px solid black; margin-bottom: 25px; margin-top: 45px">
</div> -->
<div class="new-container">
    <div class="cont-cont banner-final">
        <div class="justify-content-center text-inf bf-text">
            <div class="text-center div-texy-p" style="width:950px">
                <p class="text-p poppins-medium" style="font-size: 40px; font-weight: 100;line-height: 1.3em; color:white; text-align: start;">
                    <i style="color: #000000CC;position: relative; font-size: 150px; top: 58px; left: -38px; z-index: 0;" class="flaticon-left-quotes-sign"></i>    
                    <span style="position: relative; z-index: 99;"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["texto-info-1"][0]; ?><b style="color:black"> <?php echo $SECCIONES["COMO_SELECCIONAMOS"]["texto-info-2-part"][0]; ?></b></span>
                    <i style="color: #ffffff;transform: rotate(180deg);font-size: 45px; position: relative; left: 236px; bottom: 50px; z-index: 0;" class="flaticon-left-quotes-sign"></i>
                </p>
            </div>
            <div class="col d-flex justify-content-center text-center columnI" style="margin-top:-15px">
                <div class="boton-regis">
                    <a href="./formulario" style="background-color: white; color: black; border-radius: 10px; padding: 12px 24px;font-weight: bold;" class="col-6 poppins-btn"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["boton-info-izq"][0]; ?></a>
                </div>
            </div> 
        </div>
        <div class="img-p" style="position:absolute; left: 1310px;">
            <img class="bf-img" style="width: 300px; height: auto;" src="<?php echo $global_public_repo . '/' . $SECCIONES["COMO_SELECCIONAMOS"]["img-info"][0]; ?>">
        </div>

        <div class="text-author" style="position: absolute; left: 84%; margin-top: 24%; text-align: right;">
            <h1 class="poppins-light" style="color:white; font-size:24px;"><b><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["encab-info"][0]; ?></b></h1>
            <p class="poppins-light" style="font-size:14px; font-weight:300; color:white;"><?php echo $SECCIONES["COMO_SELECCIONAMOS"]["desc-info"][0]; ?></p>
        </div>
    </div>
</div>
</div>