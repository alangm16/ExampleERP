<?php
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true") {
    echo '<script> let logged = true;</script>';
    echo '<script> const email = "'.$_SESSION["usuario"].'";</script>';
} else {
    echo '<script> let logged = false;</script>';
}
?>
<div class="rbt-slider-main-wrapper position-relative" id="vue-course">
        <!-- Start Banner Area  -->
        <div class="swiper rbt-banner-activation rbt-slider-animation rbt-arrow-between">
            <div class="swiper-wrapper">
                <!-- Start Single Banner  -->
                <div class="swiper-slide">
                    <div style="margin-top:0;" class="rbt-banner-area rbt-banner-6 variation-03 bg_image bg_image--17" data-gradient-overlay="5">
                        <div class="wrapper w-100">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-lg-12">
                                        <div class="inner text-center">
                                        <!-- <form> -->
                                            <h1 style="color: #F89D35;">Envío de correo para</h1>
                                            <h1 style="color: #F89D35;">reestablecer contraseña</h1>
                                            <input class="formInput mt-5" type="text" placeholder="Correo electrónico" id="input-email" v-model="correo" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                                            <div class="boton">
                                                <button class="bottom4" style="width: 360px; color: white" @click="verificar()">Envío de Correo</button>
                                            </div>
                                        <!-- </form> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Single Banner  -->


            </div>

            <div class="rbt-swiper-arrow rbt-arrow-left">
                <div class="custom-overfolow">
                    <i class="rbt-icon feather-arrow-left"></i>
                    <i class="rbt-icon-top feather-arrow-left"></i>
                </div>
            </div>

            <div class="rbt-swiper-arrow rbt-arrow-right">
                <div class="custom-overfolow">
                    <i class="rbt-icon feather-arrow-right"></i>
                    <i class="rbt-icon-top feather-arrow-right"></i>
                </div>
            </div>

        </div>

        <div class="swiper rbt-swiper-thumb rbtmySwiperThumb">
            
        </div>
        <!-- End Banner Area  -->
    </div>