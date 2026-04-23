<?php


      // error_reporting(E_ALL);
      // ini_set("display_errors",1);

      $token="b632a7c2ae4c74bd1cb4e9e145dd13d5";

      $POPUP = get_popup($token);


    $PRODUCTOS_DESTACADOS = $SECCIONES["INICIO"]["productos-producto"];

    for($i=0; $i < count($PRODUCTOS_DESTACADOS); $i++){
        $PRODUCTOS_DICT[$i] = get_ecommerce_producto($token, $PRODUCTOS_DESTACADOS[$i]);
    }
?>

<style>
    .equal {
      display: flex;
      display: -webkit-flex;
      flex-wrap: wrap;
      align-items:stretch;
      /* min-width: 950px; */


    } /*
    .modal-lg{
        max-width: 100px;
    }
*/
    .modal-mask {
    position:absolute;
    z-index: 99998;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    display: table;
    transition: opacity 0.3s ease;
    }
    @media (max-width: 920px) {
        .equal {
      display: flex;
      display: -webkit-flex;
      flex-wrap: wrap;
      align-items:stretch;


    }
    h4,p{
        font-size: 16px;

    }
  
    }


    .modal-wrapper {
    display: table-cell;
    vertical-align:center;
    }

    /* .modal-container {
    width: 300px;
    margin: 0px auto;
    padding: 20px 80px;
    background-color: #fff;
    border-radius: 3px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
    transition: all 0.3s ease;
    font-family:inherit;
    font-weight: inherit;
    font-style: inherit;
    font-size: inherit;
    } */

    .modal-header h4 {
    text-align: center;
    color: rgb(0,0,0);
    font-weight: normal;
    border-radius: 100px;

    }

    .modal-body {
        display: flex;
        justify-content: center;
        text-align: center;
        margin: 15px 0;
        font-size: inherit;
        color: rgb(255,255,255);

    }
    .modal-footer{
        display: flex;
        justify-content: center;
    }
    .modal-default-button {
    width: 90%;
    align-items: center;
    }
    .enlace {
    display:inline;
    border:0;
    padding: 10px;
    margin:10px;
    text-decoration:underline;
    background:#c21825;
    color:#FFFF;
    font-family: "Afacad Flux";
    font-size: 1em;
    line-height:1em;
    text-decoration: none;
    border-radius: 3px;
    }

    /*
    * The following styles are auto-applied to elements with
    * transition="modal" when their visibility is toggled
    * by Vue.js.
    *
    * You can easily play with the modal transition by editing
    * these styles.
    */
    .popup {
        position: fixed;
    z-index: 100;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    }

    .popup-content {
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    text-align: center;
    max-width: 400px;
    margin: 20px;
    }

    .closePopUp {
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 24px;
    cursor: pointer;
    }

.close-button {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 20px;
    cursor: pointer;
}
    .modal-enter {
    opacity: 0;
    }
    .modal-leave-active {
    opacity: 0;
    }

    .modal-enter .modal-container,
    .modal-leave-active .modal-container {
    -webkit-transform: scale(1.1);
    transform: scale(1.1);
    }
    .sale_section {
        position: relative;
        background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["experiencia-imagen"][0]; ?>);
        background-size: cover;
        background-position: center;
    }

    .sale_section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.35); /* Capa negra con 35% de opacidad */
        z-index: 1;
    }

    .content_wrap {
        position: relative;
        z-index: 2; /* Coloca el contenido por encima de la capa semi-transparente */
    }
    
</style>

<body class="home-page page body_style_wide body_filled article_style_stretch scheme_dark top_panel_show top_panel_over sidebar_hide" style="
    overflow-x: hidden;
">
        <!-- Body Wrap -->
        <div class="body_wrap" >

        <?php require "./header.php"; ?>

            <!-- Page Wrap -->
            <div class="page_wrap" id="vue-content" v-cloak >
                
                <!-- Revolution Slider -->
                <section>
                    <div id="rev_slider_5_1_wrapper" class="rev_slider_wrapper fullwidthbanner-container">
                        
                        <!-- START REVOLUTION SLIDER fullwidth mode -->
                        <div id="rev_slider_5_1"  data-version="5.2.6" >
                            <ul>
                                <!-- SLIDE  -->
                                <li data-index="rs-9" data-transition="fade" data-slotamount="default" data-hideafterloop="0" data-hideslideonmobile="off" data-easein="default" data-easeout="default" data-masterspeed="300" data-thumb="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["encabezado-imagen-1"][0]; ?>" data-rotate="0" data-saveperformance="off" data-title="Slide" data-param1="" data-param2="" data-param3="" data-param4="" data-param5="" data-param6="" data-param7="" data-param8="" data-param9="" data-param10="" data-description="" style="color: #D8BE88">
                                    <!-- MAIN IMAGE -->
                                    <img src="<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["encabezado-imagen-1"][0]; ?>" alt="" title="slider2_bg1.jpg" width="1900" height="965" data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat" class="rev-slidebg" data-no-retina="">
                                    <!-- LAYERS -->
                                    <!-- LAYER NR. 1 -->
                                    <div class="tp-caption Golf1" id="slide-3-layer-1" data-x="center" data-hoffset="1" data-y="326" data-width="['auto']" data-height="['auto']" data-start="50" data-splitin="none" data-splitout="none" data-responsive_offset="on"><span style="color: #D8BE88 "><?php echo $SECCIONES["INICIO"]["encabezado-titulo-1"][0]; ?></span></div>                                    <!-- LAYER NR. 2 -->
                                    <!-- LAYER NR. 3 -->
                                    <!-- LAYER NR. 4 -->
                                    <div class="tp-caption Golf1 tp-resizeme" id="slide-3-layer-4" data-x="center" data-hoffset="" data-y="center" data-voffset="-178" data-width="['auto']" data-height="['auto']" data-visibility="['on','on','on','on']" data-transform_idle="o:1;" data-transform_in="y:-50px;opacity:0;s:1200;e:Power2.easeInOut;" data-transform_out="opacity:0;s:300;" data-start="2400" data-splitin="none" data-splitout="none" data-responsive_offset="on" style="color: #D8BE88 "><?php echo $SECCIONES["INICIO"]["encabezado-texto-1"][0]; ?></div>
                                    <!-- LAYER NR. 5 -->
                                    <div class="tp-caption " id="slide-3-layer-5" data-x="center" data-hoffset="" data-y="436" data-width="['450']" data-height="['auto']" data-visibility="['on','on','on','off']" data-start="50" data-splitin="none" data-splitout="none" data-responsive_offset="on" style="color: #D8BE88 "><?php echo $SECCIONES["INICIO"]["encabezado-contenido-1"][0]; ?> </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- END REVOLUTION SLIDER -->
                </section>
                
                    <!-- MODAL -->
                    <div>

                    <div v-if="showPopup"  class="popup">
                        <div class="popup-content">
                            <button 
                                type="button" 
                                @click="closePopup" 
                                class="close" 
                                data-dismiss="modal" 
                                style="display:flex;font-size: 25px; opacity: .7;border-radius:0%; padding: 4px 10px; margin-left:auto;border-top-right-radius: 4px;">
                                &times;
                            </button>
                            <div v-if="mensajeHorarioEspecial" 
                                v-html="mensajeHorarioEspecial" 
                                style="text-align: center; font-size: 30px; color: #232323; line-height: 40px; font-weight: 700; padding: 5px 20px 27px 20px;">
                            </div>
                        </div>
                    </div>
                
                        <modal v-if="showModal" @close="showModal = false">


                            <!-- <h4 slot="header">Nuestro horario de atención</h4> -->
                        </modal>
                        <script type="text/x-template" id="modal-template">
                            <transition name="modal">

                                <div class="modal-mask">
                                    <div class="modal-wrapper">
                                        <div class="modal-container">
                                        <!-- <button type="button" @click="$emit('close')" style="display:flex;font-size: 20px; opacity: 1;border-radius:0%; padding: 5px 5px; margin-left:355px">&times;</button> -->

                                            <div class="modal-header">
                                                <slot name="header">

                                                </slot>
                                            </div>

                                            <div class="modal-body">
                                                <!-- <div>
                                                <div>Martes-Miercoles de 9:00-19:00</div>
                                                <div>Jueves-Viernes de 7:00-20:00</div>
                                                <div>Sabado-Domingo de 7:00-15:00</div>
                                                </div>  -->
                                                <div class="modal fade in" id="modal-popup" tabindex="-1" role="dialog" >
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content col-1 ">
                                                        <div class="modal-body" >
                                                            <div class="container-fluid">
                                                                <div class="row equal">
                                                                    <div class="" style="padding: 0px 0px;border-top-right-radius: 4px;border-bottom-right-radius: 4px; background-image:linear-gradient(195deg, rgba(255,255,255,0.99) 100%, rgba(255,255,255,0.99) 100%)">
                                                                        <button type="button" @click="$emit('close')" class="close" data-dismiss="modal" style="display:flex;font-size: 20px; opacity: .7;border-radius:0%; padding: 5px 10px; margin-left:auto;border-top-right-radius: 4px; background-color: #C55751; color: #D8BE88">&times;</button>
                                                                        <h2 style="text-align: center; font-size: 35px; color: #232323; line-height: 50px; font-weight: 600; margin-top: 0px;"><?php echo $POPUP["TITULO"]?></h2>
                                                                        <h4 style="text-align: center; font-size: 30px; color: #232323; line-height: 45px; margin-top: 20px;margin-right: 10px;margin-left: 10px;"><?php echo $POPUP["SUBTITULO"]?></h4>
                                                                        <p style="text-align: center; font-size: 17px; color: #232323;  margin-top: -15px;margin-left: 10px;margin-right: 10px;"><?php echo substr($POPUP["TEXTO"],0,30)?></p><!--El primer numero significa al posición dónde empieza el texto(dedtro del array) y el segundo cúantos espacios avanza-->
                                                                        <p style="text-align: center; font-size: 17px; color: #232323;  margin-top: -15px;margin-left: 10px;margin-right: 10px;"><?php echo substr($POPUP["TEXTO"],30,31)?></p>
                                                                        <!-- <p style="text-align: center; font-size: 17px; color: #232323;  margin-top: -15px;margin-left: 10px;margin-right: 10px;"><?php echo substr($POPUP["TEXTO"],61,31)?></p> -->
                                                                        <p style="text-align: center; font-size: 17px; color: #232323; margin-top: -15px; margin-left: 10px; margin-right: 10px; font-weight: 600;">Reserva una hora antes del cierre de nuestras instalaciones</p>



                                                                        <div style="text-align: center; margin: 30px 0px">
                                                                            <?php if ($POPUP["BOTON_TEXTO"] != ""): ?>
                                                                                <a href="<?php echo $POPUP["BOTON_LINK"]?>" class="btn btn-success enlace theme-btn btn-style-one" style="background-color: #C55751; color: #D8BE88 " ><?php echo $POPUP["BOTON_TEXTO"]?></a>
                                                                            <?php endif ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>


                                             </div><!--

                                            <div class="modal-footer">
                                                <slot name="footer">
                                                    <button class="modal-default-button" @click="$emit('close')">
                                                    Entendido
                                                    </button>
                                                </slot>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </transition>
                        </script>
                    </div>

                <!-- END MODAL -->
                <!-- /Revolution Slider -->
                <!-- Page Content Wrap -->
                <div class="page_content_wrap page_paddings_no">
                    <!-- Content -->
                    <div class="content">
                        <article class="post_item post_item_single page">
                            <section class="post_content" style="background-color: #014B46">
                                <!-- Greeting section -->
                                <div class="sc_section greeting_section margin_top_huge margin_bottom_huge" style="background-color: #014B46 ">
                                    <div class="content_wrap greeting_section_bg" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["bienvenida-imagen"][0]; ?>);">
                                        <div class="sc_section_inner">
                                            <div class="sc_section_overlay">
                                                <div class="sc_section_content padding_on">
                                                    <div class="sc_section_content_wrap">
                                                        <div class="columns_wrap sc_columns columns_nofluid no_margins sc_columns_count_2">
                                                            <!-- Greeting column 1 -->
                                                            <div class="column-1_2 sc_column_item sc_column_item_1 odd first" ></div><!-- /Greeting column 1 --><!-- Greeting column 2 --><div class="column-1_2 sc_column_item sc_column_item_2 custom_shadow1 text_align_center even">
                                                            <div class="sc_column_item_inner template_dark_bg">
                                                                <h2 class="sc_title sc_title_regular  inverse_text" style="text-align: center"><?php echo $SECCIONES["INICIO"]["bienvenida-titulo"][0]; ?></h2>
                                                                <h6 class="sc_title sc_title_regular sc_align_center custom_subtitle template_accent_2 margin_top_null margin_bottom_medium text_align_center"><?php echo $SECCIONES["INICIO"]["bienvenida-subtitulo"][0]; ?></h6>
                                                                <div class="margin_top_tiny- margin_bottom_15_imp padding_left_8_per_imp padding_right_8_per_imp">
                                                                    <p class="text_light">
                                                                        <?php echo $SECCIONES["INICIO"]["bienvenida-descripcion"][0]; ?>
                                                                    </p>
                                                                </div>
                                                                <figure class="sc_image sc_image_shape_square margin_top_small margin_bottom_medium">

                                                                </figure>
                                                            </div>
                                                        </div>
                                                            <!-- /Greeting column 2 -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Greeting section -->
                                <!-- Field Review section -->
                                <div class="sc_content custom_slider_1 alter_dark_bg" style="margin-bottom: 17.6px;">
                                    <div class="content_wrap">
                                        <div class="columns_wrap sc_columns columns_nofluid sc_columns_count_2">
                                            <!-- Features -->
                                            <div class="column-1_2 sc_column_item sc_column_item_1 odd first" style="background-color: #01302D;padding-inline: 40px;padding-bottom: 20px;height:500px; padding-top: 40px">
                                                <h2 class="sc_title sc_title_regular margin_bottom_null"><?php echo $SECCIONES["INICIO"]["caracteristicas-titulo"][0]; ?></h2>
                                                <p class="text_uppercase margin_bottom_25_imp padding_right_5_per_imp c-light">
                                                    <?php echo $SECCIONES["INICIO"]["caracteristicas-contenido"][0]; ?>
                                                </p>
                                                <ul class="sc_list sc_list_style_iconed margin_top_null margin_bottom_tiny- c-light">
                                                    <li class="sc_list_item odd first" title="No daily water usage">
                                                        <span class="sc_list_icon icon-check93"></span><?php echo $SECCIONES["INICIO"]["caracteristicas-item-1"][0]; ?>
                                                    </li>
                                                    <li class="sc_list_item even" title="Not affected by freezing weather">
                                                        <span class="sc_list_icon icon-check93"></span><?php echo $SECCIONES["INICIO"]["caracteristicas-item-2"][0]; ?>
                                                    </li>
                                                    <li class="sc_list_item odd" title="3 Distinct tennis court surface speed-of-play options">
                                                        <span class="sc_list_icon icon-check93"></span><?php echo $SECCIONES["INICIO"]["caracteristicas-item-3"][0]; ?>
                                                    </li>
                                                    <li class="sc_list_item even" title="Adjustable court speeds that are great for serves">
                                                        <span class="sc_list_icon icon-check93"></span><?php echo $SECCIONES["INICIO"]["caracteristicas-item-4"][0]; ?>
                                                    </li>
                                                </ul>
                                                <a href="./reservaciones" class="sc_button sc_button_square sc_button_style_filled sc_button_size_medium sc_button_style_2 margin_top_large" style="background-color: #C55751; color: #D8BE88"><?php echo $SECCIONES["INICIO"]["encabezado-boton-2"][0]; ?></a>
                                            </div><!-- /Features --><!-- Slider --><div class="column-1_2 sc_column_item sc_column_item_2 even text_align_center">
                                            <div class="sc_column_item_inner field_review_slider_pattern" style="background-color: #014B46">
                                                <div id="sc_slider_1" class="sc_slider sc_slider_swiper swiper-slider-container sc_slider_height_fixed sc_slider_nocontrols sc_slider_pagination sc_slider_bg width_100per border_none_imp" data-old-height="500px" data-interval="8974">
                                                    <div class="slides swiper-wrapper">
                                                        <div class="swiper-slide field_review_slider_slide1" data-style="width:100%;height:500px;" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["caracteristicas-imagen-1"][0]; ?>);"></div>
                                                        <div class="swiper-slide field_review_slider_slide2" data-style="width:100%;height:500px;" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["caracteristicas-imagen-2"][0]; ?>);"></div>
                                                        <div class="swiper-slide field_review_slider_slide3" data-style="width:100%;height:500px;" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["caracteristicas-imagen-3"][0]; ?>);"></div>
                                                        <div class="swiper-slide field_review_slider_slide4" data-style="width:100%;height:500px;" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["caracteristicas-imagen-4"][0]; ?>);"></div>
                                                    </div>
                                                    <div class="sc_slider_pagination_wrap"></div>
                                                </div>
                                            </div>
                                        </div>
                                            <!-- /Slider -->
                                        </div>
                                    </div>
                                </div>
                                <!-- /Field Review section disabled -->
                                <div class="sc_section alter_light_bg padding_top_80_imp padding_bottom_60_imp" style="display:none;">
                                    <div class="sc_section_inner">
                                        <div class="sc_section_content_wrap">
                                            <div class="content_wrap">
                                                <div id="sc_form_2_wrap" class="sc_form_wrap">
                                                    <div id="sc_form_2" class="sc_form sc_form_style_form_1 aligncenter contact_form_custom_1">
                                                        <h2 class="sc_form_title">¡Suscríbete!</h2>
                                                        <div class="sc_form_descr sc_item_descr">Mantente al dia con las ofertas y noticias directo en tu correo electronico. ¡Es gratis!</div>
                                                        <form id="sc_form_2_form" data-formtype="form_1" method="post" action="include/sendmail.php">
                                                            <div class="sc_form_item sc_form_message label_over">
                                                                <input style="width: 200px;" type="email" placeholder="Correo Electronico" id="input_email">
                                                                <div class="sc_form_item sc_form_button">
                                                                    <button onclick="buttonSuscribete()">Suscribirse</button>
                                                                </div>
                                                            </div>
                                                            <div id="alert_email" style=""></div>
                                                            <div class="result sc_infobox"></div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Membership section disabled-->
                                <div class="sc_section margin_top_huge margin_bottom_huge" style="display:none;">
                                    <div class="content_wrap">
                                        <div class="sc_section_inner">
                                            <div class="sc_section_content_wrap">
                                                <h2 class="sc_title sc_title_regular sc_align_center margin_top_null margin_bottom_null text_align_center"><?php echo $SECCIONES["INICIO"]["membresias-titulo"][0]."jfjfjf"; ?></h2>
                                                <p class="text_align_center custom_subtitle template_accent_1 margin_bottom_50_imp"><?php echo $SECCIONES["INICIO"]["membresias-subtitulo"][0]; ?></p>
                                                <div class="columns_wrap sc_columns columns_nofluid sc_columns_count_4 margin_bottom_huge">
                                                    <!-- Price block -->
                                                    <div class="column-1_4 sc_column_item sc_column_item_1 odd first">
                                                        <div class="sc_price_block sc_price_block_style_1">
                                                            <div class="sc_price_block_title">
                                                                <span><?php echo $SECCIONES["INICIO"]["membresias-nombre-1"][0]; ?></span>
                                                            </div>
                                                            <div class="sc_price_block_money">
                                                                <div class="sc_price">
                                                                    <span class="sc_price_currency">$</span>
                                                                    <span class="sc_price_money"><?php echo $SECCIONES["INICIO"]["membresias-precio-1"][0]; ?></span>
                                                                    <span class="sc_price_period"><?php echo $SECCIONES["INICIO"]["membresias-periodo-1"][0]; ?></span>
                                                                </div>
                                                            </div>
                                                            <div class="sc_price_block_description"><?php echo $SECCIONES["INICIO"]["membresias-descripcion-1"][0]; ?></div>
                                                            <div class="sc_price_block_link">
                                                                <a href="<?php echo json_decode($SECCIONES["INICIO"]["membresias-boton-1"][0], true)["link"]; ?>" class="sc_button sc_button_square sc_button_style_filled sc_button_size_medium"><?php echo json_decode($SECCIONES["INICIO"]["membresias-boton-1"][0], true)["texto"]; ?></a>
                                                            </div>
                                                        </div>
                                                    </div><!-- /Price block --><!-- Price block --><div class="column-1_4 sc_column_item sc_column_item_2 even">
                                                    <div class="sc_price_block sc_price_block_style_1">
                                                        <div class="sc_price_block_title">
                                                            <span><?php echo $SECCIONES["INICIO"]["membresias-nombre-2"][0]; ?></span>
                                                        </div>
                                                        <div class="sc_price_block_money">
                                                            <div class="sc_price">
                                                                <span class="sc_price_currency">$</span>
                                                                <span class="sc_price_money"><?php echo $SECCIONES["INICIO"]["membresias-precio-2"][0]; ?></span>
                                                                <span class="sc_price_period"><?php echo $SECCIONES["INICIO"]["membresias-periodo-2"][0]; ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="sc_price_block_description"><?php echo $SECCIONES["INICIO"]["membresias-descripcion-2"][0]; ?></div>
                                                        <div class="sc_price_block_link">
                                                            <a href="<?php echo json_decode($SECCIONES["INICIO"]["membresias-boton-2"][0], true)["link"]; ?>" class="sc_button sc_button_square sc_button_style_filled sc_button_size_medium"><?php echo json_decode($SECCIONES["INICIO"]["membresias-boton-2"][0], true)["texto"]; ?></a>
                                                        </div>
                                                    </div>
                                                </div><!-- /Price block --><!-- Price block --><div class="column-1_4 sc_column_item sc_column_item_3 odd">
                                                    <div class="sc_price_block sc_price_block_style_1">
                                                        <div class="sc_price_block_title">
                                                            <span><?php echo $SECCIONES["INICIO"]["membresias-nombre-3"][0]; ?></span>
                                                        </div>
                                                        <div class="sc_price_block_money">
                                                            <div class="sc_price">
                                                                <span class="sc_price_currency">$</span>
                                                                <span class="sc_price_money"><?php echo $SECCIONES["INICIO"]["membresias-precio-3"][0]; ?></span>
                                                                <span class="sc_price_period"><?php echo $SECCIONES["INICIO"]["membresias-periodo-3"][0]; ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="sc_price_block_description"><?php echo $SECCIONES["INICIO"]["membresias-descripcion-3"][0]; ?></div>
                                                        <div class="sc_price_block_link">
                                                            <a href="<?php echo json_decode($SECCIONES["INICIO"]["membresias-boton-3"][0], true)["link"]; ?>" class="sc_button sc_button_square sc_button_style_filled sc_button_size_medium"><?php echo json_decode($SECCIONES["INICIO"]["membresias-boton-3"][0], true)["texto"]; ?></a>
                                                        </div>
                                                    </div>
                                                </div><!-- /Price block --><!-- Price block --><div class="column-1_4 sc_column_item sc_column_item_4 even">
                                                    <div class="sc_price_block sc_price_block_style_1">
                                                        <div class="sc_price_block_title">
                                                            <span><?php echo $SECCIONES["INICIO"]["membresias-nombre-4"][0]; ?></span>
                                                        </div>
                                                        <div class="sc_price_block_money">
                                                            <div class="sc_price">
                                                                <span class="sc_price_currency">$</span>
                                                                <span class="sc_price_money"><?php echo $SECCIONES["INICIO"]["membresias-precio-4"][0]; ?></span>
                                                                <span class="sc_price_period"><?php echo $SECCIONES["INICIO"]["membresias-periodo-4"][0]; ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="sc_price_block_description"><?php echo $SECCIONES["INICIO"]["membresias-descripcion-4"][0]; ?></div>
                                                        <div class="sc_price_block_link">
                                                            <a href="<?php echo json_decode($SECCIONES["INICIO"]["membresias-boton-4"][0], true)["link"]; ?>" class="sc_button sc_button_square sc_button_style_filled sc_button_size_medium"><?php echo json_decode($SECCIONES["INICIO"]["membresias-boton-4"][0], true)["texto"]; ?></a>
                                                        </div>
                                                    </div>
                                                </div>
                                                </div>
                                                <!-- /Price block -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Membership section -->
                                <!-- Sale section -->
                                <div class="sc_section sale_section" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["experiencia-imagen"][0]; ?>);">
                                    <div class="content_wrap">
                                        <div class="sc_section_inner">
                                            <div class="sc_section_content_wrap">
                                                <div class="columns_wrap sc_columns columns_nofluid sc_columns_count_2 margin_top_large margin_bottom_huge">
                                                    <div class="column-1_2 sc_column_item sc_column_item_1 odd first">
                                                        <h2 class="sc_title sc_title_regular margin_top_small margin_bottom_null inverse_text font_size_4_188em"><?php echo $SECCIONES["INICIO"]["experiencia-titulo"][0]; ?></h2>
                                                       <!--<h2 class="sc_title sc_title_regular margin_top_null margin_bottom_tiny inverse_text font_size_4_188em">vive la experiencia</h2> -->
                                                        <h3 class="sc_title sc_title_regular template_accent_1 font_size_2_813em"><?php echo $SECCIONES["INICIO"]["experiencia-subtitulo"][0]; ?></h3>
                                                        <p class="sc_title sc_title_regular margin_bottom_medium text_light"><?php echo $SECCIONES["INICIO"]["experiencia-descripcion"][0]; ?></p></div>
                                                    <div class="column-1_2 sc_column_item sc_column_item_2 even"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Sale section -->
                                <!-- Featured products section disabled -->
                                <div class="sc_section ecommerce_featured aligncenter padding_bottom_80_imp margin_top_null margin_bottom_null" style="display: none !important;">
                                    <div class="content_wrap">
                                        <div class="sc_section_inner">
                                            <div class="sc_section_content_wrap">
                                                <h2 class="sc_title sc_title_regular margin_top_null margin_bottom_null inverse_text"><?php echo $SECCIONES["INICIO"]["productos-titulo"][0]."fjfjjf"; ?></h2>
                                                <h6 class="sc_title sc_title_regular custom_subtitle template_accent_2 margin_top_null margin_bottom_medium"><?php echo $SECCIONES["INICIO"]["productos-subtitulo"][0]; ?></h6>
                                                <div class="woocommerce columns-4">
                                                    <ul class="products">
                                                        <!-- Product item -->
                                                        <?php
                                                            for($i = 0; $i < count($PRODUCTOS_DICT); $i++) {
                                                                $PRODUCTO = $PRODUCTOS_DICT[$i]["DATOS_GENERALES_PRODUCTO"];
                                                                echo '
                                                                <li class="product" >
                                                                    <div class="post_item_wrap" style="min-height:50vh !important;">
                                                                        <div class="post_featured">
                                                                            <div class="post_thumb">
                                                                                <a class="hover_icon hover_icon_link" href="./producto/' . $PRODUCTO["PERMALINK"] . '" style="min-height:25vh !important;">
                                                                                    <img src="' . $global_public_repo . '/' . $PRODUCTO["IMAGEN"] . '" alt="' . $PRODUCTO["NOMBRE"] . '" alt="product" title="product" style="object-fit:cover !important;">
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="post_content">
                                                                            <a href="./producto/' . $PRODUCTO["PERMALINK"] . '">
                                                                                <h3>'. $PRODUCTO["NOMBRE"] .'</h3>
                                                                                <span class="price">
                                                                                    <span class="woocommerce-Price-amount amount">
                                                                                    $'.$PRODUCTO["PRECIO"].'
                                                                                    </span>
                                                                                </span>
                                                                            </a>
                                                                            <a href="#" class="button add_to_cart_button" style="display:block !important">Agregar al carro</a>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                ';
                                                            }
                                                        ?>

                                                        <!-- /Product item -->
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Featured products section -->
                            </section>
                        </article>
                    </div>
                    <!-- /Content -->
                </div>
                <!-- /Page Content Wrap -->
                
                <!-- Footer && Copyright -->
                <?php require "./footer.php"; ?>
                <!-- /Footer && /Copyright -->
            </div>
            <!-- /Page Wrap -->
        </div>
        <!-- /Body Wrap -->

        <a href="#" class="scroll_to_top icon-up" title="Scroll to top"></a>

        <script data-cfasync="false" src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="//code.jquery.com/jquery-1.11.0.min.js"></script>

        <script type="text/javascript" src="assets/js/_packed.js"></script>
        <script type="text/javascript" src="assets/js/main.min.js"></script>

        <script type="text/javascript" src="assets/js/vendor/revslider/jquery.themepunch.tools.min.js"></script>
        <script type="text/javascript" src="assets/js/vendor/revslider/jquery.themepunch.revolution.min.js"></script>

        <script type="text/javascript" src="assets/js/vendor/revslider/revolution.extension.slideanims.min.js"></script>
        <script type="text/javascript" src="assets/js/vendor/revslider/revolution.extension.layeranimation.min.js"></script>
        <script type="text/javascript" src="assets/js/vendor/revslider/revolution.extension.navigation.min.js"></script>

        <script type="text/javascript" src="assets/js/rev-slider2.min.js"></script>

        <script type="text/javascript" src="assets/js/core.utils.min.js"></script>
        <script type="text/javascript" src="assets/js/core.init.min.js"></script>
        <script type="text/javascript" src="assets/js/template.init.min.js"></script>

        <script type="text/javascript" src="assets/js/shortcodes.min.js"></script>
        <script type="text/javascript" src="assets/js/core.messages.min.js"></script>

        <script type="text/javascript" src="assets/js/vendor/magnific/jquery.magnific-popup.min.js"></script>
        <script type="text/javascript" src="assets/js/vendor/swiper/swiper.min.js"></script>
        <script src="assets/js/moment.min.js"></script>
        <script src="./header.js" type="text/javascript"></script>

        <!-- <script>

            const menuColorScroll = () => {
                const menuMain = document.querySelector('#menu_main');
                if(window.pageYOffset >= 100) {
                    menuMain.classList.remove('light');
                } else {
                    menuMain.classList.add('light');
                }
                console.log(window.pageYOffset);
            }
            menuColorScroll();
            window.addEventListener("scroll",() => menuColorScroll());
        </script> -->